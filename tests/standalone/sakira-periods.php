<?php
namespace Illuminate\Support\Facades {
    class Storage {
        public static array $files = [];
        public static function disk($name) { return new self; }
        public function exists($path) { return isset(self::$files[$path]); }
        public function get($path) { return self::$files[$path]; }
        public function put($path, $value) { self::$files[$path] = $value; return true; }
        public function move($from, $to) { self::$files[$to] = self::$files[$from]; unset(self::$files[$from]); return true; }
        public function delete($path) { unset(self::$files[$path]); }
    }
}
namespace {
    require __DIR__.'/../../app/Services/SakiraSummarySource.php';
    function config($name, $default = null) { return $name === 'sakira_sheets.year' ? 2026 : $default; }
    function check($value, $message) { if (!$value) throw new \RuntimeException($message); }
    $source = new \App\Services\SakiraSummarySource;
    $legacy = ['spreadsheet_id'=>'first','metrics'=>['vehicles'=>['unit'=>'kapal']]];
    \Illuminate\Support\Facades\Storage::$files['sakira/summary-source.json'] = json_encode($legacy);
    check($source->settingsFor(2026,1) === $legacy, 'Legacy source preserved');
    check($source->settingsFor(2026,2) === null, 'Semester 2 must start empty');
    $revision = $source->revision();
    $second = ['spreadsheet_id'=>'second','metrics'=>['vehicles'=>['unit'=>'kg']]];
    $source->savePeriod($second,2026,2);
    check($source->settings() === $second, 'New active source');
    check($source->settingsFor(2026,1) === $legacy, 'Other semester preserved');
    check($source->revision() !== $revision, 'Revision changes');
    check($source->activePeriod() === ['year'=>2026,'semester'=>2], 'Active period persisted');
    $source->savePeriod($legacy,2027,1);
    check($source->settingsFor(2026,2) === $second, 'Different year preserved');
    check(count(\Illuminate\Support\Facades\Storage::$files) === 1, 'No temporary files remain');
    echo "PASS: 8 period isolation and migration checks\n";
}
