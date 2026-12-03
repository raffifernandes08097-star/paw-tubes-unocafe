@extends('layouts.app')

@section('title', 'Riwayat Transaksi')

@section('content')
@php
    $statusStyle = [
        'menunggu' => 'bg-yellow-100 text-yellow-800',
        'dibuat'   => 'bg-blue-100 text-blue-800',
        'selesai'  => 'bg-green-100 text-green-800',
    ];
    $nextButton = [
        'menunggu' => ['status' => 'dibuat',  'label' => 'Konfirmasi Bayar', 'class' => 'bg-blue-600 hover:bg-blue-700'],
        'dibuat'   => ['status' => 'selesai', 'label' => 'Tandai Selesai',   'class' => 'bg-green-600 hover:bg-green-700'],
    ];
    $rupiah = fn ($n) => 'Rp ' . number_format((float) $n, 0, ',', '.');
@endphp

<div class="mx-auto max-w-7xl px-4 py-6">
    <div class="mb-4 flex items-center justify-between">
        <h1 class="text-2xl font-bold text-gray-800">Riwayat Transaksi</h1>
        <a href="{{ route('transactions.create') }}"
           class="rounded-lg bg-amber-600 px-4 py-2 text-sm font-semibold text-white hover:bg-amber-700">
            + Transaksi Baru
        </a>
    </div>

    @if ($errors->any())
        <div class="mb-4 rounded-lg border border-red-200 bg-red-50 p-4 text-sm text-red-700">
            <ul class="list-inside list-disc">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- ===================== FILTER ===================== --}}
    <form method="GET" action="{{ route('transactions.index') }}"
          class="mb-5 grid gap-3 rounded-xl border border-gray-200 bg-white p-4 shadow-sm sm:grid-cols-2 lg:grid-cols-6">
        <div class="lg:col-span-2">
            <label for="q" class="mb-1 block text-xs font-medium text-gray-600">Cari invoice / pelanggan / menu</label>
            <input id="q" name="q" type="search" value="{{ request('q') }}" placeholder="INV-2026..., nama, menu"
                   class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-amber-500 focus:outline-none focus:ring-1 focus:ring-amber-500">
        </div>
        <div>
            <label for="status" class="mb-1 block text-xs font-medium text-gray-600">Status</label>
            <select id="status" name="status" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm">
                <option value="">Semua</option>
                <option value="menunggu" @selected(request('status') === 'menunggu')>Menunggu Pembayaran</option>
                <option value="dibuat" @selected(request('status') === 'dibuat')>Sedang Dibuat</option>
                <option value="selesai" @selected(request('status') === 'selesai')>Selesai</option>
            </select>
        </div>
        <div>
            <label for="payment_method" class="mb-1 block text-xs font-medium text-gray-600">Metode Bayar</label>
            <select id="payment_method" name="payment_method" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm">
                <option value="">Semua</option>
                <option value="cash" @selected(request('payment_method') === 'cash')>Cash</option>
                <option value="transfer" @selected(request('payment_method') === 'transfer')>Transfer</option>
            </select>
        </div>
        <div>
            <label for="date_from" class="mb-1 block text-xs font-medium text-gray-600">Dari Tanggal</label>
            <input id="date_from" name="date_from" type="date" value="{{ request('date_from') }}"
                   class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm">
        </div>
        <div>
            <label for="date_to" class="mb-1 block text-xs font-medium text-gray-600">Sampai Tanggal</label>
            <input id="date_to" name="date_to" type="date" value="{{ request('date_to') }}"
                   class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm">
        </div>
        <div class="lg:col-span-2">
            <label for="sort" class="mb-1 block text-xs font-medium text-gray-600">Urutkan</label>
            <select id="sort" name="sort" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm">
                <option value="terbaru" @selected(request('sort', 'terbaru') === 'terbaru')>Terbaru</option>
                <option value="terlama" @selected(request('sort') === 'terlama')>Terlama</option>
                <option value="total_tertinggi" @selected(request('sort') === 'total_tertinggi')>Total tertinggi</option>
                <option value="total_terendah" @selected(request('sort') === 'total_terendah')>Total terendah</option>
            </select>
        </div>
        <div class="flex items-end gap-2 lg:col-span-4">
            <button type="submit" class="rounded-lg bg-gray-800 px-4 py-2 text-sm font-medium text-white hover:bg-gray-900">Terapkan</button>
            <a href="{{ route('transactions.index') }}" class="rounded-lg border border-gray-300 px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">Reset</a>
        </div>
    </form>

    {{-- ===================== TABEL ===================== --}}
    <div class="overflow-x-auto rounded-xl border border-gray-200 bg-white shadow-sm">
        <table class="min-w-full divide-y divide-gray-200 text-sm">
            <thead class="bg-gray-50 text-left text-xs font-semibold uppercase tracking-wide text-gray-600">
                <tr>
                    <th class="px-4 py-3">Invoice</th>
                    <th class="px-4 py-3">Waktu</th>
                    <th class="px-4 py-3">Pesanan</th>
                    <th class="px-4 py-3 text-right">Total</th>
                    <th class="px-4 py-3">Bayar</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse ($transactions as $trx)
                    <tr class="align-top hover:bg-gray-50">
                        <td class="px-4 py-3">
                            <p class="font-semibold text-gray-800">{{ $trx->invoice_code }}</p>
                            <p class="text-xs text-gray-500">
                                {{ $trx->customer_name ?: 'Tanpa nama' }} · Kasir: {{ $trx->user?->name ?? '-' }}
                            </p>
                        </td>
                        <td class="whitespace-nowrap px-4 py-3 text-gray-600">{{ $trx->created_at->format('d M Y, H:i') }}</td>
                        <td class="px-4 py-3">
                            <ul class="space-y-0.5 text-gray-700">
                                @foreach ($trx->details as $detail)
                                    <li>{{ $detail->quantity }}× {{ $detail->menu?->name ?? 'Menu dihapus' }}</li>
                                @endforeach
                            </ul>
                        </td>
                        <td class="whitespace-nowrap px-4 py-3 text-right font-semibold text-gray-900">{{ $rupiah($trx->total_amount) }}</td>
                        <td class="whitespace-nowrap px-4 py-3 text-gray-600">
                            <p>{{ $trx->payment_label }}</p>
                            @if ($trx->payment_method === 'cash')
                                <p class="text-xs text-gray-500">Diterima {{ $rupiah($trx->paid_amount) }}</p>
                                <p class="text-xs text-gray-500">Kembali {{ $rupiah($trx->change_amount) }}</p>
                            @endif
                        </td>
                        <td class="px-4 py-3">
                            <span class="inline-block rounded-full px-2.5 py-1 text-xs font-semibold {{ $statusStyle[$trx->status] ?? 'bg-gray-100 text-gray-700' }}">
                                {{ $trx->status_label }}
                            </span>
                        </td>
                        <td class="whitespace-nowrap px-4 py-3 text-right">
                            @if (isset($nextButton[$trx->status]))
                                <div class="flex flex-col items-end gap-1.5">
                                    <form method="POST" action="{{ route('transactions.status', $trx) }}">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="status" value="{{ $nextButton[$trx->status]['status'] }}">
                                        <button type="submit"
                                                class="rounded-lg px-3 py-1.5 text-xs font-semibold text-white {{ $nextButton[$trx->status]['class'] }}">
                                            {{ $nextButton[$trx->status]['label'] }}
                                        </button>
                                    </form>

                                    <div class="flex items-center gap-3 text-xs">
                                        <a href="{{ route('transactions.edit', $trx) }}" class="font-medium text-amber-700 hover:underline">Edit</a>
                                        <form method="POST" action="{{ route('transactions.destroy', $trx) }}"
                                              onsubmit="return confirm('Hapus transaksi {{ $trx->invoice_code }}? Kuota menu akan dikembalikan.');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="font-medium text-red-600 hover:underline">Hapus</button>
                                        </form>
                                    </div>
                                </div>
                            @else
                                <span class="text-xs text-gray-400">—</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-4 py-10 text-center text-gray-500">
                            Belum ada transaksi yang cocok dengan filter.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $transactions->links() }}
    </div>
</div>
@endsection