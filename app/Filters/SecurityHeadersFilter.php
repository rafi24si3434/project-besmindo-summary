<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

/**
 * SecurityHeadersFilter — Enterprise HTTP Security Headers Middleware
 *
 * Menerapkan standar proteksi OWASP Secure Headers pada seluruh respon HTTP:
 * - Anti-Clickjacking (X-Frame-Options)
 * - Anti-MIME Sniffing (X-Content-Type-Options)
 * - Cross-Site Scripting Filter (X-XSS-Protection)
 * - Referrer Information Protection (Referrer-Policy)
 * - Hardware Feature Lockdown (Permissions-Policy)
 * - Server Fingerprint Masking (Menghapus header X-Powered-By)
 *
 * PT. Besmindo Materi Sewatama
 */
class SecurityHeadersFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        // nothing
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // 1. Cegah serangan Clickjacking: Izinkan rendering frame hanya dari origin yang sama
        $response->setHeader('X-Frame-Options', 'SAMEORIGIN');

        // 2. Cegah MIME Sniffing: Paksa browser mematuhi Content-Type yang dideklarasikan
        $response->setHeader('X-Content-Type-Options', 'nosniff');

        // 3. Aktifkan XSS Filter bawaan browser legacy
        $response->setHeader('X-XSS-Protection', '1; mode=block');

        // 4. Lindungi informasi referer saat navigasi antar origin
        $response->setHeader('Referrer-Policy', 'strict-origin-when-cross-origin');

        // 5. Batasi akses ke hardware sensitif yang tidak dibutuhkan oleh SIMOR BMS
        $response->setHeader('Permissions-Policy', 'camera=(), microphone=(), geolocation=(), payment=(), usb=(), display-capture=()');

        // 6. Cegah eksekusi otomatis file download di browser lawas
        $response->setHeader('X-Download-Options', 'noopen');

        // 7. Blokir pemuatan resource Adobe Flash / PDF cross-domain
        $response->setHeader('X-Permitted-Cross-Domain-Policies', 'none');

        // 8. Terapkan HSTS jika koneksi menggunakan HTTPS
        if ($request->isSecure()) {
            $response->setHeader('Strict-Transport-Security', 'max-age=31536000; includeSubDomains; preload');
        }

        // 9. Hapus header X-Powered-By agar penyerang tidak dapat mengidentifikasi versi PHP
        $response->removeHeader('X-Powered-By');
        if (function_exists('header_remove')) {
            @header_remove('X-Powered-By');
        }

        return $response;
    }
}
