<?php
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Services\SakiraMonthlySync;
Route::middleware(['auth','throttle:60,1'])->get('/pengukuran-kinerja/bulanan/data',function(Request $request,SakiraMonthlySync $sync){
    $data=$request->validate(['year'=>'nullable|integer|min:2000|max:2100','month'=>'nullable|integer|min:1|max:12']);
    return response()->json($sync->report((int)($data['year']??config('sakira_sheets.year')),(int)($data['month']??now()->month)));
})->name('pengukuran.monthly.data');
