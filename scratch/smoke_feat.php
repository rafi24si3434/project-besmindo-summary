<?php
// Smoke test HTTP: halaman Tambah Well Job (cost_center + jam Start/Complete) & Log Harian (card SBWC, section riwayat hilang).
$base = 'http://localhost:8080';
$jar  = tempnam(sys_get_temp_dir(), 'ck') . '.txt';

function req(string $url, string $jar, ?array $post = null, bool $follow = true): array
{
    $ch = curl_init($url);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_COOKIEJAR      => $jar,
        CURLOPT_COOKIEFILE     => $jar,
        CURLOPT_FOLLOWLOCATION => $follow,
        CURLOPT_TIMEOUT        => 60,
    ]);
    if ($post !== null) {
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($post));
    }
    $body = curl_exec($ch);
    $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $err  = curl_error($ch);
    curl_close($ch);
    return [$code, (string)$body, $err];
}

[$code, $loginHtml] = req("$base/login", $jar);
preg_match('/name="csrf_simor_token"\s+value="([^"]+)"/', $loginHtml, $m);
$token = $m[1] ?? '';
if (!$token) { echo "csrf missing\n"; exit(1); }

$loggedIn = false;
for ($attempt = 1; $attempt <= 5 && !$loggedIn; $attempt++) {
    [$code, $body] = req("$base/login", $jar, [
        'csrf_simor_token' => $token, 'username' => 'admin', 'password' => 'admin123',
    ]);
    $loggedIn = strlen($body) > 120000 && stripos($body, 'login') === false;
    if (!$loggedIn) {
        sleep(4);
        [$_, $page] = req("$base/login", $jar);
        preg_match('/name="csrf_simor_token"\s+value="([^"]+)"/', $page, $m);
        $token = $m[1] ?? '';
    }
}
echo "login: " . ($loggedIn ? 'OK' : 'GAGAL') . "\n";
if (!$loggedIn) { exit(1); }

$fail = 0;
$checks = [
    'tambah-well' => ['/daily-report/tambah/9/12/2026', [
        'name="cost_center"', 'name="jam_mulai"', 'name="tanggal_mulai"', 'Durasi rencana',
    ]],
    'log-harian' => ['/daily-report/log-harian/2/10/2026?well_id=5276', [
        'id="recapSbwc"', 'Monitor Neraca 24 Jam', 'openModalCompleteJob',
    ]],
];

foreach ($checks as $name => [$path, $musts]) {
    [$code, $html, $err] = req($base . $path, $jar);
    $issues = [];
    if ($code !== 200) $issues[] = "HTTP $code $err";
    foreach (['Undefined variable', 'Undefined array key', 'Fatal error', 'mysqli_sql_exception', 'Call to undefined', 'Parse error'] as $n) {
        if (stripos($html, $n) !== false) $issues[] = $n;
    }
    foreach ($musts as $needle) {
        if (strpos($html, $needle) === false) $issues[] = "missing: $needle";
    }
    if ($name === 'log-harian' && stripos($html, 'Riwayat Catatan Log Harian') !== false) {
        $issues[] = 'section riwayat masih ada';
    }
    printf("  %-12s HTTP %d  %7d bytes  %s%s\n", $name, $code, strlen($html),
        $issues ? 'WARN' : 'OK', $issues ? '  -> ' . implode(', ', $issues) : '');
    if ($issues) {
        $fail++;
        @mkdir(__DIR__ . '/render');
        file_put_contents(__DIR__ . "/render/feat-$name.html", $html);
    }
}

echo $fail === 0 ? "\nSMOKE FEAT LULUS\n" : "\n$fail SKENARIO GAGAL\n";
exit($fail === 0 ? 0 : 1);
