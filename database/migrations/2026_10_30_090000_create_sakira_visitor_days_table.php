<?php

// SaKiRa Visitor schema v1067: DATETIME compatibility.

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('sakira_visitor_days')) return;
        // Explicitly nullable DATETIME avoids legacy TIMESTAMP implicit zero defaults.
        // The tracker always supplies UTC timestamps for actual visits.
        Schema::create('sakira_visitor_days', function (Blueprint $table): void {
            $table->date('visit_date');
            $table->char('visitor_key', 64);
            $table->unsignedBigInteger('user_id')->nullable();
            $table->dateTime('first_seen_at')->nullable();
            $table->dateTime('last_seen_at')->nullable();
            $table->primary(['visit_date', 'visitor_key']);
            $table->index('last_seen_at');
            $table->index(['user_id', 'last_seen_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sakira_visitor_days');
    }
};
