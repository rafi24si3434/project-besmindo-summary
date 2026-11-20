<?php

namespace App\Services;

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;
use App\Models\KontrakBaselineInvoicingModel;
use App\Models\InvoiceRevenueModel;
use App\Models\InvoicePipelineModel;
use App\Models\ProvSumModel;

/**
 * InvoicingExcelExportService
 * 
 * Komponen Terpisah & Modular untuk Export Excel Modul Komersial & Invoicing
 * Mengadopsi format resmi "Report Invoicing Period Sept 2026.xlsx"
 * 
 * Fitur:
 * - 4 Sheet Resmi: CONTRACT VALUE STATUS, SUMMARY REVENUE, PROSES INVOICE BERJALAN, PROV. SUM STATUS
 * - Formula dinamis (SUM, Outstanding, Remaining Value, Sisa Hari & Bulan)
 * - Format angka ribuan akuntansi (#,##0.00)
 * - Highlight visual untuk peringatan over-burn budget (habis sebelum EOC)
 * - Dukungan ekspor workbook lengkap (4 sheet) atau per sheet spesifik
 */
class InvoicingExcelExportService
{
    // Palette Warna Standar Besmindo Report
    private const COLOR_NAVY        = '1F4E79';
    private const COLOR_HEADER_BG   = '2E75B6';
    private const COLOR_SUB_HEADER  = 'D9E1F2';
    private const COLOR_ACCENT_BG   = 'DDEBF7';
    private const COLOR_SOFT_GREEN  = 'E2EFDA';
    private const COLOR_SOFT_YELLOW = 'FFF2CC';
    private const COLOR_SOFT_ROSE   = 'FCE4D6';

    /**
     * Membangun objek Spreadsheet lengkap
     * 
     * @param int $bulan
     * @param int $tahun
     * @param string $sheetScope 'all' | 'contract_value' | 'revenue' | 'pipeline' | 'prov_sum'
     * @return Spreadsheet
     */
    public static function generateWorkbook(int $bulan = 9, int $tahun = 2026, string $sheetScope = 'all'): Spreadsheet
    {
        $spreadsheet = new Spreadsheet();
        $spreadsheet->getProperties()
            ->setCreator('SIMOR BMS - PT. Besmindo Materi Sewatama')
            ->setTitle("Report Invoicing Period " . self::getBulanName($bulan) . " {$tahun}")
            ->setSubject('Monitoring Kontrak, Revenue Bulanan, Pipeline Invoice & Prov. Sum')
            ->setDescription('Laporan Komersial & Invoicing Armada Rig BMS');

        $baselineModel = new KontrakBaselineInvoicingModel();
        $revenueModel  = new InvoiceRevenueModel();
        $pipelineModel = new InvoicePipelineModel();
        $provSumModel  = new ProvSumModel();
        $woModel       = new \App\Models\ContractWorkOrderModel();

        $contractData = $baselineModel->getContractValueStatusList();
        $revenueData  = $revenueModel->getByBulanTahun($bulan, $tahun);
        $pipelineData = $pipelineModel->getAllWithDetails();

        // Single Source of Truth: Integrasikan Work Orders (Child Contract) ke Sheet PROV.SUM
        $woData        = $woModel->getAllWithDetails();
        $provSumLegacy = $provSumModel->getAllWithDetails();
        $provSumData   = [];

        foreach ($woData as $w) {
            $provSumData[] = [
                'rig_kode'           => $w['rig_kode'] ?? '-',
                'nomor_kontrak'      => $w['nomor_kontrak'] ?? '-',
                'kontrak_mulai'      => $w['contract_start'] ?? $w['start_date'],
                'kontrak_selesai'    => $w['contract_end'] ?? $w['end_date'],
                'pagu_item'          => (float)($w['contract_prov_sum'] ?? 0),
                'invoice_value'      => (float)($w['total_value'] ?? 0),
                'target_date_finish' => $w['end_date'] ?? '-',
                'item_wo'            => "{$w['wo_number']} - {$w['item_name']}",
                'periode_pemakaian'  => "{$w['start_date_formatted']} - {$w['end_date_formatted']} ({$w['qty_days_formatted']} Hari)",
                'charge_rate'        => (float)($w['unit_rate'] ?? 0),
                'charge_type'        => ($w['charge_type'] === 'daily_lump_sum' ? 'Daily Lump sum' : 'Actual usage'),
                'note'               => ($w['notes'] ? $w['notes'] . ' ' : '') . "[Status: {$w['status_label']} / Inv: {$w['invoice_label']}]",
            ];
        }

        // Sertakan juga legacy items jika ada
        foreach ($provSumLegacy as $pl) {
            $provSumData[] = $pl;
        }

        if ($sheetScope === 'contract_value') {
            $sheet1 = $spreadsheet->getActiveSheet();
            $sheet1->setTitle('CONTRACT VALUE STATUS');
            self::buildContractValueSheet($sheet1, $contractData, $bulan, $tahun);
        } elseif ($sheetScope === 'revenue') {
            $sheet2 = $spreadsheet->getActiveSheet();
            $sheet2->setTitle('SUMMARY REVENUE');
            self::buildRevenueSheet($sheet2, $revenueData, $bulan, $tahun);
        } elseif ($sheetScope === 'pipeline') {
            $sheet3 = $spreadsheet->getActiveSheet();
            $sheet3->setTitle('PROSES INVOICE BERJALAN');
            self::buildPipelineSheet($sheet3, $pipelineData, $bulan, $tahun);
        } elseif ($sheetScope === 'prov_sum') {
            $sheet4 = $spreadsheet->getActiveSheet();
            $sheet4->setTitle('PROV. SUM STATUS');
            self::buildProvSumSheet($sheet4, $provSumData, $bulan, $tahun);
        } else {
            // Default: ALL 4 SHEETS
            // 1. Sheet 1: CONTRACT VALUE STATUS
            $sheet1 = $spreadsheet->getActiveSheet();
            $sheet1->setTitle('CONTRACT VALUE STATUS');
            self::buildContractValueSheet($sheet1, $contractData, $bulan, $tahun);

            // 2. Sheet 2: SUMMARY REVENUE
            $sheet2 = $spreadsheet->createSheet();
            $sheet2->setTitle('SUMMARY REVENUE');
            self::buildRevenueSheet($sheet2, $revenueData, $bulan, $tahun);

            // 3. Sheet 3: PROSES INVOICE BERJALAN
            $sheet3 = $spreadsheet->createSheet();
            $sheet3->setTitle('PROSES INVOICE BERJALAN');
            self::buildPipelineSheet($sheet3, $pipelineData, $bulan, $tahun);

            // 4. Sheet 4: PROVISIONAL SUM
            $sheet4 = $spreadsheet->createSheet();
            $sheet4->setTitle('PROV. SUM STATUS');
            self::buildProvSumSheet($sheet4, $provSumData, $bulan, $tahun);

            $spreadsheet->setActiveSheetIndex(0);
        }

        return $spreadsheet;
    }

    /**
     * Generate dan kirim file Excel Invoicing langsung ke browser untuk didownload
     */
    public static function downloadReport(int $bulan = 9, int $tahun = 2026, string $sheetScope = 'all'): void
    {
        $spreadsheet = self::generateWorkbook($bulan, $tahun, $sheetScope);

        $scopeSuffix = ($sheetScope !== 'all') ? "_{$sheetScope}" : "";
        $filename = "Report_Invoicing_Period_" . sprintf('%02d_%04d', $bulan, $tahun) . "{$scopeSuffix}.xlsx";

        // Bersihkan output buffer jika ada
        if (ob_get_length()) {
            ob_end_clean();
        }

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header('Cache-Control: max-age=0');
        header('Pragma: public');

        $writer = new Xlsx($spreadsheet);
        $writer->save('php://output');
        exit;
    }

    /**
     * Simpan file Excel langsung ke path server (berguna untuk testing atau auto-backup)
     */
    public static function saveToFile(string $filePath, int $bulan = 9, int $tahun = 2026, string $sheetScope = 'all'): bool
    {
        $spreadsheet = self::generateWorkbook($bulan, $tahun, $sheetScope);
        $dir = dirname($filePath);
        if (!is_dir($dir)) {
            mkdir($dir, 0777, true);
        }
        $writer = new Xlsx($spreadsheet);
        $writer->save($filePath);
        return file_exists($filePath);
    }

    /**
     * Sheet 1: CONTRACT VALUE STATUS
     */
    public static function buildContractValueSheet($sheet, array $data, int $bulan, int $tahun): void
    {
        $sheet->setShowGridLines(true);

        // Judul
        $sheet->setCellValue('A2', 'PT. BESMINDO MATERI SEWATAMA');
        $sheet->setCellValue('A3', "CONTRACT VALUE STATUS PERIOD : 01-30 " . self::getBulanName($bulan) . " {$tahun}");
        $sheet->getStyle('A2:A3')->getFont()->setBold(true)->setSize(12);

        // Header Table
        $headersRow1 = [
            'A5' => 'NO',
            'B5' => 'RIG',
            'C5' => 'CONTRACT NUMBER',
            'D5' => 'CONTRACT PERIOD',
            'E5' => 'CONTRACT VALUE',
            'F5' => 'INVOICE VALUE',
            'G5' => 'INVOICE PAYMENT',
            'H5' => 'PAYMENT THIS MONTH',
            'I5' => 'OUT STANDING',
            'J5' => 'REMAINING VALUE',
            'K5' => 'PROVISION SUM VALUE',
            'L5' => 'REVENUE',
            'M5' => 'REMAINING',
            'N5' => 'ODR',
            'O5' => 'EST. CONTRACT COMPLETED',
        ];

        foreach ($headersRow1 as $cell => $val) {
            $sheet->setCellValue($cell, $val);
        }

        // Subheaders Row 6
        $sheet->mergeCells('A5:A6');
        $sheet->mergeCells('B5:B6');
        $sheet->mergeCells('C5:C6');
        $sheet->mergeCells('D5:D6');
        $sheet->mergeCells('E5:E6');
        $sheet->mergeCells('F5:F6');
        $sheet->mergeCells('G5:G6');
        $sheet->mergeCells('H5:H6');
        $sheet->mergeCells('I5:I6');
        $sheet->mergeCells('J5:J6');
        $sheet->mergeCells('K5:K6');
        $sheet->mergeCells('L5:L6');
        $sheet->mergeCells('M5:M6');
        $sheet->mergeCells('N5:N6');
        $sheet->mergeCells('O5:S5');

        $sheet->setCellValue('O6', 'DAYS');
        $sheet->setCellValue('P6', 'MONTHS');
        $sheet->setCellValue('Q6', 'Date');
        $sheet->setCellValue('R6', 'Contract Finish Estimasi Budget');
        $sheet->setCellValue('S6', 'Remarks');

        $sheet->getStyle('A5:S6')->applyFromArray([
            'font' => ['bold' => true, 'size' => 9, 'color' => ['rgb' => 'FFFFFF']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER, 'wrapText' => true],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => self::COLOR_NAVY]],
            'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => '000000']]],
        ]);

        $row = 7;
        $no = 1;
        foreach ($data as $d) {
            $periodStr = date('d M Y', strtotime($d['tanggal_mulai'])) . ' - ' . date('d M Y', strtotime($d['tanggal_selesai']));
            $sheet->setCellValue("A{$row}", $no++);
            $sheet->setCellValue("B{$row}", $d['rig_kode']);
            $sheet->setCellValue("C{$row}", $d['nomor_kontrak']);
            $sheet->setCellValue("D{$row}", $periodStr);
            $sheet->setCellValue("E{$row}", (float)$d['contract_value']);
            $sheet->setCellValue("F{$row}", (float)$d['invoice_value']);
            $sheet->setCellValue("G{$row}", (float)$d['invoice_payment']);
            $sheet->setCellValue("H{$row}", (float)$d['payment_this_month']);
            // Formulas Excel
            $sheet->setCellValue("I{$row}", "=F{$row}-G{$row}"); // OUTSTANDING
            $sheet->setCellValue("J{$row}", "=E{$row}-F{$row}"); // REMAINING VALUE
            $sheet->setCellValue("K{$row}", (float)$d['prov_sum_pagu']);
            $sheet->setCellValue("L{$row}", (float)$d['prov_sum_invoice']);
            $sheet->setCellValue("M{$row}", "=K{$row}-L{$row}");
            $sheet->setCellValue("N{$row}", (float)$d['odr']);
            // Sisa Hari (jika ODR > 0)
            $sheet->setCellValue("O{$row}", "=IF(N{$row}>0, J{$row}/N{$row}, 0)");
            $sheet->setCellValue("P{$row}", "=O{$row}/30.4");
            $sheet->setCellValue("Q{$row}", $d['tanggal_selesai']);
            $sheet->setCellValue("R{$row}", $d['est_finish_date']);
            $sheet->setCellValue("S{$row}", $d['remarks']);

            // Formats
            $sheet->getStyle("E{$row}:N{$row}")->getNumberFormat()->setFormatCode('#,##0.00');
            $sheet->getStyle("O{$row}:P{$row}")->getNumberFormat()->setFormatCode('0.00');

            // Over-burn warning highlight di kolom R jika budget habis sebelum kontrak berakhir
            if (!empty($d['is_overburn'])) {
                $sheet->getStyle("R{$row}")->applyFromArray([
                    'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => self::COLOR_SOFT_ROSE]],
                    'font' => ['color' => ['rgb' => '9C0006'], 'bold' => true],
                ]);
            }

            $row++;
        }

        // Row Total
        $lastRow = max(7, $row - 1);
        $sheet->setCellValue("A{$row}", 'TOTAL');
        $sheet->mergeCells("A{$row}:D{$row}");
        $sheet->setCellValue("E{$row}", "=SUM(E7:E{$lastRow})");
        $sheet->setCellValue("F{$row}", "=SUM(F7:F{$lastRow})");
        $sheet->setCellValue("G{$row}", "=SUM(G7:G{$lastRow})");
        $sheet->setCellValue("H{$row}", "=SUM(H7:H{$lastRow})");
        $sheet->setCellValue("I{$row}", "=SUM(I7:I{$lastRow})");
        $sheet->setCellValue("J{$row}", "=SUM(J7:J{$lastRow})");
        $sheet->setCellValue("K{$row}", "=SUM(K7:K{$lastRow})");
        $sheet->setCellValue("L{$row}", "=SUM(L7:L{$lastRow})");
        $sheet->setCellValue("M{$row}", "=SUM(M7:M{$lastRow})");

        $sheet->getStyle("A{$row}:S{$row}")->applyFromArray([
            'font' => ['bold' => true, 'size' => 10],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => self::COLOR_SUB_HEADER]],
            'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_MEDIUM, 'color' => ['rgb' => '000000']]],
        ]);
        $sheet->getStyle("E{$row}:M{$row}")->getNumberFormat()->setFormatCode('#,##0.00');

        $sheet->getStyle("A5:S{$row}")->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);

        foreach (range('A', 'S') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }
    }

    /**
     * Sheet 2: SUMMARY REVENUE
     */
    public static function buildRevenueSheet($sheet, array $data, int $bulan, int $tahun): void
    {
        $sheet->setShowGridLines(true);

        $sheet->setCellValue('A2', 'PT. BESMINDO MATERI SEWATAMA');
        $sheet->setCellValue('A3', "SUMMARY REVENUE PERIOD : 01-30 " . self::getBulanName($bulan) . " {$tahun}");
        $sheet->getStyle('A2:A3')->getFont()->setBold(true)->setSize(12);

        $sheet->setCellValue('A5', 'NO');
        $sheet->setCellValue('B5', 'CONTRACT NUMBER');
        $sheet->setCellValue('C5', 'CONTRACT PERIOD');
        $sheet->setCellValue('D5', 'RIG');
        $sheet->setCellValue('E5', 'PERIOD 1');
        $sheet->setCellValue('F5', 'PERIOD 2');
        $sheet->setCellValue('G5', 'PERIOD 3');
        $sheet->setCellValue('H5', 'PERIOD 4');
        $sheet->setCellValue('I5', 'PERIOD 5');
        $sheet->setCellValue('J5', 'PERIOD 6');
        $sheet->setCellValue('K5', 'TOTAL EST. INVOICE');

        $sheet->getStyle('A5:K5')->applyFromArray([
            'font' => ['bold' => true, 'size' => 9, 'color' => ['rgb' => 'FFFFFF']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => self::COLOR_NAVY]],
            'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN]],
        ]);

        $row = 6;
        $no = 1;
        foreach ($data as $d) {
            $periodStr = date('d M Y', strtotime($d['kontrak_mulai'] ?? '')) . ' - ' . date('d M Y', strtotime($d['kontrak_selesai'] ?? ''));
            $sheet->setCellValue("A{$row}", $no++);
            $sheet->setCellValue("B{$row}", $d['nomor_kontrak']);
            $sheet->setCellValue("C{$row}", $periodStr);
            $sheet->setCellValue("D{$row}", $d['rig_kode']);
            $sheet->setCellValue("E{$row}", (float)($d['period_1_amount'] ?? 0));
            $sheet->setCellValue("F{$row}", (float)($d['period_2_amount'] ?? 0));
            $sheet->setCellValue("G{$row}", (float)($d['period_3_amount'] ?? 0));
            $sheet->setCellValue("H{$row}", (float)($d['period_4_amount'] ?? 0));
            $sheet->setCellValue("I{$row}", (float)($d['period_5_amount'] ?? 0));
            $sheet->setCellValue("J{$row}", (float)($d['period_6_amount'] ?? 0));
            $sheet->setCellValue("K{$row}", "=SUM(E{$row}:J{$row})");

            $sheet->getStyle("E{$row}:K{$row}")->getNumberFormat()->setFormatCode('#,##0.00');
            $row++;
        }

        // Row Total
        $lastRow = max(6, $row - 1);
        $sheet->setCellValue("A{$row}", 'GRAND TOTAL');
        $sheet->mergeCells("A{$row}:D{$row}");
        $sheet->setCellValue("E{$row}", "=SUM(E6:E{$lastRow})");
        $sheet->setCellValue("F{$row}", "=SUM(F6:F{$lastRow})");
        $sheet->setCellValue("G{$row}", "=SUM(G6:G{$lastRow})");
        $sheet->setCellValue("H{$row}", "=SUM(H6:H{$lastRow})");
        $sheet->setCellValue("I{$row}", "=SUM(I6:I{$lastRow})");
        $sheet->setCellValue("J{$row}", "=SUM(J6:J{$lastRow})");
        $sheet->setCellValue("K{$row}", "=SUM(K6:K{$lastRow})");

        $sheet->getStyle("A{$row}:K{$row}")->applyFromArray([
            'font' => ['bold' => true, 'size' => 10],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => self::COLOR_SUB_HEADER]],
            'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_MEDIUM]],
        ]);
        $sheet->getStyle("E{$row}:K{$row}")->getNumberFormat()->setFormatCode('#,##0.00');

        $sheet->getStyle("A5:K{$row}")->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);

        foreach (range('A', 'K') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }
    }

    /**
     * Sheet 3: PROSES INVOICE BERJALAN
     */
    public static function buildPipelineSheet($sheet, array $data, int $bulan, int $tahun): void
    {
        $sheet->setShowGridLines(true);

        $sheet->setCellValue('A2', 'PT. BESMINDO MATERI SEWATAMA');
        $sheet->setCellValue('A3', 'SUMMARY PROSES INVOICE BERJALAN RIG BMS');
        $sheet->getStyle('A2:A3')->getFont()->setBold(true)->setSize(12);

        $headers = [
            'A5' => 'NO',
            'B5' => 'RIG',
            'C5' => 'PERIODE',
            'D5' => 'PREPARE TO CA',
            'E5' => 'VERIFIKASI COST ANALYS (CA)',
            'F5' => 'BAST',
            'G5' => 'SAP',
            'H5' => 'SP3',
            'I5' => 'FINANCE JKT',
            'J5' => 'SUDAH DIBAYAR',
            'K5' => 'DURASI (HARI)',
            'L5' => 'REMARK',
        ];

        foreach ($headers as $c => $v) {
            $sheet->setCellValue($c, $v);
        }

        $sheet->getStyle('A5:L5')->applyFromArray([
            'font' => ['bold' => true, 'size' => 9, 'color' => ['rgb' => 'FFFFFF']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => self::COLOR_NAVY]],
            'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN]],
        ]);

        $row = 6;
        $no = 1;
        foreach ($data as $d) {
            $sheet->setCellValue("A{$row}", $no++);
            $sheet->setCellValue("B{$row}", $d['rig_kode'] ?? '-');
            $sheet->setCellValue("C{$row}", $d['periode_label'] ?? '-');

            $tahap = $d['tahap'] ?? '';
            $nominal = (float)($d['nominal'] ?? 0);

            // Isikan nominal di kolom tahap yang sesuai
            $sheet->setCellValue("D{$row}", ($tahap === 'Prepare to CA') ? $nominal : '');
            $sheet->setCellValue("E{$row}", ($tahap === 'Verifikasi CA') ? $nominal : '');
            $sheet->setCellValue("F{$row}", ($tahap === 'BAST') ? $nominal : '');
            $sheet->setCellValue("G{$row}", ($tahap === 'SAP') ? $nominal : '');
            $sheet->setCellValue("H{$row}", ($tahap === 'SP3') ? $nominal : '');
            $sheet->setCellValue("I{$row}", ($tahap === 'Finance JKT') ? $nominal : '');
            $sheet->setCellValue("J{$row}", ($tahap === 'Sudah Dibayar') ? $nominal : '');

            $sheet->setCellValue("K{$row}", (int)($d['durasi_hari_kerja'] ?? 0));
            $sheet->setCellValue("L{$row}", $d['remark'] ?? '-');

            $sheet->getStyle("D{$row}:J{$row}")->getNumberFormat()->setFormatCode('#,##0.00');
            $row++;
        }

        $lastRow = max(6, $row - 1);
        $sheet->setCellValue("A{$row}", 'TOTAL');
        $sheet->mergeCells("A{$row}:C{$row}");
        $sheet->setCellValue("D{$row}", "=SUM(D6:D{$lastRow})");
        $sheet->setCellValue("E{$row}", "=SUM(E6:E{$lastRow})");
        $sheet->setCellValue("F{$row}", "=SUM(F6:F{$lastRow})");
        $sheet->setCellValue("G{$row}", "=SUM(G6:G{$lastRow})");
        $sheet->setCellValue("H{$row}", "=SUM(H6:H{$lastRow})");
        $sheet->setCellValue("I{$row}", "=SUM(I6:I{$lastRow})");
        $sheet->setCellValue("J{$row}", "=SUM(J6:J{$lastRow})");

        $sheet->getStyle("A{$row}:L{$row}")->applyFromArray([
            'font' => ['bold' => true, 'size' => 10],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => self::COLOR_SUB_HEADER]],
            'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_MEDIUM]],
        ]);
        $sheet->getStyle("D{$row}:J{$row}")->getNumberFormat()->setFormatCode('#,##0.00');
        $sheet->getStyle("A5:L{$row}")->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);

        foreach (range('A', 'L') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }
    }

    /**
     * Sheet 4: PROVISIONAL SUM
     */
    public static function buildProvSumSheet($sheet, array $data, int $bulan, int $tahun): void
    {
        $sheet->setShowGridLines(true);

        $sheet->setCellValue('A2', 'PT. BESMINDO MATERI SEWATAMA');
        $sheet->setCellValue('A3', 'PROVISIONAL SUM (PROV. SUM) VALUE STATUS');
        $sheet->getStyle('A2:A3')->getFont()->setBold(true)->setSize(12);

        $headers = [
            'A5' => 'NO',
            'B5' => 'RIG',
            'C5' => 'CONTRACT NUMBER',
            'D5' => 'CONTRACT PERIOD',
            'E5' => 'PROV. SUM VALUE',
            'F5' => 'INVOICE VALUE',
            'G5' => 'REMAINING',
            'H5' => 'REMAINING DAY',
            'I5' => 'TARGET DATE',
            'J5' => 'ITEM PROV. SUM / WO',
            'K5' => 'PERIOD',
            'L5' => 'CHARGE RATE',
            'M5' => 'CHARGE TYPE',
            'N5' => 'NOTE',
        ];

        foreach ($headers as $c => $v) {
            $sheet->setCellValue($c, $v);
        }

        $sheet->getStyle('A5:N5')->applyFromArray([
            'font' => ['bold' => true, 'size' => 9, 'color' => ['rgb' => 'FFFFFF']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => self::COLOR_NAVY]],
            'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN]],
        ]);

        $row = 6;
        $no = 1;
        foreach ($data as $d) {
            $periodStr = date('d M Y', strtotime($d['kontrak_mulai'] ?? '')) . ' - ' . date('d M Y', strtotime($d['kontrak_selesai'] ?? ''));
            $sheet->setCellValue("A{$row}", $no++);
            $sheet->setCellValue("B{$row}", $d['rig_kode'] ?? '-');
            $sheet->setCellValue("C{$row}", $d['nomor_kontrak'] ?? '-');
            $sheet->setCellValue("D{$row}", $periodStr);
            $sheet->setCellValue("E{$row}", (float)($d['pagu_item'] ?? 0));
            $sheet->setCellValue("F{$row}", (float)($d['invoice_value'] ?? 0));
            $sheet->setCellValue("G{$row}", "=E{$row}-F{$row}");
            $sheet->setCellValue("H{$row}", "=IF(L{$row}>0, G{$row}/L{$row}, 0)");
            $sheet->setCellValue("I{$row}", $d['target_date_finish'] ?? '-');
            $sheet->setCellValue("J{$row}", $d['item_wo'] ?? '-');
            $sheet->setCellValue("K{$row}", $d['periode_pemakaian'] ?? '-');
            $sheet->setCellValue("L{$row}", (float)($d['charge_rate'] ?? 0));
            $sheet->setCellValue("M{$row}", $d['charge_type'] ?? '-');
            $sheet->setCellValue("N{$row}", $d['note'] ?? '-');

            $sheet->getStyle("E{$row}:G{$row}")->getNumberFormat()->setFormatCode('#,##0.00');
            $sheet->getStyle("L{$row}")->getNumberFormat()->setFormatCode('#,##0.00');
            $sheet->getStyle("H{$row}")->getNumberFormat()->setFormatCode('0.0');
            $row++;
        }

        $lastRow = max(6, $row - 1);
        $sheet->setCellValue("A{$row}", 'TOTAL');
        $sheet->mergeCells("A{$row}:D{$row}");
        $sheet->setCellValue("E{$row}", "=SUM(E6:E{$lastRow})");
        $sheet->setCellValue("F{$row}", "=SUM(F6:F{$lastRow})");
        $sheet->setCellValue("G{$row}", "=SUM(G6:G{$lastRow})");

        $sheet->getStyle("A{$row}:N{$row}")->applyFromArray([
            'font' => ['bold' => true, 'size' => 10],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => self::COLOR_SUB_HEADER]],
            'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_MEDIUM]],
        ]);
        $sheet->getStyle("E{$row}:G{$row}")->getNumberFormat()->setFormatCode('#,##0.00');
        $sheet->getStyle("A5:N{$row}")->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);

        foreach (range('A', 'N') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }
    }

    public static function getBulanName(int $bulan): string
    {
        $names = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
        ];
        return $names[$bulan] ?? 'Bulan';
    }
}
