<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;


class CapaianKinerja extends Model
{


protected $table='capaian_kinerjas';



protected $fillable=[

'target_id',
'realisasi',
'persentase',
'periode',
'status'

];



public function target()
{

return $this->belongsTo(

TargetKinerja::class,

'target_id'

);

}


}