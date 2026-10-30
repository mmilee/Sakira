<?php

namespace App\Http\Controllers;


use Illuminate\Http\Request;

use App\Models\CapaianKinerja;

use App\Models\TargetKinerja;



class CapaianKinerjaController extends Controller
{


public function index2026()
{


$data = CapaianKinerja::with(
'target.indikator'
)
->whereHas('target',function($q){


$q->where(
'tahun',
2026
);


})
->get();





$target = TargetKinerja::with(
'indikator'
)
->where(
'tahun',
2026
)
->get();





$totalTarget = $target->count();



$totalCapaian = round(
$data->avg('persentase') ?? 0
);




return view(
'capaian.berkala.capaian2026',
compact(
'data',
'target',
'totalTarget',
'totalCapaian'
)

);


}







public function store(Request $request)
{


$request->validate([

'target_id'=>'required',

'realisasi'=>'required',

'periode'=>'required'

]);





$target = TargetKinerja::find(
$request->target_id
);






$persentase = (

$request->realisasi /

$request->target

) * 100;





CapaianKinerja::create([


'target_id'=>$request->target_id,


'realisasi'=>$request->realisasi,


'persentase'=>$persentase,


'periode'=>$request->periode,


'status'=>'Selesai'


]);





return back()
->with(
'success',
'Data berhasil disimpan'
);


}








public function destroy($id)
{


$data=CapaianKinerja::findOrFail($id);


$data->delete();



return back();


}



}