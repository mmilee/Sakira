<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up():void { if(!Schema::hasTable('ikk_kumulatif_sources')) Schema::create('ikk_kumulatif_sources',function(Blueprint $t){$t->id();$t->unsignedSmallInteger('year');$t->unsignedTinyInteger('semester');$t->longText('settings');$t->timestamps();$t->unique(['year','semester']);}); }
 public function down():void { Schema::dropIfExists('ikk_kumulatif_sources'); }
};
