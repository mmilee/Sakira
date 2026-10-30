<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('evaluation_documents', function (Blueprint $table): void {
            $table->id();
            $table->unsignedSmallInteger('evaluation_year');
            $table->unsignedTinyInteger('semester');
            $table->unsignedSmallInteger('period_year');
            $table->text('url')->nullable();
            $table->timestamps();
            $table->unique(['evaluation_year', 'semester']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('evaluation_documents');
    }
};
