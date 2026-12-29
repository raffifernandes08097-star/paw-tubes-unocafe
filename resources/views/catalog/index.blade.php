@extends('layouts.app')

@section('title', 'Katalog Menu Publik — Uno Cafe')

@section('content')
<div class="space-y-6">

    {{-- Header + Search --}}
    <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
        <div>
            <h1 class="page-title">
                @auth Halo, {{ auth()->user()->name }} @else Selamat datang di Uno Cafe @endauth
            </h1>
            <p class="page-sub">
                Temukan kopi dan pastry favorit Anda. Status ketersediaan{{ $canSeeQuota ? ' serta kuota harian' : '' }} selalu diperbarui.
            </p>
        </div>

        <form method="GET" action="{{ route('catalog.index') }}" class="flex w-full items-center gap-3 lg:w-auto">
            @if(request('category'))
                <input type="hidden" name="category" value="{{ request('category') }}">
            @endif
            <div class="relative flex-1 lg:w-80 lg:flex-none">
                <svg class="pointer-events-none absolute left-4 top-1/2 -translate-y-1/2 text-ink" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg>
                <input type="text" name="search" value="{{ request('search') }}"
                       placeholder="Cari menu kopi, matcha, atau croissant..."
                       class="field !rounded-2xl !border-transparent !py-3 !pl-11 shadow-card">
            </div>
            <button type="submit" class="btn btn-primary !rounded-2xl !py-3">Cari</button>
            @if(request('search') || request('category'))
                <a href="{{ route('catalog.index') }}" class="btn btn-ghost !rounded-2xl !py-3">Reset</a>
            @endif
        </form>
    </div>

    {{-- Category Chips --}}
    <div class="-mx-4 flex gap-3 overflow-x-auto px-4 pb-2 sm:mx-0 sm:px-0">
        <a href="{{ route('catalog.index', array_filter(['search' => request('search')])) }}"
           class="chip {{ !request('category') ? 'chip-active' : '' }}">
            Semua ({{ method_exists($menus, 'total') ? $menus->total() : $menus->count() }})
        </a>

        @foreach($categories as $category)
            <a href="{{ route('catalog.index', array_filter(['category' => $category->id, 'search' => request('search')])) }}"
               class="chip {{ (string) request('category') === (string) $category->id ? 'chip-active' : '' }}">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 9h13v4a5 5 0 0 1-5 5H9a5 5 0 0 1-5-5V9Z"/><path d="M17 10h1.5a2 2 0 0 1 0 4H17"/></svg>
                {{ $category->name }}
            </a>
        @endforeach
    </div>

    {{-- Menu Cards Grid --}}
    @if($menus->isEmpty())
        <div class="card p-14 text-center">
            <p class="text-sm font-bold text-ink">Menu tidak ditemukan</p>
            <p class="mt-1 text-sm text-muted">Ubah kata kunci atau pilih kategori lain.</p>
        </div>
    @else
        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3 2xl:grid-cols-4">
            @foreach($menus as $menu)
                @php
                    $isInStock = method_exists($menu, 'isInStock')
                        ? $menu->isInStock()
                        : ($menu->is_available && (int) $menu->daily_quota > 0);
                @endphp

                <article class="card flex flex-col p-3">
                    <div class="relative aspect-[4/3] overflow-hidden rounded-xl bg-soft">
                        <img src="{{ $menu->image_url ?: 'https://images.unsplash.com/photo-1509042239860-f550ce710b93?auto=format&fit=crop&w=600&q=80' }}"
                             alt="{{ $menu->name }}"
                             class="h-full w-full object-cover {{ !$isInStock ? 'opacity-60 grayscale' : '' }}">

                        @if($isInStock)
                            <span class="badge badge-ok absolute right-2.5 top-2.5 bg-white/95 shadow-card">
                                Tersedia @if($canSeeQuota) &middot; Sisa {{ (int) $menu->daily_quota }} @endif
                            </span>
                        @else
                            <span class="badge badge-bad absolute right-2.5 top-2.5 bg-white/95 shadow-card">
                                Habis
                            </span>
                        @endif
                    </div>

                    <div class="flex flex-1 flex-col px-2 pb-2 pt-4">
                        <p class="text-xs font-bold text-brand-600">{{ $menu->category->name ?? 'Menu' }}</p>
                        <h2 class="mt-1 text-lg font-bold leading-snug text-ink">{{ $menu->name }}</h2>

                        @if(!empty($menu->description))
                            <p class="mt-1.5 line-clamp-2 text-sm leading-relaxed text-muted">{{ $menu->description }}</p>
                        @endif

                        <div class="mt-auto flex items-baseline justify-between gap-2 pt-4">
                            <p class="text-xl font-black text-brand-500">
                                Rp {{ number_format($menu->price, 0, ',', '.') }}
                            </p>
                            @if($canSeeQuota)
    <span class="text-xs font-semibold text-muted">
        Kuota: {{ (int) $menu->daily_quota }} porsi
    </span>
@endif
                        </div>
                    </div>
                </article>
            @endforeach
        </div>

        @if(method_exists($menus, 'hasPages') && $menus->hasPages())
            <div class="pt-2">
                {{ $menus->links() }}
            </div>
        @endif
    @endif
</div>
@endsection