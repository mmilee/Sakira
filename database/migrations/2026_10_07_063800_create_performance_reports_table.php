<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('performance_reports', function (Blueprint $table) {
            $table->id();
            $table->unsignedSmallInteger('year');
            $table->string('period', 60);
            $table->string('title', 120);
            $table->text('url')->nullable();
            $table->text('cover_path')->nullable();
            $table->string('cover_kind', 20)->nullable();
            $table->timestamps();
        });
        foreach (config('laporan.defaults', []) as $report) {
            DB::table('performance_reports')->insert($report + ['created_at' => now(), 'updated_at' => now()]);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('performance_reports');
    }
};
