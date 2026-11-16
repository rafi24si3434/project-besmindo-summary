<?php

namespace App\Models;

use CodeIgniter\Model;

class KontrakBaselineInvoicingModel extends Model
{
    protected $DBGroup       = 'default';
    protected $table         = 'kontrak_baseline_invoicing';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = [
        'kontrak_id',
        'rig_id',
        'baseline_invoice_value',
        'baseline_invoice_payment',
        'payment_this_month',
        'prov_sum_pagu',
        'prov_sum_invoice',
        'remarks_eoc',
        'created_at',
        'updated_at',
    ];

    /**
     * Ambil data komprehensif Tab 1: Contract Value Status & Estimasi Selesai Budget
     * Mengintegrasikan data kontrak payung, baseline Excel Sept 2026, dan penambahan real-time dari invoice pipeline.
     */
    public function getContractValueStatusList(string $cutoffDate = ''): array
    {
        $today = !empty($cutoffDate) ? strtotime($cutoffDate) : time();
        $cutoffDateStr = date('Y-m-d', $today);

        // Ambil mapping kontrak dan rig
        $rows = $this->db->table('kontrak_rig kr')
            ->select('kr.*, k.nomor_kontrak, k.nama_kontrak, k.nilai_kontrak, k.prov_sum_value as kontrak_prov_sum, k.tanggal_mulai as k_mulai, k.tanggal_selesai as k_selesai, k.status as k_status, k.remarks_eoc as k_remarks_eoc, r.kode as rig_kode, r.nama_rig, r.odr as rig_odr, r.aktif as rig_aktif')
            ->join('kontrak k', 'k.id = kr.kontrak_id')
            ->join('rigs r', 'r.id = kr.rig_id')
            ->orderBy('k.id DESC, r.id ASC')
            ->get()->getResultArray();

        // Hitung berapa rig aktif per kontrak_id (untuk pembagian ODR jika 1 kontrak dipakai bersama)
        $rigsPerKontrak = [];
        $odrTotalPerKontrak = [];
        foreach ($rows as $r) {
            $kId = (int)$r['kontrak_id'];
            $rigsPerKontrak[$kId] = ($rigsPerKontrak[$kId] ?? 0) + 1;
            $odrVal = (float)$r['odr'] > 0 ? (float)$r['odr'] : (float)$r['rig_odr'];
            $odrTotalPerKontrak[$kId] = ($odrTotalPerKontrak[$kId] ?? 0) + $odrVal;
        }

        // Ambil baseline data
        $baselines = $this->db->table('kontrak_baseline_invoicing')->get()->getResultArray();
        $baselineMap = [];
        foreach ($baselines as $b) {
            $key = $b['kontrak_id'] . '_' . $b['rig_id'];
            $baselineMap[$key] = $b;
        }

        // Ambil tambahan pembayaran riil dari invoice_pipeline tahap 'Sudah Dibayar'
        $pipelinePaid = $this->db->table('invoice_pipeline')
            ->select('kontrak_id, rig_id, COALESCE(SUM(nominal), 0) as paid_sum')
            ->where('tahap', 'Sudah Dibayar')
            ->groupBy(['kontrak_id', 'rig_id'])
            ->get()->getResultArray();
        $pipelinePaidMap = [];
        foreach ($pipelinePaid as $pp) {
            $key = $pp['kontrak_id'] . '_' . $pp['rig_id'];
            $pipelinePaidMap[$key] = (float)$pp['paid_sum'];
        }

        $result = [];
        foreach ($rows as $r) {
            $kId = (int)$r['kontrak_id'];
            $rId = (int)$r['rig_id'];
            $key = "{$kId}_{$rId}";

            $base = $baselineMap[$key] ?? null;
            $paguKontrak = (float)$r['nilai_kontrak'];

            // Jika ada baseline, gunakan angka baseline + invoice pipeline dinamis
            $invVal   = (float)($base['baseline_invoice_value'] ?? 0);
            $invPay   = (float)($base['baseline_invoice_payment'] ?? 0) + ($pipelinePaidMap[$key] ?? 0);
            $payMonth = (float)($base['payment_this_month'] ?? 0);
            $provSumPagu = (float)($base['prov_sum_pagu'] ?? 0) ?: (float)$r['kontrak_prov_sum'];
            $provSumInv  = (float)($base['prov_sum_invoice'] ?? 0);

            $outstanding    = $invVal - $invPay;
            $remainingValue = $paguKontrak - $invVal;

            $odr = (float)$r['odr'] > 0 ? (float)$r['odr'] : (float)$r['rig_odr'];

            // Kalkulasi Sisa Hari (DAYS) & Sisa Bulan (MONTHS)
            // Jika kontrak dipakai oleh beberapa rig, Remaining Value dibagi ODR gabungan rig aktif pada kontrak tersebut
            $sharedOdr = ($odrTotalPerKontrak[$kId] ?? 0) > 0 ? $odrTotalPerKontrak[$kId] : $odr;
            $days = ($sharedOdr > 0) ? ($remainingValue / $sharedOdr) : 0;
            $months = $days / 30.4;

            // Perkiraan Tanggal Selesai Berdasarkan Budget (Contract Finish Estimasi Budget)
            $estFinishTime = $today + (int)round($days * 86400);
            $estFinishDate = date('Y-m-d', $estFinishTime);

            // Bandingkan dengan Tanggal Berakhir Resmi Kontrak (EOC)
            $eocTime = strtotime($r['tanggal_selesai'] ?: $r['k_selesai']);
            $eocDate = date('Y-m-d', $eocTime);

            // Indikator Over-burn: jika budget habis sebelum tanggal akhir kontrak resmi
            $isOverburn = ($estFinishTime < $eocTime) && ($remainingValue > 0);
            $diffDaysEoc = (int)round(($estFinishTime - $eocTime) / 86400);

            $remarks = !empty($base['remarks_eoc']) ? $base['remarks_eoc'] : ($r['k_remarks_eoc'] ?? '');

            $result[] = [
                'kontrak_id'             => $kId,
                'rig_id'                 => $rId,
                'nomor_kontrak'          => $r['nomor_kontrak'],
                'nama_kontrak'           => $r['nama_kontrak'],
                'rig_kode'               => $r['rig_kode'],
                'nama_rig'               => $r['nama_rig'],
                'tanggal_mulai'          => $r['tanggal_mulai'] ?: $r['k_mulai'],
                'tanggal_selesai'        => $r['tanggal_selesai'] ?: $r['k_selesai'],
                'contract_value'         => $paguKontrak,
                'invoice_value'          => $invVal,
                'invoice_payment'        => $invPay,
                'payment_this_month'     => $payMonth,
                'outstanding'            => $outstanding,
                'remaining_value'        => $remainingValue,
                'prov_sum_pagu'          => $provSumPagu,
                'prov_sum_invoice'       => $provSumInv,
                'prov_sum_remaining'     => $provSumPagu - $provSumInv,
                'odr'                    => $odr,
                'days'                   => $days,
                'months'                 => $months,
                'est_finish_date'        => $estFinishDate,
                'eoc_date'               => $eocDate,
                'is_overburn'            => $isOverburn,
                'diff_days_eoc'          => $diffDaysEoc,
                'remarks'                => $remarks,
                'shared_rigs_count'      => $rigsPerKontrak[$kId] ?? 1,
            ];
        }

        return $result;
    }

    /**
     * Alias method untuk getExecutiveTotals()
     */
    public function getExecutiveSummaryTotals(): array
    {
        return $this->getExecutiveTotals();
    }

    /**
     * Hitung total ringkasan eksekutif Contract Value Status
     */
    public function getExecutiveTotals(): array
    {
        $list = $this->getContractValueStatusList();

        $totContractValue = 0;
        $totInvoiceValue  = 0;
        $totInvoicePaid   = 0;
        $totOutstanding   = 0;
        $totRemaining     = 0;
        $totPaymentMonth  = 0;
        $totProvSumPagu   = 0;
        $totProvSumInv    = 0;

        // Hindari menghitung dobel pagu kontrak jika kontrak memiliki banyak rig
        $countedKontrak = [];
        foreach ($list as $item) {
            $kId = $item['kontrak_id'];
            if (!isset($countedKontrak[$kId])) {
                $totContractValue += $item['contract_value'];
                $totProvSumPagu   += $item['prov_sum_pagu'];
                $countedKontrak[$kId] = true;
            }

            $totInvoiceValue  += $item['invoice_value'];
            $totInvoicePaid   += $item['invoice_payment'];
            $totPaymentMonth  += $item['payment_this_month'];
            $totOutstanding   += $item['outstanding'];
            $totRemaining     += $item['remaining_value'];
            $totProvSumInv    += $item['prov_sum_invoice'];
        }

        return [
            'total_contract_value' => $totContractValue,
            'total_invoice_value'  => $totInvoiceValue,
            'total_invoice_paid'   => $totInvoicePaid,
            'total_payment_month'  => $totPaymentMonth,
            'total_outstanding'    => $totOutstanding,
            'total_remaining'      => $totRemaining,
            'total_prov_sum_pagu'  => $totProvSumPagu,
            'total_prov_sum_inv'   => $totProvSumInv,
            'total_prov_sum_rem'   => $totProvSumPagu - $totProvSumInv,
        ];
    }
}
