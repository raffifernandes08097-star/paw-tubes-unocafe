@extends('layouts.app')

@section('title', 'Edit Transaksi — Uno Cafe POS')

@section('content')
<div class="mx-auto max-w-xl space-y-5">
    <div>
        <a href="{{ route('transactions.index') }}" class="text-sm font-bold text-muted hover:text-brand-600">&larr; Kembali ke riwayat</a>
        <h1 class="page-title mt-2">Edit Transaksi {{ $transaction->invoice_code }}</h1>
        <p class="page-sub">Perbarui status, catatan, pelanggan, atau metode pembayaran</p>
    </div>

    <form method="POST" action="{{ route('transactions.update', $transaction) }}" class="card space-y-5 p-6 sm:p-8">
        @csrf
        @method('PUT')

        <div>
            <label class="field-label">Nama Pelanggan / Nomor Meja</label>
            <input type="text" name="customer_name" value="{{ old('customer_name', $transaction->customer_name) }}" class="field">
            @error('customer_name') <p class="field-error">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="field-label">Metode Pembayaran</label>
            <select name="payment_method" class="field">
                <option value="cash" {{ old('payment_method', $transaction->payment_method) === 'cash' ? 'selected' : '' }}>Cash</option>
                <option value="qris" {{ old('payment_method', $transaction->payment_method) === 'qris' ? 'selected' : '' }}>QRIS</option>
                <option value="transfer" {{ old('payment_method', $transaction->payment_method) === 'transfer' ? 'selected' : '' }}>Transfer</option>
            </select>
            @error('payment_method') <p class="field-error">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="field-label">
                Nominal Bayar
                <span class="font-normal text-muted">(Total tagihan: Rp {{ number_format($transaction->total_amount, 0, ',', '.') }})</span>
            </label>
            <input type="number" name="paid_amount" min="0" step="500"
                   value="{{ old('paid_amount', (int) $transaction->paid_amount) }}" required class="field">
            @error('paid_amount') <p class="field-error">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="field-label">Status Pesanan</label>
            <select name="status" class="field">
                <option value="menunggu" {{ old('status', $transaction->status) === 'menunggu' ? 'selected' : '' }}>Menunggu Pembayaran</option>
                <option value="dibuat" {{ old('status', $transaction->status) === 'dibuat' ? 'selected' : '' }}>Sedang Dibuat</option>
                <option value="selesai" {{ old('status', $transaction->status) === 'selesai' ? 'selected' : '' }}>Selesai</option>
            </select>
            <p class="field-hint">Status hanya bisa maju, tidak bisa mundur.</p>
            @error('status') <p class="field-error">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="field-label">Catatan Pesanan</label>
            <textarea name="notes" rows="3" maxlength="500" class="field" placeholder="Contoh: es krim tanpa topping">{{ old('notes', $transaction->notes) }}</textarea>
            @error('notes') <p class="field-error">{{ $message }}</p> @enderror
        </div>

        <div class="flex items-center justify-end gap-3 border-t border-dashed border-line pt-5">
            <a href="{{ route('transactions.index') }}" class="btn btn-ghost">Batal</a>
            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
        </div>
    </form>
</div>
@endsection
