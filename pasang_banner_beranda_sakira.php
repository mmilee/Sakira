<?php
declare(strict_types=1);

// Jalankan dari folder proyek. Tidak memuat Laravel atau membuka database.
if (PHP_SAPI !== 'cli') { http_response_code(403); exit('Jalankan melalui terminal.'); }
function gagal(string $pesan): never { fwrite(STDERR, "Pemasangan dihentikan: {$pesan}\n"); exit(1); }
$root = __DIR__;
$view = $root . '/resources/views/dashboard.blade.php';
if (!is_file($root . '/artisan') || !is_file($view)) gagal('Letakkan file ini di folder proyek SaKiRa, sejajar dengan artisan.');
foreach ([
    'public/css/sakira-home-botanical.css',
    'public/images/sakira-home-botanical-curve.svg',
    'public/images/sakira-home-botanical-vine.svg',
    'public/images/sakira-home-botanical-motif.png',
    'public/images/sakira-home-office.jpg',
] as $asset) if (!is_file($root . '/' . $asset)) gagal('Salin seluruh folder public dari ZIP terlebih dahulu. Aset belum lengkap.');
$old = file_get_contents($view);
if ($old === false) gagal('Tampilan beranda tidak dapat dibaca.');
$start = '{{-- SAKIRA HOME BOTANICAL START --}}';
$end = '{{-- SAKIRA HOME BOTANICAL END --}}';
$starts = substr_count($old, $start); $ends = substr_count($old, $end);
$hasBlock = $starts || $ends;
$scope = $old; $scopeOffset = 0;
if ($starts || $ends) {
    if ($starts !== 1 || $ends !== 1 || strpos($old, $start) >= strpos($old, $end)) gagal('Penanda pemasangan tidak lengkap atau ganda. Tampilan tidak diubah.');
    $scopeOffset = strpos($old, $start);
    $scope = substr($old, $scopeOffset, strpos($old, $end) + strlen($end) - $scopeOffset);
    if (substr_count($scope, '<div data-sakira-home-frame>') !== 1) gagal('Pembungkus banner tidak cocok. Tampilan tidak diubah.');
}
$pattern = '~<header\b[^>]*\bclass\s*=\s*([\'"])[^\'"]*\boval-welcome\b[^\'"]*\1[^>]*>.*?</header\s*>~is';
$count = preg_match_all($pattern, $scope, $matches, PREG_OFFSET_CAPTURE);
if ($count !== 1) gagal('Struktur banner beranda tidak cocok atau lebih dari satu. Tampilan tidak diubah.');
$header = $matches[0][0][0]; $offset = $matches[0][0][1];
foreach (['oval-welcome-copy', 'oval-banner-ornament', 'sakira-dialogue', 'oval-chat-male', 'oval-chat-female'] as $required) if (!str_contains($header, $required)) gagal('Komponen banner tidak lengkap. Tampilan tidak diubah.');
$tagEnd = strpos($header, '>');
$opening = substr($header, 0, $tagEnd + 1);
// ID yang sudah ada tetap utuh. Atribut data khusus menjadi kait CSS baru.
$attrPattern = '~\sdata-sakira-home-hero(?=\s|=|/?>)(?:\s*=\s*(?:"[^"]*"|\'[^\']*\'|[^\s>]+))?~i';
$attrCount = preg_match_all($attrPattern, $opening, $attrs);
if ($attrCount > 1) gagal('Atribut desain banner ganda. Tampilan tidak diubah.');
if ($attrCount === 1) {
    if (!preg_match('~^\sdata-sakira-home-hero\s*=\s*([\'"])botanical\1\s*$~i', $attrs[0][0])) gagal('Banner memakai penanda desain lain. Tampilan tidak diubah.');
} else {
    $header = substr_replace($header, ' data-sakira-home-hero="botanical"', strlen('<header'), 0);
}
$eol = str_contains($old, "\r\n") ? "\r\n" : "\n";
// Gunakan foto sungguhan, bukan pseudo-element yang mungkin disembunyikan CSS lama.
$photoPattern = '~<div\b[^>]*\bclass\s*=\s*([\'"])[^\'"]*\bsk-office-photo\b[^\'"]*\1[^>]*>.*?</div\s*>~is';
$photos = preg_match_all($photoPattern, $header, $photoMatches);
if ($photos > 1) gagal('Lapisan foto banner ganda. Tampilan tidak diubah.');
if ($photos === 1 && !preg_match('~<img\b~i', $photoMatches[0][0])) gagal('Elemen foto kantor tidak cocok. Tampilan tidak diubah.');
$panelPattern = '~<img\b[^>]*\bclass\s*=\s*([\'"])[^\'"]*\bsk-home-botanical-panel\b[^\'"]*\1[^>]*>~is';
$panels = preg_match_all($panelPattern, $header);
if ($panels > 1) gagal('Lapisan lengkungan banner ganda. Tampilan tidak diubah.');
$insert = '';
if ($photos === 0) $insert .= $eol . '<div class="sk-office-photo"><img src="{{ asset(\'images/sakira-home-office.jpg\') }}" alt="Kantor BKK Kelas I Banjarmasin" fetchpriority="high"></div>';
if ($panels === 0) $insert .= $eol . '<img class="sk-home-botanical-panel" src="{{ asset(\'images/sakira-home-botanical-curve.svg\') }}" alt="" aria-hidden="true">';
if ($insert !== '') $header = substr_replace($header, $insert, strpos($header, '>') + 1, 0);
$loader = '<link rel="stylesheet" href="{{ asset(\'css/sakira-home-botanical.css\') }}?v=20261101-home-botanical-4">';
if ($hasBlock) {
    $loaderPattern = '~<link\b[^>]*sakira-home-botanical\.css[^>]*>~i';
    if (preg_match_all($loaderPattern, $scope) !== 1) gagal('Pemuatan stylesheet banner tidak cocok. Tampilan tidak diubah.');
    $block = substr_replace($scope, $header, $offset, strlen($matches[0][0][0]));
    $block = preg_replace_callback($loaderPattern, static fn () => $loader, $block);
    $new = substr_replace($old, $block, $scopeOffset, strlen($scope));
} else {
    $block = $start . $eol . $loader . $eol
        . '<div data-sakira-home-frame>' . $eol . $header . $eol . '</div>' . $eol . $end;
    $new = substr_replace($old, $block, $offset, strlen($matches[0][0][0]));
}
if ($new === $old) {
    echo "Banner ini sudah terpasang. Jalankan php artisan view:clear, lalu Ctrl+F5 pada browser.\n";
    exit(0);
}
$backupDir = $root . '/storage/app/sakira-banner-backups/' . date('Ymd-His') . '-' . bin2hex(random_bytes(3));
if (!mkdir($backupDir, 0775, true) && !is_dir($backupDir)) gagal('Folder cadangan tidak dapat dibuat.');
$backup = $backupDir . '/dashboard.blade.php';
if (file_put_contents($backup, $old, LOCK_EX) !== strlen($old)) gagal('Cadangan tidak berhasil dibuat. Tampilan tidak diubah.');
if (file_put_contents($view, $new, LOCK_EX) !== strlen($new)) {
    file_put_contents($view, $old, LOCK_EX);
    gagal('Tampilan tidak berhasil ditulis. Cadangan ada di ' . $backup);
}
echo "Berhasil. Banner beranda sudah diperbarui.\nCadangan: " . str_replace($root . '/', '', $backup) . "\nJalankan: php artisan view:clear\nKemudian tekan Ctrl+F5 di beranda.\n";
