@extends('layouts.app')

@section('title', 'Katalog Menu Uno Cafe')

@section('content')
{{-- Header / Banner Katalog --}}
<div class="bg-gradient-to-r from-amber-950 via-amber-900 to-stone-900 text-white rounded-2xl p-6 sm:p-8 mb-6 shadow">
    <span class="inline-block bg-amber-500/20 border border-amber-400/40 text-amber-200 text-xs font-semibold px-3 py-1 rounded-full mb-2">
        Katalog Publik • Update Stok Real-Time
    </span>
    <h1 class="text-2xl sm:text-3xl font-bold tracking-tight">Menu Uno Cafe</h1>
    <p class="text-amber-100/80 text-sm sm:text-base mt-1 max-w-2xl">
        Cek daftar es krim, kopi, dan minuman favoritmu beserta status ketersediaan porsi hari ini sebelum memesan di kasir.
    </p>
</div>

{{-- Form Pencarian, Filter Kategori & Sorting --}}
<form method="GET" action="{{ route('catalog.index') }}"
      class="bg-white p-4 rounded-xl shadow-sm border border-stone-200 mb-6">
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
        {{-- Search Nama Menu --}}
        <div>
            <label for="search" class="block text-xs font-medium text-stone-600 mb-1">Cari Menu</label>
            <input type="text" id="search" name="search" value="{{ request('search') }}"
                   placeholder="Ketik nama menu..."
                   class="w-full rounded-lg border border-stone-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-amber-600">
        </div>

        {{-- Filter Kategori --}}
        <div>
            <label for="category" class="block text-xs font-medium text-stone-600 mb-1">Kategori</label>
            <select id="category" name="category"
                    class="w-full rounded-lg border border-stone-300 px-3 py-2 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-amber-600">
                <option value="">Semua Kategori</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" @selected((string) request('category') === (string) $category->id)>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
        </div>

        {{-- Sorting Harga & Stok --}}
        <div>
            <label for="sort" class="block text-xs font-medium text-stone-600 mb-1">Urutkan</label>
            <select id="sort" name="sort"
                    class="w-full rounded-lg border border-stone-300 px-3 py-2 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-amber-600">
                <option value="">Default (Tersedia & A-Z)</option>
                <option value="price_asc" @selected(request('sort') === 'price_asc')>Harga: Termurah ke Termahal</option>
                <option value="price_desc" @selected(request('sort') === 'price_desc')>Harga: Termahal ke Termurah</option>
                <option value="stock_desc" @selected(request('sort') === 'stock_desc')>Stok Tersedia Terbanyak</option>
            </select>
        </div>

        {{-- Tombol Terapkan & Reset --}}
        <div class="flex items-end gap-2">
            <button type="submit"
                    class="flex-1 bg-amber-800 hover:bg-amber-700 text-white font-medium py-2 px-4 rounded-lg text-sm transition">
                Terapkan
            </button>
            @if(request()->hasAny(['search', 'category', 'sort']))
                <a href="{{ route('catalog.index') }}"
                   class="px-3 py-2 rounded-lg border border-stone-300 text-stone-700 hover:bg-stone-100 text-sm">
                    Reset
                </a>
            @endif
        </div>
    </div>

    {{-- Quick Filter Pills Kategori --}}
    @if($categories->isNotEmpty())
        <div class="flex flex-wrap items-center gap-2 mt-4 pt-3 border-t border-stone-100">
            <span class="text-xs text-stone-500 mr-1">Kategori cepat:</span>
            <a href="{{ route('catalog.index', request()->except(['category', 'page'])) }}"
               class="text-xs px-3 py-1 rounded-full border transition {{ !request('category') ? 'bg-amber-800 text-white border-amber-800' : 'bg-stone-100 text-stone-700 border-stone-200 hover:bg-stone-200' }}">
                Semua
            </a>
            @foreach($categories as $category)
                <a href="{{ route('catalog.index', array_merge(request()->except('page'), ['category' => $category->id])) }}"
                   class="text-xs px-3 py-1 rounded-full border transition {{ (string) request('category') === (string) $category->id ? 'bg-amber-800 text-white border-amber-800' : 'bg-stone-100 text-stone-700 border-stone-200 hover:bg-stone-200' }}">
                    {{ $category->name }}
                </a>
            @endforeach
        </div>
    @endif
</form>

{{-- Grid Kartu Menu Responsif --}}
<div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-5">
    @forelse($menus as $menu)
        @php
            $tersedia = $menu->is_available && $menu->daily_quota > 0;
        @endphp

        <div class="bg-white rounded-xl shadow-sm border border-stone-200 overflow-hidden flex flex-col justify-between transition hover:shadow-md {{ !$tersedia ? 'opacity-75' : '' }}">
            <div>
                {{-- Gambar Menu --}}
                <div class="relative h-44 bg-stone-200">
                    @if($menu->image)
                        <img src="{{ asset('storage/' . $menu->image) }}"
                             alt="{{ $menu->name }}"
                             class="w-full h-full object-cover {{ !$tersedia ? 'grayscale' : '' }}">
                    @else
                        <div class="w-full h-full flex items-center justify-center bg-amber-100/70 text-amber-800 font-semibold text-sm">
                            Uno Cafe Menu
                        </div>
                    @endif

                    {{-- Badge Status Ketersediaan --}}
                    <span class="absolute top-3 right-3 text-xs font-bold px-2.5 py-1 rounded-full shadow-sm
                        {{ $tersedia ? 'bg-emerald-600 text-white' : 'bg-rose-600 text-white' }}">
                        {{ $tersedia ? 'Tersedia (' . $menu->daily_quota . ')' : 'Habis' }}
                    </span>
                </div>

                {{-- Detail Kategori & Nama Menu --}}
                <div class="p-4">
                    <span class="text-xs font-medium text-amber-800 bg-amber-100 px-2 py-0.5 rounded">
                        {{ $menu->category->name ?? 'Tanpa Kategori' }}
                    </span>
                    <h2 class="text-base font-bold text-stone-900 mt-2 line-clamp-1">
                        {{ $menu->name }}
                    </h2>
                </div>
            </div>

            {{-- Footer Harga --}}
            <div class="px-4 pb-4 pt-2 border-t border-stone-100 flex items-center justify-between">
                <span class="text-lg font-extrabold text-stone-900">
                    Rp {{ number_format($menu->price, 0, ',', '.') }}
                </span>
                <span class="text-xs {{ $tersedia ? 'text-emerald-700 font-medium' : 'text-rose-600 font-medium' }}">
                    {{ $tersedia ? 'Siap dipesan' : 'Stok kosong' }}
                </span>
            </div>
        </div>
    @empty
        <div class="col-span-full bg-white rounded-xl border border-stone-200 p-10 text-center">
            <p class="text-stone-700 font-semibold">Menu tidak ditemukan.</p>
            <p class="text-sm text-stone-500 mt-1">Coba ubah kata kunci pencarian atau pilih kategori lain.</p>
        </div>
    @endforelse
</div>

{{-- Pagination --}}
<div class="mt-6">
    {{ $menus->links() }}
</div>
@endsection