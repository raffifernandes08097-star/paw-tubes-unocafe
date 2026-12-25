@extends('layouts.app')

@section('title', 'Dashboard Owner — Uno Cafe POS')

@section('content')
@php
    $isNegative = str_starts_with(trim($balance), '-');
    $formatQty = static function ($value): string {
        $formatted = number_format((float) $value, 2, ',', '.');
        return rtrim(rtrim($formatted, '0'), ',');
    };
@endphp

<div class="space-y-6">
    {{-- Header --}}
    <div class="flex flex-col justify-between gap-3 sm:flex-row sm:items-center">
        <div>
            <h1 class="page-title">Dashboard Owner</h1>
            <p class="page-sub">Ringkasan kinerja keuangan, stok menipis, dan menu terlaris Uno Cafe</p>
        </div>
        @if(Route::has('expenses.index'))
            <a href="{{ route('expenses.index') }}" class="btn btn-ghost">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M3.5 7.5a2 2 0 0 1 2-2H18a1.5 1.5 0 0 1 1.5 1.5v1.5"/>
                    <path d="M3.5 7.5v10a2 2 0 0 0 2 2h13a1.5 1.5 0 0 0 1.5-1.5v-8a1.5 1.5 0 0 0-1.5-1.5h-13a2 2 0 0 1-2-1.5Z"/>
                    <path d="M15.5 14h2"/>
                </svg>
                Riwayat Pengeluaran
            </a>
        @endif
    </div>

    {{-- Filter Tanggal & Ekspor Laporan --}}
    <form method="GET" action="{{ route('dashboard') }}" class="card p-5">
        <div class="grid grid-cols-1 items-end gap-4 md:grid-cols-2 xl:grid-cols-[1fr_1fr_auto]">
            <div>
                <label for="from" class="field-label">Tanggal Awal</label>
                <input id="from" name="from" type="date" value="{{ old('from', $from) }}" required
                       @error('from') aria-invalid="true" aria-describedby="from-error" @enderror
                       class="field">
                @error('from')
                    <p id="from-error" role="alert" class="field-error">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="to" class="field-label">Tanggal Akhir</label>
                <input id="to" name="to" type="date" value="{{ old('to', $to) }}" required
                       @error('to') aria-invalid="true" aria-describedby="to-error" @enderror
                       class="field">
                @error('to')
                    <p id="to-error" role="alert" class="field-error">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex flex-wrap items-center gap-2.5 md:col-span-2 xl:col-span-1">
                <button type="submit" class="btn btn-primary">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/>
                    </svg>
                    Tampilkan
                </button>
                <button type="submit" formaction="{{ route('reports.sales.csv') }}" class="btn btn-ghost">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M12 3v12m0 0-4-4m4 4 4-4M4 17v2a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-2"/>
                    </svg>
                    Unduh CSV
                </button>
                <button type="submit" formaction="{{ route('reports.sales.pdf') }}" class="btn btn-ghost">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8Z"/><path d="M14 2v6h6M12 18v-6m0 6-3-3m3 3 3-3"/>
                    </svg>
                    Unduh PDF
                </button>
            </div>
        </div>
    </form>

    {{-- 3 Kartu KPI Keuangan Utama --}}
    <dl class="grid grid-cols-1 gap-5 md:grid-cols-3">
        <div class="rounded-2xl bg-brand-500 p-6 text-white shadow-[0_14px_30px_-14px_rgba(247,107,10,0.9)]">
            <span class="mb-4 inline-flex h-10 w-10 items-center justify-center rounded-xl bg-white/20 text-sm font-black" aria-hidden="true">Rp</span>
            <dt class="text-sm font-bold text-white/85">Pemasukan</dt>
            <dd class="mt-1 text-2xl font-black tracking-tight tabular-nums xl:text-3xl">{{ $income }}</dd>
            <p class="mt-2 text-xs text-white/80">
                Periode {{ \Illuminate\Support\Carbon::parse($from)->format('d M Y') }} &ndash; {{ \Illuminate\Support\Carbon::parse($to)->format('d M Y') }}
            </p>
        </div>

        <div class="card p-6">
            <span class="mb-4 inline-flex h-10 w-10 items-center justify-center rounded-xl bg-rose-50 text-lg font-black text-rose-600" aria-hidden="true">&minus;</span>
            <dt class="text-sm font-bold text-muted">Pengeluaran</dt>
            <dd class="mt-1 text-2xl font-black tracking-tight text-ink tabular-nums xl:text-3xl">{{ $expenses }}</dd>
            <p class="mt-2 text-xs text-muted">Bahan baku, operasional &amp; utilitas cabang</p>
        </div>

        <div class="card p-6">
            <span class="mb-4 inline-flex h-10 w-10 items-center justify-center rounded-xl text-lg font-black {{ $isNegative ? 'bg-rose-50 text-rose-600' : 'bg-emerald-50 text-emerald-600' }}" aria-hidden="true">
                {{ $isNegative ? '!' : '+' }}
            </span>
            <dt class="text-sm font-bold text-muted">Saldo Bersih</dt>
            <dd class="mt-1 text-2xl font-black tracking-tight tabular-nums xl:text-3xl {{ $isNegative ? 'text-rose-600' : 'text-emerald-600' }}">
                {{ $balance }}
            </dd>
            <p class="mt-2 text-xs text-muted">Selisih pemasukan dikurangi pengeluaran</p>
        </div>
    </dl>

    {{-- Stok Menipis & 5 Menu Terlaris --}}
    <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
        <section aria-labelledby="stock-title" class="card space-y-4 p-6">
            <div class="flex items-center justify-between gap-3">
                <div>
                    <h2 id="stock-title" class="text-lg font-black text-ink">Stok Menipis</h2>
                    <p class="text-xs text-muted">Bahan baku yang menyentuh atau di bawah batas minimum</p>
                </div>
                @if(Route::has('ingredients.index'))
                    <a href="{{ route('ingredients.index') }}" class="act act-edit shrink-0">Kelola Stok</a>
                @endif
            </div>

            @if($lowStock->isEmpty())
                <p class="rounded-xl bg-emerald-50 p-3.5 text-sm font-bold text-emerald-700">
                    Stok bahan berada di atas batas minimum.
                </p>
            @else
                <ul class="divide-y divide-line">
                    @foreach($lowStock as $ingredient)
                        <li class="flex flex-wrap items-center justify-between gap-2 py-3 text-sm">
                            <span class="font-bold text-ink">{{ $ingredient->name }}</span>
                            <span class="badge badge-bad whitespace-nowrap tabular-nums">
                                Sisa: {{ $formatQty($ingredient->stock) }} {{ $ingredient->unit }} &middot; Min: {{ $formatQty($ingredient->minimum_stock) }} {{ $ingredient->unit }}
                            </span>
                        </li>
                    @endforeach
                </ul>
            @endif
        </section>

        <section aria-labelledby="top-title" class="card space-y-4 p-6">
            <div class="flex items-center justify-between gap-3">
                <div>
                    <h2 id="top-title" class="text-lg font-black text-ink">5 Menu Terlaris</h2>
                    <p class="text-xs text-muted">Peringkat penjualan selesai pada periode terpilih</p>
                </div>
                @if(Route::has('menus.index'))
                    <a href="{{ route('menus.index') }}" class="act act-edit shrink-0">Daftar Menu</a>
                @endif
            </div>

            @if($topMenus->isEmpty())
                <p class="rounded-xl bg-soft p-3.5 text-sm text-muted">
                    Belum ada penjualan selesai pada periode ini.
                </p>
            @else
                <ol class="divide-y divide-line">
                    @foreach($topMenus as $menu)
                        <li class="flex items-center justify-between gap-3 py-3 text-sm">
                            <div class="flex min-w-0 items-center gap-3">
                                <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-lg text-xs font-black {{ $loop->first ? 'bg-brand-500 text-white' : 'bg-brand-50 text-brand-600' }}">
                                    {{ $loop->iteration }}
                                </span>
                                <span class="truncate font-bold text-ink">{{ $menu->name }}</span>
                            </div>
                            <span class="badge badge-brand shrink-0 tabular-nums">{{ $menu->quantity_sold }} porsi</span>
                        </li>
                    @endforeach
                </ol>
            @endif
        </section>
    </div>
</div>
@endsection
