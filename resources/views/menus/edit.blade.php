@extends('layouts.app')

@section('title', 'Edit Menu - Uno Cafe')

@section('content')
<div class="max-w-xl mx-auto bg-white p-6 rounded-xl shadow-sm border border-stone-200">
    <h1 class="text-xl font-bold mb-4">Edit Menu: {{ $menu->name }}</h1>

    @if ($errors->any())
        <div class="mb-4 p-3 rounded-lg bg-red-50 border border-red-200 text-red-700 text-sm">
            <ul class="list-disc list-inside">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('menus.update', $menu) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
        @csrf
        @method('PUT')

        <div>
            <label class="block text-sm font-medium mb-1">Nama Menu</label>
            <input type="text" name="name" value="{{ old('name', $menu->name) }}" required class="w-full border border-stone-300 rounded-lg px-3 py-2 text-sm">
        </div>

        <div>
            <label class="block text-sm font-medium mb-1">Kategori</label>
            @if ($categories->isNotEmpty())
                <select name="category_id" required class="w-full border border-stone-300 rounded-lg px-3 py-2 text-sm">
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" @selected(old('category_id', $menu->category_id) == $category->id)>{{ $category->name }}</option>
                    @endforeach
                </select>
            @else
                <input type="number" name="category_id" value="{{ old('category_id', $menu->category_id) }}" min="1" class="w-full border border-stone-300 rounded-lg px-3 py-2 text-sm">
            @endif
        </div>

        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium mb-1">Harga (Rp)</label>
                <input type="number" name="price" value="{{ old('price', $menu->price) }}" min="0" step="100" required class="w-full border border-stone-300 rounded-lg px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">Kuota Harian</label>
                <input type="number" name="daily_quota" value="{{ old('daily_quota', $menu->daily_quota) }}" min="0" required class="w-full border border-stone-300 rounded-lg px-3 py-2 text-sm">
            </div>
        </div>

        <div>
            <label class="block text-sm font-medium mb-1">Ganti Foto Menu (Opsional)</label>
            <input type="file" name="image" accept="image/*" class="w-full text-sm">
        </div>

        <div class="flex items-center gap-2">
            <input type="checkbox" id="is_available" name="is_available" value="1" @checked(old('is_available', $menu->is_available)) class="rounded border-stone-300">
            <label for="is_available" class="text-sm">Tersedia untuk dijual hari ini</label>
        </div>

        <div class="flex justify-end gap-2 pt-2">
            <a href="{{ route('menus.index') }}" class="px-4 py-2 text-sm border border-stone-300 rounded-lg">Batal</a>
            <button type="submit" class="px-4 py-2 text-sm bg-amber-800 text-white rounded-lg hover:bg-amber-900">Perbarui Menu</button>
        </div>
    </form>
</div>
@endsection