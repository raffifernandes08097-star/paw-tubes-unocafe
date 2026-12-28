@extends('layouts.app')

@section('title', 'Pengeluaran & Restock — Uno Cafe POS')

@section('content')
@php
    $formatAmount = static function ($value): string {
        $num = (float) $value;
        $decimals = abs($num - round($num)) < 0.001 ? 0 : 2;
        return 'Rp ' . number_format($num, $decimals, ',', '.');
    };
    $formatQty = static function ($value): string {
        $formatted = number_format((float) $value, 3, ',', '.');
        return rtrim(rtrim($formatted, '0'), ',');
    };
@endphp

<div class="space-y-6">
    {{-- Header --}}
    <div class="flex flex-col justify-between gap-3 sm:flex-row sm:items-center">
        <div>
            <h1 class="page-title">Pengeluaran Operasional</h1>
            <p class="page-sub">Catat biaya harian cabang sekaligus restock bahan baku ke inventaris</p>
        </div>
        @if(auth()->user()->isOwner() && Route::has('dashboard'))
            <a href="{{ route('dashboard') }}" class="btn btn-ghost">
                &larr; Kembali ke Dashboard
            </a>
        @endif
    </div>

    {{-- Form Catat Pengeluaran --}}
    <section aria-labelledby="expense-form-heading" class="card p-6 sm:p-8">
        <div class="mb-5">
            <h2 id="expense-form-heading" class="text-lg font-black text-ink">Catat Pengeluaran Baru</h2>
            <p class="text-sm text-muted">Isi rincian pengeluaran dan pilih bahan baku jika transaksi sekaligus menambah stok.</p>
        </div>

        <form method="POST" action="{{ route('expenses.store') }}" class="space-y-5">
            @csrf

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div class="sm:col-span-2">
                    <label for="title" class="field-label">Nama Pengeluaran</label>
                    <input id="title" name="title" type="text" value="{{ old('title') }}" required maxlength="255"
                           placeholder="Contoh: Restock Biji Kopi Arabica / Token Listrik"
                           @error('title') aria-invalid="true" aria-describedby="title-error" @enderror
                           class="field">
                    @error('title')
                        <p id="title-error" class="field-error">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="amount" class="field-label">Nominal (Rp)</label>
                    <input id="amount" name="amount" type="number" min="0.01" max="9999999999.99" step="0.01"
                           value="{{ old('amount') }}" required placeholder="150000"
                           @error('amount') aria-invalid="true" aria-describedby="amount-error" @enderror
                           class="field tabular-nums">
                    @error('amount')
                        <p id="amount-error" class="field-error">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="expense_date" class="field-label">Tanggal Pengeluaran</label>
                    <input id="expense_date" name="expense_date" type="date"
                           value="{{ old('expense_date', now()->toDateString()) }}" required
                           @error('expense_date') aria-invalid="true" aria-describedby="date-error" @enderror
                           class="field">
                    @error('expense_date')
                        <p id="date-error" class="field-error">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <fieldset class="min-w-0 rounded-2xl border border-dashed border-line bg-soft/60 p-4 sm:p-5">
                <legend class="px-2 text-sm font-bold text-ink">Restock Bahan Baku (Opsional)</legend>
                <p id="restock-help" class="mb-4 text-xs text-muted">
                    Pilih bahan baku dan isi jumlahnya jika pengeluaran ini sekaligus menambah stok fisik. Gunakan satuan yang tertera pada bahan.
                </p>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div>
                        <label for="ingredient_id" class="field-label">Bahan Baku</label>
                        <select id="ingredient_id" name="ingredient_id"
                                aria-describedby="restock-help{{ $errors->has('ingredient_id') ? ' ingredient-error' : '' }}"
                                @error('ingredient_id') aria-invalid="true" @enderror
                                class="field">
                            <option value="">-- Pilih bahan baku --</option>
                            @foreach($ingredients as $ingredient)
                                <option value="{{ $ingredient->id }}" @selected((string) old('ingredient_id') === (string) $ingredient->id)>
                                    {{ $ingredient->name }} ({{ $ingredient->unit }})
                                </option>
                            @endforeach
                        </select>
                        @error('ingredient_id')
                            <p id="ingredient-error" class="field-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="restock_qty" class="field-label">Jumlah Restock</label>
                        <input id="restock_qty" name="restock_qty" type="number" min="0.001" max="999999999.999"
                               step="0.001" value="{{ old('restock_qty') }}" placeholder="Contoh: 1000"
                               aria-describedby="restock-help{{ $errors->has('restock_qty') ? ' restock-qty-error' : '' }}"
                               @error('restock_qty') aria-invalid="true" @enderror
                               class="field tabular-nums">
                        @error('restock_qty')
                            <p id="restock-qty-error" class="field-error">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </fieldset>

            <div>
                <label for="notes" class="field-label">Catatan Tambahan (Opsional)</label>
                <textarea id="notes" name="notes" rows="2" maxlength="1000"
                          placeholder="Supplier, nomor nota pembelian, atau keterangan lainnya..."
                          @error('notes') aria-invalid="true" aria-describedby="notes-error" @enderror
                          class="field">{{ old('notes') }}</textarea>
                @error('notes')
                    <p id="notes-error" class="field-error">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex flex-wrap items-center justify-end gap-3 border-t border-dashed border-line pt-5">
                <button type="reset" class="btn btn-ghost">Reset</button>
                <button type="submit" class="btn btn-primary">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" aria-hidden="true">
                        <path d="M12 5v14M5 12h14"/>
                    </svg>
                    Simpan Pengeluaran
                </button>
            </div>
        </form>
    </section>

    {{-- Riwayat Pengeluaran --}}
    <section aria-labelledby="expense-history-heading" class="card overflow-hidden">
        <div class="flex flex-wrap items-center justify-between gap-2 px-5 py-4">
            <div>
                <h2 id="expense-history-heading" class="text-lg font-black text-ink">Riwayat Pengeluaran</h2>
                <p class="text-xs text-muted">Daftar pengeluaran cabang terbaru yang telah dicatat</p>
            </div>
            <span class="badge badge-neutral tabular-nums">{{ $expenses->total() }} catatan</span>
        </div>

        <div class="overflow-x-auto">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Pengeluaran</th>
                        <th>Restock Bahan Baku</th>
                        <th class="text-right">Nominal</th>
                        <th class="text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($expenses as $expense)
                        <tr>
                            <td class="whitespace-nowrap text-xs text-muted">
                                {{ $expense->expense_date->format('d M Y') }}
                            </td>
                            <td>
                                <p class="font-bold text-ink">{{ $expense->title }}</p>
                                @if($expense->notes)
                                    <p class="mt-0.5 text-xs text-muted">{{ $expense->notes }}</p>
                                @endif
                            </td>
                            <td>
                                @if($expense->ingredient && $expense->restock_qty !== null)
                                    <div class="flex flex-wrap items-center gap-1.5">
                                        <span class="badge badge-brand tabular-nums">
                                            +{{ $formatQty($expense->restock_qty) }} {{ $expense->ingredient->unit }}
                                        </span>
                                        <span class="text-xs font-bold text-ink">{{ $expense->ingredient->name }}</span>
                                    </div>
                                @else
                                    <span class="text-xs text-muted">&mdash;</span>
                                @endif
                            </td>
                            <td class="whitespace-nowrap text-right font-black text-rose-600 tabular-nums">
                                {{ $formatAmount($expense->amount) }}
                            </td>
                            <td class="whitespace-nowrap text-right">
                                <a href="{{ route('expenses.edit', $expense) }}" class="btn btn-ghost">Edit</a>
                                <form method="POST" action="{{ route('expenses.destroy', $expense) }}" class="inline"
                                      onsubmit="return confirm('Hapus pengeluaran ini? Stok restock ikut dikurangi.')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-ghost text-rose-600">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-12 text-center text-sm text-muted">
                                Belum ada catatan pengeluaran untuk cabang ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($expenses->hasPages())
            <div class="border-t border-line px-5 py-3">
                {{ $expenses->links() }}
            </div>
        @endif
    </section>
</div>
@endsection
