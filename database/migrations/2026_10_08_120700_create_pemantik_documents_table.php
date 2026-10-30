<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pemantik_documents', function (Blueprint $table) {
            $table->unsignedSmallInteger('year')->primary();
            $table->text('url')->nullable();
            $table->timestamps();
        });

        foreach (range(2025, 2029) as $year) {
            DB::table('pemantik_documents')->insert([
                'year' => $year, 'url' => config('pemantik.links.'.$year),
                'created_at' => now(), 'updated_at' => now(),
            ]);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('pemantik_documents');
    }
};
