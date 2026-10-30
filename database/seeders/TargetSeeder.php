<?php

namespace Database\Seeders;


use Illuminate\Database\Seeder;

use App\Models\TargetKinerja;



class TargetSeeder extends Seeder
{


    public function run(): void
    {


        TargetKinerja::create([

            'indikator_id'=>1,

            'tahun'=>2026,

            'target'=>'100',

            'satuan'=>'Persen',

            'status'=>'Aktif'

        ]);



        TargetKinerja::create([

            'indikator_id'=>1,

            'tahun'=>2025,

            'target'=>'95',

            'satuan'=>'Persen',

            'status'=>'Selesai'

        ]);



    }


}