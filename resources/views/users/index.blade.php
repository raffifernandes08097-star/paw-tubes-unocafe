@extends('layouts.app')

@section('title', 'Manajemen Pengguna — Uno Cafe POS')

@section('content')
<div class="space-y-5">
    <div class="flex flex-col justify-between gap-3 sm:flex-row sm:items-center">
        <div>
            <h1 class="page-title">Manajemen Pengguna</h1>
            <p class="page-sub">Kelola akun Owner, Kasir Staf, dan penempatan cabang gerai</p>
        </div>
        <a href="{{ route('users.create') }}" class="btn btn-primary">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" aria-hidden="true"><path d="M12 5v14M5 12h14"/></svg>
            Tambah Pengguna
        </a>
    </div>

    <form method="GET" action="{{ route('users.index') }}" class="toolbar">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama atau email..." class="field flex-1">
        <select name="role" class="field sm:w-48">
            <option value="">Semua Peran</option>
            <option value="owner" {{ request('role') === 'owner' ? 'selected' : '' }}>Owner</option>
            <option value="staff" {{ request('role') === 'staff' ? 'selected' : '' }}>Staff</option>
        </select>
        <button type="submit" class="btn btn-primary">Cari</button>
    </form>

    <div class="card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Peran</th>
                        <th>Cabang</th>
                        <th class="text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($users as $user)
                        <tr>
                            <td>
                                <div class="flex items-center gap-3">
                                    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-brand-50 text-sm font-black text-brand-600">
                                        {{ strtoupper(mb_substr($user->name, 0, 1)) }}
                                    </span>
                                    <span class="font-bold text-ink">{{ $user->name }}</span>
                                </div>
                            </td>
                            <td class="text-muted">{{ $user->email }}</td>
                            <td>
                                <span class="badge {{ $user->isOwner() ? 'badge-brand' : 'badge-neutral' }}">{{ strtoupper($user->role) }}</span>
                            </td>
                            <td class="text-muted">{{ $user->branch->name ?? 'Semua Cabang' }}</td>
                            <td class="whitespace-nowrap text-right">
                                <div class="inline-flex items-center gap-1.5">
                                    <a href="{{ route('users.edit', $user) }}" class="act act-edit">Edit</a>
                                    @if(auth()->id() !== $user->id)
                                        <form method="POST" action="{{ route('users.destroy', $user) }}" class="inline"
                                              onsubmit="return confirm('Hapus pengguna {{ $user->name }}?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="act act-danger">Hapus</button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @if(method_exists($users, 'hasPages') && $users->hasPages())
            <div class="border-t border-line px-5 py-3">{{ $users->links() }}</div>
        @endif
    </div>
</div>
@endsection
