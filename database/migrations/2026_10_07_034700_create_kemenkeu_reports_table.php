<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kemenkeu_reports', function (Blueprint $table) {
            $table->unsignedBigInteger('id')->autoIncrement();
            $table->string('title', 120);
            $table->text('url');
            $table->text('image_path');
            $table->timestamps();
        });
        \Illuminate\Support\Facades\DB::table('kemenkeu_reports')->insert([
            'id' => 1,
            'title' => 'Pratinjau capaian kinerja',
            'url' => '',
            'image_path' => 'images/kemenkeu-capaian-2025.png',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('kemenkeu_reports');
    }
};
