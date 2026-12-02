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
    <title>@yield('title', 'Uno Cafe POS & Inventory')</title>
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <script src="https://cdn.tailwindcss.com"></script>
    @endif
</head>
<body class="bg-stone-100 text-stone-800 min-h-screen flex flex-col">

    {{-- Navbar Utama --}}
    <nav class="bg-stone-900 text-white shadow-md">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-wrap items-center justify-between py-3.5 gap-3">
                {{-- Brand --}}
                <div class="flex items-center gap-3">
                    <a href="{{ url('/') }}" class="flex items-center gap-2 font-bold text-lg tracking-tight text-amber-400">
                        <span>Uno Cafe</span>
                        <span class="text-xs font-medium bg-amber-500/20 text-amber-200 border border-amber-400/30 px-2 py-0.5 rounded">
                            POS System
                        </span>
                    </a>
                </div>

                {{-- Menu Navigasi Dinamis Berdasarkan Peran --}}
                <div class="flex flex-wrap items-center gap-2 sm:gap-3 text-sm">
                    @if(Route::has('catalog.index'))
                        <a href="{{ route('catalog.index') }}"
                           class="px-3 py-1.5 rounded-lg hover:bg-stone-800 transition {{ request()->routeIs('catalog.*') ? 'bg-amber-800 text-white font-semibold' : 'text-stone-200' }}">
                            Katalog Menu
                        </a>
                    @endif

                    @auth
                        @if(auth()->user()->role === 'owner')
                            @if(Route::has('dashboard'))
                                <a href="{{ route('dashboard') }}"
                                   class="px-3 py-1.5 rounded-lg hover:bg-stone-800 transition {{ request()->routeIs('dashboard') ? 'bg-amber-800 text-white font-semibold' : 'text-stone-200' }}">
                                    Dashboard
                                </a>
                            @endif
                            @if(Route::has('categories.index'))
                                <a href="{{ route('categories.index') }}"
                                   class="px-3 py-1.5 rounded-lg hover:bg-stone-800 transition {{ request()->routeIs('categories.*') ? 'bg-amber-800 text-white font-semibold' : 'text-stone-200' }}">
                                    Kategori
                                </a>
                            @endif
                            @if(Route::has('menus.index'))
                                <a href="{{ route('menus.index') }}"
                                   class="px-3 py-1.5 rounded-lg hover:bg-stone-800 transition {{ request()->routeIs('menus.*') ? 'bg-amber-800 text-white font-semibold' : 'text-stone-200' }}">
                                    Menu
                                </a>
                            @endif
                            @if(Route::has('ingredients.index'))
                                <a href="{{ route('ingredients.index') }}"
                                   class="px-3 py-1.5 rounded-lg hover:bg-stone-800 transition {{ request()->routeIs('ingredients.*') ? 'bg-amber-800 text-white font-semibold' : 'text-stone-200' }}">
                                    Bahan Baku
                                </a>
                            @endif
                            @if(Route::has('users.index'))
                                <a href="{{ route('users.index') }}"
                                   class="px-3 py-1.5 rounded-lg hover:bg-stone-800 transition {{ request()->routeIs('users.*') ? 'bg-amber-800 text-white font-semibold' : 'text-stone-200' }}">
                                    Pengguna
                                </a>
                            @endif
                        @endif

                        {{-- Menu Operasional untuk Owner & Staf --}}
                        @if(Route::has('transactions.create'))
                            <a href="{{ route('transactions.create') }}"
                               class="px-3 py-1.5 rounded-lg hover:bg-stone-800 transition {{ request()->routeIs('transactions.create') ? 'bg-amber-800 text-white font-semibold' : 'text-stone-200' }}">
                                Kasir POS
                            </a>
                        @endif
                        @if(Route::has('transactions.index'))
                            <a href="{{ route('transactions.index') }}"
                               class="px-3 py-1.5 rounded-lg hover:bg-stone-800 transition {{ request()->routeIs('transactions.index') || request()->routeIs('transactions.edit') ? 'bg-amber-800 text-white font-semibold' : 'text-stone-200' }}">
                                Riwayat
                            </a>
                        @endif
                        @if(Route::has('expenses.index'))
                            <a href="{{ route('expenses.index') }}"
                               class="px-3 py-1.5 rounded-lg hover:bg-stone-800 transition {{ request()->routeIs('expenses.*') ? 'bg-amber-800 text-white font-semibold' : 'text-stone-200' }}">
                                Pengeluaran
                            </a>
                        @endif

                        {{-- Info Akun & Logout --}}
                        <div class="flex items-center gap-2 pl-2 border-l border-stone-700">
                            <span class="text-xs text-stone-300 hidden md:inline">
                                {{ auth()->user()->name }}
                                <strong class="uppercase text-amber-400">({{ auth()->user()->role }})</strong>
                            </span>
                            <form action="{{ route('logout') }}" method="POST" class="inline">
                                @csrf
                                <button type="submit"
                                        class="bg-rose-600 hover:bg-rose-500 text-white px-3 py-1.5 rounded-lg text-xs font-semibold transition">
                                    Logout
                                </button>
                            </form>
                        </div>
                    @else
                        @if(Route::has('login'))
                            <a href="{{ route('login') }}"
                               class="bg-amber-700 hover:bg-amber-600 text-white px-3.5 py-1.5 rounded-lg text-xs font-semibold transition">
                                Login Staf / Owner
                            </a>
                        @endif
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <main class="max-w-6xl mx-auto px-4 py-6">
        @if (session('success'))
            <div class="mb-4 rounded-lg bg-emerald-100 border border-emerald-300 text-emerald-800 px-4 py-3 text-sm">
    {{-- Konten Utama --}}
    <main class="flex-1 max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-6">
        {{-- Notifikasi Flash Message --}}
        @if(session('success'))
            <div class="mb-5 rounded-xl bg-emerald-50 border border-emerald-300 text-emerald-800 px-4 py-3 text-sm font-medium">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="mb-4 rounded-lg bg-red-100 border border-red-300 text-red-800 px-4 py-3 text-sm">
        @if(session('error'))
            <div class="mb-5 rounded-xl bg-rose-50 border border-rose-300 text-rose-800 px-4 py-3 text-sm font-medium">
                {{ session('error') }}
            </div>
        @endif

        @yield('content')
    </main>
        @hasSection('content')
            @yield('content')
        @else
            @auth
                <div class="bg-white rounded-xl border border-stone-200 p-6 shadow-sm">
                    <h1 class="text-xl font-bold text-stone-900">Halo, {{ auth()->user()->name }}!</h1>
                    <p class="text-sm text-stone-600 mt-1">
                        Anda berhasil login dengan peran <strong class="uppercase text-amber-800">{{ auth()->user()->role }}</strong>. Silakan pilih menu pada bilah navigasi di atas.
                    </p>
                </div>
            @endauth
        @endif
    </main>

    {{-- Footer --}}
    <footer class="bg-white border-t border-stone-200 py-4 text-center text-xs text-stone-500">
        &copy; {{ date('Y') }} Uno Cafe POS & Inventory Management System — Tugas Besar PAW
    </footer>

</body>
</html>