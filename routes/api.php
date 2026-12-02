<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;

// ==================== API SLOT ANGGOTA 1 (USERS) ====================
Route::get('/users', [UserController::class, 'apiIndex']);
Route::get('/users/{id}', [UserController::class, 'apiShow']);

// ==================== API SLOT ANGGOTA 2 (CATEGORIES & CATALOG) =====

// ==================== API SLOT ANGGOTA 3 (MENUS & INGREDIENTS) ======

// ==================== API SLOT ANGGOTA 4 (TRANSACTIONS) =============

// ==================== API SLOT ANGGOTA 5 (EXPENSES) =================