<?php

use App\Http\Controllers\Auth\SakiraAdminPasswordController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth')->group(function () {
    Route::get('/sakira/akun/kata-sandi', [SakiraAdminPasswordController::class, 'edit'])
        ->name('sakira.password.edit');
    Route::put('/sakira/akun/kata-sandi', [SakiraAdminPasswordController::class, 'update'])
        ->middleware('throttle:6,1')->name('sakira.password.update');
});
