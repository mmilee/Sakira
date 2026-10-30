<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('target_plan_details', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('target_id')->unique()->constrained('target_kinerjas')->cascadeOnDelete();
            $table->text('sasaran');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('target_plan_details');
    }
};
