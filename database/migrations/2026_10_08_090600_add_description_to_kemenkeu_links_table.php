<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('kemenkeu_links')) {
            throw new RuntimeException('Tabel kemenkeu_links belum tersedia. Pasang migrasi Monev Kemenkeu sebelumnya terlebih dahulu.');
        }
        if (!Schema::hasColumn('kemenkeu_links', 'description')) {
            Schema::table('kemenkeu_links', function (Blueprint $table): void {
                $table->text('description')->nullable();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('kemenkeu_links') && Schema::hasColumn('kemenkeu_links', 'description')) {
            Schema::table('kemenkeu_links', function (Blueprint $table): void {
                $table->dropColumn('description');
            });
        }
    }
};
