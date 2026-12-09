@extends('layouts.app')

@section('title', 'Tambah Kategori — Uno Cafe POS')

@section('content')
<div class="mx-auto max-w-xl space-y-5">
    <div>
        <a href="{{ route('categories.index') }}" class="text-sm font-bold text-muted hover:text-brand-600">&larr; Kembali ke daftar kategori</a>
        <h1 class="page-title mt-2">Tambah Kategori Menu</h1>
        <p class="page-sub">Tambahkan kategori baru untuk katalog dan POS</p>
    </div>

    <form method="POST" action="{{ route('categories.store') }}" class="card space-y-5 p-6 sm:p-8">
        @csrf
        <div>
            <label class="field-label">Nama Kategori</label>
            <input type="text" name="name" value="{{ old('name') }}" required placeholder="Contoh: Manual Brew" class="field">
            @error('name') <p class="field-error">{{ $message }}</p> @enderror
        </div>
        <div>
            <label class="field-label">Deskripsi (Opsional)</label>
            <textarea name="description" rows="3" class="field">{{ old('description') }}</textarea>
            @error('description') <p class="field-error">{{ $message }}</p> @enderror
        </div>
        <div class="flex items-center justify-end gap-3 border-t border-dashed border-line pt-5">
            <a href="{{ route('categories.index') }}" class="btn btn-ghost">Batal</a>
            <button type="submit" class="btn btn-primary">Simpan Kategori</button>
        </div>
    </form>
</div>
@endsection
