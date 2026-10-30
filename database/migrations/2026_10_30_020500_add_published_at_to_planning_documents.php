<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        if (!Schema::hasColumn('planning_documents', 'published_at')) {
            Schema::table('planning_documents', function (Blueprint $table) { $table->dateTime('published_at')->nullable(); });
        }
    }
    public function down(): void {
        if (Schema::hasColumn('planning_documents', 'published_at')) {
            Schema::table('planning_documents', function (Blueprint $table) { $table->dropColumn('published_at'); });
        }
    }
};
