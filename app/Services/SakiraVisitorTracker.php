<?php

namespace App\Services;

use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class SakiraVisitorTracker
{
    public const TABLE = 'sakira_visitor_days';
    public const PRESENCE_TABLE = 'sakira_visitor_presence';
    public const ONLINE_SECONDS = 35;
    public const REFRESH_SECONDS = 10;

    private function ready(): bool
    {
        return Schema::hasTable(self::TABLE) && Schema::hasTable(self::PRESENCE_TABLE);
    }

    /** Daily visit history is independent of live, per-tab presence. */
    public function recordAndStats(string $token, ?int $userId, string $tab = 'legacy', int $sequence = 0): array
    {
        if (! $this->ready()) {
            return ['available' => false];
        }
        $now = CarbonImmutable::now('UTC');
        $date = $now->setTimezone('Asia/Makassar')->toDateString();
        $key = hash('sha256', $token);
        $timestamp = $now->format('Y-m-d H:i:s');
        $firstVisitToday = DB::table(self::TABLE)->insertOrIgnore([
            'visit_date' => $date, 'visitor_key' => $key, 'user_id' => $userId,
            'first_seen_at' => $timestamp, 'last_seen_at' => $timestamp,
        ]);
        DB::table(self::TABLE)->where('visit_date', $date)->where('visitor_key', $key)->update([
            'user_id' => $userId, 'last_seen_at' => $timestamp,
        ]);
        $this->touchTab($key, $tab, $sequence, true, $userId, $timestamp);
        if ($firstVisitToday) {
            DB::table(self::PRESENCE_TABLE)->where('last_seen_at', '<', $now->subDay()->format('Y-m-d H:i:s'))->delete();
        }
        return $this->stats($now, $date);
    }

    /** Deactivate only this page/tab, keeping a tombstone for reordered requests. */
    public function releaseTab(string $token, string $tab, int $sequence): bool
    {
        if (! $this->ready()) {
            return false;
        }
        $this->touchTab(hash('sha256', $token), $tab, $sequence, false, null, CarbonImmutable::now('UTC')->format('Y-m-d H:i:s'));
        return true;
    }

    private function touchTab(string $key, string $tab, int $sequence, bool $active, ?int $userId, string $timestamp): void
    {
        $identity = ['visitor_key' => $key, 'tab_key' => hash('sha256', $tab)];
        $values = ['request_sequence' => $sequence, 'active' => $active, 'user_id' => $userId, 'last_seen_at' => $timestamp];
        DB::table(self::PRESENCE_TABLE)->insertOrIgnore($identity + $values);
        // A late heartbeat must never undo a newer hide/close signal.
        DB::table(self::PRESENCE_TABLE)->where($identity)->where('request_sequence', '<=', $sequence)->update($values);
    }

    private function stats(CarbonImmutable $now, string $date): array
    {
        $active = fn () => DB::table(self::PRESENCE_TABLE)->where('active', true)
            ->where('last_seen_at', '>=', $now->subSeconds(self::ONLINE_SECONDS)->format('Y-m-d H:i:s'));
        return [
            'available' => true,
            'today' => (int) DB::table(self::TABLE)->where('visit_date', $date)->count(),
            'total' => (int) DB::table(self::TABLE)->count(),
            'online' => (int) $active()->distinct()->count('visitor_key'),
            'logged_in' => (int) $active()->whereNotNull('user_id')->distinct()->count('user_id'),
            'date' => $date, 'updated_at' => $now->toIso8601String(),
            'online_window_seconds' => self::ONLINE_SECONDS,
            'refresh_interval_seconds' => self::REFRESH_SECONDS,
        ];
    }
}
