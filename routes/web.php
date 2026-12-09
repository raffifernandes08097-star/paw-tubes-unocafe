<?php

use App\Http\Controllers\CatalogController;
use App\Http\Controllers\CategoryController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\IngredientController;

<<<<<<< HEAD
// ==================== SLOT ANGGOTA 2: KATALOG & KATEGORI ====================
Route::get('/', [CatalogController::class, 'index'])->name('catalog.index');

Route::middleware(['auth', 'role:owner'])->group(function () {
    Route::resource('categories', CategoryController::class)->except(['show']);
}); 
=======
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
Route::middleware(['auth', 'role:owner'])->group(function () {
    Route::prefix('menus')->name('menus.')->group(function () {
        Route::get('/', [MenuController::class, 'index'])->name('index');
        Route::get('/create', [MenuController::class, 'create'])->name('create');
        Route::post('/', [MenuController::class, 'store'])->name('store');
        Route::get('/{menu}/edit', [MenuController::class, 'edit'])->name('edit');
        Route::put('/{menu}', [MenuController::class, 'update'])->name('update');
        Route::delete('/{menu}', [MenuController::class, 'destroy'])->name('destroy');
    });

    Route::prefix('ingredients')->name('ingredients.')->group(function () {
        Route::get('/', [IngredientController::class, 'index'])->name('index');
        Route::get('/create', [IngredientController::class, 'create'])->name('create');
        Route::post('/', [IngredientController::class, 'store'])->name('store');
        Route::get('/{ingredient}/edit', [IngredientController::class, 'edit'])->name('edit');
        Route::put('/{ingredient}', [IngredientController::class, 'update'])->name('update');
        Route::delete('/{ingredient}', [IngredientController::class, 'destroy'])->name('destroy');
    });
});

// Akses Staf & Owner untuk update ketersediaan harian menu dan stok bahan baku
Route::middleware('auth')->group(function () {
    Route::patch('/menus/{menu}/toggle-availability', [MenuController::class, 'toggleAvailability'])
        ->name('menus.toggle-availability');
    Route::patch('/ingredients/{ingredient}/update-stock', [IngredientController::class, 'updateStock'])
        ->name('ingredients.update-stock');
});

// ==================== SLOT ANGGOTA 4: DIVIA (KASIR POS) =====================

// ==================== SLOT ANGGOTA 5: DAVI (KEUANGAN & LAPORAN) =============
>>>>>>> main
