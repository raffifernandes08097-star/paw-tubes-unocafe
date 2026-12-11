@extends('layouts.app')

@section('title', 'Kasir POS — Uno Cafe')

@section('content')
<div class="grid grid-cols-1 items-start gap-6 xl:grid-cols-[minmax(0,1fr)_380px]">

    {{-- LEFT: Header, Search, Category Chips & Menu Grid --}}
    <div class="space-y-5">
        <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
            <div>
                <h1 class="page-title">Halo, {{ auth()->user()->name }}</h1>
                <p class="page-sub">Pilih kartu menu untuk menambahkannya ke pesanan aktif.</p>
            </div>
            <div class="relative w-full lg:w-80">
                <svg class="pointer-events-none absolute left-4 top-1/2 -translate-y-1/2 text-ink" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg>
                <input type="text" id="pos-search" placeholder="Cari menu cepat..."
                       class="field !rounded-2xl !border-transparent !py-3 !pl-11 shadow-card">
            </div>
        </div>

        {{-- Category Chips --}}
        <div class="-mx-4 flex gap-3 overflow-x-auto px-4 pb-2 sm:mx-0 sm:px-0">
            <button type="button" data-cat="all" class="pos-cat-btn chip chip-active">Semua</button>
            @foreach($categories as $cat)
                <button type="button" data-cat="{{ $cat->id }}" class="pos-cat-btn chip">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 9h13v4a5 5 0 0 1-5 5H9a5 5 0 0 1-5-5V9Z"/><path d="M17 10h1.5a2 2 0 0 1 0 4H17"/></svg>
                    {{ $cat->name }}
                </button>
            @endforeach
        </div>

        {{-- Product Cards --}}
        <div id="pos-menu-grid" class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
            @foreach($menus as $menu)
                @php
                    $img = $menu->image_url ?: 'https://images.unsplash.com/photo-1509042239860-f550ce710b93?auto=format&fit=crop&w=600&q=80';
                @endphp
                <button type="button"
                        data-id="{{ $menu->id }}"
                        data-name="{{ $menu->name }}"
                        data-price="{{ (float) $menu->price }}"
                        data-image="{{ $img }}"
                        data-category="{{ $menu->category_id }}"
                        data-available="{{ $menu->isInStock() ? '1' : '0' }}"
                        onclick="addToCart(this)"
                        {{ !$menu->isInStock() ? 'disabled' : '' }}
                        class="pos-menu-card card flex flex-col p-3 text-left transition {{ $menu->isInStock() ? 'cursor-pointer hover:-translate-y-0.5 hover:shadow-[0_10px_26px_rgba(20,20,20,0.10)] focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-500/50' : 'cursor-not-allowed opacity-60' }}">
                    <span class="relative block aspect-[4/3] w-full overflow-hidden rounded-xl bg-soft">
                        <img src="{{ $img }}" alt="{{ $menu->name }}"
                             class="h-full w-full object-cover {{ !$menu->isInStock() ? 'grayscale' : '' }}">
                        <span class="absolute right-2.5 top-2.5 flex h-8 w-8 items-center justify-center rounded-lg bg-white/95 text-brand-500 shadow-card">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M12 5v14M5 12h14"/></svg>
                        </span>
                    </span>

                    <span class="block px-1.5 pb-1 pt-3.5">
                        <span class="block text-base font-bold leading-snug text-ink">{{ $menu->name }}</span>
                        <span class="mt-2 flex items-center justify-between gap-2">
                            <span class="text-lg font-black text-brand-500">Rp {{ number_format($menu->price, 0, ',', '.') }}</span>
                            @if($menu->isInStock())
                                <span class="badge badge-ok">Sisa {{ $menu->daily_quota }}</span>
                            @else
                                <span class="badge badge-bad">Habis</span>
                            @endif
                        </span>
                    </span>
                </button>
            @endforeach
        </div>

        <p id="pos-empty-result" class="card hidden p-10 text-center text-sm text-muted">Tidak ada menu yang cocok dengan pencarian.</p>
    </div>

    {{-- RIGHT: Current Order --}}
    <div class="card p-5 xl:sticky xl:top-6 xl:flex xl:max-h-[calc(100vh-3rem)] xl:flex-col">
        <form method="POST" action="{{ route('transactions.store') }}" id="pos-form" class="flex min-h-0 flex-1 flex-col gap-4">
            @csrf

            <div class="flex items-center justify-between gap-3">
                <h2 class="text-xl font-black text-ink">Pesanan Saat Ini</h2>
                <input type="text" name="customer_name" value="{{ old('customer_name', 'Meja 01') }}"
                       placeholder="Meja / Pelanggan" aria-label="Meja atau nama pelanggan"
                       class="field !w-32 !rounded-lg !bg-soft !px-3 !py-1.5 text-right !text-xs font-bold">
            </div>

            {{-- Cart Items --}}
            <div id="cart-items" class="min-h-[160px] flex-1 space-y-4 overflow-y-auto pr-1">
                <p id="cart-empty" class="py-10 text-center text-sm text-muted">
                    Belum ada menu dipilih.<br>Klik kartu menu untuk menambahkan.
                </p>
            </div>

            <div id="cart-hidden-inputs"></div>

            {{-- Payment --}}
            <div class="space-y-2">
                <p class="text-sm font-bold text-ink">Metode Pembayaran</p>
                <div class="grid grid-cols-3 gap-2">
                    @foreach(['cash' => 'Cash', 'qris' => 'QRIS', 'transfer' => 'Transfer'] as $val => $label)
                        <label class="cursor-pointer">
                            <input type="radio" name="payment_method" value="{{ $val }}"
                                   class="peer sr-only" {{ old('payment_method', 'qris') === $val ? 'checked' : '' }}
                                   onchange="handlePaymentMethodChange()">
                            <div class="rounded-xl border border-line py-2 text-center text-sm font-bold text-muted transition peer-checked:border-brand-500 peer-checked:bg-brand-50 peer-checked:text-brand-600 peer-focus-visible:ring-2 peer-focus-visible:ring-brand-500/40">
                                {{ $label }}
                            </div>
                        </label>
                    @endforeach
                </div>
            </div>

            <div>
                <div class="mb-1.5 flex items-center justify-between">
                    <label for="paid_amount" class="text-sm font-bold text-ink">Nominal Bayar (Rp)</label>
                    <button type="button" onclick="setExactAmount()" class="text-xs font-bold text-brand-600 hover:underline">
                        Uang Pas
                    </button>
                </div>
                <input type="number" id="paid_amount" name="paid_amount" min="0" step="500" required
                       value="{{ old('paid_amount', 0) }}"
                       oninput="recalculateTotals()"
                       class="field !font-bold">
            </div>

            {{-- Summary --}}
            <div>
                <div class="space-y-2 rounded-t-xl bg-soft px-4 py-3.5 text-sm">
                    <div class="flex justify-between text-muted">
                        <span>Subtotal</span>
                        <span id="summary-subtotal" class="font-bold text-ink">Rp 0</span>
                    </div>
                    <div class="flex justify-between text-muted">
                        <span>Kembalian</span>
                        <span id="summary-change" class="font-bold text-emerald-600">Rp 0</span>
                    </div>
                </div>
                <div class="border-t-2 border-dashed border-white"></div>
                <div class="flex items-center justify-between rounded-b-xl bg-soft px-4 py-3.5">
                    <span class="text-base text-ink">Total</span>
                    <span id="summary-total" class="text-xl font-black text-ink">Rp 0</span>
                </div>
            </div>

            <button type="submit" id="submit-order-btn" disabled class="btn btn-primary w-full !py-3.5">
                Bayar Sekarang
            </button>
        </form>
    </div>
</div>

@endsection
