<?php

use App\Http\Controllers\Admin\BarangController as AdminBarangController;
use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\FakturController;
use Illuminate\Support\Facades\Route;

// Public catalog (guests + users)
Route::get('/', [BarangController::class, 'index'])->name('home');
Route::get('/barang', [BarangController::class, 'index'])->name('barang.index');
Route::get('/barang/{barang}', [BarangController::class, 'show'])->name('barang.show');

// Guest-only auth routes
Route::middleware('guest')->group(function () {
    Route::get('/register', [RegisterController::class, 'create'])->name('register');
    Route::post('/register', [RegisterController::class, 'store']);
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store']);
});

Route::post('/logout', [LoginController::class, 'destroy'])->name('logout')->middleware('auth');

// Authenticated "user" area: cart + faktur (checkout / print invoice)
Route::middleware('auth')->group(function () {
    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
    Route::post('/cart/{barang}', [CartController::class, 'add'])->name('cart.add');
    Route::patch('/cart/{barang}', [CartController::class, 'update'])->name('cart.update');
    Route::delete('/cart/{barang}', [CartController::class, 'remove'])->name('cart.remove');

    Route::get('/faktur/create', [FakturController::class, 'create'])->name('faktur.create');
    Route::post('/faktur', [FakturController::class, 'store'])->name('faktur.store');
    Route::get('/faktur/{faktur}', [FakturController::class, 'show'])->name('faktur.show');
});

// Admin-only CRUD area. The "admin" middleware (App\Http\Middleware\IsAdmin)
// redirects any non-admin user back to the public catalog (barang.index).
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::redirect('/', '/admin/barang')->name('dashboard');

    Route::resource('kategori', AdminCategoryController::class)->except(['show']);
    Route::resource('barang', AdminBarangController::class)->except(['show']);
});
