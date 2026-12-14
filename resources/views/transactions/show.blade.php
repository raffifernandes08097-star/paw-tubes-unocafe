@extends('layouts.app')

@section('title', 'Nota ' . $transaction->invoice_code . ' — Uno Cafe POS')

@section('content')
<div class="mx-auto max-w-lg space-y-4">
    <div class="flex items-center justify-between print:hidden">
        <a href="{{ route('transactions.index') }}" class="text-sm font-bold text-muted hover:text-brand-600">
            &larr; Kembali ke riwayat
        </a>
        <button onclick="window.print()" class="btn btn-primary">Cetak Struk</button>
    </div>

    <div class="card space-y-5 p-6 sm:p-8 print:shadow-none">
        <div class="border-b-2 border-dashed border-line pb-4 text-center">
            <h1 class="text-xl font-black tracking-tight text-ink">UNO CAFE</h1>
            <p class="text-xs text-muted">{{ $transaction->branch->name ?? 'Uno Cafe Pusat' }}</p>
            <p class="mt-2 text-sm font-black text-brand-500">{{ $transaction->invoice_code }}</p>
        </div>

        <div class="grid grid-cols-2 gap-y-1.5 text-sm text-muted">
            <span>Tanggal</span>
            <span class="text-right font-bold text-ink">{{ $transaction->transaction_date->format('d M Y, H:i') }}</span>
            <span>Pelanggan</span>
            <span class="text-right font-bold text-ink">{{ $transaction->customer_name ?? 'Umum' }}</span>
            <span>Kasir</span>
            <span class="text-right font-bold text-ink">{{ $transaction->user->name ?? '-' }}</span>
            <span>Status</span>
            <span class="text-right font-bold text-ink">{{ $transaction->status_label }}</span>
            <span>Pembayaran</span>
            <span class="text-right font-bold uppercase text-ink">{{ $transaction->payment_method }}</span>
        </div>

        @if($transaction->notes)
            <p class="rounded-xl bg-soft px-4 py-3 text-sm text-ink"><span class="font-bold">Catatan:</span> {{ $transaction->notes }}</p>
        @endif

        <div class="space-y-3 border-y-2 border-dashed border-line py-4">
            @foreach($transaction->items as $item)
                <div class="flex justify-between gap-3 text-sm">
                    <div>
                        <p class="font-bold text-ink">{{ $item->menu->name ?? 'Menu' }}</p>
                        <p class="text-xs text-muted">{{ $item->quantity }}x @ Rp {{ number_format($item->unit_price, 0, ',', '.') }}</p>
                    </div>
                    <span class="font-bold text-ink">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</span>
                </div>
            @endforeach
        </div>

        <div class="space-y-2 text-sm">
            <div class="flex items-center justify-between rounded-xl bg-soft px-4 py-3 text-base font-black text-ink">
                <span>Total Tagihan</span>
                <span>Rp {{ number_format($transaction->total_amount, 0, ',', '.') }}</span>
            </div>
            <div class="flex justify-between px-1 text-muted">
                <span>Dibayar</span>
                <span class="font-bold text-ink">Rp {{ number_format($transaction->paid_amount, 0, ',', '.') }}</span>
            </div>
            <div class="flex justify-between px-1 text-muted">
                <span>Kembalian</span>
                <span class="font-bold text-emerald-600">Rp {{ number_format($transaction->change_amount, 0, ',', '.') }}</span>
            </div>
        </div>

        <p class="border-t border-line pt-4 text-center text-xs text-muted">
            Terima kasih telah berkunjung ke Uno Cafe!
        </p>
    </div>
</div>
@endsection
