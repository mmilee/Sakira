<?php

use App\Http\Controllers\SakiraKompetensiController;
use Illuminate\Support\Facades\Route;

Route::post('/monev/kompetensi-asn/tahun', [SakiraKompetensiController::class, 'storeYear'])
    ->middleware(['auth', 'can:manage-kinerja', 'throttle:12,1'])->name('sakira.kompetensi.years.store');
Route::post('/monev/kompetensi-asn/tautan', [SakiraKompetensiController::class, 'storeDocument'])
    ->middleware(['auth', 'can:manage-kinerja', 'throttle:12,1'])->name('sakira.kompetensi.document.store');
