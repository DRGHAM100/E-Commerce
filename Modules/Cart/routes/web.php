<?php

use Illuminate\Support\Facades\Route;
use Modules\Cart\Http\Controllers\{
    CartController,
    CheckoutController
};


Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout');

Route::get('/cart', [CartController::class, 'index'])->name('cart.index');

Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');

Route::post('/cart/update', [CartController::class, 'update'])->name('cart.update');

Route::get('/cart/content', [CartController::class, 'content'])->name('cart.content');

Route::post('/cart/remove', [CartController::class, 'remove'])->name('cart.remove');
