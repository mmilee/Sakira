<?php

use App\Http\Controllers\EvaluationController;
use Illuminate\Support\Facades\Route;

Route::post('/evaluasi-akuntabilitas/tahun', [EvaluationController::class, 'storeYear'])
    ->middleware(['auth', 'can:manage-kinerja'])->name('evaluasi.years.store');
