@extends('layouts.app')

@section('title', 'Daftar Menu — Uno Cafe POS')

@section('content')
<div class="space-y-5">
    <div class="flex flex-col justify-between gap-3 sm:flex-row sm:items-center">
        <div>
            <h1 class="page-title">Manajemen Daftar Menu</h1>
            <p class="page-sub">Atur harga, detail produk, dan ketersediaan menu harian</p>
        </div>
        @if(auth()->user()->isOwner())
            <a href="{{ route('menus.create') }}" class="btn btn-primary">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" aria-hidden="true"><path d="M12 5v14M5 12h14"/></svg>
                Tambah Menu Baru
            </a>
        @endif
    </div>

    <form method="GET" action="{{ route('menus.index') }}" class="toolbar">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama menu..." class="field flex-1">
        <select name="category" class="field sm:w-56">
            <option value="">Semua Kategori</option>
            @foreach($categories as $cat)
                <option value="{{ $cat->id }}" {{ (string) request('category') === (string) $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
            @endforeach
        </select>
        <button type="submit" class="btn btn-primary">Filter</button>
    </form>

    <div class="card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Menu</th>
                        <th>Kategori</th>
                        <th>Harga</th>
                        <th>Ketersediaan</th>
                        @if(auth()->user()->isOwner())
                            <th class="text-right">Aksi</th>
                        @endif
                    </tr>
                </thead>
                <tbody>
                    @foreach($menus as $menu)
                        <tr>
                            <td>
                                <div class="flex items-center gap-3">
                                    <img src="{{ $menu->image_url ?: 'https://images.unsplash.com/photo-1509042239860-f550ce710b93?auto=format&fit=crop&w=200&q=80' }}"
                                         alt="{{ $menu->name }}" class="h-12 w-12 shrink-0 rounded-xl bg-soft object-cover">
                                    <div class="min-w-0">
                                        <p class="font-bold text-ink">{{ $menu->name }}</p>
                                        <p class="line-clamp-1 text-xs text-muted">{{ $menu->description }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="text-muted">{{ $menu->category->name ?? '-' }}</td>
                            <td class="font-black text-brand-500">Rp {{ number_format($menu->price, 0, ',', '.') }}</td>
                            <td>
                                <form method="POST" action="{{ route('menus.toggle', $menu) }}">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" title="Klik untuk mengubah status"
                                            class="badge transition {{ $menu->is_available ? 'badge-ok hover:bg-emerald-100' : 'badge-bad hover:bg-rose-100' }}">
                                        {{ $menu->is_available ? 'Tersedia (Ubah)' : 'Habis (Ubah)' }}
                                    </button>
                                </form>
                            </td>
                            @if(auth()->user()->isOwner())
                                <td class="whitespace-nowrap text-right">
                                    <div class="inline-flex items-center gap-1.5">
                                        <a href="{{ route('menus.edit', $menu) }}" class="act act-edit">Edit</a>
                                        <form method="POST" action="{{ route('menus.destroy', $menu) }}" class="inline"
                                              onsubmit="return confirm('Hapus menu {{ $menu->name }}?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="act act-danger">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            @endif
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @if($menus->hasPages())
            <div class="border-t border-line px-5 py-3">{{ $menus->links() }}</div>
        @endif
    </div>
</div>
@endsection
