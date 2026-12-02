@extends('layouts.app')

@section('title', 'Tambah Akun Pengguna')

@section('content')
<div class="max-w-xl mx-auto bg-white p-6 rounded-xl shadow-sm border border-stone-200">
    <div class="mb-5">
        <h1 class="text-xl font-bold text-stone-900">Tambah Akun Pengguna Baru</h1>
        <p class="text-sm text-stone-500">Daftarkan akun staf kasir atau pemilik baru untuk Uno Cafe.</p>
    </div>

    <form action="{{ route('users.store') }}" method="POST" class="space-y-4">
        @csrf

        <div>
            <label for="branch_id" class="block text-sm font-medium text-stone-700 mb-1">Cabang Gerai</label>
            <select id="branch_id" name="branch_id"
                    class="w-full rounded-lg border border-stone-300 px-3 py-2 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-amber-600">
                @foreach($branches as $branch)
                    <option value="{{ $branch->id }}" @selected(old('branch_id') == $branch->id)>
                        {{ $branch->name }}
                    </option>
                @endforeach
            </select>
            @error('branch_id')
                <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="name" class="block text-sm font-medium text-stone-700 mb-1">Nama Lengkap</label>
            <input type="text" id="name" name="name" value="{{ old('name') }}" required
                   placeholder="Contoh: Kasir Shift Malam"
                   class="w-full rounded-lg border border-stone-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-amber-600">
            @error('name')
                <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="email" class="block text-sm font-medium text-stone-700 mb-1">Email</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}" required
                   placeholder="kasir2@unocafe.id"
                   class="w-full rounded-lg border border-stone-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-amber-600">
            @error('email')
                <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="role" class="block text-sm font-medium text-stone-700 mb-1">Peran (Role)</label>
            <select id="role" name="role"
                    class="w-full rounded-lg border border-stone-300 px-3 py-2 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-amber-600">
                <option value="staff" @selected(old('role') === 'staff')>Staf (Kasir / Barista)</option>
                <option value="owner" @selected(old('role') === 'owner')>Pemilik (Owner)</option>
            </select>
            @error('role')
                <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="password" class="block text-sm font-medium text-stone-700 mb-1">Kata Sandi</label>
            <input type="password" id="password" name="password" required
                   placeholder="Minimal 6 karakter"
                   class="w-full rounded-lg border border-stone-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-amber-600">
            @error('password')
                <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex items-center justify-end gap-2 pt-2">
            <a href="{{ route('users.index') }}"
               class="px-4 py-2 rounded-lg border border-stone-300 text-stone-700 hover:bg-stone-100 text-sm font-medium">
                Batal
            </a>
            <button type="submit"
                    class="px-4 py-2 rounded-lg bg-amber-800 hover:bg-amber-700 text-white text-sm font-medium">
                Simpan Pengguna
            </button>
        </div>
    </form>
</div>
@endsection