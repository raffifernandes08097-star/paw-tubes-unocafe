<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Menu;
use App\Models\Transaction;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class TransactionController extends Controller
{
    /* ------------------------------------------------------------------
     | Riwayat transaksi (search, filter, sort)
     * ----------------------------------------------------------------- */
    public function index(Request $request): View
    {
        $user = $request->user();

        $filters = $request->validate([
            'q'              => ['nullable', 'string', 'max:100'],
            'status'         => ['nullable', Rule::in([Transaction::STATUS_MENUNGGU, Transaction::STATUS_DIBUAT, Transaction::STATUS_SELESAI])],
            'payment_method' => ['nullable', Rule::in([Transaction::METHOD_CASH, Transaction::METHOD_TRANSFER])],
            'date_from'      => ['nullable', 'date'],
            'date_to'        => ['nullable', 'date', 'after_or_equal:date_from'],
            'sort'           => ['nullable', Rule::in(['terbaru', 'terlama', 'total_tertinggi', 'total_terendah'])],
        ], [
            'date_to.after_or_equal' => 'Tanggal akhir tidak boleh lebih awal dari tanggal awal.',
            'date_from.date'         => 'Format tanggal awal tidak valid.',
            'date_to.date'           => 'Format tanggal akhir tidak valid.',
        ]);

        $query = Transaction::with(['user', 'details.menu']);

        // Staf hanya melihat transaksi cabangnya sendiri; owner melihat semua cabang.
        if ($user->role === 'staff' && $user->branch_id) {
            $query->where('branch_id', $user->branch_id);
        }

        // Pencarian: kode invoice, nama pelanggan, atau nama menu di dalam pesanan.
        if (! empty($filters['q'])) {
            $keyword = $filters['q'];
            $query->where(function ($q) use ($keyword) {
                $q->where('invoice_code', 'like', "%{$keyword}%")
                    ->orWhere('customer_name', 'like', "%{$keyword}%")
                    ->orWhereHas('details.menu', fn ($m) => $m->where('name', 'like', "%{$keyword}%"));
            });
        }

        if (! empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (! empty($filters['payment_method'])) {
            $query->where('payment_method', $filters['payment_method']);
        }

        if (! empty($filters['date_from'])) {
            $query->whereDate('created_at', '>=', $filters['date_from']);
        }

        if (! empty($filters['date_to'])) {
            $query->whereDate('created_at', '<=', $filters['date_to']);
        }

        match ($filters['sort'] ?? 'terbaru') {
            'terlama'         => $query->orderBy('created_at')->orderBy('id'),
            'total_tertinggi' => $query->orderByDesc('total_amount')->orderByDesc('id'),
            'total_terendah'  => $query->orderBy('total_amount')->orderByDesc('id'),
            default           => $query->orderByDesc('created_at')->orderByDesc('id'),
        };

        $transactions = $query->paginate(10)->withQueryString();

        return view('transactions.index', compact('transactions'));
    }

    /* ------------------------------------------------------------------
     | Layar kasir (grid menu + keranjang)
     * ----------------------------------------------------------------- */
    public function create(): View
    {
        $categories = Category::orderBy('name')->get();

        $menus = Menu::with('category')
            ->orderByDesc('is_available')
            ->orderBy('name')
            ->get();

        // Data ringkas untuk script keranjang di sisi browser.
        $menuData = $menus->map(fn (Menu $m) => [
            'id'        => $m->id,
            'name'      => $m->name,
            'price'     => (float) $m->price,
            'stock'     => $this->availableStock($m),
        ])->values();

        return view('transactions.create', compact('categories', 'menus', 'menuData'));
    }

    /* ------------------------------------------------------------------
     | Simpan transaksi: validasi -> hitung -> potong kuota (satu DB::transaction)
     * ----------------------------------------------------------------- */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'customer_name'      => ['nullable', 'string', 'max:100'],
            'payment_method'     => ['required', Rule::in([Transaction::METHOD_CASH, Transaction::METHOD_TRANSFER])],
            'paid_amount'        => ['required_if:payment_method,cash', 'nullable', 'numeric', 'min:0', 'max:999999999'],
            'items'              => ['required', 'array', 'min:1'],
            'items.*.menu_id'    => ['required', 'integer', 'distinct', 'exists:menus,id'],
            'items.*.quantity'   => ['required', 'integer', 'min:1', 'max:999'],
        ], [
            'customer_name.max'          => 'Nama pelanggan maksimal 100 karakter.',
            'payment_method.required'    => 'Metode pembayaran wajib dipilih.',
            'payment_method.in'          => 'Metode pembayaran tidak valid.',
            'paid_amount.required_if'    => 'Nominal uang tunai wajib diisi untuk pembayaran cash.',
            'paid_amount.numeric'        => 'Nominal uang tunai harus berupa angka.',
            'paid_amount.min'            => 'Nominal uang tunai tidak boleh negatif.',
            'items.required'             => 'Keranjang masih kosong. Pilih minimal satu menu.',
            'items.min'                  => 'Keranjang masih kosong. Pilih minimal satu menu.',
            'items.*.menu_id.required'   => 'Menu pada keranjang tidak valid.',
            'items.*.menu_id.exists'     => 'Ada menu pada keranjang yang tidak ditemukan.',
            'items.*.menu_id.distinct'   => 'Terdapat menu yang sama lebih dari satu kali di keranjang.',
            'items.*.quantity.required'  => 'Jumlah porsi wajib diisi.',
            'items.*.quantity.integer'   => 'Jumlah porsi harus berupa angka bulat.',
            'items.*.quantity.min'       => 'Jumlah porsi minimal 1.',
            'items.*.quantity.max'       => 'Jumlah porsi maksimal 999 per menu.',
        ]);

        $user = $request->user();

        $transaction = DB::transaction(function () use ($validated, $user) {
            // Kunci baris menu agar dua kasir tidak bisa menjual kuota yang sama bersamaan.
            $menus = Menu::whereIn('id', collect($validated['items'])->pluck('menu_id'))
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            $errors = [];
            $rows   = [];
            $total  = 0;

            foreach ($validated['items'] as $index => $item) {
                $menu  = $menus[$item['menu_id']];
                $qty   = (int) $item['quantity'];
                $stock = $this->availableStock($menu);

                if ($stock <= 0) {
                    $errors["items.{$index}.quantity"] = "Menu {$menu->name} sedang habis.";
                    continue;
                }

                if ($qty > $stock) {
                    $errors["items.{$index}.quantity"] = "Stok {$menu->name} tidak mencukupi (sisa {$stock} porsi).";
                    continue;
                }

                $unitPrice = (float) $menu->price;
                $subtotal  = $unitPrice * $qty;
                $total    += $subtotal;

                $rows[] = [
                    'menu'       => $menu,
                    'quantity'   => $qty,
                    'unit_price' => $unitPrice,
                    'subtotal'   => $subtotal,
                ];
            }

            if ($errors) {
                throw ValidationException::withMessages($errors);
            }

            // Perhitungan pembayaran.
            $isCash = $validated['payment_method'] === Transaction::METHOD_CASH;
            $paid   = 0;
            $change = 0;

            if ($isCash) {
                $paid = (float) $validated['paid_amount'];

                if ($paid < $total) {
                    $kurang = number_format($total - $paid, 0, ',', '.');
                    throw ValidationException::withMessages([
                        'paid_amount' => "Uang tunai kurang Rp {$kurang} dari total tagihan.",
                    ]);
                }

                $change = $paid - $total;
            }

            $transaction = Transaction::create([
                'invoice_code'   => $this->generateInvoiceCode(),
                'branch_id'      => $user->branch_id,
                'user_id'        => $user->id,
                'customer_name'  => $validated['customer_name'] ?? null,
                'total_amount'   => $total,
                'paid_amount'    => $paid,
                'change_amount'  => $change,
                'payment_method' => $validated['payment_method'],
                // Cash sudah dibayar di kasir -> langsung dibuat. Transfer menunggu konfirmasi.
                'status'         => $isCash ? Transaction::STATUS_DIBUAT : Transaction::STATUS_MENUNGGU,
            ]);

            foreach ($rows as $row) {
                $transaction->details()->create([
                    'menu_id'    => $row['menu']->id,
                    'quantity'   => $row['quantity'],
                    'unit_price' => $row['unit_price'],
                    'subtotal'   => $row['subtotal'],
                ]);

                // Potong kuota harian; kalau habis, tandai tidak tersedia.
                $sisa = $this->availableStock($row['menu']) - $row['quantity'];
                $row['menu']->daily_quota  = $sisa;
                $row['menu']->is_available = $sisa > 0;
                $row['menu']->save();
            }

            return $transaction;
        });

        $pesan = "Transaksi {$transaction->invoice_code} berhasil disimpan.";
        if ($transaction->payment_method === Transaction::METHOD_CASH) {
            $pesan .= ' Kembalian: Rp ' . number_format((float) $transaction->change_amount, 0, ',', '.') . '.';
        } else {
            $pesan .= ' Menunggu konfirmasi pembayaran transfer.';
        }

        return redirect()->route('transactions.index')->with('success', $pesan);
    }

    /* ------------------------------------------------------------------
     | Ubah status pesanan: Menunggu -> Sedang Dibuat -> Selesai
     * ----------------------------------------------------------------- */
    public function updateStatus(Request $request, Transaction $transaction): RedirectResponse
    {
        $this->authorizeBranch($request, $transaction);

        $request->validate([
            'status' => ['required', Rule::in([Transaction::STATUS_DIBUAT, Transaction::STATUS_SELESAI])],
        ], [
            'status.required' => 'Status baru wajib diisi.',
            'status.in'       => 'Status yang dipilih tidak valid.',
        ]);

        $next = $transaction->nextStatus();

        if ($next === null) {
            return back()->with('error', "Pesanan {$transaction->invoice_code} sudah selesai dan tidak dapat diubah lagi.");
        }

        if ($request->input('status') !== $next) {
            return back()->with('error', 'Status hanya dapat berubah berurutan: Menunggu Pembayaran → Sedang Dibuat → Selesai.');
        }

        // Transfer yang dikonfirmasi dianggap lunas sebesar total tagihan.
        if ($transaction->status === Transaction::STATUS_MENUNGGU) {
            $transaction->paid_amount   = $transaction->total_amount;
            $transaction->change_amount = 0;
        }

        $transaction->status = $next;
        $transaction->save();

        return back()->with('success', "Status {$transaction->invoice_code} diperbarui menjadi {$transaction->status_label}.");
    }

    /* ------------------------------------------------------------------
     | Form edit transaksi (nama pelanggan & data pembayaran)
     * ----------------------------------------------------------------- */
    public function edit(Request $request, Transaction $transaction): View|RedirectResponse
    {
        $this->authorizeBranch($request, $transaction);

        if ($transaction->status === Transaction::STATUS_SELESAI) {
            return redirect()->route('transactions.index')
                ->with('error', "Transaksi {$transaction->invoice_code} sudah selesai dan tidak dapat diedit.");
        }

        $transaction->load('details.menu');

        return view('transactions.edit', compact('transaction'));
    }

    /* ------------------------------------------------------------------
     | Simpan perubahan transaksi
     |  - Nama pelanggan: selalu bisa diubah (selama belum Selesai)
     |  - Metode bayar : hanya saat status Menunggu Pembayaran
     |  - Uang diterima: hanya untuk pembayaran cash
     | Item pesanan tidak diubah di sini (menyangkut kuota); gunakan Hapus lalu buat ulang.
     * ----------------------------------------------------------------- */
    public function update(Request $request, Transaction $transaction): RedirectResponse
    {
        $this->authorizeBranch($request, $transaction);

        if ($transaction->status === Transaction::STATUS_SELESAI) {
            return redirect()->route('transactions.index')
                ->with('error', "Transaksi {$transaction->invoice_code} sudah selesai dan tidak dapat diedit.");
        }

        $canEditMethod = $transaction->status === Transaction::STATUS_MENUNGGU;
        $method = $canEditMethod
            ? $request->input('payment_method', $transaction->payment_method)
            : $transaction->payment_method;

        $rules = [
            'customer_name' => ['nullable', 'string', 'max:100'],
        ];

        if ($canEditMethod) {
            $rules['payment_method'] = ['required', Rule::in([Transaction::METHOD_CASH, Transaction::METHOD_TRANSFER])];
        }

        if ($method === Transaction::METHOD_CASH) {
            $rules['paid_amount'] = ['required', 'numeric', 'min:0', 'max:999999999'];
        }

        $data = $request->validate($rules, [
            'customer_name.max'       => 'Nama pelanggan maksimal 100 karakter.',
            'payment_method.required' => 'Metode pembayaran wajib dipilih.',
            'payment_method.in'       => 'Metode pembayaran tidak valid.',
            'paid_amount.required'    => 'Nominal uang tunai wajib diisi untuk pembayaran cash.',
            'paid_amount.numeric'     => 'Nominal uang tunai harus berupa angka.',
            'paid_amount.min'         => 'Nominal uang tunai tidak boleh negatif.',
        ]);

        $transaction->customer_name = $data['customer_name'] ?? null;

        if ($canEditMethod) {
            $transaction->payment_method = $data['payment_method'];
        }

        if ($method === Transaction::METHOD_CASH) {
            $total = (float) $transaction->total_amount;
            $paid  = (float) $data['paid_amount'];

            if ($paid < $total) {
                $kurang = number_format($total - $paid, 0, ',', '.');
                throw ValidationException::withMessages([
                    'paid_amount' => "Uang tunai kurang Rp {$kurang} dari total tagihan.",
                ]);
            }

            $transaction->paid_amount   = $paid;
            $transaction->change_amount = $paid - $total;

            // Pembayaran berpindah dari transfer (belum dibayar) ke cash (lunas) -> langsung diproses.
            if ($transaction->status === Transaction::STATUS_MENUNGGU) {
                $transaction->status = Transaction::STATUS_DIBUAT;
            }
        }

        $transaction->save();

        return redirect()->route('transactions.index')
            ->with('success', "Transaksi {$transaction->invoice_code} berhasil diperbarui.");
    }

    /* ------------------------------------------------------------------
     | Hapus (batalkan) transaksi: kuota menu dikembalikan
     * ----------------------------------------------------------------- */
    public function destroy(Request $request, Transaction $transaction): RedirectResponse
    {
        $this->authorizeBranch($request, $transaction);

        if ($transaction->status === Transaction::STATUS_SELESAI) {
            return redirect()->route('transactions.index')
                ->with('error', "Transaksi {$transaction->invoice_code} sudah selesai dan tidak dapat dihapus.");
        }

        $kode = $transaction->invoice_code;

        DB::transaction(function () use ($transaction) {
            $details = $transaction->details()->get();

            $menus = Menu::whereIn('id', $details->pluck('menu_id'))
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            // Kembalikan porsi yang tadinya dipotong saat transaksi dibuat.
            foreach ($details as $detail) {
                if ($menu = $menus->get($detail->menu_id)) {
                    $menu->daily_quota  = max(0, (int) $menu->daily_quota) + $detail->quantity;
                    $menu->is_available = true;
                    $menu->save();
                }
            }

            $transaction->details()->delete();
            $transaction->delete();
        });

        return redirect()->route('transactions.index')
            ->with('success', "Transaksi {$kode} dihapus dan kuota menu dikembalikan.");
    }

    /* ------------------------------------------------------------------
     | Helper
     * ----------------------------------------------------------------- */

    /** Staf hanya boleh mengakses transaksi cabangnya sendiri; owner bebas. */
    private function authorizeBranch(Request $request, Transaction $transaction): void
    {
        $user = $request->user();

        if ($user->role === 'staff' && $user->branch_id
            && (int) $transaction->branch_id !== (int) $user->branch_id) {
            abort(403, 'Anda tidak berhak mengakses transaksi cabang lain.');
        }
    }

    /** Sisa porsi yang bisa dijual (0 jika menu ditandai tidak tersedia). */
    private function availableStock(Menu $menu): int
    {
        return $menu->is_available ? max(0, (int) $menu->daily_quota) : 0;
    }

    /** Format: INV-20261201-0001 (urut per hari). Dipanggil di dalam DB::transaction. */
    private function generateInvoiceCode(): string
    {
        $prefix = 'INV-' . now()->format('Ymd') . '-';

        $last = Transaction::where('invoice_code', 'like', $prefix . '%')
            ->lockForUpdate()
            ->orderByDesc('id')
            ->value('invoice_code');

        $number = $last ? ((int) substr($last, -4)) + 1 : 1;

        return $prefix . str_pad((string) $number, 4, '0', STR_PAD_LEFT);
    }
}
