@extends('layouts.app')

@section('title', 'Manajemen Akun Pengguna')

@section('content')
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-6">
    <div>
        <h1 class="text-2xl font-bold text-stone-900">Manajemen Akun Pengguna</h1>
        <p class="text-sm text-stone-500">Kelola akun Pemilik (Owner) dan Staf Kasir gerai Uno Cafe.</p>
    </div>
    <a href="{{ route('users.create') }}"
       class="inline-flex items-center justify-center bg-amber-800 hover:bg-amber-700 text-white font-medium px-4 py-2 rounded-lg text-sm transition">
        + Tambah Pengguna
    </a>
</div>

<div class="bg-white rounded-xl shadow-sm border border-stone-200 overflow-x-auto">
    <table class="w-full text-sm text-left">
        <thead class="bg-stone-100 text-stone-700 border-b border-stone-200">
            <tr>
                <th class="px-4 py-3 w-12">No</th>
                <th class="px-4 py-3">Nama Lengkap</th>
                <th class="px-4 py-3">Email</th>
                <th class="px-4 py-3">Cabang</th>
                <th class="px-4 py-3 text-center">Peran</th>
                <th class="px-4 py-3 text-right">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-stone-200">
            @forelse($users as $index => $user)
                <tr class="hover:bg-stone-50">
                    <td class="px-4 py-3 text-stone-500">{{ $index + 1 }}</td>
                    <td class="px-4 py-3 font-semibold text-stone-900">{{ $user->name }}</td>
                    <td class="px-4 py-3 text-stone-600">{{ $user->email }}</td>
                    <td class="px-4 py-3 text-stone-600">{{ $user->branch->name ?? '-' }}</td>
                    <td class="px-4 py-3 text-center">
                        <span class="inline-block text-xs font-bold uppercase px-2.5 py-0.5 rounded-full
                            {{ $user->role === 'owner' ? 'bg-amber-100 text-amber-900' : 'bg-sky-100 text-sky-900' }}">
                            {{ $user->role }}
                        </span>
                    </td>
                    <td class="px-4 py-3 text-right space-x-2 whitespace-nowrap">
                        <a href="{{ route('users.edit', $user) }}"
                           class="inline-block bg-stone-200 hover:bg-stone-300 text-stone-800 px-3 py-1 rounded text-xs font-medium">
                            Edit
                        </a>
                        @if(auth()->id() !== $user->id)
                            <form action="{{ route('users.destroy', $user) }}" method="POST" class="inline"
                                  onsubmit="return confirm('Yakin ingin menghapus akun {{ $user->name }}?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        class="bg-rose-600 hover:bg-rose-500 text-white px-3 py-1 rounded text-xs font-medium">
                                    Hapus
                                </button>
                            </form>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="px-4 py-8 text-center text-stone-500">
                        Belum ada data pengguna terdaftar.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection