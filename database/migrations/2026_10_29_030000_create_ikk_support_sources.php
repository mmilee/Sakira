<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up():void { if(!Schema::hasTable('ikk_support_sources'))Schema::create('ikk_support_sources',function(Blueprint $t){$t->id();$t->unsignedSmallInteger('year');$t->unsignedTinyInteger('semester');$t->string('spreadsheet_id',100);$t->string('sheet',100);$t->json('indicators');$t->timestamps();$t->unique(['year','semester']);}); }
 public function down():void {Schema::dropIfExists('ikk_support_sources');}
};
