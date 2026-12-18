<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;

class SetSakiraAdminPassword extends Command
{
    protected $signature = 'sakira:sandi-admin {akun? : Nama akun profil admin yang sudah diatur}';
    protected $description = 'Mengganti kata sandi admin yang sudah ada dengan memeriksa kata sandi lama';

    public function handle(): int
    {
        if (! Schema::hasTable('sakira_admin_accounts') || ! Schema::hasColumn('users', 'is_admin')) {
            $this->error('Tabel nama akun belum tersedia. Selesaikan pemasangan login admin terlebih dahulu.');
            return self::FAILURE;
        }
        $account = strtolower(trim((string) ($this->argument('akun') ?: $this->ask('Nama akun profil admin yang sudah diatur'))));
        $user = DB::table('users')->join('sakira_admin_accounts', 'users.id', '=', 'sakira_admin_accounts.user_id')
            ->where('sakira_admin_accounts.account', $account)->where('users.is_admin', true)
            ->first(['users.id', 'users.password']);
        if (! $user) {
            $this->error('Nama akun admin belum ditemukan. Gunakan nama akun yang sudah diatur.');
            return self::FAILURE;
        }

        $this->line('Isian kata sandi disembunyikan. Ketik seperti biasa lalu tekan Enter.');
        try {
            $current = (string) $this->secret('Kata sandi admin saat ini', false);
            if (! Hash::check($current, $user->password)) {
                $this->error('Kata sandi saat ini tidak sesuai. Tidak ada perubahan.');
                return self::FAILURE;
            }
            $password = (string) $this->secret('Kata sandi baru (minimal 8 karakter)', false);
            $confirmation = (string) $this->secret('Ulangi kata sandi baru', false);
        } catch (\RuntimeException $e) {
            $this->error('Isian tersembunyi tidak dapat dibaca. Jalankan di terminal VS Code atau PowerShell yang interaktif.');
            return self::FAILURE;
        }

        $validator = Validator::make(['password' => $password, 'password_confirmation' => $confirmation], [
            'password' => ['required', 'string', 'min:8', 'max:1024', Password::defaults(), 'confirmed'],
        ]);
        if ($validator->fails()) {
            $this->error('Kata sandi baru belum memenuhi ketentuan atau pengulangannya berbeda. Gunakan minimal 8 karakter. Tidak ada perubahan.');
            return self::FAILURE;
        }
        if (config('hashing.driver') === 'bcrypt' && strlen($password) > 72) {
            $this->error('Kata sandi melebihi batas 72 byte untuk bcrypt. Gunakan kata sandi yang lebih pendek. Tidak ada perubahan.');
            return self::FAILURE;
        }
        if (Hash::check($password, $user->password)) {
            $this->error('Kata sandi baru masih sama dengan kata sandi lama. Tidak ada perubahan.');
            return self::FAILURE;
        }

        try {
            $hash = Hash::make($password);
            $hasToken = Schema::hasColumn('users', 'remember_token');
            $hasUpdatedAt = Schema::hasColumn('users', 'updated_at');
            $saved = DB::transaction(function () use ($user, $account, $hash, $hasToken, $hasUpdatedAt): bool {
                $latest = DB::table('users')->where('id', $user->id)->lockForUpdate()->first();
                if (! $latest || ! (bool) $latest->is_admin || ! hash_equals($user->password, $latest->password)) return false;
                if (! DB::table('sakira_admin_accounts')->where('user_id', $user->id)->where('account', $account)->exists()) return false;
                $changes = ['password' => $hash];
                if ($hasToken) $changes['remember_token'] = Str::random(60);
                if ($hasUpdatedAt) $changes['updated_at'] = now();
                return DB::table('users')->where('id', $user->id)->update($changes) === 1;
            });
        } catch (QueryException | \RuntimeException $e) {
            $this->error('Kata sandi belum berhasil disimpan. Periksa koneksi database dan konfigurasi hash proyek.');
            return self::FAILURE;
        }
        if (! $saved) {
            $this->error('Data akun berubah selama proses. Tidak ada perubahan dari perintah ini; ulangi langkahnya.');
            return self::FAILURE;
        }
        $this->info('Kata sandi berhasil diganti. Masuk menggunakan email admin dan kata sandi baru.');
        return self::SUCCESS;
    }
}
