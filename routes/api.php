<?php

use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\ProductController;
use App\Http\Controllers\Api\V1\CartController;
use App\Http\Controllers\Api\V1\OrderController;
use App\Http\Controllers\Api\V1\PaymentController;
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

Route::prefix('v1')->group(function () {
    
    // ========== Routes عمومی ==========
    Route::post('/auth/register', [AuthController::class, 'register']);
    Route::post('/auth/login', [AuthController::class, 'login']);
    
    Route::get('/products', [ProductController::class, 'index']);
    Route::get('/products/{slug}', [ProductController::class, 'show']);
    Route::get('/products/category/{categorySlug}', [ProductController::class, 'byCategory']);
    Route::get('/products/search', [ProductController::class, 'search']);
    Route::get('/products/best-sellers', [ProductController::class, 'bestSellers']);

    // ========== Routes محافظت‌شده ==========
    Route::middleware(['auth:sanctum'])->group(function () {
        
        // احراز هویت
        Route::post('/auth/logout', [AuthController::class, 'logout']);
        Route::get('/auth/profile', [AuthController::class, 'profile']);
        
        // سبد خرید
        Route::prefix('/cart')->group(function () {
            Route::get('/', [CartController::class, 'index']);
            Route::post('/add', [CartController::class, 'add']);
            Route::put('/update/{cartItemId}', [CartController::class, 'update']);
            Route::delete('/remove/{cartItemId}', [CartController::class, 'remove']);
            Route::delete('/clear', [CartController::class, 'clear']);
            Route::get('/total', [CartController::class, 'total']);
        });
        
        // سفارشات
        Route::prefix('/orders')->group(function () {
            Route::get('/', [OrderController::class, 'index']);
            Route::get('/{orderId}', [OrderController::class, 'show']);
            Route::post('/checkout', [OrderController::class, 'checkout']);
            Route::post('/{orderId}/cancel', [OrderController::class, 'cancel']);
        });
        
        // پرداخت
        Route::post('/payment/process', [PaymentController::class, 'process']);
        Route::get('/payment/status/{orderId}', [PaymentController::class, 'status']);
        
        // ========== Routes ادمین ==========
        Route::middleware(['admin'])->group(function () {
            Route::post('/admin/products', [ProductController::class, 'store']);
            Route::put('/admin/products/{id}', [ProductController::class, 'update']);
            Route::delete('/admin/products/{id}', [ProductController::class, 'destroy']);
            
            Route::get('/admin/orders', [OrderController::class, 'adminIndex']);
            Route::put('/admin/orders/{orderId}/status', [OrderController::class, 'updateStatus']);
            Route::get('/admin/stats', [OrderController::class, 'stats']);
        });
    });

    // ========== Route تست ==========
    Route::post('/test-cart', function(Request $request) {
        return response()->json([
            'received' => $request->all(),
            'product_id' => $request->product_id
        ]);
    });
});