@extends('layouts.app')

@section('title', 'Edit Transaksi')

@section('content')
@php
    $rupiah = fn ($n) => 'Rp ' . number_format((float) $n, 0, ',', '.');
    $canEditMethod = $transaction->status === 'menunggu';
    $currentMethod = old('payment_method', $transaction->payment_method);
    $paidDefault   = old('paid_amount', $transaction->paid_amount > 0 ? (int) $transaction->paid_amount : '');
@endphp

<div class="mx-auto max-w-3xl px-4 py-6">
    <div class="mb-4 flex items-center justify-between">
        <h1 class="text-2xl font-bold text-gray-800">Edit Transaksi</h1>
        <a href="{{ route('transactions.index') }}"
           class="rounded-lg border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">
            ← Kembali
        </a>
    </div>

    @if ($errors->any())
        <div class="mb-4 rounded-lg border border-red-200 bg-red-50 p-4 text-sm text-red-700">
            <ul class="list-inside list-disc space-y-0.5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Ringkasan (hanya baca) --}}
    <div class="mb-5 rounded-xl border border-gray-200 bg-white p-4 shadow-sm">
        <div class="mb-3 flex flex-wrap items-center justify-between gap-2">
            <div>
                <p class="text-lg font-semibold text-gray-800">{{ $transaction->invoice_code }}</p>
                <p class="text-xs text-gray-500">{{ $transaction->created_at->format('d M Y, H:i') }}</p>
            </div>
            <span class="rounded-full bg-gray-100 px-3 py-1 text-xs font-semibold text-gray-700">{{ $transaction->status_label }}</span>
        </div>

        <ul class="divide-y divide-gray-100 text-sm">
            @foreach ($transaction->details as $detail)
                <li class="flex justify-between py-2">
                    <span>{{ $detail->quantity }}× {{ $detail->menu?->name ?? 'Menu dihapus' }}</span>
                    <span class="font-medium">{{ $rupiah($detail->subtotal) }}</span>
                </li>
            @endforeach
        </ul>

        <div class="mt-3 flex justify-between border-t border-gray-200 pt-3 text-sm">
            <span class="text-gray-600">Total Tagihan</span>
            <span class="font-bold text-gray-900">{{ $rupiah($transaction->total_amount) }}</span>
        </div>
        <p class="mt-3 text-xs text-gray-500">
            Item pesanan tidak bisa diubah di sini. Untuk mengganti item, hapus transaksi (kuota menu otomatis dikembalikan) lalu buat ulang di halaman kasir.
        </p>
    </div>

    {{-- Form edit --}}
    <form method="POST" action="{{ route('transactions.update', $transaction) }}"
          class="rounded-xl border border-gray-200 bg-white p-4 shadow-sm">
        @csrf
        @method('PUT')

        <div class="mb-4">
            <label for="customer_name" class="mb-1 block text-sm font-medium text-gray-700">Nama Pelanggan (opsional)</label>
            <input id="customer_name" name="customer_name" type="text" maxlength="100"
                   value="{{ old('customer_name', $transaction->customer_name) }}"
                   class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-amber-500 focus:outline-none focus:ring-1 focus:ring-amber-500">
        </div>

        @if ($canEditMethod)
            <div class="mb-4">
                <span class="mb-1 block text-sm font-medium text-gray-700">Metode Pembayaran</span>
                <div class="grid grid-cols-2 gap-2">
                    <label class="flex cursor-pointer items-center gap-2 rounded-lg border border-gray-300 px-3 py-2 text-sm has-[:checked]:border-amber-500 has-[:checked]:bg-amber-50">
                        <input type="radio" name="payment_method" value="cash" @checked($currentMethod === 'cash')> Cash
                    </label>
                    <label class="flex cursor-pointer items-center gap-2 rounded-lg border border-gray-300 px-3 py-2 text-sm has-[:checked]:border-amber-500 has-[:checked]:bg-amber-50">
                        <input type="radio" name="payment_method" value="transfer" @checked($currentMethod === 'transfer')> Transfer
                    </label>
                </div>
                <p class="mt-1 text-xs text-gray-500">Jika diganti ke Cash dan uang sudah diterima, status otomatis menjadi Sedang Dibuat.</p>
            </div>
        @else
            <p class="mb-4 text-sm text-gray-600">Metode pembayaran: <strong>{{ $transaction->payment_label }}</strong></p>
        @endif

        <div id="cash-section" class="mb-4 {{ $currentMethod === 'cash' ? '' : 'hidden' }}">
            <label for="paid_amount" class="mb-1 block text-sm font-medium text-gray-700">Uang Diterima (Rp)</label>
            <input id="paid_amount" name="paid_amount" type="number" min="0" inputmode="numeric"
                   value="{{ $paidDefault }}"
                   data-total="{{ (int) $transaction->total_amount }}"
                   class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-amber-500 focus:outline-none focus:ring-1 focus:ring-amber-500">
            <p id="change-text" class="mt-2 text-sm font-semibold text-gray-700"></p>
        </div>

        <div class="flex gap-2">
            <button type="submit" class="rounded-lg bg-amber-600 px-5 py-2 text-sm font-semibold text-white hover:bg-amber-700">
                Simpan Perubahan
            </button>
            <a href="{{ route('transactions.index') }}"
               class="rounded-lg border border-gray-300 px-5 py-2 text-sm text-gray-700 hover:bg-gray-50">Batal</a>
        </div>
    </form>
</div>

<script>
(function () {
    const section = document.getElementById('cash-section');
    const paid = document.getElementById('paid_amount');
    const changeText = document.getElementById('change-text');
    const total = parseFloat(paid.dataset.total) || 0;
    const rupiah = (n) => 'Rp ' + new Intl.NumberFormat('id-ID').format(Math.round(n));

    function selectedMethod() {
        const checked = document.querySelector('input[name="payment_method"]:checked');
        return checked ? checked.value : @json($transaction->payment_method);
    }

    function update() {
        section.classList.toggle('hidden', selectedMethod() !== 'cash');
        const diff = (parseFloat(paid.value) || 0) - total;
        if (diff >= 0) { changeText.textContent = 'Kembalian: ' + rupiah(diff); changeText.className = 'mt-2 text-sm font-semibold text-green-700'; }
        else           { changeText.textContent = 'Uang kurang: ' + rupiah(-diff); changeText.className = 'mt-2 text-sm font-semibold text-red-600'; }
    }

    document.querySelectorAll('input[name="payment_method"]').forEach(r => r.addEventListener('change', update));
    paid.addEventListener('input', update);
    update();
})();
</script>
@endsection
