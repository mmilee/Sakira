<?php
declare(strict_types=1);
if(PHP_SAPI!=='cli'){http_response_code(404);exit;}
$root=__DIR__;
$view=$root.'/resources/views/monev/ikk-kumulatif.blade.php';
$assets=['public/css/sakira-ikk-port-tooltip.css','public/js/sakira-ikk-port-tooltip.js'];
try{
 if(!is_file($root.'/artisan')||!is_file($view))throw new RuntimeException('Jalankan dari folder utama proyek SaKiRa yang berisi artisan.');
 foreach($assets as $asset)if(!is_file($root.'/'.$asset))throw new RuntimeException('Salin seluruh folder public dari ZIP ini terlebih dahulu.');
 $old=file_get_contents($view);if($old===false)throw new RuntimeException('Tampilan grafik belum dapat dibaca.');
 if(!str_contains($old,'data-ik-chart')||!str_contains($old,'ik-kumulatif-data'))throw new RuntimeException('Tampilan grafik berbeda dari versi yang didukung; file tidak diubah.');
 $block=<<<'BLADE'
{{-- SAKIRA PORT TOOLTIP START --}}
<link rel="stylesheet" href="{{ asset('css/sakira-ikk-port-tooltip.css') }}?v=20261101-port-hover-2">
<script src="{{ asset('js/sakira-ikk-port-tooltip.js') }}?v=20261101-port-hover-2" defer></script>
{{-- SAKIRA PORT TOOLTIP END --}}
BLADE;
 $start='{{-- SAKIRA PORT TOOLTIP START --}}';$end='{{-- SAKIRA PORT TOOLTIP END --}}';
 if(str_contains($old,$start)||str_contains($old,$end)){
  if(substr_count($old,$start)!==1||substr_count($old,$end)!==1)throw new RuntimeException('Penanda pemasangan tidak lengkap atau ganda; file tidak diubah.');
  $a=strpos($old,$start);$b=strpos($old,$end);
  if($b<$a)throw new RuntimeException('Urutan penanda pemasangan tidak sesuai; file tidak diubah.');
  $new=substr($old,0,$a).$block.substr($old,$b+strlen($end));
 }else $new=$old.(str_ends_with($old,"\n")?"\n":"\n\n").$block."\n";
 if($new===$old){echo "Tooltip pelabuhan/bandara sudah terpasang.\n";exit(0);}
 $relative='storage/app/sakira-tooltip-backups/'.date('Ymd-His').'-'.bin2hex(random_bytes(3));
 $backup=$root.'/'.$relative;
 if(!is_dir($backup)&&!mkdir($backup,0775,true)&&!is_dir($backup))throw new RuntimeException('Folder cadangan belum dapat dibuat.');
 if(file_put_contents($backup.'/ikk-kumulatif.blade.php',$old,LOCK_EX)!==strlen($old))throw new RuntimeException('Salinan cadangan belum berhasil dibuat; file tidak diubah.');
 if(file_put_contents($view,$new,LOCK_EX)!==strlen($new)){
  file_put_contents($view,$old,LOCK_EX);
  throw new RuntimeException('Pemasangan belum berhasil. Periksa izin tulis file tampilan.');
 }
 echo "BERHASIL: tooltip pelabuhan/bandara terpasang.\nCadangan: ".$relative."/ikk-kumulatif.blade.php\n";
 echo "Lanjutkan: php artisan view:clear, kemudian Ctrl + F5 di browser.\n";
}catch(Throwable $error){fwrite(STDERR,'Belum terpasang: '.$error->getMessage()."\n");exit(1);}
