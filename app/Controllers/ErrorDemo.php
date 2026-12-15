<?php

namespace App\Controllers;

/**
 * Preview halaman error (404/500/403/400) untuk inspeksi visual.
 * Hanya aktif sebagai endpoint preview; halaman showcase notifikasi dihapus.
 */
class ErrorDemo extends BaseController
{
    public function show404()
    {
        return view('errors/html/error_404', [
            'message' => 'Halaman atau modul yang Anda minta tidak terdaftar pada radar SIMOR.',
        ]);
    }

    public function show500()
    {
        return view('errors/html/production');
    }

    public function show403()
    {
        return view('errors/html/error_403');
    }

    public function show400()
    {
        return view('errors/html/error_400', [
            'message' => 'Parameter permintaan telemetri yang dikirimkan tidak valid atau korup.',
        ]);
    }
}
