@extends('layouts.app')

@section('title', 'Tambah Menu — Uno Cafe POS')

@section('content')
<div class="mx-auto max-w-xl space-y-5">
    <div>
        <a href="{{ route('menus.index') }}" class="text-sm font-bold text-muted hover:text-brand-600">&larr; Kembali ke daftar menu</a>
        <h1 class="page-title mt-2">Tambah Menu Baru</h1>
        <p class="page-sub">Tambahkan item minuman atau makanan baru ke katalog</p>
    </div>

    <form method="POST" action="{{ route('menus.store') }}" class="card space-y-5 p-6 sm:p-8">
        @csrf
        <div>
            <label class="field-label">Kategori Menu</label>
            <select name="category_id" required class="field">
                <option value="">-- Pilih Kategori --</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" {{ (string) old('category_id') === (string) $category->id ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
            @error('category_id') <p class="field-error">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="field-label">Nama Menu</label>
            <input type="text" name="name" value="{{ old('name') }}" required placeholder="Contoh: Caramel Macchiato" class="field">
            @error('name') <p class="field-error">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="field-label">Harga Jual (Rp)</label>
            <input type="number" name="price" value="{{ old('price') }}" required min="0" step="500" placeholder="32000" class="field">
            @error('price') <p class="field-error">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="field-label">URL Gambar Produk (Opsional)</label>
            <input type="url" name="image_url" value="{{ old('image_url') }}" placeholder="https://..." class="field">
            @error('image_url') <p class="field-error">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="field-label">Deskripsi Singkat</label>
            <textarea name="description" rows="2" class="field">{{ old('description') }}</textarea>
            @error('description') <p class="field-error">{{ $message }}</p> @enderror
        </div>

        <label class="inline-flex cursor-pointer items-center gap-2.5 text-sm font-bold text-ink">
            <input type="checkbox" name="is_available" value="1" checked class="h-4 w-4 rounded border-line accent-brand-500">
            <span>Menu langsung tersedia untuk dijual</span>
        </label>

        <div class="flex items-center justify-end gap-3 border-t border-dashed border-line pt-5">
            <a href="{{ route('menus.index') }}" class="btn btn-ghost">Batal</a>
            <button type="submit" class="btn btn-primary">Simpan Menu</button>
        </div>
    </form>
</div>
@endsection
