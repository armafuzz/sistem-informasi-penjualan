<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Category\CategoryController;
use App\Http\Controllers\Product\ProductController;
use App\Http\Controllers\ProductMainImage\ProductMainImageController;
use App\Http\Controllers\ProductGalleryImage\ProductGalleryImageController;
use App\Http\Controllers\Sale\SaleController;
use App\Http\Controllers\Dashboard\DashboardController;

Route::prefix('categories')->group(function () {
    Route::get('/', [CategoryController::class, 'index']);
    Route::post('/', [CategoryController::class, 'store']);
    Route::put('/{category}', [CategoryController::class, 'update']);
    Route::delete('/{category}', [CategoryController::class, 'destroy']);
});

Route::prefix('products')->group(function () {
    Route::get('/', [ProductController::class, 'index']);
    Route::post('/', [ProductController::class, 'store']);
    Route::put('/{product}', [ProductController::class, 'update']);
    Route::delete('/{product}', [ProductController::class, 'destroy']);
});

Route::prefix('products/{product}/main-image')->group(function () {
    Route::get('/', [ProductMainImageController::class, 'show']);
    Route::post('/', [ProductMainImageController::class, 'store']);
    Route::put('/', [ProductMainImageController::class, 'update']);
    Route::delete('/', [ProductMainImageController::class, 'destroy']);
});

Route::prefix('products/{product}/galleries')->group(function () {
    Route::get('/', [ProductGalleryImageController::class, 'index']);
    Route::post('/', [ProductGalleryImageController::class, 'store']);
    Route::put('/{gallery}', [ProductGalleryImageController::class, 'update']);
    Route::delete('/{gallery}', [ProductGalleryImageController::class, 'destroy']);
});

Route::prefix('sales')->group(function () {
    Route::get('/', [SaleController::class, 'index']);
    Route::post('/', [SaleController::class, 'store']);
});

Route::prefix('sales')->group(function () {
    Route::get('/', [SaleController::class, 'index']);
    Route::post('/', [SaleController::class, 'store']);
    Route::get('/{sale}', [SaleController::class, 'show']);
});

Route::get('/dashboard', [DashboardController::class, 'index']);