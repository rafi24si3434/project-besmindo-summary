<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use App\Models\ActivityLogModel;
use Config\Services;

/**
 * RateLimiterFilter — Intelligent Traffic Throttling & Anti-DDoS Middleware
 *
 * Mencegah serangan brute-force, scraping liar, dan DoS pada level filter
 * sebelum request membebani Controller maupun Database.
 *
 * PT. Besmindo Materi Sewatama
 */
class RateLimiterFilter implements FilterInterface
{
    /**
     * Definisi aturan pembatasan laju trafik per rute:
     * [ 'prefix_uri' => [ 'capacity' => max_request, 'seconds' => window_time_in_seconds, 'name' => tier_label ] ]
     */
    protected array $rateRules = [
        // 1. Rute Otentikasi Login (Maksimal 15 request per 60 detik per IP)
        'login' => [
            'capacity' => 15,
            'seconds'  => 60,
            'name'     => 'AUTH_LOGIN',
        ],
        // 2. Rute Pembaruan Password (Maksimal 10 request per 60 detik per IP)
        'akun/password' => [
            'capacity' => 10,
            'seconds'  => 60,
            'name'     => 'PASSWORD_UPDATE',
        ],
        // 3. Rute Ekspor Dokumen Berat / Excel (Maksimal 20 request per 60 detik per IP)
        'export' => [
            'capacity' => 20,
            'seconds'  => 60,
            'name'     => 'EXPORT_EXCEL',
        ],
    ];

    /**
     * Kapasitas default untuk request POST (transaksi modifikasi data)
     */
    protected int $postCapacity = 120; // 120 request per 60 detik
    protected int $postSeconds  = 60;

    /**
     * Kapasitas default untuk seluruh request publik (mencegah scraper berkecepatan tinggi)
     */
    protected int $globalCapacity = 300; // 300 request per 60 detik
    protected int $globalSeconds  = 60;

    public function before(RequestInterface $request, $arguments = null)
    {
        $throttler = Services::throttler();
        $ipAddress = (string)$request->getIPAddress();
        $uriPath   = trim((string)$request->getUri()->getPath(), '/');
        $method    = strtoupper((string)$request->getMethod());

        // Cari aturan spesifik berdasarkan prefix URI
        $matchedRule = null;
        foreach ($this->rateRules as $prefix => $rule) {
            if ($uriPath === $prefix || str_starts_with($uriPath, $prefix . '/')) {
                $matchedRule = $rule;
                break;
            }
        }

        // Tentukan kunci throttle, kapasitas, dan jendela waktu
        if ($matchedRule !== null) {
            $key      = 'rl_' . $matchedRule['name'] . '_' . md5($ipAddress);
            $capacity = $matchedRule['capacity'];
            $seconds  = $matchedRule['seconds'];
            $tierName = $matchedRule['name'];
        } elseif ($method === 'POST') {
            $key      = 'rl_POST_' . md5($ipAddress);
            $capacity = $this->postCapacity;
            $seconds  = $this->postSeconds;
            $tierName = 'GLOBAL_POST';
        } else {
            $key      = 'rl_GLOBAL_' . md5($ipAddress);
            $capacity = $this->globalCapacity;
            $seconds  = $this->globalSeconds;
            $tierName = 'GLOBAL_GET';
        }

        // Jalankan pengecekan token bucket
        if ($throttler->check($key, $capacity, $seconds) === false) {
            $waitSec = max(1, (int)$throttler->getTokenTime());
            return $this->handleRateExceeded($request, $tierName, $waitSec);
        }

        return null;
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // nothing
    }

    /**
     * Tangani kondisi ketika limit terlampaui (HTTP 429 Too Many Requests)
     */
    protected function handleRateExceeded(RequestInterface $request, string $tierName, int $waitSec): ResponseInterface
    {
        $ipAddress = (string)$request->getIPAddress();
        $uriPath   = (string)$request->getUri()->getPath();

        $logDesc = sprintf(
            "Rate limit terlampaui pada tier '%s' di rute '%s' dari IP %s. Akses ditahan selama %d detik.",
            $tierName,
            $uriPath,
            $ipAddress,
            $waitSec
        );

        ActivityLogModel::record('SECURITY', 'RATE_LIMIT_EXCEEDED', $logDesc);
        log_message('warning', "SIMOR RATE LIMIT: " . $logDesc);

        $response = Services::response();
        $response->setStatusCode(429);
        $response->setHeader('Retry-After', (string)$waitSec);

        // Jika request via AJAX / Fetch
        if ($request->isAJAX() || stripos((string)$request->getHeaderLine('Accept'), 'application/json') !== false) {
            return $response->setJSON([
                'status'      => 'error',
                'code'        => 429,
                'error'       => 'TOO_MANY_REQUESTS',
                'message'     => "Terlalu banyak permintaan ke server. Silakan tunggu {$waitSec} detik sebelum mencoba kembali.",
                'retry_after' => $waitSec,
                'tier'        => $tierName,
            ]);
        }

        // Jika request pada halaman login, redirect dengan flash error ramah pengguna
        if ($uriPath === 'login') {
            return redirect()->to(base_url('login'))->with(
                'error',
                "Terlalu banyak percobaan akses ke sistem dari IP Anda. Demi keamanan akun, silakan tunggu {$waitSec} detik sebelum mencoba kembali."
            );
        }

        // Tampilan HTML 429 informatif
        $html = view('errors/html/error_400', [
            'message' => "Terlalu banyak permintaan (Rate limit exceeded pada {$tierName}). Silakan tunggu {$waitSec} detik sebelum melanjutkan operasi.",
        ]);

        return $response->setBody($html);
    }
}
