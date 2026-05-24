<?php

use Illuminate\Support\Facades\Route;
use EkaterinaUmetskaya\FlowerSuite\Http\Controllers\Api\CategoryApiController;
use EkaterinaUmetskaya\FlowerSuite\Http\Controllers\Api\CustomerApiController;
use EkaterinaUmetskaya\FlowerSuite\Http\Controllers\Api\OrderApiController;
use EkaterinaUmetskaya\FlowerSuite\Http\Controllers\Api\ProductApiController;
use EkaterinaUmetskaya\FlowerSuite\Http\Controllers\Api\SupplierApiController;
use EkaterinaUmetskaya\FlowerSuite\Http\Controllers\Api\UtilityApiController;
use EkaterinaUmetskaya\FlowerSuite\Http\Controllers\Api\WarehouseApiController;

Route::middleware(config('flower-suite.api_middleware', ['api', 'flower.api.version']))
    ->prefix(config('flower-suite.api_prefix', 'shop-api'))
    ->as('flower-suite.api.')
    ->group(function () {
        Route::apiResource('categories', CategoryApiController::class);
        Route::apiResource('products', ProductApiController::class);
        Route::apiResource('suppliers', SupplierApiController::class);
        Route::apiResource('customers', CustomerApiController::class);
        Route::apiResource('warehouses', WarehouseApiController::class);
        Route::apiResource('orders', OrderApiController::class);

        Route::get('currency/{code?}', [UtilityApiController::class, 'currency'])->name('currency');
        Route::post('delivery/calculate', [UtilityApiController::class, 'delivery'])
            ->middleware('flower.api.version:2')
            ->name('delivery.calculate');
    });
