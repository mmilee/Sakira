<?php

use App\Http\Controllers\SakiraOutputTimController;
use Illuminate\Support\Facades\Route;

Route::post('/monev/output-tim-kerja/tahun', [SakiraOutputTimController::class, 'storeYear'])
    ->middleware(['auth', 'can:manage-kinerja', 'throttle:12,1'])->name('sakira.output-tim.years.store');
Route::post('/monev/output-tim-kerja/tautan', [SakiraOutputTimController::class, 'storeDocument'])
    ->middleware(['auth', 'can:manage-kinerja', 'throttle:12,1'])->name('sakira.output-tim.document.store');
