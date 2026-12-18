<?php

// CLI-only installer: preserve existing dashboard, layout, routes and prior patches.
if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}
$root = __DIR__;
$requiredFiles = [
    'app/Services/SakiraVisitorTracker.php',
    'app/Http/Controllers/SakiraVisitorController.php',
    'routes/sakira-visitors.php',
    'database/migrations/2026_10_30_090000_create_sakira_visitor_days_table.php',
    'database/migrations/2026_10_30_100000_create_sakira_visitor_presence_table.php',
    'resources/views/dashboard/visitor-counts.blade.php',
    'public/css/sakira-visitors.css',
    'public/js/sakira-visitors.js',
    'public/js/sakira-pengunjung-bawah.js',
    'public/js/sakira-visitor-history.js',
    'app/Http/Controllers/SakiraVisitorHistoryController.php',
    'routes/sakira-visitor-history.php',
    'resources/views/dashboard/visitor-history.blade.php',
];
foreach ($requiredFiles as $relative) {
    if (!is_file($root.'/'.$relative)) {
        fwrite(STDERR, "File pembaruan $relative belum disalin. Salin seluruh isi ZIP ke folder utama Laravel. Tidak ada file yang diubah.\n");
        exit(1);
    }
}
$relativePaths = ['routes/web.php', 'resources/views/dashboard.blade.php', 'resources/views/layouts/app.blade.php'];
$original = [];
foreach ($relativePaths as $relative) {
    $path = $root.'/'.$relative;
    if (!is_file($path) || !is_readable($path) || !is_writable($path)) {
        fwrite(STDERR, "Tidak dapat membaca/menulis $relative. Letakkan file pemasang di folder utama proyek Laravel.\n");
        exit(1);
    }
    $original[$relative] = file_get_contents($path);
}
if (!is_file($root.'/artisan')) {
    fwrite(STDERR, "File artisan tidak ditemukan. Pindahkan isi ZIP ke folder utama Laravel.\n");
    exit(1);
}
$changed = $original;
$route = 'routes/web.php';
if (preg_match('/\?>\s*$/', $changed[$route])) {
    fwrite(STDERR, "Pemasangan dihentikan: routes/web.php memakai tag penutup PHP. Tidak ada file yang diubah.\n");
    exit(1);
}
if (!str_contains($changed[$route], "sakira-visitors.php")) {
    if (preg_match('/\?>\s*$/', $changed[$route])) {
        fwrite(STDERR, "Pemasangan dihentikan: routes/web.php memakai tag penutup PHP. Tidak ada file yang diubah.\n");
        exit(1);
    }
    $changed[$route] .= "\n// Statistik pengunjung SaKiRa.\nrequire_once __DIR__.'/sakira-visitors.php';\n";
}
if (!str_contains($changed[$route], "sakira-visitor-history.php")) {
    $changed[$route] .= "\n// Riwayat harian pengunjung SaKiRa.\nrequire_once __DIR__.'/sakira-visitor-history.php';\n";
}
$dashboard = 'resources/views/dashboard.blade.php';
$changed[$dashboard] = preg_replace('/@include\(\s*([\'\"])dashboard\.visitor-counts\1\s*\)[\t ]*(?:\r?\n)?/', '', $changed[$dashboard]);
$position = strpos($changed[$dashboard], '<footer class="sp-footer"');
if ($position === false) $position = strrpos($changed[$dashboard], '@endsection');
if ($position === false) {
    fwrite(STDERR, "Akhir Beranda tidak ditemukan. Tidak ada file yang diubah. Lihat panduan pemasangan manual.\n");
    exit(1);
}
$changed[$dashboard] = substr_replace($changed[$dashboard], "@include('dashboard.visitor-counts')\n", $position, 0);
$layout = 'resources/views/layouts/app.blade.php';
$changed[$layout] = preg_replace('/<script\b(?=[^>]*\b(?:data-sakira-visitors-endpoint|data-sakira-visitor-bottom|data-sakira-visitor-history))[^>]*>[\s\S]*?<\/script>(?:\r?\n)?/i', '', $changed[$layout]);
$position = strripos($changed[$layout], '</body>');
if ($position === false) {
    fwrite(STDERR, "Penutup body layout tidak ditemukan. Tidak ada file yang diubah.\n");
    exit(1);
}
$hook = '<script defer src="{{ asset(\'js/sakira-visitors.js\') }}?v=20261101-history-1" data-sakira-visitors-endpoint="{{ route(\'sakira.visitors.stats\', [], false) }}"></script>'."\n";
$hook .= '<script defer src="{{ asset(\'js/sakira-pengunjung-bawah.js\') }}?v=20261101-bottom-1" data-sakira-visitor-bottom></script>'."\n";
$hook .= '<script defer src="{{ asset(\'js/sakira-visitor-history.js\') }}?v=20261101-history-1" data-sakira-visitor-history></script>'."\n";
$changed[$layout] = substr_replace($changed[$layout], $hook, $position, 0);
$edits = array_filter($changed, fn ($value, $key) => $value !== $original[$key], ARRAY_FILTER_USE_BOTH);
if (!$edits) {
    echo "Komponen pengunjung sudah terpasang. Tidak ada pemasangan ganda.\n";
    exit(0);
}
$stamp = (new DateTimeImmutable('now', new DateTimeZone('Asia/Makassar')))->format('Ymd-His').'-'.bin2hex(random_bytes(3));
$backup = $root.'/storage/app/sakira-visitor-backups/'.$stamp;
foreach ($edits as $relative => $contents) {
    $destination = $backup.'/'.$relative;
    if (!is_dir(dirname($destination)) && !mkdir(dirname($destination), 0775, true) && !is_dir(dirname($destination))) {
        fwrite(STDERR, "Gagal membuat folder cadangan. Tidak ada file yang diubah.\n");
        exit(1);
    }
    if (file_put_contents($destination, $original[$relative], LOCK_EX) !== strlen($original[$relative])) {
        fwrite(STDERR, "Gagal mencadangkan $relative. Tidak ada file yang diubah.\n");
        exit(1);
    }
}
$written = [];
foreach ($edits as $relative => $contents) {
    if (file_put_contents($root.'/'.$relative, $contents, LOCK_EX) !== strlen($contents)) {
        // Restore all originals, including a potentially partially written current file.
        $restored = true;
        foreach (array_unique(array_merge($written, [$relative])) as $restore) {
            $restored = (file_put_contents($root.'/'.$restore, $original[$restore], LOCK_EX) === strlen($original[$restore])) && $restored;
        }
        fwrite(STDERR, "Gagal memasang $relative. ".($restored ? 'File asli dipulihkan.' : 'Pemulihan otomatis belum lengkap; gunakan file cadangan.')." Cadangan tersedia di $backup.\n");
        exit(1);
    }
    $written[] = $relative;
}
echo "Berhasil memasang pengunjung dan riwayat harian di bawah Beranda (pembaruan 10 detik). Cadangan: storage/app/sakira-visitor-backups/$stamp\n";
echo "Lanjutkan: php artisan migrate\nLalu: php artisan optimize:clear\nMuat ulang Beranda dengan Ctrl+F5.\n";
