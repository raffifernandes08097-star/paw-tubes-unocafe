<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\TransactionController;

// ==================== SLOT ANGGOTA 1: RAFFI (AUTH & USERS) ====================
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
Route::middleware(['auth', 'role:owner,staff'])->group(function () {
    Route::get('/transactions', [TransactionController::class, 'index'])->name('transactions.index');
    Route::get('/transactions/create', [TransactionController::class, 'create'])->name('transactions.create');
    Route::post('/transactions', [TransactionController::class, 'store'])->name('transactions.store');
    Route::patch('/transactions/{transaction}/status', [TransactionController::class, 'updateStatus'])->name('transactions.status');
    Route::get('/transactions/{transaction}/edit', [TransactionController::class, 'edit'])->name('transactions.edit');
    Route::put('/transactions/{transaction}', [TransactionController::class, 'update'])->name('transactions.update');
    Route::delete('/transactions/{transaction}', [TransactionController::class, 'destroy'])->name('transactions.destroy');
});

// ==================== SLOT ANGGOTA 5: DAVI (KEUANGAN & LAPORAN) =============