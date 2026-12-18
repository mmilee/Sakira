<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class IkkVerifikasiController extends Controller
{
    public const TEAMS = [
        'surveilans' => 'Tim Kerja Surveilans dan Penindakan Pelanggaran Kekarantinaan Kesehatan dan Tim Kerja Pengawasan Faktor Risiko Kesehatan Orang, Kegawatdaruratan, dan Situasi Khusus.',
        'angkut-barang' => 'Tim Kerja Pengawasan Faktor Risiko Kesehatan Alat Angkut dan Barang.',
        'lingkungan' => 'Tim Kerja Pengawasan Faktor Risiko Kesehatan Lingkungan.',
        'layanan-publik' => 'Tim Kerja Layanan Publik dan Zona Integritas Subbagian Administrasi Umum.',
    ];

    private function isAdmin(Request $request): bool
    {
        return (bool) ($request->user()?->is_admin || $request->user()?->can('manage-kinerja'));
    }

    private function authorizeOwnTeamOrAdmin(Request $request, string $teamKey): void
    {
        $user = $request->user();
        abort_unless($user, 401);
        if ($this->isAdmin($request)) {
            return;
        }
        abort_unless($user->isTeamAccount() && $user->team_key === $teamKey, 403,
            'Akun tim hanya dapat mengunggah atau menghapus laporan milik timnya sendiri.');
    }

    public function index(Request $request): View
    {
        // Halaman publik/read-only. Tombol tindakan hanya dirender untuk akun yang berwenang.
        $data = $request->validate(['year' => ['nullable', 'integer', 'between:2025,2100']]);
        $year = (int) ($data['year'] ?? now()->year);
        $records = DB::table('ikk_monthly_validations')->where('year', $year)->get()
            ->keyBy(fn ($row) => $row->team_key.'-'.$row->month);
        return view('monev.ikk-verifikasi', [
            'year' => $year,
            'availableYears' => collect(range(2025, 2029))->merge(DB::table('monev_documents')->where('category', 'ikk-tim-kerja')->pluck('year'))->map(fn ($value) => (int) $value)->push($year)->unique()->sortDesc()->values(),
            'teams' => self::TEAMS,
            'months' => [1=>'Januari',2=>'Februari',3=>'Maret',4=>'April',5=>'Mei',6=>'Juni',7=>'Juli',8=>'Agustus',9=>'September',10=>'Oktober',11=>'November',12=>'Desember'],
            'records' => $records,
            'isAdmin' => $this->isAdmin($request),
            'myTeamKey' => $request->user()?->team_key,
        ]);
    }

    public function upload(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'year' => ['required','integer','between:2025,2100'],
            'team_key' => ['required','in:surveilans,angkut-barang,lingkungan,layanan-publik'],
            'month' => ['required','integer','between:1,12'],
            'report_pdf' => ['required','file','mimes:pdf','max:20480'],
        ]);
        $this->authorizeOwnTeamOrAdmin($request, $data['team_key']);
        $key = ['year'=>(int)$data['year'],'team_key'=>$data['team_key'],'month'=>(int)$data['month']];
        $old = DB::table('ikk_monthly_validations')->where($key)->first();
        if ($old?->file_path) Storage::disk('public')->delete($old->file_path);
        $path = $request->file('report_pdf')->store('ikk-verifikasi/'.$data['year'].'/'.$data['team_key'], 'public');
        DB::table('ikk_monthly_validations')->updateOrInsert($key, [
            'status'=>'pending','file_path'=>$path,'original_filename'=>$request->file('report_pdf')->getClientOriginalName(),
            'file_size'=>$request->file('report_pdf')->getSize(),'requested_by'=>$request->user()->id,
            'validated_by'=>null,'validated_at'=>null,'rejection_reason'=>null,
            'updated_at'=>now(),'created_at'=>$old?->created_at ?? now(),
        ]);
        return back()->with('success','PDF berhasil diunggah. Status menjadi Diproses.');
    }

    public function deleteFile(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'year'=>['required','integer','between:2025,2100'],
            'team_key'=>['required','in:surveilans,angkut-barang,lingkungan,layanan-publik'],
            'month'=>['required','integer','between:1,12'],
        ]);
        $this->authorizeOwnTeamOrAdmin($request, $data['team_key']);
        $key=['year'=>(int)$data['year'],'team_key'=>$data['team_key'],'month'=>(int)$data['month']];
        $record=DB::table('ikk_monthly_validations')->where($key)->first();
        abort_unless($record,404);
        if ($record->file_path) Storage::disk('public')->delete($record->file_path);
        DB::table('ikk_monthly_validations')->where($key)->update([
            'status'=>'incomplete','file_path'=>null,'original_filename'=>null,'file_size'=>null,
            'requested_by'=>null,'validated_by'=>null,'validated_at'=>null,'rejection_reason'=>null,'updated_at'=>now(),
        ]);
        return back()->with('success','File PDF dihapus. Status kembali menjadi Belum Lengkap.');
    }

    public function validateMonth(Request $request): RedirectResponse
    {
        $user = $request->user();
        abort_unless($user, 401);
        // Validasi hanya boleh dilakukan akun Tim Kerja untuk timnya sendiri.
        // Admin mengelola sistem, tetapi tidak otomatis menjadi validator laporan.
        abort_unless($user->isTeamAccount(), 403, 'Validasi laporan hanya dapat dilakukan oleh akun Tim Kerja.');

        $data=$request->validate([
            'year'=>['required','integer','between:2025,2100'],
            'team_key'=>['required','in:surveilans,angkut-barang,lingkungan,layanan-publik'],
            'month'=>['required','integer','between:1,12'],
            'decision'=>['required','in:valid,rejected,pending'],
            'rejection_reason'=>['nullable','string','max:2000'],
        ]);
        abort_unless($user->team_key === $data['team_key'], 403,
            'Akun tim hanya dapat menetapkan status laporan timnya sendiri.');

        if ($data['decision'] === 'rejected') {
            validator($data, ['rejection_reason'=>['required','string','max:2000']])->validate();
        }
        $key=['year'=>(int)$data['year'],'team_key'=>$data['team_key'],'month'=>(int)$data['month']];
        $record=DB::table('ikk_monthly_validations')->where($key)->first();
        abort_unless($record && $record->file_path, 422, 'Belum ada PDF yang dapat diperiksa.');
        DB::table('ikk_monthly_validations')->where($key)->update([
            'status'=>$data['decision'],
            'validated_by'=>$user->id,
            'validated_at'=>$data['decision']==='valid'?now():null,
            'rejection_reason'=>$data['decision']==='rejected'?$data['rejection_reason']:null,
            'updated_at'=>now(),
        ]);
        $message = match ($data['decision']) {
            'valid' => 'Laporan disetujui dan dinyatakan Valid.',
            'rejected' => 'Laporan ditolak. Tim dapat mengunggah revisi PDF.',
            default => 'Status laporan diubah menjadi Diproses.',
        };
        return back()->with('success', $message);
    }
}
