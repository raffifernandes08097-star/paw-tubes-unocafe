<?php

use App\Http\Controllers\ReportController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ExpenseController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});


Route::get('/expenses', [ExpenseController::class, 'index'])->name('expenses.index');
Route::post('/expenses', [ExpenseController::class, 'store'])->name('expenses.store');
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard.index');
Route::get('/reports/sales/csv', [ReportController::class, 'csv'])->name('reports.sales.csv');
Route::get('/reports/sales/pdf', [ReportController::class, 'pdf'])->name('reports.sales.pdf');