<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::table('sakira_monthly_measurements', function (Blueprint $table) {
            $table->text('title')->change();
            $table->string('source_tab',100)->default('');
            $table->unsignedInteger('source_row')->nullable();
            $table->string('team',100)->default('');
            $table->text('location')->nullable();
            $table->text('category')->nullable();
            $table->text('target_note')->nullable();
        });
    }
    public function down(): void {
        Schema::table('sakira_monthly_measurements', fn(Blueprint $table) => $table->dropColumn(['source_tab','source_row','team','location','category','target_note']));
        // Keep title as text so rollback cannot truncate imported labels.
    }
};
