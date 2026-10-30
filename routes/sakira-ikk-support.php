<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\IkkSupportController;
Route::middleware('web')->prefix('monev/ikk-support')->group(function(){
 Route::get('/data',[IkkSupportController::class,'data']);
 Route::post('/tabs',[IkkSupportController::class,'tabs'])->middleware(['auth','can:manage-kinerja']);
 Route::post('/inspect',[IkkSupportController::class,'inspect'])->middleware(['auth','can:manage-kinerja']);
 Route::post('/save',[IkkSupportController::class,'save'])->middleware(['auth','can:manage-kinerja']);
});
