<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bappenas_reports', function (Blueprint $table) {
            $table->unsignedBigInteger('id')->autoIncrement();
            $table->string('title', 120);
            $table->text('url');
            $table->text('image_path');
            $table->timestamps();
        });
        \Illuminate\Support\Facades\DB::table('bappenas_reports')->insert([
            'id' => 1,
            'title' => 'Pratinjau Capaian 2025',
            'url' => config('bappenas.achievement_2025', 'https://heyzine.com/flip-book/d89c83f3d3.html'),
            'image_path' => 'images/bappenas-capaian-2025.png',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('bappenas_reports');
    }
};
