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
