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
}
