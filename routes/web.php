<?php

use App\Http\Controllers\CartController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return Redirect::route('index.product');
});

Auth::routes();

Route::get('/product', [ProductController::class, 'index_product'])->name('index.product');

Route::middleware('admin')->group(function () {

    Route::get('/product/create', [ProductController::class, 'create_product'])->name('create.product');
    Route::post('/product/create', [ProductController::class, 'store_product'])->name('store.product');
    Route::get('/product/{product}/edit', [ProductController::class, 'edit_product'])->name('edit.product');
    Route::patch('/product/{product}', [ProductController::class, 'update_product'])->name('update.product');
    Route::delete('/product/{product}', [ProductController::class, 'delete_product'])->name('delete.product');
    Route::post('/order/{order}/confirm', [OrderController::class, 'confirm_payment'])->name('confirm_payment');
});

Route::middleware(['auth'])->group(function () {

    Route::get('/product/{product}', [ProductController::class, 'show_product'])->name('show.product');

    Route::post('/cart/{product}', [CartController::class, 'add_to_cart'])->name('add.to.cart');
    Route::get('/cart', [CartController::class, 'show_cart'])->name('show.cart');
    Route::patch('/cart/{cart}', [CartController::class, 'update_cart'])->name('update.cart');
    Route::delete('/cart/{cart}', [CartController::class, 'delete_cart'])->name('delete.cart');

    Route::post('/checkout', [OrderController::class, 'checkout'])->name('checkout');
    Route::get('/order', [OrderController::class, 'index_order'])->name('index.order');
    Route::get('/order/{order}', [OrderController::class, 'show_order'])->name('show.order');
    Route::post('/order/{order}/pay', [OrderController::class, 'submit_payment_receipt'])->name('submit_payment_receipt');

    Route::get('/profile', [ProfileController::class, 'show_profile'])->name('show.profile');
    Route::post('/profile', [ProfileController::class, 'edit_profile'])->name('edit.profile');
});
