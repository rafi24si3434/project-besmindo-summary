<?php

namespace App\Models;

use CodeIgniter\Model;

class ContractWorkOrderModel extends Model
{
    protected $DBGroup       = 'default';
    protected $table         = 'contract_work_orders';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    protected $allowedFields = [
        'contract_id',
        'rig_id',
        'wo_number',
        'item_name',
        'charge_type',
        'unit_rate',
        'qty_days',
        'total_value',
        'start_date',
        'end_date',
        'status',
        'invoice_status',
        'attachment_spk',
        'notes',
        'created_at',
        'updated_at',
    ];

    public const STATUS_DRAFT     = 'draft';
    public const STATUS_ACTIVE    = 'active';
    public const STATUS_COMPLETED = 'completed';
    public const STATUS_CANCELLED = 'cancelled';

    public const CHARGE_DAILY_LUMP_SUM = 'daily_lump_sum';
    public const CHARGE_ACTUAL_USAGE    = 'actual_usage';

    /**
     * Hitung durasi hari dan total nilai WO berdasarkan skema tarif
     * 
     * @param string $chargeType 'daily_lump_sum' | 'actual_usage'
     * @param float $unitRate Tarif satuan (Rp)
     * @param string $startDate 'YYYY-MM-DD'
     * @param string $endDate 'YYYY-MM-DD'
     * @param float $qtyDaysManual Input manual untuk actual_usage
     * @return array ['qty_days' => float, 'total_value' => float]
     */
    public function calculateQtyAndTotal(
        string $chargeType,
        float $unitRate,
        string $startDate,
        string $endDate,
        float $qtyDaysManual = 0.0
    ): array {
        $unitRate = max(0.0, $unitRate);

        if ($chargeType === self::CHARGE_DAILY_LUMP_SUM) {
            $t1 = strtotime($startDate);
            $t2 = strtotime($endDate);
            if ($t1 && $t2 && $t2 >= $t1) {
                // Selisih hari inklusif (contoh: 1 Nov s/d 15 Nov = 15 hari)
                $qtyDays = (float)(round(($t2 - $t1) / 86400) + 1);
            } else {
                $qtyDays = 1.0;
            }
        } else {
            // actual_usage: admin menginput jumlah hari / pemakaian aktual secara manual
            $qtyDays = max(0.0, $qtyDaysManual);
        }

        $totalValue = round($qtyDays * $unitRate, 2);

        return [
            'qty_days'    => $qtyDays,
            'total_value' => $totalValue,
        ];
    }

    /**
     * Validasi Aturan Bisnis Kontrak Induk & Rig
     * 1. Kontrak Induk wajib Aktif (bukan Arsip / Ditutup / Expired)
     * 2. Rig wajib terdaftar pada Kontrak Induk tersebut
     * 3. Rentang tanggal WO wajib berada di dalam masa berlaku Kontrak Induk
     */
    public function validateMasterContract(
        int $contractId,
        int $rigId,
        string $startDate,
        string $endDate
    ): array {
        $kontrak = $this->db->table('kontrak')->where('id', $contractId)->get()->getRowArray();
        if (!$kontrak) {
            return [
                'valid'   => false,
                'message' => 'Kontrak Induk tidak ditemukan di dalam sistem database.',
                'kontrak' => null,
            ];
        }

        $today = date('Y-m-d');

        // 1. Validasi status aktif kontrak induk
        if ((int)($kontrak['is_archived'] ?? 0) === 1 || $kontrak['status'] === 'Ditutup') {
            return [
                'valid'   => false,
                'message' => "Kontrak Induk '{$kontrak['nomor_kontrak']}' telah diarsipkan atau berstatus Ditutup (Read-Only). WO tidak dapat dibuat pada kontrak yang telah selesai.",
                'kontrak' => $kontrak,
            ];
        }

        // 2. Validasi apakah rig terpasang pada kontrak
        $link = $this->db->table('kontrak_rig')
            ->where('kontrak_id', $contractId)
            ->where('rig_id', $rigId)
            ->get()->getRowArray();

        if (!$link) {
            $rig = $this->db->table('rigs')->where('id', $rigId)->get()->getRowArray();
            $rigCode = $rig['kode'] ?? "#{$rigId}";
            return [
                'valid'   => false,
                'message' => "Rig {$rigCode} tidak terdaftar pada Kontrak Induk '{$kontrak['nomor_kontrak']}'. Pastikan alokasi armada rig sesuai.",
                'kontrak' => $kontrak,
            ];
        }

        // 3. Validasi rentang tanggal WO
        if ($startDate > $endDate) {
            return [
                'valid'   => false,
                'message' => 'Tanggal mulai WO tidak boleh lebih besar dari tanggal selesai.',
                'kontrak' => $kontrak,
            ];
        }

        $kMulai   = $kontrak['tanggal_mulai'];
        $kSelesai = $kontrak['tanggal_selesai'];

        if ($startDate < $kMulai || $endDate > $kSelesai) {
            $fmtMulai   = date('d/m/Y', strtotime($kMulai));
            $fmtSelesai = date('d/m/Y', strtotime($kSelesai));
            return [
                'valid'   => false,
                'message' => "Rentang tanggal WO (" . date('d/m/Y', strtotime($startDate)) . " s/d " . date('d/m/Y', strtotime($endDate)) . ") wajib berada di dalam masa berlaku Kontrak Induk ({$fmtMulai} s/d {$fmtSelesai}).",
                'kontrak' => $kontrak,
            ];
        }

        return [
            'valid'   => true,
            'message' => 'Validasi Kontrak Induk & Rig berhasil dipenuhi.',
            'kontrak' => $kontrak,
        ];
    }

    /**
     * Hitung dampak budget terhadap Pagu Provisional Sum Kontrak Induk
     * 
     * Sisa Prov. Sum = Pagu Prov. Sum - Total Nilai WO Aktif/Selesai
     */
    public function checkBudgetImpact(
        int $contractId,
        float $woTotalValue,
        ?int $excludeWoId = null
    ): array {
        $kontrak = $this->db->table('kontrak')->where('id', $contractId)->get()->getRowArray();
        $paguProvSum = (float)($kontrak['prov_sum_value'] ?? 0);

        // Ambil total nilai WO aktif / selesai lainnya pada kontrak ini
        $builder = $this->db->table('contract_work_orders')
            ->select('COALESCE(SUM(total_value), 0) as used_wo_value')
            ->where('contract_id', $contractId)
            ->whereIn('status', [self::STATUS_ACTIVE, self::STATUS_COMPLETED]);

        if ($excludeWoId) {
            $builder->where('id !=', $excludeWoId);
        }

        $row = $builder->get()->getRowArray();
        $currentUsed = (float)($row['used_wo_value'] ?? 0);

        $remainingBefore = $paguProvSum - $currentUsed;
        $remainingAfter  = $paguProvSum - ($currentUsed + $woTotalValue);
        $isOverBudget    = ($remainingAfter < 0);
        $overAmount      = $isOverBudget ? abs($remainingAfter) : 0.0;

        return [
            'pagu_prov_sum'    => $paguProvSum,
            'current_used'     => $currentUsed,
            'wo_total_value'   => $woTotalValue,
            'remaining_before' => $remainingBefore,
            'remaining_after'  => $remainingAfter,
            'is_over_budget'   => $isOverBudget,
            'over_amount'      => $overAmount,
        ];
    }

    /**
     * Audit Lock Check:
     * WO berstatus completed (BAST) atau yang Kontrak Induknya diarsipkan otomatis menjadi read-only.
     */
    public function canEditOrDelete(int $id): array
    {
        $wo = $this->getWithDetails($id);
        if (!$wo) {
            return ['allowed' => false, 'reason' => 'Work Order tidak ditemukan.'];
        }

        if ($wo['status'] === self::STATUS_COMPLETED) {
            return [
                'allowed' => false,
                'reason'  => "Audit Lock: Work Order {$wo['wo_number']} telah berstatus Selesai (BAST) dan telah dikunci. Berkas bersifat read-only dan tidak boleh diubah atau dihapus permanen.",
            ];
        }

        if ((int)($wo['is_contract_archived'] ?? 0) === 1 || $wo['contract_status'] === 'Ditutup') {
            return [
                'allowed' => false,
                'reason'  => "Audit Lock: Kontrak Induk {$wo['nomor_kontrak']} telah diarsipkan / ditutup. Seluruh child contract (WO) otomatis menjadi read-only.",
            ];
        }

        return ['allowed' => true, 'reason' => 'Work Order dapat diedit atau dihapus.'];
    }

    /**
     * Ambil 1 record WO lengkap dengan detail Kontrak Induk dan Rig
     */
    public function getWithDetails(int $id): ?array
    {
        $row = $this->db->table('contract_work_orders cwo')
            ->select('cwo.*, 
                      k.nomor_kontrak, k.nama_kontrak, k.prov_sum_value as contract_prov_sum, 
                      k.tanggal_mulai as contract_start, k.tanggal_selesai as contract_end, 
                      k.status as contract_status, k.is_archived as is_contract_archived,
                      r.kode as rig_kode, r.nama_rig')
            ->join('kontrak k', 'k.id = cwo.contract_id', 'left')
            ->join('rigs r', 'r.id = cwo.rig_id', 'left')
            ->where('cwo.id', $id)
            ->get()->getRowArray();

        if ($row) {
            $this->enrichWorkOrder($row);
        }

        return $row;
    }

    /**
     * Ambil seluruh daftar WO dengan filter opsional
     */
    public function getAllWithDetails(array $filters = []): array
    {
        $builder = $this->db->table('contract_work_orders cwo')
            ->select('cwo.*, 
                      k.nomor_kontrak, k.nama_kontrak, k.prov_sum_value as contract_prov_sum, 
                      k.tanggal_mulai as contract_start, k.tanggal_selesai as contract_end, 
                      k.status as contract_status, k.is_archived as is_contract_archived,
                      r.kode as rig_kode, r.nama_rig')
            ->join('kontrak k', 'k.id = cwo.contract_id', 'left')
            ->join('rigs r', 'r.id = cwo.rig_id', 'left')
            ->orderBy('cwo.id', 'DESC');

        if (!empty($filters['contract_id'])) {
            $builder->where('cwo.contract_id', (int)$filters['contract_id']);
        }
        if (!empty($filters['rig_id'])) {
            $builder->where('cwo.rig_id', (int)$filters['rig_id']);
        }
        if (!empty($filters['status'])) {
            $builder->where('cwo.status', $filters['status']);
        }
        if (!empty($filters['search'])) {
            $s = $filters['search'];
            $builder->groupStart()
                ->like('cwo.wo_number', $s)
                ->orLike('cwo.item_name', $s)
                ->orLike('k.nomor_kontrak', $s)
                ->orLike('r.kode', $s)
                ->groupEnd();
        }

        $rows = $builder->get()->getResultArray();

        foreach ($rows as &$r) {
            $this->enrichWorkOrder($r);
        }

        return $rows;
    }

    /**
     * Ambil daftar WO untuk kontrak tertentu
     */
    public function getWorkOrdersByContract(int $contractId): array
    {
        return $this->getAllWithDetails(['contract_id' => $contractId]);
    }

    /**
     * Ambil WO yang sedang aktif di Rig tertentu (untuk badge Daily Report & Detail Rig)
     */
    public function getActiveWorkOrdersByRig(int $rigId, ?string $asOfDate = null): array
    {
        $asOfDate = $asOfDate ?: date('Y-m-d');

        $rows = $this->db->table('contract_work_orders cwo')
            ->select('cwo.*, r.kode as rig_kode, r.nama_rig, k.nomor_kontrak')
            ->join('kontrak k', 'k.id = cwo.contract_id', 'left')
            ->join('rigs r', 'r.id = cwo.rig_id', 'left')
            ->where('cwo.rig_id', $rigId)
            ->where('cwo.status', self::STATUS_ACTIVE)
            ->where('cwo.start_date <=', $asOfDate)
            ->where('cwo.end_date >=', $asOfDate)
            ->orderBy('cwo.end_date', 'ASC')
            ->get()->getResultArray();

        foreach ($rows as &$r) {
            $this->enrichWorkOrder($r);
        }

        return $rows;
    }

    /**
     * Hitung total pendapatan tambahan (WO / Prov Sum) per Rig untuk bulan & tahun tertentu
     * Digunakan oleh Monthly Report untuk memisahkan ODR Utama vs WO Tambahan
     */
    public function getMonthlyRevenueByRig(int $rigId, int $bulan, int $tahun): float
    {
        return $this->getMonthlyRevenueByRigBatch($bulan, $tahun, $rigId)[$rigId] ?? 0.0;
    }

    /**
     * Versi batch: satu query untuk semua rig (atau satu rig bila $onlyRigId diisi).
     * Hasil: [rig_id => total revenue WO pada bulan tsb].
     */
    public function getMonthlyRevenueByRigBatch(int $bulan, int $tahun, ?int $onlyRigId = null): array
    {
        $firstDay = sprintf('%04d-%02d-01', $tahun, $bulan);
        $lastDay  = date('Y-m-t', strtotime($firstDay));

        // Ambil semua WO yang aktif atau selesai dan rentang waktunya beririsan dengan bulan tersebut
        $builder = $this->db->table('contract_work_orders')
            ->whereIn('status', [self::STATUS_ACTIVE, self::STATUS_COMPLETED])
            ->where('start_date <=', $lastDay)
            ->where('end_date >=', $firstDay);

        if ($onlyRigId !== null) {
            $builder->where('rig_id', $onlyRigId);
        }

        $totals = [];

        foreach ($builder->get()->getResultArray() as $wo) {
            $rigId = (int)$wo['rig_id'];
            $rate  = (float)$wo['unit_rate'];
            $type  = $wo['charge_type'];
            $totals[$rigId] ??= 0.0;

            if ($type === self::CHARGE_DAILY_LUMP_SUM) {
                // Hitung hari irisan yang jatuh pada bulan ini
                $overlapStart = max(strtotime($firstDay), strtotime($wo['start_date']));
                $overlapEnd   = min(strtotime($lastDay), strtotime($wo['end_date']));

                if ($overlapEnd >= $overlapStart) {
                    $overlapDays = (float)(round(($overlapEnd - $overlapStart) / 86400) + 1);
                    $totals[$rigId] += round($overlapDays * $rate, 2);
                }
            } else {
                // actual_usage: jika start_date atau end_date di bulan ini, atau proporsional durasi
                $overlapStart = max(strtotime($firstDay), strtotime($wo['start_date']));
                $overlapEnd   = min(strtotime($lastDay), strtotime($wo['end_date']));

                $t1 = strtotime($wo['start_date']);
                $t2 = strtotime($wo['end_date']);
                $spanDays = max(1.0, (float)(round(($t2 - $t1) / 86400) + 1));

                if ($overlapEnd >= $overlapStart) {
                    $overlapDays = (float)(round(($overlapEnd - $overlapStart) / 86400) + 1);
                    $ratio = min(1.0, $overlapDays / $spanDays);
                    $totals[$rigId] += round((float)$wo['total_value'] * $ratio, 2);
                }
            }
        }

        return $totals;
    }

    /**
     * Ringkasan KPI Eksekutif Provisional Sum & Work Orders
     */
    public function getKpiSummary(): array
    {
        // 1. Total Pagu Prov. Sum dari Kontrak Aktif
        $rowKontrak = $this->db->table('kontrak')
            ->select('COALESCE(SUM(prov_sum_value), 0) as total_pagu')
            ->where('is_archived', 0)
            ->where('status !=', 'Ditutup')
            ->get()->getRowArray();
        $totalPagu = (float)($rowKontrak['total_pagu'] ?? 0);

        // 2. Total Nilai WO Terpakai (active + completed)
        $rowWo = $this->db->table('contract_work_orders')
            ->select('
                COUNT(id) as total_items,
                COALESCE(SUM(CASE WHEN status IN (\'active\', \'completed\') THEN total_value ELSE 0 END), 0) as total_invoice,
                COALESCE(SUM(CASE WHEN status = \'active\' THEN 1 ELSE 0 END), 0) as active_count,
                COALESCE(SUM(CASE WHEN status = \'completed\' THEN 1 ELSE 0 END), 0) as completed_count,
                COALESCE(SUM(CASE WHEN status = \'draft\' THEN 1 ELSE 0 END), 0) as draft_count
            ')
            ->get()->getRowArray();

        $totalInvoice = (float)($rowWo['total_invoice'] ?? 0);
        $totalItems   = (int)($rowWo['total_items'] ?? 0);

        return [
            'total_items'     => $totalItems,
            'total_pagu'      => $totalPagu,
            'total_invoice'   => $totalInvoice,
            'total_remaining' => $totalPagu - $totalInvoice,
            'active_count'    => (int)($rowWo['active_count'] ?? 0),
            'completed_count' => (int)($rowWo['completed_count'] ?? 0),
            'draft_count'     => (int)($rowWo['draft_count'] ?? 0),
        ];
    }

    /**
     * Kirim Work Order ke Pipeline Invoice (Tahap 1: Prepare to CA)
     */
    public function sendToPipeline(int $woId, ?string $customRemark = null): array
    {
        $wo = $this->getWithDetails($woId);
        if (!$wo) {
            return ['status' => 'error', 'message' => 'Work Order tidak ditemukan.'];
        }

        if ($wo['status'] === self::STATUS_CANCELLED) {
            return ['status' => 'error', 'message' => 'Work Order berstatus Dibatalkan tidak dapat dikirim ke Pipeline Invoice.'];
        }

        // Cek apakah sudah pernah dikirim ke pipeline
        $existing = $this->db->table('invoice_pipeline')
            ->where('wo_id', $woId)
            ->get()->getRowArray();

        if ($existing) {
            return [
                'status'  => 'info',
                'message' => "Work Order ini sudah terdaftar di Pipeline Invoice pada tahap '{$existing['tahap']}'.",
                'pipeline_id' => $existing['id'],
            ];
        }

        $periodeLabel = "WO #{$wo['wo_number']} - {$wo['item_name']}";
        $nominal      = (float)$wo['total_value'];
        $durasiHari   = (int)ceil((float)$wo['qty_days']);
        $remark       = $customRemark ?: "Permintaan Tambahan (SPK Tambahan): {$wo['item_name']} - Tarif: Rp " . number_format($wo['unit_rate'], 0, ',', '.') . " ({$wo['charge_type']})";

        $pipelineData = [
            'kontrak_id'        => (int)$wo['contract_id'],
            'rig_id'            => (int)$wo['rig_id'],
            'wo_id'             => $woId,
            'periode_label'     => $periodeLabel,
            'tanggal_mulai'     => $wo['start_date'],
            'tanggal_selesai'   => $wo['end_date'],
            'item_type'         => 'Provisional Sum / WO',
            'nominal'           => $nominal,
            'tahap'             => 'Prepare to CA',
            'durasi_hari_kerja' => $durasiHari,
            'tanggal_bayar'     => null,
            'remark'            => $remark,
            'created_at'        => date('Y-m-d H:i:s'),
            'updated_at'        => date('Y-m-d H:i:s'),
        ];

        $this->db->table('invoice_pipeline')->insert($pipelineData);
        $pipelineId = $this->db->insertID();

        // Update status invoice di work order
        $this->update($woId, [
            'invoice_status' => 'Prepare to CA',
        ]);

        return [
            'status'      => 'success',
            'message'     => "Work Order #{$wo['wo_number']} berhasil dikirim ke Pipeline Invoice (Tahap: Prepare to CA).",
            'pipeline_id' => $pipelineId,
        ];
    }

    /**
     * Selesaikan Work Order (BAST) & Aktifkan Audit Lock
     */
    public function completeWorkOrder(int $woId): array
    {
        $wo = $this->find($woId);
        if (!$wo) {
            return ['status' => 'error', 'message' => 'Work Order tidak ditemukan.'];
        }

        $this->update($woId, [
            'status'         => self::STATUS_COMPLETED,
            'invoice_status' => ($wo['invoice_status'] === 'unbilled' ? 'BAST' : $wo['invoice_status']),
            'updated_at'     => date('Y-m-d H:i:s'),
        ]);

        return [
            'status'  => 'success',
            'message' => "Work Order #{$wo['wo_number']} berhasil diselesaikan (Status BAST). Audit Lock telah diaktifkan.",
        ];
    }

    /**
     * Helper untuk format display data
     */
    protected function enrichWorkOrder(array &$row): void
    {
        $unitRate   = (float)($row['unit_rate'] ?? 0);
        $qtyDays    = (float)($row['qty_days'] ?? 0);
        $totalValue = (float)($row['total_value'] ?? 0);

        $row['unit_rate_formatted']   = 'Rp ' . number_format($unitRate, 0, ',', '.');
        $row['total_value_formatted'] = 'Rp ' . number_format($totalValue, 0, ',', '.');
        $row['qty_days_formatted']    = (fmod($qtyDays, 1.0) == 0.0) ? (int)$qtyDays : number_format($qtyDays, 1, ',', '.');

        $row['start_date_formatted']  = !empty($row['start_date']) ? date('d M Y', strtotime($row['start_date'])) : '-';
        $row['end_date_formatted']    = !empty($row['end_date']) ? date('d M Y', strtotime($row['end_date'])) : '-';
        $row['periode_formatted']     = "{$row['start_date_formatted']} s/d {$row['end_date_formatted']}";

        $isCompleted = ($row['status'] === self::STATUS_COMPLETED);
        $isArchived  = ((int)($row['is_contract_archived'] ?? 0) === 1 || ($row['contract_status'] ?? '') === 'Ditutup');
        $row['is_locked'] = ($isCompleted || $isArchived);

        // Status Badge Style
        switch ($row['status']) {
            case self::STATUS_ACTIVE:
                $row['status_label'] = 'Aktif';
                $row['status_badge'] = 'bg-emerald-500/10 text-emerald-400 border border-emerald-500/30';
                break;
            case self::STATUS_COMPLETED:
                $row['status_label'] = 'Selesai (BAST)';
                $row['status_badge'] = 'bg-blue-500/10 text-blue-400 border border-blue-500/30';
                break;
            case self::STATUS_DRAFT:
                $row['status_label'] = 'Draft';
                $row['status_badge'] = 'bg-slate-500/10 text-slate-400 border border-slate-500/30';
                break;
            case self::STATUS_CANCELLED:
                $row['status_label'] = 'Dibatalkan';
                $row['status_badge'] = 'bg-rose-500/10 text-rose-400 border border-rose-500/30';
                break;
            default:
                $row['status_label'] = ucfirst($row['status']);
                $row['status_badge'] = 'bg-slate-800 text-slate-300 border border-slate-700';
        }

        // Invoice Status Badge
        $inv = $row['invoice_status'] ?? 'unbilled';
        if ($inv === 'unbilled') {
            $row['invoice_label'] = 'Belum Ditagih';
            $row['invoice_badge'] = 'bg-slate-500/10 text-slate-400 border border-slate-500/20';
        } elseif ($inv === 'Sudah Dibayar') {
            $row['invoice_label'] = 'Sudah Dibayar';
            $row['invoice_badge'] = 'bg-emerald-500/15 text-emerald-300 border border-emerald-500/30';
        } else {
            $row['invoice_label'] = $inv;
            $row['invoice_badge'] = 'bg-amber-500/15 text-amber-300 border border-amber-500/30';
        }
    }
}
