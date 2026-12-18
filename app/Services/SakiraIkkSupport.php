<?php
namespace App\Services;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Cache;
final class SakiraIkkSupport {
 public function settings(int $year,int $semester):array {
  $row=Schema::hasTable('ikk_support_sources')?DB::table('ikk_support_sources')->where('year',$year)->where('semester',$semester)->first():null;
  if($row){
   $id=$row->spreadsheet_id;
   // Repair only our original 2026 Semester-I default, not custom sources or other periods.
   if($year===2026&&$semester===1&&$id==='1vtOuqkimqMbzLyF-AN8WwegSPCP6XFuwz65XDQjhsUI'&&self::tabKey($row->sheet)===self::tabKey('Rekap S - I'))$id='1QFZN_ebMpXrKsAJxI39g4Bn72AWhfJEB';
   return ['id'=>$id,'sheet'=>$row->sheet,'indicators'=>json_decode($row->indicators,true)??[]];
  }
  $names=['Nilai Kinerja Penyelenggaraan Pelayanan Publik','Persentase Kepuasan Pelayanan Internal yang Bernilai Baik','Nilai Maturitas Manajemen Risiko Satker','Nilai Efektifitas SKI','Persentase Pelaksanaan Pengendalian Gratifikasi dan Benturan Kepentingan','Persentase Mutasi Pegawai','Indeks Kualitas SDM','Nilai IKPA Ditjen P2 yang dicapai sesuai target yang ditentukan'];
  $items=[];foreach([252,253,254,255,256,257,258,263] as $i=>$r)$items[]=['name'=>$names[$i],'cell'=>'M'.$r,'unit'=>in_array($r,[253,256,257])?'%':($r===258?'Indeks':'Nilai')];
  return ['id'=>$year===2026?'1QFZN_ebMpXrKsAJxI39g4Bn72AWhfJEB':'','sheet'=>$semester===1?'Rekap S - I':'Rekap S - II','indicators'=>$year===2026?$items:[]];
 }
 public static function tabKey(string $name):string {return strtolower(preg_replace('/[^A-Za-z0-9]/','',$name));}
 public function tabs(string $id):array {
  try{return array_values(array_map(fn($i)=>(string)$i['title'],app(SakiraSheetsClient::class)->tabs($id)));}
  catch(\Throwable $e){if(str_contains($e->getMessage(),'400')||str_contains($e->getMessage(),'Excel')||str_contains($e->getMessage(),'not supported'))return app(SakiraIkkXlsx::class)->tabs($id);throw $e;}
 }
 public function sheet(string $id,string $tab,int $lastRow=300,string $lastColumn='M'):array {
  $lastRow=max(300,min(1000,$lastRow));
  $lastColumn=strtoupper(trim($lastColumn));
  if(!preg_match('/\\A[A-Z]{1,3}\\z/D',$lastColumn))$lastColumn='M';
  $client=app(SakiraSheetsClient::class);
  $read=static fn($name)=>$client->read(["'".str_replace("'","''",$name)."'!A1:".$lastColumn.$lastRow],'FORMATTED_VALUE',$id)[0]??[];
  try{return $read(trim($tab));}
  catch(\Throwable $original){
   $m=$original->getMessage();
   if(str_contains($m,'format Excel')||str_contains($m,'not supported'))return app(SakiraIkkXlsx::class)->read($id,trim($tab));
   if(str_contains($m,'Nama tab')||str_contains($m,'HTTP 400')){
    try{foreach($client->tabs($id) as $candidate){if(self::tabKey($candidate['title'])===self::tabKey($tab))return $read($candidate['title']);}}
    catch(\Throwable $e){if(str_contains($e->getMessage(),'400')||str_contains($e->getMessage(),'Excel'))return app(SakiraIkkXlsx::class)->read($id,trim($tab));}
   }
   throw $original;
  }
 }
 public function errorMessage(\Throwable $e):string {
  $m=$e->getMessage();
  if(str_contains($m,'Tab ')||str_contains($m,'Nama tab'))return 'Nama tab belum cocok. Pilih Rekap S - I untuk Semester 1 atau Rekap S - II untuk Semester 2; periksa juga spasi pada nama tab.';
  if(str_contains($m,'Ekstensi PHP'))return 'File sumber berformat Excel. Aktifkan ekstensi PHP zip dan simplexml, lalu mulai ulang server Laravel.';
  if(str_contains($m,'HTTP 403'))return 'Akses Google ditolak (403). Bagikan file ini sebagai Pelihat kepada akun layanan SaKiRa dan periksa API Google.';
  if(str_contains($m,'HTTP 404'))return 'File sumber tidak ditemukan atau tidak dapat diakses (404). Periksa tautan dan izin Pelihat akun layanan.';
  if(str_contains($m,'akun layanan')||str_contains($m,'Autentikasi'))return 'Akun layanan Google belum dapat digunakan. Periksa konfigurasi akun layanan yang dipakai SaKiRa.';
  if(str_contains($m,'HTTP 400'))return 'Google menolak rentang atau format sumber (400). Periksa nama tab dan format Google Sheets/Excel.';
  if(str_contains($m,'HTTP 429'))return 'Batas permintaan Google tercapai. Tunggu sebentar lalu coba lagi.';
  if(str_contains($m,'timed out')||str_contains($m,'cURL'))return 'Koneksi server ke Google belum berhasil. Periksa koneksi lalu coba kembali.';
  return 'Sumber belum terbaca. Gunakan Uji Koneksi pada Atur Sumber Tabel untuk memeriksa file dan tab.';
 }
 private function columnNumber(string $letters):int {
  $number=0;
  foreach(str_split(strtoupper($letters)) as $letter)$number=$number*26+ord($letter)-64;
  return $number;
 }
 public function value(array $sheet,string $cell):mixed {
  if(!preg_match('/\A([A-Z]{1,2})([1-9][0-9]{0,3})\z/D',$cell,$m))return null;
  $col=0;foreach(str_split($m[1]) as $c)$col=$col*26+ord($c)-64;
  return $sheet[(int)$m[2]-1][$col-1]??null;
 }
 public function catalog(array $sheet):array {
  $items=[];foreach($sheet as $index=>$row){$name=$row[1]??null;$value=$row[12]??null;if(!is_string($name)||mb_strlen(trim($name))<8||$value===null||$value==='')continue;
   $unit=trim((string)($row[4]??'Nilai'));$items[]=['name'=>trim($name),'cell'=>'M'.($index+1),'unit'=>in_array($unit,['%','Nilai','Indeks','Kali','Laporan'])?$unit:'Nilai'];
  }return $items;
 }

 private function rowNumericFallback(array $row):mixed {
  // Prefer the rightmost numeric cell in the same indicator row (columns C onward).
  // This is only used when the explicitly configured cell is empty.
  for($i=count($row)-1;$i>=2;$i--){
   $candidate=$row[$i]??null;
   if(is_int($candidate)||is_float($candidate))return $candidate;
   if(is_string($candidate)){
    $text=trim(str_replace(["\u{00A0}","%"],['',''],$candidate));
    if($text!=='' && preg_match('/^[+-]?[0-9.,]+$/',$text))return $candidate;
   }
  }
  return null;
 }
 public function display(mixed $value,string $unit):string {
  if($value===null||$value==='')return '—';
  if(is_string($value)&&str_starts_with(trim($value),'#'))return '—';
  if(is_numeric($value))$text=number_format((float)$value,2,',','.');else $text=trim((string)$value);
  return $unit==='%'&&!str_contains($text,'%')?$text.'%':$text;
 }
 public function read(int $year,int $semester):array {
  $s=$this->settings($year,$semester);$out=['year'=>$year,'semester'=>$semester,'rows'=>[],'url'=>$s['id']?'https://docs.google.com/spreadsheets/d/'.$s['id'].'/edit':'','message'=>null];
  if(!$s['id'])return array_merge($out,['message'=>'Sumber tabel periode ini belum diatur.']);
  try{
   $lastRow=300;$lastColumn='M';
   foreach($s['indicators'] as $i){
    $cell=strtoupper(trim((string)($i['cell']??'')));
    if(preg_match('/\\A([A-Z]{1,3})([1-9][0-9]{0,5})\\z/D',$cell,$m)){
     $lastRow=max($lastRow,(int)$m[2]);
     if($this->columnNumber($m[1])>$this->columnNumber($lastColumn))$lastColumn=$m[1];
    }
   }
   $cacheKey='ikk-support-v5-'.hash('sha256',json_encode([$year,$semester,$s,$lastColumn]));
   $sheet=Cache::remember($cacheKey,10,fn()=>$this->sheet($s['id'],$s['sheet'],$lastRow,$lastColumn));
   foreach($s['indicators'] as $item){$value=$this->value($sheet,$item['cell']);$name=$item['name'];
    if(preg_match('/([0-9]+)$/',$item['cell'],$m)){
     $sourceRow=$sheet[(int)$m[1]-1]??[];
     if(empty($item['manual'])){$sourceName=$sourceRow[1]??null;if(is_string($sourceName)&&trim($sourceName)!=='')$name=trim($sourceName);}
     // Fallback for source sheets whose value column moved from the configured M column.
     if($value===null||$value===''){$value=$this->rowNumericFallback($sourceRow);}
    }
    $out['rows'][]=['name'=>$name,'value'=>$this->display($value,$item['unit'])];}
   $out['message']='Dibaca dari '.$s['sheet'];
  }catch(\Throwable $e){$out['message']=$this->errorMessage($e);}
  return $out;
 }
}
