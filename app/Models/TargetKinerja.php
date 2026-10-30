<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;


class TargetKinerja extends Model
{


protected $table='target_kinerjas';



protected $fillable=[

'indikator_id',
'tahun',
'target',
'satuan',
'status'

];



public function indikator()
{

return $this->belongsTo(
    IndikatorKinerja::class,
    'indikator_id'
);

}



public function capaian()
{

return $this->hasMany(
    CapaianKinerja::class,
    'target_id'
);

}


}