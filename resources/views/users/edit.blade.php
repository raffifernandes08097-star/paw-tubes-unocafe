@extends('layouts.app')

@section('title', 'Edit Pengguna — Uno Cafe POS')

@section('content')
<div class="mx-auto max-w-xl space-y-5">
    <div>
        <a href="{{ route('users.index') }}" class="text-sm font-bold text-muted hover:text-brand-600">&larr; Kembali ke daftar pengguna</a>
        <h1 class="page-title mt-2">Edit Pengguna: {{ $user->name }}</h1>
        <p class="page-sub">Kosongkan kolom password jika tidak ingin mengganti kata sandi</p>
    </div>

    <form method="POST" action="{{ route('users.update', $user) }}" class="card space-y-5 p-6 sm:p-8">
        @csrf
        @method('PUT')

        <div>
            <label class="field-label">Nama Lengkap</label>
            <input type="text" name="name" value="{{ old('name', $user->name) }}" required class="field">
            @error('name') <p class="field-error">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="field-label">Alamat Email</label>
            <input type="email" name="email" value="{{ old('email', $user->email) }}" required class="field">
            @error('email') <p class="field-error">{{ $message }}</p> @enderror
        </div>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
            <div>
                <label class="field-label">Peran (Role)</label>
                <select name="role" required class="field">
                    <option value="staff" {{ old('role', $user->role) === 'staff' ? 'selected' : '' }}>Staff (Kasir / Barista)</option>
                    <option value="owner" {{ old('role', $user->role) === 'owner' ? 'selected' : '' }}>Owner (Pemilik)</option>
                </select>
                @error('role') <p class="field-error">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="field-label">Penempatan Cabang</label>
                <select name="branch_id" class="field">
                    <option value="">-- Pilih Cabang --</option>
                    @foreach($branches as $branch)
                        <option value="{{ $branch->id }}" {{ (string) old('branch_id', $user->branch_id) === (string) $branch->id ? 'selected' : '' }}>
                            {{ $branch->name }}
                        </option>
                    @endforeach
                </select>
                @error('branch_id') <p class="field-error">{{ $message }}</p> @enderror
            </div>
        </div>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
            <div>
                <label class="field-label">Password Baru (Opsional)</label>
                <input type="password" name="password" class="field">
                @error('password') <p class="field-error">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="field-label">Konfirmasi Password</label>
                <input type="password" name="password_confirmation" class="field">
            </div>
        </div>

        <div class="flex items-center justify-end gap-3 border-t border-dashed border-line pt-5">
            <a href="{{ route('users.index') }}" class="btn btn-ghost">Batal</a>
            <button type="submit" class="btn btn-primary">Perbarui Pengguna</button>
        </div>
    </form>
</div>
@endsection
