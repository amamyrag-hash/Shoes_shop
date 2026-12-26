
<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProductController;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Public routes
Route::post('/register', [AuthController::class, 'register']);

Route::post('/login', [AuthController::class, 'login'])
    ->middleware('throttle:login');

// Authenticated routes
Route::middleware('auth:sanctum')->group(function () {

    // User
    Route::get('/user', function (Request $request) {
        return $request->user();
    });

    Route::get('/me', [AuthController::class, 'me']);

    Route::post('/logout', [AuthController::class, 'logout']);

    // Products
    Route::apiResource('products', ProductController::class)
        ->only(['index'])
        ->can('viewAny', Product::class);

    Route::apiResource('products', ProductController::class)
        ->only(['show'])
        ->can('view', 'product');

    Route::apiResource('products', ProductController::class)
        ->only(['store'])
        ->can('create', Product::class);

    Route::apiResource('products', ProductController::class)
        ->only(['update'])
        ->can('update', 'product');

    Route::apiResource('products', ProductController::class)
        ->only(['destroy'])
        ->can('delete', 'product');

    // Orders
    Route::get('/orders', [OrderController::class, 'index'])
        ->can('viewAny', Order::class);

    Route::post('/orders', [OrderController::class, 'store'])
        ->can('create', Order::class);

    Route::get('/orders/{order}', [OrderController::class, 'show'])
        ->can('view', 'order');
});
