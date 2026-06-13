<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\CategoriesController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PenerimaanBarangController;
use App\Http\Controllers\PengeluaranBarangController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\UserController;

Route::get('/', function () {
    return view('auth.login');
})->middleware('guest');


Route::post('/login', [LoginController::class, 'handleLogin'])->name('login')->middleware('guest');


Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

Route::prefix('users')->as('users.')->controller(UserController::class)->group(function () {
    Route::get('/', 'index')->name('index');
    Route::post('/', 'store')->name('store');
    Route::delete('/{id}/destroy', 'destroy')->name('destroy');
    Route::post('/ganti-password', 'gantiPassword')->name('ganti-password');
    Route::post('/reset-password', 'resetPassword')->name('reset-password'); 
    });

    Route::prefix('get-data')->as('get-data.')->group(function () {
        Route::get('/product', [ProductController::class, 'getData'])->name('product');
        Route::get('check-stock-product', [ProductController::class, 'checkStock'])->name('check-stock');
        Route::get('check-harga-product', [ProductController::class, 'checkHarga'])->name('check-harga');
     });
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
            Route::post('/', 'store')->name('store');
            Route::delete('/{id}/destroy', 'destroy')->name('destroy');
        });
    });

    Route::prefix('penerimaan-barang')->as('penerimaan-barang.')->controller(PenerimaanBarangController::class)->group
    (function () {
        Route::get('/', 'index')->name('index');
        Route::post('/', 'store')->name('store');
    });

    Route::prefix('pengeluaran-barang')->as('pengeluaran-barang.')->controller(PengeluaranBarangController::class)->group
    (function () {
        Route::get('/', 'index')->name('index');
        Route::post('/', 'store')->name('store');
    });

    Route::prefix('laporan')->as('laporan.')->group(function () {
        Route::prefix('penerimaan-barang')->as('penerimaan-barang.')->controller(PenerimaanBarangController::class)->group(function () {
            Route::get('/laporan', 'laporan')->name('laporan');
            Route::get('/laporan/{nomor_penerimaan}/detail', 'detaillaporan')->name('detail-laporan');
        });
        Route::prefix('pengeluaran-barang')->as('pengeluaran-barang.')->controller(PengeluaranBarangController::class)->group(function () {
            Route::get('/laporan', 'laporan')->name('laporan');
            Route::get('/laporan/{nomor_pengeluaran}/detail', 'detaillaporan')->name('detail-laporan');
        });
    });
});