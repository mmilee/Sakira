<?php

namespace Database\Seeders;


use Illuminate\Database\Seeder;

use App\Models\IndikatorKinerja;



class IndikatorSeeder extends Seeder
{


    public function run(): void
    {


        IndikatorKinerja::create([


            'kode' => 'IKU-001',


            'nama_indikator' => 'Persentase Capaian Kinerja'


        ]);



    }


}