<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Services\InvoicingExcelExportService;
use App\Models\ActivityLogModel;
use App\Models\KontrakBaselineInvoicingModel;
use App\Models\InvoiceRevenueModel;
use App\Models\InvoicePipelineModel;
use App\Models\ProvSumModel;

/**
 * InvoicingExport Controller
 * 
 * Komponen Dedicated & Terpisah untuk Menangani Permintaan Export Excel Modul Invoicing & Komersial
 * Menghindari penumpukan kode pada controller utama (MasterKontrak atau Export).
 */
class InvoicingExport extends BaseController
{
    protected $activityLogModel;

    public function __construct()
    {
        $this->activityLogModel = new ActivityLogModel();
    }

    /**
     * Download File Excel Laporan Invoicing
     *
     * URL pattern:
     * - /master-kontrak/export-invoicing
     * - /invoicing/export
     * - /invoicing/export/{bulan}/{tahun}
     * - /invoicing/export/{bulan}/{tahun}/{sheet}
     */
    public function download($bulan = null, $tahun = null, $sheet = 'all')
    {
        // Ambil query param jika tidak lewat URI segment
        $bulanParam = $this->request->getGet('bulan');
        $tahunParam = $this->request->getGet('tahun');
        $sheetParam = $this->request->getGet('sheet');

        $bulan = (int)($bulan ?? $bulanParam ?? 9);
        $tahun = (int)($tahun ?? $tahunParam ?? 2026);
        $sheet = (string)($sheetParam ?? $sheet ?? 'all');

        // Sanitasi input
        if ($bulan < 1 || $bulan > 12) {
            $bulan = 9;
        }
        if ($tahun < 2020 || $tahun > 2035) {
            $tahun = 2026;
        }

        $validSheets = ['all', 'contract_value', 'revenue', 'pipeline', 'prov_sum'];
        if (!in_array($sheet, $validSheets)) {
            $sheet = 'all';
        }

        // Catat ke Activity Log
        $session = session();
        $userId  = $session ? $session->get('user_id') : null;

        $namaBulan = InvoicingExcelExportService::getBulanName($bulan);
        $this->activityLogModel->insert([
            'user_id'    => $userId,
            'action'     => 'EXPORT',
            'modul'      => 'INVOICING',
            'detail'     => "Mengunduh file Excel Report Invoicing Periode {$namaBulan} {$tahun} (Sheet: {$sheet})",
            'ip_address' => $this->request->getIPAddress(),
            'user_agent' => (string)$this->request->getUserAgent(),
            'created_at' => date('Y-m-d H:i:s'),
        ]);

        // Eksekusi Service Download
        InvoicingExcelExportService::downloadReport($bulan, $tahun, $sheet);
    }

    /**
     * Endpoint ringkasan data sebelum download (AJAX)
     */
    public function info()
    {
        $bulan = (int)($this->request->getGet('bulan') ?? 9);
        $tahun = (int)($this->request->getGet('tahun') ?? 2026);

        $baselineModel = new KontrakBaselineInvoicingModel();
        $revenueModel  = new InvoiceRevenueModel();
        $pipelineModel = new InvoicePipelineModel();
        $provSumModel  = new ProvSumModel();
        $woModel       = new \App\Models\ContractWorkOrderModel();

        $baselineList = $baselineModel->getContractValueStatusList();
        $revList      = $revenueModel->getByBulanTahun($bulan, $tahun);
        $pipeList     = $pipelineModel->getAllWithDetails();
        $provList     = $provSumModel->getAllWithDetails();
        $woCount      = $woModel->countAllResults();

        return $this->response->setJSON([
            'status'  => 'success',
            'bulan'   => $bulan,
            'tahun'   => $tahun,
            'nama_bulan' => InvoicingExcelExportService::getBulanName($bulan),
            'counts'  => [
                'contract_value' => count($baselineList),
                'revenue'        => count($revList),
                'pipeline'       => count($pipeList),
                'prov_sum'       => $woCount + count($provList),
            ]
        ]);
    }
}
