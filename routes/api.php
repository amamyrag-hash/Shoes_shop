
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
    Route::get('/products', [ProductController::class, 'index'])
        ->can('viewAny', Product::class);

    Route::get('/products/{product}', [ProductController::class, 'show'])
        ->can('view', 'product');

    Route::post('/products', [ProductController::class, 'store'])
        ->can('create', Product::class);

    Route::match(['put', 'patch'], '/products/{product}', [ProductController::class, 'update'])
        ->can('update', 'product');

    Route::delete('/products/{product}', [ProductController::class, 'destroy'])
        ->can('delete', 'product');

    // Orders
    Route::get('/orders', [OrderController::class, 'index'])
        ->can('viewAny', Order::class);

    Route::post('/orders', [OrderController::class, 'store'])
        ->can('create', Order::class);

    Route::get('/orders/{order}', [OrderController::class, 'show'])
        ->can('view', 'order');
});