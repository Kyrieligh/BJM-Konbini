<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\CategoriesController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProductController;

Route::get('/', function () {
    return view('auth.login');
})->middleware('guest');


Route::post('/login', [LoginController::class, 'handleLogin'])->name('login')->middleware('guest');


Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

    // master-data.Categories.index
    // master-data/Categories/index

    Route::prefix('master-data')->as('master-data.')->group(function () {
        Route::prefix('categories')->as('categories.')->controller(CategoriesController::class)->group(function () {
            Route::get('/', 'index')->name('index');
            Route::post('/', 'store')->name('store');
            Route::delete('/{id}', 'destroy')->name('destroy');
        });
        Route::prefix('products')->as('products.')->controller(ProductController::class)->group(function () {
            Route::get('/', 'index')->name('index');
        });
    });
});