@extends('layouts.app')

@section('title', 'Login Staf & Owner — Uno Cafe POS')
@section('bare', 'yes')

@section('content')
<div class="flex min-h-[calc(100vh-5rem)] items-center justify-center px-4 py-8">
    <div class="grid w-full max-w-4xl overflow-hidden rounded-3xl bg-white shadow-card md:grid-cols-2">

        {{-- Form side --}}
        <div class="p-7 sm:p-10">
            <div class="mb-8 flex items-center gap-3">
                <svg width="44" height="26" viewBox="0 0 48 28" fill="none" stroke-linecap="round" aria-hidden="true">
                    <path d="M7 22 15 5" stroke="#F76B0A" stroke-width="7"/>
                    <path d="M19 22 27 5" stroke="#F76B0A" stroke-width="7"/>
                    <path d="M31 22 39 5" stroke="#FFB27C" stroke-width="7"/>
                </svg>
                <span class="text-lg font-black tracking-tight">Uno Cafe</span>
            </div>

            <h1 class="page-title">Selamat datang kembali</h1>
            <p class="page-sub">Masuk dengan akun Owner atau Staf Kasir Anda.</p>

            <form method="POST" action="{{ route('login.post') }}" class="mt-7 space-y-4">
                @csrf

                <div>
                    <label for="email" class="field-label">Alamat Email</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                           placeholder="owner@unocafe.id" class="field">
                </div>

                <div>
                    <label for="password" class="field-label">Kata Sandi</label>
                    <input id="password" type="password" name="password" required
                           placeholder="••••••••" class="field">
                </div>

                <div class="flex items-center justify-between text-sm">
                    <label class="inline-flex cursor-pointer items-center gap-2 text-ink">
                        <input type="checkbox" name="remember" class="h-4 w-4 rounded border-line accent-brand-500">
                        <span>Ingat sesi saya</span>
                    </label>
                    @if(Route::has('catalog.index'))
                        <a href="{{ route('catalog.index') }}" class="font-bold text-brand-600 hover:underline">
                            Lihat katalog
                        </a>
                    @endif
                </div>

                <button type="submit" class="btn btn-primary w-full !py-3">
                    Masuk
                </button>
            </form>

            {{-- One-Click Demo Credentials Helper --}}
            <div class="mt-7 border-t border-dashed border-line pt-5">
                <p class="mb-2.5 text-xs font-bold text-muted">Isi cepat akun demo</p>
                <div class="grid grid-cols-2 gap-2">
                    <button type="button" onclick="fillDemo('owner@unocafe.id', 'password')"
                            class="rounded-xl bg-soft px-3 py-2.5 text-left transition hover:bg-brand-50">
                        <span class="block text-sm font-bold text-ink">Owner Demo</span>
                        <span class="text-xs text-muted">owner@unocafe.id</span>
                    </button>
                    <button type="button" onclick="fillDemo('kasir1@unocafe.id', 'password')"
                            class="rounded-xl bg-soft px-3 py-2.5 text-left transition hover:bg-brand-50">
                        <span class="block text-sm font-bold text-ink">Staff Kasir</span>
                        <span class="text-xs text-muted">kasir1@unocafe.id</span>
                    </button>
                </div>
            </div>
        </div>

        {{-- Visual side --}}
        <div class="relative hidden min-h-[460px] md:block">
            <img src="https://images.unsplash.com/photo-1555507036-ab1f4038808a?auto=format&fit=crop&w=900&q=80"
                 alt="Croissant hangat di Uno Cafe" class="absolute inset-0 h-full w-full object-cover">
            <div class="absolute inset-0 bg-gradient-to-t from-brand-700/80 via-brand-500/20 to-transparent"></div>
            <div class="absolute inset-x-0 bottom-0 p-8 text-white">
                <p class="text-2xl font-black leading-snug">Pesanan tercatat rapi,<br>stok selalu terpantau.</p>
                <p class="mt-2 text-sm text-white/85">Kasir, menu, bahan baku, dan laporan dalam satu tempat.</p>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
function fillDemo(email, password) {
    document.getElementById('email').value = email;
    document.getElementById('password').value = password;
}
</script>
@endpush
@endsection