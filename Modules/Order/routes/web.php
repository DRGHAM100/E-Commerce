<?php

use Illuminate\Support\Facades\Route;
use Modules\Order\Http\Controllers\Admin\OrderController;
use Modules\Order\Http\Controllers\Client\OrderController as ClientOrderRequest;


Route::post('order/place',[ClientOrderRequest::class, 'placeOrder'])->name('client.place-order');


Route::prefix('admin')->middleware(['admin'])->group(function () {
    Route::resource('orders', OrderController::class)->only(['index', 'show', 'update', 'destroy']);
});

Route::prefix('client')->middleware(['client'])->group(function () {
    Route::resource('my-orders', ClientOrderRequest::class)->only(['index', 'show']);
    Route::get('/my-orders/{id}/review-view', [ClientOrderRequest::class, 'reviewView'])->name('my-orders.review-view');
    Route::post('my-orders/review', [ClientOrderRequest::class, 'storeReview'])->name('review.store');
});
