<?php

namespace App\Models;

use CodeIgniter\Model;

class KontrakRigModel extends Model
{
    protected $DBGroup       = 'default';
    protected $table         = 'kontrak_rig';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = [
        'kontrak_id',
        'rig_id',
        'odr',
        'tanggal_mulai',
        'tanggal_selesai',
        'status',
        'keterangan',
        'created_at',
        'updated_at',
    ];

    /**
     * Ambil seluruh rig yang terpasang pada suatu kontrak
     */
    public function getByKontrakId(int $kontrakId): array
    {
        return $this->db->table('kontrak_rig kr')
            ->select('kr.*, r.kode as kode_rig, r.nama_rig, r.odr as rig_master_odr, r.aktif as rig_aktif')
            ->join('rigs r', 'r.id = kr.rig_id', 'inner')
            ->where('kr.kontrak_id', $kontrakId)
            ->orderBy('r.id', 'ASC')
            ->get()->getResultArray();
    }

    /**
     * Sinkronkan ODR ke master rigs dan rekalkulasi otomatis ke seluruh modul
     * (Dashboard, Daily Report, Monthly Report, dan Rekap Tahunan)
     */
    public function syncOdrKeSemuaModul(int $rigId, float $newOdr, ?int $kontrakId = null, string $alasan = ''): bool
    {
        $rigModel = new RigModel($this->db);
        $rig = $rigModel->find($rigId);
        if (!$rig) {
            return false;
        }

        $oldOdr = (float)$rig['odr'];

        // 1. Update ODR di tabel rigs
        $rigModel->update($rigId, ['odr' => (int)$newOdr]);

        // 2. Update ODR di kontrak_rig jika kontrak_id disertakan
        if ($kontrakId) {
            $this->where('kontrak_id', $kontrakId)
                ->where('rig_id', $rigId)
                ->set(['odr' => (int)$newOdr, 'updated_at' => date('Y-m-d H:i:s')])
                ->update();
        }

        // 3. Catat ke riwayat kontrak (kontrak_history)
        $userId = null;
        if (PHP_SAPI !== 'cli') {
            try {
                $session = session();
                $userId = $session ? $session->get('user_id') : null;
            } catch (\Throwable $e) {
                $userId = null;
            }
        }

        $historyModel = new KontrakHistoryModel($this->db);
        $historyModel->insert([
            'kontrak_id'     => $kontrakId,
            'rig_id'         => $rigId,
            'tipe_perubahan' => 'UPDATE_ODR',
            'judul'          => "Perubahan Tarif ODR Armada {$rig['kode']}",
            'nilai_lama'     => 'Rp ' . number_format($oldOdr, 0, ',', '.'),
            'nilai_baru'     => 'Rp ' . number_format($newOdr, 0, ',', '.'),
            'keterangan'     => !empty($alasan) ? $alasan : "Penyesuaian tarif ODR armada {$rig['kode']} via Modul Manajemen Kontrak Rig. Perhitungan langsung disinkronkan ke seluruh modul.",
            'user_id'        => $userId,
            'created_at'     => date('Y-m-d H:i:s'),
        ]);

        // 4. Rekalkulasi otomatis Monthly Summary untuk seluruh bulan operasional
        // Mencakup tahun berjalan dan tahun 2026 jika ada data
        $summaryModel = new MonthlySummaryModel($this->db);
        $currentYear = (int)date('Y');
        $yearsToSync = array_unique([2026, $currentYear]);

        foreach ($yearsToSync as $y) {
            for ($m = 1; $m <= 12; $m++) {
                // Jalankan rekalkulasi untuk memastikan target revenue & actual revenue terupdate
                $summaryModel->hitungDanSimpan($rigId, $m, $y);
            }
        }

        return true;
    }

    /**
     * Pasangkan rig ke dalam kontrak
     */
    public function pasangRig(int $kontrakId, int $rigId, float $odr, ?string $tglMulai = null, ?string $tglSelesai = null, string $keterangan = ''): bool
    {
        // 1. Cek apakah rig ini sedang aktif di kontrak LAIN (Aturan Anti-Bentrok: 1 Rig = 1 Kontrak Aktif)
        $oldAssignment = $this->db->table('kontrak_rig kr')
            ->select('kr.*, k.nomor_kontrak, r.kode as kode_rig')
            ->join('kontrak k', 'k.id = kr.kontrak_id', 'inner')
            ->join('rigs r', 'r.id = kr.rig_id', 'inner')
            ->where('kr.rig_id', $rigId)
            ->where('kr.kontrak_id !=', $kontrakId)
            ->where('kr.status', 'Aktif')
            ->get()->getRowArray();

        $newKontrak = $this->db->table('kontrak')->where('id', $kontrakId)->get()->getRowArray();
        $newNomorKontrak = $newKontrak['nomor_kontrak'] ?? "#{$kontrakId}";

        if ($oldAssignment) {
            // Nonaktifkan dari kontrak lama
            $this->update($oldAssignment['id'], [
                'status'     => 'Non-Aktif',
                'keterangan' => "Armada dialihkan ke Kontrak {$newNomorKontrak} pada " . date('d/m/Y H:i'),
                'updated_at' => date('Y-m-d H:i:s'),
            ]);

            // Catat log pengalihan anti-bentrok ke kontrak_history
            $historyModel = new KontrakHistoryModel($this->db);
            $userId = (PHP_SAPI !== 'cli' && session()) ? session()->get('user_id') : null;
            $historyModel->insert([
                'kontrak_id'     => (int)$oldAssignment['kontrak_id'],
                'rig_id'         => $rigId,
                'tipe_perubahan' => 'PENGALIHAN_RIG',
                'judul'          => "Pengalihan Armada {$oldAssignment['kode_rig']}",
                'nilai_lama'     => "Kontrak {$oldAssignment['nomor_kontrak']}",
                'nilai_baru'     => "Dialihkan ke {$newNomorKontrak}",
                'keterangan'     => "Armada {$oldAssignment['kode_rig']} otomatis tercatat selesai/non-aktif pada Kontrak {$oldAssignment['nomor_kontrak']} karena dialokasikan ke Kontrak aktif {$newNomorKontrak} (Aturan Anti-Bentrok: 1 Rig = 1 Kontrak Aktif).",
                'user_id'        => $userId,
                'created_at'     => date('Y-m-d H:i:s'),
            ]);
        }

        $existing = $this->where('kontrak_id', $kontrakId)->where('rig_id', $rigId)->first();

        $data = [
            'kontrak_id'      => $kontrakId,
            'rig_id'          => $rigId,
            'odr'             => (int)$odr,
            'tanggal_mulai'   => $tglMulai,
            'tanggal_selesai' => $tglSelesai,
            'status'          => 'Aktif',
            'keterangan'      => $keterangan,
            'updated_at'      => date('Y-m-d H:i:s'),
        ];

        if ($existing) {
            $this->update($existing['id'], $data);
        } else {
            $data['created_at'] = date('Y-m-d H:i:s');
            $this->insert($data);
        }

        // Sinkronkan ODR ke rigs dan seluruh modul
        $this->syncOdrKeSemuaModul($rigId, $odr, $kontrakId, "Alokasi armada ke Kontrak {$newNomorKontrak}");

        return true;
    }

    /**
     * Lepaskan rig dari kontrak
     */
    public function lepasRig(int $kontrakId, int $rigId): bool
    {
        $rigModel = new RigModel($this->db);
        $rig = $rigModel->find($rigId);
        $kodeRig = $rig['kode'] ?? "Rig #$rigId";

        $this->where('kontrak_id', $kontrakId)->where('rig_id', $rigId)->delete();

        // Catat di history
        $userId = null;
        if (PHP_SAPI !== 'cli') {
            try {
                $session = session();
                $userId = $session ? $session->get('user_id') : null;
            } catch (\Throwable $e) {
                $userId = null;
            }
        }

        $historyModel = new KontrakHistoryModel($this->db);
        $historyModel->insert([
            'kontrak_id'     => $kontrakId,
            'rig_id'         => $rigId,
            'tipe_perubahan' => 'LEPAS_RIG',
            'judul'          => "Pelepasan Armada {$kodeRig} dari Kontrak",
            'nilai_lama'     => $kodeRig,
            'nilai_baru'     => 'Dilepas (Unassigned)',
            'keterangan'     => "Armada {$kodeRig} telah dilepaskan dari alokasi Kontrak #{$kontrakId}.",
            'user_id'        => $userId,
            'created_at'     => date('Y-m-d H:i:s'),
        ]);

        return true;
    }
}
