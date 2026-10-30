<?php
namespace App\Http\Controllers;

use App\Services\SakiraMonthlyLink;
use App\Services\SakiraMonthlySync;
use App\Services\SakiraMonthlyMapper;
use App\Services\SakiraSheetsClient;
use Illuminate\Validation\ValidationException;
use Illuminate\Http\Request;

class SakiraMonthlyLinkController extends Controller
{
    public function update(Request $request, SakiraMonthlyLink $link, SakiraMonthlySync $sync, SakiraSheetsClient $client, SakiraMonthlyMapper $mapper)
    {
        abort_unless($request->user() && $request->user()->can('manage-kinerja'), 403, 'Hanya admin yang dapat mengubah tautan.');
        $data = $request->validateWithBag('nv9Link', [
            'nv9_sheet_year' => ['required', 'integer', 'between:2000,2100'],
            'nv9_sheet_semester' => ['required', 'integer', 'in:1,2'],
            'nv9_sheet_url' => ['nullable', 'string', 'max:2048', function ($attribute, $value, $fail) {
                if (!SakiraMonthlyLink::validUrl(trim((string) $value))) $fail('Masukkan tautan Google Sheets yang benar, diawali https://docs.google.com/spreadsheets/d/.');
            }],
        ]);
        $url = trim((string) ($data['nv9_sheet_url'] ?? ''));
        $semester = (int) $data['nv9_sheet_semester'];
        if ($url !== '') {
            preg_match('~/spreadsheets/d/([A-Za-z0-9_-]+)~', $url, $matches);
            try {
                // Validate and import the candidate before publishing the new link.
                $sync->syncSemester($client, $mapper, $matches[1], (int) $data['nv9_sheet_year'], $semester, $url);
            } catch (\Throwable $error) {
                throw ValidationException::withMessages(['nv9_sheet_url' => SakiraMonthlySync::safeError($error)])->errorBag('nv9Link');
            }
        }
        $link->save((int) $data['nv9_sheet_semester'], $url, (int) $data['nv9_sheet_year']);
        $message = 'Semester '.($semester === 1 ? 'I' : 'II').($url !== '' ? ': tautan tersimpan dan data telah diperbarui.' : ': tautan dihapus; data tidak ditampilkan.');
        return back()->with('nv9_link_success', $message);
    }
}
