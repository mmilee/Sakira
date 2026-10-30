<?php

use App\Http\Controllers\PerformanceReportController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth')->post('/pelaporan-kinerja/laporan-kinerja/pengaturan', [PerformanceReportController::class, 'storeHub'])->name('pelaporan.laporan.hub.store');
