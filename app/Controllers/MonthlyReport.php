<?php

namespace App\Controllers;

use App\Models\RigModel;
use App\Models\MonthlySummaryModel;
use App\Models\KategoriDowntimeModel;
use App\Models\NptModel;
use App\Models\RauSettingModel;
use App\Models\ActivityLogModel;

class MonthlyReport extends BaseController
{
    protected $rigModel;
    protected $monthlySummaryModel;
    protected $kategoriModel;
    protected $nptModel;
    protected $rauSettingModel;

    public function __construct()
    {
        $this->rigModel = new RigModel();
        $this->monthlySummaryModel = new MonthlySummaryModel();
        $this->kategoriModel = new KategoriDowntimeModel();
        $this->nptModel = new NptModel();
        $this->rauSettingModel = new RauSettingModel();
    }

    public function index()
    {
        $bulan = (int)$this->request->getGet('bulan') ?: (int)date('n');
        $tahun = (int)$this->request->getGet('tahun') ?: (int)date('Y');
        return redirect()->to(base_url("monthly-report/{$bulan}/{$tahun}"));
    }

    public function view(int $bulan, int $tahun)
    {
        $rigs = $this->rigModel->getRigAktif();

        // Ambil summary yang sudah terhitung secara instan
        $summaries = $this->monthlySummaryModel->getByBulanTahun($bulan, $tahun);

        // Hanya hitung otomatis jika ada rig yang belum memiliki record di database
        $hasMissing = false;
        foreach ($summaries as $s) {
            if (empty($s['id'])) {
                $this->monthlySummaryModel->hitungDanSimpan((int)$s['rig_id'], $bulan, $tahun);
                $hasMissing = true;
            }
        }
        if ($hasMissing) {
            $summaries = $this->monthlySummaryModel->getByBulanTahun($bulan, $tahun);
        }
        $kategoriList = $this->kategoriModel->getKategoriAktif();
        $summaryAllRig = $this->nptModel->getSummaryAllRig($bulan, $tahun);

        // Aggregate Totals across all rigs
        $totMiru = 0;
        $totOps = 0;
        $totWell = 0;
        $totSbwc = 0;
        $totUnpaid = 0;
        $totYearly = 0;
        $totRevTarget = 0;
        $totRevActual = 0;
        $totJam = 0;

        $activeRigsCount = 0;
        $sumRel = 0;
        $sumAvail = 0;
        $sumUtil = 0;
        $sumAvgMiru = 0;
        $sumAvgCycleTime = 0;

        foreach ($summaries as $s) {
            $rJam = (float)($s['total_jam'] ?? 0);
            $totMiru += (float)($s['total_miru'] ?? 0);
            $totOps += (float)($s['total_ops'] ?? 0);
            $totWell += (int)($s['total_well_job'] ?? 0);
            $totSbwc += (float)($s['sbwc_jam'] ?? 0);
            $totUnpaid += (float)($s['unpaid_jam'] ?? 0);
            $totYearly += (float)($s['yearly_jam'] ?? 0);
            $totRevTarget += (float)($s['revenue_target'] ?? 0);
            $totRevActual += (float)($s['revenue_actual'] ?? 0);
            $totJam += $rJam;

            if ($rJam > 0) {
                $activeRigsCount++;
                $sumRel += (float)($s['reliability'] ?? 0);
                $sumAvail += (float)($s['availability'] ?? 0);
                $sumUtil += (float)($s['utilization'] ?? 0);
                $sumAvgMiru += (float)($s['avg_miru'] ?? 0);
                $sumAvgCycleTime += (float)($s['avg_cycle_time'] ?? 0);
            }
        }

        // Formula Excel SUMMARY Row 22: AVERAGE(D5:D21), AVERAGE(E5:E21), AVERAGE(F5:F21)
        $avgReliability = $activeRigsCount > 0 ? ($sumRel / $activeRigsCount) : 0;
        $avgAvailability = $activeRigsCount > 0 ? ($sumAvail / $activeRigsCount) : 0;
        $avgUtilization = $activeRigsCount > 0 ? ($sumUtil / $activeRigsCount) : 0;
        $avgMiruAll = $totWell > 0 ? ($totMiru / $totWell) : 0;
        $avgCycleTimeAll = $totWell > 0 ? ($totJam - ($totWell - $activeRigsCount)) / $totWell : 0;

        // ══════════════════════════════════════════════════════════════════════
        // SINKRONISASI SINGLE SOURCE OF TRUTH: REVENUE ODR + REVENUE WO
        // ══════════════════════════════════════════════════════════════════════
        $woModel  = new \App\Models\ContractWorkOrderModel();
        $totRevWo = 0.0;
        $woRevenueByRig = $woModel->getMonthlyRevenueByRigBatch($bulan, $tahun);
        foreach ($summaries as &$s) {
            $rId   = (int)$s['rig_id'];
            $woRev = $woRevenueByRig[$rId] ?? 0.0;
            $s['revenue_odr']       = (float)($s['revenue_actual'] ?? 0);
            $s['revenue_wo']        = $woRev;
            $s['revenue_total_est'] = $s['revenue_odr'] + $woRev;
            $totRevWo += $woRev;
        }
        unset($s);

        $totRevOdr        = $totRevActual;
        $totRevGrandTotal = $totRevOdr + $totRevWo;

        $rauSetting = $this->rauSettingModel->getSetting();

        $data = [
            'title'            => "Monthly Report - Bulan {$bulan}/{$tahun}",
            'page_title'       => "Monthly Report: Rekapitulasi Operasi Rig BMS",
            'page_subtitle'    => "Analisis KPI Reliabilitas (RAU), MIRU, Cycle Time, NPT Breakdown & Pendapatan",
            'bulan'            => $bulan,
            'tahun'            => $tahun,
            'summaries'        => $summaries,
            'kategoriList'     => $kategoriList,
            'summaryAllRig'    => $summaryAllRig,
            'rauSetting'       => $rauSetting,
            'totMiru'          => $totMiru,
            'totOps'           => $totOps,
            'totWell'          => $totWell,
            'totSbwc'          => $totSbwc,
            'totUnpaid'        => $totUnpaid,
            'totYearly'        => $totYearly,
            'totRevTarget'     => $totRevTarget,
            'totRevActual'     => $totRevActual,
            'totRevOdr'        => $totRevOdr,
            'totRevWo'         => $totRevWo,
            'totRevGrandTotal' => $totRevGrandTotal,
            'totJam'           => $totJam,
            'avgMiruAll'       => $avgMiruAll,
            'avgCycleTimeAll'  => $avgCycleTimeAll,
            'avgReliability'   => $avgReliability,
            'avgAvailability'  => $avgAvailability,
            'avgUtilization'   => $avgUtilization,
        ];

        return view('monthly_report/view', $data);
    }

    public function updateRauSetting()
    {
        $bulan = (int)$this->request->getPost('bulan') ?: (int)date('n');
        $tahun = (int)$this->request->getPost('tahun') ?: (int)date('Y');

        $targetPercent      = (float)$this->request->getPost('target_percent') ?: 95.00;
        $targetReliability  = (float)$this->request->getPost('target_reliability') ?: 99.00;
        $targetAvailability = (float)$this->request->getPost('target_availability') ?: 98.00;
        $targetUtilization  = (float)$this->request->getPost('target_utilization') ?: 90.00;
        $maxUnpaidHours     = (float)$this->request->getPost('max_unpaid_hours') ?: 16.00;
        $maxLvUnpaidHours   = (float)$this->request->getPost('max_lv_unpaid_hours') ?: 3.00;
        $colorPass          = trim((string)$this->request->getPost('color_pass')) ?: 'emerald';
        $colorFail          = trim((string)$this->request->getPost('color_fail')) ?: 'red';

        if ($targetReliability <= 0 || $targetReliability > 100 || $targetAvailability <= 0 || $targetAvailability > 100 || $targetUtilization <= 0 || $targetUtilization > 100) {
            return redirect()->to(base_url("monthly-report/{$bulan}/{$tahun}"))
                ->with('error', 'Target persentase KPI (Reliability, Availability, Utilization) harus berada di antara 0.01% hingga 100.00%.');
        }

        $this->rauSettingModel->saveSetting(
            $targetPercent,
            $colorPass,
            $colorFail,
            $targetReliability,
            $targetAvailability,
            $targetUtilization,
            $maxUnpaidHours,
            $maxLvUnpaidHours
        );

        ActivityLogModel::record(
            'MONTHLY_REPORT',
            'UPDATE_RAU_TARGET',
            "Memperbarui Target KPI Kebijakan Mutu: Reliability {$targetReliability}%, Availability {$targetAvailability}%, Utilization {$targetUtilization}%, Max Unpaid {$maxUnpaidHours}h"
        );

        return redirect()->to(base_url("monthly-report/{$bulan}/{$tahun}"))
            ->with('success', "Target Standar Kebijakan Mutu BMS berhasil diperbarui (Reliability ≥ {$targetReliability}%, Availability ≥ {$targetAvailability}%, Utilization ≥ {$targetUtilization}%, Max Unpaid < {$maxUnpaidHours} Jam).");
    }

    public function hitung()
    {
        $bulan = (int)$this->request->getPost('bulan');
        $tahun = (int)$this->request->getPost('tahun');

        $rigs = $this->rigModel->getRigAktif();
        foreach ($rigs as $r) {
            $this->monthlySummaryModel->hitungDanSimpan($r['id'], $bulan, $tahun);
        }

        return redirect()->to(base_url("monthly-report/{$bulan}/{$tahun}"))->with('success', 'Seluruh KPI bulanan berhasil dikalkulasi ulang.');
    }
}
