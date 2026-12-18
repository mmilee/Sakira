<?php
namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

final class SakiraIkkKumulatif
{
    private const SOURCE_ID = '1QFZN_ebMpXrKsAJxI39g4Bn72AWhfJEB';
    private const TAB = 'dbase 2 monev IKK';
    private const CATEGORIES = ['Alat Angkut','Orang','Barang','Lingkungan'];
    private const WILKER = [
        'Pelabuhan Induk – Pelabuhan Trisakti Banjarmasin',
        'Wilayah Kerja Bandara Syamsudin Noor',
        'Wilayah Kerja Kotabaru',
        'Wilayah Kerja Batulicin',
        'Wilayah Kerja Satui',
        'Wilayah Kerja Kintap',
        'Wilayah Kerja Sei Puting',
    ];

    public function settings(int $year, int $semester): array
    {
        $base = [
            'id' => self::SOURCE_ID,
            'tab' => self::TAB,
            'categories' => [],
        ];
        // Default row numbers are intentionally blank: admins must confirm/edit each brown summary row.
        foreach (self::CATEGORIES as $name) {
            $regions = [];
            foreach (self::WILKER as $region) {
                $regions[] = ['name'=>$region, 'row'=>'', 'value_col'=>'Y'];
            }
            $base['categories'][] = ['name'=>$name, 'regions'=>$regions];
        }

        if (Schema::hasTable('ikk_kumulatif_sources')) {
            $stored = DB::table('ikk_kumulatif_sources')->where('year',$year)->where('semester',$semester)->first();
            if ($stored) {
                $saved = json_decode($stored->settings, true);
                if (is_array($saved)) {
                    $base['id'] = $saved['id'] ?? $base['id'];
                    $base['tab'] = $saved['tab'] ?? $base['tab'];
                    foreach (self::CATEGORIES as $ci=>$name) {
                        $savedRegions = $saved['categories'][$ci]['regions'] ?? [];
                        foreach (self::WILKER as $ri=>$region) {
                            if (isset($savedRegions[$ri]) && is_array($savedRegions[$ri])) {
                                $base['categories'][$ci]['regions'][$ri]['row'] = $savedRegions[$ri]['row'] ?? '';
                                $base['categories'][$ci]['regions'][$ri]['value_col'] = strtoupper($savedRegions[$ri]['value_col'] ?? 'Y');
                            }
                        }
                    }
                }
            }
        }
        return $base;
    }

    public function get(int $year, int $semester): array
    {
        $settings = $this->settings($year,$semester);
        $empty = ['year'=>$year,'semester'=>$semester,'items'=>[],'error'=>null,'url'=>''];
        $id = (string)$settings['id'];
        $tab = trim((string)$settings['tab']);
        if (!preg_match('/\A[A-Za-z0-9_-]{10,100}\z/D',$id) || $tab === '') {
            return array_merge($empty,['error'=>'Sumber spreadsheet atau nama tab belum diatur.']);
        }
        $empty['url'] = 'https://docs.google.com/spreadsheets/d/'.$id.'/edit';
        $key = 'sakira-ikk-7wilker-y-v1-'.hash('sha256',json_encode([$year,$semester,$settings]));
        try {
            return Cache::remember($key,now()->addSeconds(30),function() use($settings,$empty,$id,$tab) {
                $maxRow = 1;
                foreach ($settings['categories'] as $category) {
                    foreach ($category['regions'] as $region) {
                        $maxRow = max($maxRow,(int)($region['row'] ?: 1));
                    }
                }
                $xlsx = false;
                try { $xlsx = app(SakiraIkkXlsx::class)->isXlsx($id); } catch (\Throwable $ignored) {}
                if ($xlsx) {
                    $sheet = app(SakiraIkkXlsx::class)->read($id,$tab);
                } else {
                    $client = app(SakiraSheetsClient::class);
                    $tabs = $client->tabs($id);
                    $found = false;
                    foreach ($tabs as $candidate) {
                        if (mb_strtolower(trim((string)$candidate['title'])) === mb_strtolower($tab)) { $found=true; break; }
                    }
                    if (!$found) throw new \RuntimeException('Tab "'.$tab.'" tidak ditemukan. Periksa nama tab sumber.');
                    $sheet = $client->read(["'".str_replace("'","''",$tab)."'!A1:AZ".$maxRow],'UNFORMATTED_VALUE',$id)[0] ?? [];
                }

                $items = [];
                foreach (self::CATEGORIES as $ci=>$name) {
                    $values = [];
                    $regionErrors = [];
                    $rows = [];
                    foreach (self::WILKER as $ri=>$regionName) {
                        $map = $settings['categories'][$ci]['regions'][$ri] ?? [];
                        $row = (int)($map['row'] ?? 0);
                        $col = strtoupper(trim((string)($map['value_col'] ?? 'Y')));
                        $rows[] = $row;
                        if ($row < 1 || !preg_match('/\A[A-Z]{1,3}\z/D',$col)) {
                            $values[] = null;
                            $regionErrors[] = $regionName.': nomor baris belum diatur.';
                            continue;
                        }
                        $cells = $sheet[$row-1] ?? [];
                        $value = SakiraSummaryMath::number($cells[SakiraSummaryMath::column($col)] ?? null);
                        $values[] = $value;
                        if ($value === null) $regionErrors[] = $regionName.': tidak ada angka pada '.$col.$row.'.';
                    }
                    $valid = array_values(array_filter($values,static fn($v)=>$v !== null));
                    $items[] = [
                        'name'=>$name,
                        'values'=>$values,
                        'total'=>count($valid) ? array_sum($valid) : null,
                        'error'=>count($valid) === 7 ? null : (count($valid) ? 'Sebagian wilayah belum memiliki nilai. Periksa baris dan kolom nilai.' : 'Belum ada nilai. Atur tujuh baris ringkasan wilayah pada pemetaan.'),
                        'region_errors'=>$regionErrors,
                        'rows'=>$rows,
                    ];
                }
                return array_merge($empty,[
                    'items'=>$items,
                    'source_label'=>'Sumber: '.$tab.' · nilai tahunan kolom Y',
                    'tab'=>$tab,
                    'regions'=>self::WILKER,
                    'updated'=>now('Asia/Makassar')->format('d/m/Y H:i'),
                ]);
            });
        } catch (\Throwable $e) {
            $message = $e->getMessage();
            $empty['error'] = str_contains($message,'HTTP 403')
                ? 'Akses Google ditolak (403). Pastikan file dibagikan kepada akun layanan SaKiRa.'
                : (str_contains($message,'HTTP 404')
                    ? 'File sumber tidak ditemukan (404). Periksa tautan dan izin akses.'
                    : (str_contains($message,'Tab "')
                        ? $message
                        : 'Pembacaan data gagal. Periksa koneksi Google, nama tab, dan akses akun layanan SaKiRa.'));
            return $empty;
        }
    }
}
