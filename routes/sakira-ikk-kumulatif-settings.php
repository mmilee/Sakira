<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\IkkKumulatifSettingsController;
Route::middleware(['web','auth','can:manage-kinerja'])->prefix('monev/ikk-kumulatif')->group(function(){
 Route::post('/save',[IkkKumulatifSettingsController::class,'save'])->name('monev.ikk-kumulatif.save');
});
