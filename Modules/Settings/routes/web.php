<?php

use Illuminate\Support\Facades\Route;
use Modules\Settings\Http\Controllers\SettingsController;

Route::prefix('admin/system')->middleware(['admin'])->group(function () {
    Route::resource('settings', SettingsController::class);
});
