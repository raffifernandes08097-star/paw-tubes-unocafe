<?php

use App\Http\Controllers\CatalogController;
use App\Http\Controllers\CategoryController;
use Illuminate\Support\Facades\Route;

// ==================== SLOT ANGGOTA 2: KATALOG & KATEGORI ====================
Route::get('/', [CatalogController::class, 'index'])->name('catalog.index');

Route::middleware(['auth', 'role:owner'])->group(function () {
    Route::resource('categories', CategoryController::class)->except(['show']);
}); 