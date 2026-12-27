@extends('layouts.app')

@section('title', 'Edit Menu — Uno Cafe POS')

@section('content')
<div class="mx-auto max-w-xl space-y-5">
    <div>
        <a href="{{ route('menus.index') }}" class="text-sm font-bold text-muted hover:text-brand-600">&larr; Kembali ke daftar menu</a>
        <h1 class="page-title mt-2">Edit Menu: {{ $menu->name }}</h1>
    </div>

    <form method="POST" action="{{ route('menus.update', $menu) }}" enctype="multipart/form-data" class="card space-y-5 p-6 sm:p-8">
        @csrf
        @method('PUT')

        <div>
            <label class="field-label">Kategori Menu</label>
            <select name="category_id" required class="field">
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" {{ (string) old('category_id', $menu->category_id) === (string) $category->id ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
            @error('category_id') <p class="field-error">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="field-label">Nama Menu</label>
            <input type="text" name="name" value="{{ old('name', $menu->name) }}" required class="field">
            @error('name') <p class="field-error">{{ $message }}</p> @enderror
        </div>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
            <div>
                <label class="field-label">Harga Jual (Rp)</label>
                <input type="number" name="price" value="{{ old('price', (int) $menu->price) }}" required min="0" step="500" class="field">
                @error('price') <p class="field-error">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="field-label">Kuota Harian (Porsi)</label>
                <input type="number" name="daily_quota" value="{{ old('daily_quota', $menu->daily_quota) }}" required min="0" step="1" class="field">
                <p class="mt-1 text-xs text-muted">Jika kuota diisi 0, status otomatis Habis.</p>
                @error('daily_quota') <p class="field-error">{{ $message }}</p> @enderror
            </div>
        </div>

        <div>
            <label class="field-label">Foto Menu (Opsional)</label>
            @if($menu->image_url)
                <img src="{{ $menu->image_url }}" alt="{{ $menu->name }}" class="mb-2 h-20 w-20 rounded-xl bg-soft object-cover">
            @endif
            <input type="file" name="image" accept=".jpg,.jpeg,.png,.webp" class="field">
            <p class="mt-1 text-xs text-muted">Kosongkan jika tidak ingin mengganti foto (JPG/JPEG/PNG/WEBP, maks. 2 MB).</p>
            @error('image') <p class="field-error">{{ $message }}</p> @enderror
        </div>

        <input type="hidden" name="is_available" value="0">
        <label class="inline-flex cursor-pointer items-center gap-2.5 text-sm font-bold text-ink">
            <input type="checkbox" name="is_available" value="1"
                   {{ old('is_available', $menu->is_available ? '1' : '0') == '1' ? 'checked' : '' }}
                   class="h-4 w-4 rounded border-line accent-brand-500">
            <span>Menu tersedia</span>
        </label>

        <div class="flex items-center justify-end gap-3 border-t border-dashed border-line pt-5">
            <a href="{{ route('menus.index') }}" class="btn btn-ghost">Batal</a>
            <button type="submit" class="btn btn-primary">Perbarui Menu</button>
        </div>
    </form>
</div>
@endsection