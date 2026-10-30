<?php
/** Jalankan dari terminal pada folder proyek: php pasang-dashboard.php */
if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit('Jalankan pemasang melalui terminal, bukan browser.');
}
$root = __DIR__;
$web = $root.'/routes/web.php';
if (!is_file($root.'/artisan') || !is_file($web)) {
    fwrite(STDERR, "Salin isi paket ke folder proyek Laravel yang mempunyai artisan dahulu.\n");
    exit(1);
}
foreach (['routes/sakira-summary.php','config/sakira_summary.php','app/Services/SakiraSummarySource.php','app/Services/SakiraSummaryMath.php','app/Http/Controllers/SakiraSummaryController.php','resources/views/dashboard/summary-cards.blade.php','resources/views/dashboard/summary-icon.blade.php','public/js/sakira-summary.js','public/css/sakira-summary.css'] as $file) {
    if (!is_file($root.'/'.$file)) { fwrite(STDERR, "Berkas belum disalin: $file\n"); exit(1); }
}
$current = file_get_contents($web);
if (strpos($current, 'sakira-summary.php') !== false) {
    echo "Rute ringkasan sudah terpasang. Tidak ada perubahan pada web.php.\n";
} else {
    $line = "\n// Kartu ringkasan SaKiRa: satu sumber Google Sheets.\nrequire_once __DIR__.'/sakira-summary.php';\n";
    // Sisipkan sebelum penutup PHP, bila file memakai penutup PHP.
    if (preg_match('/\?>\s*$/', $current)) $next = preg_replace('/\?>\s*$/', $line."?>\n", $current);
    else $next = rtrim($current)."\n".$line;
    try { token_get_all($next, TOKEN_PARSE); }
    catch (ParseError $e) { fwrite(STDERR, "Rute belum diubah karena sintaks web.php perlu diperiksa: ".$e->getMessage()."\n"); exit(1); }
    $backup = $web.'.sebelum-ringkasan-'.date('Ymd-His').'-'.bin2hex(random_bytes(3)).'.bak';
    if (!copy($web, $backup)) { fwrite(STDERR,"Cadangan gagal. web.php tidak diubah.\n"); exit(1); }
    $temp = $web.'.'.bin2hex(random_bytes(6)).'.tmp';
    if (file_put_contents($temp, $next, LOCK_EX) === false || !rename($temp, $web)) {
        @unlink($temp); fwrite(STDERR,"Penyimpanan gagal. Periksa izin routes/.\n"); exit(1);
    }
    echo "Rute berhasil dipasang. Cadangan: ".basename($backup)."\n";
}
echo "Berikutnya jalankan: php artisan optimize:clear\n";
echo "Lalu muat ulang browser dengan Ctrl+F5.\n";
echo "Ikon roda gigi muncul untuk admin. Periksa atribut admin di config/sakira_summary.php bila diperlukan.\n";
echo "Sambungan Google Sheets tetap perlu diisi dan diuji dari ikon pengaturan.\n";
