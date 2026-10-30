<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;


return new class extends Migration
{

    public function up(): void
    {

   Schema::create('capaian_kinerjas', function (Blueprint $table) {

        $table->id();


        $table->foreignId('target_id')
            ->constrained('target_kinerjas')
            ->cascadeOnDelete();


        $table->integer('realisasi')
            ->default(0);


        $table->integer('persentase')
            ->default(0);


        $table->string('periode')
            ->nullable();


        $table->string('status')
            ->default('Aktif');


        $table->timestamps();

    });

    }



    public function down(): void
    {

        Schema::dropIfExists('capaian_kinerjas');

    }

};