<?php
namespace App\Services;

use Illuminate\Support\Facades\Cache;

final class SakiraIkkKumulatif
{
    private const SOURCES = [
        1 => ['id' => '1vtOuqkimqMbzLyF-AN8WwegSPCP6XFuwz65XDQjhsUI', 'gid' => 201476965, 'rows' => [11, 34, 71, 87]],
        2 => ['id' => '1QFZN_ebMpXrKsAJxI39g4Bn72AWhfJEB', 'gid' => 1310428358, 'rows' => [11, 30, 86, 109]],
    ];

    public function get(int $year, int $semester): array
    {
        $empty = ['year' => $year, 'semester' => $semester, 'items' => [], 'error' => null, 'url' => ''];
        // Semester II 2026: salinan angka baris biru Absolute dari gambar sumber pengguna.
        // Tidak mengubah pembacaan sumber Semester I.
        if ($year === 2026 && $semester === 2) {
            $rows = [
                'Alat Angkut' => [23786, 20526, 5202, 4544, 6657, 1564, 6412],
                'Orang' => [598628, 2202349, 121134, 202197, 98515, 21612, 65030],
                'Barang' => [651, 396, 279, 210, 457, 62, 149],
                'Lingkungan' => [291, 346, 127, 153, 82, 63, 45],
            ];
            $items = [];
            foreach ($rows as $name => $values) {
                $items[] = ['name' => $name, 'values' => $values, 'total' => array_sum($values), 'error' => null];
            }
            return array_merge($empty, [
                'items' => $items,
                'source_label' => 'Sumber: salinan deret biru Semester II 2026 (belum sinkron otomatis)',
                'url' => 'https://docs.google.com/spreadsheets/d/1QFZN_ebMpXrKsAJxI39g4Bn72AWhfJEB/edit?gid=1310428358#gid=1310428358',
            ]);
        }
        if ($year !== 2026 || !isset(self::SOURCES[$semester])) {
            $empty['error'] = 'Sumber Google Sheets untuk tahun ini belum diatur.';
            return $empty;
        }
        $source = self::SOURCES[$semester];
        $custom = config('sakira_ikk_kumulatif.semester_'.$semester, []);
        if (is_array($custom) && !empty($custom['id']) && isset($custom['gid'])) {
            if (!preg_match('/\\A[A-Za-z0-9_-]+\\z/D', (string) $custom['id']) || !ctype_digit((string) $custom['gid'])) {
                $empty['error'] = 'ID atau gid sumber Google Sheets tidak valid.';
                return $empty;
            }
            $source['id'] = (string) $custom['id'];
            $source['gid'] = (int) $custom['gid'];
        }
        $empty['url'] = 'https://docs.google.com/spreadsheets/d/'.$source['id'].'/edit?gid='.$source['gid'].'#gid='.$source['gid'];
        try {
            return Cache::remember('sakira-ikk-kumulatif-v5-'.hash('sha256', $year.'|'.$semester.'|'.$source['id'].'|'.$source['gid']), now()->addSeconds(60), function () use ($source, $empty, $semester) {
                if ($semester === 2 && $source['id'] === '1QFZN_ebMpXrKsAJxI39g4Bn72AWhfJEB') {
                    $sheet = app(SakiraIkkXlsx::class)->read($source['id'], 'Rekap S - II');
                } else {
                    $client = app(SakiraSheetsClient::class);
                    $tabs = $client->tabs($source['id']);
                    $tab = null;
                    foreach ($tabs as $candidate) if ((int) $candidate['sheetId'] === $source['gid']) { $tab = $candidate; break; }
                    if (!$tab) throw new \RuntimeException('Tab sumber tidak ditemukan.');
                    $range = "'".str_replace("'", "''", $tab['title'])."'!A1:M120";
                    $sheet = $client->read([$range], 'UNFORMATTED_VALUE', $source['id'])[0];
                }
                $names = ['Alat Angkut', 'Orang', 'Barang', 'Lingkungan'];
                $patterns = ['alat\\s*angkut', 'orang|pelaku\\s*perjalanan', 'barang', 'lingkungan'];
                $items = [];
                foreach ($source['rows'] as $i => $rowNumber) {
                    $context = '';
                    for ($n = max(1, $rowNumber - 5); $n <= $rowNumber; $n++) {
                        foreach (array_slice($sheet[$n - 1] ?? [], 0, 5) as $cell) $context .= ' '.(string) $cell;
                    }
                    if (!preg_match('/'.$patterns[$i].'/iu', $context)) {
                        $items[] = ['name' => $names[$i], 'values' => array_fill(0, 7, null), 'total' => null, 'error' => 'Baris sumber belum cocok dengan kategori. Periksa kembali tab dan nomor baris.'];
                        continue;
                    }
                    $cells = $sheet[$rowNumber - 1] ?? [];
                    $number = static function ($value) {
                        if (is_int($value) || is_float($value)) return is_finite((float) $value) ? (float) $value : null;
                        if (!is_string($value) || trim($value) === '' || str_starts_with(trim($value), '#')) return null;
                        return (new SakiraMonthlyMapper)->number($value);
                    };
                    $values = [];
                    for ($col = 5; $col <= 11; $col++) $values[] = $number($cells[$col] ?? null);
                    $items[] = ['name' => $names[$i], 'values' => $values, 'total' => $number($cells[12] ?? null), 'error' => null];
                }
                return array_merge($empty, ['items' => $items, 'updated' => now('Asia/Makassar')->format('d/m/Y H:i')]);
            });
        } catch (\Throwable $e) {
            $message = $e->getMessage();
            if (str_contains($message, 'Ekstensi PHP zip')) {
                $empty['error'] = 'Server memerlukan ekstensi PHP zip dan simplexml untuk membaca XLSX.';
            } elseif (str_contains($message, 'Tab Rekap S - II tidak ditemukan')) {
                $empty['error'] = 'Tab Rekap S - II tidak ditemukan pada file XLSX. Periksa file sumber.';
            } elseif (str_contains($message, 'Excel') || str_contains($message, 'not supported')) {
                $empty['error'] = 'Format file belum didukung. Periksa apakah sumber masih berformat Excel.';
            } elseif (str_contains($message, 'HTTP 403')) {
                $empty['error'] = 'Google menolak akses (403). Periksa izin Pelihat akun layanan dan apakah Google Drive API aktif.';
            } elseif (str_contains($message, 'HTTP 404')) {
                $empty['error'] = 'File tidak ditemukan atau tidak bisa diakses (404). Periksa tautan dan izin akun layanan SaKiRa.';
            } elseif (str_contains($message, 'HTTP 429')) {
                $empty['error'] = 'Batas permintaan Google tercapai (429). Tunggu beberapa saat lalu muat ulang.';
            } elseif (str_contains($message, 'HTTP 400')) {
                $empty['error'] = 'Google menolak permintaan (400). Periksa format file dan tab sumber.';
            } elseif (str_contains($message, 'Tab sumber tidak ditemukan')) {
                $empty['error'] = 'Tab sumber tidak ditemukan. Periksa tautan dan gid tab Semester 2.';
            } elseif (str_contains($message, 'akun layanan Google belum tersedia')) {
                $empty['error'] = 'Berkas akun layanan Google belum tersedia di server SaKiRa.';
            } elseif (str_contains($message, 'akun layanan Google tidak valid') || str_contains($message, 'Kunci akun layanan')) {
                $empty['error'] = 'Konfigurasi akun layanan Google belum dapat digunakan.';
            } elseif (str_contains($message, 'Autentikasi Google gagal')) {
                $empty['error'] = 'Autentikasi Google gagal. Periksa konfigurasi akun layanan dan jam server.';
            } elseif (preg_match('/HTTP (5\\d\\d)/', $message)) {
                $empty['error'] = 'Layanan Google sedang mengalami kendala. Coba muat ulang beberapa saat lagi.';
            } else {
                $empty['error'] = 'Pembacaan data belum berhasil. Periksa koneksi server, akun layanan, dan konfigurasi sumber.';
            }
            return $empty;
        }
    }
}
