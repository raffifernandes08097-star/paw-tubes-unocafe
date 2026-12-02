@extends('layouts.app')

@section('title', 'Login Sistem — Uno Cafe POS')

@section('content')
<div class="max-w-md mx-auto mt-6 bg-white rounded-2xl shadow-sm border border-stone-200 p-6 sm:p-8">
    <div class="text-center mb-6">
        <span class="inline-block bg-amber-100 text-amber-900 text-xs font-bold px-3 py-1 rounded-full mb-2">
            Akses Internal Gerai
        </span>
        <h1 class="text-2xl font-bold text-stone-900">Masuk ke Uno Cafe</h1>
        <p class="text-sm text-stone-500 mt-1">Gunakan akun Owner atau Staf Kasir untuk melanjutkan.</p>
    </div>

    <form action="{{ route('login.post') }}" method="POST" class="space-y-4">
        @csrf

        <div>
            <label for="email" class="block text-sm font-medium text-stone-700 mb-1">Email</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus
                   placeholder="owner@unocafe.id"
                   class="w-full rounded-lg border border-stone-300 px-3.5 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-amber-600">
            @error('email')
                <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="password" class="block text-sm font-medium text-stone-700 mb-1">Kata Sandi</label>
            <input type="password" id="password" name="password" required
                   placeholder="••••••••"
                   class="w-full rounded-lg border border-stone-300 px-3.5 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-amber-600">
            @error('password')
                <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex items-center justify-between text-xs text-stone-600">
            <label class="inline-flex items-center gap-2">
                <input type="checkbox" name="remember" class="rounded border-stone-300 text-amber-800 focus:ring-amber-600">
                <span>Ingat sesi login</span>
            </label>
        </div>

        <button type="submit"
                class="w-full bg-amber-800 hover:bg-amber-700 text-white font-semibold py-2.5 px-4 rounded-lg text-sm transition">
            Masuk Sekarang
        </button>
    </form>

    <div class="mt-6 pt-4 border-t border-stone-100 text-xs text-stone-500 space-y-1">
        <p class="font-semibold text-stone-700">Akun Demo Pengujian:</p>
        <p>• Owner: <code class="bg-stone-100 px-1.5 py-0.5 rounded">owner@unocafe.id</code> / <code class="bg-stone-100 px-1.5 py-0.5 rounded">password</code></p>
        <p>• Staf Kasir: <code class="bg-stone-100 px-1.5 py-0.5 rounded">kasir1@unocafe.id</code> / <code class="bg-stone-100 px-1.5 py-0.5 rounded">password</code></p>
    </div>
</div>
@endsection