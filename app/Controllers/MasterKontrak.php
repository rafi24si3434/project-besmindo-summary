<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\KontrakModel;
use App\Models\KontrakRigModel;
use App\Models\KontrakHistoryModel;
use App\Models\RigModel;
use App\Models\ActivityLogModel;
use App\Models\MonthlySummaryModel;

class MasterKontrak extends BaseController
{
    protected $kontrakModel;
    protected $kontrakRigModel;
    protected $kontrakHistoryModel;
    protected $rigModel;
    protected $activityLogModel;

    public function __construct()
    {
        $this->kontrakModel        = new KontrakModel();
        $this->kontrakRigModel     = new KontrakRigModel();
        $this->kontrakHistoryModel = new KontrakHistoryModel();
        $this->rigModel            = new RigModel();
        $this->activityLogModel    = new ActivityLogModel();
    }

    /**
     * Halaman Utama Manajemen Kontrak Rig
     */
    public function index()
    {
        $kontrakList = $this->kontrakModel->getKontrakWithRigs();
        $kpiSummary  = $this->kontrakModel->getKpiSummary();
        $rigs        = $this->rigModel->getRigAktif();
        $recentLogs  = $this->kontrakHistoryModel->getRecentHistory(12);

        $data = [
            'title'         => 'Manajemen Kontrak Rig & Sinkronisasi ODR',
            'page_title'    => 'Manajemen Kontrak Payung & Tarif ODR Rig',
            'page_subtitle' => 'Kelola durasi kontrak armada, masa berlaku addendum, alokasi rig, serta sinkronisasi otomatis tarif ODR ke seluruh modul',
            'kontrakList'   => $kontrakList,
            'kpiSummary'    => $kpiSummary,
            'rigs'          => $rigs,
            'recentLogs'    => $recentLogs,
        ];

        return view('master_kontrak/index', $data);
    }

    /**
     * Tambah Kontrak Baru + Pasangkan Rig
     */
    public function simpan()
    {
        $rules = [
            'nomor_kontrak'   => 'required|min_length[3]|max_length[100]',
            'nama_kontrak'    => 'required|min_length[3]|max_length[255]',
            'klien'           => 'required|min_length[2]|max_length[100]',
            'tanggal_mulai'   => 'required|valid_date',
            'tanggal_selesai' => 'required|valid_date',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', 'Validasi gagal: Harap periksa kembali nomor kontrak, nama, klien, dan tanggal.');
        }

        $nomorKontrak   = trim((string)$this->request->getPost('nomor_kontrak'));
        $namaKontrak    = trim((string)$this->request->getPost('nama_kontrak'));
        $klien          = trim((string)$this->request->getPost('klien'));
        $tanggalMulai   = (string)$this->request->getPost('tanggal_mulai');
        $tanggalSelesai = (string)$this->request->getPost('tanggal_selesai');
        $keterangan     = trim((string)$this->request->getPost('keterangan'));

        if (strtotime($tanggalSelesai) < strtotime($tanggalMulai)) {
            return redirect()->back()->withInput()->with('error', 'Tanggal selesai kontrak tidak boleh lebih awal dari tanggal mulai.');
        }

        // Tentukan status awal
        $today = strtotime(date('Y-m-d'));
        $end = strtotime($tanggalSelesai);
        $diffDays = (int)round(($end - $today) / 86400);
        $status = $diffDays < 0 ? 'Expired' : ($diffDays <= 60 ? 'Akan Habis' : 'Aktif');

        // Simpan kontrak
        $kontrakId = $this->kontrakModel->insert([
            'nomor_kontrak'   => $nomorKontrak,
            'nama_kontrak'    => $namaKontrak,
            'klien'           => $klien,
            'tanggal_mulai'   => $tanggalMulai,
            'tanggal_selesai' => $tanggalSelesai,
            'status'          => $status,
            'keterangan'      => $keterangan,
            'created_at'      => date('Y-m-d H:i:s'),
            'updated_at'      => date('Y-m-d H:i:s'),
        ]);

        // Pasangkan Rig yang dipilih
        $rigIds = $this->request->getPost('rig_ids') ?? [];
        $rigCount = 0;

        if (is_array($rigIds) && !empty($rigIds)) {
            foreach ($rigIds as $rigId) {
                $rigId = (int)$rigId;
                if ($rigId <= 0) continue;

                $rawOdr = $this->request->getPost('odr_' . $rigId);
                $cleanOdr = (int)preg_replace('/[^\d]/', '', (string)$rawOdr);

                // Jika ODR tidak diinput di form, gunakan ODR master rig yang ada
                if ($cleanOdr <= 0) {
                    $rigData = $this->rigModel->find($rigId);
                    $cleanOdr = (int)($rigData['odr'] ?? 0);
                }

                $this->kontrakRigModel->pasangRig(
                    $kontrakId,
                    $rigId,
                    $cleanOdr,
                    $tanggalMulai,
                    $tanggalSelesai,
                    "Alokasi awal ke kontrak {$nomorKontrak}"
                );
                $rigCount++;
            }
        }

        // Catat riwayat
        $session = session();
        $userId = $session ? $session->get('user_id') : null;

        $this->kontrakHistoryModel->insert([
            'kontrak_id'     => $kontrakId,
            'tipe_perubahan' => 'BUAT_KONTRAK',
            'judul'          => "Registrasi Kontrak Baru: {$nomorKontrak}",
            'nilai_lama'     => '-',
            'nilai_baru'     => "{$namaKontrak} ({$klien}) - {$rigCount} Rig Terpasang",
            'keterangan'     => "Periode: {$tanggalMulai} s/d {$tanggalSelesai}. " . $keterangan,
            'user_id'        => $userId,
            'created_at'     => date('Y-m-d H:i:s'),
        ]);

        $this->activityLogModel->insert([
            'user_id'    => $userId,
            'action'     => 'CREATE',
            'modul'      => 'KONTRAK',
            'detail'     => "Menambahkan kontrak payung baru {$nomorKontrak} dengan {$rigCount} rig.",
            'ip_address' => $this->request->getIPAddress(),
            'user_agent' => (string)$this->request->getUserAgent(),
            'created_at' => date('Y-m-d H:i:s'),
        ]);

        return redirect()->to(base_url('master-kontrak'))->with('success', "Kontrak {$nomorKontrak} berhasil ditambahkan dan {$rigCount} armada rig berhasil dipasangkan!");
    }

    /**
     * Perpanjang Kontrak (Renewal / Addendum)
     */
    public function perpanjang()
    {
        $kontrakId = (int)$this->request->getPost('kontrak_id');
        $kontrak   = $this->kontrakModel->find($kontrakId);

        if (!$kontrak) {
            return redirect()->to(base_url('master-kontrak'))->with('error', 'Kontrak tidak ditemukan.');
        }

        $rules = [
            'nomor_addendum'       => 'required|min_length[3]|max_length[100]',
            'tanggal_selesai_baru' => 'required|valid_date',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', 'Validasi gagal: Harap isi nomor addendum dan tanggal selesai baru yang valid.');
        }

        $nomorAddendum       = trim((string)$this->request->getPost('nomor_addendum'));
        $tanggalSelesaiBaru  = (string)$this->request->getPost('tanggal_selesai_baru');
        $keteranganAddendum  = trim((string)$this->request->getPost('keterangan_addendum'));

        $tglSelesaiLama = $kontrak['tanggal_selesai'];

        if (strtotime($tanggalSelesaiBaru) <= strtotime($tglSelesaiLama)) {
            return redirect()->back()->withInput()->with('error', "Tanggal perpanjangan ({$tanggalSelesaiBaru}) harus lebih panjang dari tanggal selesai saat ini ({$tglSelesaiLama}).");
        }

        // Hitung status baru
        $today = strtotime(date('Y-m-d'));
        $end = strtotime($tanggalSelesaiBaru);
        $diffDays = (int)round(($end - $today) / 86400);
        $statusBaru = $diffDays < 0 ? 'Expired' : ($diffDays <= 60 ? 'Akan Habis' : 'Aktif');

        // Update tanggal selesai kontrak
        $this->kontrakModel->update($kontrakId, [
            'tanggal_selesai' => $tanggalSelesaiBaru,
            'status'          => $statusBaru,
            'updated_at'      => date('Y-m-d H:i:s'),
        ]);

        // Update seluruh rig yang terpasang pada kontrak ini
        $this->kontrakRigModel->where('kontrak_id', $kontrakId)
            ->set([
                'tanggal_selesai' => $tanggalSelesaiBaru,
                'status'          => $statusBaru,
                'updated_at'      => date('Y-m-d H:i:s'),
            ])
            ->update();

        // Periksa apakah ada penyesuaian ODR pada addendum
        $odrUpdates = $this->request->getPost('odr_rig') ?? [];
        $odrLogText = [];
        if (is_array($odrUpdates)) {
            foreach ($odrUpdates as $rigId => $rawVal) {
                $rigId = (int)$rigId;
                $cleanVal = (int)preg_replace('/[^\d]/', '', (string)$rawVal);
                if ($cleanVal > 0) {
                    $this->kontrakRigModel->syncOdrKeSemuaModul(
                        $rigId,
                        $cleanVal,
                        $kontrakId,
                        "Penyesuaian ODR melalui Addendum {$nomorAddendum}"
                    );
                    $odrLogText[] = "Rig #{$rigId}: Rp " . number_format($cleanVal, 0, ',', '.');
                }
            }
        }

        // Catat riwayat
        $session = session();
        $userId = $session ? $session->get('user_id') : null;

        $desc = "Perpanjangan kontrak dari {$tglSelesaiLama} menjadi {$tanggalSelesaiBaru}.";
        if (!empty($odrLogText)) {
            $desc .= " Penyesuaian ODR: " . implode(', ', $odrLogText) . ".";
        }
        if (!empty($keteranganAddendum)) {
            $desc .= " Catatan: {$keteranganAddendum}";
        }

        $this->kontrakHistoryModel->insert([
            'kontrak_id'     => $kontrakId,
            'tipe_perubahan' => 'ADDENDUM_PERPANJANGAN',
            'judul'          => "Addendum Perpanjangan: {$nomorAddendum}",
            'nilai_lama'     => "Berakhir: {$tglSelesaiLama}",
            'nilai_baru'     => "Diperpanjang: {$tanggalSelesaiBaru}",
            'keterangan'     => $desc,
            'user_id'        => $userId,
            'created_at'     => date('Y-m-d H:i:s'),
        ]);

        $this->activityLogModel->insert([
            'user_id'    => $userId,
            'action'     => 'UPDATE',
            'modul'      => 'KONTRAK',
            'detail'     => "Perpanjangan kontrak {$kontrak['nomor_kontrak']} via addendum {$nomorAddendum} s/d {$tanggalSelesaiBaru}.",
            'ip_address' => $this->request->getIPAddress(),
            'user_agent' => (string)$this->request->getUserAgent(),
            'created_at' => date('Y-m-d H:i:s'),
        ]);

        return redirect()->to(base_url('master-kontrak'))->with('success', "Kontrak {$kontrak['nomor_kontrak']} berhasil diperpanjang hingga {$tanggalSelesaiBaru} melalui Addendum {$nomorAddendum}!");
    }

    /**
     * Update Tarif ODR Rig dan Sinkronkan Otomatis ke Seluruh Modul
     */
    public function updateOdr()
    {
        $kontrakId = (int)$this->request->getPost('kontrak_id');
        $rigId     = (int)$this->request->getPost('rig_id');
        $rawOdr    = (string)$this->request->getPost('odr');
        $cleanOdr  = (int)preg_replace('/[^\d]/', '', $rawOdr);
        $alasan    = trim((string)$this->request->getPost('alasan'));

        if ($rigId <= 0 || $cleanOdr <= 0) {
            return redirect()->back()->with('error', 'Nilai tarif ODR tidak valid atau armada rig belum dipilih.');
        }

        $rig = $this->rigModel->find($rigId);
        if (!$rig) {
            return redirect()->back()->with('error', 'Armada rig tidak ditemukan.');
        }

        $success = $this->kontrakRigModel->syncOdrKeSemuaModul(
            $rigId,
            $cleanOdr,
            $kontrakId > 0 ? $kontrakId : null,
            !empty($alasan) ? $alasan : "Perubahan tarif ODR armada {$rig['kode']} via Modul Manajemen Kontrak"
        );

        if ($success) {
            $formattedOdr = 'Rp ' . number_format($cleanOdr, 0, ',', '.');
            return redirect()->to(base_url('master-kontrak'))->with('success', "Tarif ODR {$rig['kode']} berhasil diubah menjadi {$formattedOdr} dan seluruh perhitungan ODR di Dashboard, Daily Report, Monthly Report, serta Rekap Tahunan telah otomatis dihitung ulang!");
        } else {
            return redirect()->back()->with('error', 'Gagal memperbarui nilai ODR armada rig.');
        }
    }

    /**
     * Pasangkan Rig Tambahan ke Kontrak yang Ada
     */
    public function pasangRig()
    {
        $kontrakId = (int)$this->request->getPost('kontrak_id');
        $kontrak   = $this->kontrakModel->find($kontrakId);

        if (!$kontrak) {
            return redirect()->back()->with('error', 'Kontrak tidak ditemukan.');
        }

        $rigIds = $this->request->getPost('rig_ids') ?? [];
        if (!is_array($rigIds) || empty($rigIds)) {
            return redirect()->back()->with('error', 'Harap pilih minimal 1 armada rig untuk dipasangkan.');
        }

        $addedCount = 0;
        foreach ($rigIds as $rigId) {
            $rigId = (int)$rigId;
            if ($rigId <= 0) continue;

            $rawOdr = $this->request->getPost('odr_' . $rigId);
            $cleanOdr = (int)preg_replace('/[^\d]/', '', (string)$rawOdr);

            if ($cleanOdr <= 0) {
                $rigData = $this->rigModel->find($rigId);
                $cleanOdr = (int)($rigData['odr'] ?? 0);
            }

            $this->kontrakRigModel->pasangRig(
                $kontrakId,
                $rigId,
                $cleanOdr,
                $kontrak['tanggal_mulai'],
                $kontrak['tanggal_selesai'],
                "Penambahan armada ke kontrak {$kontrak['nomor_kontrak']}"
            );
            $addedCount++;
        }

        return redirect()->to(base_url('master-kontrak'))->with('success', "{$addedCount} armada rig berhasil dipasangkan ke Kontrak {$kontrak['nomor_kontrak']}!");
    }

    /**
     * Lepaskan Rig dari Kontrak
     */
    public function lepasRig()
    {
        $kontrakId = (int)$this->request->getPost('kontrak_id');
        $rigId     = (int)$this->request->getPost('rig_id');

        if ($kontrakId <= 0 || $rigId <= 0) {
            return redirect()->back()->with('error', 'Parameter pelepasan rig tidak valid.');
        }

        $this->kontrakRigModel->lepasRig($kontrakId, $rigId);

        return redirect()->to(base_url('master-kontrak'))->with('success', 'Armada rig berhasil dilepaskan dari kontrak.');
    }

    /**
     * Hapus Kontrak
     */
    public function hapus($id)
    {
        $kontrak = $this->kontrakModel->find($id);
        if (!$kontrak) {
            return redirect()->to(base_url('master-kontrak'))->with('error', 'Kontrak tidak ditemukan.');
        }

        // Hapus alokasi rig
        $this->kontrakRigModel->where('kontrak_id', $id)->delete();
        // Hapus history
        $this->kontrakHistoryModel->where('kontrak_id', $id)->delete();
        // Hapus kontrak
        $this->kontrakModel->delete($id);

        $session = session();
        $userId = $session ? $session->get('user_id') : null;

        $this->activityLogModel->insert([
            'user_id'    => $userId,
            'action'     => 'DELETE',
            'modul'      => 'KONTRAK',
            'detail'     => "Menghapus kontrak {$kontrak['nomor_kontrak']} beserta relasi rig-nya.",
            'ip_address' => $this->request->getIPAddress(),
            'user_agent' => (string)$this->request->getUserAgent(),
            'created_at' => date('Y-m-d H:i:s'),
        ]);

        return redirect()->to(base_url('master-kontrak'))->with('success', "Kontrak {$kontrak['nomor_kontrak']} berhasil dihapus.");
    }

    /**
     * API AJAX untuk mengambil data detail kontrak (untuk modal)
     */
    public function getDetailAjax($id)
    {
        $detail = $this->kontrakModel->getDetailKontrak((int)$id);
        if (!$detail) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Kontrak tidak ditemukan']);
        }
        return $this->response->setJSON(['status' => 'success', 'data' => $detail]);
    }
}
