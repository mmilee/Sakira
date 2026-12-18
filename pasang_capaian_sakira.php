<?php
/** Pembaruan terbatas halaman Capaian Kinerja SaKiRa. Jalankan melalui CLI. */
if (PHP_SAPI !== 'cli') { http_response_code(403); exit('Jalankan melalui terminal.'); }
$root = __DIR__;
$files = [
    'resources/views/monev/capaian-redesign.blade.php',
    'public/css/sakira-capaian-redesign.css',
    'public/js/sakira-capaian-redesign.js',
    'routes/sakira-capaian-years.php',
];
$written = [];
$original = [];
try {
    foreach (['artisan', 'bootstrap/app.php', 'routes/web.php', 'resources/views/monev/index.blade.php'] as $required) {
        if (! is_file($root.'/'.$required)) throw new RuntimeException('Letakkan pemasang dan paket-capaian di folder utama SaKiRa yang memiliki artisan.');
    }
    $manifest = json_decode(file_get_contents($root.'/paket-capaian/manifest.json'), true, 512, JSON_THROW_ON_ERROR);
    if (($manifest['version'] ?? '') !== '20261103-capaian-1' || array_keys($manifest['files'] ?? []) !== $files) throw new RuntimeException('Daftar paket Capaian tidak cocok. Ekstrak ulang ZIP lengkap.');
    $index = file_get_contents($root.'/resources/views/monev/index.blade.php');
    if (! str_contains($index, "@include('monev.capaian-redesign')")) throw new RuntimeException('Halaman Capaian Kinerja tidak sesuai versi paket. Belum ada berkas yang diubah.');

    $changes = [];
    foreach ($files as $file) {
        $source = $root.'/paket-capaian/'.$file;
        if (! is_file($source) || ! hash_equals($manifest['files'][$file], hash_file('sha256', $source))) throw new RuntimeException('Berkas paket tidak lengkap atau berubah: '.$file);
        $code = file_get_contents($source);
        if (str_ends_with($file, '.php') && ! str_ends_with($file, '.blade.php')) token_get_all($code, TOKEN_PARSE);
        $changes[$file] = $code;
    }
    $web = file_get_contents($root.'/routes/web.php');
    $include = "require __DIR__.'/sakira-capaian-years.php';";
    if (substr_count($web, $include) > 1) throw new RuntimeException('Pemanggilan rute Capaian terduplikasi. Belum ada berkas yang diubah.');
    if (! str_contains($web, $include)) {
        $web = preg_replace('/\?>\s*\z/', '', rtrim($web));
        $web .= "\n\n// SAKIRA CAPAIAN KINERJA — tambah tahun khusus admin\n".$include."\n";
    }
    token_get_all($web, TOKEN_PARSE);
    $changes['routes/web.php'] = $web;

    foreach ($changes as $file => $content) {
        $target = $root.'/'.$file;
        if (is_link($target)) throw new RuntimeException('Berkas berupa tautan simbolik: '.$file);
        $old = is_file($target) ? file_get_contents($target) : null;
        if ($old === $content) unset($changes[$file]);
        else $original[$file] = $old;
    }
    if (! $changes) { echo "Pembaruan Capaian Kinerja sudah terpasang. Tidak ada perubahan tambahan.\n"; exit(0); }

    $backup = 'storage/app/sakira-capaian-backups/'.date('Ymd-His').'-'.bin2hex(random_bytes(3));
    foreach ($original as $file => $content) {
        if ($content === null) continue;
        $path = $root.'/'.$backup.'/'.$file;
        if (! is_dir(dirname($path)) && ! mkdir(dirname($path), 0775, true) && ! is_dir(dirname($path))) throw new RuntimeException('Tidak dapat membuat cadangan.');
        if (file_put_contents($path, $content, LOCK_EX) !== strlen($content)) throw new RuntimeException('Cadangan belum lengkap.');
    }
    if (! is_dir($root.'/'.$backup) && ! mkdir($root.'/'.$backup, 0775, true)) throw new RuntimeException('Tidak dapat membuat cadangan.');
    $record = json_encode(['version' => $manifest['version'], 'files' => array_map(fn ($content) => $content === null ? 'new' : 'replaced', $original)], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
    if (file_put_contents($root.'/'.$backup.'/files.json', $record, LOCK_EX) === false) throw new RuntimeException('Daftar cadangan gagal ditulis.');

    foreach ($changes as $file => $content) {
        $target = $root.'/'.$file;
        if (! is_dir(dirname($target)) && ! mkdir(dirname($target), 0775, true) && ! is_dir(dirname($target))) throw new RuntimeException('Direktori tujuan tidak dapat dibuat.');
        $written[] = $file;
        if (file_put_contents($target, $content, LOCK_EX) !== strlen($content) || ! hash_equals(hash('sha256', $content), hash_file('sha256', $target))) throw new RuntimeException('Penulisan gagal: '.$file);
    }
    echo "Halaman Capaian Kinerja diperbarui.\nCadangan: ".$backup."\nLanjutkan: php artisan optimize:clear\nMuat ulang halaman dengan Ctrl+F5.\n";
} catch (Throwable $error) {
    foreach (array_reverse($written) as $file) {
        if (($original[$file] ?? null) === null) @unlink($root.'/'.$file);
        else @file_put_contents($root.'/'.$file, $original[$file], LOCK_EX);
    }
    fwrite(STDERR, "Pemasangan dihentikan: ".$error->getMessage()."\n");
    exit(1);
}
