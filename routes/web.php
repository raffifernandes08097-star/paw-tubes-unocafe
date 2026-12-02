<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// ==================== SLOT ANGGOTA 1: RAFFI (AUTH & USERS) ====================
Route::get('/', function () {
    if (auth()->check()) {
        if (auth()->user()->role === 'owner') {
            return Route::has('dashboard')
                ? redirect()->route('dashboard')
                : redirect()->route('users.index');
        }

        return Route::has('transactions.create')
            ? redirect()->route('transactions.create')
            : view('layouts.app');
    }

    return redirect()->route('login');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

Route::middleware(['auth', 'role:owner'])->group(function () {
    Route::resource('users', UserController::class)->except(['show']);
});

// ==================== SLOT ANGGOTA 2: GRECIA (KATALOG & KATEGORI) ============

// ==================== SLOT ANGGOTA 3: RAOUL (MENU & BAHAN BAKU) =============

// ==================== SLOT ANGGOTA 4: DIVIA (KASIR POS) =====================

// ==================== SLOT ANGGOTA 5: DAVI (KEUANGAN & LAPORAN) =============
Route::middleware(['auth'])->group(function () {
    Route::get('/expenses', [ExpenseController::class, 'index'])->name('expenses.index');
    Route::post('/expenses', [ExpenseController::class, 'store'])->name('expenses.store');
});

Route::middleware(['auth', 'role:owner'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/reports/sales/csv', [ReportController::class, 'csv'])->name('reports.sales.csv');
    Route::get('/reports/sales/pdf', [ReportController::class, 'pdf'])->name('reports.sales.pdf');
});