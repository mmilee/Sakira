<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::create('sakira_monthly_measurements', function (Blueprint $table) {
            $table->id(); $table->string('source_id',100); $table->unsignedSmallInteger('year'); $table->unsignedTinyInteger('month');
            $table->string('code',20); $table->string('title'); $table->string('unit',20);
            $table->double('target')->nullable(); $table->double('actual')->nullable(); $table->double('percentage')->nullable();
            $table->string('status',20); $table->string('note')->default(''); $table->timestamp('synced_at');
            $table->unique(['source_id','year','month','code'],'sakira_monthly_unique');
        });
    }
    public function down(): void { Schema::dropIfExists('sakira_monthly_measurements'); }
};
