<?php
define('FCPATH', __DIR__ . '/../public/');
define('ENVIRONMENT', 'development');
define('CI_DEBUG', true);
require __DIR__ . '/../vendor/autoload.php';
$paths = new \Config\Paths();
require $paths->systemDirectory . '/Boot.php';
\CodeIgniter\Boot::bootConsole($paths);

$base = 'http://localhost:8080';
$jar  = tempnam(sys_get_temp_dir(), 'ck') . '.txt';

function req(string $url, string $jar, ?array $post = null, bool $follow = true): array
{
    $ch = curl_init($url);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true, CURLOPT_COOKIEJAR => $jar, CURLOPT_COOKIEFILE => $jar,
        CURLOPT_FOLLOWLOCATION => $follow, CURLOPT_TIMEOUT => 60,
    ]);
    if ($post !== null) { curl_setopt($ch, CURLOPT_POST, true); curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($post)); }
    $body = curl_exec($ch);
    $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    return [$code, (string)$body];
}
function token(string $html): string { preg_match('/name="csrf_simor_token"\s+value="([^"]+)"/', $html, $m); return $m[1] ?? ''; }

[$_, $loginHtml] = req("$base/login", $jar);
$t = token($loginHtml);
[$_, $body] = req("$base/login", $jar, ['csrf_simor_token' => $t, 'username' => 'admin', 'password' => 'admin123']);
if (stripos($body, 'login') !== false && strlen($body) < 120000) { echo "LOGIN GAGAL\n"; exit(1); }

$fail = 0;
$check = function (string $label, bool $cond) use (&$fail) {
    echo ($cond ? '  OK   ' : '  FAIL ') . $label . "\n";
    $cond ?: $fail++;
};

// 1. Buat well uji via form create (rig 9, Des 2026).
[$_, $form] = req("$base/daily-report/tambah/9/12/2026", $jar);
$csrf = token($form);
[$_, $after] = req("$base/daily-report/simpan", $jar, [
    'csrf_simor_token' => $csrf, 'rig_id' => 9, 'bulan' => 12, 'tahun' => 2026,
    'no_well' => 999, 'nama_lokasi_input' => 'ZZ TEST COMPLETE JOB', 'lokasi_id' => 0,
    'jarak' => '1', 'status_job' => 'JOB PROGRESS',
    'tanggal_mulai' => '2026-12-05', 'jam_mulai' => '08:00', 'redirect_action' => 'log_harian',
]);

$db = \Config\Database::connect('default');
$well = $db->table('daily_report')
    ->where('rig_id', 9)->where('no_well', 999)->where('bulan', 12)->where('tahun', 2026)
    ->orderBy('id', 'DESC')->get()->getRowArray();
$check('well uji dibuat', !empty($well));
if (!$well) { echo "abort\n"; exit(1); }
$id = (int)$well['id'];
$check('start_datetime tersimpan', $well['start_datetime'] === '2026-12-05 08:00:00');
$check('end_datetime NULL saat dibuat', $well['end_datetime'] === null);
$check('status default JOB PROGRESS', strtoupper($well['status_job']) === 'JOB PROGRESS');

// 2. Complete dengan jam sebelum start -> ditolak, status tetap progress.
[, $logPage] = req("$base/daily-report/log-harian/9/12/2026?well_id=$id", $jar);
req("$base/daily-report/complete/$id", $jar, [
    'csrf_simor_token' => token($logPage), 'tanggal_selesai' => '2026-12-05', 'jam_selesai' => '07:00',
]);
$afterBad = $db->table('daily_report')->where('id', $id)->get()->getRowArray();
$check('complete sebelum start ditolak (status tak berubah)', strtoupper($afterBad['status_job']) !== 'JOB COMPLETED');
$check('end_datetime tetap NULL', $afterBad['end_datetime'] === null);

// 3. Complete valid -> JOB COMPLETED + end_datetime.
[, $page] = req("$base/daily-report/log-harian/9/12/2026?well_id=$id", $jar);
req("$base/daily-report/complete/$id", $jar, [
    'csrf_simor_token' => token($page), 'tanggal_selesai' => '2026-12-07', 'jam_selesai' => '17:45',
]);
$done = $db->table('daily_report')->where('id', $id)->get()->getRowArray();
$check('status jadi JOB COMPLETED', strtoupper($done['status_job']) === 'JOB COMPLETED');
$check('end_datetime tersimpan', $done['end_datetime'] === '2026-12-07 17:45:00');
$dur = ($done['start_datetime'] && $done['end_datetime'])
    ? round((strtotime($done['end_datetime']) - strtotime($done['start_datetime'])) / 3600, 2) : null;
$check("durasi aktual = 57.75 jam (aktual: $dur)", $dur === 57.75);

// 4. Complete ulang -> ditolak.
req("$base/daily-report/complete/$id", $jar, [
    'csrf_simor_token' => token($page), 'tanggal_selesai' => '2026-12-08', 'jam_selesai' => '10:00',
]);
$again = $db->table('daily_report')->where('id', $id)->get()->getRowArray();
$check('complete ulang tidak menimpa end_datetime', $again['end_datetime'] === '2026-12-07 17:45:00');

// Cleanup.
$db->table('daily_report_dt')->where('daily_report_id', $id)->delete();
$db->table('daily_report_log')->where('daily_report_id', $id)->delete();
$db->table('daily_report')->where('id', $id)->delete();
$check('cleanup baris uji', $db->table('daily_report')->where('id', $id)->countAllResults() === 0);

echo "\n" . ($fail === 0 ? "ALUR COMPLETE JOB LULUS\n" : "$fail CHECK GAGAL\n");
exit($fail === 0 ? 0 : 1);
