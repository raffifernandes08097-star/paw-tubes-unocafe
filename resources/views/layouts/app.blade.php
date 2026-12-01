<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Uno Cafe - Manajemen Menu & Stok')</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-stone-100 text-stone-800 min-h-screen">
    <nav class="bg-amber-900 text-white shadow">
        <div class="max-w-6xl mx-auto px-4 py-3 flex items-center justify-between">
            <a href="{{ route('menus.index') }}" class="font-bold text-lg tracking-wide">Uno Cafe</a>
            <div class="flex gap-4 text-sm">
                <a href="{{ route('menus.index') }}" class="hover:underline {{ request()->routeIs('menus.*') ? 'font-semibold underline' : '' }}">Master Menu</a>
                @if (Route::has('ingredients.index'))
                    <a href="{{ route('ingredients.index') }}" class="hover:underline {{ request()->routeIs('ingredients.*') ? 'font-semibold underline' : '' }}">Stok Bahan Baku</a>
                @endif
            </div>
        </div>
    </nav>

    <main class="max-w-6xl mx-auto px-4 py-6">
        @if (session('success'))
            <div class="mb-4 rounded-lg bg-emerald-100 border border-emerald-300 text-emerald-800 px-4 py-3 text-sm">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="mb-4 rounded-lg bg-red-100 border border-red-300 text-red-800 px-4 py-3 text-sm">
                {{ session('error') }}
            </div>
        @endif

        @yield('content')
    </main>
</body>
</html>