@extends('layouts.app')

@section('content')
    <div class="mx-auto max-w-5xl space-y-6 px-4 py-6 sm:px-6">
        <header class="flex flex-wrap items-end justify-between gap-3">
            <div>
                <p class="text-sm font-medium text-stone-600">Uno Cafe</p>
                <h1 class="mt-1 text-3xl font-semibold tracking-tight">Pengeluaran</h1>
            </div>
            <a href="{{ route('dashboard') }}" class="text-sm font-medium underline">
                Kembali ke Dashboard
            </a>
        </header>

        @if (session('status'))
            <p role="status" class="rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-emerald-900">
                {{ session('status') }}
            </p>
        @endif

        @if ($errors->any())
            <p role="alert" class="rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-red-900">
                Periksa kembali kolom yang ditandai.
            </p>
        @endif

        <section aria-labelledby="expense-form-heading" class="rounded-xl border border-stone-200 bg-white p-4 sm:p-6">
            <h2 id="expense-form-heading" class="mb-4 text-xl font-semibold">Catat pengeluaran</h2>

            <form method="POST" action="{{ route('expenses.store') }}" class="grid gap-4 sm:grid-cols-2">
                @csrf

                <div class="sm:col-span-2">
                    <label for="title" class="block text-sm font-medium">Nama pengeluaran</label>
                    <input id="title" name="title" value="{{ old('title') }}" required maxlength="255"
                        @error('title') aria-invalid="true" aria-describedby="title-error" @enderror
                        class="mt-1 w-full rounded-md border border-stone-300 px-3 py-2">
                    @error('title')
                        <p id="title-error" class="mt-1 text-sm text-red-700">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="amount" class="block text-sm font-medium">Nominal (Rp)</label>
                    <input id="amount" name="amount" type="number" min="0.01" max="9999999999.99" step="0.01"
                        value="{{ old('amount') }}" required
                        @error('amount') aria-invalid="true" aria-describedby="amount-error" @enderror
                        class="mt-1 w-full rounded-md border border-stone-300 px-3 py-2">
                    @error('amount')
                        <p id="amount-error" class="mt-1 text-sm text-red-700">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="expense_date" class="block text-sm font-medium">Tanggal pengeluaran</label>
                    <input id="expense_date" name="expense_date" type="date"
                        value="{{ old('expense_date', now()->toDateString()) }}" required
                        @error('expense_date') aria-invalid="true" aria-describedby="date-error" @enderror
                        class="mt-1 w-full rounded-md border border-stone-300 px-3 py-2">
                    @error('expense_date')
                        <p id="date-error" class="mt-1 text-sm text-red-700">{{ $message }}</p>
                    @enderror
                </div>

                <fieldset class="min-w-0 rounded-lg border border-stone-200 px-3 pb-3 sm:col-span-2">
                    <legend class="px-1 text-sm font-medium">Restock bahan baku (opsional)</legend>
                    <p id="restock-help" class="mb-3 text-sm text-stone-600">
                        Pilih bahan dan isi jumlahnya jika pengeluaran ini menambah stok. Gunakan satuan yang tertera pada bahan.
                    </p>

                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label for="ingredient_id" class="block text-sm font-medium">Bahan baku</label>
                            <select id="ingredient_id" name="ingredient_id"
                                aria-describedby="restock-help{{ $errors->has('ingredient_id') ? ' ingredient-error' : '' }}"
                                @error('ingredient_id') aria-invalid="true" @enderror
                                class="mt-1 w-full rounded-md border border-stone-300 px-3 py-2">
                                <option value="">Pilih bahan baku</option>
                               @foreach ($ingredients as $ingredient)
                                    <option value="{{ $ingredient->id }}" @selected((string) old('ingredient_id') === (string) $ingredient->id)>
                                    {{ $ingredient->name }} ({{ $ingredient->unit }})
                                     </option>
                                @endforeach
                            </select>
                            @error('ingredient_id')
                                <p id="ingredient-error" class="mt-1 text-sm text-red-700">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="restock_qty" class="block text-sm font-medium">Jumlah restock</label>
                            <input id="restock_qty" name="restock_qty" type="number" min="0.001" max="999999999.999"
                                step="0.001" value="{{ old('restock_qty') }}"