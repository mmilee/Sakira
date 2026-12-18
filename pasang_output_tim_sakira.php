<?php
/** Pembaruan terbatas Output Tim Kerja; tidak memuat .env atau basis data. */
if (PHP_SAPI !== 'cli') { http_response_code(403); exit('Jalankan melalui terminal.'); }
$root = __DIR__;
$files = [
    'app/Http/Controllers/SakiraOutputTimController.php',
    'routes/sakira-output-tim.php',
    'resources/views/monev/output-redesign.blade.php',
    'public/css/sakira-output-redesign.css',
    'public/js/sakira-output-tim.js',
    'public/images/sakira-output-tim-banner.webp',
    'public/images/sakira-output-tim-desk.webp',
    'public/images/sakira-output-tim-vine.webp',
];
$written = [];
$original = [];
$backup = null;
try {
    foreach (['artisan','bootstrap/app.php','routes/web.php','resources/views/monev/index.blade.php'] as $required) {
        if (! is_file($root.'/'.$required)) throw new RuntimeException('Letakkan pemasang dan paket-output-tim di folder utama SaKiRa yang memiliki artisan.');
    }
    $manifest = json_decode(file_get_contents($root.'/paket-output-tim/manifest.json'), true, 512, JSON_THROW_ON_ERROR);
    if (($manifest['version'] ?? '') !== '20261102-output-tim-1' || array_keys($manifest['files'] ?? []) !== $files) throw new RuntimeException('Daftar paket tidak cocok. Ekstrak ulang ZIP lengkap.');
    $index = file_get_contents($root.'/resources/views/monev/index.blade.php');
    if (! str_contains($index, "@include('monev.output-redesign')")) throw new RuntimeException('Komponen Output Tim Kerja berbeda. Belum ada berkas yang diubah.');
    $changes = [];
    foreach ($files as $file) {
        $source = $root.'/paket-output-tim/'.$file;
        if (! is_file($source) || ! hash_equals($manifest['files'][$file], hash_file('sha256', $source))) throw new RuntimeException('Berkas paket tidak lengkap atau berubah: '.$file);
        $code = file_get_contents($source);
        if (str_ends_with($file, '.php') && ! str_ends_with($file, '.blade.php')) token_get_all($code, TOKEN_PARSE);
        $changes[$file] = $code;
    }
    $web = file_get_contents($root.'/routes/web.php');
    $pattern = <<<'REGEX'
~Route::get\(\s*(['"])/monev/output-tim-kerja\1\s*,\s*(\[[^\]\r\n]+\])~
REGEX;
    if (preg_match_all($pattern, $web, $matches, PREG_OFFSET_CAPTURE) !== 1) throw new RuntimeException('Rute Output Tim Kerja tidak tunggal atau berbeda. Belum ada berkas yang diubah.');
    $action = $matches[2][0][0];
    $normalized = str_replace('"', "'", preg_replace('/\s+/', '', $action));
    $allowed = [];
    foreach (['MonevController','SakiraOutputTimController'] as $class) {
        foreach ([$class, '\\App\\Http\\Controllers\\'.$class, 'App\\Http\\Controllers\\'.$class] as $qualified) $allowed[] = '['.$qualified."::class,'index']";
    }
    if (! in_array($normalized, $allowed, true)) throw new RuntimeException('Controller rute telah disesuaikan. Belum ada berkas yang diubah.');
    $web = substr_replace($web, "[\\App\\Http\\Controllers\\SakiraOutputTimController::class, 'index']", $matches[2][0][1], strlen($action));
    $include = "require __DIR__.'/sakira-output-tim.php';";
    if (substr_count($web, $include) > 1) throw new RuntimeException('Pemanggilan rute paket terduplikasi. Belum ada berkas yang diubah.');
    if (! str_contains($web, $include)) {
        $web = preg_replace('/\?>\s*\z/', '', rtrim($web));
        $web .= "\n\n// SAKIRA OUTPUT TIM — rute admin\n".$include."\n";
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
    if (! $changes) { echo "Pembaruan sudah terpasang. Tidak ada perubahan tambahan.\n"; exit(0); }
    $backup = 'storage/app/sakira-output-tim-backups/'.date('Ymd-His').'-'.bin2hex(random_bytes(3));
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
    echo "Output Tim Kerja diperbarui.\nCadangan: ".$backup."\nLanjutkan: php artisan optimize:clear\nMuat ulang halaman dengan Ctrl+F5.\n";
} catch (Throwable $error) {
    foreach (array_reverse($written) as $file) {
        if ($original[$file] === null) @unlink($root.'/'.$file);
        else @file_put_contents($root.'/'.$file, $original[$file], LOCK_EX);
    }
    fwrite(STDERR, "Pemasangan dihentikan: ".$error->getMessage()."\n");
    exit(1);
}
