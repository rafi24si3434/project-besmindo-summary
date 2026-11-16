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
    protected $bobotModel;

    public function __construct()
    {
        $this->kontrakModel        = new KontrakModel();
        $this->kontrakRigModel     = new KontrakRigModel();
        $this->kontrakHistoryModel = new KontrakHistoryModel();
        $this->rigModel            = new RigModel();
        $this->activityLogModel    = new ActivityLogModel();
        $this->bobotModel          = new \App\Models\BobotModel();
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

        $activeTab   = (string)($this->request->getGet('tab') ?? 'kontrak');
        $detailedPos = $this->bobotModel->getDetailedPosList();
        $bobotMap    = $this->bobotModel->getBobotMap();

        $allHistory  = $this->kontrakHistoryModel->getAllHistory();

        // Peta rig yang sedang aktif di kontrak tertentu
        $activeAssignments = $this->kontrakRigModel->db->table('kontrak_rig kr')
            ->select('kr.rig_id, kr.kontrak_id, k.nomor_kontrak, kr.odr')
            ->join('kontrak k', 'k.id = kr.kontrak_id')
            ->where('kr.status', 'Aktif')
            ->get()->getResultArray();

        $assignedRigMap = [];
        foreach ($activeAssignments as $aa) {
            $assignedRigMap[(int)$aa['rig_id']] = [
                'kontrak_id'    => (int)$aa['kontrak_id'],
                'nomor_kontrak' => $aa['nomor_kontrak'],
                'odr'           => (float)$aa['odr'],
            ];
        }

        $allRigAssignments = $this->kontrakModel->getAllRigActiveAssignments();

        $data = [
            'title'              => 'Manajemen Kontrak Rig & Bobot ODR',
            'page_title'         => 'Manajemen Kontrak Payung, Tarif ODR & Bobot Downtime',
            'page_subtitle'      => 'Kelola masa berlaku addendum, alokasi armada, serta pengaturan bobot SBWC (11 Pos) & UNPAID (2 Pos) dengan sinkronisasi otomatis ke seluruh modul',
            'kontrakList'        => $kontrakList,
            'kpiSummary'         => $kpiSummary,
            'rigs'               => $rigs,
            'recentLogs'         => $recentLogs,
            'allHistory'         => $allHistory,
            'assignedRigMap'     => $assignedRigMap,
            'allRigAssignments' => $allRigAssignments,
            'activeTab'          => $activeTab,
            'detailedPos'        => $detailedPos,
            'bobotMap'           => $bobotMap,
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

        // Nilai Kontrak (Clean Numeric)
        $rawNilaiKontrak   = (string)$this->request->getPost('nilai_kontrak');
        $cleanNilaiKontrak = (float)preg_replace('/[^\d]/', '', $rawNilaiKontrak);

        if (strtotime($tanggalSelesai) < strtotime($tanggalMulai)) {
            return redirect()->back()->withInput()->with('error', 'Tanggal selesai kontrak tidak boleh lebih awal dari tanggal mulai.');
        }

        // VALIDASI KETAT ANTI-BENTROK JADWAL RIG (Date Overlap Validation):
        // Formula Overlap: (start_date_baru <= end_date_eksisting) AND (end_date_baru >= start_date_eksisting)
        $rigIds = $this->request->getPost('rig_ids') ?? [];
        if (!is_array($rigIds)) $rigIds = [];
        $rigIds = array_map('intval', $rigIds);

        foreach ($rigIds as $rigId) {
            if ($rigId <= 0) continue;
            $conflict = $this->kontrakModel->cekJadwalBentrokRig($rigId, $tanggalMulai, $tanggalSelesai);
            if ($conflict) {
                $tglMulaiFmt   = date('d/m/Y', strtotime($conflict['tanggal_mulai']));
                $tglSelesaiFmt = date('d/m/Y', strtotime($conflict['tanggal_selesai']));
                return redirect()->back()->withInput()->with('error', 
                    "Gagal menyimpan: Rig {$conflict['kode_rig']} ({$conflict['nama_rig']}) masih terikat pada Kontrak {$conflict['nomor_kontrak']} untuk periode {$tglMulaiFmt} s/d {$tglSelesaiFmt}. Silakan sesuaikan tanggal kontrak atau gunakan fitur Perpanjang/Addendum."
                );
            }
        }

        // Tentukan status awal
        $today = strtotime(date('Y-m-d'));
        $end = strtotime($tanggalSelesai);
        $diffDays = (int)round(($end - $today) / 86400);
        $status = $diffDays < 0 ? 'Expired' : ($diffDays <= 30 ? 'Akan Habis' : 'Aktif');

        // Simpan kontrak
        $kontrakId = $this->kontrakModel->insert([
            'nomor_kontrak'   => $nomorKontrak,
            'nama_kontrak'    => $namaKontrak,
            'nilai_kontrak'   => $cleanNilaiKontrak,
            'klien'           => $klien,
            'tanggal_mulai'   => $tanggalMulai,
            'tanggal_selesai' => $tanggalSelesai,
            'status'          => $status,
            'keterangan'      => $keterangan,
            'created_at'      => date('Y-m-d H:i:s'),
            'updated_at'      => date('Y-m-d H:i:s'),
        ]);

        // Pasangkan Rig yang dipilih
        $rigCount = 0;
        foreach ($rigIds as $rigId) {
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
                $tanggalMulai,
                $tanggalSelesai,
                "Alokasi awal ke kontrak {$nomorKontrak}"
            );
            $rigCount++;
        }

        // Catat riwayat
        $session = session();
        $userId = $session ? $session->get('user_id') : null;

        $fmtNilai = 'Rp ' . number_format($cleanNilaiKontrak, 0, ',', '.');
        $this->kontrakHistoryModel->insert([
            'kontrak_id'     => $kontrakId,
            'nilai_kontrak'  => $cleanNilaiKontrak,
            'tipe_perubahan' => 'BUAT_KONTRAK',
            'judul'          => "Registrasi Kontrak Baru: {$nomorKontrak}",
            'nilai_lama'     => '-',
            'nilai_baru'     => "{$namaKontrak} ({$klien}) - Nilai: {$fmtNilai} ({$rigCount} Rig Terpasang)",
            'keterangan'     => "Periode: {$tanggalMulai} s/d {$tanggalSelesai}. " . $keterangan,
            'user_id'        => $userId,
            'created_at'     => date('Y-m-d H:i:s'),
        ]);

        $this->activityLogModel->insert([
            'user_id'    => $userId,
            'action'     => 'CREATE',
            'modul'      => 'KONTRAK',
            'detail'     => "Menambahkan kontrak payung baru {$nomorKontrak} (Nilai: {$fmtNilai}) dengan {$rigCount} rig.",
            'ip_address' => $this->request->getIPAddress(),
            'user_agent' => (string)$this->request->getUserAgent(),
            'created_at' => date('Y-m-d H:i:s'),
        ]);

        return redirect()->to(base_url('master-kontrak'))->with('success', "Kontrak {$nomorKontrak} (Nilai: {$fmtNilai}) berhasil ditambahkan dan {$rigCount} armada rig berhasil dipasangkan tanpa bentrok jadwal!");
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

        // Validasi Anti-Bentrok Jadwal Rig saat perpanjangan (cek apakah beririsan dengan kontrak lain milik rig terpasang)
        $assignedRigs = $this->kontrakRigModel->where('kontrak_id', $kontrakId)->where('status', 'Aktif')->findAll();
        foreach ($assignedRigs as $ar) {
            $conflict = $this->kontrakModel->cekJadwalBentrokRig((int)$ar['rig_id'], $tglSelesaiLama, $tanggalSelesaiBaru, $kontrakId);
            if ($conflict) {
                $tglMulaiFmt   = date('d/m/Y', strtotime($conflict['tanggal_mulai']));
                $tglSelesaiFmt = date('d/m/Y', strtotime($conflict['tanggal_selesai']));
                return redirect()->back()->withInput()->with('error', 
                    "Gagal memperpanjang kontrak: Rig {$conflict['kode_rig']} ({$conflict['nama_rig']}) terdaftar pada Kontrak {$conflict['nomor_kontrak']} untuk periode {$tglMulaiFmt} s/d {$tglSelesaiFmt} yang bertabrakan dengan rentang perpanjangan baru."
                );
            }
        }

        // Nilai Kontrak Baru jika ada penyesuaian pagu/addendum
        $rawNilaiBaru = (string)$this->request->getPost('nilai_kontrak_baru');
        $cleanNilaiBaru = $rawNilaiBaru !== '' ? (float)preg_replace('/[^\d]/', '', $rawNilaiBaru) : (float)($kontrak['nilai_kontrak'] ?? 0);

        // Hitung status baru
        $today = strtotime(date('Y-m-d'));
        $end = strtotime($tanggalSelesaiBaru);
        $diffDays = (int)round(($end - $today) / 86400);
        $statusBaru = $diffDays < 0 ? 'Expired' : ($diffDays <= 30 ? 'Akan Habis' : 'Aktif');

        // Update tanggal selesai dan nilai kontrak
        $this->kontrakModel->update($kontrakId, [
            'tanggal_selesai' => $tanggalSelesaiBaru,
            'nilai_kontrak'   => $cleanNilaiBaru,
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

        // Validasi Anti-Bentrok Jadwal Rig
        foreach ($rigIds as $rigId) {
            $rigId = (int)$rigId;
            if ($rigId <= 0) continue;
            $conflict = $this->kontrakModel->cekJadwalBentrokRig($rigId, $kontrak['tanggal_mulai'], $kontrak['tanggal_selesai'], $kontrakId);
            if ($conflict) {
                $tglMulaiFmt   = date('d/m/Y', strtotime($conflict['tanggal_mulai']));
                $tglSelesaiFmt = date('d/m/Y', strtotime($conflict['tanggal_selesai']));
                return redirect()->back()->with('error', 
                    "Gagal memasangkan rig: Rig {$conflict['kode_rig']} ({$conflict['nama_rig']}) masih terikat pada Kontrak {$conflict['nomor_kontrak']} untuk periode {$tglMulaiFmt} s/d {$tglSelesaiFmt}."
                );
            }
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
        $detail['nilai_kontrak_formatted'] = 'Rp ' . number_format((float)($detail['nilai_kontrak'] ?? 0), 0, ',', '.');
        $allRigs = $this->rigModel->getRigAktif();
        $assignments = $this->kontrakModel->getAllRigActiveAssignments((int)$id);
        $assignedOther = [];
        foreach ($assignments as $a) {
            $assignedOther[(int)$a['rig_id']] = $a['nomor_kontrak'];
        }

        return $this->response->setJSON([
            'status'         => 'success',
            'data'           => $detail,
            'all_rigs'       => $allRigs,
            'assigned_other' => $assignedOther,
        ]);
    }

    /**
     * Redirect alias untuk tab pengaturan bobot
     */
    public function bobot()
    {
        return redirect()->to(base_url('master-kontrak?tab=bobot'));
    }

    /**
     * Simpan pengaturan bobot 11 pos SBWC dan 2 pos UNPAID
     */
    public function updateBobot()
    {
        $bobotInput = $this->request->getPost('bobot');
        if (!is_array($bobotInput) || empty($bobotInput)) {
            return redirect()->to(base_url('master-kontrak?tab=bobot'))->with('error', 'Tidak ada data bobot yang dikirim.');
        }

        $this->bobotModel->updateBobotBatch($bobotInput);

        $session = session();
        $userId = $session ? $session->get('user_id') : null;

        $this->activityLogModel->insert([
            'user_id'    => $userId,
            'action'     => 'UPDATE',
            'modul'      => 'BOBOT_ODR',
            'detail'     => 'Memperbarui pengaturan bobot tarif SBWC (11 pos) dan UNPAID (2 pos). Seluruh modul direkalkulasi otomatis.',
            'ip_address' => $this->request->getIPAddress(),
            'user_agent' => (string)$this->request->getUserAgent(),
            'created_at' => date('Y-m-d H:i:s'),
        ]);

        return redirect()->to(base_url('master-kontrak?tab=bobot'))
            ->with('success', 'Pengaturan bobot tarif 11 pos SBWC & 2 pos UNPAID berhasil disimpan! Seluruh indikator dan perhitungan revenue di Dashboard, Daily Report, Monthly Report, dan Rekap Tahunan telah otomatis dihitung ulang secara presisi.');
    }

    /**
     * Reset bobot ke standar acuan resmi Excel Oktober 2026
     */
    public function resetBobot()
    {
        $this->bobotModel->resetToExcelDefaults();

        $session = session();
        $userId = $session ? $session->get('user_id') : null;

        $this->activityLogModel->insert([
            'user_id'    => $userId,
            'action'     => 'RESET',
            'modul'      => 'BOBOT_ODR',
            'detail'     => 'Reset bobot ke standar acuan Excel Oktober 2026 (75% / 65% / 0%).',
            'ip_address' => $this->request->getIPAddress(),
            'user_agent' => (string)$this->request->getUserAgent(),
            'created_at' => date('Y-m-d H:i:s'),
        ]);

        return redirect()->to(base_url('master-kontrak?tab=bobot'))
            ->with('success', 'Bobot tarif telah di-reset ke standar acuan resmi Excel Oktober 2026 (SBWC Cuaca/Akses 75%, SBWC Operasional Klien 65%, Unpaid 0%). Seluruh modul telah otomatis disinkronkan.');
    }

    /**
     * API AJAX Simulasi Interaktif Perhitungan Revenue berdasarkan ODR & Bobot
     */
    public function ajaxSimulasiBobot()
    {
        $odr = (float)preg_replace('/[^\d]/', '', (string)$this->request->getPost('odr'));
        if ($odr <= 0) {
            $odr = 108000000;
        }

        $jamOps  = (float)($this->request->getPost('jam_ops') ?? 10);
        $jamMiru = (float)($this->request->getPost('jam_miru') ?? 5);

        $bobotMap = $this->bobotModel->getBobotMap();

        $hourlyOps = $odr / 24.0;
        $hourlyMiru = $hourlyOps * (($bobotMap['miru_rate'] ?? 75.0) / 100.0);

        $sbwcInput = $this->request->getPost('jam_sbwc') ?? [];
        $unpaidInput = $this->request->getPost('jam_unpaid') ?? [];

        $sbwcBreakdown = [];
        $totalSbwcRevenue = 0.0;
        $totalSbwcJam = 0.0;

        foreach ($sbwcInput as $kode => $jam) {
            $j = (float)$jam;
            $pct = (float)($bobotMap[$kode] ?? 65.0);
            $rate = $hourlyOps * ($pct / 100.0);
            $subRev = $j * $rate;
            $totalSbwcRevenue += $subRev;
            $totalSbwcJam += $j;

            $sbwcBreakdown[$kode] = [
                'jam'        => $j,
                'persentase' => $pct,
                'rate_jam'   => $rate,
                'subtotal'   => $subRev,
            ];
        }

        $unpaidBreakdown = [];
        $totalUnpaidJam = 0.0;
        foreach ($unpaidInput as $kode => $jam) {
            $j = (float)$jam;
            $pct = (float)($bobotMap[$kode] ?? 0.0);
            $rate = $hourlyOps * ($pct / 100.0);
            $subRev = $j * $rate;
            $totalUnpaidJam += $j;

            $unpaidBreakdown[$kode] = [
                'jam'        => $j,
                'persentase' => $pct,
                'rate_jam'   => $rate,
                'subtotal'   => $subRev,
            ];
        }

        $revOps  = $jamOps * $hourlyOps;
        $revMiru = $jamMiru * $hourlyMiru;
        $totalJam = $jamOps + $jamMiru + $totalSbwcJam + $totalUnpaidJam;
        $totalRevenue = $revOps + $revMiru + $totalSbwcRevenue;

        return $this->response->setJSON([
            'status' => 'success',
            'data'   => [
                'odr'                => $odr,
                'rate_ops_per_jam'   => $hourlyOps,
                'rate_miru_per_jam'  => $hourlyMiru,
                'rev_ops'            => $revOps,
                'rev_miru'           => $revMiru,
                'sbwc_breakdown'     => $sbwcBreakdown,
                'total_sbwc_jam'     => $totalSbwcJam,
                'total_sbwc_revenue' => $totalSbwcRevenue,
                'unpaid_breakdown'   => $unpaidBreakdown,
                'total_unpaid_jam'   => $totalUnpaidJam,
                'total_jam'          => $totalJam,
                'total_revenue'      => $totalRevenue,
            ]
        ]);
    }
    /**
     * Update Data Kontrak & Kelola Alokasi Rig (Atur Kontrak)
     */
    public function updateKontrak($id)
    {
        $id = (int)$id;
        $kontrak = $this->kontrakModel->find($id);
        if (!$kontrak) {
            return redirect()->to(base_url('master-kontrak'))->with('error', 'Kontrak tidak ditemukan.');
        }

        $rules = [
            'nomor_kontrak'   => 'required|min_length[3]|max_length[100]',
            'nama_kontrak'    => 'required|min_length[3]|max_length[255]',
            'klien'           => 'required|min_length[2]|max_length[100]',
            'tanggal_mulai'   => 'required|valid_date',
            'tanggal_selesai' => 'required|valid_date',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', 'Validasi gagal: Harap periksa nomor kontrak, nama, klien, dan tanggal.');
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

        // Hitung status baru berdasarkan threshold 30 hari
        $today = strtotime(date('Y-m-d'));
        $end = strtotime($tanggalSelesai);
        $diffDays = (int)round(($end - $today) / 86400);
        $statusBaru = $diffDays < 0 ? 'Expired' : ($diffDays <= 30 ? 'Akan Habis' : 'Aktif');

        // Deteksi perubahan data pokok untuk dicatat ke riwayat
        $changes = [];
        if ($kontrak['nomor_kontrak'] !== $nomorKontrak) {
            $changes[] = "Nomor: {$kontrak['nomor_kontrak']} -> {$nomorKontrak}";
        }
        if ($kontrak['nama_kontrak'] !== $namaKontrak) {
            $changes[] = "Nama diperbarui";
        }
        if ($kontrak['tanggal_selesai'] !== $tanggalSelesai) {
            $changes[] = "Selesai: {$kontrak['tanggal_selesai']} -> {$tanggalSelesai}";
        }

        // Nilai Kontrak Baru
        $rawNilaiKontrak   = (string)$this->request->getPost('nilai_kontrak');
        $cleanNilaiKontrak = (float)preg_replace('/[^\d]/', '', $rawNilaiKontrak);

        if ((float)($kontrak['nilai_kontrak'] ?? 0) != $cleanNilaiKontrak) {
            $changes[] = "Nilai Kontrak: Rp " . number_format((float)($kontrak['nilai_kontrak'] ?? 0), 0, ',', '.') . " -> Rp " . number_format($cleanNilaiKontrak, 0, ',', '.');
        }

        // Kelola alokasi rig (pasang / lepas)
        $selectedRigIds = $this->request->getPost('rig_ids') ?? [];
        if (!is_array($selectedRigIds)) $selectedRigIds = [];
        $selectedRigIds = array_map('intval', $selectedRigIds);

        // VALIDASI KETAT ANTI-BENTROK JADWAL RIG:
        // Cek setiap rig yang dipilih terhadap kontrak aktif lain (kecuali kontrak ini sendiri)
        foreach ($selectedRigIds as $rigId) {
            if ($rigId <= 0) continue;
            $conflict = $this->kontrakModel->cekJadwalBentrokRig($rigId, $tanggalMulai, $tanggalSelesai, $id);
            if ($conflict) {
                $tglMulaiFmt   = date('d/m/Y', strtotime($conflict['tanggal_mulai']));
                $tglSelesaiFmt = date('d/m/Y', strtotime($conflict['tanggal_selesai']));
                return redirect()->back()->withInput()->with('error', 
                    "Gagal memperbarui kontrak: Rig {$conflict['kode_rig']} ({$conflict['nama_rig']}) masih terikat pada Kontrak {$conflict['nomor_kontrak']} untuk periode {$tglMulaiFmt} s/d {$tglSelesaiFmt}. Silakan sesuaikan tanggal kontrak atau gunakan fitur Perpanjang/Addendum."
                );
            }
        }

        // Update data tabel kontrak
        $this->kontrakModel->update($id, [
            'nomor_kontrak'   => $nomorKontrak,
            'nama_kontrak'    => $namaKontrak,
            'nilai_kontrak'   => $cleanNilaiKontrak,
            'klien'           => $klien,
            'tanggal_mulai'   => $tanggalMulai,
            'tanggal_selesai' => $tanggalSelesai,
            'status'          => $statusBaru,
            'keterangan'      => $keterangan,
            'updated_at'      => date('Y-m-d H:i:s'),
        ]);

        // Ambil rig yang saat ini terpasang di kontrak ini
        $currentAssignments = $this->kontrakRigModel->where('kontrak_id', $id)->findAll();
        $currentRigIds = array_map('intval', array_column($currentAssignments, 'rig_id'));

        // Rig baru / tetap dicentang: pasangkan dengan anti-bentrok
        foreach ($selectedRigIds as $rigId) {
            if ($rigId <= 0) continue;
            $rawOdr = $this->request->getPost('odr_' . $rigId);
            $cleanOdr = (int)preg_replace('/[^\d]/', '', (string)$rawOdr);
            if ($cleanOdr <= 0) {
                $rigData = $this->rigModel->find($rigId);
                $cleanOdr = (int)($rigData['odr'] ?? 0);
            }
            $this->kontrakRigModel->pasangRig(
                $id,
                $rigId,
                $cleanOdr,
                $tanggalMulai,
                $tanggalSelesai,
                "Penugasan ke kontrak {$nomorKontrak}"
            );
        }

        // Rig yang sebelumnya terpasang namun sekarang tidak dicentang: lepaskan
        foreach ($currentRigIds as $cRigId) {
            if (!in_array($cRigId, $selectedRigIds)) {
                $this->kontrakRigModel->lepasRig($id, $cRigId);
                $changes[] = "Rig #{$cRigId} dilepas";
            }
        }

        // Catat ke kontrak_history jika ada perubahan
        $session = session();
        $userId = $session ? $session->get('user_id') : null;

        if (!empty($changes)) {
            $this->kontrakHistoryModel->insert([
                'kontrak_id'     => $id,
                'nilai_kontrak'  => $cleanNilaiKontrak,
                'tipe_perubahan' => 'EDIT_KONTRAK',
                'judul'          => "Pembaruan Kontrak: {$nomorKontrak}",
                'nilai_lama'     => "{$kontrak['nomor_kontrak']} ({$kontrak['tanggal_selesai']})",
                'nilai_baru'     => "{$nomorKontrak} ({$tanggalSelesai})",
                'keterangan'     => "Perubahan: " . implode('; ', $changes) . ". " . $keterangan,
                'user_id'        => $userId,
                'created_at'     => date('Y-m-d H:i:s'),
            ]);
        }

        $this->activityLogModel->insert([
            'user_id'    => $userId,
            'action'     => 'UPDATE',
            'modul'      => 'KONTRAK',
            'detail'     => "Memperbarui kontrak {$nomorKontrak} beserta alokasi armadanya.",
            'ip_address' => $this->request->getIPAddress(),
            'user_agent' => (string)$this->request->getUserAgent(),
            'created_at' => date('Y-m-d H:i:s'),
        ]);

        return redirect()->to(base_url('master-kontrak'))->with('success', "Kontrak {$nomorKontrak} berhasil diperbarui beserta seluruh alokasi armada rig-nya!");
    }

}
