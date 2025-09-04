<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SaleController;
use App\Http\Controllers\SimpleAuthController;
use Illuminate\Support\Facades\Route;

// Rotas de autenticação simples
Route::get('/auth', [SimpleAuthController::class, 'showLoginForm'])->name('simple.auth');
Route::post('/auth', [SimpleAuthController::class, 'login'])->name('simple.auth.login');
Route::post('/logout', [SimpleAuthController::class, 'logout'])->name('simple.auth.logout');

Route::get('/', function () {
    return view('landing');
});

Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard')->middleware('simple.auth');

Route::resource('products', ProductController::class)->middleware('simple.auth');
Route::resource('sales', SaleController::class)->middleware('simple.auth');
Route::post('sales/{sale}/pay', [SaleController::class, 'pay'])->name('sales.pay')->middleware('simple.auth');
Route::get('/reports', [ReportController::class, 'index'])->name('reports.index')->middleware('simple.auth');
