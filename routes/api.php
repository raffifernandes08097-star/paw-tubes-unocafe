<?php

use Illuminate\Http\Request;
use App\Http\Controllers\TransactionController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\IngredientController;

// ==================== API SLOT ANGGOTA 1 (USERS) ====================
Route::get('/users', [UserController::class, 'apiIndex']);
Route::get('/users/{id}', [UserController::class, 'apiShow']);

// ==================== API SLOT ANGGOTA 2 (CATEGORIES & CATALOG) =====

// ==================== API SLOT ANGGOTA 3 (MENUS & INGREDIENTS) ======
Route::get('/menus', [MenuController::class, 'apiIndex']);
Route::get('/menus/{id}', [MenuController::class, 'apiShow']);
Route::get('/ingredients', [IngredientController::class, 'apiIndex']);
Route::get('/ingredients/{id}', [IngredientController::class, 'apiShow']);

// ==================== API SLOT ANGGOTA 4 (TRANSACTIONS) =============
Route::get('/transactions', [TransactionController::class, 'apiIndex']);
Route::get('/transactions/{id}', [TransactionController::class, 'apiShow']);

// ==================== API SLOT ANGGOTA 5 (EXPENSES) =================