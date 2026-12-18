<?php

// Run manually in the Laravel project root. Never expose a web setup endpoint.
if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

$root = __DIR__;
$migrationNames = [
    '2026_10_30_090000_create_sakira_visitor_days_table.php',
    '2026_10_30_100000_create_sakira_visitor_presence_table.php',
    '2026_11_01_021500_ensure_sakira_visitor_tables.php',
];
$paths = array_map(fn ($name) => $root.'/database/migrations/'.$name, $migrationNames);
foreach (array_merge([$root.'/artisan', $root.'/vendor/autoload.php', $root.'/bootstrap/app.php'], $paths) as $file) {
    if (!is_file($file) || !is_readable($file)) {
        fwrite(STDERR, "Paket belum lengkap atau bukan di folder utama Laravel. Salin seluruh isi ZIP ke folder yang memiliki artisan, vendor dan bootstrap.\n");
        exit(1);
    }
}


foreach (array_slice($paths, 0, 2) as $migrationFile) {
    if (!str_contains((string) file_get_contents($migrationFile), 'SaKiRa Visitor schema v1067')) {
        fwrite(STDERR, "File migrasi masih versi lama. Salin juga folder database dari ZIP baru, pilih Replace/Ganti untuk kedua migrasi Pengunjung.\n");
        exit(1);
    }
}
echo "Perbaikan Pengunjung v1067 (DATETIME)\n";

try {
    require $root.'/vendor/autoload.php';
    $app = require $root.'/bootstrap/app.php';
    $kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
    $kernel->bootstrap();
    $schema = $app['db']->connection()->getSchemaBuilder();
    $required = [
        'sakira_visitor_days' => ['visit_date','visitor_key','user_id','first_seen_at','last_seen_at'],
        'sakira_visitor_presence' => ['visitor_key','tab_key','request_sequence','active','user_id','last_seen_at'],
    ];
    foreach ($required as $table => $columns) {
        if ($schema->hasTable($table) && array_diff($columns, $schema->getColumnListing($table))) {
            fwrite(STDERR, "Struktur tabel $table berbeda dari paket Pengunjung. Perbaikan dihentikan agar data lama tetap utuh. Kirim pesan ini untuk pemeriksaan lebih lanjut.\n");
            exit(1);
        }
    }

    // Migrate only these three feature files: no other migrations/schema dumps.
    $migrator = $app->make('migrator');
    if (!$migrator->repositoryExists()) $migrator->getRepository()->createRepository();
    $migrator->run($paths, ['step' => true]);

    // Also repair a missing table if its migration was previously marked done.
    (require $paths[2])->up();
    foreach ($required as $table => $columns) {
        if (!$schema->hasTable($table) || array_diff($columns, $schema->getColumnListing($table))) {
            throw new RuntimeException('Visitor table verification failed.');
        }
        // Read-only permission check; no artificial visitor or test record.
        $app['db']->table($table)->limit(1)->get();
    }

    $cacheReady = true;
    foreach (['route:clear','view:clear'] as $command) {
        try {
            $code = $kernel->call($command, [], new Symfony\Component\Console\Output\NullOutput);
            if ($code !== 0) $cacheReady = false;
        } catch (Throwable) {
            $cacheReady = false;
        }
    }
    echo "BERHASIL: kedua tabel pengunjung sudah siap. Riwayat yang ada tetap tersimpan.\n";
    if (!$cacheReady) echo "Cache tampilan/rute belum dibersihkan seluruhnya. Jalankan: php artisan optimize:clear\n";
    echo "Buka kembali Beranda, lalu tekan Ctrl+F5. Penghitungan dimulai dari kunjungan browser yang sebenarnya.\n";
} catch (Throwable $error) {
    // Never print connection credentials, SQL, or a stack trace to the terminal.
    $state = null;
    $driver = null;
    $invalidColumn = null;
    for ($cause = $error; $cause; $cause = $cause->getPrevious()) {
        if (preg_match("/Invalid default value for '([A-Za-z_][A-Za-z0-9_]*)'/i", $cause->getMessage(), $column)) {
            $invalidColumn = $column[1];
        }
        $info = $cause instanceof PDOException ? $cause->errorInfo : null;
        if (is_array($info)) {
            if (isset($info[0]) && preg_match('/\A[A-Z0-9]{5}\z/', (string) $info[0])) $state = (string) $info[0];
            if (isset($info[1]) && preg_match('/\A[0-9]{1,5}\z/', (string) $info[1])) $driver = (string) $info[1];
        }
    }
    fwrite(STDERR, "Perbaikan belum selesai.\n");
    if ($driver === '2002' || $driver === '2003') {
        fwrite(STDERR, "Koneksi database tidak terjangkau. Pastikan MySQL yang digunakan SaKiRa aktif, lalu jalankan kembali.\n");
    } elseif ($driver === '1067') {
        fwrite(STDERR, "Database menolak nilai bawaan kolom".($invalidColumn ? " $invalidColumn" : '').". Pastikan kedua file migrasi versi DATETIME dari paket 1067 sudah menggantikan file lama, lalu jalankan ulang.\n");
    } elseif ($driver === '1045' || $state === '28000') {
        fwrite(STDERR, "Akses koneksi database ditolak. Periksa pengaturan koneksi pada proyek; jangan kirim kata sandi.\n");
    } elseif ($driver === '1044' || $driver === '1142' || $driver === '1143') {
        fwrite(STDERR, "Akun koneksi database belum memiliki izin yang diperlukan untuk tabel pengunjung.\n");
    } else {
        fwrite(STDERR, "Pembuatan atau pemeriksaan tabel belum berhasil. Kirim tampilan pesan ini untuk pemeriksaan.\n");
    }
    $kind = basename(str_replace('\\', '/', get_class($error)));
    fwrite(STDERR, 'Jenis: '.$kind.($state ? ' | SQLSTATE '.$state : '').($driver ? ' | kode '.$driver : '')."\n");
    exit(1);
}
