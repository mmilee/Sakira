<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('monev_documents', function (Blueprint $table): void {
            $table->id();
            $table->string('category', 50);
            $table->unsignedSmallInteger('year');
            $table->text('url')->nullable();
            $table->timestamps();
            $table->unique(['category', 'year']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('monev_documents');
    }
};
