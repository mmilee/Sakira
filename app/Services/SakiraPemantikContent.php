<?php
namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\File;

final class SakiraPemantikContent
{
    public static function defaults(): array
    {
        return ['title' => 'Dokumen Pemantauan PEMANTIK', 'description' => 'Pantau target, pelaksanaan kegiatan, dan tindak lanjut program kesehatan melalui dokumen PEMANTIK.'];
    }

    public static function validDocumentUrl(?string $url): bool
    {
        if ($url === null || trim($url) === '') return true;
        $parts = parse_url(trim($url));
        return is_array($parts) && ($parts['scheme'] ?? '') === 'https'
            && in_array(strtolower($parts['host'] ?? ''), ['drive.google.com', 'docs.google.com'], true)
            && !isset($parts['user']) && !isset($parts['pass']) && !isset($parts['port']);
    }

    public function all(): array
    {
        $path = storage_path('app/sakira/pemantik-content.json');
        return is_file($path) ? json_decode(file_get_contents($path), true, 512, JSON_THROW_ON_ERROR) : [];
    }

    public function save(int $year, array $data): void
    {
        Cache::lock('sakira-pemantik-content', 10)->block(5, function () use ($year, $data) {
            $all = $this->all();
            $all[(string) $year] = ['title' => $data['document_title'], 'description' => $data['description']];
            $path = storage_path('app/sakira/pemantik-content.json');
            File::ensureDirectoryExists(dirname($path));
            File::replace($path, json_encode($all, JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE));
        });
    }
}
