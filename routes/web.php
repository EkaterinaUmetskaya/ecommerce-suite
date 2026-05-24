<?php

use Illuminate\Support\Facades\Route;
use EkaterinaUmetskaya\FlowerSuite\Http\Controllers\Crud\CategoryController;
use EkaterinaUmetskaya\FlowerSuite\Http\Controllers\Crud\CustomerController;
use EkaterinaUmetskaya\FlowerSuite\Http\Controllers\Crud\OrderController;
use EkaterinaUmetskaya\FlowerSuite\Http\Controllers\Crud\ProductController;
use EkaterinaUmetskaya\FlowerSuite\Http\Controllers\Crud\SupplierController;
use EkaterinaUmetskaya\FlowerSuite\Http\Controllers\Crud\WarehouseController;
use EkaterinaUmetskaya\FlowerSuite\Http\Controllers\DashboardController;

Route::middleware(config('flower-suite.web_middleware', ['web']))
    ->prefix(config('flower-suite.web_prefix', 'shop-panel'))
    ->as('flower-suite.')
    ->group(function () {
        Route::get('/', DashboardController::class)->name('dashboard');
        Route::resource('categories', CategoryController::class);
        Route::resource('products', ProductController::class);
        Route::resource('suppliers', SupplierController::class);
        Route::resource('customers', CustomerController::class);
        Route::resource('warehouses', WarehouseController::class);
        Route::resource('orders', OrderController::class);
    });
