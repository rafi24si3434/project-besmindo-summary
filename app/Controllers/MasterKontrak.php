<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\KontrakModel;
use App\Models\KontrakRigModel;
use App\Models\KontrakHistoryModel;
use App\Models\RigModel;
use App\Models\ActivityLogModel;
use App\Models\MonthlySummaryModel;
use App\Models\InvoicePipelineModel;
use App\Models\InvoiceRevenueModel;
use App\Models\ProvSumModel;
use App\Models\KontrakBaselineInvoicingModel;
use App\Models\ContractWorkOrderModel;

class MasterKontrak extends BaseController
{
    protected $kontrakModel;
    protected $kontrakRigModel;
    protected $kontrakHistoryModel;
    protected $rigModel;
    protected $activityLogModel;
    protected $bobotModel;
    protected $pipelineModel;
    protected $revenueModel;
    protected $provSumModel;
    protected $baselineInvoicingModel;
    protected $woModel;

    public function __construct()
    {
        $this->kontrakModel           = new KontrakModel();
        $this->kontrakRigModel        = new KontrakRigModel();
        $this->kontrakHistoryModel    = new KontrakHistoryModel();
        $this->rigModel               = new RigModel();
        $this->activityLogModel       = new ActivityLogModel();
        $this->bobotModel             = new \App\Models\BobotModel();
        $this->pipelineModel          = new InvoicePipelineModel();
        $this->revenueModel           = new InvoiceRevenueModel();
        $this->provSumModel           = new ProvSumModel();
        $this->baselineInvoicingModel = new KontrakBaselineInvoicingModel();
        $this->woModel                = new ContractWorkOrderModel();
    }

    /**
     * Halaman Utama Manajemen Kontrak Rig
     */
    public function index()
    {
        $kontrakAktif    = $this->kontrakModel->getKontrakAktif();
        $kontrakArchived = $this->kontrakModel->getKontrakArchived();
        $kpiSummary      = $this->kontrakModel->getKpiSummary();
        $rigs            = $this->rigModel->getRigAktif();
        $recentLogs      = $this->kontrakHistoryModel->getRecentHistory(12);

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

        // ── Data Modul Komersial & Invoicing (Acuan Excel September 2026) ──
        $contractValueList    = $this->baselineInvoicingModel->getContractValueStatusList();
        $executiveTotals      = $this->baselineInvoicingModel->getExecutiveTotals();
        $pipelineList         = $this->pipelineModel->getAllWithDetails();
        $pipelineStageSummary = $this->pipelineModel->getStageSummary();
        $pipelineTotals       = $this->pipelineModel->getTotalSummary();
        $revenueList          = $this->revenueModel->getByBulanTahun(9, 2026);
        $revenueGrandTotal    = $this->revenueModel->getGrandTotal(9, 2026);
        $provSumList          = $this->provSumModel->getAllWithDetails();
        
        // Single Source of Truth: Child Contract Work Orders & Pagu Prov. Sum Status
        $workOrderList        = $this->woModel->getAllWithDetails();
        $woKpi                = $this->woModel->getKpiSummary();
        $provSumKpi           = [
            'total_items'     => count($workOrderList) ?: (int)($this->provSumModel->getKpiSummary()['total_items'] ?? 0),
            'total_pagu'      => $woKpi['total_pagu'],
            'total_invoice'   => $woKpi['total_invoice'],
            'total_remaining' => $woKpi['total_remaining'],
            'active_count'    => $woKpi['active_count'],
            'completed_count' => $woKpi['completed_count'],
            'draft_count'     => $woKpi['draft_count'],
        ];

        $data = [
            'title'                => 'Manajemen Kontrak Rig & Bobot ODR',
            'page_title'           => 'Manajemen Kontrak Payung, Tarif ODR & Bobot Downtime',
            'page_subtitle'        => 'Kelola masa berlaku addendum, alokasi armada, serta pengaturan bobot SBWC (11 Pos) & UNPAID (2 Pos) dengan sinkronisasi otomatis ke seluruh modul',
            'kontrakList'          => $kontrakAktif,
            'kontrakArchived'      => $kontrakArchived,
            'kpiSummary'           => $kpiSummary,
            'rigs'                 => $rigs,
            'recentLogs'           => $recentLogs,
            'allHistory'           => $allHistory,
            'assignedRigMap'       => $assignedRigMap,
            'allRigAssignments'   => $allRigAssignments,
            'activeTab'            => $activeTab,
            'detailedPos'          => $detailedPos,
            'bobotMap'             => $bobotMap,
            // Invoicing Variables
            'contractValueList'    => $contractValueList,
            'executiveTotals'      => $executiveTotals,
            'pipelineList'         => $pipelineList,
            'pipelineStageSummary' => $pipelineStageSummary,
            'pipelineTotals'       => $pipelineTotals,
            'revenueList'          => $revenueList,
            'revenueGrandTotal'    => $revenueGrandTotal,
            'provSumList'          => $provSumList,
            'provSumKpi'           => $provSumKpi,
            'workOrderList'        => $workOrderList,
            'woKpi'                => $woKpi,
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
        $id = (int)$id;
        $detail = $this->kontrakModel->getDetailKontrak($id);
        if (!$detail) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Kontrak tidak ditemukan']);
        }
        $detail['nilai_kontrak_formatted']  = 'Rp ' . number_format((float)($detail['nilai_kontrak'] ?? 0), 0, ',', '.');
        $detail['prov_sum_value_formatted'] = 'Rp ' . number_format((float)($detail['prov_sum_value'] ?? 0), 0, ',', '.');
        $allRigs = $this->rigModel->getRigAktif();
        $assignments = $this->kontrakModel->getAllRigActiveAssignments($id);
        $assignedOther = [];
        foreach ($assignments as $a) {
            $assignedOther[(int)$a['rig_id']] = $a['nomor_kontrak'];
        }

        // Child Contract Work Orders for this Contract
        $workOrders   = $this->woModel->getWorkOrdersByContract($id);
        $budgetImpact = $this->woModel->checkBudgetImpact($id, 0);

        return $this->response->setJSON([
            'status'         => 'success',
            'data'           => $detail,
            'all_rigs'       => $allRigs,
            'assigned_other' => $assignedOther,
            'work_orders'    => $workOrders,
            'budget_impact'  => $budgetImpact,
        ]);
    }

    /**
     * Manual Archive: Selesaikan & Arsipkan Kontrak (Audit-Safe, No Hard Delete)
     */
    public function arsipkan($id)
    {
        $id = (int)$id;
        $reason = (string)($this->request->getPost('archive_reason') ?? 'EOC / Selesai Lebih Awal');
        if (trim($reason) === '') {
            $reason = 'EOC / Selesai Lebih Awal';
        }

        $session = session();
        $userId  = $session ? $session->get('user_id') : null;

        $kontrak = $this->kontrakModel->find($id);
        if (!$kontrak) {
            if ($this->request->isAJAX()) {
                return $this->response->setJSON(['status' => 'error', 'message' => 'Kontrak tidak ditemukan']);
            }
            return redirect()->to(base_url('master-kontrak'))->with('error', 'Kontrak tidak ditemukan.');
        }

        $this->kontrakModel->arsipkanKontrak($id, $reason, $userId);

        $this->activityLogModel->insert([
            'user_id'    => $userId,
            'action'     => 'ARCHIVE',
            'modul'      => 'KONTRAK',
            'detail'     => "Mengarsipkan kontrak {$kontrak['nomor_kontrak']} dengan alasan: {$reason}",
            'ip_address' => $this->request->getIPAddress(),
            'user_agent' => (string)$this->request->getUserAgent(),
            'created_at' => date('Y-m-d H:i:s'),
        ]);

        if ($this->request->isAJAX()) {
            return $this->response->setJSON([
                'status'  => 'success',
                'message' => "Kontrak {$kontrak['nomor_kontrak']} berhasil diselesaikan dan diarsipkan ke Tab Arsip & Riwayat."
            ]);
        }

        return redirect()->to(base_url('master-kontrak?tab=kontrak'))
            ->with('success', "Kontrak {$kontrak['nomor_kontrak']} berhasil diselesaikan dan dipindahkan ke Tab Arsip & Riwayat.");
    }

    /**
     * Restore / Pulihkan Kontrak dari Arsip ke Status Aktif
     */
    public function pulihkan($id)
    {
        $id = (int)$id;
        $session = session();
        $userId  = $session ? $session->get('user_id') : null;

        $kontrak = $this->kontrakModel->find($id);
        if (!$kontrak) {
            return redirect()->to(base_url('master-kontrak?tab=history'))->with('error', 'Kontrak tidak ditemukan.');
        }

        $this->kontrakModel->pulihkanKontrak($id, $userId);

        $this->activityLogModel->insert([
            'user_id'    => $userId,
            'action'     => 'RESTORE',
            'modul'      => 'KONTRAK',
            'detail'     => "Memulihkan kontrak {$kontrak['nomor_kontrak']} dari arsip ke status aktif.",
            'ip_address' => $this->request->getIPAddress(),
            'user_agent' => (string)$this->request->getUserAgent(),
            'created_at' => date('Y-m-d H:i:s'),
        ]);

        return redirect()->to(base_url('master-kontrak?tab=kontrak'))
            ->with('success', "Kontrak {$kontrak['nomor_kontrak']} berhasil dipulihkan kembali ke status aktif!");
    }

    /**
     * Endpoint Data Audit Detail Kontrak (AJAX untuk Modal Audit)
     */
    public function getAuditDetailAjax($id)
    {
        $id = (int)$id;
        $detail = $this->kontrakModel->getDetailKontrak($id);
        if (!$detail) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Kontrak tidak ditemukan']);
        }

        if (!empty($detail['archived_by'])) {
            $user = $this->kontrakModel->db->table('users')->where('id', $detail['archived_by'])->get()->getRowArray();
            $detail['archived_by_name'] = $user['nama_lengkap'] ?? $user['username'] ?? 'Admin';
        } else {
            $detail['archived_by_name'] = 'Sistem Auto-Archive';
        }

        $detail['nilai_kontrak_formatted'] = (float)($detail['nilai_kontrak'] ?? 0) > 0 
            ? 'Rp ' . number_format((float)$detail['nilai_kontrak'], 0, ',', '.') 
            : '-';

        return $this->response->setJSON([
            'status' => 'success',
            'data'   => $detail,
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

    // ═══════════════════════════════════════════════════════════════════
    // ACTION METHODS: MODUL INVOICING & KOMERSIAL (ACUAN EXCEL 2026)
    // ═══════════════════════════════════════════════════════════════════

    /**
     * Simpan proses invoice pipeline baru
     */
    public function simpanPipeline()
    {
        $session = session();
        $userId  = $session ? $session->get('user_id') : null;

        $kontrakId = (int)$this->request->getPost('kontrak_id');
        $rigId     = (int)$this->request->getPost('rig_id');
        $periode   = (string)$this->request->getPost('periode_label');
        $nominal   = (float)$this->request->getPost('nominal');
        $tahap     = (string)$this->request->getPost('tahap');
        $durasi    = (int)($this->request->getPost('durasi_hari_kerja') ?? 0);
        $remark    = (string)($this->request->getPost('remark') ?? '');

        if ($kontrakId <= 0 || $rigId <= 0 || empty($periode) || $nominal <= 0) {
            return redirect()->to(base_url('master-kontrak?tab=pipeline'))
                ->with('error', 'Semua data penagihan pipeline wajib diisi dengan benar.');
        }

        $this->pipelineModel->insert([
            'kontrak_id'        => $kontrakId,
            'rig_id'            => $rigId,
            'periode_label'     => $periode,
            'nominal'           => $nominal,
            'tahap'             => $tahap,
            'durasi_hari_kerja' => $durasi,
            'remark'            => $remark,
            'user_id'           => $userId,
            'created_at'        => date('Y-m-d H:i:s'),
        ]);

        $this->activityLogModel->insert([
            'user_id'    => $userId,
            'action'     => 'CREATE',
            'modul'      => 'INVOICING',
            'detail'     => "Menambahkan tagihan pipeline Rp " . number_format($nominal, 0, ',', '.') . " ({$periode}) pada tahap {$tahap}",
            'ip_address' => $this->request->getIPAddress(),
            'user_agent' => (string)$this->request->getUserAgent(),
            'created_at' => date('Y-m-d H:i:s'),
        ]);

        return redirect()->to(base_url('master-kontrak?tab=pipeline'))
            ->with('success', 'Data proses invoice berjalan berhasil ditambahkan!');
    }

    /**
     * Naikkan tahap proses invoice pipeline
     */
    public function advancePipelineStage($id)
    {
        $id = (int)$id;
        $session = session();
        $userId  = $session ? $session->get('user_id') : null;

        $current = $this->pipelineModel->find($id);
        if (!$current) {
            return redirect()->to(base_url('master-kontrak?tab=pipeline'))
                ->with('error', 'Data invoice pipeline tidak ditemukan.');
        }

        $nextStageMap = [
            'Prepare to CA'  => 'Verifikasi CA',
            'Verifikasi CA'  => 'BAST',
            'BAST'           => 'SAP',
            'SAP'            => 'SP3',
            'SP3'            => 'Finance JKT',
            'Finance JKT'    => 'Sudah Dibayar',
        ];

        $currentStage = $current['tahap'];
        if (!isset($nextStageMap[$currentStage])) {
            return redirect()->to(base_url('master-kontrak?tab=pipeline'))
                ->with('info', 'Status tagihan ini sudah berada di tahap akhir ("Sudah Dibayar").');
        }

        $nextStage = $nextStageMap[$currentStage];
        $this->pipelineModel->update($id, [
            'tahap'      => $nextStage,
            'updated_at' => date('Y-m-d H:i:s'),
        ]);

        $this->activityLogModel->insert([
            'user_id'    => $userId,
            'action'     => 'UPDATE',
            'modul'      => 'INVOICING',
            'detail'     => "Memajukan status tagihan pipeline #{$id} dari '{$currentStage}' ke '{$nextStage}'",
            'ip_address' => $this->request->getIPAddress(),
            'user_agent' => (string)$this->request->getUserAgent(),
            'created_at' => date('Y-m-d H:i:s'),
        ]);

        return redirect()->to(base_url('master-kontrak?tab=pipeline'))
            ->with('success', "Status invoice berhasil dimajukan ke tahap '{$nextStage}'!");
    }

    /**
     * Hapus proses invoice pipeline
     */
    public function hapusPipeline($id)
    {
        $id = (int)$id;
        $session = session();
        $userId  = $session ? $session->get('user_id') : null;

        $item = $this->pipelineModel->find($id);
        if ($item) {
            $this->pipelineModel->delete($id);

            $this->activityLogModel->insert([
                'user_id'    => $userId,
                'action'     => 'DELETE',
                'modul'      => 'INVOICING',
                'detail'     => "Menghapus data tagihan pipeline #{$id} ({$item['periode_label']})",
                'ip_address' => $this->request->getIPAddress(),
                'user_agent' => (string)$this->request->getUserAgent(),
                'created_at' => date('Y-m-d H:i:s'),
            ]);
        }

        return redirect()->to(base_url('master-kontrak?tab=pipeline'))
            ->with('success', 'Data tagihan pipeline berhasil dihapus.');
    }

    /**
     * Simpan breakdown revenue bulanan
     */
    public function simpanRevenue()
    {
        $session = session();
        $userId  = $session ? $session->get('user_id') : null;

        $kontrakId = (int)$this->request->getPost('kontrak_id');
        $rigId     = (int)$this->request->getPost('rig_id');
        $bulan     = (int)($this->request->getPost('bulan') ?? 9);
        $tahun     = (int)($this->request->getPost('tahun') ?? 2026);

        if ($kontrakId <= 0 || $rigId <= 0) {
            return redirect()->to(base_url('master-kontrak?tab=revenue'))
                ->with('error', 'Kontrak dan Rig wajib dipilih.');
        }

        $p1 = (float)($this->request->getPost('period_1_amount') ?? 0);
        $p2 = (float)($this->request->getPost('period_2_amount') ?? 0);
        $p3 = (float)($this->request->getPost('period_3_amount') ?? 0);
        $p4 = (float)($this->request->getPost('period_4_amount') ?? 0);
        $p5 = (float)($this->request->getPost('period_5_amount') ?? 0);
        $p6 = (float)($this->request->getPost('period_6_amount') ?? 0);

        $this->revenueModel->simpanPerRig(
            $kontrakId,
            $rigId,
            $bulan,
            $tahun,
            $p1, $p2, $p3, $p4, $p5, $p6,
            (string)$this->request->getPost('period_1_label'),
            (string)$this->request->getPost('period_2_label'),
            (string)$this->request->getPost('period_3_label'),
            (string)$this->request->getPost('period_4_label'),
            (string)$this->request->getPost('period_5_label'),
            (string)$this->request->getPost('period_6_label')
        );

        $this->activityLogModel->insert([
            'user_id'    => $userId,
            'action'     => 'UPDATE',
            'modul'      => 'INVOICING',
            'detail'     => "Menyimpan data Summary Revenue Rig #{$rigId} periode {$bulan}/{$tahun}",
            'ip_address' => $this->request->getIPAddress(),
            'user_agent' => (string)$this->request->getUserAgent(),
            'created_at' => date('Y-m-d H:i:s'),
        ]);

        return redirect()->to(base_url('master-kontrak?tab=revenue'))
            ->with('success', 'Summary revenue bulanan berhasil diperbarui!');
    }

    /**
     * Simpan item Provisional Sum baru
     */
    public function simpanProvSum()
    {
        $session = session();
        $userId  = $session ? $session->get('user_id') : null;

        $kontrakId = (int)$this->request->getPost('kontrak_id');
        $rigId     = (int)$this->request->getPost('rig_id');
        $itemWo    = (string)$this->request->getPost('item_wo');
        $paguItem  = (float)$this->request->getPost('pagu_item');

        if ($kontrakId <= 0 || $rigId <= 0 || empty($itemWo) || $paguItem <= 0) {
            return redirect()->to(base_url('master-kontrak?tab=provsum'))
                ->with('error', 'Semua kolom wajib diisi dengan benar.');
        }

        $this->provSumModel->insert([
            'kontrak_id'         => $kontrakId,
            'rig_id'             => $rigId,
            'item_wo'            => $itemWo,
            'pagu_item'          => $paguItem,
            'invoice_value'      => (float)($this->request->getPost('invoice_value') ?? 0),
            'charge_rate'        => (float)($this->request->getPost('charge_rate') ?? 0),
            'charge_type'        => (string)($this->request->getPost('charge_type') ?? 'Daily Lump sum'),
            'periode_pemakaian'  => (string)($this->request->getPost('periode_pemakaian') ?? ''),
            'target_date_finish' => $this->request->getPost('target_date_finish') ?: null,
            'note'               => (string)($this->request->getPost('note') ?? ''),
            'user_id'            => $userId,
            'created_at'         => date('Y-m-d H:i:s'),
        ]);

        $this->activityLogModel->insert([
            'user_id'    => $userId,
            'action'     => 'CREATE',
            'modul'      => 'INVOICING',
            'detail'     => "Menambahkan item Prov. Sum: '{$itemWo}' dengan pagu Rp " . number_format($paguItem, 0, ',', '.'),
            'ip_address' => $this->request->getIPAddress(),
            'user_agent' => (string)$this->request->getUserAgent(),
            'created_at' => date('Y-m-d H:i:s'),
        ]);

        return redirect()->to(base_url('master-kontrak?tab=provsum'))
            ->with('success', "Item Prov. Sum '{$itemWo}' berhasil ditambahkan!");
    }

    /**
     * Hapus item Provisional Sum
     */
    public function hapusProvSum($id)
    {
        $id = (int)$id;
        $session = session();
        $userId  = $session ? $session->get('user_id') : null;

        $item = $this->provSumModel->find($id);
        if ($item) {
            $this->provSumModel->delete($id);

            $this->activityLogModel->insert([
                'user_id'    => $userId,
                'action'     => 'DELETE',
                'modul'      => 'INVOICING',
                'detail'     => "Menghapus item Prov. Sum #{$id} ({$item['item_wo']})",
                'ip_address' => $this->request->getIPAddress(),
                'user_agent' => (string)$this->request->getUserAgent(),
                'created_at' => date('Y-m-d H:i:s'),
            ]);
        }

        return redirect()->to(base_url('master-kontrak?tab=provsum'))
            ->with('success', 'Item Provisional Sum berhasil dihapus.');
    }

    // ══════════════════════════════════════════════════════════════════════════
    // WORK ORDER (SPK TAMBAHAN - CHILD CONTRACT) CONTROLLER METHODS
    // ══════════════════════════════════════════════════════════════════════════

    /**
     * AJAX: Ambil daftar rig yang terdaftar pada suatu Kontrak Induk
     */
    public function ajaxGetContractRigs($contractId)
    {
        $contractId = (int)$contractId;
        $rigs = $this->kontrakRigModel->getByKontrakId($contractId);
        $kontrak = $this->kontrakModel->find($contractId);

        return $this->response->setJSON([
            'status'  => 'success',
            'rigs'    => $rigs,
            'kontrak' => $kontrak,
        ]);
    }

    /**
     * AJAX: Cek dampak budget sebelum menyimpan WO (Trigger SweetAlert2 jika Over-Budget)
     */
    public function ajaxCheckBudgetImpact()
    {
        $contractId = (int)$this->request->getPost('contract_id');
        $rawRate    = preg_replace('/[^0-9]/', '', (string)$this->request->getPost('unit_rate'));
        $unitRate   = (float)$rawRate;
        $chargeType = (string)$this->request->getPost('charge_type');
        $startDate  = (string)$this->request->getPost('start_date');
        $endDate    = (string)$this->request->getPost('end_date');
        $qtyDaysIn  = (float)str_replace(',', '.', (string)$this->request->getPost('qty_days'));
        $woId       = (int)($this->request->getPost('wo_id') ?? 0);

        $calc = $this->woModel->calculateQtyAndTotal($chargeType, $unitRate, $startDate, $endDate, $qtyDaysIn);
        $impact = $this->woModel->checkBudgetImpact($contractId, $calc['total_value'], $woId ?: null);

        return $this->response->setJSON([
            'status'      => 'success',
            'calc'        => $calc,
            'impact'      => $impact,
        ]);
    }

    /**
     * Simpan Work Order (Create / Update) dengan Validasi Kontrak Induk & Audit Lock
     */
    public function simpanWorkOrder()
    {
        $session = session();
        $userId  = $session ? $session->get('user_id') : null;

        $id          = (int)($this->request->getPost('id') ?? 0);
        $contractId  = (int)$this->request->getPost('contract_id');
        $rigId       = (int)$this->request->getPost('rig_id');
        $woNumber    = trim((string)$this->request->getPost('wo_number'));
        $itemName    = trim((string)$this->request->getPost('item_name'));
        $chargeType  = trim((string)$this->request->getPost('charge_type')) ?: 'daily_lump_sum';

        $rawRate     = preg_replace('/[^0-9]/', '', (string)$this->request->getPost('unit_rate'));
        $unitRate    = (float)$rawRate;

        $startDate   = trim((string)$this->request->getPost('start_date'));
        $endDate     = trim((string)$this->request->getPost('end_date'));
        $status      = trim((string)$this->request->getPost('status')) ?: 'active';
        $notes       = trim((string)$this->request->getPost('notes'));
        $qtyDaysIn   = (float)str_replace(',', '.', (string)$this->request->getPost('qty_days'));

        // Cek Audit Lock jika edit data lama
        if ($id > 0) {
            $lockCheck = $this->woModel->canEditOrDelete($id);
            if (!$lockCheck['allowed']) {
                if ($this->request->isAJAX()) {
                    return $this->response->setJSON(['status' => 'error', 'message' => $lockCheck['reason']]);
                }
                return redirect()->back()->with('error', $lockCheck['reason']);
            }
        }

        // 1. Validasi Kontrak Induk & Rig
        $val = $this->woModel->validateMasterContract($contractId, $rigId, $startDate, $endDate);
        if (!$val['valid']) {
            if ($this->request->isAJAX()) {
                return $this->response->setJSON(['status' => 'error', 'message' => $val['message']]);
            }
            return redirect()->back()->withInput()->with('error', $val['message']);
        }

        if (empty($woNumber) || empty($itemName) || $unitRate <= 0) {
            $msg = 'Nomor WO, Nama Item/Alat, dan Tarif Unit (Rp) wajib diisi dengan benar.';
            if ($this->request->isAJAX()) {
                return $this->response->setJSON(['status' => 'error', 'message' => $msg]);
            }
            return redirect()->back()->withInput()->with('error', $msg);
        }

        // 2. Kalkulasi Durasi Hari & Total Nilai WO
        $calc       = $this->woModel->calculateQtyAndTotal($chargeType, $unitRate, $startDate, $endDate, $qtyDaysIn);
        $qtyDays    = $calc['qty_days'];
        $totalValue = $calc['total_value'];

        // 3. Handle File Upload SPK (PDF / JPG / PNG)
        $attachmentName = null;
        $file = $this->request->getFile('attachment_spk');
        if ($file && $file->isValid() && !$file->hasMoved()) {
            $validMimes = ['application/pdf', 'image/jpeg', 'image/png', 'image/jpg'];
            if (!in_array($file->getMimeType(), $validMimes)) {
                $msg = 'Format berkas SPK harus berupa file PDF atau Gambar (JPG/PNG).';
                if ($this->request->isAJAX()) {
                    return $this->response->setJSON(['status' => 'error', 'message' => $msg]);
                }
                return redirect()->back()->withInput()->with('error', $msg);
            }
            $newName = 'SPK_' . preg_replace('/[^a-zA-Z0-9_\-]/', '_', $woNumber) . '_' . time() . '.' . $file->getExtension();
            $uploadPath = WRITEPATH . 'uploads/spk_attachments';
            if (!is_dir($uploadPath)) {
                mkdir($uploadPath, 0775, true);
            }
            $file->move($uploadPath, $newName);
            $attachmentName = $newName;
        }

        $dataToSave = [
            'contract_id' => $contractId,
            'rig_id'      => $rigId,
            'wo_number'   => $woNumber,
            'item_name'   => $itemName,
            'charge_type' => $chargeType,
            'unit_rate'   => $unitRate,
            'qty_days'    => $qtyDays,
            'total_value' => $totalValue,
            'start_date'  => $startDate,
            'end_date'    => $endDate,
            'status'      => $status,
            'notes'       => $notes,
        ];

        if ($attachmentName) {
            $dataToSave['attachment_spk'] = $attachmentName;
        }

        if ($id > 0) {
            $this->woModel->update($id, $dataToSave);
            $actionType = 'UPDATE';
            $detailLog  = "Memperbarui Work Order {$woNumber} ({$itemName}) senilai Rp " . number_format($totalValue, 0, ',', '.');
        } else {
            $dataToSave['invoice_status'] = 'unbilled';
            $id = $this->woModel->insert($dataToSave);
            $actionType = 'CREATE';
            $detailLog  = "Menerbitkan Work Order baru {$woNumber} ({$itemName}) senilai Rp " . number_format($totalValue, 0, ',', '.');
        }

        $this->activityLogModel->insert([
            'user_id'    => $userId,
            'action'     => $actionType,
            'modul'      => 'WORK_ORDER',
            'detail'     => $detailLog,
            'ip_address' => $this->request->getIPAddress(),
            'user_agent' => (string)$this->request->getUserAgent(),
            'created_at' => date('Y-m-d H:i:s'),
        ]);

        if ($this->request->isAJAX()) {
            return $this->response->setJSON([
                'status'  => 'success',
                'message' => "Work Order #{$woNumber} berhasil disimpan ke sistem.",
                'data'    => $this->woModel->getWithDetails($id),
            ]);
        }

        return redirect()->to(base_url('master-kontrak?tab=provsum'))
            ->with('success', "Work Order #{$woNumber} berhasil disimpan ke sistem.");
    }

    /**
     * AJAX: Ambil detail 1 Work Order
     */
    public function getWorkOrderDetailAjax($id)
    {
        $wo = $this->woModel->getWithDetails((int)$id);
        if (!$wo) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Work Order tidak ditemukan.']);
        }

        $lockCheck = $this->woModel->canEditOrDelete((int)$id);
        $wo['can_edit'] = $lockCheck['allowed'];
        $wo['lock_reason'] = $lockCheck['reason'];

        return $this->response->setJSON([
            'status' => 'success',
            'data'   => $wo,
        ]);
    }

    /**
     * Selesaikan Work Order (Status BAST & Kunci Audit Lock)
     */
    public function selesaikanWorkOrder($id)
    {
        $id = (int)$id;
        $session = session();
        $userId  = $session ? $session->get('user_id') : null;

        $res = $this->woModel->completeWorkOrder($id);
        if ($res['status'] === 'success') {
            $wo = $this->woModel->find($id);
            $this->activityLogModel->insert([
                'user_id'    => $userId,
                'action'     => 'UPDATE',
                'modul'      => 'WORK_ORDER',
                'detail'     => "Menyelesaikan Work Order #{$wo['wo_number']} (Status BAST & Audit Lock Aktif)",
                'ip_address' => $this->request->getIPAddress(),
                'user_agent' => (string)$this->request->getUserAgent(),
                'created_at' => date('Y-m-d H:i:s'),
            ]);
        }

        if ($this->request->isAJAX()) {
            return $this->response->setJSON($res);
        }

        return redirect()->to(base_url('master-kontrak?tab=provsum'))
            ->with($res['status'], $res['message']);
    }

    /**
     * Hapus Work Order Permanen (Audit Lock Protected)
     */
    public function hapusWorkOrder($id)
    {
        $id = (int)$id;
        $session = session();
        $userId  = $session ? $session->get('user_id') : null;

        $wo = $this->woModel->find($id);
        if (!$wo) {
            if ($this->request->isAJAX()) {
                return $this->response->setJSON(['status' => 'error', 'message' => 'Work Order tidak ditemukan.']);
            }
            return redirect()->to(base_url('master-kontrak?tab=provsum'))->with('error', 'Work Order tidak ditemukan.');
        }

        // Enforce Audit Lock
        $lockCheck = $this->woModel->canEditOrDelete($id);
        if (!$lockCheck['allowed']) {
            if ($this->request->isAJAX()) {
                return $this->response->setJSON(['status' => 'error', 'message' => $lockCheck['reason']]);
            }
            return redirect()->to(base_url('master-kontrak?tab=provsum'))->with('error', $lockCheck['reason']);
        }

        // Hapus attachment jika ada
        if (!empty($wo['attachment_spk'])) {
            $filePath = WRITEPATH . 'uploads/spk_attachments/' . $wo['attachment_spk'];
            if (file_exists($filePath)) {
                @unlink($filePath);
            }
        }

        $this->woModel->delete($id);

        $this->activityLogModel->insert([
            'user_id'    => $userId,
            'action'     => 'DELETE',
            'modul'      => 'WORK_ORDER',
            'detail'     => "Menghapus Work Order #{$wo['wo_number']} ({$wo['item_name']})",
            'ip_address' => $this->request->getIPAddress(),
            'user_agent' => (string)$this->request->getUserAgent(),
            'created_at' => date('Y-m-d H:i:s'),
        ]);

        if ($this->request->isAJAX()) {
            return $this->response->setJSON([
                'status'  => 'success',
                'message' => "Work Order #{$wo['wo_number']} berhasil dihapus permanen.",
            ]);
        }

        return redirect()->to(base_url('master-kontrak?tab=provsum'))
            ->with('success', "Work Order #{$wo['wo_number']} berhasil dihapus permanen.");
    }

    /**
     * Kirim Work Order ke Pipeline Tagihan (Tahap 1: Prepare to CA)
     */
    public function kirimWorkOrderKePipeline($id)
    {
        $id = (int)$id;
        $session = session();
        $userId  = $session ? $session->get('user_id') : null;

        $res = $this->woModel->sendToPipeline($id);
        if ($res['status'] === 'success') {
            $wo = $this->woModel->find($id);
            $this->activityLogModel->insert([
                'user_id'    => $userId,
                'action'     => 'CREATE',
                'modul'      => 'INVOICING',
                'detail'     => "Meneruskan Work Order #{$wo['wo_number']} ke Pipeline Invoice (Tahap: Prepare to CA)",
                'ip_address' => $this->request->getIPAddress(),
                'user_agent' => (string)$this->request->getUserAgent(),
                'created_at' => date('Y-m-d H:i:s'),
            ]);
        }

        if ($this->request->isAJAX()) {
            return $this->response->setJSON($res);
        }

        return redirect()->to(base_url('master-kontrak?tab=provsum'))
            ->with($res['status'], $res['message']);
    }

    /**
     * Live Preview SPK Attachment (PDF / JPG / PNG)
     */
    public function previewSpk($id)
    {
        $wo = $this->woModel->find((int)$id);
        if (!$wo || empty($wo['attachment_spk'])) {
            return $this->response->setStatusCode(404)->setBody('Berkas lampiran SPK tidak ditemukan.');
        }

        $filePath = WRITEPATH . 'uploads/spk_attachments/' . $wo['attachment_spk'];
        if (!file_exists($filePath)) {
            return $this->response->setStatusCode(404)->setBody('Berkas fisik lampiran SPK tidak ditemukan di server.');
        }

        $mime = mime_content_type($filePath) ?: 'application/octet-stream';

        return $this->response
            ->setHeader('Content-Type', $mime)
            ->setHeader('Content-Disposition', 'inline; filename="' . basename($filePath) . '"')
            ->setBody(file_get_contents($filePath));
    }

    /**
     * Download SPK Attachment
     */
    public function downloadSpk($id)
    {
        $wo = $this->woModel->find((int)$id);
        if (!$wo || empty($wo['attachment_spk'])) {
            return redirect()->back()->with('error', 'Berkas lampiran SPK tidak ditemukan.');
        }

        $filePath = WRITEPATH . 'uploads/spk_attachments/' . $wo['attachment_spk'];
        if (!file_exists($filePath)) {
            return redirect()->back()->with('error', 'Berkas fisik lampiran SPK tidak ditemukan di server.');
        }

        return $this->response->download($filePath, null);
    }
}
