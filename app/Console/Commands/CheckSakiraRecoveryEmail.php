<?php

namespace App\Console\Commands;

use App\Support\SakiraPasswordRecovery;
use Illuminate\Console\Command;

class CheckSakiraRecoveryEmail extends Command
{
    protected $signature = 'sakira:cek-reset-email';
    protected $description = 'Memeriksa kesiapan konfigurasi reset email tanpa mengirim pesan atau menampilkan rahasia';

    public function handle(SakiraPasswordRecovery $recovery): int
    {
        $problems = $recovery->problems();
        foreach ($problems as $problem) $this->error($problem);
        if ($problems) return self::FAILURE;
        $this->info('Konfigurasi reset email lengkap. Tautan berlaku 30 menit dan hanya sekali pakai.');
        $this->line('Ini pemeriksaan konfigurasi, belum membuktikan SMTP menerima atau mengantarkan email.');
        $this->line('Uji pengiriman dari halaman Lupa kata sandi dan periksa kotak masuk/Spam.');
        return self::SUCCESS;
    }
}
