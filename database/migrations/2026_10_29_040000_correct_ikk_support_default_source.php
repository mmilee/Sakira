<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up():void {
  if(!Schema::hasTable('ikk_support_sources'))return;
  $rows=DB::table('ikk_support_sources')->where('year',2026)->where('semester',1)->where('spreadsheet_id','1vtOuqkimqMbzLyF-AN8WwegSPCP6XFuwz65XDQjhsUI')->get();
  foreach($rows as $row)if(strtolower(preg_replace('/[^A-Za-z0-9]/','',$row->sheet))==='rekapsi')DB::table('ikk_support_sources')->where('id',$row->id)->update(['spreadsheet_id'=>'1QFZN_ebMpXrKsAJxI39g4Bn72AWhfJEB','updated_at'=>now()]);
 }
 public function down():void {} // Never restore a known incorrect default over a user's later settings.
};
