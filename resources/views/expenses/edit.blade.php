@extends('layouts.app')

@section('title', 'Edit Pengeluaran — Uno Cafe POS')

@section('content')
<div class="space-y-6">
    <h1 class="page-title">Edit Pengeluaran</h1>

    <form method="POST" action="{{ route('expenses.update', $expense) }}" class="card space-y-4 p-6 sm:p-8">
        @csrf
        @method('PUT')

        <div>
            <label for="title" class="field-label">Nama Pengeluaran</label>
            <input id="title" name="title" type="text" maxlength="255" required class="field"
                   value="{{ old('title', $expense->title) }}">
        </div>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
            <div>
                <label for="amount" class="field-label">Nominal (Rp)</label>
                <input id="amount" name="amount" type="number" min="0.01" step="0.01" required class="field"
                       value="{{ old('amount', $expense->amount) }}">
            </div>
            <div>
                <label for="expense_date" class="field-label">Tanggal Pengeluaran</label>
                <input id="expense_date" name="expense_date" type="date" required class="field"
                       value="{{ old('expense_date', $expense->expense_date->toDateString()) }}">
            </div>
            <div>
                <label for="ingredient_id" class="field-label">Bahan Baku (Opsional)</label>
                <select id="ingredient_id" name="ingredient_id" class="field">
                    <option value="">-- Tanpa restock --</option>
                    @foreach($ingredients as $ingredient)
                        <option value="{{ $ingredient->id }}" @selected((string) old('ingredient_id', $expense->ingredient_id) === (string) $ingredient->id)>
                            {{ $ingredient->name }} ({{ $ingredient->unit }})
                        </option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="restock_qty" class="field-label">Jumlah Restock</label>
                <input id="restock_qty" name="restock_qty" type="number" min="0.001" step="0.001" class="field"
                       value="{{ old('restock_qty', $expense->restock_qty) }}">
            </div>
        </div>

        <div>
            <label for="notes" class="field-label">Catatan (Opsional)</label>
            <textarea id="notes" name="notes" rows="2" maxlength="1000" class="field">{{ old('notes', $expense->notes) }}</textarea>
        </div>

        <div class="flex justify-end gap-3">
            <a href="{{ route('expenses.index') }}" class="btn btn-ghost">Batal</a>
            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
        </div>
    </form>
</div>
@endsection
