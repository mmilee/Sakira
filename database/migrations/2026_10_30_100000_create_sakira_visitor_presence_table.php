<?php

// SaKiRa Visitor schema v1067: DATETIME compatibility.

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('sakira_visitor_presence')) return;
        // Explicitly nullable DATETIME avoids legacy TIMESTAMP implicit zero defaults.
        // The tracker always supplies UTC timestamps for actual visits.
        Schema::create('sakira_visitor_presence', function (Blueprint $table): void {
            $table->char('visitor_key', 64);
            $table->char('tab_key', 64);
            $table->unsignedBigInteger('request_sequence')->default(0);
            $table->boolean('active')->default(false);
            $table->unsignedBigInteger('user_id')->nullable();
            $table->dateTime('last_seen_at')->nullable();
            $table->primary(['visitor_key', 'tab_key']);
            $table->index(['active', 'last_seen_at']);
            $table->index('last_seen_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sakira_visitor_presence');
    }
};
