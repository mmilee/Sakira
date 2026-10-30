<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('performance_reports', function (Blueprint $table) {
            $table->dateTime('published_at')->nullable();
        });
        foreach ([
            '2026-1' => '2026-07-22 10:15:00',
            '2025-1' => '2025-06-30 07:33:00',
            '2025-2' => '2025-10-30 08:40:00',
            '2025-3' => '2026-01-30 09:45:00',
        ] as $coverKind => $date) {
            DB::table('performance_reports')->where('cover_kind', $coverKind)->update(['published_at' => $date]);
        }
    }

    public function down(): void
    {
        Schema::table('performance_reports', function (Blueprint $table) {
            $table->dropColumn('published_at');
        });
    }
};
