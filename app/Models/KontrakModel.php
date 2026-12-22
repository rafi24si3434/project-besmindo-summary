<?php

namespace App\Models;

use CodeIgniter\Model;

class KontrakModel extends Model
{
    protected $DBGroup       = 'default';
    protected $table         = 'kontrak';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = [
        'nomor_kontrak',
        'nama_kontrak',
        'nilai_kontrak',
        'prov_sum_value',
        'remarks_eoc',
        'klien',
        'tanggal_mulai',
        'tanggal_selesai',
        'status',
        'is_archived',
        'archived_at',
        'archive_reason',
        'archived_by',
        'keterangan',
        'created_at',
        'updated_at',
    ];

    /**
     * Ambil kontrak beserta rig yang terpasang, sisa hari, dan indikator kedaluwarsa
     * 
     * @param bool|null $archivedOnly false: hanya aktif, true: hanya arsip, null: semua
     */
    public function getKontrakWithRigs(?bool $archivedOnly = null): array
    {
        $todayStr = date('Y-m-d');
        $today    = strtotime($todayStr);

        // Auto-archive background check: kontrak yang tanggal selesai sudah lewat dan belum diarsipkan
        try {
            $this->db->table($this->table)
                ->where('tanggal_selesai <', $todayStr)
                ->where('is_archived', 0)
                ->update([
                    'is_archived'    => 1,
                    'archived_at'    => date('Y-m-d H:i:s'),
                    'archive_reason' => 'Masa kontrak berakhir (Auto-Archive)'
                ]);
        } catch (\Throwable $e) {
            // Ignore jika background update gagal
        }

        $builder = $this->orderBy('id', 'DESC');

        if ($archivedOnly === false) {
            // Tab 1: HANYA KONTRAK AKTIF (belum diarsipkan dan masa aktif masih berlaku)
            $builder->where('is_archived', 0)
                    ->where('status !=', 'Ditutup')
                    ->where('tanggal_selesai >=', $todayStr);
        } elseif ($archivedOnly === true) {
            // Tab 3: HANYA KONTRAK ARSIP / AUDIT (diarsipkan atau masa berlaku lewat)
            $builder->groupStart()
                        ->where('is_archived', 1)
                        ->orWhere('status', 'Ditutup')
                        ->orWhere('tanggal_selesai <', $todayStr)
                    ->groupEnd();
        }

        $kontrakList = $builder->findAll();
        $kontrakRigModel = new KontrakRigModel($this->db);

        foreach ($kontrakList as &$k) {
            $start = strtotime($k['tanggal_mulai']);
            $end   = strtotime($k['tanggal_selesai']);

            // Hitung sisa hari kontrak
            $sisaHari = (int)round(($end - $today) / 86400);
            $durasiTotal = max(1, (int)round(($end - $start) / 86400));
            $hariBerjalan = max(0, min($durasiTotal, (int)round(($today - $start) / 86400)));
            $persenBerjalan = min(100, max(0, round(($hariBerjalan / $durasiTotal) * 100, 1)));

            // Evaluasi status dinamis
            $isArchived = (int)($k['is_archived'] ?? 0) === 1 || $k['status'] === 'Ditutup';

            if ($isArchived) {
                $statusDinamis = 'Archived';
            } else {
                if ($sisaHari < 0) {
                    $statusDinamis = 'Expired';
                } elseif ($sisaHari <= 30) {
                    $statusDinamis = 'Akan Habis';
                } else {
                    $statusDinamis = 'Aktif';
                }
            }

            // Ambil daftar rig yang terpasang pada kontrak ini
            $rigs = $kontrakRigModel->getByKontrakId((int)$k['id']);
            $totalOdr = 0;
            foreach ($rigs as $r) {
                $totalOdr += (float)$r['odr'];
            }

            $k['sisa_hari']        = $sisaHari;
            $k['durasi_total']     = $durasiTotal;
            $k['hari_berjalan']    = $hariBerjalan;
            $k['persen_berjalan']  = $persenBerjalan;
            $k['status_dinamis']   = $statusDinamis;
            $k['rigs']             = $rigs;
            $k['total_rig']        = count($rigs);
            $k['total_odr_harian'] = $totalOdr;
        }
        unset($k);

        return $kontrakList;
    }

    /**
     * Ambil hanya kontrak aktif untuk Tab 1
     */
    public function getKontrakAktif(): array
    {
        return $this->getKontrakWithRigs(false);
    }

    /**
     * Ambil hanya kontrak arsip untuk Tab 3
     */
    public function getKontrakArchived(): array
    {
        return $this->getKontrakWithRigs(true);
    }

    /**
     * Manual Archive: Selesaikan dan arsipkan kontrak
     */
    public function arsipkanKontrak(int $id, string $reason = 'EOC / Selesai Lebih Awal', ?int $userId = null): bool
    {
        $kontrak = $this->find($id);
        if (!$kontrak) {
            return false;
        }

        $now = date('Y-m-d H:i:s');
        $this->update($id, [
            'is_archived'    => 1,
            'status'         => 'Ditutup',
            'archived_at'    => $now,
            'archive_reason' => $reason,
            'archived_by'    => $userId,
            'updated_at'     => $now,
        ]);

        // Selesaikan penugasan rig pada kontrak ini agar jadwal rig tidak terbentrok di masa depan
        $this->db->table('kontrak_rig')
            ->where('kontrak_id', $id)
            ->where('status', 'Aktif')
            ->update([
                'status'     => 'Selesai',
                'keterangan' => "Kontrak diarsipkan: {$reason}",
                'updated_at' => $now,
            ]);

        // Catat ke kontrak_history
        $historyModel = new KontrakHistoryModel($this->db);
        $historyModel->insert([
            'kontrak_id'     => $id,
            'tipe_perubahan' => 'ARSIP_KONTRAK',
            'judul'          => "Kontrak {$kontrak['nomor_kontrak']} Diarsipkan",
            'nilai_lama'     => $kontrak['status'],
            'nilai_baru'     => 'Ditutup (Archived)',
            'keterangan'     => "Alasan Arsip: {$reason}",
            'user_id'        => $userId,
            'created_at'     => $now,
        ]);

        return true;
    }

    /**
     * Pulihkan kontrak yang pernah diarsipkan
     */
    public function pulihkanKontrak(int $id, ?int $userId = null): bool
    {
        $kontrak = $this->find($id);
        if (!$kontrak) {
            return false;
        }

        $now = date('Y-m-d H:i:s');
        $this->update($id, [
            'is_archived'    => 0,
            'status'         => 'Aktif',
            'archived_at'    => null,
            'archive_reason' => null,
            'archived_by'    => null,
            'updated_at'     => $now,
        ]);

        // Jika tanggal selesai masih berlaku di masa depan, aktifkan kembali rig
        if (strtotime($kontrak['tanggal_selesai']) >= strtotime(date('Y-m-d'))) {
            $this->db->table('kontrak_rig')
                ->where('kontrak_id', $id)
                ->where('status', 'Selesai')
                ->update([
                    'status'     => 'Aktif',
                    'keterangan' => 'Kontrak dipulihkan dari arsip',
                    'updated_at' => $now,
                ]);
        }

        // Catat ke kontrak_history
        $historyModel = new KontrakHistoryModel($this->db);
        $historyModel->insert([
            'kontrak_id'     => $id,
            'tipe_perubahan' => 'RESTORE_KONTRAK',
            'judul'          => "Kontrak {$kontrak['nomor_kontrak']} Dipulihkan dari Arsip",
            'nilai_lama'     => 'Ditutup (Archived)',
            'nilai_baru'     => 'Aktif',
            'keterangan'     => 'Kontrak dipulihkan kembali ke status aktif oleh admin.',
            'user_id'        => $userId,
            'created_at'     => $now,
        ]);

        return true;
    }

    /**
     * Ambil 1 detail kontrak lengkap
     */
    public function getDetailKontrak(int $id): ?array
    {
        $k = $this->find($id);
        if (!$k) {
            return null;
        }

        $kontrakRigModel = new KontrakRigModel($this->db);
        $historyModel = new KontrakHistoryModel($this->db);

        $today = strtotime(date('Y-m-d'));
        $start = strtotime($k['tanggal_mulai']);
        $end   = strtotime($k['tanggal_selesai']);

        $sisaHari = (int)round(($end - $today) / 86400);
        $durasiTotal = max(1, (int)round(($end - $start) / 86400));
        $hariBerjalan = max(0, min($durasiTotal, (int)round(($today - $start) / 86400)));
        $persenBerjalan = min(100, max(0, round(($hariBerjalan / $durasiTotal) * 100, 1)));

        if ($k['status'] !== 'Ditutup') {
            if ($sisaHari < 0) {
                $statusDinamis = 'Expired';
            } elseif ($sisaHari <= 30) {
                $statusDinamis = 'Akan Habis';
            } else {
                $statusDinamis = 'Aktif';
            }
        } else {
            $statusDinamis = 'Ditutup';
        }

        $k['sisa_hari']       = $sisaHari;
        $k['durasi_total']    = $durasiTotal;
        $k['hari_berjalan']   = $hariBerjalan;
        $k['persen_berjalan'] = $persenBerjalan;
        $k['status_dinamis']  = $statusDinamis;
        $k['rigs']            = $kontrakRigModel->getByKontrakId($id);
        $k['history']         = $historyModel->getHistoryByKontrak($id);

        return $k;
    }

    /**
     * Hitung ringkasan KPI untuk header halaman kontrak
     */
    public function getKpiSummary(): array
    {
        $kontrakList = $this->getKontrakWithRigs();

        $totalKontrak = count($kontrakList);
        $aktif        = 0;
        $akanHabis    = 0;
        $expired      = 0;

        $rigTerkontrakIds = [];

        foreach ($kontrakList as $k) {
            if ($k['status_dinamis'] === 'Aktif') {
                $aktif++;
            } elseif ($k['status_dinamis'] === 'Akan Habis') {
                $akanHabis++;
            } elseif ($k['status_dinamis'] === 'Expired') {
                $expired++;
            }

            // Rig yang terhitung aktif di kontrak hanya jika kontraknya belum expired/ditutup
            if ($k['status_dinamis'] !== 'Expired' && $k['status_dinamis'] !== 'Ditutup') {
                foreach ($k['rigs'] as $r) {
                    if (($r['status'] ?? 'Aktif') === 'Aktif') {
                        $rigTerkontrakIds[(int)$r['rig_id']] = true;
                    }
                }
            }
        }

        $rigModel = new RigModel($this->db);
        $allActiveRigs = $rigModel->where('aktif', 1)->orderBy('id', 'ASC')->findAll();
        $totalRigAktif = count($allActiveRigs);
        $rigTerkontrakCount = count($rigTerkontrakIds);
        $rigBelumBerkontrakCount = max(0, $totalRigAktif - $rigTerkontrakCount);

        // Kumpulkan daftar nama rig yang belum memiliki kontrak aktif
        $rigBelumBerkontrakList = [];
        foreach ($allActiveRigs as $r) {
            if (!isset($rigTerkontrakIds[(int)$r['id']])) {
                $rigBelumBerkontrakList[] = $r;
            }
        }

        return [
            'total_kontrak'             => $totalKontrak,
            'aktif'                     => $aktif,
            'akan_habis'                => $akanHabis,
            'expired'                   => $expired,
            'rig_terkontrak'            => $rigTerkontrakCount,
            'total_rig'                 => $totalRigAktif,
            'rig_belum_berkontrak'      => $rigBelumBerkontrakCount,
            'rig_belum_berkontrak_list' => $rigBelumBerkontrakList,
            'persen_terkontrak'         => $totalRigAktif > 0 ? round(($rigTerkontrakCount / $totalRigAktif) * 100, 1) : 0,
        ];
    }

    /**
     * Validasi Ketat Anti-Bentrok Jadwal Rig (Strict Date Overlap Validation):
     * 1 Rig fisik tidak boleh terdaftar di lebih dari 1 kontrak aktif pada rentang waktu yang beririsan.
     * Formula Overlap:
     * (start_date_baru <= end_date_eksisting) AND (end_date_baru >= start_date_eksisting)
     */
    public function cekJadwalBentrokRig(int $rigId, string $startDate, string $endDate, ?int $excludeKontrakId = null): ?array
    {
        $builder = $this->db->table('kontrak_rig kr')
            ->select('kr.id as kontrak_rig_id, kr.rig_id, kr.odr, k.id as kontrak_id, k.nomor_kontrak, k.nama_kontrak, k.nilai_kontrak, k.klien, k.tanggal_mulai, k.tanggal_selesai, k.status, r.kode as kode_rig, r.nama_rig')
            ->join('kontrak k', 'k.id = kr.kontrak_id', 'inner')
            ->join('rigs r', 'r.id = kr.rig_id', 'inner')
            ->where('kr.rig_id', $rigId)
            ->where('kr.status', 'Aktif')
            ->where('k.status !=', 'Ditutup')
            ->where('k.tanggal_selesai >=', $startDate)
            ->where('k.tanggal_mulai <=', $endDate);

        if ($excludeKontrakId) {
            $builder->where('k.id !=', $excludeKontrakId);
        }

        $conflict = $builder->get()->getRowArray();
        return $conflict ?: null;
    }

    /**
     * Ambil Tepat 1 Kontrak Sah milik Rig pada rentang bulan & tahun tertentu (Single Source of Truth)
     * Sinkronisasi Multi-Rig: start_date <= akhir_bulan AND end_date >= awal_bulan
     */
    public function getKontrakSahByRigAndMonth(int $rigId, int $bulan, int $tahun): ?array
    {
        $awalBulan  = sprintf('%04d-%02d-01', $tahun, $bulan);
        $akhirBulan = date('Y-m-t', strtotime($awalBulan));

        return $this->db->table('kontrak_rig kr')
            ->select('kr.id as kontrak_rig_id, kr.rig_id, kr.odr, k.id as kontrak_id, k.nomor_kontrak, k.nama_kontrak, k.nilai_kontrak, k.klien, k.tanggal_mulai, k.tanggal_selesai, k.status, r.kode as kode_rig, r.nama_rig')
            ->join('kontrak k', 'k.id = kr.kontrak_id', 'inner')
            ->join('rigs r', 'r.id = kr.rig_id', 'inner')
            ->where('kr.rig_id', $rigId)
            ->groupStart()
                ->where('kr.status', 'Aktif')
                ->orWhere('kr.status', '')
                ->orWhere('kr.status IS NULL', null, false)
            ->groupEnd()
            ->where('k.status !=', 'Ditutup')
            ->where('k.is_archived', 0)
            ->where('k.tanggal_mulai <=', $akhirBulan)
            ->where('k.tanggal_selesai >=', $awalBulan)
            ->orderBy('k.id', 'DESC')
            ->get()->getRowArray();
    }

    /**
     * Ambil Tepat 1 Kontrak Sah milik Rig pada tanggal tertentu (Single Source of Truth)
     * tanggal_operasi BETWEEN start_date AND end_date
     */
    /**
     * Basis query Kontrak Sah. $rigId null = semua rig (dipakai versi batch).
     */
    private function kontrakSahQuery(string $tanggal, ?int $rigId)
    {
        $builder = $this->db->table('kontrak_rig kr')
            ->select('kr.id as kontrak_rig_id, kr.rig_id, kr.odr, k.id as kontrak_id, k.nomor_kontrak, k.nama_kontrak, k.nilai_kontrak, k.klien, k.tanggal_mulai, k.tanggal_selesai, k.status, r.kode as kode_rig, r.nama_rig')
            ->join('kontrak k', 'k.id = kr.kontrak_id', 'inner')
            ->join('rigs r', 'r.id = kr.rig_id', 'inner')
            ->groupStart()
                ->where('kr.status', 'Aktif')
                ->orWhere('kr.status', '')
                ->orWhere('kr.status IS NULL', null, false)
            ->groupEnd()
            ->where('k.status !=', 'Ditutup')
            ->where('k.is_archived', 0)
            ->where('k.tanggal_mulai <=', $tanggal)
            ->where('k.tanggal_selesai >=', $tanggal);

        if ($rigId !== null) {
            $builder->where('kr.rig_id', $rigId);
        }

        return $builder->orderBy('k.id', 'DESC');
    }

    public function getKontrakSahByRigAndDate(int $rigId, string $tanggal): ?array
    {
        return $this->kontrakSahQuery($tanggal, $rigId)->get()->getRowArray();
    }

    /**
     * Versi batch: satu query untuk semua rig. Hasil: [rig_id => row kontrak sah].
     */
    public function getKontrakSahByRigAndDateAll(string $tanggal): array
    {
        $map = [];
        foreach ($this->kontrakSahQuery($tanggal, null)->get()->getResultArray() as $row) {
            // orderBy k.id DESC: baris pertama per rig = kontrak terbaru, sama seperti getRowArray().
            $map[(int)$row['rig_id']] ??= $row;
        }
        return $map;
    }

    /**
     * Ambil seluruh jadwal kontrak aktif per rig untuk validasi reaktif di Frontend (Vanilla JS)
     */
    public function getAllRigActiveAssignments(?int $excludeKontrakId = null): array
    {
        $builder = $this->db->table('kontrak_rig kr')
            ->select('kr.rig_id, kr.odr, k.id as kontrak_id, k.nomor_kontrak, k.nama_kontrak, k.tanggal_mulai, k.tanggal_selesai, r.kode as kode_rig, r.nama_rig')
            ->join('kontrak k', 'k.id = kr.kontrak_id', 'inner')
            ->join('rigs r', 'r.id = kr.rig_id', 'inner')
            ->where('kr.status', 'Aktif')
            ->where('k.status !=', 'Ditutup');

        if ($excludeKontrakId) {
            $builder->where('k.id !=', $excludeKontrakId);
        }

        return $builder->get()->getResultArray();
    }
}
