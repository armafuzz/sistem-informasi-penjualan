<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Web\DashboardController;
use App\Http\Controllers\Web\CategoryController;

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