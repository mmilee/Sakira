<?php

use Illuminate\Support\Facades\Route;

/*
 * Route hapus dokumen bulanan untuk SEMUA modul:
 * - pemantik
 * - bappenas
 * - kemenkeu
 *
 * Letakkan file ini di folder routes/ lalu panggil dari routes/web.php
 * setelah definisi route lain dan di luar Route::group.
 */

if (!Route::has('monev.monthly.destroy')) {
    Route::delete(
        '/pelaporan-kinerja/{module}/bulanan/dokumen/{document}',
        [\App\Http\Controllers\MonevMonthlyDocumentController::class, 'destroy']
    )
    ->where('module', 'pemantik|bappenas|kemenkeu')
    ->whereNumber('document')
    ->middleware(['auth', 'can:manage-kinerja'])
    ->name('monev.monthly.destroy');
}
