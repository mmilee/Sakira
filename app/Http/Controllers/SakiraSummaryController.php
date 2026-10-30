<?php
namespace App\Http\Controllers;
use App\Services\SakiraSummarySource;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class SakiraSummaryController extends Controller
{
    private const METRICS = ['average','ports','people_target','people','vehicles','traffic_people','goods','traffic_environment','environment','documents'];
    private function admin(Request $r): void
    {
        abort_unless(SakiraSummarySource::isAdmin($r->user()), 403, 'Hanya admin yang dapat mengubah sumber data.');
    }
    private function period(Request $r): array
    {
        return $r->validate(['year'=>'required|integer|min:2025|max:2100','month'=>'required|integer|min:0|max:12','semester'=>'required|integer|in:1,2']);
    }
    private function validated(Request $r): array
    {
        $incoming = $r->input('metrics', []);
        if (is_array($incoming) && isset($incoming['documents']) && is_array($incoming['documents'])) {
            $range = strtoupper(trim((string)($incoming['documents']['range'] ?? '')));
            if (preg_match('/^[A-Z]{1,2}[1-9][0-9]*$/', $range)) $range .= ':'.$range;
            $incoming['documents']['range'] = $range;
            $r->merge(['metrics'=>$incoming]);
        }
        $data = $r->validate([
            'url'=>['required','string','max:500','regex:~^https://docs\.google\.com/spreadsheets/d/[A-Za-z0-9_-]+(?:/[^\s]*)?$~'],
            'interval'=>'required|integer|in:60,120,300',
            'charts_enabled'=>'required|boolean',
            'chart_tab'=>'nullable|string|max:100',
            'metrics'=>'required|array:'.implode(',', self::METRICS),
            'metrics.*.enabled'=>'required|boolean',
            'metrics.*.tab'=>'nullable|string|max:100',
            'metrics.*.range'=>['nullable','regex:/^[A-Z]{1,2}[1-9][0-9]*:[A-Z]{1,2}[1-9][0-9]*$/'],
            'metrics.*.source_url'=>['nullable','string','max:500','regex:~^https://docs\.google\.com/spreadsheets/d/[A-Za-z0-9_-]+(?:/[^\s]*)?$~'],
            'metrics.*.source_type'=>'nullable|in:sheets,xlsx',
            'metrics.*.exclude_rows'=>['nullable','string','max:2000','regex:/^(?:[1-9][0-9]*(?:,[1-9][0-9]*)*)?$/'],
            'metrics.*.year_column'=>['nullable','regex:/^[A-Z]{1,2}$/'],
            'metrics.*.month_column'=>['nullable','regex:/^[A-Z]{1,2}$/'],
            'metrics.*.operation'=>'required|in:sum,value,average7,sum7',
            'metrics.*.unit'=>'nullable|string|max:24',
            'metrics.*.number_format'=>'required|in:id,en',
        ]);
        preg_match('~/d/([A-Za-z0-9_-]+)~', $data['url'], $match);
        $metrics = []; $enabled = 0;
        foreach (self::METRICS as $key) {
            $m = $data['metrics'][$key] ?? ($key === 'average' ? SakiraSummarySource::withAutomaticAverage([])['metrics']['average'] : null);
            if (!$m && $key === 'people_target') $m = ['enabled'=>false,'tab'=>'','range'=>'','year_column'=>'','month_column'=>'','operation'=>'sum','unit'=>'orang','number_format'=>'id'];
            if (!$m) throw ValidationException::withMessages(['metrics'=>'Pemetaan kartu belum lengkap.']);
            $m = array_intersect_key($m, array_flip(['enabled','tab','range','year_column','month_column','operation','unit','number_format','exclude_rows','source_url','source_type']));
            if ($m['enabled']) {
                $enabled++;
                if (empty($m['tab']) || empty($m['range'])) throw ValidationException::withMessages(['metrics.'.$key=>'Isi tab dan rentang untuk setiap sumber yang aktif.']);
                if ($key === 'average' && $m['operation'] !== 'average7') throw ValidationException::withMessages(['metrics.average'=>'Rata-rata harus memakai 7 indikator.']);
                if ($key === 'documents' && $m['operation'] !== 'sum7') throw ValidationException::withMessages(['metrics.documents'=>'Gunakan Jumlah dokumen dari 7 wilker.']);
                if ($key !== 'documents' && $m['operation'] === 'sum7') throw ValidationException::withMessages(['metrics.'.$key=>'Perhitungan 7 wilker hanya untuk Dokumen Kesehatan.']);
                if ($key !== 'average' && $m['operation'] === 'average7') throw ValidationException::withMessages(['metrics.'.$key=>'Gunakan Jumlah atau Nilai tunggal.']);
            }
            $metrics[$key] = $m;
        }
        if (!$enabled) throw ValidationException::withMessages(['metrics'=>'Aktifkan minimal satu sumber.']);
        if (strlen($match[1]) > 100) throw ValidationException::withMessages(['url'=>'ID file Google Sheets terlalu panjang.']);
        if ($data['charts_enabled'] && empty($data['chart_tab'])) throw ValidationException::withMessages(['chart_tab'=>'Isi nama tab grafik.']);
        return ['charts_enabled'=>(bool)$data['charts_enabled'],'chart_tab'=>$data['chart_tab'] ?? 'rekap_Grafik','url'=>'https://docs.google.com/spreadsheets/d/'.$match[1].'/edit','spreadsheet_id'=>$match[1],'interval'=>(int)$data['interval'],'metrics'=>$metrics];
    }
    public function settings(Request $r, SakiraSummarySource $source)
    {
        $this->admin($r);
        $profiles = $source->profiles();
        // Supply existing graph mapping when migrating an older summary profile.
        foreach ($profiles['profiles'] as $key => &$profile) {
            [$year,$semester] = array_map('intval', explode('-', $key));
            $graph = \Illuminate\Support\Facades\Schema::hasTable('periodic_chart_sources')
                ? \Illuminate\Support\Facades\DB::table('periodic_chart_sources')->where('year',$year)->where('semester',$semester)->first() : null;
            $profile['chart_tab'] ??= $graph->sheet_name ?? 'rekap_Grafik';
            $profile['charts_enabled'] ??= $graph !== null;
            $profile = SakiraSummarySource::withAutomaticAverage($profile);
        }
        unset($profile);
        return response()->json(['profiles'=>$profiles,'revision'=>$source->revision()])->header('Cache-Control','no-store');
    }
    public function data(Request $r, SakiraSummarySource $source)
    {
        $period = $this->period($r); $settings = $source->settingsFor((int)$period['year'], (int)$period['semester']);
        $data = $settings ? $source->snapshot($settings, (int)$period['year'], (int)$period['month']) : ['configured'=>false,'interval'=>60,'metrics'=>[]];
        $data['semester'] = (int)$period['semester'];
        return response()->json($data)->header('Cache-Control','no-store');
    }
    private function preview(array $settings, array $period, SakiraSummarySource $source): array
    {
        $preview = $source->snapshot($settings, (int)$period['year'], (int)$period['month'], true);
        try {
            $preview['chart_table'] = app(\App\Services\SakiraPeriodCharts::class)->verify($settings);
            $preview['chart_error'] = null;
        } catch (\Throwable $error) {
            $preview['chart_error'] = 'Grafik · tab “'.$settings['chart_tab'].'”: '.$error->getMessage();
        }
        return $preview;
    }
    private function previewKey(array $settings, array $period): string
    {
        return 'sakira:verified-period:'.hash('sha256',json_encode([$settings,$period]));
    }
    public function test(Request $r, SakiraSummarySource $source)
    {
        $this->admin($r); $period = $this->period($r); $settings = $this->validated($r);
        $preview = $this->preview($settings,$period,$source);
        \Illuminate\Support\Facades\Cache::put($this->previewKey($settings,$period),$preview,45);
        unset($preview['chart_table']);
        return response()->json($preview)->header('Cache-Control','no-store');
    }
    public function save(Request $r, SakiraSummarySource $source)
    {
        $this->admin($r); $period = $this->period($r); $settings = $this->validated($r);
        $preview = \Illuminate\Support\Facades\Cache::get($this->previewKey($settings,$period)) ?? $this->preview($settings,$period,$source);
        $labels = ['average'=>'Rata-rata Capaian','ports'=>'Capaian Pelabuhan/Bandara','vehicles'=>'Alat Angkut','traffic_people'=>'Orang','goods'=>'Barang','traffic_environment'=>'Lingkungan','documents'=>'Dokumen Kesehatan'];
        $errors = [];
        foreach ($settings['metrics'] as $key=>$metric) {
            if ($metric['enabled'] && !empty($preview['metrics'][$key]['message'])) $errors['metrics.'.$key] = ($labels[$key] ?? $key).' · tab “'.$metric['tab'].'” · '.$metric['range'].': '.$preview['metrics'][$key]['message'];
        }
        if (!empty($preview['chart_error'])) $errors['chart_tab'] = $preview['chart_error'];
        if ($settings['charts_enabled'] && !\Illuminate\Support\Facades\Schema::hasTable('periodic_chart_sources')) $errors['chart_tab'] = 'Tabel sumber grafik belum tersedia. Jalankan migrasi grafik proyek terlebih dahulu.';
        if ($errors) throw ValidationException::withMessages($errors);
        $lock = \Illuminate\Support\Facades\Cache::lock('sakira-summary-settings', 15);
        $lock->block(5, function () use ($r,$source,$settings,$period,$preview) {
            abort_unless(hash_equals($source->revision(),(string)$r->input('revision')),409,'Pengaturan telah berubah. Tutup dan buka ulang pengaturan.');
            \Illuminate\Support\Facades\DB::transaction(function () use ($source,$settings,$period,$preview) {
                if ($settings['charts_enabled']) {
                    $query = \Illuminate\Support\Facades\DB::table('periodic_chart_sources');
                    $existing = (clone $query)->where('year',$period['year'])->where('semester',$period['semester'])->first();
                    $values = ['spreadsheet_id'=>$settings['spreadsheet_id'],'sheet_name'=>$settings['chart_tab'],
                        'live_json'=>json_encode($preview['chart_table'],JSON_THROW_ON_ERROR),'fetched_at'=>now(),'updated_at'=>now()];
                    if ($existing) $query->where('id',$existing->id)->update($values);
                    else $query->insert($values+['year'=>$period['year'],'semester'=>$period['semester'],'created_at'=>now()]);
                    $id = $existing->id ?? \Illuminate\Support\Facades\DB::table('periodic_chart_sources')->where('year',$period['year'])->where('semester',$period['semester'])->value('id');
                    \Illuminate\Support\Facades\Cache::forget('periodic-chart-v2-'.$id.'-'.hash('sha256',$settings['spreadsheet_id'].'|'.$settings['chart_tab']));
                }
                $source->savePeriod($settings,(int)$period['year'],(int)$period['semester']);
            });
        });
        unset($preview['chart_table']);
        return response()->json(['message'=>'Pengaturan berhasil disimpan.','snapshot'=>$preview,'revision'=>$source->revision(),
            'redirect'=>route('dashboard',['year'=>$period['year'],'semester'=>$period['semester']])]);
    }
}
