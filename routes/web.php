<?php

use App\Http\Controllers\AuthController;
<<<<<<< HEAD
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

=======
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\IngredientController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\TransactionController;
use Illuminate\Support\Facades\Route;

// ==================== SLOT ANGGOTA 1: RAFFI (AUTH & USERS) ====================
>>>>>>> origin/main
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
Route::get('/', [CatalogController::class, 'index'])->name('catalog.index');

Route::middleware(['auth', 'role:owner'])->group(function () {
    Route::resource('categories', CategoryController::class)->except(['show']);
});

// ==================== SLOT ANGGOTA 3: RAOUL (MENU & BAHAN BAKU) =============
Route::middleware(['auth', 'role:owner'])->group(function () {
    Route::prefix('menus')->name('menus.')->group(function () {
        Route::get('/create', [MenuController::class, 'create'])->name('create');
        Route::post('/', [MenuController::class, 'store'])->name('store');
        Route::get('/{menu}/edit', [MenuController::class, 'edit'])->name('edit');
        Route::put('/{menu}', [MenuController::class, 'update'])->name('update');
        Route::delete('/{menu}', [MenuController::class, 'destroy'])->name('destroy');
    });

    Route::prefix('ingredients')->name('ingredients.')->group(function () {
        Route::get('/create', [IngredientController::class, 'create'])->name('create');
        Route::post('/', [IngredientController::class, 'store'])->name('store');
        Route::get('/{ingredient}/edit', [IngredientController::class, 'edit'])->name('edit');
        Route::put('/{ingredient}', [IngredientController::class, 'update'])->name('update');
        Route::delete('/{ingredient}', [IngredientController::class, 'destroy'])->name('destroy');
    });
});

// Akses Owner & Staf: Lihat daftar + Update ketersediaan harian menu & stok fisik bahan baku
Route::middleware('auth')->group(function () {
    Route::get('/menus', [MenuController::class, 'index'])->name('menus.index');
    Route::patch('/menus/{menu}/toggle', [MenuController::class, 'toggleAvailability'])
        ->name('menus.toggle');
    Route::patch('/menus/{menu}/toggle-availability', [MenuController::class, 'toggleAvailability'])
        ->name('menus.toggle-availability');

    Route::get('/ingredients', [IngredientController::class, 'index'])->name('ingredients.index');
    Route::patch('/ingredients/{ingredient}/stock', [IngredientController::class, 'updateStock'])
        ->name('ingredients.stock');
    Route::patch('/ingredients/{ingredient}/update-stock', [IngredientController::class, 'updateStock'])
        ->name('ingredients.update-stock');
});

// ==================== SLOT ANGGOTA 4: DIVIA (KASIR POS) =====================
Route::middleware(['auth', 'role:owner,staff'])->group(function () {
    Route::resource('transactions', TransactionController::class);
});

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