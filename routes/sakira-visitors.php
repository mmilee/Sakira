<?php

use App\Http\Controllers\SakiraVisitorController;
use Illuminate\Support\Facades\Route;

// Loaded from routes/web.php, so public and signed-in browsers share web cookies.
Route::get('/sakira/pengunjung/statistik', [SakiraVisitorController::class, 'stats'])
    ->name('sakira.visitors.stats');
