<?php

use App\Http\Controllers\IngredientController;
use App\Http\Controllers\MenuController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('menus.index');
});

Route::prefix('menus')->name('menus.')->group(function () {
    Route::get('/', [MenuController::class, 'index'])->name('index');
    Route::get('/create', [MenuController::class, 'create'])->name('create');
    Route::post('/', [MenuController::class, 'store'])->name('store');
    Route::get('/{menu}/edit', [MenuController::class, 'edit'])->name('edit');
    Route::put('/{menu}', [MenuController::class, 'update'])->name('update');
    Route::delete('/{menu}', [MenuController::class, 'destroy'])->name('destroy');
    Route::patch('/{menu}/toggle-availability', [MenuController::class, 'toggleAvailability'])->name('toggle-availability');    
});

Route::prefix('ingredients')->name('ingredients.')->group(function () {
    Route::get('/', [IngredientController::class, 'index'])->name('index');
    Route::get('/create', [IngredientController::class, 'create'])->name('create');
    Route::post('/', [IngredientController::class, 'store'])->name('store');
    Route::get('/{ingredient}/edit', [IngredientController::class, 'edit'])->name('edit');
    Route::put('/{ingredient}', [IngredientController::class, 'update'])->name('update');
    Route::delete('/{ingredient}', [IngredientController::class, 'destroy'])->name('destroy');
    Route::patch('/{ingredient}/update-stock', [IngredientController::class, 'updateStock'])->name('update-stock');
});