<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SakiraSummaryController;

// Dipanggil dari routes/web.php; middleware web dan CSRF tetap berlaku.
Route::prefix('sakira-summary')->name('sakira-summary.')->group(function () {
    // Ringkasan dashboard dapat dibaca pengunjung tanpa login.
    Route::get('/data', [SakiraSummaryController::class, 'data'])->name('data');

    // Pengaturan sumber memerlukan login dan pemeriksaan admin di controller.
    Route::middleware('auth')->group(function () {
        Route::get('/settings', [SakiraSummaryController::class, 'settings'])->name('settings');
        Route::post('/test', [SakiraSummaryController::class, 'test'])->middleware('throttle:6,1')->name('test');
        Route::put('/settings', [SakiraSummaryController::class, 'save'])->middleware('throttle:6,1')->name('save');
    });
});
