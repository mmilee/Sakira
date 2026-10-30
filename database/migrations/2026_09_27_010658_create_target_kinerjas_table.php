<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;


return new class extends Migration
{

    public function up(): void
    {

        Schema::create('target_kinerjas', function (Blueprint $table) {


            $table->id();


            $table->unsignedBigInteger('indikator_id')
                  ->nullable();



            $table->year('tahun');



            $table->string('target');



            $table->string('satuan');



            $table->string('status')
                  ->default('Aktif');



            $table->timestamps();



            $table->foreign('indikator_id')
                  ->references('id')
                  ->on('indikator_kinerjas')
                  ->onDelete('cascade');


        });

    }





    public function down(): void
    {

        Schema::dropIfExists('target_kinerjas');

    }

};