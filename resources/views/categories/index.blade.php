@extends('layouts.app')

@section('title', 'Master Kategori Menu')

@section('content')
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-6">
    <div>
        <h1 class="text-2xl font-bold text-stone-900">Master Kategori Menu</h1>
        <p class="text-sm text-stone-500">Kelola pengelompokan menu Uno Cafe (Es Krim, Kopi, Non-Kopi, Topping).</p>
    </div>
    <a href="{{ route('categories.create') }}"
       class="inline-flex items-center justify-center bg-amber-800 hover:bg-amber-700 text-white font-medium px-4 py-2 rounded-lg text-sm transition">
        + Tambah Kategori
    </a>
</div>

<div class="bg-white rounded-xl shadow-sm border border-stone-200 overflow-x-auto">
    <table class="w-full text-sm text-left">
        <thead class="bg-stone-100 text-stone-700 border-b border-stone-200">
            <tr>
                <th class="px-4 py-3 w-12">No</th>
                <th class="px-4 py-3">Nama Kategori</th>
                <th class="px-4 py-3">Deskripsi</th>
                <th class="px-4 py-3 text-center">Jumlah Menu</th>
                <th class="px-4 py-3 text-right">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-stone-200">
            @forelse($categories as $index => $category)
                <tr class="hover:bg-stone-50">
                    <td class="px-4 py-3 text-stone-500">{{ $index + 1 }}</td>
                    <td class="px-4 py-3 font-semibold text-stone-900">{{ $category->name }}</td>
                    <td class="px-4 py-3 text-stone-600">{{ $category->description ?: '-' }}</td>
                    <td class="px-4 py-3 text-center">
                        <span class="inline-block bg-amber-100 text-amber-900 text-xs font-semibold px-2.5 py-0.5 rounded-full">
                            {{ $category->menus_count }} menu
                        </span>
                    </td>
                    <td class="px-4 py-3 text-right space-x-2 whitespace-nowrap">
                        <a href="{{ route('categories.edit', $category) }}"
                           class="inline-block bg-stone-200 hover:bg-stone-300 text-stone-800 px-3 py-1 rounded text-xs font-medium">
                            Edit
                        </a>
                        <form action="{{ route('categories.destroy', $category) }}" method="POST" class="inline"
                              onsubmit="return confirm('Yakin ingin menghapus kategori {{ $category->name }}?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                    class="bg-rose-600 hover:bg-rose-500 text-white px-3 py-1 rounded text-xs font-medium">
                                Hapus
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="px-4 py-8 text-center text-stone-500">
                        Belum ada data kategori. Klik tombol <strong>+ Tambah Kategori</strong> untuk memulai.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection