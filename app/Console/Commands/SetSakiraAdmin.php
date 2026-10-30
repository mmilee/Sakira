<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;

class SetSakiraAdmin extends Command
{
    protected $signature = 'sakira:admin {email : Email akun yang sudah terdaftar} {--revoke : Ubah kembali menjadi Pelihat}';

    protected $description = 'Tetapkan atau cabut akses admin untuk akun SaKiRa';

    public function handle(): int
    {
        $user = User::query()->where('email', strtolower(trim($this->argument('email'))))->first();

        if (! $user) {
            $this->error('Akun belum ditemukan. Daftarkan akun tersebut terlebih dahulu.');

            return self::FAILURE;
        }

        $user->is_admin = ! $this->option('revoke');
        $user->save();
        $this->info('Akses '.$user->email.' sekarang: '.($user->is_admin ? 'Admin' : 'Pelihat').'.');

        return self::SUCCESS;
    }
}
