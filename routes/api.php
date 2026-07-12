<?php

use App\Http\Controllers\Api\V1\CustomerApiController;
use App\Http\Controllers\Api\V1\InventoryApiController;
use App\Http\Controllers\Api\V1\MetaApiController;
use App\Http\Controllers\Api\V1\OrderApiController;
use App\Http\Controllers\Api\V1\ProductApiController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')
    ->middleware(['auth.apikey', 'ip.block', 'throttle:api-key'])
    ->group(function () {
        Route::post('/orders', [OrderApiController::class, 'upsert'])->name('api.orders.upsert');
        Route::get('/orders/{ref}', [OrderApiController::class, 'show'])->name('api.orders.show');

        Route::get('/products', [ProductApiController::class, 'index'])->name('api.products.index');
        Route::post('/products/bulk', [ProductApiController::class, 'bulk'])->name('api.products.bulk');

        Route::get('/inventory', [InventoryApiController::class, 'index'])->name('api.inventory.index');
        Route::post('/inventory/bulk', [InventoryApiController::class, 'bulk'])->name('api.inventory.bulk');

        Route::post('/customers/bulk', [CustomerApiController::class, 'bulk'])->name('api.customers.bulk');

        Route::get('/pickup-locations', [MetaApiController::class, 'pickupLocations'])->name('api.pickup-locations');
        Route::get('/delivery-partners', [MetaApiController::class, 'deliveryPartners'])->name('api.delivery-partners');
    });
