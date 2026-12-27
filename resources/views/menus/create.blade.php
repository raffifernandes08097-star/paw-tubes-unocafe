@extends('layouts.app')

@section('title', 'Tambah Menu — Uno Cafe POS')

@section('content')
<div class="mx-auto max-w-xl space-y-5">
    <div>
        <a href="{{ route('menus.index') }}" class="text-sm font-bold text-muted hover:text-brand-600">&larr; Kembali ke daftar menu</a>
        <h1 class="page-title mt-2">Tambah Menu Baru</h1>
        <p class="page-sub">Tambahkan item minuman atau makanan baru ke katalog</p>
    </div>

    <form method="POST" action="{{ route('menus.store') }}" enctype="multipart/form-data" class="card space-y-5 p-6 sm:p-8">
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

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
            <div>
                <label class="field-label">Harga Jual (Rp)</label>
                <input type="number" name="price" value="{{ old('price') }}" required min="0" step="500" placeholder="32000" class="field">
                @error('price') <p class="field-error">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="field-label">Kuota Harian (Porsi)</label>
                <input type="number" name="daily_quota" value="{{ old('daily_quota', 20) }}" required min="0" step="1" placeholder="20" class="field">
                <p class="mt-1 text-xs text-muted">Jika kuota diisi 0, status otomatis Habis.</p>
                @error('daily_quota') <p class="field-error">{{ $message }}</p> @enderror
            </div>
        </div>

        <div>
            <label class="field-label">Foto Menu (Opsional)</label>
            <input type="file" name="image" accept=".jpg,.jpeg,.png,.webp" class="field">
            <p class="mt-1 text-xs text-muted">Format JPG, JPEG, PNG, atau WEBP (maks. 2 MB).</p>
            @error('image') <p class="field-error">{{ $message }}</p> @enderror
        </div>

        <input type="hidden" name="is_available" value="0">
        <label class="inline-flex cursor-pointer items-center gap-2.5 text-sm font-bold text-ink">
            <input type="checkbox" name="is_available" value="1"
                   {{ old('is_available', '1') == '1' ? 'checked' : '' }}
                   class="h-4 w-4 rounded border-line accent-brand-500">
            <span>Menu langsung tersedia untuk dijual</span>
        </label>

        <div class="flex items-center justify-end gap-3 border-t border-dashed border-line pt-5">
            <a href="{{ route('menus.index') }}" class="btn btn-ghost">Batal</a>
            <button type="submit" class="btn btn-primary">Simpan Menu</button>
        </div>
    </form>
</div>
@endsection