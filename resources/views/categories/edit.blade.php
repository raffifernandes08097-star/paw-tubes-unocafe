@extends('layouts.app')

@section('title', 'Edit Kategori Menu')

@section('content')
<div class="max-w-xl mx-auto bg-white p-6 rounded-xl shadow-sm border border-stone-200">
    <div class="mb-5">
        <h1 class="text-xl font-bold text-stone-900">Edit Kategori Menu</h1>
        <p class="text-sm text-stone-500">Perbarui informasi kategori <strong>{{ $category->name }}</strong>.</p>
    </div>

    <form action="{{ route('categories.update', $category) }}" method="POST" class="space-y-4">
        @csrf
        @method('PUT')

        <div>
            <label for="name" class="block text-sm font-medium text-stone-700 mb-1">
                Nama Kategori <span class="text-rose-600">*</span>
            </label>
            <input type="text" id="name" name="name" value="{{ old('name', $category->name) }}"
                   class="w-full rounded-lg border border-stone-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-amber-600">
            @error('name')
                <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="description" class="block text-sm font-medium text-stone-700 mb-1">
                Deskripsi (Opsional)
            </label>
            <textarea id="description" name="description" rows="3"
                      class="w-full rounded-lg border border-stone-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-amber-600">{{ old('description', $category->description) }}</textarea>
            @error('description')
                <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex items-center justify-end gap-2 pt-2">
            <a href="{{ route('categories.index') }}"
               class="px-4 py-2 rounded-lg border border-stone-300 text-stone-700 hover:bg-stone-100 text-sm font-medium">
                Batal
            </a>
            <button type="submit"
                    class="px-4 py-2 rounded-lg bg-amber-800 hover:bg-amber-700 text-white text-sm font-medium">
                Perbarui Kategori
            </button>
        </div>
    </form>
</div>
@endsection