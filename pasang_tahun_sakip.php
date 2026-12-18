<?php

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}
$root = __DIR__;
foreach (['artisan','app/Http/Controllers/EvaluationController.php','routes/sakira-evaluation-years.php','resources/views/evaluasi/arsip.blade.php','public/css/sakira-evaluasi-years.css'] as $file) {
    if (!is_file($root.'/'.$file)) {
        fwrite(STDERR, "Paket belum lengkap. Salin seluruh isi ZIP ke folder utama Laravel yang memiliki file artisan.\n");
        exit(1);
    }
}
if (!str_contains((string) file_get_contents($root.'/app/Http/Controllers/EvaluationController.php'), 'function storeYear(')) {
    fwrite(STDERR, "EvaluationController masih versi lama. Salin juga folder app dari paket ini dan pilih Replace/Ganti.\n");
    exit(1);
}
$path = $root.'/routes/web.php';
if (!is_readable($path) || !is_writable($path)) {
    fwrite(STDERR, "routes/web.php tidak dapat dibaca/ditulis.\n");
    exit(1);
}
$original = file_get_contents($path);
if ($original === false) exit(1);
if (str_contains($original, "sakira-evaluation-years.php")) {
    echo "Tambah Tahun SAKIP sudah tersambung. Tidak ada rute ganda.\nLanjutkan: php artisan optimize:clear\n";
    exit(0);
}
if (preg_match('/\?>\s*$/', $original)) {
    fwrite(STDERR, "Pemasangan dihentikan karena routes/web.php memakai tag penutup PHP. File asli tetap utuh.\n");
    exit(1);
}
$stamp = (new DateTimeImmutable('now',new DateTimeZone('Asia/Makassar')))->format('Ymd-His').'-'.bin2hex(random_bytes(3));
$folder = $root.'/storage/app/sakira-evaluation-backups/'.$stamp;
if (!is_dir($folder) && !mkdir($folder,0775,true) && !is_dir($folder)) {
    fwrite(STDERR, "Gagal membuat folder cadangan; rute tidak diubah.\n");
    exit(1);
}
if (file_put_contents($folder.'/web.php',$original,LOCK_EX) !== strlen($original)) {
    fwrite(STDERR, "Gagal membuat cadangan; rute tidak diubah.\n");
    exit(1);
}
$updated = $original."\n// Tambah tahun arsip evaluasi SAKIP (khusus admin).\nrequire_once __DIR__.'/sakira-evaluation-years.php';\n";
if (file_put_contents($path,$updated,LOCK_EX) !== strlen($updated)) {
    $restored = file_put_contents($path,$original,LOCK_EX) === strlen($original);
    fwrite(STDERR, 'Gagal memasang rute. '.($restored ? 'Rute asli dipulihkan.' : 'Pulihkan dari cadangan.')."\n");
    exit(1);
}
echo "BERHASIL: fitur Tambah Tahun SAKIP tersambung.\n";
echo "Cadangan rute: storage/app/sakira-evaluation-backups/$stamp/web.php\n";
echo "Lanjutkan: php artisan optimize:clear\nBuka halaman Evaluasi Akuntabilitas Kinerja lalu tekan Ctrl+F5.\n";
