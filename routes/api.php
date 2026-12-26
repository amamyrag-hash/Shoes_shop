<?php

use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProductController;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::middleware('auth:sanctum')->group(function(){
    Route::apiResource('/products', ProductController::class)->only('index')->can('viewAny' , Product::class);
    Route::apiResource('/products' , ProductController::class )->only('show')->middleware('can:view, product');
        Route::apiResource('/products', ProductController::class)->only(['store'])->middleware('can:create,product');
        Route::apiResource('/products', ProductController::class)->only(['update'])
            ->middleware('can:update,product');
        Route::apiResource('/products', ProductController::class)->only(['destroy'])
            ->middleware('can:delete,product');
    Route::get('/orders', [OrderController::class, 'index'])->can('viewAny', Order::class);
    Route::post('/orders', [OrderController::class, 'store'])->can('create', Order::class);
    Route::get('/orders/{order}', [OrderController::class, 'show'])->can('view', 'order');
});
