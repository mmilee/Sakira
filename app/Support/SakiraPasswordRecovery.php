<?php

namespace App\Support;

use App\Mail\SakiraPasswordResetMail;
use App\Models\User;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Auth\Passwords\PasswordBroker;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

final class SakiraPasswordRecovery
{
    public const MINUTES = 30;
    public const MESSAGE = 'Jika email tersebut terdaftar sebagai admin, Anda akan menerima tautan reset kata sandi. Periksa kotak masuk dan folder Spam.';

    public function tokenConfig(): array
    {
        $default = config('auth.defaults.passwords', 'users');
        return [
            'driver' => 'database',
            'provider' => config('auth.guards.web.provider', 'users'),
            'connection' => config('auth.passwords.'.$default.'.connection'),
            'table' => config('auth.passwords.'.$default.'.table', 'password_reset_tokens'),
            'expire' => self::MINUTES,
            'throttle' => 60,
        ];
    }

    public function broker(): PasswordBroker
    {
        config(['auth.passwords.sakira_admin_recovery' => $this->tokenConfig()]);
        return Password::broker('sakira_admin_recovery');
    }

    public function baseUrl(): ?string
    {
        $base = rtrim((string) config('sakira-recovery.base_url', config('app.url')), '/');
        $parts = parse_url($base);
        if (! is_array($parts) || empty($parts['host']) || isset($parts['user']) || isset($parts['pass']) || isset($parts['query']) || isset($parts['fragment'])) return null;
        $host = strtolower($parts['host']);
        if ($host === '0.0.0.0' || $host === '[::]') return null;
        if (($parts['scheme'] ?? '') === 'https') return $base;
        $local = in_array($host, ['localhost', '127.0.0.1', '[::1]'], true);
        if (($parts['scheme'] ?? '') === 'http' && $local && config('sakira-recovery.allow_local_http', false)) return $base;
        return null;
    }

    /** @return list<string> */
    public function problems(): array
    {
        $problems = [];
        if (! $this->baseUrl()) $problems[] = 'Atur SAKIRA_RECOVERY_URL ke alamat HTTPS aplikasi. Untuk uji di laptop sendiri, gunakan localhost dan SAKIRA_RECOVERY_ALLOW_LOCAL_HTTP=true.';
        if (config('mail.default') !== 'smtp' || config('mail.mailers.smtp.transport') !== 'smtp') $problems[] = 'Atur MAIL_MAILER=smtp. Transport log/array tidak mengirim ke kotak masuk.';
        if (config('mail.mailers.smtp.url')) $problems[] = 'Untuk konfigurasi paket ini, kosongkan MAIL_URL dan isi pengaturan SMTP secara terpisah.';
        foreach (['host', 'username', 'password'] as $key) if (! is_string(config('mail.mailers.smtp.'.$key)) || trim(config('mail.mailers.smtp.'.$key)) === '') $problems[] = 'Pengaturan SMTP '.$key.' belum diisi.';
        if (! in_array((int) config('mail.mailers.smtp.port'), [465, 587], true)) $problems[] = 'Gunakan port SMTP TLS 465 atau 587.';
        if (! filter_var(config('mail.from.address'), FILTER_VALIDATE_EMAIL)) $problems[] = 'MAIL_FROM_ADDRESS belum berupa email yang valid.';
        if (! Schema::hasColumn('users', 'is_admin')) $problems[] = 'Kolom status admin belum tersedia.';
        $config = $this->tokenConfig();
        $schema = Schema::connection($config['connection']);
        if (! $schema->hasTable($config['table']) || ! $schema->hasColumns($config['table'], ['email', 'token', 'created_at'])) $problems[] = 'Tabel token reset belum lengkap. Jalankan migrasi reset sandi pada panduan.';
        return $problems;
    }

    private function admin(string $email): ?User
    {
        $users = User::query()->where('is_admin', true)->whereRaw('LOWER(email) = ?', [Str::lower(trim($email))])->limit(2)->get();
        return $users->count() === 1 ? $users->first() : null;
    }

    public function resetUrl(User $user, string $token): string
    {
        $base = $this->baseUrl();
        if (! $base) throw new \RuntimeException('Alamat pemulihan belum siap.');
        $route = app('router')->getRoutes()->getByName('password.reset');
        if (! $route || ! str_contains($route->uri(), '{token}')) throw new \RuntimeException('Rute pemulihan belum siap.');
        $path = str_replace('{token}', rawurlencode($token), $route->uri());
        return $base.'/'.ltrim($path, '/').'?'.http_build_query(['email' => $user->email], '', '&', PHP_QUERY_RFC3986);
    }

    // Dipanggil sesudah respons browser dikirim, tanpa worker antrean tambahan.
    public function send(string $email): void
    {
        $user = null;
        try {
            if ($this->problems()) return;
            $user = $this->admin($email);
            if (! $user) return;
            $this->broker()->sendResetLink(['id' => $user->id, 'email' => $user->email, 'is_admin' => true], function (User $admin, string $token): void {
                $smtp = config('mail.mailers.smtp');
                $smtp['timeout'] = 15;
                $smtp['auto_tls'] = true;
                $smtp['require_tls'] = true;
                config(['mail.mailers.sakira_recovery_smtp' => $smtp]);
                Mail::mailer('sakira_recovery_smtp')->to($admin->email)->send(new SakiraPasswordResetMail($this->resetUrl($admin, $token)));
            });
        } catch (\Throwable $e) {
            // Jangan mencatat token, URL reset, alamat penerima, atau kredensial SMTP.
            if ($user) {
                try { $this->broker()->deleteToken($user); }
                catch (\Throwable) { /* Kesalahan dibatasi pada catatan jenis di bawah. */ }
            }
            Log::warning('SaKiRa: pengiriman reset sandi gagal.', ['jenis' => $e::class]);
        }
    }

    public function reset(array $validated): bool
    {
        $user = $this->admin($validated['email']);
        if (! $user) return false;
        $config = $this->tokenConfig();
        $status = DB::connection($config['connection'])->transaction(function () use ($config, $user, $validated): string {
            DB::connection($config['connection'])->table($config['table'])->where('email', $user->email)->lockForUpdate()->first();
            return $this->broker()->reset([
                'id' => $user->id, 'email' => $user->email, 'is_admin' => true,
                'token' => $validated['token'], 'password' => $validated['password'],
            ], function (User $admin, string $password): void {
                $latest = User::query()->whereKey($admin->id)->lockForUpdate()->first();
                if (! $latest || ! $latest->is_admin || $latest->email !== $admin->email) throw new \RuntimeException('Status akun berubah.');
                $latest->forceFill(['password' => Hash::make($password), 'remember_token' => Str::random(60)])->save();
                event(new PasswordReset($latest));
            });
        });
        if ($status !== Password::PASSWORD_RESET) return false;
        if (config('session.driver') === 'database') {
            $connection = config('session.connection');
            $table = config('session.table', 'sessions');
            try {
                if (Schema::connection($connection)->hasTable($table) && Schema::connection($connection)->hasColumn($table, 'user_id')) DB::connection($connection)->table($table)->where('user_id', $user->id)->delete();
            } catch (\Throwable $e) {
                Log::warning('SaKiRa: pembersihan sesi database gagal; pemeriksaan hash sesi tetap aktif.', ['jenis' => $e::class]);
            }
        }
        return true;
    }
}
