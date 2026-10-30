<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up():void {
  Schema::create('monev_monthly_years',function(Blueprint $t){$t->id();$t->string('module',20);$t->unsignedSmallInteger('year');$t->timestamps();$t->unique(['module','year']);});
  Schema::create('monev_monthly_documents',function(Blueprint $t){$t->id();$t->string('module',20);$t->unsignedSmallInteger('year');$t->unsignedTinyInteger('month');$t->string('title',160);$t->text('description')->nullable();$t->string('pdf_path');$t->string('cover_path')->nullable();$t->string('original_name',200);$t->timestamps();$t->index(['module','year','month']);});
 }
 public function down():void {Schema::dropIfExists('monev_monthly_documents');Schema::dropIfExists('monev_monthly_years');}
};
