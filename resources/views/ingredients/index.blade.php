@extends('layouts.app')

@section('title', 'Stok Bahan Baku - Uno Cafe')

@section('content')
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-6">
    <div>
        <h1 class="text-2xl font-bold text-stone-900">Manajemen Stok Bahan Baku</h1>
        <p class="text-sm text-stone-600">Pantau sisa stok harian dan peringatan batas minimum bahan baku.</p>
    </div>
    <a href="{{ route('ingredients.create') }}" class="inline-flex items-center justify-center px-4 py-2 bg-amber-800 hover:bg-amber-900 text-white text-sm font-medium rounded-lg">
        + Tambah Bahan Baku
    </a>
</div>

<div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
    <div class="bg-white p-4 rounded-xl shadow-sm border border-stone-200">
        <p class="text-xs text-stone-500 uppercase">Total Bahan Baku</p>
        <p class="text-2xl font-bold mt-1">{{ $stats['total'] }}</p>
    </div>
    <div class="bg-white p-4 rounded-xl shadow-sm border border-stone-200">
        <p class="text-xs text-emerald-600 uppercase">Stok Aman</p>
        <p class="text-2xl font-bold text-emerald-700 mt-1">{{ $stats['safe'] }}</p>
    </div>
    <div class="bg-white p-4 rounded-xl shadow-sm border border-stone-200">
        <p class="text-xs text-red-600 uppercase">Stok Menipis / Habis</p>
        <p class="text-2xl font-bold text-red-700 mt-1">{{ $stats['low'] }}</p>
    </div>
</div>

<form method="GET" action="{{ route('ingredients.index') }}" class="bg-white p-4 rounded-xl shadow-sm border border-stone-200 mb-6 grid grid-cols-1 sm:grid-cols-3 gap-3">
    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama bahan baku..." class="border border-stone-300 rounded-lg px-3 py-2 text-sm">
    <select name="status" class="border border-stone-300 rounded-lg px-3 py-2 text-sm">
        <option value="">Semua Status Stok</option>
        <option value="safe" @selected(request('status') === 'safe')>Stok Aman</option>
        <option value="low" @selected(request('status') === 'low')>Stok Menipis / Habis</option>
    </select>
    <div class="flex gap-2">
        <button type="submit" class="flex-1 bg-stone-800 text-white rounded-lg px-3 py-2 text-sm hover:bg-stone-900">Filter</button>
        <a href="{{ route('ingredients.index') }}" class="px-3 py-2 text-sm border border-stone-300 rounded-lg hover:bg-stone-100">Reset</a>
    </div>
</form>

<div class="bg-white rounded-xl shadow-sm border border-stone-200 overflow-x-auto">
    <table class="w-full text-sm text-left">
        <thead class="bg-stone-50 border-b border-stone-200 text-stone-600 uppercase text-xs">
            <tr>
                <th class="px-4 py-3">Nama Bahan</th>
                <th class="px-4 py-3">Stok Saat Ini</th>
                <th class="px-4 py-3">Minimum Stok</th>
                <th class="px-4 py-3">Status</th>
                <th class="px-4 py-3">Update Stok Harian</th>
                <th class="px-4 py-3 text-right">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-stone-200">
            @forelse ($ingredients as $ingredient)
                <tr>
                    <td class="px-4 py-3 font-medium text-stone-900">{{ $ingredient->name }}</td>
                    <td class="px-4 py-3">{{ (float) $ingredient->stock }} {{ $ingredient->unit }}</td>
                    <td class="px-4 py-3">{{ (float) $ingredient->minimum_stock }} {{ $ingredient->unit }}</td>
                    <td class="px-4 py-3">
                        @if ($ingredient->isOutOfStock())
                            <span class="px-2.5 py-1 rounded-full text-xs font-medium bg-red-100 text-red-800">Habis</span>
                        @elseif ($ingredient->isLowStock())
                            <span class="px-2.5 py-1 rounded-full text-xs font-medium bg-amber-100 text-amber-800">Stok Menipis</span>
                        @else
                            <span class="px-2.5 py-1 rounded-full text-xs font-medium bg-emerald-100 text-emerald-800">Aman</span>
                        @endif
                    </td>
                    <td class="px-4 py-3">
                        <form action="{{ route('ingredients.update-stock', $ingredient) }}" method="POST" class="flex items-center gap-2">
                            @csrf
                            @method('PATCH')
                            <input type="number" name="stock" value="{{ (float) $ingredient->stock }}" min="0" step="0.01" class="w-24 border border-stone-300 rounded px-2 py-1 text-xs">
                            <button type="submit" class="px-2 py-1 bg-amber-100 text-amber-900 rounded text-xs hover:bg-amber-200">Simpan</button>
                        </form>
                    </td>
                    <td class="px-4 py-3 text-right space-x-2">
                        <a href="{{ route('ingredients.edit', $ingredient) }}" class="text-amber-800 hover:underline">Edit</a>
                        <form action="{{ route('ingredients.destroy', $ingredient) }}" method="POST" class="inline" onsubmit="return confirm('Hapus bahan baku ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-600 hover:underline">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="px-4 py-8 text-center text-stone-500">Belum ada data bahan baku.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-4">
    {{ $ingredients->links() }}
</div>
@endsection