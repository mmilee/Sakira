<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;


class IndikatorKinerja extends Model
{

    protected $table='indikator_kinerjas';


    protected $fillable=[

        'nama_indikator'

    ];



    public function target()
    {

        return $this->hasMany(
            TargetKinerja::class,
            'indikator_id'
        );

    }


}