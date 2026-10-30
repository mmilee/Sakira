<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('performance_report_years', function (Blueprint $table) {
            $table->unsignedSmallInteger('year')->primary();
            $table->text('url')->nullable();
            $table->string('deadline', 160)->nullable();
            $table->text('image_path')->nullable();
            $table->timestamps();
        });
        foreach ([2025 => '31 Januari 2026', 2026 => 'Semester I: 30 Juli 2026', 2027 => null, 2028 => null, 2029 => null] as $year => $deadline) {
            DB::table('performance_report_years')->insert(['year' => $year, 'deadline' => $deadline, 'created_at' => now(), 'updated_at' => now()]);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('performance_report_years');
    }
};
