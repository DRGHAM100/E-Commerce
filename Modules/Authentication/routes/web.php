<?php

use Illuminate\Support\Facades\Route;
use Modules\Authentication\Http\Controllers\AuthenticationController;
use Modules\Authentication\Http\Controllers\Client\AuthController;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Http\Request;

// Admin
Route::get('admin', [AuthenticationController::class, 'login']);
Route::post('admin', [AuthenticationController::class, 'authAdminLogin'])->name('admin.login');

Route::prefix('admin')->middleware(['admin'])->group(function () {

    Route::post('logout', [AuthenticationController::class, 'logout'])->name('admin.logout');
});

// Client
Route::post('register', [AuthController::class, 'register'])->name('client.register');
Route::post('login', [AuthController::class, 'login'])->name('client.login');


Route::post('logout', [AuthController::class, 'logout'])->name('client.logout');

// Handle verification link
Route::get('email/verify/{id}/{hash}', function (Request $request, $id, $hash) {
    $user = \App\Models\User::findOrFail($id);

    if (! hash_equals(sha1($user->getEmailForVerification()), $hash)) {
        abort(403, 'Invalid verification link.');
    }

    if (! $user->hasVerifiedEmail()) {
        $user->markEmailAsVerified();
    }

    return redirect('/')->with('verified', 'Your email has been successfully verified 🎉');
})->middleware(['signed'])->name('verification.verify');



