<?php

use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        // Both guarded migrations keep existing tables and all existing rows.
        (require __DIR__.'/2026_10_30_090000_create_sakira_visitor_days_table.php')->up();
        (require __DIR__.'/2026_10_30_100000_create_sakira_visitor_presence_table.php')->up();
    }

    public function down(): void
    {
        // Repairs may reuse pre-existing visitor history; keep it on rollback.
    }
};
