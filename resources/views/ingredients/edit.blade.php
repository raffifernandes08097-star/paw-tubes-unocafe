@extends('layouts.app')

@section('title', 'Edit Bahan Baku — Uno Cafe POS')

@section('content')
<div class="mx-auto max-w-xl space-y-5">
    <div>
        <a href="{{ route('ingredients.index') }}" class="text-sm font-bold text-muted hover:text-brand-600">&larr; Kembali ke stok bahan baku</a>
        <h1 class="page-title mt-2">Edit Bahan Baku: {{ $ingredient->name }}</h1>
    </div>

    <form method="POST" action="{{ route('ingredients.update', $ingredient) }}" class="card space-y-5 p-6 sm:p-8">
        @csrf
        @method('PUT')
        <div>
            <label class="field-label">Nama Bahan Baku</label>
            <input type="text" name="name" value="{{ old('name', $ingredient->name) }}" required class="field">
            @error('name') <p class="field-error">{{ $message }}</p> @enderror
        </div>
        <div>
            <label class="field-label">Satuan Ukur</label>
            <input type="text" name="unit" value="{{ old('unit', $ingredient->unit) }}" required class="field">
            @error('unit') <p class="field-error">{{ $message }}</p> @enderror
        </div>
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
            <div>
                <label class="field-label">Stok Saat Ini</label>
                <input type="number" name="stock" step="0.01" min="0" value="{{ old('stock', (float) $ingredient->stock) }}" required class="field">
                @error('stock') <p class="field-error">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="field-label">Batas Stok Minimum</label>
                <input type="number" name="minimum_stock" step="0.01" min="0" value="{{ old('minimum_stock', (float) $ingredient->minimum_stock) }}" required class="field">
                @error('minimum_stock') <p class="field-error">{{ $message }}</p> @enderror
            </div>
        </div>
        <div class="flex items-center justify-end gap-3 border-t border-dashed border-line pt-5">
            <a href="{{ route('ingredients.index') }}" class="btn btn-ghost">Batal</a>
            <button type="submit" class="btn btn-primary">Perbarui Bahan Baku</button>
        </div>
    </form>
</div>
@endsection
