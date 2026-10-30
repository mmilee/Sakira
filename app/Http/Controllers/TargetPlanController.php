<?php

namespace App\Http\Controllers;

use App\Models\TargetKinerja;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class TargetPlanController extends Controller
{
    public function index2025(): View
    {
        return $this->index(2025);
    }

    public function index2026(): View
    {
        return $this->index(2026);
    }

    public function index(int $year): View
    {
        abort_unless($year >= 2020 && $year <= 2100, 404);
        $data = TargetKinerja::with('indikator')->where('tahun', $year)->orderBy('id')->get();
        $details = DB::table('target_plan_details')->whereIn('target_id', $data->pluck('id'))->get()->keyBy('target_id');
        $years = TargetKinerja::query()->distinct()->pluck('tahun')
            ->merge(DB::table('planning_sheet_links')->pluck('year'))
            ->merge([2025, 2026, $year])->map(fn ($value): int => (int) $value)->unique()->sort()->values();
        $reference = json_decode(file_get_contents(resource_path('views/target/target-reference.json')), true, 512, JSON_THROW_ON_ERROR);
        $groups = $reference[(string) $year] ?? [];
        $savedGroups = $data->groupBy(fn ($target): string => $details->get($target->id)->sasaran ?? 'Target Kinerja Tambahan');

        return view('target.target-plan', compact('year', 'years', 'groups', 'savedGroups', 'details'));
    }

    public function store(Request $request): RedirectResponse
    {
        if (is_string($request->input('target'))) {
            $request->merge(['target' => str_replace(',', '.', trim($request->input('target')))]);
        }
        $validated = $request->validate([
            'year' => ['required', 'integer', 'between:2020,2100'],
            'sasaran' => ['required', 'string', 'max:2000'],
            'kode' => ['required', 'string', 'max:50'],
            'nama_indikator' => ['required', 'string', 'max:255'],
            'target' => ['required', 'numeric', 'min:0', 'max:999999999'],
            'satuan' => ['required', 'string', 'max:50'],
        ]);
        DB::transaction(function () use ($validated): void {
            $indicator = DB::table('indikator_kinerjas')->where('kode', $validated['kode'])
                ->where('nama_indikator', $validated['nama_indikator'])->first();
            if ($indicator && DB::table('target_kinerjas')->where('tahun', $validated['year'])->where('indikator_id', $indicator->id)->exists()) {
                throw ValidationException::withMessages(['kode' => 'Indikator ini sudah memiliki target untuk tahun tersebut.']);
            }
            $indicatorId = $indicator?->id ?? DB::table('indikator_kinerjas')->insertGetId([
                'kode' => $validated['kode'], 'nama_indikator' => $validated['nama_indikator'],
                'created_at' => now(), 'updated_at' => now(),
            ]);
            $target = TargetKinerja::create([
                'indikator_id' => $indicatorId, 'tahun' => $validated['year'], 'target' => $validated['target'],
                'satuan' => $validated['satuan'], 'status' => 'Aktif',
            ]);
            DB::table('target_plan_details')->insert([
                'target_id' => $target->id, 'sasaran' => $validated['sasaran'], 'created_at' => now(), 'updated_at' => now(),
            ]);
            DB::table('planning_sheet_links')->insertOrIgnore([
                'year' => $validated['year'], 'satker_url' => null, 'individu_url' => null,
                'created_at' => now(), 'updated_at' => now(),
            ]);
        });

        return redirect()->route('target.plan.year', ['year' => $validated['year']])->with('success', 'Tahun dan target berhasil disimpan.');
    }
}
