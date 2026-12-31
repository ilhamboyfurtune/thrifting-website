<?php

use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\GalleryController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Middleware\AdminOnly;
use App\Models\Gallery;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ShopController;
use Illuminate\Support\Facades\Route;

Route::get('/', [ShopController::class, 'home'])->name('home');
Route::get('/produk', [ShopController::class, 'index'])->name('produk.index');
Route::get('/produk/{product}', [ShopController::class, 'show'])->name('produk.show');

Route::get('/galeri', fn () => view('shop.galeri', ['galleries' => Gallery::latest('id')->get()]))->name('galeri');

Route::get('/dashboard', fn () => redirect()->route(auth()->user()->role === 'admin' ? 'admin.products.index' : 'home'))
    ->middleware('auth')->name('dashboard');

Route::middleware(['auth', AdminOnly::class])->prefix('admin')->name('admin.')->group(function () {
    Route::resource('products', ProductController::class)->except('show');
    Route::resource('categories', CategoryController::class)->only('index', 'store', 'update', 'destroy');
    Route::resource('galleries', GalleryController::class)->only('index', 'store', 'update', 'destroy');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
