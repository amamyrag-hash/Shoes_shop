
<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ProductController;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Public routes

Route::post('/register', [
    AuthController::class,
    'register'
]);

Route::post('/login', [
    AuthController::class,
    'login'
])->middleware('throttle:login');

 Route::get('/products/{product}', [
        ProductController::class,
        'show'
    ])->can('view', 'product');


// Authenticated routes
Route::get('/products', [
        ProductController::class,
        'index'
    ]);

Route::middleware('auth:sanctum')->group(function () {

    Route::get('/user', function (Request $request) {
        return $request->user();
    });

    Route::get('/me', [
        AuthController::class,
        'me'
    ]);

    Route::post('/logout', [
        AuthController::class,
        'logout'
    ]);


    // Products

    Route::post('/products', [
        ProductController::class,
        'store'
    ])->can('create', Product::class);

    Route::put('/products/{product}', [
        ProductController::class,
        'update'
    ])->can('update', 'product');

    Route::patch('/products/{product}', [
        ProductController::class,
        'update'
    ])->can('update', 'product');

    Route::delete('/products/{product}', [
        ProductController::class,
        'destroy'
    ])->can('delete', 'product');


    // Orders

    Route::get('/orders', [
        OrderController::class,
        'index'
    ])->can('viewAny', Order::class);

    Route::post('/orders', [
        OrderController::class,
        'store'
    ])->can('create', Order::class);

    Route::get('/orders/{order}', [OrderController::class,'show'])
    ->can('view', 'order');

    Route::put('/orders/{order}', [
        OrderController::class,
        'update'
    ])->can('update', 'order');

    Route::delete('/orders/{order}', [
        OrderController::class,
        'destroy'
    ])->can('delete', 'order');

});

// پرداخت: کاربر لاگین‌کرده و فقط برای سفارش خودش
Route::post('/orders/{order}/pay', [PaymentController::class, 'pay'])
    ->middleware('auth:sanctum')
    ->can('pay', 'order');

// بازگشت از درگاه: بدون توکن
Route::get('/payment/callback', [PaymentController::class, 'callback'])
    ->name('payment.callback');