@extends('layouts.app')

@section('title', 'Daftar Menu - Uno Cafe')

@section('content')
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-6">
    <div>
        <h1 class="text-2xl font-bold text-stone-900">Master Menu & Kuota Harian</h1>
        <p class="text-sm text-stone-600">Kelola daftar menu, harga, status ketersediaan, dan kuota harian.</p>
    </div>
    <a href="{{ route('menus.create') }}" class="inline-flex items-center justify-center px-4 py-2 bg-amber-800 hover:bg-amber-900 text-white text-sm font-medium rounded-lg">
        + Tambah Menu
    </a>
</div>

<div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
    <div class="bg-white p-4 rounded-xl shadow-sm border border-stone-200">
        <p class="text-xs text-stone-500 uppercase">Total Menu</p>
        <p class="text-2xl font-bold mt-1">{{ $stats['total'] }}</p>
    </div>
    <div class="bg-white p-4 rounded-xl shadow-sm border border-stone-200">
        <p class="text-xs text-emerald-600 uppercase">Tersedia</p>
        <p class="text-2xl font-bold text-emerald-700 mt-1">{{ $stats['available'] }}</p>
    </div>
    <div class="bg-white p-4 rounded-xl shadow-sm border border-stone-200">
        <p class="text-xs text-red-600 uppercase">Habis / Nonaktif</p>
        <p class="text-2xl font-bold text-red-700 mt-1">{{ $stats['unavailable'] }}</p>
    </div>
</div>

<form method="GET" action="{{ route('menus.index') }}" class="bg-white p-4 rounded-xl shadow-sm border border-stone-200 mb-6 grid grid-cols-1 sm:grid-cols-4 gap-3">
    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama menu..." class="border border-stone-300 rounded-lg px-3 py-2 text-sm">
    <select name="category_id" class="border border-stone-300 rounded-lg px-3 py-2 text-sm">
        <option value="">Semua Kategori</option>
        @foreach ($categories as $category)
            <option value="{{ $category->id }}" @selected(request('category_id') == $category->id)>{{ $category->name }}</option>
        @endforeach
    </select>
    <select name="status" class="border border-stone-300 rounded-lg px-3 py-2 text-sm">
        <option value="">Semua Status</option>
        <option value="available" @selected(request('status') === 'available')>Tersedia</option>
        <option value="unavailable" @selected(request('status') === 'unavailable')>Habis</option>
    </select>
    <div class="flex gap-2">
        <button type="submit" class="flex-1 bg-stone-800 text-white rounded-lg px-3 py-2 text-sm hover:bg-stone-900">Filter</button>
        <a href="{{ route('menus.index') }}" class="px-3 py-2 text-sm border border-stone-300 rounded-lg hover:bg-stone-100">Reset</a>
    </div>
</form>

<div class="bg-white rounded-xl shadow-sm border border-stone-200 overflow-x-auto">
    <table class="w-full text-sm text-left">
        <thead class="bg-stone-50 border-b border-stone-200 text-stone-600 uppercase text-xs">
            <tr>
                <th class="px-4 py-3">Menu</th>
                <th class="px-4 py-3">Kategori</th>
                <th class="px-4 py-3">Harga</th>
                <th class="px-4 py-3">Kuota Harian</th>
                <th class="px-4 py-3">Status</th>
                <th class="px-4 py-3 text-right">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-stone-200">
            @forelse ($menus as $menu)
                <tr>
                    <td class="px-4 py-3 font-medium text-stone-900 flex items-center gap-3">
                        @if ($menu->image)
                            <img src="{{ asset('storage/' . $menu->image) }}" alt="{{ $menu->name }}" class="w-10 h-10 rounded object-cover">
                        @endif
                        <span>{{ $menu->name }}</span>
                    </td>
                    <td class="px-4 py-3">{{ $menu->category->name ?? 'Umum' }}</td>
                    <td class="px-4 py-3">{{ $menu->formatted_price }}</td>
                    <td class="px-4 py-3">
                        <form action="{{ route('menus.toggle-availability', $menu) }}" method="POST" class="flex items-center gap-2">
                            @csrf
                            @method('PATCH')
                            <input type="number" name="daily_quota" value="{{ $menu->daily_quota }}" min="0" class="w-20 border border-stone-300 rounded px-2 py-1 text-xs">
                            <button type="submit" class="px-2 py-1 bg-amber-100 text-amber-900 rounded text-xs hover:bg-amber-200">Update</button>
                        </form>
                    </td>
                    <td class="px-4 py-3">
                        <form action="{{ route('menus.toggle-availability', $menu) }}" method="POST">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="px-2.5 py-1 rounded-full text-xs font-medium {{ $menu->isInStock() ? 'bg-emerald-100 text-emerald-800' : 'bg-red-100 text-red-800' }}">
                                {{ $menu->isInStock() ? 'Tersedia' : 'Habis' }}
                            </button>
                        </form>
                    </td>
                    <td class="px-4 py-3 text-right space-x-2">
                        <a href="{{ route('menus.edit', $menu) }}" class="text-amber-800 hover:underline">Edit</a>
                        <form action="{{ route('menus.destroy', $menu) }}" method="POST" class="inline" onsubmit="return confirm('Hapus menu ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-600 hover:underline">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="px-4 py-8 text-center text-stone-500">Belum ada data menu.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-4">
    {{ $menus->links() }}
</div>
@endsection