<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $validated = $request->validate([
            'year' => ['nullable', 'integer', 'between:2020,2100'],
            'month' => ['nullable', 'integer', 'between:1,12'],
            'semester' => ['nullable', 'integer', 'in:1,2'],
            'code' => ['nullable', 'string', 'max:100'],
        ]);
        $today = now('Asia/Makassar');
        $chosen = $request->session()->get('sakira.view_period', []);
        $year = (int) ($validated['year'] ?? $chosen['year'] ?? $today->year);
        $semester = (int) ($validated['semester'] ?? $chosen['semester'] ?? ($today->month <= 6 ? 1 : 2));
        if (isset($validated['year']) || isset($validated['semester'])) $request->session()->put('sakira.view_period', ['year'=>$year, 'semester'=>$semester]);
        $service = app(\App\Services\SakiraMonthlySync::class);
        $monthly = $service->report($year, (int) ($validated['month'] ?? ($semester === 1 ? 6 : 12)));
        if (!isset($validated['month'])) {
            $latest = $monthly['series']->where('status', 'ready')->filter(fn ($row) => (int)$row['month'] >= ($semester === 1 ? 1 : 7) && (int)$row['month'] <= ($semester === 1 ? 6 : 12))->max('month');
            if ($latest) $monthly = $service->report($year, (int) $latest);
        }
        $month = $monthly['month'];
        $source = \Illuminate\Support\Facades\Schema::hasTable('periodic_chart_sources')
            ? DB::table('periodic_chart_sources')->where('year', $year)->where('semester', $semester)->first() : null;
        $summaryProfile = app(\App\Services\SakiraSummarySource::class)->settingsFor($year,$semester);
        if ($summaryProfile && array_key_exists('charts_enabled',$summaryProfile) && !$summaryProfile['charts_enabled']) $source = null;
        $chartLinks = \Illuminate\Support\Facades\Schema::hasTable('periodic_sheet_items')
            ? DB::table('periodic_sheet_items')->where('year', $year)->where('semester', $semester)->where('kind', 'indicator')->get()->map(fn ($item) => ['title' => $item->title, 'url' => $item->sheet_url])->values() : collect();
        return view('dashboard', compact('year', 'month', 'monthly', 'semester', 'source', 'chartLinks'));
    }

    public function presence(Request $request): JsonResponse
    {
        return response()->json(['users' => $this->activeUsers($request), 'database_sessions' => config('session.driver') === 'database']);
    }

    private function activeUsers(Request $request): array
    {
        $users = collect();
        if (config('session.driver') === 'database') {
            $users = DB::connection(config('session.connection'))
                ->table(config('session.table').' as active_sessions')
                ->join('users', 'users.id', '=', 'active_sessions.user_id')
                ->where('active_sessions.last_activity', '>=', now()->subMinutes(5)->timestamp)
                ->select('users.id', 'users.name')->distinct()->orderBy('users.name')->get();
        }
        if (! $users->contains(fn ($user): bool => (int) $user->id === (int) $request->user()->id)) {
            $users->push((object) ['id' => $request->user()->id, 'name' => $request->user()->name]);
        }

        return $users->map(fn ($user): array => ['id' => (int) $user->id, 'name' => $user->name])->values()->all();
    }
}
