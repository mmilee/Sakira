<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up(): void { if (Schema::hasTable('sakira_quick_apps')) return; Schema::create('sakira_quick_apps', function(Blueprint $table): void { $table->id(); $table->string('name',100); $table->string('description',180)->default(''); $table->string('url',2048); $table->string('icon',40)->default('documents'); $table->unsignedInteger('sort_order')->default(0); $table->timestamps(); }); }
 public function down(): void { Schema::dropIfExists('sakira_quick_apps'); }
};
