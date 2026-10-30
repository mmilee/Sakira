<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use App\Services\SakiraIkkSupport;
final class IkkSupportController extends Controller {
 private function period(Request $r):array{return $r->validate(['year'=>'required|integer|between:2025,2100','semester'=>'required|integer|in:1,2']);}
 private function source(Request $r):array {
  $d=$r->validate(['sheet_url'=>['required','string','max:2048','regex:~\Ahttps://docs\.google\.com/spreadsheets/d/([A-Za-z0-9_-]{1,100})(?:/[^\s]*)?\z~'],'sheet'=>'required|string|max:100']);
  preg_match('~/spreadsheets/d/([A-Za-z0-9_-]+)~',$d['sheet_url'],$m);return ['id'=>$m[1],'sheet'=>trim($d['sheet'])];
 }
 public function data(Request $r,SakiraIkkSupport $s){$p=$this->period($r);return response()->json($s->read((int)$p['year'],(int)$p['semester']));}
 public function tabs(Request $r,SakiraIkkSupport $s){abort_unless($r->user()?->can('manage-kinerja'),403);$this->period($r);$d=$this->source($r);try{return response()->json(['tabs'=>$s->tabs($d['id']),'message'=>'Daftar tab berhasil dibaca. Pilih tab yang sesuai.']);}catch(\Throwable $e){return response()->json(['message'=>$s->errorMessage($e)],422);}}
 public function inspect(Request $r,SakiraIkkSupport $s){abort_unless($r->user()?->can('manage-kinerja'),403);$this->period($r);$d=$this->source($r);try{$sheet=$s->sheet($d['id'],$d['sheet']);return response()->json(['items'=>$s->catalog($sheet),'message'=>'Sumber terbaca. Pilih indikator dari daftar atau tambahkan manual.']);}catch(\Throwable $e){return response()->json(['message'=>$s->errorMessage($e)],422);}}
 public function save(Request $r,SakiraIkkSupport $s){abort_unless($r->user()?->can('manage-kinerja'),403);$p=$this->period($r);$d=$this->source($r);$v=$r->validate(['indicators'=>'required|array|min:1|max:100','indicators.*.manual'=>'sometimes|boolean','indicators.*.name'=>'required|string|max:500','indicators.*.cell'=>['required','string','regex:/\A(?:[A-Z]|A[A-Z])[1-9][0-9]{0,2}\z/D'],'indicators.*.unit'=>'required|in:Nilai,%,Indeks,Kali,Laporan']);
  if(!Schema::hasTable('ikk_support_sources'))return response()->json(['message'=>'Jalankan php artisan migrate terlebih dahulu.'],422);
  $items=array_map(fn($i)=>['name'=>trim($i['name']),'cell'=>$i['cell'],'unit'=>$i['unit'],'manual'=>(bool)($i['manual']??false)],$v['indicators']);
  DB::table('ikk_support_sources')->updateOrInsert(['year'=>(int)$p['year'],'semester'=>(int)$p['semester']],['spreadsheet_id'=>$d['id'],'sheet'=>$d['sheet'],'indicators'=>json_encode($items,JSON_UNESCAPED_UNICODE),'updated_at'=>now()]);
  return response()->json(['message'=>'Pengaturan disimpan. Status pembacaan ditampilkan pada tabel.','data'=>$s->read((int)$p['year'],(int)$p['semester'])]);
 }
}
