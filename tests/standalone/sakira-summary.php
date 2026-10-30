<?php
// Jalankan: php tests/standalone/sakira-summary.php (tanpa memuat Laravel).
require __DIR__.'/../../app/Services/SakiraSummaryMath.php';
use App\Services\SakiraSummaryMath as M;
$checks = 0;
function same($actual, $expected): void { global $checks; $checks++; if ($actual !== $expected) throw new RuntimeException('Expected '.var_export($expected,true).', got '.var_export($actual,true)); }
function fails(callable $f): void { global $checks; $checks++; try { $f(); } catch (InvalidArgumentException $e) { return; } throw new RuntimeException('Expected InvalidArgumentException'); }
same(M::number('1.234,56'), 1234.56);
same(M::number('1,234.56','en'), 1234.56);
same(M::number('1.234','en'), 1.234);
same(M::number('1.234','id'), 1234.0);
same(M::number('96,43%'), 96.43);
same(M::number('0'), 0.0);
same(M::number('—'), null);
fails(static function () { M::number('Judul'); });
same(M::column('AZ'),51);
fails(static function () { M::column('BA'); });
$m = ['range'=>'C2:C5','year_column'=>'A','month_column'=>'B','operation'=>'sum','number_format'=>'id'];
$rows = [['Tahun','Bulan','Jumlah'],['2026','Januari','10'],['2026','2','20'],['2027','1','90'],['2026','01','0']];
same(M::aggregate($rows,$m,2026,1),10.0);
same(M::aggregate($rows,$m,2026,0),30.0);
same(M::aggregate($rows,$m,2027,1),90.0);
same(M::aggregate($rows,$m,2025,0),null);
$m['year_column']='';$m['month_column']='';same(M::aggregate($rows,$m,2026,1),120.0);
$m['operation']='value';fails(static function () use ($rows,$m) { M::aggregate($rows,$m,2026,0); });
$m=['range'=>'A1:A7','operation'=>'average7'];$seven=[[100],[100],[100],[100],[100],[100],[70]];
same(M::aggregate($seven,$m,2026,0),670/7);
$seven[6]=[];fails(static function () use ($seven,$m) { M::aggregate($seven,$m,2026,0); });
$m=['range'=>'A1:B5','operation'=>'sum'];fails(static function () use ($m) { M::aggregate([],$m,2026,0); });
$m=['range'=>'A1:A20001','operation'=>'sum'];fails(static function () use ($m) { M::aggregate([],$m,2026,0); });
require __DIR__.'/../../app/Services/SakiraSummarySource.php';
function config($key, $default = null) { return ['sakira_summary.admin_column'=>'role','sakira_summary.admin_value'=>'admin'][$key] ?? $default; }
$admin = new class { public function getAttribute($key) { return $key === 'role' ? 'admin' : null; } };
$viewer = new class { public function getAttribute($key) { return $key === 'role' ? 'viewer' : null; } };
same(\App\Services\SakiraSummarySource::isAdmin($admin), true);
same(\App\Services\SakiraSummarySource::isAdmin($viewer), false);
same(\App\Services\SakiraSummarySource::isAdmin(null), false);
$flagAdmin = new class { public function getAttribute($key) { return $key === 'is_admin' ? 1 : null; } };
$flagViewer = new class { public function getAttribute($key) { return $key === 'is_admin' ? '0' : null; } };
$methodAdmin = new class { public function isAdmin() { return true; } public function getAttribute($key) { return null; } };
same(\App\Services\SakiraSummarySource::isAdmin($flagAdmin), true);
same(\App\Services\SakiraSummarySource::isAdmin($flagViewer), false);
same(\App\Services\SakiraSummarySource::isAdmin($methodAdmin), true);
echo "PASS: $checks checks\n";
