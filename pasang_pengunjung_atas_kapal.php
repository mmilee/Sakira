<?php

// Run from the Laravel project root; no database or visitor API changes.
if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

$root = __DIR__;
function stopInstallation(string $message): never
{
    fwrite(STDERR, $message."\nTidak ada file tampilan yang diubah.\n");
    exit(1);
}
foreach (['artisan', 'public/js/sakira-pengunjung-bawah.js', 'public/js/sakira-visitors.js', 'resources/views/dashboard/visitor-counts.blade.php'] as $relative) {
    if (!is_file($root.'/'.$relative)) {
        stopInstallation("File $relative tidak ditemukan. Salin isi ZIP ke folder utama Laravel yang memiliki file artisan. Komponen pengunjung sebelumnya harus sudah terpasang.");
    }
}

$paths = ['resources/views/dashboard.blade.php', 'resources/views/layouts/app.blade.php'];
$original = [];
foreach ($paths as $relative) {
    $path = $root.'/'.$relative;
    if (!is_file($path) || !is_readable($path) || !is_writable($path)) {
        stopInstallation("File $relative tidak dapat dibaca atau ditulis.");
    }
    $contents = file_get_contents($path);
    if ($contents === false) stopInstallation("Gagal membaca $relative.");
    $original[$relative] = $contents;
}
$changed = $original;
$dashboard = $paths[0];
$includePattern = '/@include\(\s*([\'\"])dashboard\.visitor-counts\1\s*\)[\t ]*(?:\r?\n)?/';
if (!preg_match($includePattern, $original[$dashboard])) {
    stopInstallation("Pemanggil dashboard.visitor-counts tidak ditemukan di Beranda. Pemasangan dihentikan agar tampilan lain tetap utuh.");
}
$changed[$dashboard] = preg_replace($includePattern, '', $original[$dashboard]);
$position = strpos($changed[$dashboard], '<footer class="sp-footer"');
if ($position === false) $position = strrpos($changed[$dashboard], '@endsection');
if ($position === false) stopInstallation('Akhir halaman Beranda tidak ditemukan.');
$changed[$dashboard] = substr_replace($changed[$dashboard], "@include('dashboard.visitor-counts')\n", $position, 0);

$layout = $paths[1];
$changed[$layout] = preg_replace('/<script\b(?=[^>]*\b(?:data-sakira-visitor-bottom|data-sakira-visitors-endpoint)\b)[^>]*>[\s\S]*?<\/script>(?:\r?\n)?/i', '', $original[$layout]);
$position = strripos($changed[$layout], '</body>');
if ($position === false) stopInstallation('Penutup body pada layout tidak ditemukan.');
$hook = '<script defer src="{{ asset(\'js/sakira-pengunjung-bawah.js\') }}?v=20261101-above-scene-1" data-sakira-visitor-bottom></script>'."\n";
$hook .= '<script defer src="{{ asset(\'js/sakira-visitors.js\') }}?v=20261101-above-scene-1" data-sakira-visitors-endpoint="{{ route(\'sakira.visitors.stats\', [], false) }}"></script>'."\n";
$changed[$layout] = substr_replace($changed[$layout], $hook, $position, 0);

$edits = array_filter($changed, fn ($value, $key) => $value !== $original[$key], ARRAY_FILTER_USE_BOTH);
if (!$edits) {
    echo "Posisi pengunjung sudah terpasang di atas animasi kapal/pesawat. Tidak ada pemasangan ganda.\n";
    exit(0);
}

$stamp = (new DateTimeImmutable('now', new DateTimeZone('Asia/Makassar')))->format('Ymd-His').'-'.bin2hex(random_bytes(3));
$backup = $root.'/storage/app/sakira-pengunjung-posisi-backups/'.$stamp;
foreach ($edits as $relative => $contents) {
    $destination = $backup.'/'.$relative;
    if (!is_dir(dirname($destination)) && !mkdir(dirname($destination), 0775, true) && !is_dir(dirname($destination))) {
        stopInstallation('Gagal membuat folder cadangan.');
    }
    if (file_put_contents($destination, $original[$relative], LOCK_EX) !== strlen($original[$relative])) {
        stopInstallation("Gagal mencadangkan $relative.");
    }
}

$written = [];
foreach ($edits as $relative => $contents) {
    if (file_put_contents($root.'/'.$relative, $contents, LOCK_EX) !== strlen($contents)) {
        $restored = true;
        foreach (array_unique(array_merge($written, [$relative])) as $restore) {
            $restored = (file_put_contents($root.'/'.$restore, $original[$restore], LOCK_EX) === strlen($original[$restore])) && $restored;
        }
        fwrite(STDERR, 'Gagal memasang posisi. '.($restored ? 'Tampilan asli sudah dipulihkan.' : 'Pemulihan belum lengkap; gunakan cadangan.')." Cadangan: $backup\n");
        exit(1);
    }
    $written[] = $relative;
}

echo "Berhasil: Pengunjung dan Riwayat harian dipindahkan di bawah Akses Aplikasi e-Monev, sebelum animasi kapal/pesawat.\n";
echo "Cadangan: storage/app/sakira-pengunjung-posisi-backups/$stamp\n";
echo "Lanjutkan: php artisan view:clear\nLalu buka Beranda dan tekan Ctrl+F5.\n";
