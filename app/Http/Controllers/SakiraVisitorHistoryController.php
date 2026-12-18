<?php

namespace App\Http\Controllers;

use Carbon\CarbonImmutable;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class SakiraVisitorHistoryController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $today = CarbonImmutable::now('Asia/Makassar')->startOfDay();
        $end = $this->date($request->query('end', $today->toDateString()));
        $start = $this->date($request->query('start', $today->subDays(6)->toDateString()));
        if (!$start || !$end || $start->gt($end) || $end->gt($today) || $start->diffInDays($end) > 30) {
            return $this->json(['available' => false, 'message' => 'Pilih tanggal yang valid, berurutan, maksimal 31 hari dan tidak melewati hari ini.'], 422);
        }
        if (!Schema::hasTable('sakira_visitor_days')) {
            return $this->json(['available' => false, 'message' => 'Riwayat belum tersedia. Pencatatan pengunjung belum terpasang lengkap.'], 503);
        }

        // Aggregates only: public and admin visits use the same browser/day key.
        // Reading history does not insert visits, alter presence, or create cookies.
        $firstDate = DB::table('sakira_visitor_days')->min('visit_date');
        $counts = DB::table('sakira_visitor_days')->whereBetween('visit_date', [$start->toDateString(), $end->toDateString()])
            ->select('visit_date')->selectRaw('COUNT(*) AS visitors')->groupBy('visit_date')->pluck('visitors', 'visit_date');
        $days = [];
        $total = 0;
        for ($date = $end; $date->gte($start); $date = $date->subDay()) {
            $key = $date->toDateString();
            $count = $firstDate === null || $key < $firstDate ? null : (int) ($counts[$key] ?? 0);
            $days[] = ['date' => $key, 'visitors' => $count];
            $total += $count ?? 0;
        }
        return $this->json([
            'available' => true, 'start' => $start->toDateString(), 'end' => $end->toDateString(),
            'recording_since' => $firstDate, 'days' => $days, 'range_total' => $total,
            'timezone' => 'Asia/Makassar',
        ]);
    }

    private function date(mixed $value): ?CarbonImmutable
    {
        if (!is_string($value) || !preg_match('/\A(\d{4})-(\d{2})-(\d{2})\z/', $value, $parts)
            || (int) $parts[1] < 2000 || !checkdate((int) $parts[2], (int) $parts[3], (int) $parts[1])) {
            return null;
        }
        return CarbonImmutable::createFromFormat('!Y-m-d', $value, 'Asia/Makassar');
    }

    private function json(array $data, int $status = 200): JsonResponse
    {
        return new JsonResponse($data, $status, ['Cache-Control' => 'private, no-store, max-age=0']);
    }
}
