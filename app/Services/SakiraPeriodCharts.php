<?php
namespace App\Services;
use Illuminate\Support\Facades\Http;
use RuntimeException;
final class SakiraPeriodCharts
{
    public function verify(array $settings): ?array
    {
        if (empty($settings['charts_enabled'])) return null;
        $tab = $settings['chart_tab'] ?? 'rekap_Grafik';
        // Match the NV9 reader already used by the live chart endpoint.
        if ($tab === 'Data Grafik') {
            return app(SakiraNv9Period::class)->read($settings['spreadsheet_id']);
        }
        $response = Http::connectTimeout(5)->timeout(15)->withOptions(['allow_redirects'=>false])
            ->get('https://docs.google.com/spreadsheets/d/'.$settings['spreadsheet_id'].'/gviz/tq', ['sheet'=>$tab,'range'=>'B1:L11','headers'=>0,'tqx'=>'out:json']);
        if (!$response->successful()) throw new RuntimeException('Sumber grafik belum dapat dibaca. Periksa akses dan nama tab.');
        $body = $response->body();
        if (strlen($body)>1048576 || !preg_match('~google\\.visualization\\.Query\\.setResponse\\((\\{.*\\})\\);?\\s*$~s', $body, $matches)) throw new RuntimeException('Respons grafik Google Sheets belum sesuai.');
        $data = json_decode($matches[1], true, 512, JSON_THROW_ON_ERROR);
        if (($data['status'] ?? '') !== 'ok') throw new RuntimeException('Google menolak pembacaan tab grafik.');
        $table = $data['table'] ?? [];
        $this->validatePeriodicTable($table);
        return $table;
    }
    private function validatePeriodicTable(array $table): void
    {
        $rows = $table['rows'] ?? [];
        if (count($rows) < 11 || ! str_contains(strtoupper((string) ($rows[0]['c'][0]['v'] ?? '')), 'INDIKATOR')) {
            throw new \RuntimeException('Struktur rekap_Grafik tidak sesuai.');
        }
        foreach ([1, 5, 6, 7, 8, 9, 10] as $row) {
            if (! is_string($rows[$row]['c'][0]['v'] ?? null) || trim($rows[$row]['c'][0]['v']) === '') {
                throw new \RuntimeException('Nama indikator belum tersedia.');
            }
            foreach ([1, 2, 3] as $column) {
                $value = $rows[$row]['c'][$column]['v'] ?? null;
                if ((! is_int($value) && ! is_float($value)) || ! is_finite((float) $value) || $value < 0) {
                    throw new \RuntimeException('Nilai grafik belum lengkap.');
                }
            }
        }
        foreach (range(1, 8) as $row) {
            if (! is_string($rows[$row]['c'][8]['v'] ?? null) || trim($rows[$row]['c'][8]['v']) === '') {
                throw new \RuntimeException('Nama pelabuhan belum tersedia.');
            }
            foreach ([9, 10] as $column) {
                $value = $rows[$row]['c'][$column]['v'] ?? null;
                if ((! is_int($value) && ! is_float($value)) || ! is_finite((float) $value) || $value < 0) {
                    throw new \RuntimeException('Nilai rekap pelabuhan belum lengkap.');
                }
            }
        }
    }
}
