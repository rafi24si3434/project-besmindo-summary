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
        'klien',
        'tanggal_mulai',
        'tanggal_selesai',
        'status',
        'keterangan',
        'created_at',
        'updated_at',
    ];

    /**
     * Ambil seluruh kontrak beserta rig yang terpasang, sisa hari, dan indikator kedaluwarsa
     */
    public function getKontrakWithRigs(): array
    {
        $kontrakList = $this->orderBy('id', 'DESC')->findAll();
        $kontrakRigModel = new KontrakRigModel($this->db);

        $today = strtotime(date('Y-m-d'));

        foreach ($kontrakList as &$k) {
            $start = strtotime($k['tanggal_mulai']);
            $end   = strtotime($k['tanggal_selesai']);

            // Hitung sisa hari kontrak
            $sisaHari = (int)round(($end - $today) / 86400);
            $durasiTotal = max(1, (int)round(($end - $start) / 86400));
            $hariBerjalan = max(0, min($durasiTotal, (int)round(($today - $start) / 86400)));
            $persenBerjalan = min(100, max(0, round(($hariBerjalan / $durasiTotal) * 100, 1)));

            // Evaluasi status dinamis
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
     * Ambil Tepat 1 Kontrak Sah milik Rig pada tanggal tertentu (Single Source of Truth)
     * tanggal_operasi BETWEEN start_date AND end_date
     */
    public function getKontrakSahByRigAndDate(int $rigId, string $tanggal): ?array
    {
        return $this->db->table('kontrak_rig kr')
            ->select('kr.id as kontrak_rig_id, kr.rig_id, kr.odr, k.id as kontrak_id, k.nomor_kontrak, k.nama_kontrak, k.nilai_kontrak, k.klien, k.tanggal_mulai, k.tanggal_selesai, k.status, r.kode as kode_rig, r.nama_rig')
            ->join('kontrak k', 'k.id = kr.kontrak_id', 'inner')
            ->join('rigs r', 'r.id = kr.rig_id', 'inner')
            ->where('kr.rig_id', $rigId)
            ->where('kr.status', 'Aktif')
            ->where('k.status !=', 'Ditutup')
            ->where('k.tanggal_mulai <=', $tanggal)
            ->where('k.tanggal_selesai >=', $tanggal)
            ->orderBy('k.id', 'DESC')
            ->get()->getRowArray();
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
