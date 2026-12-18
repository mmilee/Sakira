<?php
declare(strict_types=1);

if (PHP_SAPI !== 'cli') { http_response_code(403); exit('Jalankan dari terminal proyek.'); }
function failInstall(string $message): never { fwrite(STDERR, "Pemasangan dihentikan: {$message}\n"); exit(1); }
$root = __DIR__;
$payload = $root . '/paket-login-admin';
foreach (['artisan', 'bootstrap/providers.php', 'routes/auth.php', 'app/Http/Controllers/Auth/AuthenticatedSessionController.php', 'app/Http/Requests/Auth/LoginRequest.php', 'resources/views/auth/login.blade.php', 'resources/views/layouts/navigation.blade.php'] as $required) {
    if (!is_file($root . '/' . $required)) failInstall('Letakkan seluruh isi ZIP di folder SaKiRa yang berisi artisan. Struktur proyek belum cocok.');
}
$manifest = json_decode((string) @file_get_contents($payload . '/manifest.json'), true);
if (!is_array($manifest) || ($manifest['version'] ?? '') !== '20261101-admin-9' || !is_array($manifest['files'] ?? null)) failInstall('Folder paket-login-admin belum lengkap. Salin seluruh isi ZIP.');
$expected = [
    'app/Http/Requests/Auth/LoginRequest.php',
    'app/Console/Commands/SetSakiraAdminAccount.php',
    'app/Console/Commands/SetSakiraAdminPassword.php',
    'app/Console/Commands/SetSakiraAdminEmail.php',
    'app/Console/Commands/CheckSakiraRecoveryEmail.php',
    'app/Http/Controllers/Auth/PasswordResetLinkController.php',
    'app/Http/Controllers/Auth/NewPasswordController.php',
    'app/Mail/SakiraPasswordResetMail.php',
    'app/Providers/SakiraRecoveryServiceProvider.php',
    'app/Support/SakiraPasswordRecovery.php',
    'config/sakira-recovery.php',
    'app/Http/Controllers/Auth/SakiraAdminPasswordController.php',
    'app/Support/SakiraAdminProfile.php',
    'routes/sakira-admin-password.php',
    'resources/views/auth/sakira-admin-password.blade.php',
    'resources/views/auth/sakira-admin-intro.blade.php',
    'resources/views/auth/forgot-password.blade.php',
    'resources/views/auth/reset-password.blade.php',
    'resources/views/emails/sakira-password-reset.blade.php',
    'resources/views/emails/sakira-password-reset-text.blade.php',
    'database/migrations/2026_11_01_090000_create_sakira_admin_accounts_table.php',
    'database/migrations/2026_11_01_140000_ensure_sakira_password_reset_tokens_table.php',
    'resources/views/auth/login.blade.php',
    'resources/views/auth/sakira-admin-icon.blade.php',
    'public/css/sakira-login-admin.css',
    'public/css/sakira-admin-profile.css',
    'public/js/sakira-login-admin.js',
    'public/images/sakira-login-office.jpg',
    'public/images/sakira-login-flower.png',
    'public/images/sakira-login-mark.png',
];
$actual = array_keys($manifest['files']); $sortedExpected = $expected;
sort($actual); sort($sortedExpected);
if ($actual !== $sortedExpected) failInstall('Daftar berkas paket tidak cocok. Ekstrak ZIP terbaru.');
$changes = [];
foreach ($expected as $relative) {
    $source = $payload . '/' . $relative;
    if (!is_file($source) || !hash_equals((string) $manifest['files'][$relative], (string) hash_file('sha256', $source))) failInstall('Berkas paket tidak lengkap atau berbeda versi: ' . $relative);
    $contents = file_get_contents($source);
    if ($contents === false) failInstall('Berkas paket tidak dapat dibaca.');
    $destination = $root . '/' . $relative;
    $before = is_file($destination) ? file_get_contents($destination) : null;
    if ($before === false) failInstall('Berkas proyek tidak dapat dibaca: ' . $relative);
    if ($before !== $contents) $changes[$relative] = ['before' => $before, 'after' => $contents];
}
$controller = (string) file_get_contents($root . '/app/Http/Controllers/Auth/AuthenticatedSessionController.php');
if (!str_contains($controller, 'App\\Http\\Requests\\Auth\\LoginRequest') || !str_contains($controller, 'authenticate(')) failInstall('Alur login proyek berbeda. Tidak ada berkas yang diubah.');

// Hanya hapus deklarasi pendaftaran standar; jangan mengganti seluruh routes/auth.php.
$routes = file_get_contents($root . '/routes/auth.php');
if ($routes === false) failInstall('routes/auth.php tidak dapat dibaca.');
$registerPattern = '~^[\t ]*Route::(?:get|post)\(\s*([\'"])/?register\1\s*,\s*\[RegisteredUserController::class,\s*([\'"])(?:create|store)\2\]\s*\)\s*(?:->name\(\s*([\'"])register\3\s*\))?\s*;[\t ]*\r?\n?~m';
$newRoutes = preg_replace($registerPattern, '', $routes);
if ($newRoutes === null) failInstall('Deklarasi rute tidak dapat diperiksa.');
$activeRoutes = '';
foreach (token_get_all($newRoutes) as $token) {
    $activeRoutes .= is_array($token) ? (in_array($token[0], [T_COMMENT, T_DOC_COMMENT], true) ? '' : $token[1]) : $token;
}
if (preg_match('~Route::(?:get|post|any|match|view)\s*\([^;]*[\'"]/??register[\'"]~s', $activeRoutes)) failInstall('Ada rute pendaftaran khusus yang belum dapat disesuaikan otomatis. Tidak ada berkas yang diubah.');
foreach (['forgot-password' => 'PasswordResetLinkController::class', 'reset-password' => 'NewPasswordController::class'] as $uri => $expectedController) {
    $routeCount = 0;
    $newRoutes = preg_replace_callback('~Route::post\(\s*([\'"])'.preg_quote($uri, '~').'\1\s*,[^;]+;~s', static function (array $match) use ($expectedController, &$routeCount): string {
        if (!str_contains($match[0], $expectedController)) failInstall('Alur pemulihan proyek berbeda. Tidak ada berkas yang diubah.');
        $routeCount++;
        return str_contains($match[0], 'throttle:6,1') ? $match[0] : substr($match[0], 0, -1)."->middleware('throttle:6,1');";
    }, $newRoutes);
    if ($newRoutes === null || $routeCount !== 1) failInstall('Rute pemulihan standar belum ditemukan. Tidak ada berkas yang diubah.');
}
$passwordRoutes = "require __DIR__.'/sakira-admin-password.php';";
if (!str_contains($newRoutes, $passwordRoutes)) {
    if (str_contains($newRoutes, 'sakira-admin-password.php')) failInstall('Pemuatan rute sandi berbeda dari paket ini. Tidak ada berkas yang diubah.');
    if (str_contains($newRoutes, '?>')) failInstall('Penutup PHP pada routes/auth.php perlu diperiksa terlebih dahulu. Tidak ada berkas yang diubah.');
    $newRoutes = rtrim($newRoutes) . "\n\n// SaKiRa: pengaturan kata sandi admin melalui browser.\n" . $passwordRoutes . "\n";
}
if ($newRoutes !== $routes) $changes['routes/auth.php'] = ['before' => $routes, 'after' => $newRoutes];

$providersPath = 'bootstrap/providers.php';
$providers = file_get_contents($root.'/'.$providersPath);
if ($providers === false) failInstall('Daftar penyedia aplikasi tidak dapat dibaca.');
$recoveryProvider = '\\App\\Providers\\SakiraRecoveryServiceProvider::class';
if (!str_contains($providers, $recoveryProvider)) {
    $providerCount = 0;
    $updatedProviders = preg_replace_callback('~\](\s*;\s*)\z~', static fn (array $match): string => '    '.$recoveryProvider.",\n]".$match[1], $providers, 1, $providerCount);
    if ($updatedProviders === null || $providerCount !== 1) failInstall('Struktur daftar penyedia aplikasi berbeda. Tidak ada berkas yang diubah.');
    $changes[$providersPath] = ['before' => $providers, 'after' => $updatedProviders];
}

// Sesuaikan hanya identitas pada menu akun; pertahankan navigasi dan aksi lain.
$navigationPath = 'resources/views/layouts/navigation.blade.php';
$navigation = file_get_contents($root . '/' . $navigationPath);
if ($navigation === false) failInstall('Berkas navigasi tidak dapat dibaca.');
$profileStart = '{{-- SAKIRA-ADMIN-PROFILE:START --}}';
$profileEnd = '{{-- SAKIRA-ADMIN-PROFILE:END --}}';
if (str_contains($navigation, $profileStart) || str_contains($navigation, $profileEnd)) {
    if (substr_count($navigation, $profileStart) !== 1 || substr_count($navigation, $profileEnd) !== 1 || strpos($navigation, $profileStart) > strpos($navigation, $profileEnd)) failInstall('Penanda profil tidak lengkap. Tidak ada berkas yang diubah.');
    $updatedNavigation = str_replace("asset('css/sakira-admin-profile.css') }}?v=20261101-profile-1", "asset('css/sakira-admin-profile.css') }}?v=20261101-profile-2", $navigation);
    if ($updatedNavigation !== $navigation) $changes[$navigationPath] = ['before' => $navigation, 'after' => $updatedNavigation];
} else {
    $pattern = '~<details\b[^>]*class\s*=\s*([\'"])[^\'"]*\bsidebar-account-menu\b[^\'"]*\1[^>]*>.*?</details>~s';
    if (preg_match_all($pattern, $navigation, $matches, PREG_OFFSET_CAPTURE) !== 1) failInstall('Bagian profil pada navigasi berbeda. Tidak ada berkas yang diubah.');
    [$accountBlock, $accountOffset] = $matches[0][0];
    if (substr_count($accountBlock, 'auth()->user()->name') < 2 || !str_contains($accountBlock, 'auth()->user()->email')) failInstall('Sumber identitas profil berbeda. Tidak ada berkas yang diubah.');
    $updatedBlock = str_replace(['auth()->user()->name', 'auth()->user()->email'], ["\$sakiraProfile['name']", "\$sakiraProfile['detail']"], $accountBlock);
    $passwordLink = <<<'BLADE'
@if (auth()->user()->is_admin && \Illuminate\Support\Facades\Route::has('sakira.password.edit'))
<a class="sakira-profile-password" href="{{ route('sakira.password.edit') }}"><svg viewBox="0 0 24 24" aria-hidden="true"><rect x="5" y="10" width="14" height="11" rx="3"/><path d="M8 10V7a4 4 0 0 1 8 0v3M12 14v3"/></svg><span>Ubah kata sandi</span></a>
@endif
BLADE;
    $logoutMatches = 0;
    $updatedBlock = preg_replace_callback('~<form\b[^>]*>~s', static function (array $match) use ($passwordLink, &$logoutMatches): string {
        if (!preg_match('~route\(\s*([\'"])logout\1\s*\)~', $match[0])) return $match[0];
        $logoutMatches++;
        return $passwordLink . "\n" . $match[0];
    }, $updatedBlock);
    if ($updatedBlock === null || $logoutMatches !== 1) failInstall('Aksi keluar pada profil berbeda. Tidak ada berkas yang diubah.');
    $profileHeader = <<<'BLADE'
@php($sakiraProfile = \App\Support\SakiraAdminProfile::forUser(auth()->user()))
<link rel="stylesheet" href="{{ asset('css/sakira-admin-profile.css') }}?v=20261101-profile-2">
BLADE;
    $replacement = $profileStart . "\n" . $profileHeader . "\n" . $updatedBlock . "\n" . $profileEnd;
    $updatedNavigation = substr_replace($navigation, $replacement, $accountOffset, strlen($accountBlock));
    $changes[$navigationPath] = ['before' => $navigation, 'after' => $updatedNavigation];
}
if (!$changes) { echo "Paket login dan pemulihan sandi sudah terpasang. Ikuti PANDUAN-RESET-EMAIL.txt untuk konfigurasi dan uji pengirim.\n"; exit(0); }

$backup = $root . '/storage/app/sakira-login-backups/' . date('Ymd-His') . '-' . bin2hex(random_bytes(3));
if (!@mkdir($backup, 0775, true) && !is_dir($backup)) failInstall('Folder cadangan tidak dapat dibuat.');
$record = [];
foreach ($changes as $relative => $change) {
    $destinationDir = dirname($root . '/' . $relative);
    if (!is_dir($destinationDir) && !@mkdir($destinationDir, 0775, true)) failInstall('Folder tujuan tidak dapat dibuat: ' . $relative);
    if (!is_writable($destinationDir) || (is_file($root . '/' . $relative) && !is_writable($root . '/' . $relative))) failInstall('Berkas tujuan tidak dapat ditulis: ' . $relative);
    $record[$relative] = $change['before'] === null ? 'new' : 'replaced';
    if ($change['before'] !== null) {
        $backupFile = $backup . '/' . $relative;
        if (!is_dir(dirname($backupFile)) && !@mkdir(dirname($backupFile), 0775, true)) failInstall('Folder cadangan belum berhasil dibuat.');
        if (file_put_contents($backupFile, $change['before'], LOCK_EX) !== strlen($change['before'])) failInstall('Pembuatan cadangan gagal. Proyek belum diubah.');
    }
}
if (file_put_contents($backup . '/files.json', json_encode($record, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES), LOCK_EX) === false) failInstall('Catatan cadangan tidak dapat disimpan.');
$written = [];
foreach ($changes as $relative => $change) {
    $written[] = $relative;
    if (@file_put_contents($root . '/' . $relative, $change['after'], LOCK_EX) !== strlen($change['after'])) {
        foreach ($written as $rollback) {
            $before = $changes[$rollback]['before'];
            if ($before === null) @unlink($root . '/' . $rollback);
            else file_put_contents($root . '/' . $rollback, $before, LOCK_EX);
        }
        failInstall('Penulisan gagal. Berkas yang ditulis dikembalikan. Cadangan: ' . $backup);
    }
}
echo "Berhasil memasang alur reset sandi melalui email.\nCadangan: " . str_replace($root . '/', '', $backup) . "\n\nLanjutkan:\nphp artisan migrate --path=database/migrations/2026_11_01_140000_ensure_sakira_password_reset_tokens_table.php\nphp artisan optimize:clear\n\nIkuti PANDUAN-RESET-EMAIL.txt untuk mengisi pengirim SMTP secara lokal.\nSetelah konfigurasi disimpan, jalankan:\nphp artisan optimize:clear\nphp artisan sakira:cek-reset-email\n\nEmail login dan sandi yang sudah terdaftar tetap digunakan.\n";
