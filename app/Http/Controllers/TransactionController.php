<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Menu;
use App\Models\Transaction;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class TransactionController extends Controller
{
    /** Riwayat transaksi + search & filter. */
    public function index(Request $request): View
    {
        $query = Transaction::with(['user', 'details.menu'])->latest('id');

        if ($request->filled('search')) {
            $search = trim((string) $request->input('search'));
            $query->where(function ($q) use ($search) {
                $q->where('invoice_code', 'like', "%{$search}%")
                    ->orWhere('customer_name', 'like', "%{$search}%");
            });
        }

        if (in_array($request->input('payment_method'), Transaction::METHODS, true)) {
            $query->where('payment_method', $request->input('payment_method'));
        }

        if (array_key_exists((string) $request->input('status'), Transaction::STATUS_ORDER)) {
            $query->where('status', $request->input('status'));
        }

        $transactions = $query->paginate(10)->withQueryString();

        return view('transactions.index', compact('transactions'));
    }

    /** Layar kasir POS. */
    public function create(): View
    {
        $categories = Category::orderBy('name')->get();
        $menus = Menu::with('category')->orderBy('name')->get();

        $menus->each(function (Menu $menu) {
            if (! $menu->image_url && $menu->image) {
                $menu->image_url = Str::startsWith($menu->image, ['http://', 'https://'])
                    ? $menu->image
                    : asset('storage/' . $menu->image);
            }
        });

        return view('transactions.create', compact('categories', 'menus'));
    }

    /** Simpan transaksi: validasi -> hitung -> potong kuota (satu DB::transaction). */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'customer_name' => ['nullable', 'string', 'max:100'],
            'payment_method' => ['required', Rule::in(Transaction::METHODS)],
            'paid_amount' => ['required', 'numeric', 'min:0', 'max:999999999'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.menu_id' => ['required', 'integer', 'distinct', 'exists:menus,id'],
            'items.*.quantity' => ['required', 'integer', 'min:1', 'max:999'],
        ], [
            'customer_name.max' => 'Nama pelanggan maksimal 100 karakter.',
            'payment_method.required' => 'Metode pembayaran wajib dipilih.',
            'payment_method.in' => 'Metode pembayaran tidak valid.',
            'paid_amount.required' => 'Nominal bayar wajib diisi.',
            'paid_amount.numeric' => 'Nominal bayar harus berupa angka.',
            'paid_amount.min' => 'Nominal bayar tidak boleh negatif.',
            'items.required' => 'Keranjang masih kosong. Pilih minimal satu menu.',
            'items.min' => 'Keranjang masih kosong. Pilih minimal satu menu.',
            'items.*.menu_id.exists' => 'Ada menu pada keranjang yang tidak ditemukan.',
            'items.*.menu_id.distinct' => 'Ada menu yang sama lebih dari satu kali di keranjang.',
            'items.*.quantity.required' => 'Jumlah porsi wajib diisi.',
            'items.*.quantity.integer' => 'Jumlah porsi harus berupa angka bulat.',
            'items.*.quantity.min' => 'Jumlah porsi minimal 1.',
        ]);

        $user = $request->user();

        $transaction = DB::transaction(function () use ($validated, $user) {
            // Kunci baris menu supaya 2 kasir tidak menjual kuota yang sama bersamaan.
            $menus = Menu::whereIn('id', collect($validated['items'])->pluck('menu_id'))
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            $errors = [];
            $rows = [];
            $total = 0;

            foreach ($validated['items'] as $index => $item) {
                $menu = $menus[$item['menu_id']];
                $qty = (int) $item['quantity'];
                $stock = $menu->is_available ? max(0, (int) $menu->daily_quota) : 0;

                if ($stock <= 0) {
                    $errors["items.{$index}.quantity"] = "Menu {$menu->name} sedang habis.";
                    continue;
                }

                if ($qty > $stock) {
                    $errors["items.{$index}.quantity"] = "Kuota {$menu->name} tidak mencukupi (sisa {$stock} porsi).";
                    continue;
                }

                $unitPrice = (float) $menu->price;
                $subtotal = $unitPrice * $qty;
                $total += $subtotal;

                $rows[] = compact('menu', 'qty', 'unitPrice', 'subtotal');
            }

            if ($errors) {
                throw ValidationException::withMessages($errors);
            }

            $paid = (float) $validated['paid_amount'];

            if ($validated['payment_method'] === 'cash') {
                if ($paid < $total) {
                    $kurang = number_format($total - $paid, 0, ',', '.');
                    throw ValidationException::withMessages([
                        'paid_amount' => "Uang tunai kurang Rp {$kurang} dari total tagihan.",
                    ]);
                }
                $change = $paid - $total;
            } else {
                // QRIS / Transfer: dibayar pas sesuai total tagihan.
                $paid = $total;
                $change = 0;
            }

            $transaction = Transaction::create([
                'invoice_code' => $this->generateInvoiceCode(),
                'branch_id' => $user->branch_id,
                'user_id' => $user->id,
                'customer_name' => $validated['customer_name'] ?? null,
                'total_amount' => $total,
                'paid_amount' => $paid,
                'change_amount' => $change,
                'payment_method' => $validated['payment_method'],
                'status' => Transaction::STATUS_DIBUAT,
            ]);

            foreach ($rows as $row) {
                $transaction->details()->create([
                    'menu_id' => $row['menu']->id,
                    'quantity' => $row['qty'],
                    'unit_price' => $row['unitPrice'],
                    'subtotal' => $row['subtotal'],
                ]);

                $sisa = (int) $row['menu']->daily_quota - $row['qty'];
                $row['menu']->update([
                    'daily_quota' => $sisa,
                    'is_available' => $sisa > 0,
                ]);
            }

            return $transaction;
        });

        $pesan = "Transaksi {$transaction->invoice_code} berhasil disimpan.";
        if ($transaction->payment_method === 'cash') {
            $pesan .= ' Kembalian: Rp ' . number_format((float) $transaction->change_amount, 0, ',', '.') . '.';
        }

        return redirect()->route('transactions.show', $transaction)->with('success', $pesan);
    }

    /** Nota / detail transaksi. */
    public function show(Transaction $transaction): View
    {
        $transaction->load(['user', 'branch', 'details.menu']);
        $transaction->setRelation('items', $transaction->details);

        return view('transactions.show', compact('transaction'));
    }

    public function edit(Transaction $transaction): View|RedirectResponse
    {
        if ($transaction->status === Transaction::STATUS_SELESAI) {
            return redirect()->route('transactions.index')
                ->with('error', "Transaksi {$transaction->invoice_code} sudah selesai dan tidak dapat diedit.");
        }

        return view('transactions.edit', compact('transaction'));
    }

    /** Ubah status, catatan, pelanggan & pembayaran (item tidak diubah; hapus lalu buat ulang). */
    public function update(Request $request, Transaction $transaction): RedirectResponse
    {
        if ($transaction->status === Transaction::STATUS_SELESAI) {
            return redirect()->route('transactions.index')
                ->with('error', "Transaksi {$transaction->invoice_code} sudah selesai dan tidak dapat diedit.");
        }

        $data = $request->validate([
            'customer_name' => ['nullable', 'string', 'max:100'],
            'payment_method' => ['required', Rule::in(Transaction::METHODS)],
            'paid_amount' => ['required', 'numeric', 'min:0', 'max:999999999'],
            'status' => ['required', Rule::in(array_keys(Transaction::STATUS_ORDER))],
            'notes' => ['nullable', 'string', 'max:500'],
        ], [
            'customer_name.max' => 'Nama pelanggan maksimal 100 karakter.',
            'payment_method.required' => 'Metode pembayaran wajib dipilih.',
            'payment_method.in' => 'Metode pembayaran tidak valid.',
            'paid_amount.required' => 'Nominal bayar wajib diisi.',
            'paid_amount.numeric' => 'Nominal bayar harus berupa angka.',
            'status.required' => 'Status pesanan wajib dipilih.',
            'status.in' => 'Status pesanan tidak valid.',
            'notes.max' => 'Catatan maksimal 500 karakter.',
        ]);

        if (Transaction::STATUS_ORDER[$data['status']] < Transaction::STATUS_ORDER[$transaction->status]) {
            throw ValidationException::withMessages([
                'status' => 'Status hanya boleh maju: Menunggu Pembayaran → Sedang Dibuat → Selesai.',
            ]);
        }

        $total = (float) $transaction->total_amount;
        $paid = (float) $data['paid_amount'];

        if ($data['payment_method'] === 'cash') {
            if ($paid < $total) {
                $kurang = number_format($total - $paid, 0, ',', '.');
                throw ValidationException::withMessages([
                    'paid_amount' => "Uang tunai kurang Rp {$kurang} dari total tagihan.",
                ]);
            }
            $change = $paid - $total;
        } else {
            $paid = $total;
            $change = 0;
        }

        $transaction->update([
            'customer_name' => $data['customer_name'] ?? null,
            'payment_method' => $data['payment_method'],
            'paid_amount' => $paid,
            'change_amount' => $change,
            'status' => $data['status'],
            'notes' => $data['notes'] ?? null,
        ]);

        return redirect()->route('transactions.index')
            ->with('success', "Transaksi {$transaction->invoice_code} berhasil diperbarui.");
    }

    /** Batalkan transaksi: kuota menu dipulihkan. */
    public function destroy(Transaction $transaction): RedirectResponse
    {
        if ($transaction->status === Transaction::STATUS_SELESAI) {
            return redirect()->route('transactions.index')
                ->with('error', "Transaksi {$transaction->invoice_code} sudah selesai dan tidak dapat dibatalkan.");
        }

        $kode = $transaction->invoice_code;

        DB::transaction(function () use ($transaction) {
            $details = $transaction->details()->get();

            $menus = Menu::whereIn('id', $details->pluck('menu_id'))
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            foreach ($details as $detail) {
                if ($menu = $menus->get($detail->menu_id)) {
                    $quota = max(0, (int) $menu->daily_quota) + $detail->quantity;
                    $menu->update([
                        'daily_quota' => $quota,
                        'is_available' => $quota > 0,
                    ]);
                }
            }

            $transaction->details()->delete();
            $transaction->delete();
        });

        return redirect()->route('transactions.index')
            ->with('success', "Transaksi {$kode} dibatalkan dan kuota menu dipulihkan.");
    }

    /** REST API: GET /api/transactions */
    public function apiIndex(): JsonResponse
    {
        $data = Transaction::with(['user:id,name,email,role', 'details.menu'])->latest()->get();

        return response()->json([
            'status' => 'success',
            'total' => $data->count(),
            'data' => $data,
        ], 200);
    }

    /** REST API: GET /api/transactions/{id} */
    public function apiShow($id): JsonResponse
    {
        $item = Transaction::with(['user:id,name,email,role', 'details.menu'])->find($id);

        if (! $item) {
            return response()->json([
                'status' => 'error',
                'message' => 'Data transaksi tidak ditemukan.',
            ], 404);
        }

        return response()->json([
            'status' => 'success',
            'data' => $item,
        ], 200);
    }

    /** Format INV-20261211-0001 (urut per hari). Dipanggil di dalam DB::transaction. */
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
