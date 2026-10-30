<?php
namespace App\Services;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

final class SakiraSummarySource
{
    public static function isAdmin($user): bool
    {
        if (!$user) return false;
        if (method_exists($user, 'isAdmin') && $user->isAdmin() === true) return true;
        $value = $user->getAttribute(config('sakira_summary.admin_column', 'role'));
        if ($value !== null) return (string)$value === (string)config('sakira_summary.admin_value', 'admin');
        // Mendukung proyek yang memakai is_admin sebagai atribut, tanpa mengangkat peran pengguna.
        return in_array($user->getAttribute('is_admin'), [true, 1, '1'], true);
    }
    private const FILE = 'sakira/summary-source.json';
    public function profiles(): array
    {
        $disk = Storage::disk('local');
        $stored = $disk->exists(self::FILE) ? json_decode($disk->get(self::FILE), true, 512, JSON_THROW_ON_ERROR) : [];
        if (isset($stored['profiles'])) return $stored;
        // Preserve the old single source as Semester 1; never reuse it for Semester 2.
        $year = (int) config('sakira_sheets.year', date('Y'));
        return ['active'=>['year'=>$year,'semester'=>1], 'profiles'=>empty($stored) ? [] : [$year.'-1'=>$stored]];
    }
    public function activePeriod(): array { return $this->profiles()['active']; }
    public function revision(): string { return hash('sha256', json_encode($this->profiles())); }
    public function settingsFor(int $year, int $semester): ?array
    {
        return $this->profiles()['profiles'][$year.'-'.$semester] ?? null;
    }
    public function settings(): ?array
    {
        $active = $this->activePeriod();
        return $this->settingsFor((int)$active['year'], (int)$active['semester']);
    }
    public function save(array $settings): void
    {
        $active = $this->activePeriod();
        $this->savePeriod($settings, (int)$active['year'], (int)$active['semester']);
    }
    public function savePeriod(array $settings, int $year, int $semester): void
    {
        $stored = $this->profiles();
        $stored['profiles'][$year.'-'.$semester] = $settings;
        $stored['active'] = ['year'=>$year,'semester'=>$semester];
        $disk = Storage::disk('local');
        $temp = self::FILE.'.'.bin2hex(random_bytes(8)).'.tmp';
        try {
            if (!$disk->put($temp, json_encode($stored, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR)) || !$disk->move($temp, self::FILE)) throw new RuntimeException('Pengaturan belum tersimpan. Periksa izin storage aplikasi.');
        } finally { if ($disk->exists($temp)) $disk->delete($temp); }
    }
    private function token(): ?string
    {
        $path = config('sakira_summary.credentials');
        if (!$path) return null;
        if (!is_readable($path)) throw new RuntimeException('Berkas akun layanan belum dapat dibaca server.');
        $key = json_decode(file_get_contents($path), true, 512, JSON_THROW_ON_ERROR);
        if (empty($key['client_email']) || empty($key['private_key'])) throw new RuntimeException('Konfigurasi akun layanan tidak lengkap.');
        return Cache::remember('sakira:google-token:'.hash('sha256', $key['client_email'].$key['private_key']), 3000, function () use ($key) {
            $b64 = static function ($v) { return rtrim(strtr(base64_encode($v), '+/', '-_'), '='); };
            $now = time();
            $jwt = $b64(json_encode(['alg'=>'RS256','typ'=>'JWT'])).'.'.$b64(json_encode(['iss'=>$key['client_email'],'scope'=>'https://www.googleapis.com/auth/spreadsheets.readonly','aud'=>'https://oauth2.googleapis.com/token','iat'=>$now,'exp'=>$now+3600]));
            if (!openssl_sign($jwt, $signature, $key['private_key'], OPENSSL_ALGO_SHA256)) throw new RuntimeException('Penandatanganan akun layanan gagal.');
            $response = Http::asForm()->connectTimeout(5)->timeout(15)->post('https://oauth2.googleapis.com/token', ['grant_type'=>'urn:ietf:params:oauth:grant-type:jwt-bearer','assertion'=>$jwt.'.'.$b64($signature)]);
            if (!$response->successful() || !$response->json('access_token')) throw new RuntimeException('Google menolak akses akun layanan. Periksa konfigurasi server.');
            return $response->json('access_token');
        });
    }
    private static function columnName(int $index): string
    {
        $name = '';
        for ($n = $index + 1; $n > 0; $n = intdiv($n - 1, 26)) $name = chr(65 + ($n - 1) % 26).$name;
        return $name;
    }
    private static function rangePlan(array $m): array
    {
        if (!preg_match('/^([A-Z]{1,2})([1-9][0-9]*):([A-Z]{1,2})([1-9][0-9]*)$/', $m['range'], $a) || ($a[1] !== $a[3] && ($m['operation'] !== 'sum7' || SakiraSummaryMath::column($a[3]) - SakiraSummaryMath::column($a[1]) !== 6)) || (int)$a[2] > (int)$a[4] || (int)$a[4] > 20000) {
            throw new \InvalidArgumentException('Gunakan satu kolom, atau khusus dokumen pilih 7 kolom wilker seperti F15:L22. Maksimal baris 20000.');
        }
        $value = SakiraSummaryMath::column($a[1]);
        $columns = [$value, SakiraSummaryMath::column($a[3])];
        foreach (['year_column','month_column'] as $field) if (!empty($m[$field])) $columns[] = SakiraSummaryMath::column($m[$field]);
        $left = min($columns); $right = max($columns);
        $local = $m;
        foreach (['year_column','month_column'] as $field) if (!empty($m[$field])) $local[$field] = self::columnName(SakiraSummaryMath::column($m[$field]) - $left);
        return ['range'=>self::columnName($left).$a[2].':'.self::columnName($right).$a[4], 'column'=>self::columnName($value - $left), 'column_end'=>self::columnName(SakiraSummaryMath::column($a[3]) - $left), 'start_row'=>(int)$a[2], 'mapping'=>$local];
    }
    private function readRanges(string $id, array $metrics, int $interval, bool $fresh): array
    {
        // Explicit seven-cell mappings are read separately so separator rows and
        // CSV header inference cannot shift the selected indicator positions.
        $explicit = []; $remaining = $metrics;
        foreach ($metrics as $name => $m) {
            if (empty($m['enabled']) || $m['operation'] !== 'average7' || !empty($m['year_column']) || !empty($m['month_column'])) continue;
            if (!preg_match('/^([A-Z]{1,2})([1-9][0-9]*):\\1([1-9][0-9]*)$/', $m['range'], $a)) continue;
            $start = (int)$a[2]; $end = (int)$a[3];
            if ($end < $start || $end - $start > 200) continue;
            $skip = array_map('intval', explode(',', (string)($m['exclude_rows'] ?? '')));
            $selected = array_values(array_diff(range($start, $end), $skip));
            if (count($selected) !== 7) continue;
            unset($remaining[$name]);
            $cells = [];
            foreach ($selected as $i => $row) {
                $copy = $m;
                $copy['range'] = $a[1].$row.':'.$a[1].$row;
                $copy['operation'] = 'value';
                $copy['exclude_rows'] = '';
                $copy['year_column'] = ''; $copy['month_column'] = '';
                $cells['cell_'.$i] = $copy;
            }
            $parts = $this->readRanges($id, $cells, $interval, $fresh);
            $rows = array_fill(0, $end - $start + 1, []);
            try {
                foreach ($selected as $i => $row) {
                    $part = $parts['cell_'.$i] ?? [];
                    if ($part instanceof \Throwable) throw $part;
                    $raw = $part[0][0] ?? '';
                    if (SakiraSummaryMath::number($raw, $m['number_format'] ?? 'id') === null) {
                        throw new \InvalidArgumentException('Sel '.$a[1].$row.' pada tab '.$m['tab'].' belum berisi angka. Isi 0 jika nilainya memang nol.');
                    }
                    $rows[$row - $start][0] = $raw;
                }
                $explicit[$name] = $rows;
            } catch (\Throwable $e) { $explicit[$name] = $e; }
        }
        $metrics = $remaining;
        $data = []; $pending = []; $keys = [];
        foreach ($metrics as $name => $m) {
            if (empty($m['enabled'])) continue;
            try {
                $plan = self::rangePlan($m);
                // Versi cache baru: hasil lama seluruh tab tidak boleh dipakai untuk rentang sel.
                $keys[$name] = 'sakira:summary:range:v2:'.hash('sha256', $id.'|'.$m['tab'].'|'.$plan['range'].'|'.(string)config('sakira_summary.credentials'));
                $cached = $fresh ? null : Cache::get($keys[$name]);
                if ($cached !== null) $data[$name] = $cached;
                else $pending[$name] = ['tab'=>$m['tab'], 'range'=>$plan['range']];
            } catch (\Throwable $e) { $data[$name] = $e; }
        }
        if (!$pending) return $explicit + $data;
        try {
            $token = $this->token();
            $responses = Http::pool(function (\Illuminate\Http\Client\Pool $pool) use ($id, $pending, $token) {
                $requests = [];
                foreach ($pending as $name => $source) {
                    $request = $pool->as($name)->connectTimeout(5)->timeout(20)->withOptions(['allow_redirects'=>false]);
                    if ($token) {
                        $range = "'".str_replace("'", "''", $source['tab'])."'!".$source['range'];
                        $requests[] = $request->withToken($token)->get('https://sheets.googleapis.com/v4/spreadsheets/'.$id.'/values/'.rawurlencode($range), ['valueRenderOption'=>'FORMATTED_VALUE']);
                    } else {
                        // Minta rentang persis; CSV seluruh tab tidak aman untuk indeks baris asli.
                        $requests[] = $request->get('https://docs.google.com/spreadsheets/d/'.$id.'/gviz/tq', ['tqx'=>'out:csv','sheet'=>$source['tab'],'range'=>$source['range'],'headers'=>0]);
                    }
                }
                return $requests;
            });
            foreach ($pending as $name => $source) {
                try {
                    $res = $responses[$name] ?? null;
                    if (!$res || $res instanceof \Throwable) throw new RuntimeException('Koneksi ke Google Sheets gagal. Coba lagi.');
                    if (!$res->successful()) {
                        // Tautan Google Sheets dan file Excel daring dapat sama bentuknya.
                        // Periksa jenis asli di Drive sebelum mencoba pembaca XLSX.
                        $xlsx = app(SakiraIkkXlsx::class);
                        if (!$xlsx->isXlsx($id)) throw new RuntimeException('Rentang tidak terbaca. Periksa nama tab dan izin Viewer akun layanan.');
                        $plan = self::rangePlan($metrics[$name]);
                        $cacheKey = 'sakira:summary:xlsx:'.hash('sha256', $id.'|'.$source['tab']);
                        $read = fn () => $xlsx->read($id, $source['tab']);
                        $sheet = $fresh ? $read() : Cache::remember($cacheKey, $interval, $read);
                        preg_match('/^([A-Z]{1,2})([0-9]+):([A-Z]{1,2})([0-9]+)$/', $plan['range'], $range);
                        $left = SakiraSummaryMath::column($range[1]); $right = SakiraSummaryMath::column($range[3]);
                        $rows = [];
                        for ($r = (int)$range[2]-1; $r < (int)$range[4]; $r++) {
                            $row = [];
                            for ($c = $left; $c <= $right; $c++) $row[] = $sheet[$r][$c] ?? '';
                            $rows[] = $row;
                        }
                        $data[$name] = $rows;
                        Cache::put($keys[$name], $rows, $interval);
                        continue;
                    }
                    if (strlen($res->body()) > 15 * 1024 * 1024) throw new RuntimeException('Rentang terlalu besar. Batasi rentang sumber.');
                    if ($token) {
                        $rows = $res->json('values') ?? [];
                    } else {
                        if (stripos($res->header('Content-Type') ?? '', 'text/csv') === false) throw new RuntimeException('File tidak dapat dibaca. Untuk file privat, pasang akun layanan; jangan membuka data sensitif ke publik.');
                        $stream = fopen('php://temp', 'r+'); fwrite($stream, $res->body()); rewind($stream); $rows = [];
                        while (($row = fgetcsv($stream, 0, ',', '"', '')) !== false) $rows[] = $row;
                        fclose($stream);
                    }
                    $data[$name] = $rows;
                    Cache::put($keys[$name], $rows, $interval);
                } catch (\Throwable $e) { $data[$name] = $e; }
            }
        } catch (\Throwable $e) {
            foreach ($pending as $name => $source) $data[$name] = $e;
        }
        return $explicit + $data;
    }
    public static function withAutomaticAverage(array $settings): array
    {
        // Workbook rekap_Grafik: E2 + E6:E11 are seven achievement percentages.
        // Empty separator rows E3:E5 are ignored; average7 requires all seven numbers.
        if (!isset($settings['metrics']['average'])) $settings['metrics']['average'] = [
            'enabled'=>true, 'tab'=>'rekap_Grafik', 'range'=>'E2:E11',
            'operation'=>'average7', 'unit'=>'%', 'number_format'=>'en',
            'year_column'=>'', 'month_column'=>'',
        ];
        return $settings;
    }

    public function snapshot(array $settings, int $year, int $month, bool $fresh = false): array
    {
        $settings = self::withAutomaticAverage($settings);
        $id = $settings['spreadsheet_id']; $metrics = [];
        $groups = [];
        foreach ($settings['metrics'] as $name => $metric) {
            $sourceId = $id;
            if (!empty($metric['source_url']) && preg_match('~/d/([A-Za-z0-9_-]+)~', $metric['source_url'], $match)) $sourceId = $match[1];
            $groups[$sourceId][$name] = $metric;
        }
        $data = [];
        foreach ($groups as $sourceId => $group) $data += $this->readRanges($sourceId, $group, $settings['interval'], $fresh);
        foreach ($settings['metrics'] as $name => $m) {
            if (empty($m['enabled'])) { $metrics[$name] = ['value'=>null,'message'=>'Sumber belum diatur.']; continue; }
            try {
                if ($data[$name] instanceof \Throwable) throw $data[$name];
                $rows = $data[$name];
                $plan = self::rangePlan($m);
                $local = $plan['mapping'];
                $local['range'] = $plan['column'].'1:'.$plan['column_end'].max(1, count($rows));
                $local['exclude_rows'] = implode(',', array_map(fn ($row) => (int)$row - $plan['start_row'] + 1, array_filter(explode(',', (string)($m['exclude_rows'] ?? '')), fn ($row) => (int)$row >= $plan['start_row'])));
                $value = SakiraSummaryMath::aggregate($rows, $local, $year, $month);
                $scope = empty($m['year_column']) ? 'Tanpa filter tahun' : 'Tahun '.$year;
                $scope .= empty($m['month_column']) ? ' · tanpa filter bulan' : ($month ? ' · bulan '.$month : ' · semua bulan');
                $metrics[$name] = ['value'=>$value,'unit'=>$m['unit'],'scope'=>$name === 'average' ? 'Otomatis · 7 indikator · '.$m['tab'] : $scope,'message'=>$value === null ? 'Tidak ada angka untuk rentang/periode ini.' : null];
                if ($name === 'documents' && $m['operation'] === 'sum7') $metrics[$name]['breakdown'] = SakiraSummaryMath::wilkerBreakdown($rows, $local, $year, $month);
            } catch (\Throwable $e) {
                report($e);
                $message = $e instanceof \InvalidArgumentException || $e instanceof RuntimeException ? $e->getMessage() : 'Sumber gagal dibaca. Periksa pengaturan atau koneksi server.';
                $metrics[$name] = ['value'=>null,'unit'=>$m['unit'],'message'=>$message];
            }
        }
        return ['configured'=>true,'interval'=>$settings['interval'],'metrics'=>$metrics,'checked_at'=>now()->toIso8601String(),'year'=>$year,'month'=>$month];
    }
}
