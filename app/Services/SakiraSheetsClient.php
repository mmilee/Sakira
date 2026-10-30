<?php
namespace App\Services;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

final class SakiraSheetsClient
{
    private function token(): string
    {
        $path = config('sakira_sheets.credentials');
        if (!is_file($path) || !is_readable($path)) throw new \RuntimeException('Berkas akun layanan Google belum tersedia. Ikuti PETUNJUK-GOOGLE-SHEETS.txt.');
        $credentials = json_decode(file_get_contents($path), true, 512, JSON_THROW_ON_ERROR);
        if (($credentials['type'] ?? '') !== 'service_account' || !isset($credentials['client_email'], $credentials['private_key'])) throw new \RuntimeException('Format akun layanan Google tidak valid.');
        return Cache::remember('sakira-google-token-'.hash('sha256', file_get_contents($path)), now()->addMinutes(50), function () use ($credentials) {
            $encode = fn($value) => rtrim(strtr(base64_encode(json_encode($value, JSON_THROW_ON_ERROR)), '+/', '-_'), '=');
            $time = time();
            $payload = $encode(['alg'=>'RS256','typ'=>'JWT']).'.'.$encode(['iss'=>$credentials['client_email'], 'scope'=>'https://www.googleapis.com/auth/spreadsheets.readonly', 'aud'=>'https://oauth2.googleapis.com/token', 'iat'=>$time,'exp'=>$time+3600]);
            if (!openssl_sign($payload, $signature, $credentials['private_key'], OPENSSL_ALGO_SHA256)) throw new \RuntimeException('Kunci akun layanan tidak dapat digunakan.');
            $jwt = $payload.'.'.rtrim(strtr(base64_encode($signature), '+/', '-_'), '=');
            $response = Http::asForm()->timeout(25)->post('https://oauth2.googleapis.com/token', ['grant_type'=>'urn:ietf:params:oauth:grant-type:jwt-bearer','assertion'=>$jwt]);
            if (!$response->successful() || !$response->json('access_token')) throw new \RuntimeException('Autentikasi Google gagal. Periksa akun layanan dan jam server.');
            return $response->json('access_token');
        });
    }

    public function tabs(string $id): array
    {
        if (!preg_match('/\A[A-Za-z0-9_-]+\z/D', $id)) throw new \RuntimeException('ID Google Sheets tidak valid.');
        $response = Http::withToken($this->token())->timeout(30)->get('https://sheets.googleapis.com/v4/spreadsheets/'.$id.'?fields=sheets(properties(sheetId,title))');
        if (!$response->successful()) throw new \RuntimeException('Daftar tab Google Sheets belum dapat dibaca (HTTP '.$response->status().'). Periksa akses Viewer akun layanan pada file ini.');
        $sheets = $response->json('sheets');
        if (!is_array($sheets) || !$sheets) throw new \RuntimeException('Daftar tab Google Sheets tidak tersedia.');
        return array_map(fn ($sheet) => $sheet['properties'], $sheets);
    }

    public function read(array $ranges, string $render = 'UNFORMATTED_VALUE', ?string $spreadsheetId = null): array
    {
        $id = $spreadsheetId ?? (string)config('sakira_sheets.spreadsheet_id');
        if (!preg_match('/^[a-zA-Z0-9_-]+$/', $id)) throw new \RuntimeException('ID Google Sheets tidak valid.');
        $query = 'valueRenderOption='.rawurlencode($render);
        foreach ($ranges as $range) $query .= '&ranges='.rawurlencode($range);
        $response = Http::withToken($this->token())->timeout(30)->get('https://sheets.googleapis.com/v4/spreadsheets/'.$id.'/values:batchGet?'.$query);
        if (!$response->successful()) {
            $message = (string)$response->json('error.message', '');
            $hint = match ($response->status()) {
                400 => str_contains($message, 'not supported for this document')
                    ? 'File masih berformat Excel. Pilih File > Save as Google Sheets dan gunakan ID file baru.'
                    : (str_contains($message, 'Unable to parse range') ? 'Nama tab sumber tidak sesuai. Periksa empat tab rincian pada petunjuk.' : 'Permintaan ditolak. Periksa format Google Sheets dan struktur tab sumber.'),
                403 => 'Periksa Google Sheets API dan akses Viewer akun layanan pada file baru.',
                404 => 'File tidak ditemukan atau tidak dapat diakses. Periksa ID file baru dan akses Viewer.',
                429 => 'Batas permintaan Google tercapai. Coba lagi setelah beberapa menit.',
                default => 'Pembacaan belum berhasil. Periksa jaringan dan coba kembali.',
            };
            throw new \RuntimeException('Pembacaan Google Sheets gagal (HTTP '.$response->status().'). '.$hint);
        }
        $values = $response->json('valueRanges');
        if (!is_array($values) || count($values) !== count($ranges)) throw new \RuntimeException('Respons Google Sheets tidak lengkap. Data lama dipertahankan.');
        return array_map(fn($range) => $range['values'] ?? [], $values);
    }
}
