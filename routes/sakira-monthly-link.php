<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SakiraMonthlyLinkController;

// Dimuat dari routes/web.php agar sesi dan perlindungan CSRF tetap berlaku.
Route::post('/sakira/monthly-sheet-link', [SakiraMonthlyLinkController::class, 'update'])
    ->middleware(['auth', 'throttle:12,1'])
    ->name('sakira-monthly-link.update');
