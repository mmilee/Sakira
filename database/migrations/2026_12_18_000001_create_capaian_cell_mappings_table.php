<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::create('capaian_cell_mappings', function (Blueprint $table): void {
            $table->id();
            $table->unsignedSmallInteger('year');
            $table->unsignedTinyInteger('semester');
            $table->json('mappings');
            $table->timestamps();
            $table->unique(['year', 'semester'], 'capaian_cell_map_period_unique');
        });
    }
    public function down(): void { Schema::dropIfExists('capaian_cell_mappings'); }
};
