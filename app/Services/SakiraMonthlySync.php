<?php
namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

final class SakiraMonthlySync
{
    private function installed(): bool
    {
        return Schema::hasTable('sakira_monthly_measurements') && Schema::hasColumn('sakira_monthly_measurements', 'source_tab');
    }

    private function months(int $semester): array
    {
        if (!in_array($semester, [1, 2], true)) throw new \InvalidArgumentException('Semester harus 1 atau 2.');
        return $semester === 1 ? [1, 6] : [7, 12];
    }

    private function errorKey(string $sourceId, int $year, int $semester, ?string $sourceUrl = null): string
    {
        $gid = $sourceUrl && preg_match('/(?:[?&#])gid=(\d+)(?:[&#]|$)/', $sourceUrl, $match) ? $match[1] : '';
        return 'sakira-monthly-error-'.hash('sha256', $sourceId.'|'.$year.'|'.$semester.'|'.$gid);
    }

    public static function safeError(\Throwable $error): string
    {
        return $error instanceof \RuntimeException ? $error->getMessage() : 'Sinkronisasi belum berhasil. Periksa akses file, akun layanan Google, dan jaringan server.';
    }

    // Used by both the admin save action and the existing scheduled command.
    public function syncSemester(SakiraSheetsClient $client, SakiraMonthlyMapper $mapper, string $sourceId, int $year, int $semester, ?string $sourceUrl = null): int
    {
        [$first, $last] = $this->months($semester);
        if (!config('sakira_sheets.enabled')) throw new \RuntimeException('Sinkronisasi Google Sheets belum diaktifkan pada konfigurasi aplikasi.');
        if ($year < 2000 || $year > 2100) throw new \RuntimeException('Tahun sumber tidak valid.');
        if (!preg_match('/\A[A-Za-z0-9_-]+\z/D', $sourceId)) throw new \RuntimeException('ID Google Sheets tidak valid.');
        $errorKey = $this->errorKey($sourceId, $year, $semester, $sourceUrl);
        try {
            return Cache::lock('sakira-monthly-sync-'.hash('sha256', $sourceId.'|'.$year), 180)->block(3, function () use ($client, $mapper, $sourceId, $year, $semester, $first, $last, $errorKey, $sourceUrl) {
                $tabs = $client->tabs($sourceId);
                $gid = null;
                if ($sourceUrl && preg_match('/(?:[?&#])gid=(\d+)(?:[&#]|$)/', $sourceUrl, $match)) $gid = (int) $match[1];
                $titles = array_column($tabs, 'title');
                $legacy = $gid === null && !array_diff(array_values(SakiraMonthlyMapper::TABS), $titles);
                if ($legacy) {
                    if (!$this->installed()) throw new \RuntimeException('Tabel pemantauan belum terpasang. Jalankan php artisan migrate.');
                    $keys = array_keys(SakiraMonthlyMapper::TABS);
                    $ranges = array_map(fn ($tab) => "'".str_replace("'", "''", $tab)."'!A1:Y", array_values(SakiraMonthlyMapper::TABS));
                    $sheets = array_combine($keys, $client->read($ranges, 'UNFORMATTED_VALUE', $sourceId));
                    $raw = array_combine($keys, $client->read($ranges, 'FORMULA', $sourceId));
                    $records = array_values(array_filter($mapper->map($sheets, $raw, $year), fn ($row) => $row['month'] >= $first && $row['month'] <= $last));
                } else {
                    $tab = null;
                    foreach ($tabs as $candidate) if ($gid === null || (int) $candidate['sheetId'] === $gid) { $tab = $candidate; break; }
                    if (!$tab) throw new \RuntimeException('Tab pada tautan tidak ditemukan. Salin ulang tautan dari tab Semester yang ingin digunakan.');
                    $range = "'".str_replace("'", "''", $tab['title'])."'!A1:ZZ";
                    $values = $client->read([$range], 'UNFORMATTED_VALUE', $sourceId)[0];
                    $recap = app(SakiraSemesterRecap::class);
                    if ($recap->supports($values)) {
                        $formatted = $client->read([$range], 'FORMATTED_VALUE', $sourceId)[0];
                        $report = $recap->map($values, $formatted, $tab['title'], $year, $semester);
                        $recap->save($sourceId, $year, $semester, $sourceUrl, $report);
                        Cache::forget($errorKey);
                        return count($report['rows']);
                    }
                    if (!$this->installed()) throw new \RuntimeException('Tabel pemantauan belum terpasang. Jalankan php artisan migrate.');
                    $records = app(SakiraMonthlyLinkedMapper::class)->map($values, $tab['title'], $year, $semester);
                }
                if (!$records) throw new \RuntimeException('Tidak ada kegiatan yang dapat dibaca untuk semester ini.');
                $time = now('Asia/Makassar');
                foreach ($records as &$record) { $record['synced_at'] = $time; $record['source_id'] = $sourceId; }
                unset($record);
                DB::transaction(function () use ($records, $sourceId, $year, $first, $last) {
                    // Only this source/year/semester is replaced. Other semesters and sources survive.
                    DB::table('sakira_monthly_measurements')->where('source_id', $sourceId)->where('year', $year)->whereBetween('month', [$first, $last])->delete();
                    foreach (array_chunk($records, 40) as $chunk) DB::table('sakira_monthly_measurements')->insert($chunk);
                });
                app(SakiraSemesterRecap::class)->save($sourceId, $year, $semester, $sourceUrl, ['kind' => 'monthly']);
                Cache::forget($errorKey);
                return count($records);
            });
        } catch (\Throwable $error) {
            Cache::put($errorKey, self::safeError($error), now()->addDay());
            throw $error;
        }
    }

    public function sync(SakiraSheetsClient $client, SakiraMonthlyMapper $mapper): int
    {
        $links = app(SakiraMonthlyLink::class);
        $count = 0; $failed = [];
        foreach ($links->configuredYears() as $year) {
        foreach ([1, 2] as $semester) {
            try {
                $id = $links->sourceId($semester, $year);
                if ($id === '') continue;
                $count += $this->syncSemester($client, $mapper, $id, $year, $semester, $links->url($semester, $year));
            } catch (\Throwable $error) {
                $failed[] = 'Tahun '.$year.' · Semester '.($semester === 1 ? 'I' : 'II').': '.self::safeError($error);
            }
        }
        }
        if ($failed) throw new \RuntimeException(implode(' ', $failed));
        return $count;
    }

    public function report(int $year, int $month): array
    {
        if ($month < 1 || $month > 12) throw new \InvalidArgumentException('Bulan tidak valid.');
        $semester = $month <= 6 ? 1 : 2;
        [$first, $last] = $this->months($semester);
        $installed = $this->installed();
        $error = null; $sourceId = ''; $sourceUrl = null;
        try { $links = app(SakiraMonthlyLink::class); $sourceId = $links->sourceId($semester, $year); $sourceUrl = $links->url($semester, $year); }
        catch (\Throwable $failure) { $error = self::safeError($failure); }
        $recap = $sourceId !== '' ? app(SakiraSemesterRecap::class)->load($sourceId, $year, $semester, $sourceUrl) : null;
        $linkedTab = $sourceUrl && preg_match('/(?:[?&#])gid=\d+(?:[&#]|$)/', $sourceUrl);
        // Page reads must not wait on Google. Explicit admin saves and the
        // existing sakira:sync-sheets scheduler own synchronization.
        if (!$recap && $sourceId !== '' && $linkedTab) {
            return [
                'kind' => 'semester', 'format' => 'source-pending', 'year' => $year, 'month' => $month, 'semester' => $semester,
                'configured' => true, 'source_id' => $sourceId, 'enabled' => (bool) config('sakira_sheets.enabled'),
                'installed' => $installed, 'synced_at' => null, 'locations' => [], 'rows' => collect(), 'series' => collect(),
                'error' => $error ?? Cache::get($this->errorKey($sourceId, $year, $semester, $sourceUrl)) ?? 'Sumber pada tautan ini belum terbaca. Buka Edit tautan lalu pilih Simpan & sinkronkan.',
            ];
        }
        if (($recap['kind'] ?? null) === 'semester') {
            return array_merge($recap, [
                'year' => $year, 'month' => $month, 'semester' => $semester,
                'configured' => true, 'source_id' => $sourceId, 'enabled' => (bool) config('sakira_sheets.enabled'),
                'installed' => true, 'format' => 'semester-recap',
                'error' => $error ?? Cache::get($this->errorKey($sourceId, $year, $semester, $sourceUrl)),
                'rows' => collect(array_map(fn ($row) => (object) $row, $recap['rows'])), 'series' => collect(),
            ]);
        }
        $all = $installed && $sourceId !== ''
            ? DB::table('sakira_monthly_measurements')->where('source_id', $sourceId)->where('year', $year)->whereBetween('month', [$first, $last])->orderBy('month')->orderBy('source_tab')->orderBy('source_row')->get()
            : collect();
        return [
            'year' => $year, 'month' => $month, 'semester' => $semester, 'format' => 'semester-sheets',
            'configured' => $sourceId !== '', 'source_id' => $sourceId,
            'enabled' => (bool) config('sakira_sheets.enabled'), 'installed' => $installed,
            'synced_at' => $all->max('synced_at'),
            'error' => $error ?? ($sourceId !== '' ? Cache::get($this->errorKey($sourceId, $year, $semester, $sourceUrl)) : null),
            'rows' => $all->where('month', $month)->values(),
            'series' => $all->map(fn ($r) => ['code' => $r->code, 'month' => $r->month, 'actual' => $r->actual, 'status' => $r->status])->values(),
        ];
    }
}
