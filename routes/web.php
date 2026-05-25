<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\SaleController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\StockController;

Route::get('/login', [AuthController::class, 'showLogin'])
    ->name('login')
    ->middleware('guest');

Route::post('/login', [AuthController::class, 'login'])
    ->name('login.process')
    ->middleware('guest');

Route::post('/logout', [AuthController::class, 'logout'])
    ->name('logout')
    ->middleware('auth');

Route::middleware('auth')->group(function () {
    Route::get('/', function () {
        if (auth()->user()->role === 'kasir') {
            return redirect()->route('pos.index');
        }

        if (auth()->user()->role === 'owner') {
            return redirect()->route('reports.sales');
        }

        return redirect()->route('products.index');
    });

    Route::middleware('role:admin,kasir')->group(function () {
        Route::get('/pos', [SaleController::class, 'index'])->name('pos.index');
        Route::post('/pos/checkout', [SaleController::class, 'checkout'])->name('pos.checkout');
        Route::get('/sales/{sale}/receipt', [SaleController::class, 'receipt'])->name('sales.receipt');
    });

    Route::middleware('role:admin')->group(function () {
        Route::resource('categories', CategoryController::class);
        Route::resource('suppliers', SupplierController::class);
        Route::resource('products', ProductController::class);

        Route::get('/stocks/in/create', [StockController::class, 'create'])->name('stocks.in.create');
        Route::post('/stocks/in', [StockController::class, 'store'])->name('stocks.in.store');
    });

    Route::middleware('role:admin,owner')->group(function () {
        Route::get('/reports/sales', [ReportController::class, 'sales'])->name('reports.sales');
        Route::get('/reports/sales/{sale}', [ReportController::class, 'saleDetail'])->name('reports.sales.detail');
        Route::get('/reports/stocks', [ReportController::class, 'stocks'])->name('reports.stocks');
        Route::get('/reports/stock-movements', [ReportController::class, 'stockMovements'])->name('reports.stock-movements');
    });
});
