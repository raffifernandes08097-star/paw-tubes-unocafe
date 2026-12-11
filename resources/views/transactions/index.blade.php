@extends('layouts.app')

@section('title', 'Riwayat Transaksi — Uno Cafe POS')

@section('content')
<div class="space-y-5">
    <div class="flex flex-col justify-between gap-3 sm:flex-row sm:items-center">
        <div>
            <h1 class="page-title">Riwayat Transaksi</h1>
            <p class="page-sub">Daftar seluruh transaksi penjualan POS Uno Cafe</p>
        </div>
        <a href="{{ route('transactions.create') }}" class="btn btn-primary">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" aria-hidden="true"><path d="M12 5v14M5 12h14"/></svg>
            Transaksi Baru
        </a>
    </div>

    {{-- Filter Bar --}}
    <form method="GET" action="{{ route('transactions.index') }}" class="toolbar">
        <input type="text" name="search" value="{{ request('search') }}"
               placeholder="Cari kode nota (INV-...) atau nama pelanggan..."
               class="field flex-1">
        <select name="payment_method" class="field sm:w-48">
            <option value="">Semua Metode</option>
            <option value="cash" {{ request('payment_method') === 'cash' ? 'selected' : '' }}>Cash</option>
            <option value="qris" {{ request('payment_method') === 'qris' ? 'selected' : '' }}>QRIS</option>
            <option value="transfer" {{ request('payment_method') === 'transfer' ? 'selected' : '' }}>Transfer</option>
        </select>
        <select name="status" class="field sm:w-52">
            <option value="">Semua Status</option>
            <option value="menunggu" {{ request('status') === 'menunggu' ? 'selected' : '' }}>Menunggu Pembayaran</option>
            <option value="dibuat" {{ request('status') === 'dibuat' ? 'selected' : '' }}>Sedang Dibuat</option>
            <option value="selesai" {{ request('status') === 'selesai' ? 'selected' : '' }}>Selesai</option>
        </select>
        <button type="submit" class="btn btn-primary">Filter</button>
    </form>

    {{-- Transactions Table --}}
    <div class="card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Kode Nota</th>
                        <th>Waktu</th>
                        <th>Pelanggan / Meja</th>
                        <th>Kasir</th>
                        <th>Metode</th>
                        <th>Status</th>
                        <th class="text-right">Total</th>
                        <th class="text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($transactions as $trx)
                        <tr>
                            <td class="font-bold text-ink">{{ $trx->invoice_code }}</td>
                            <td class="text-xs text-muted">{{ $trx->transaction_date->format('d M Y, H:i') }}</td>
                            <td class="text-ink">{{ $trx->customer_name ?? 'Umum' }}</td>
                            <td class="text-muted">{{ $trx->user->name ?? '-' }}</td>
                            <td><span class="badge badge-brand uppercase">{{ $trx->payment_method }}</span></td>
                            <td>
                                <span class="badge {{ $trx->status === 'selesai' ? 'badge-ok' : ($trx->status === 'menunggu' ? 'badge-bad' : 'badge-neutral') }}">{{ $trx->status_label }}</span>
                            </td>
                            <td class="text-right font-black text-brand-500">
                                Rp {{ number_format($trx->total_amount, 0, ',', '.') }}
                            </td>
                            <td class="whitespace-nowrap text-right">
                                <div class="inline-flex items-center gap-1.5">
                                    <a href="{{ route('transactions.show', $trx) }}" class="act act-neutral">Nota</a>
                                    @if($trx->status !== 'selesai')
                                        <a href="{{ route('transactions.edit', $trx) }}" class="act act-edit">Edit</a>
                                        <form method="POST" action="{{ route('transactions.destroy', $trx) }}" class="inline"
                                              onsubmit="return confirm('Batalkan transaksi {{ $trx->invoice_code }}? Kuota menu akan dipulihkan.')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="act act-danger">Batalkan</button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="py-12 text-center text-sm text-muted">Belum ada riwayat transaksi.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($transactions->hasPages())
            <div class="border-t border-line px-5 py-3">
                {{ $transactions->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
