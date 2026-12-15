<?php
// Self-check: resolveWellDateTime() + aturan completeJob (end >= start).
define('FCPATH', __DIR__ . '/../public/');
define('ENVIRONMENT', 'development');
define('CI_DEBUG', true);
require __DIR__ . '/../vendor/autoload.php';
$paths = new \Config\Paths();
require $paths->systemDirectory . '/Boot.php';
\CodeIgniter\Boot::bootConsole($paths);

$ctl = new \App\Controllers\DailyReport();
$ref = new ReflectionMethod($ctl, 'resolveWellDateTime');
$ref->setAccessible(true);

$ok = 0; $fail = 0;
$check = function (string $label, bool $cond) use (&$ok, &$fail) {
    echo ($cond ? '  OK   ' : '  FAIL ') . $label . "\n";
    $cond ? $ok++ : $fail++;
};

$check('valid datetime', $ref->invoke($ctl, '2026-12-05', '08:30') === '2026-12-05 08:30:00');
$check('tanggal mustahil -> null', $ref->invoke($ctl, '2026-02-30', '08:30') === null);
$check('jam 24:00 -> null', $ref->invoke($ctl, '2026-12-05', '24:00') === null);
$check('jam kosong -> null', !$ref->invoke($ctl, '2026-12-05', ''));
$check('tanggal kosong -> null', !$ref->invoke($ctl, '', '08:30'));

$s = $ref->invoke($ctl, '2026-12-05', '08:00');
$e = $ref->invoke($ctl, '2026-12-05', '07:59');
$check('selesai < mulai ditolak', $e < $s);
$check('selesai >= mulai lolos', $ref->invoke($ctl, '2026-12-06', '02:00') >= $s);
$check('selesai == mulai lolos (0 jam)', $ref->invoke($ctl, '2026-12-05', '08:00') === $s);

$db = \Config\Database::connect('default');
$check('kolom start_datetime ada', in_array('start_datetime', $db->getFieldNames('daily_report')));
$check('kolom end_datetime ada', in_array('end_datetime', $db->getFieldNames('daily_report')));
// Data legacy tanpa jam_mulai memang dibiarkan NULL (bukan 00:00 palsu).
$bad = $db->query("SELECT COUNT(*) c FROM daily_report
    WHERE start_datetime IS NOT NULL AND (jam_mulai IS NULL OR jam_mulai <= '00:00:00')")->getRowArray();
$check('tidak ada start_datetime palsu 00:00', (int)$bad['c'] === 0);

echo "\n" . ($fail === 0 ? "SEMUA CHECK LULUS ($ok)" : "$fail CHECK GAGAL") . "\n";
exit($fail === 0 ? 0 : 1);
