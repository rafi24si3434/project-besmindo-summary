<?php

namespace App\Models;

use CodeIgniter\Model;

class InvoiceRevenueModel extends Model
{
    protected $DBGroup       = 'default';
    protected $table         = 'invoice_revenue_monthly';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = [
        'bulan',
        'tahun',
        'kontrak_id',
        'rig_id',
        'period_1_range',
        'period_1_amount',
        'period_2_range',
        'period_2_amount',
        'period_3_range',
        'period_3_amount',
        'period_4_range',
        'period_4_amount',
        'period_5_range',
        'period_5_amount',
        'period_6_range',
        'period_6_amount',
        'total_est_invoice',
        'keterangan',
        'created_at',
        'updated_at',
    ];

    /**
     * Ambil data revenue bulanan per kontrak dan rig untuk bulan/tahun tertentu
     */
    public function getByBulanTahun(int $bulan, int $tahun): array
    {
        return $this->db->table('invoice_revenue_monthly irm')
            ->select('irm.*, k.nomor_kontrak, k.tanggal_mulai as kontrak_mulai, k.tanggal_selesai as kontrak_selesai, r.kode as rig_kode, r.nama_rig')
            ->join('kontrak k', 'k.id = irm.kontrak_id', 'left')
            ->join('rigs r', 'r.id = irm.rig_id', 'left')
            ->where('irm.bulan', $bulan)
            ->where('irm.tahun', $tahun)
            ->orderBy('r.id', 'ASC')
            ->get()->getResultArray();
    }

    /**
     * Hitung total estimasi invoice bulan berjalan
     */
    public function getMonthlyGrandTotal(int $bulan, int $tahun): float
    {
        $row = $this->db->table('invoice_revenue_monthly')
            ->select('COALESCE(SUM(total_est_invoice), 0) as grand_total')
            ->where('bulan', $bulan)
            ->where('tahun', $tahun)
            ->get()->getRowArray();

        return (float)($row['grand_total'] ?? 0);
    }

    /**
     * Alias method untuk getMonthlyGrandTotal()
     */
    public function getGrandTotal(int $bulan, int $tahun): float
    {
        return $this->getMonthlyGrandTotal($bulan, $tahun);
    }

    /**
     * Simpan / Upsert data revenue per rig untuk bulan dan tahun berjalan
     */
    public function simpanPerRig(
        int $kontrakId,
        int $rigId,
        int $bulan,
        int $tahun,
        float $p1, float $p2, float $p3, float $p4, float $p5, float $p6,
        string $l1 = '', string $l2 = '', string $l3 = '', string $l4 = '', string $l5 = '', string $l6 = ''
    ): bool {
        $totalEst = $p1 + $p2 + $p3 + $p4 + $p5 + $p6;

        $existing = $this->where('kontrak_id', $kontrakId)
            ->where('rig_id', $rigId)
            ->where('bulan', $bulan)
            ->where('tahun', $tahun)
            ->first();

        $data = [
            'kontrak_id'        => $kontrakId,
            'rig_id'            => $rigId,
            'bulan'             => $bulan,
            'tahun'             => $tahun,
            'period_1_label'    => $l1 ?: '01 - 05',
            'period_1_amount'   => $p1,
            'period_2_label'    => $l2 ?: '06 - 10',
            'period_2_amount'   => $p2,
            'period_3_label'    => $l3 ?: '11 - 15',
            'period_3_amount'   => $p3,
            'period_4_label'    => $l4 ?: '16 - 20',
            'period_4_amount'   => $p4,
            'period_5_label'    => $l5 ?: '21 - 25',
            'period_5_amount'   => $p5,
            'period_6_label'    => $l6 ?: '26 - 30/31',
            'period_6_amount'   => $p6,
            'total_est_invoice' => $totalEst,
            'updated_at'        => date('Y-m-d H:i:s'),
        ];

        if ($existing) {
            return (bool)$this->update($existing['id'], $data);
        } else {
            $data['created_at'] = date('Y-m-d H:i:s');
            return (bool)$this->insert($data);
        }
    }
}
