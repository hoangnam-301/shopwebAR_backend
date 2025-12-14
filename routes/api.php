<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\OrderDetailController;
use App\Http\Controllers\ProductImageController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\TokenController;
use App\Http\Controllers\AuthController;


Route::prefix('v1')->group(function () {
    // Product Routes
    Route::get('products', [ProductController::class, 'index']);
    Route::post('products', [ProductController::class, 'store']);
    Route::get('products/{id}', [ProductController::class, 'show']);
    Route::put('products/{id}', [ProductController::class, 'update']);
    Route::delete('products/{id}', [ProductController::class, 'destroy']);

    // Category Routes
    Route::get('categories', [CategoryController::class, 'index']);
    Route::post('categories', [CategoryController::class, 'store']);
    Route::get('categories/{id}', [CategoryController::class, 'show']);
    Route::put('categories/{id}', [CategoryController::class, 'update']);
    Route::delete('categories/{id}', [CategoryController::class, 'destroy']);

    // Order Routes
    Route::get('orders', [OrderController::class, 'index']);
    Route::post('orders', [OrderController::class, 'store']);
    Route::get('orders/{id}', [OrderController::class, 'show']);
    Route::put('orders/{id}', [OrderController::class, 'update']);
    Route::delete('orders/{id}', [OrderController::class, 'destroy']);

    // Order Details Routes
    Route::get('order-details', [OrderDetailController::class, 'index']);
    Route::post('order-details', [OrderDetailController::class, 'store']);
    Route::get('order-details/{id}', [OrderDetailController::class, 'show']);
    Route::put('order-details/{id}', [OrderDetailController::class, 'update']);
    Route::delete('order-details/{id}', [OrderDetailController::class, 'destroy']);

    // Product Image Routes
    Route::get('product-images', [ProductImageController::class, 'index']);
    Route::post('product-images', [ProductImageController::class, 'store']);
    Route::get('product-images/{id}', [ProductImageController::class, 'show']);
    Route::put('product-images/{id}', [ProductImageController::class, 'update']);
    Route::delete('product-images/{id}', [ProductImageController::class, 'destroy']);

    // Role Routes
    Route::get('roles', [RoleController::class, 'index']);
    Route::post('roles', [RoleController::class, 'store']);
    Route::get('roles/{id}', [RoleController::class, 'show']);
    Route::put('roles/{id}', [RoleController::class, 'update']);
    Route::delete('roles/{id}', [RoleController::class, 'destroy']);

    // Token Routes
    Route::get('tokens', [TokenController::class, 'index']);
    Route::post('tokens', [TokenController::class, 'store']);
    Route::get('tokens/{id}', [TokenController::class, 'show']);
    Route::put('tokens/{id}', [TokenController::class, 'update']);
    Route::delete('tokens/{id}', [TokenController::class, 'destroy']);

    // Auth Routes
    Route::post('register', [AuthController::class, 'register']);
    Route::post('login', [AuthController::class, 'login']);

    Route::middleware('auth:sanctum')->group(function () {
        Route::post('logout', [AuthController::class, 'logout']);
    });
});
