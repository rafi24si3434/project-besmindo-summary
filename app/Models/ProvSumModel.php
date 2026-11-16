<?php

namespace App\Models;

use CodeIgniter\Model;

class ProvSumModel extends Model
{
    protected $DBGroup       = 'default';
    protected $table         = 'provisional_sum_items';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = [
        'kontrak_id',
        'rig_id',
        'item_wo',
        'pagu_item',
        'invoice_value',
        'charge_rate',
        'charge_type',
        'periode_pemakaian',
        'target_date_finish',
        'status',
        'note',
        'created_at',
        'updated_at',
    ];

    /**
     * Ambil data item Provisional Sum lengkap dengan relasi kontrak dan rig
     */
    public function getAllWithDetails(array $filters = []): array
    {
        $builder = $this->db->table('provisional_sum_items psi')
            ->select('psi.*, k.nomor_kontrak, k.tanggal_mulai as kontrak_mulai, k.tanggal_selesai as kontrak_selesai, r.kode as rig_kode, r.nama_rig')
            ->join('kontrak k', 'k.id = psi.kontrak_id', 'left')
            ->join('rigs r', 'r.id = psi.rig_id', 'left')
            ->orderBy('r.id ASC, psi.id ASC');

        if (!empty($filters['rig_id'])) {
            $builder->where('psi.rig_id', (int)$filters['rig_id']);
        }
        if (!empty($filters['kontrak_id'])) {
            $builder->where('psi.kontrak_id', (int)$filters['kontrak_id']);
        }

        $items = $builder->get()->getResultArray();

        foreach ($items as &$item) {
            $pagu = (float)($item['pagu_item'] ?? 0);
            $inv  = (float)($item['invoice_value'] ?? 0);
            $rate = (float)($item['charge_rate'] ?? 0);

            $item['remaining_value'] = $pagu - $inv;
            $item['remaining_days']  = ($rate > 0) ? round($item['remaining_value'] / $rate, 1) : 0;
        }

        return $items;
    }

    /**
     * Ringkasan KPI Provisional Sum
     */
    public function getKpiSummary(): array
    {
        $row = $this->db->table('provisional_sum_items')
            ->select('COALESCE(SUM(pagu_item), 0) as total_pagu, COALESCE(SUM(invoice_value), 0) as total_invoice, COUNT(id) as total_items')
            ->get()->getRowArray();

        $pagu = (float)($row['total_pagu'] ?? 0);
        $inv  = (float)($row['total_invoice'] ?? 0);

        return [
            'total_items'     => (int)($row['total_items'] ?? 0),
            'total_pagu'      => $pagu,
            'total_invoice'   => $inv,
            'total_remaining' => $pagu - $inv,
        ];
    }
}
