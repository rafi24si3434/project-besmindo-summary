<?php

namespace App\Models;

use CodeIgniter\Model;

class InvoicePipelineModel extends Model
{
    protected $DBGroup       = 'default';
    protected $table         = 'invoice_pipeline';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = [
        'kontrak_id',
        'rig_id',
        'periode_label',
        'tanggal_mulai',
        'tanggal_selesai',
        'item_type',
        'nominal',
        'tahap',
        'durasi_hari_kerja',
        'tanggal_bayar',
        'remark',
        'created_at',
        'updated_at',
    ];

    public const TAHAP_LIST = [
        'Prepare to CA',
        'Verifikasi CA',
        'BAST',
        'SAP',
        'SP3',
        'Finance JKT',
        'Sudah Dibayar',
    ];

    /**
     * Ambil seluruh data pipeline invoice beserta relasi rig dan kontrak
     */
    public function getAllWithDetails(array $filters = []): array
    {
        $builder = $this->db->table('invoice_pipeline ip')
            ->select('ip.*, k.nomor_kontrak, k.nama_kontrak, r.kode as rig_kode, r.nama_rig')
            ->join('kontrak k', 'k.id = ip.kontrak_id', 'left')
            ->join('rigs r', 'r.id = ip.rig_id', 'left')
            ->orderBy('ip.id', 'DESC');

        if (!empty($filters['rig_id'])) {
            $builder->where('ip.rig_id', (int)$filters['rig_id']);
        }
        if (!empty($filters['kontrak_id'])) {
            $builder->where('ip.kontrak_id', (int)$filters['kontrak_id']);
        }
        if (!empty($filters['tahap'])) {
            $builder->where('ip.tahap', $filters['tahap']);
        }

        return $builder->get()->getResultArray();
    }

    /**
     * Hitung total nominal invoice yang sudah berstatus 'Sudah Dibayar' per Kontrak & Rig
     */
    public function getTotalPaidByKontrakRig(int $kontrakId, int $rigId): float
    {
        $row = $this->db->table('invoice_pipeline')
            ->select('COALESCE(SUM(nominal), 0) as total_paid')
            ->where('kontrak_id', $kontrakId)
            ->where('rig_id', $rigId)
            ->where('tahap', 'Sudah Dibayar')
            ->get()->getRowArray();

        return (float)($row['total_paid'] ?? 0);
    }

    /**
     * Ringkasan agregat per tahap penagihan (KPI Pipeline)
     */
    public function getStageSummary(): array
    {
        $rows = $this->db->table('invoice_pipeline')
            ->select('tahap, COUNT(id) as total_count, COALESCE(SUM(nominal), 0) as total_nominal')
            ->groupBy('tahap')
            ->get()->getResultArray();

        $summary = [];
        foreach (self::TAHAP_LIST as $t) {
            $summary[$t] = [
                'count'   => 0,
                'nominal' => 0.0,
            ];
        }

        foreach ($rows as $r) {
            $t = $r['tahap'];
            if (isset($summary[$t])) {
                $summary[$t]['count']   = (int)$r['total_count'];
                $summary[$t]['nominal'] = (float)$r['total_nominal'];
            }
        }

        return $summary;
    }

    /**
     * Total ringkasan keseluruhan pipeline invoice
     */
    public function getTotalSummary(): array
    {
        $row = $this->db->table('invoice_pipeline')
            ->select('
                COUNT(id) as total_count,
                COALESCE(SUM(nominal), 0) as total_nominal,
                COALESCE(SUM(CASE WHEN tahap = \'Sudah Dibayar\' THEN nominal ELSE 0 END), 0) as total_paid,
                COALESCE(SUM(CASE WHEN tahap != \'Sudah Dibayar\' THEN nominal ELSE 0 END), 0) as total_in_progress
            ')
            ->get()->getRowArray();

        return [
            'total_count'       => (int)($row['total_count'] ?? 0),
            'total_nominal'     => (float)($row['total_nominal'] ?? 0.0),
            'total_paid'        => (float)($row['total_paid'] ?? 0.0),
            'total_in_progress' => (float)($row['total_in_progress'] ?? 0.0),
        ];
    }
}
