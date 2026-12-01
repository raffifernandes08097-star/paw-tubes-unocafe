@extends('layouts.app')

@section('title', 'Edit Bahan Baku - Uno Cafe')

@section('content')
<div class="max-w-xl mx-auto bg-white p-6 rounded-xl shadow-sm border border-stone-200">
    <h1 class="text-xl font-bold mb-4">Edit Bahan Baku: {{ $ingredient->name }}</h1>

    @if ($errors->any())
        <div class="mb-4 p-3 rounded-lg bg-red-50 border border-red-200 text-red-700 text-sm">
            <ul class="list-disc list-inside">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('ingredients.update', $ingredient) }}" method="POST" class="space-y-4">
        @csrf
        @method('PUT')

        <div>
            <label class="block text-sm font-medium mb-1">Nama Bahan Baku</label>
            <input type="text" name="name" value="{{ old('name', $ingredient->name) }}" required class="w-full border border-stone-300 rounded-lg px-3 py-2 text-sm">
        </div>

        <div>
            <label class="block text-sm font-medium mb-1">Satuan</label>
            <input type="text" name="unit" value="{{ old('unit', $ingredient->unit) }}" required class="w-full border border-stone-300 rounded-lg px-3 py-2 text-sm">
        </div>

        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium mb-1">Stok Saat Ini</label>
                <input type="number" name="stock" value="{{ old('stock', (float) $ingredient->stock) }}" min="0" step="0.01" required class="w-full border border-stone-300 rounded-lg px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">Batas Minimum Stok</label>
                <input type="number" name="minimum_stock" value="{{ old('minimum_stock', (float) $ingredient->minimum_stock) }}" min="0" step="0.01" required class="w-full border border-stone-300 rounded-lg px-3 py-2 text-sm">
            </div>
        </div>

        <div class="flex justify-end gap-2 pt-2">
            <a href="{{ route('ingredients.index') }}" class="px-4 py-2 text-sm border border-stone-300 rounded-lg">Batal</a>
            <button type="submit" class="px-4 py-2 text-sm bg-amber-800 text-white rounded-lg hover:bg-amber-900">Perbarui Bahan</button>
        </div>
    </form>
</div>
@endsection