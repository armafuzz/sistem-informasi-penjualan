<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Web\DashboardController;
use App\Http\Controllers\Web\CategoryController;
use App\Http\Controllers\Web\ProductController;
use App\Http\Controllers\Web\ProductMainImageController;
use App\Http\Controllers\Web\ProductGalleryImageController;
use App\Http\Controllers\Web\SaleController;
use App\Http\Controllers\Auth\AuthController;

Route::get('/', [DashboardController::class, 'index'])
    ->name('dashboard');

Route::get('/categories', [CategoryController::class, 'index'])
    ->name('categories.index');

Route::post('/categories', [CategoryController::class, 'store'])
    ->name('categories.store');

Route::get('/categories/{category}/edit',
    [CategoryController::class, 'edit'])
    ->name('categories.edit');

Route::put('/categories/{category}',
    [CategoryController::class, 'update'])
    ->name('categories.update');

Route::delete('/categories/{category}',
    [CategoryController::class, 'destroy'])
    ->name('categories.destroy');

Route::get('/products', [ProductController::class, 'index'])
    ->name('products.index');

Route::get('/products/create', [ProductController::class, 'create'])
    ->name('products.create');

Route::post('/products', [ProductController::class, 'store'])
    ->name('products.store');

Route::get('/products/{product}/edit',
    [ProductController::class, 'edit'])
    ->name('products.edit');

Route::put('/products/{product}',
    [ProductController::class, 'update'])
    ->name('products.update');

Route::delete('/products/{product}',
    [ProductController::class, 'destroy'])
    ->name('products.destroy');

Route::post('/products/{product}/main-image',
    [ProductMainImageController::class, 'store'])
    ->name('products.main-image.store');

Route::put('/products/{product}/main-image',
    [ProductMainImageController::class, 'update'])
    ->name('products.main-image.update');

Route::delete('/products/{product}/main-image',
    [ProductMainImageController::class, 'destroy'])
    ->name('products.main-image.destroy');

Route::post('/products/{product}/galleries',
    [ProductGalleryImageController::class, 'store'])
    ->name('products.galleries.store');

Route::put('/products/{product}/galleries/{gallery}',
    [ProductGalleryImageController::class, 'update'])
    ->name('products.galleries.update');

Route::delete('/products/{product}/galleries/{gallery}',
    [ProductGalleryImageController::class, 'destroy'])
    ->name('products.galleries.destroy');

Route::get('/sales/create', [SaleController::class, 'create'])
    ->name('sales.create');

Route::post('/sales', [SaleController::class, 'store'])
    ->name('sales.store');  

Route::get('/sales', [SaleController::class, 'index'])
    ->name('sales.index');

Route::get('/sales/{sale}', [SaleController::class, 'show'])
    ->name('sales.show');

// Authentication
Route::middleware('guest')->group(function () {

    Route::get('/login', [AuthController::class, 'showLoginForm'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->middleware('throttle:5,1')
        ->name('login.store');

});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');