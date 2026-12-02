<?php

use App\Http\Controllers\IngredientController;
use App\Http\Controllers\MenuController;
use Illuminate\Support\Facades\Route;

// ==================== API SLOT ANGGOTA 3: RAOUL (MENUS & INGREDIENTS) ====
Route::get('/menus', [MenuController::class, 'apiIndex']);
Route::get('/menus/{id}', [MenuController::class, 'apiShow']);
Route::get('/ingredients', [IngredientController::class, 'apiIndex']);
Route::get('/ingredients/{id}', [IngredientController::class, 'apiShow']);