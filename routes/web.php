<?php

use App\Http\Controllers\Client\ClientController;
use App\Http\Controllers\Admin\{
    AdminController,
    ClientController as ClientListController,
    DashboardController
};
use Illuminate\Support\Facades\Route;

Route::get('/', [ClientController::class, 'index'])->name('client');
Route::get('/about-us', [ClientController::class, 'aboutUs'])->name('about-us');
Route::get('/contact-us', [ClientController::class, 'contactUs'])->name('contact-us');
Route::get('/terms-conditions', [ClientController::class, 'termsAndConditions'])->name('terms-conditions');
Route::get('/privacy-policy', [ClientController::class, 'privacyPolicy'])->name('privacy-policy');

Route::prefix('admin')->middleware(['admin'])->group(function () {
    Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('list', AdminController::class);
    Route::resource('clients', ClientListController::class);
});

Route::middleware(['client'])->group(function () {
    Route::get('my-account', [ClientController::class, 'myAccount'])->name('client.profile');
    Route::put('my-account', [ClientController::class, 'updateAccount'])->name('client.profile.update');
});
