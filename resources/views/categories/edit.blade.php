@extends('layouts.app')

@section('title', 'Edit Kategori — Uno Cafe POS')

@section('content')
<div class="mx-auto max-w-xl space-y-5">
    <div>
        <a href="{{ route('categories.index') }}" class="text-sm font-bold text-muted hover:text-brand-600">&larr; Kembali ke daftar kategori</a>
        <h1 class="page-title mt-2">Edit Kategori: {{ $category->name }}</h1>
    </div>

    <form method="POST" action="{{ route('categories.update', $category) }}" class="card space-y-5 p-6 sm:p-8">
        @csrf
        @method('PUT')
        <div>
            <label class="field-label">Nama Kategori</label>
            <input type="text" name="name" value="{{ old('name', $category->name) }}" required class="field">
            @error('name') <p class="field-error">{{ $message }}</p> @enderror
        </div>
        <div>
            <label class="field-label">Deskripsi</label>
            <textarea name="description" rows="3" class="field">{{ old('description', $category->description) }}</textarea>
            @error('description') <p class="field-error">{{ $message }}</p> @enderror
        </div>
        <div class="flex items-center justify-end gap-3 border-t border-dashed border-line pt-5">
            <a href="{{ route('categories.index') }}" class="btn btn-ghost">Batal</a>
            <button type="submit" class="btn btn-primary">Perbarui Kategori</button>
        </div>
    </form>
</div>
@endsection
