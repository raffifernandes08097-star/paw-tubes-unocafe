<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Uno Cafe POS System')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Lato:wght@400;700;900&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Lato', 'ui-sans-serif', 'system-ui', 'sans-serif'],
                    },
                    colors: {
                        brand: {
                            50: '#FFF3EA',
                            100: '#FFE5D1',
                            200: '#FFCBA6',
                            300: '#FFB27C',
                            400: '#FF8B3E',
                            500: '#F76B0A',
                            600: '#E05A00',
                            700: '#B84700',
                        },
                        canvas: '#F6F6F6',
                        soft: '#F5F5F5',
                        line: '#EDEDED',
                        ink: '#1E1E1E',
                        muted: '#8C8C8C',
                    },
                    boxShadow: {
                        card: '0 2px 14px rgba(20, 20, 20, 0.05)',
                    },
                }
            }
        }
    </script>
    <style type="text/tailwindcss">
        @layer components {
            .card { @apply bg-white rounded-2xl shadow-card; }
            .page-title { @apply text-2xl font-black tracking-tight text-ink; }
            .page-sub { @apply text-sm text-muted mt-0.5; }

            /* Form */
            .field { @apply w-full rounded-xl border border-line bg-white px-4 py-2.5 text-sm text-ink placeholder:text-muted/70 transition focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/20; }
            .field-label { @apply block text-sm font-bold text-ink mb-1.5; }
            .field-error { @apply mt-1.5 text-xs font-bold text-rose-600; }
            .field-hint { @apply mt-1.5 text-xs text-muted; }

            /* Buttons */
            .btn { @apply inline-flex items-center justify-center gap-2 rounded-xl px-4 py-2.5 text-sm font-bold transition focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-500/40 disabled:cursor-not-allowed disabled:opacity-50; }
            .btn-primary { @apply bg-brand-500 text-white shadow-[0_8px_18px_-8px_rgba(247,107,10,0.8)] hover:bg-brand-600; }
            .btn-ghost { @apply bg-white text-ink border border-line hover:bg-soft; }
            .act { @apply inline-flex items-center gap-1.5 rounded-lg px-3 py-1.5 text-xs font-bold transition; }
            .act-edit { @apply bg-brand-50 text-brand-600 hover:bg-brand-100; }
            .act-danger { @apply bg-rose-50 text-rose-600 hover:bg-rose-100; }
            .act-neutral { @apply bg-soft text-ink hover:bg-line; }

            /* Badges */
            .badge { @apply inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-bold; }
            .badge-ok { @apply bg-emerald-50 text-emerald-700; }
            .badge-bad { @apply bg-rose-50 text-rose-700; }
            .badge-brand { @apply bg-brand-50 text-brand-600; }
            .badge-neutral { @apply bg-soft text-muted; }

            /* Category chips */
            .chip { @apply inline-flex items-center gap-2 whitespace-nowrap rounded-xl bg-white px-4 py-2.5 text-sm font-bold text-ink shadow-card transition hover:text-brand-600; }
            .chip-active { @apply bg-brand-500 text-white shadow-[0_8px_18px_-8px_rgba(247,107,10,0.8)] hover:text-white; }

            /* Toolbar & table */
            .toolbar { @apply card flex flex-col gap-3 p-3 sm:flex-row sm:items-center; }
            .data-table { @apply w-full text-left text-sm; }
            .data-table thead th { @apply whitespace-nowrap bg-soft px-5 py-3 text-xs font-bold text-muted; }
            .data-table tbody td { @apply px-5 py-3.5 align-middle; }
            .data-table tbody tr { @apply border-t border-line transition; }
            .data-table tbody tr:hover { @apply bg-brand-50/40; }
        }
    </style>
</head>
<body class="min-h-screen bg-canvas font-sans text-ink antialiased">

@php
    $bare = $__env->hasSection('bare');

    $homeUrl = Route::has('catalog.index')
        ? route('catalog.index')
        : (auth()->check() && Route::has('users.index') ? route('users.index') : url('/'));

    $icons = [
        'home'    => '<path d="M3 10.5 12 3l9 7.5V20a1 1 0 0 1-1 1h-5v-6H9v6H4a1 1 0 0 1-1-1v-9.5Z"/>',
        'chart'   => '<path d="M12 3a9 9 0 1 0 9 9h-9V3Z"/><path d="M15.5 3.6A9 9 0 0 1 20.4 8.5H15.5V3.6Z"/>',
        'pos'     => '<rect x="3.5" y="3.5" width="7" height="7" rx="1.8"/><rect x="13.5" y="3.5" width="7" height="7" rx="1.8"/><rect x="3.5" y="13.5" width="7" height="7" rx="1.8"/><rect x="13.5" y="13.5" width="7" height="7" rx="1.8"/>',
        'receipt' => '<path d="M6 3h12v18l-3-2-3 2-3-2-3 2V3Z"/><path d="M9.5 8h5M9.5 12h5"/>',
        'cup'     => '<path d="M5 9h12v4a5 5 0 0 1-5 5H10a5 5 0 0 1-5-5V9Z"/><path d="M17 10h1.5a2.2 2.2 0 0 1 0 4.4H17M8 3.5v2M12 3.5v2"/>',
        'box'     => '<path d="m3 7 9-4 9 4-9 4-9-4Z"/><path d="M3 7v10l9 4 9-4V7M12 11v10"/>',
        'wallet'  => '<path d="M3.5 7.5a2 2 0 0 1 2-2H18a1.5 1.5 0 0 1 1.5 1.5v1.5"/><path d="M3.5 7.5v10a2 2 0 0 0 2 2h13a1.5 1.5 0 0 0 1.5-1.5v-8a1.5 1.5 0 0 0-1.5-1.5h-13a2 2 0 0 1-2-1.5Z"/><path d="M15.5 14h2"/>',
        'tag'     => '<path d="M3.5 12.5V4.5h8l9 9-8 8-9-9Z"/><path d="M8 9h.01"/>',
        'users'   => '<path d="M16 19v-1a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v1"/><circle cx="10" cy="8" r="3.5"/><path d="M20 19v-1a3 3 0 0 0-2.2-2.9M16.5 4.3a3.5 3.5 0 0 1 0 6.6"/>',
    ];

    // Visibilitas menu mengikuti hak akses (auth()->user()->isOwner()) seperti sebelumnya.
    $nav = [];
    $nav[] = ['route' => 'catalog.index', 'label' => 'Katalog', 'icon' => 'home',
              'active' => request()->routeIs('catalog.*') || request()->routeIs('home')];

    if (auth()->check()) {
        if (auth()->user()->isOwner()) {
            $nav[] = ['route' => 'dashboard', 'label' => 'Dashboard', 'icon' => 'chart', 'active' => request()->routeIs('dashboard*')];
        }
        $nav[] = ['route' => 'transactions.create', 'label' => 'Kasir', 'icon' => 'pos', 'active' => request()->routeIs('transactions.create')];
        $nav[] = ['route' => 'transactions.index', 'label' => 'Riwayat', 'icon' => 'receipt',
                  'active' => request()->routeIs('transactions.index') || request()->routeIs('transactions.show') || request()->routeIs('transactions.edit')];
        $nav[] = ['route' => 'menus.index', 'label' => 'Menu', 'icon' => 'cup', 'active' => request()->routeIs('menus.*')];
        $nav[] = ['route' => 'ingredients.index', 'label' => 'Bahan', 'icon' => 'box', 'active' => request()->routeIs('ingredients.*')];
        $nav[] = ['route' => 'expenses.index', 'label' => 'Biaya', 'icon' => 'wallet', 'active' => request()->routeIs('expenses.*')];
        if (auth()->user()->isOwner()) {
            $nav[] = ['route' => 'categories.index', 'label' => 'Kategori', 'icon' => 'tag', 'active' => request()->routeIs('categories.*')];
            $nav[] = ['route' => 'users.index', 'label' => 'Pengguna', 'icon' => 'users', 'active' => request()->routeIs('users.*')];
        }
    }
@endphp

@if(! $bare)
    {{-- Top bar (mobile) --}}
    <header class="sticky top-0 z-30 flex items-center justify-between border-b border-line bg-white px-4 py-3 lg:hidden print:hidden">
        <a href="{{ $homeUrl }}" class="flex items-center gap-2.5">
            <svg width="36" height="22" viewBox="0 0 48 28" fill="none" stroke-linecap="round" aria-hidden="true">
                <path d="M7 22 15 5" stroke="#F76B0A" stroke-width="7"/>
                <path d="M19 22 27 5" stroke="#F76B0A" stroke-width="7"/>
                <path d="M31 22 39 5" stroke="#FFB27C" stroke-width="7"/>
            </svg>
            <span class="text-base font-black tracking-tight">Uno Cafe</span>
        </a>
        <div class="flex items-center gap-2">
            @auth
                <span class="text-sm font-bold">{{ auth()->user()->name }}</span>
                <span class="badge badge-brand">{{ strtoupper(auth()->user()->role) }}</span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="act act-neutral">Keluar</button>
                </form>
            @else
                @if(Route::has('login'))
                    <a href="{{ route('login') }}" class="btn btn-primary !py-1.5">Masuk</a>
                @endif
            @endauth
        </div>
    </header>

    {{-- Sidebar (desktop) / bottom bar (mobile) --}}
    <aside class="fixed inset-x-0 bottom-0 z-40 border-t border-line bg-white print:hidden lg:inset-y-0 lg:right-auto lg:flex lg:w-[84px] lg:flex-col lg:border-r lg:border-t-0">
        <a href="{{ $homeUrl }}" class="hidden h-20 items-center justify-center border-b border-line lg:flex" aria-label="Uno Cafe">
            <svg width="44" height="26" viewBox="0 0 48 28" fill="none" stroke-linecap="round" aria-hidden="true">
                <path d="M7 22 15 5" stroke="#F76B0A" stroke-width="7"/>
                <path d="M19 22 27 5" stroke="#F76B0A" stroke-width="7"/>
                <path d="M31 22 39 5" stroke="#FFB27C" stroke-width="7"/>
            </svg>
        </a>

        <nav class="flex gap-1 overflow-x-auto px-2 py-1.5 lg:flex-1 lg:flex-col lg:overflow-y-auto lg:overflow-x-hidden lg:px-0 lg:py-4" aria-label="Navigasi utama">
            @foreach($nav as $item)
                @continue(! Route::has($item['route']))
                <a href="{{ route($item['route']) }}" title="{{ $item['label'] }}"
                   @if($item['active']) aria-current="page" @endif
                   class="relative flex min-w-[64px] flex-col items-center gap-1 px-2 py-2 text-[11px] font-bold transition lg:min-w-0 {{ $item['active'] ? 'text-brand-500 lg:after:absolute lg:after:bottom-3 lg:after:right-0 lg:after:top-3 lg:after:w-[3px] lg:after:rounded-l-full lg:after:bg-brand-500' : 'text-muted hover:text-ink' }}">
                    <span class="flex h-9 w-9 items-center justify-center rounded-xl {{ $item['active'] ? 'bg-brand-50' : '' }}">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">{!! $icons[$item['icon']] !!}</svg>
                    </span>
                    <span>{{ $item['label'] }}</span>
                </a>
            @endforeach
        </nav>

        <div class="hidden flex-col items-center gap-2 border-t border-line px-2 py-4 lg:flex">
            @auth
                <span class="flex h-10 w-10 items-center justify-center rounded-full bg-brand-50 text-sm font-black text-brand-600" title="{{ auth()->user()->name }}">
                    {{ strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}
                </span>
                <span class="badge badge-brand !px-2 !text-[10px]">{{ strtoupper(auth()->user()->role) }}</span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" title="Keluar" aria-label="Keluar"
                            class="flex h-9 w-9 items-center justify-center rounded-xl text-muted transition hover:bg-rose-50 hover:text-rose-600">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M15 8V5a2 2 0 0 0-2-2H6a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h7a2 2 0 0 0 2-2v-3M10 12h11M18 9l3 3-3 3"/></svg>
                    </button>
                </form>
            @else
                @if(Route::has('login'))
                    <a href="{{ route('login') }}" title="Login Staf / Owner" aria-label="Login Staf / Owner"
                       class="flex h-10 w-10 items-center justify-center rounded-xl bg-brand-500 text-white shadow-[0_8px_18px_-8px_rgba(247,107,10,0.8)] transition hover:bg-brand-600">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 8V5a2 2 0 0 1 2-2h7a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-7a2 2 0 0 1-2-2v-3M3 12h11M11 9l3 3-3 3"/></svg>
                    </a>
                @endif
            @endauth
        </div>
    </aside>
@endif

<div class="{{ $bare ? '' : 'pb-24 lg:pb-0 lg:pl-[84px] print:pb-0 print:pl-0' }}">
    <main class="{{ $bare ? '' : 'mx-auto w-full max-w-[1480px] px-4 py-6 sm:px-6 lg:px-8' }}">

        {{-- Flash Alerts --}}
        <div class="{{ $bare ? 'mx-auto w-full max-w-4xl px-4 pt-6' : '' }}">
            @if(session('success') || session('status'))
                <div class="mb-4 flex items-center justify-between gap-3 rounded-2xl bg-white px-4 py-3 text-sm shadow-card print:hidden" role="status">
                    <div class="flex items-center gap-3">
                        <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-emerald-50 text-emerald-600">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m5 12.5 4.5 4.5L19 7.5"/></svg>
                        </span>
                        <span class="font-bold text-ink">{{ session('success') ?? session('status') }}</span>
                    </div>
                    <button type="button" onclick="this.parentElement.remove()" class="text-lg leading-none text-muted hover:text-ink" aria-label="Tutup">&times;</button>
                </div>
            @endif

            @if(session('error'))
                <div class="mb-4 flex items-center justify-between gap-3 rounded-2xl bg-white px-4 py-3 text-sm shadow-card print:hidden" role="alert">
                    <div class="flex items-center gap-3">
                        <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-rose-50 font-black text-rose-600">!</span>
                        <span class="font-bold text-ink">{{ session('error') }}</span>
                    </div>
                    <button type="button" onclick="this.parentElement.remove()" class="text-lg leading-none text-muted hover:text-ink" aria-label="Tutup">&times;</button>
                </div>
            @endif

            @if($errors->any())
                <div class="mb-4 rounded-2xl border border-rose-100 bg-rose-50 px-4 py-3 text-sm text-rose-800 print:hidden" role="alert">
                    <p class="mb-1 font-bold">Periksa kembali isian formulir Anda:</p>
                    <ul class="list-inside list-disc space-y-0.5">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </div>

        {{-- Main Page Content --}}
        @yield('content')
    </main>
</div>

@stack('scripts')
</body>
</html>