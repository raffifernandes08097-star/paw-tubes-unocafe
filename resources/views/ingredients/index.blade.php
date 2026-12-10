@extends('layouts.app')

@section('title', 'Stok Bahan Baku — Uno Cafe POS')

@section('content')
<div class="space-y-5">
    <div class="flex flex-col justify-between gap-3 sm:flex-row sm:items-center">
        <div>
            <h1 class="page-title">Inventaris &amp; Stok Bahan Baku</h1>
            <p class="page-sub">Pantau sisa bahan baku bar kopi dan perbarui stok fisik harian</p>
        </div>
        @if(auth()->user()->isOwner())
            <a href="{{ route('ingredients.create') }}" class="btn btn-primary">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" aria-hidden="true"><path d="M12 5v14M5 12h14"/></svg>
                Tambah Bahan Baku
            </a>
        @endif
    </div>

    <form method="GET" action="{{ route('ingredients.index') }}" class="toolbar">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama bahan baku..." class="field flex-1">
        <label class="inline-flex cursor-pointer items-center gap-2 whitespace-nowrap px-1 text-sm font-bold text-ink">
            <input type="checkbox" name="low_stock" value="1" {{ request('low_stock') ? 'checked' : '' }} class="h-4 w-4 rounded border-line accent-brand-500">
            <span>Stok Menipis ({{ $lowStockCount }})</span>
        </label>
        <button type="submit" class="btn btn-primary">Filter</button>
    </form>

    <div class="card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Nama Bahan Baku</th>
                        <th>Stok Minimum</th>
                        <th>Status</th>
                        <th>Update Stok Fisik</th>
                        @if(auth()->user()->isOwner())
                            <th class="text-right">Aksi</th>
                        @endif
                    </tr>
                </thead>
                <tbody>
                    @foreach($ingredients as $ing)
                        <tr>
                            <td class="font-bold text-ink">{{ $ing->name }}</td>
                            <td class="text-muted">{{ (float) $ing->minimum_stock }} {{ $ing->unit }}</td>
                            <td>
                                @if($ing->isLowStock())
                                    <span class="badge badge-bad">Stok Menipis</span>
                                @else
                                    <span class="badge badge-ok">Aman</span>
                                @endif
                            </td>
                            <td>
                                <form method="POST" action="{{ route('ingredients.stock', $ing) }}" class="flex items-center gap-2">
                                    @csrf
                                    @method('PATCH')
                                    <input type="number" name="stock" step="0.01" min="0" value="{{ (float) $ing->stock }}"
                                           class="field !w-28 !rounded-lg !px-3 !py-1.5 !text-xs font-bold">
                                    <span class="text-xs text-muted">{{ $ing->unit }}</span>
                                    <button type="submit" class="act act-neutral">Simpan</button>
                                </form>
                            </td>
                            @if(auth()->user()->isOwner())
                                <td class="whitespace-nowrap text-right">
                                    <div class="inline-flex items-center gap-1.5">
                                        <a href="{{ route('ingredients.edit', $ing) }}" class="act act-edit">Edit</a>
                                        <form method="POST" action="{{ route('ingredients.destroy', $ing) }}" class="inline"
                                              onsubmit="return confirm('Hapus bahan baku {{ $ing->name }}?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="act act-danger">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            @endif
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @if($ingredients->hasPages())
            <div class="border-t border-line px-5 py-3">{{ $ingredients->links() }}</div>
        @endif
    </div>
</div>
@endsection
