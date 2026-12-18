<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class SetSakiraAdminEmail extends Command
{
    protected $signature = 'sakira:email-admin';
    protected $description = 'Mengganti email login admin yang sudah ada melalui terminal pengelola proyek';

    public function handle(): int
    {
        if (! Schema::hasColumn('users', 'is_admin')) {
            $this->error('Konfigurasi admin belum tersedia. Tidak ada data yang diubah.');
            return self::FAILURE;
        }
        $admins = DB::table('users')->where('is_admin', true)->orderBy('name')->orderBy('id')->get(['id', 'name', 'email']);
        if ($admins->isEmpty()) {
            $this->error('Belum ada pengguna berstatus admin. Perintah ini tidak membuat pengguna atau menaikkan hak akses.');
            return self::FAILURE;
        }
        $labels = $admins->map(static fn ($user): string => $user->name.' ('.$user->email.')')->all();
        $selected = $this->choice('Pilih admin yang emailnya akan diganti (ketik nomornya)', $labels, 0);
        $index = array_search($selected, $labels, true);
        if ($index === false) return self::FAILURE;
        $admin = $admins[$index];
        $email = Str::lower(trim((string) $this->ask('Email baru yang aktif dan dapat Anda akses')));
        if (Validator::make(['email' => $email], ['email' => ['required', 'string', 'email:rfc', 'max:254']])->fails()) {
            $this->error('Alamat email belum valid. Tidak ada data yang diubah.');
            return self::FAILURE;
        }
        $confirmation = Str::lower(trim((string) $this->ask('Ketik ulang email baru')));
        if ($email !== $confirmation) {
            $this->error('Pengulangan email berbeda. Tidak ada data yang diubah.');
            return self::FAILURE;
        }
        $hasVerifiedAt = Schema::hasColumn('users', 'email_verified_at');
        $hasRememberToken = Schema::hasColumn('users', 'remember_token');
        $hasUpdatedAt = Schema::hasColumn('users', 'updated_at');
        $broker = config('auth.defaults.passwords', 'users');
        $tokenTable = config('auth.passwords.'.$broker.'.table', 'password_reset_tokens');
        $clearTokens = is_string($tokenTable) && Schema::hasTable($tokenTable) && Schema::hasColumn($tokenTable, 'email');

        try {
            $result = DB::transaction(function () use ($admin, $email, $hasVerifiedAt, $hasRememberToken, $hasUpdatedAt, $clearTokens, $tokenTable): string {
                $latest = DB::table('users')->where('id', $admin->id)->lockForUpdate()->first();
                if (! $latest || ! (bool) $latest->is_admin || $latest->email !== $admin->email) return 'changed';
                if (DB::table('users')->where('id', '<>', $admin->id)->whereRaw('LOWER(email) = ?', [$email])->exists()) return 'taken';
                if ($latest->email === $email) return 'same';
                $changes = ['email' => $email];
                if ($hasVerifiedAt) $changes['email_verified_at'] = null;
                if ($hasRememberToken) $changes['remember_token'] = Str::random(60);
                if ($hasUpdatedAt) $changes['updated_at'] = now();
                DB::table('users')->where('id', $admin->id)->update($changes);
                if ($clearTokens) DB::table($tokenTable)->whereIn(DB::raw('LOWER(email)'), [Str::lower($admin->email), $email])->delete();
                return 'ok';
            });
        } catch (QueryException $e) {
            $this->error('Email belum berhasil disimpan. Periksa koneksi database dan pastikan alamat belum dipakai.');
            return self::FAILURE;
        }
        if ($result === 'changed') {
            $this->error('Data atau status admin berubah selama proses. Ulangi pemilihan admin.');
            return self::FAILURE;
        }
        if ($result === 'taken') {
            $this->error('Email sudah dipakai pengguna lain. Tidak ada perubahan.');
            return self::FAILURE;
        }
        $this->info($result === 'same' ? 'Email tersebut sudah digunakan admin ini.' : 'Email login admin berhasil diperbarui.');
        $this->line('Masuk menggunakan email tersebut dan kata sandi SaKiRa yang sama.');
        $this->line('Perintah ini tidak memverifikasi kotak masuk. Pengiriman email Lupa kata sandi perlu konfigurasi pengirim yang berfungsi.');
        return self::SUCCESS;
    }
}
