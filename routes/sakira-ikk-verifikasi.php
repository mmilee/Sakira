<?php

use App\Http\Controllers\IkkVerifikasiController;
use Illuminate\Support\Facades\Route;

// Halaman status dapat dilihat Umum tanpa login.
Route::get('/monev/ikk-tim-kerja/verifikasi-validasi', [IkkVerifikasiController::class, 'index'])
    ->name('monev.ikk-verval.index');

// Perubahan data tetap wajib login; kepemilikan tim diperiksa controller.
Route::middleware('auth')->group(function () {
    Route::post('/monev/ikk-tim-kerja/verifikasi-validasi/upload', [IkkVerifikasiController::class, 'upload'])->name('monev.ikk-verval.upload');
    Route::post('/monev/ikk-tim-kerja/verifikasi-validasi/hapus', [IkkVerifikasiController::class, 'deleteFile'])->name('monev.ikk-verval.delete');
    Route::post('/monev/ikk-tim-kerja/verifikasi-validasi/validasi', [IkkVerifikasiController::class, 'validateMonth'])->name('monev.ikk-verval.validate');
});
