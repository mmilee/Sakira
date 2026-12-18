<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('evaluation_documents', function (Blueprint $table): void {
            $table->text('document_url')->nullable()->after('url');
            $table->text('recommendation_url')->nullable()->after('document_url');
        });

        // Preserve any existing semester link as its Dokumen SAKIP link.
        DB::table('evaluation_documents')
            ->whereNotNull('url')
            ->whereNull('document_url')
            ->update(['document_url' => DB::raw('url')]);
    }

    public function down(): void
    {
        Schema::table('evaluation_documents', function (Blueprint $table): void {
            $table->dropColumn(['document_url', 'recommendation_url']);
        });
    }
};
