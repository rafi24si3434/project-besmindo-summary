<?php

namespace App\Filters;

use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\Filters\FilterInterface;
use App\Models\UserModel;
use App\Models\ActivityLogModel;

/**
 * AuthFilter — Advanced Session Guard & Authentication Security Middleware
 *
 * Menerapkan kontrol keamanan sesi komprehensif:
 * 1. Verifikasi Otentikasi Pengguna
 * 2. Proteksi Inactivity Timeout (Kedaluwarsa otomatis setelah 2 jam tidak ada aktivitas)
 * 3. User-Agent Fingerprint Binding (Mencegah pencurian / pembajakan session cookie)
 * 4. Rotasi ID Sesi Berkala (Mencegah Session Fixation)
 * 5. Verifikasi Integritas Akun di Pangkalan Data
 *
 * PT. Besmindo Materi Sewatama
 */
class AuthFilter implements FilterInterface
{
    /**
     * Batas waktu tidak ada aktivitas sebelum sesi otomatis ditutup (dalam detik)
     * 7200 detik = 2 jam
     */
    protected int $idleTimeoutSeconds = 7200;

    /**
     * Interval rotasi ID sesi untuk mencegah Session Fixation (dalam detik)
     * 1800 detik = 30 menit
     */
    protected int $sessionRotateInterval = 1800;

    /**
     * Interval pemeriksaan integritas akun ke database (dalam detik)
     * 600 detik = 10 menit
     */
    protected int $accountVerifyInterval = 600;

    public function before(RequestInterface $request, $arguments = null)
    {
        $session = session();

        // 1. Verifikasi Status Login Dasar
        if (!$session->get('is_logged_in') || !$session->get('user_id')) {
            if ($request->isAJAX()) {
                return service('response')->setStatusCode(401)->setJSON([
                    'status'  => 'error',
                    'code'    => 401,
                    'message' => 'Sesi Anda telah berakhir. Silakan login kembali.',
                ]);
            }
            return redirect()->to(base_url('login'))->with('error', 'Silakan login terlebih dahulu untuk mengakses sistem.');
        }

        $now      = time();
        $username = (string)$session->get('username');
        $userId   = (int)$session->get('user_id');

        // 2. Proteksi Inactivity Timeout (Idle Session Expiration)
        $lastActivity = (int)$session->get('last_activity');
        if ($lastActivity > 0 && ($now - $lastActivity) > $this->idleTimeoutSeconds) {
            ActivityLogModel::record(
                'AUTH',
                'SESSION_TIMEOUT',
                "Sesi operasional user '{$username}' kedaluwarsa secara otomatis karena tidak ada aktivitas selama 2 jam."
            );
            $session->destroy();

            if ($request->isAJAX()) {
                return service('response')->setStatusCode(401)->setJSON([
                    'status'  => 'error',
                    'code'    => 401,
                    'message' => 'Sesi telah kedaluwarsa karena tidak ada aktivitas selama 2 jam.',
                ]);
            }
            return redirect()->to(base_url('login'))->with(
                'error',
                'Sesi kerja Anda telah kedaluwarsa karena tidak ada aktivitas selama 2 jam. Silakan login kembali demi keamanan data operasional.'
            );
        }

        // Perbarui timestamp aktivitas terakhir
        $session->set('last_activity', $now);

        // 3. User-Agent Fingerprint Binding (Anti-Session Hijacking)
        $currentUaHash = md5((string)$request->getHeaderLine('User-Agent'));
        $storedUaHash  = $session->get('session_ua_hash');

        if (!empty($storedUaHash) && $currentUaHash !== $storedUaHash) {
            $ipAddress = (string)$request->getIPAddress();
            ActivityLogModel::record(
                'SECURITY',
                'SESSION_HIJACK_BLOCKED',
                "Terdeteksi anomali User-Agent pada sesi aktif user '{$username}' dari IP {$ipAddress}. Sesi ditutup paksa."
            );
            log_message('critical', "POTENTIAL SESSION HIJACK: User '{$username}' UA mismatch from IP {$ipAddress}");

            $session->destroy();

            if ($request->isAJAX()) {
                return service('response')->setStatusCode(403)->setJSON([
                    'status'  => 'error',
                    'code'    => 403,
                    'message' => 'Terdeteksi anomali pada token sesi Anda. Akses ditutup demi keamanan.',
                ]);
            }
            return redirect()->to(base_url('login'))->with(
                'error',
                'Terdeteksi perubahan identitas browser pada sesi aktif Anda. Sesi ditutup demi keamanan akun operasional Anda.'
            );
        }

        // Jika hash UA belum tersimpan (sesi lama sebelum upgrade), inisialisasi sekarang
        if (empty($storedUaHash)) {
            $session->set('session_ua_hash', $currentUaHash);
        }

        // 4. Rotasi ID Sesi Berkala (Anti-Session Fixation)
        $lastRotate = (int)$session->get('session_rotated_at');
        if ($lastRotate === 0) {
            $session->set('session_rotated_at', $now);
        } elseif (($now - $lastRotate) > $this->sessionRotateInterval) {
            $session->regenerate(true);
            $session->set('session_rotated_at', $now);
        }

        // 5. Verifikasi Integritas Akun di Pangkalan Data Berkala
        $lastUserCheck = (int)$session->get('session_user_checked_at');
        if (($now - $lastUserCheck) > $this->accountVerifyInterval) {
            try {
                $userModel = new UserModel();
                $user = $userModel->find($userId);
                if (!$user) {
                    $session->destroy();
                    return redirect()->to(base_url('login'))->with(
                        'error',
                        'Akun pengguna tidak ditemukan atau telah dinonaktifkan oleh administrator.'
                    );
                }
            } catch (\Throwable $e) {
                // Abaikan jika DB sementara sibuk agar tidak memutus sesi normal
            }
            $session->set('session_user_checked_at', $now);
        }

        return null;
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // nothing
    }
}
