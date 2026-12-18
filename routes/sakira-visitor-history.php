<?php

use App\Http\Controllers\SakiraVisitorHistoryController;
use Illuminate\Support\Facades\Route;

// Loaded from routes/web.php; the same aggregate history is visible to everyone.
Route::get('/sakira/pengunjung/riwayat', [SakiraVisitorHistoryController::class, 'index'])
    ->name('sakira.visitors.history');
