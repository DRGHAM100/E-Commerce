<?php

use Illuminate\Support\Facades\Route;
use Modules\Payment\Http\Controllers\PaymentController;


Route::get('checkout/payment', [PaymentController::class, 'checkout'])->name('checkout.payment');

// PayPal
Route::get('paypal/success/{order}', [PaymentController::class, 'paypalSuccess'])->name('paypal.success');
Route::get('paypal/cancel/{order}', [PaymentController::class, 'paypalCancel'])->name('paypal.cancel');

// Stripe
Route::get('stripe/success/{order}', [PaymentController::class, 'stripeSuccess'])->name('stripe.success');
Route::get('stripe/cancel/{order}', [PaymentController::class, 'stripeCancel'])->name('stripe.cancel');

