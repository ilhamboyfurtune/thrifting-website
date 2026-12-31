<?php

use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\GalleryController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Middleware\AdminOnly;
use App\Models\Gallery;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ShopController;
use App\Http\Controllers\OrderController;
use Illuminate\Support\Facades\Route;

Route::get('/', [ShopController::class, 'home'])->name('home');
Route::get('/produk', [ShopController::class, 'index'])->name('produk.index');
Route::get('/produk/{product}', [ShopController::class, 'show'])->name('produk.show');

Route::get('/galeri', fn () => view('shop.galeri', ['galleries' => Gallery::latest('id')->get()]))->name('galeri');

Route::view('/info', 'shop.info')->name('info');

Route::get('/dashboard', fn () => redirect()->route(auth()->user()->role === 'admin' ? 'admin.products.index' : 'home'))
    ->middleware('auth')->name('dashboard');

Route::middleware(['auth', AdminOnly::class])->prefix('admin')->name('admin.')->group(function () {
    Route::get('orders', [OrderController::class, 'manage'])->name('orders.index');
    Route::patch('orders/{order}', [OrderController::class, 'update'])->name('orders.update');
Route::patch('orders/{order}/tolak', [OrderController::class, 'reject'])->name('orders.reject');
        Route::resource('products', ProductController::class)->except('show');
    Route::resource('categories', CategoryController::class)->only('index', 'store', 'update', 'destroy');
    Route::resource('galleries', GalleryController::class)->only('index', 'store', 'update', 'destroy');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware('auth')->group(function () {
    Route::get('/keranjang', [OrderController::class, 'cart'])->name('cart');
    Route::post('/keranjang/{product}', [OrderController::class, 'add'])->name('cart.add');
    Route::delete('/keranjang/{product}', [OrderController::class, 'remove'])->name('cart.remove');
    Route::post('/checkout', [OrderController::class, 'checkout'])->name('checkout');
    Route::post('/pesanan/{order}/bayar', [OrderController::class, 'pay'])->name('orders.pay');
    Route::get('/pesanan/{order}/bukti', [OrderController::class, 'proof'])->name('orders.proof');
    Route::patch('/pesanan/{order}/batal', [OrderController::class, 'cancel'])->name('orders.cancel');
    Route::patch('/pesanan/{order}/terima', [OrderController::class, 'receive'])->name('orders.receive');
    Route::patch('/keranjang/{product}', [OrderController::class, 'quantity'])->name('cart.quantity');
    Route::get('/pesanan', [OrderController::class, 'index'])->name('orders');
});

require __DIR__.'/auth.php';
