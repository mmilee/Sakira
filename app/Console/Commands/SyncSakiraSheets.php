<?php
namespace App\Console\Commands;
use App\Services\SakiraMonthlySync;
use App\Services\SakiraSheetsClient;
use App\Services\SakiraMonthlyMapper;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Cache;
final class SyncSakiraSheets extends Command
{
    protected $signature='sakira:sync-sheets';
    protected $description='Baca data Google Sheets per semester ke SaKiRa';
    public function handle(SakiraMonthlySync $sync,SakiraSheetsClient $client,SakiraMonthlyMapper $mapper): int {
        try { $count=$sync->sync($client,$mapper); $this->info($count.' catatan pemantauan disinkronkan.');return self::SUCCESS; }
        catch(\Throwable $error){
            // Do not expose secrets or third-party response bodies in the user interface.
            $message=$error instanceof \RuntimeException ? $error->getMessage() : 'Sinkronisasi gagal. Data lama tetap tersedia; periksa konfigurasi dan jaringan.';
            Cache::put('sakira-monthly-last-error',$message,now()->addDay()); $this->error($message);return self::FAILURE;
        }
    }
}
