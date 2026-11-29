<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard Owner · Uno Cafe</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-stone-100 text-stone-900 antialiased">
    <main class="mx-auto max-w-5xl space-y-6 px-4 py-8 sm:px-6">
        <header class="flex flex-wrap items-end justify-between gap-3">
            <div>
                <p class="text-sm font-medium text-stone-600">Uno Cafe</p>
                <h1 class="text-3xl font-semibold tracking-tight">Dashboard Owner</h1>
            </div>
            <a href="{{ route('expenses.index') }}" class="text-sm font-medium underline">
                Riwayat pengeluaran
            </a>
        </header>

        <form method="GET" action="{{ route('dashboard.index') }}"
            class="grid items-end gap-4 rounded-xl border border-stone-200 bg-white p-4 sm:grid-cols-2">
            <div>
                <label for="from" class="block text-sm font-medium">Tanggal awal</label>
                <input id="from" name="from" type="date" value="{{ old('from', $from) }}" required
                    class="mt-1 w-full rounded-md border border-stone-300 px-3 py-2">
                @error('from')
                    <p role="alert" class="mt-1 text-sm text-red-700">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="to" class="block text-sm font-medium">Tanggal akhir</label>
                <input id="to" name="to" type="date" value="{{ old('to', $to) }}" required
                    class="mt-1 w-full rounded-md border border-stone-300 px-3 py-2">
                @error('to')
                    <p role="alert" class="mt-1 text-sm text-red-700">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex flex-wrap gap-2 sm:col-span-2">
                <button type="submit" class="rounded-md bg-stone-900 px-4 py-2 text-sm font-medium text-white">
                    Tampilkan
                </button>
                <button type="submit" formaction="{{ route('reports.sales.csv') }}"
                    class="rounded-md border border-stone-300 px-4 py-2 text-sm font-medium">
                    Unduh CSV
                </button>
                <button type="submit" formaction="{{ route('reports.sales.pdf') }}"
                    class="rounded-md border border-stone-300 px-4 py-2 text-sm font-medium">
                    Unduh PDF
                </button>
            </div>
        </form>

        <dl class="grid gap-4 sm:grid-cols-3">
            @foreach (['Pemasukan' => $income, 'Pengeluaran' => $expenses, 'Saldo Bersih' => $balance] as $label => $value)
                <div class="rounded-xl border border-stone-200 bg-white p-4">
                    <dt class="text-sm text-stone-600">{{ $label }}</dt>
                    <dd class="mt-1 text-2xl font-semibold tabular-nums">{{ $value }}</dd>
                </div>
            @endforeach
        </dl>

        <div class="grid gap-4 lg:grid-cols-2">
            <section aria-labelledby="stock-title" class="rounded-xl border border-stone-200 bg-white p-4">
                <h2 id="stock-title" class="text-lg font-semibold">Stok Menipis</h2>
                <ul class="mt-2 divide-y divide-stone-200">
                    @forelse ($lowStock as $ingredient)
                        <li class="flex flex-wrap justify-between gap-2 py-3">
                            <span>{{ $ingredient->name }}</span>
                            <span class="text-sm font-medium text-amber-800">
                                {{ $ingredient->current_stock }} {{ $ingredient->unit }}
                                · batas {{ $ingredient->minimum_stock }} {{ $ingredient->unit }}
                            </span>
                        </li>
                    @empty
                        <li class="py-3 text-sm text-stone-600">Stok bahan berada di atas batas minimum.</li>
                    @endforelse
                </ul>
            </section>

            <section aria-labelledby="top-title" class="rounded-xl border border-stone-200 bg-white p-4">
                <h2 id="top-title" class="text-lg font-semibold">5 Menu Terlaris</h2>
                <ol class="mt-2 list-decimal divide-y divide-stone-200 pl-6">
                    @forelse ($topMenus as $menu)
                        <li class="py-3 pl-1">
                            <div class="flex flex-wrap justify-between gap-2">
                                <span>{{ $menu->name }}</span>
                                <span class="text-sm text-stone-600">{{ $menu->quantity_sold }} porsi</span>
                            </div>
                        </li>
                    @empty
                        <li class="list-none py-3 text-sm text-stone-600">
                            Belum ada penjualan selesai pada periode ini.
                        </li>
                    @endforelse
                </ol>
            </section>
        </div>
    </main>
</body>
</html>