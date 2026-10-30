<?php
namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

/** Read the saved cell values from the online XLSX, without modifying it. */
final class SakiraIkkXlsx
{
    private function token(): string
    {
        $path = config('sakira_sheets.credentials');
        if (!is_string($path) || !is_file($path) || !is_readable($path)) throw new \RuntimeException('Berkas akun layanan Google belum tersedia.');
        $contents = file_get_contents($path);
        $credentials = json_decode($contents, true, 512, JSON_THROW_ON_ERROR);
        if (($credentials['type'] ?? '') !== 'service_account' || empty($credentials['client_email']) || empty($credentials['private_key'])) throw new \RuntimeException('Format akun layanan Google tidak valid.');
        return Cache::remember('sakira-ikk-drive-token-'.hash('sha256', $contents), now()->addMinutes(50), function () use ($credentials) {
            $encode = static fn ($value) => rtrim(strtr(base64_encode(json_encode($value, JSON_THROW_ON_ERROR)), '+/', '-_'), '=');
            $time = time();
            $payload = $encode(['alg' => 'RS256', 'typ' => 'JWT']).'.'.$encode(['iss' => $credentials['client_email'], 'scope' => 'https://www.googleapis.com/auth/drive.readonly', 'aud' => 'https://oauth2.googleapis.com/token', 'iat' => $time, 'exp' => $time + 3600]);
            if (!openssl_sign($payload, $signature, $credentials['private_key'], OPENSSL_ALGO_SHA256)) throw new \RuntimeException('Kunci akun layanan Google tidak dapat digunakan.');
            $jwt = $payload.'.'.rtrim(strtr(base64_encode($signature), '+/', '-_'), '=');
            $response = Http::asForm()->timeout(25)->post('https://oauth2.googleapis.com/token', ['grant_type' => 'urn:ietf:params:oauth:grant-type:jwt-bearer', 'assertion' => $jwt]);
            if (!$response->successful() || !$response->json('access_token')) throw new \RuntimeException('Autentikasi Google gagal.');
            return (string) $response->json('access_token');
        });
    }

    public function isXlsx(string $id): bool
    {
        if (!preg_match('/\A[A-Za-z0-9_-]+\z/D', $id)) throw new \RuntimeException('Tautan file tidak valid.');
        $response = Http::withToken($this->token())->connectTimeout(5)->timeout(15)->get('https://www.googleapis.com/drive/v3/files/'.$id, ['fields'=>'mimeType','supportsAllDrives'=>'true']);
        if (!$response->successful()) throw new \RuntimeException('Jenis file belum dapat dikenali. Pastikan akun layanan memiliki akses Viewer dan Google Drive API aktif (HTTP '.$response->status().').');
        return $response->json('mimeType') === 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet';
    }

    private function xml(string $data): \SimpleXMLElement
    {
        $previous = libxml_use_internal_errors(true);
        try {
            $xml = simplexml_load_string($data, \SimpleXMLElement::class, LIBXML_NONET | LIBXML_NOBLANKS);
            if ($xml === false) throw new \RuntimeException('Struktur XLSX tidak dapat dibaca.');
            return $xml;
        } finally { libxml_clear_errors(); libxml_use_internal_errors($previous); }
    }

    private function entry(\ZipArchive $zip, string $name, int $max): string
    {
        $entry = $zip->statName($name);
        if (!$entry || (int) $entry['size'] > $max) throw new \RuntimeException('Isi XLSX tidak tersedia atau terlalu besar.');
        $body = $zip->getFromName($name);
        if (!is_string($body)) throw new \RuntimeException('Isi XLSX tidak dapat dibaca.');
        return $body;
    }

    public function tabs(string $id): array
    {
        if (!preg_match('/\A[A-Za-z0-9_-]+\z/D', $id)) throw new \RuntimeException('ID Google Drive tidak valid.');
        if (!class_exists(\ZipArchive::class) || !function_exists('simplexml_load_string')) throw new \RuntimeException('Ekstensi PHP zip dan simplexml diperlukan untuk membaca XLSX.');
        return Cache::remember('sakira-ikk-tabs-'.hash('sha256',$id), now()->addSeconds(60), function () use ($id) {
            $response = Http::withToken($this->token())->connectTimeout(5)->timeout(40)->get('https://www.googleapis.com/drive/v3/files/'.$id, ['alt'=>'media','supportsAllDrives'=>'true']);
            if (!$response->successful()) throw new \RuntimeException('Google Drive HTTP '.$response->status().'.');
            $bytes=$response->body();
            if(strlen($bytes)>20*1024*1024)throw new \RuntimeException('Ukuran XLSX melampaui batas 20 MB.');
            $temp=tempnam(sys_get_temp_dir(),'sakira-tabs-');
            if($temp===false)throw new \RuntimeException('File sementara tidak dapat dibuat.');
            $zip=new \ZipArchive;
            try {
                file_put_contents($temp,$bytes);
                if($zip->open($temp)!==true)throw new \RuntimeException('Format file Excel belum dapat dibaca.');
                $workbook=$this->xml($this->entry($zip,'xl/workbook.xml',1024*1024));
                $workbook->registerXPathNamespace('m','http://schemas.openxmlformats.org/spreadsheetml/2006/main');
                $names=[];foreach($workbook->xpath('//m:sheets/m:sheet')?:[] as $sheet)$names[]=(string)$sheet['name'];
                return $names;
            } finally {try{$zip->close();}catch(\Throwable $ignored){}@unlink($temp);}
        });
    }

    public function read(string $id, string $tab = 'Rekap S - II'): array
    {
        if (!preg_match('/\A[A-Za-z0-9_-]+\z/D', $id)) throw new \RuntimeException('ID Google Drive tidak valid.');
        if (!class_exists(\ZipArchive::class) || !function_exists('simplexml_load_string')) throw new \RuntimeException('Ekstensi PHP zip dan simplexml diperlukan untuk membaca XLSX.');
        $response = Http::withToken($this->token())->timeout(40)->get('https://www.googleapis.com/drive/v3/files/'.$id, ['alt' => 'media', 'supportsAllDrives' => 'true']);
        if (!$response->successful()) throw new \RuntimeException('Google Drive HTTP '.$response->status().'.');
        $bytes = $response->body();
        if (strlen($bytes) > 20 * 1024 * 1024) throw new \RuntimeException('Ukuran XLSX melampaui batas 20 MB.');
        $temp = tempnam(sys_get_temp_dir(), 'sakira-ikk-');
        if ($temp === false) throw new \RuntimeException('File sementara tidak dapat dibuat.');
        $zip = new \ZipArchive();
        try {
            if (file_put_contents($temp, $bytes, LOCK_EX) === false || $zip->open($temp) !== true) throw new \RuntimeException('XLSX tidak dapat dibuka.');
            $workbook = $this->xml($this->entry($zip, 'xl/workbook.xml', 1024 * 1024));
            $workbook->registerXPathNamespace('m', 'http://schemas.openxmlformats.org/spreadsheetml/2006/main');
            $relationId = null;
            foreach ($workbook->xpath('//m:sheets/m:sheet') ?: [] as $sheet) {
                if (strtolower(preg_replace('/[^A-Za-z0-9]/','',(string) $sheet['name'])) !== strtolower(preg_replace('/[^A-Za-z0-9]/','',$tab))) continue;
                $attrs = $sheet->attributes('http://schemas.openxmlformats.org/officeDocument/2006/relationships');
                $relationId = (string) $attrs['id']; break;
            }
            if (!$relationId) throw new \RuntimeException('Tab yang dipilih tidak ditemukan di XLSX.');
            $rels = $this->xml($this->entry($zip, 'xl/_rels/workbook.xml.rels', 1024 * 1024));
            $rels->registerXPathNamespace('r', 'http://schemas.openxmlformats.org/package/2006/relationships');
            $target = null;
            foreach ($rels->xpath('//r:Relationship') ?: [] as $rel) {
                if ((string) $rel['Id'] !== $relationId || (string) $rel['TargetMode'] === 'External') continue;
                $target = (string) $rel['Target']; break;
            }
            if (!$target) throw new \RuntimeException('Tab XLSX tidak dapat ditemukan.');
            $target = ltrim($target, '/');
            if (!str_starts_with($target, 'xl/')) $target = 'xl/'.$target;
            if (!preg_match('~\Axl/worksheets/[A-Za-z0-9_.-]+\.xml\z~D', $target)) throw new \RuntimeException('Lokasi tab XLSX tidak valid.');
            $strings = [];
            if ($zip->statName('xl/sharedStrings.xml')) {
                $shared = $this->xml($this->entry($zip, 'xl/sharedStrings.xml', 8 * 1024 * 1024));
                $shared->registerXPathNamespace('m', 'http://schemas.openxmlformats.org/spreadsheetml/2006/main');
                foreach ($shared->xpath('//m:si') ?: [] as $item) {
                    $item->registerXPathNamespace('m', 'http://schemas.openxmlformats.org/spreadsheetml/2006/main');
                    $parts = $item->xpath('.//m:t') ?: [];
                    $strings[] = implode('', array_map(static fn ($part) => (string) $part, $parts));
                }
            }
            $sheet = $this->xml($this->entry($zip, $target, 16 * 1024 * 1024));
            $sheet->registerXPathNamespace('m', 'http://schemas.openxmlformats.org/spreadsheetml/2006/main');
            $result = [];
            foreach ($sheet->xpath('//m:sheetData/m:row') ?: [] as $row) {
                $rowNum = (int) $row['r'];
                if ($rowNum < 1 || $rowNum > 20000) continue;
                $row->registerXPathNamespace('m', 'http://schemas.openxmlformats.org/spreadsheetml/2006/main');
                foreach ($row->xpath('./m:c') ?: [] as $cell) {
                    if (!preg_match('/\A([A-Z]{1,2})([1-9][0-9]*)\z/', (string) $cell['r'], $match)) continue;
                    $col = SakiraSummaryMath::column($match[1]);
                    $type = (string) $cell['t'];
                    if ($type === 'e') continue;
                    $cell->registerXPathNamespace('m', 'http://schemas.openxmlformats.org/spreadsheetml/2006/main');
                    $values = $cell->xpath('./m:v') ?: [];
                    if ($type === 'inlineStr') {
                        $parts = $cell->xpath('.//m:t') ?: [];
                        $value = implode('', array_map(static fn ($part) => (string) $part, $parts));
                    } elseif (!$values) continue; // Formula without a saved value stays empty.
                    elseif ($type === 's') $value = $strings[(int) (string) $values[0]] ?? null;
                    elseif ($type === '' || $type === 'n') $value = is_numeric((string) $values[0]) ? (float) (string) $values[0] : null;
                    else $value = (string) $values[0];
                    if ($value !== null) $result[$rowNum - 1][$col] = $value;
                }
            }
            return $result;
        } finally { $zip->close(); @unlink($temp); }
    }
}
