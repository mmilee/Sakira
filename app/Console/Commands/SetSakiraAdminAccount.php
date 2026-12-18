<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class SetSakiraAdminAccount extends Command
{
    protected $signature = 'sakira:akun-admin {email? : Email admin yang sudah terdaftar} {akun? : Nama tampilan profil admin}';
    protected $description = 'Mengatur nama tampilan profil admin yang sudah ada, tanpa mengubah email login atau hak akses';

    public function handle(): int
    {
        if (! Schema::hasTable('sakira_admin_accounts') || ! Schema::hasColumn('users', 'is_admin')) {
            $this->error('Jalankan migrasi nama akun terlebih dahulu. Kolom is_admin juga harus sudah tersedia.');
            return self::FAILURE;
        }
        $email = $this->argument('email');
        if ($email) {
            $email = strtolower(trim((string) $email));
            if (! filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $this->error('Argumen pertama harus email admin yang sudah terdaftar. Jalankan tanpa argumen untuk memilih dari daftar admin.');
                return self::FAILURE;
            }
            $matches = DB::table('users')->where('is_admin', true)->whereRaw('LOWER(email) = ?', [$email])->limit(2)->get(['id']);
            if ($matches->count() !== 1) {
                $this->error('Email tersebut belum cocok dengan satu akun admin yang terdaftar.');
                $this->line('Jalankan php artisan sakira:akun-admin tanpa argumen untuk melihat pilihan admin.');
                return self::FAILURE;
            }
            $adminId = $matches->first()->id;
        } else {
            $admins = DB::table('users')->where('is_admin', true)->orderBy('name')->orderBy('id')->get(['id', 'name', 'email']);
            if ($admins->isEmpty()) {
                $this->error('Belum ada pengguna berstatus admin di database proyek ini.');
                $this->line('Tidak ada hak akses yang diubah. Periksa akun dan database proyek yang sedang dipakai.');
                return self::FAILURE;
            }
            $labels = $admins->map(static fn ($user): string => $user->name.' ('.$user->email.')')->all();
            $selected = $this->choice('Pilih admin yang sudah terdaftar (ketik nomornya)', $labels, 0);
            $index = array_search($selected, $labels, true);
            if ($index === false) return self::FAILURE;
            $adminId = $admins[$index]->id;
        }
        $account = strtolower(trim((string) ($this->argument('akun') ?: $this->ask('Nama tampilan profil, contoh bkk1banjarmasin'))));
        if (! preg_match('/\A[a-z0-9][a-z0-9._-]{2,63}\z/D', $account)) {
            $this->error('Nama akun terdiri dari 3–64 karakter: huruf kecil, angka, titik, garis bawah, atau tanda hubung.');
            return self::FAILURE;
        }
        try {
            $result = DB::transaction(function () use ($adminId, $account): string {
                $user = DB::table('users')->where('id', $adminId)->lockForUpdate()->first();
                if (! $user || ! (bool) $user->is_admin) return 'not-admin';
                $table = DB::table('sakira_admin_accounts');
                if ((clone $table)->where('account', $account)->where('user_id', '<>', $user->id)->exists()) return 'taken';
                $existing = (clone $table)->where('user_id', $user->id)->first();
                $now = now();
                $table->updateOrInsert(['user_id' => $user->id], [
                    'account' => $account,
                    'created_at' => $existing?->created_at ?? $now,
                    'updated_at' => $now,
                ]);
                return 'ok';
            });
        } catch (QueryException $e) {
            $this->error('Nama akun belum berhasil disimpan. Pastikan nama tersebut belum dipakai dan tabel tersedia.');
            return self::FAILURE;
        }
        if ($result === 'not-admin') {
            $this->error('Akun admin terdaftar tidak ditemukan. Perintah ini tidak membuat pengguna atau menaikkan hak akses.');
            return self::FAILURE;
        }
        if ($result === 'taken') {
            $this->error('Nama akun sudah digunakan oleh admin lain. Pilih nama lain.');
            return self::FAILURE;
        }
        $this->info('Nama akun '.$account.' siap digunakan. Login menggunakan email admin dan kata sandi yang sama.');
        return self::SUCCESS;
    }
}
