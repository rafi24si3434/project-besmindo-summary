<?php

namespace App\Libraries;

use App\Models\NptRekapModel;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

/**
 * Workbook Rekap NPT Tahunan SYS dari agregasi live daily_report_log.
 * Struktur: 17 sheet rig + SUMMARY UNPAID PER RIG + SUMMARY UNPAID PERBULAN + SUMMARY ALL RIG.
 *
 * ponytail: gaya seperlunya (header navy, UNPAID merah, total kuning) — bukan
 * replika piksel Excel asli. Upgrade ke replika persis bila format cetak dituntut.
 */
class NptRekapExportService
{
    private const NAVY   = '002060';
    private const SLATE  = '1E293B';
    private const PEACH  = 'FCE4D6';
    private const YELLOW = 'FFFF00';
    private const RED    = 'FF0000';
    private const BORDER = '94A3B8';
    private const ZEBRA  = 'F8FAFC';

    private array $bulan = [
        1 => 'JANUARI', 2 => 'FEBRUARI', 3 => 'MARET', 4 => 'APRIL',
        5 => 'MEI', 6 => 'JUNI', 7 => 'JULI', 8 => 'AGUSTUS',
        9 => 'SEPTEMBER', 10 => 'OKTOBER', 11 => 'NOVEMBER', 12 => 'DESEMBER',
    ];

    private NptRekapModel $rekap;
    private Spreadsheet $book;
    private int $tahun;
    private array $rigs;

    public function build(int $tahun, array $rigs): Spreadsheet
    {
        $this->rekap = new NptRekapModel();
        $this->book  = new Spreadsheet();
        $this->tahun = $tahun;
        $this->rigs  = $rigs;

        $rekapTahun = $this->rekap->getRekapTahun($tahun);
        $empty      = $this->rekap->emptyMonth();
        $perRig     = [];
        foreach ($rigs as $r) {
            for ($m = 1; $m <= 12; $m++) {
                $perRig[(int) $r['id']][$m] = $rekapTahun[(int) $r['id']][$m] ?? $empty;
            }
        }

        $this->book->removeSheetByIndex(0);
        $this->sheetSummaryAllRig($perRig);
        $this->sheetUnpaidPerRig($perRig);
        $this->sheetUnpaidPerBulan($perRig);
        foreach ($rigs as $r) {
            $this->sheetRig($r, $perRig[(int) $r['id']]);
        }

        $this->book->setActiveSheetIndex(0);
        return $this->book;
    }

    public function save(Spreadsheet $book, string $path): void
    {
        (new Xlsx($book))->save($path);
    }

    /** Sheet 1: matriks 12 blok bulan × rig (mengikuti SUMMARY ALL RIG di Excel SYS). */
    private function sheetSummaryAllRig(array $perRig): void
    {
        $sheet = $this->book->createSheet();
        $sheet->setTitle('SUMMARY ALL RIG');

        $posLabels = array_merge(array_values(NptRekapModel::UNPAID), array_values(NptRekapModel::SBWC));

        $row = 1;
        foreach ($this->bulan as $num => $nama) {
            $sheet->setCellValue("A{$row}", "DOWN TIME RIG BMS PERIODE {$nama} {$this->tahun}");
            $this->titleStyle($sheet, "A{$row}", 'A' . ($row + 3));

            $sheet->setCellValue("A" . ($row + 1), 'NO');
            $sheet->setCellValue("B" . ($row + 1), 'NAME RIG');
            $sheet->setCellValue("C" . ($row + 1), 'UNPAID');
            $sheet->setCellValue("E" . ($row + 1), 'STAND BY WITH CREW ( SBWC )');
            $col = 3 + count($posLabels);
            $totalCol = Coordinate::stringFromColumnIndex($col);
            $sheet->setCellValue("{$totalCol}" . ($row + 1), 'TOTAL (HRS)');
            $sheet->mergeCells("C" . ($row + 1) . ':D' . ($row + 1));
            $sheet->mergeCells("E" . ($row + 1) . ':' . Coordinate::stringFromColumnIndex($col - 1) . ($row + 1));

            $c = 3;
            foreach ($posLabels as $label) {
                $sheet->setCellValue(Coordinate::stringFromColumnIndex($c) . ($row + 2), $label);
                $c++;
            }

            $this->headerStyle($sheet, "A" . ($row + 1) . ':' . $totalCol . ($row + 2));

            $dataStart = $row + 3;
            $r = $dataStart;
            foreach ($this->rigs as $i => $rig) {
                $id = (int) $rig['id'];
                $d  = $perRig[$id][$num];

                $sheet->setCellValue("A{$r}", $i + 1);
                $sheet->setCellValue("B{$r}", str_replace('#', ' ', $rig['kode']));

                $c = 3;
                foreach ($d['detail']['unpaid'] as $jam) {
                    $sheet->setCellValue(Coordinate::stringFromColumnIndex($c) . $r, $jam);
                    $c++;
                }
                foreach ($d['detail']['sbwc'] as $jam) {
                    $sheet->setCellValue(Coordinate::stringFromColumnIndex($c) . $r, $jam);
                    $c++;
                }
                $sheet->setCellValue(Coordinate::stringFromColumnIndex($c) . $r, $d['third_party']);
                $c++;
                $sheet->setCellValue(Coordinate::stringFromColumnIndex($c) . $r, $d['total']);

                $sheet->getStyle("C{$r}:D{$r}")->getFont()->setColor(new \PhpOffice\PhpSpreadsheet\Style\Color(self::RED));
                $this->numberStyle($sheet, "C{$r}:{$totalCol}{$r}");
                $r++;
            }

            $sheet->setCellValue("A{$r}", 'TOTAL');
            for ($ci = 3; $ci <= $col; $ci++) {
                $L = Coordinate::stringFromColumnIndex($ci);
                $sheet->setCellValue("{$L}{$r}", "=SUM({$L}{$dataStart}:{$L}" . ($r - 1) . ')');
            }
            $this->totalStyle($sheet, "A{$r}:{$totalCol}{$r}");
            $this->borderStyle($sheet, "A" . ($row + 1) . ":{$totalCol}{$r}");
            $sheet->getStyle("C{$r}")->getFont()->setColor(new \PhpOffice\PhpSpreadsheet\Style\Color(self::RED));

            $row = $r + 2;
        }

        $this->autosize($sheet, 1, 3 + count($posLabels));
    }

    /** Sheet 2: detail kejadian per rig + subtotal (SUMMARY UNPAID PER RIG). */
    private function sheetUnpaidPerRig(array $perRig): void
    {
        $sheet = $this->book->createSheet();
        $sheet->setTitle('SUMMARY UNPAID PER RIG');

        $row = 1;
        $sheet->setCellValue("A{$row}", "SUMMARY NPT (SBWC & UNPAID) RIG BMS PERIODE {$this->tahun}");
        $this->titleStyle($sheet, "A{$row}", "A{$row}");
        $row += 2;

        foreach ($this->rigs as $rig) {
            $id = (int) $rig['id'];
            $row = $this->detailHeader($sheet, $row);

            $no = 0;
            $subtotal = 0.0;
            for ($m = 1; $m <= 12; $m++) {
                $rows = $this->rekap->getLogRig($id, $m, $this->tahun);
                foreach ($rows as $log) {
                    $jam = 0.0;
                    foreach (array_keys(NptRekapModel::UNPAID) as $k) $jam += (float) $log[$k];
                    foreach (array_keys(NptRekapModel::SBWC) as $k)   $jam += (float) $log[$k];
                    $jam += (float) $log['dt_3rd_party'];
                    if ($jam <= 0) continue;

                    $no++;
                    $subtotal += $jam;
                    $sheet->setCellValue("A{$row}", $no);
                    $sheet->setCellValue("B{$row}", $log['tanggal']);
                    $sheet->setCellValue("C{$row}", str_replace('#', ' ', $rig['kode']));
                    $sheet->setCellValue("D{$row}", $log['nama_lokasi']);
                    $sheet->setCellValue("E{$row}", $this->remarkOf($log));
                    $sheet->setCellValue("F{$row}", $jam);
                    $sheet->getStyle("B{$row}")->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_DATE_DDMMYYYY);
                    $sheet->getStyle("F{$row}")->getNumberFormat()->setFormatCode('0.00');
                    $row++;
                }
            }

            $sheet->setCellValue("A{$row}", 'TOTAL DOWNTIME');
            $sheet->setCellValue("F{$row}", $subtotal);
            $this->totalStyle($sheet, "A{$row}:H{$row}");
            $sheet->getStyle("F{$row}")->getNumberFormat()->setFormatCode('0.00');
            $row += 2;
        }

        $sheet->setCellValue("A{$row}", 'GRAND TOTAL DOWNTIME');
        $grand = 0.0;
        foreach ($perRig as $months) {
            foreach ($months as $d) $grand += $d['total'];
        }
        $sheet->setCellValue("F{$row}", $grand);
        $this->totalStyle($sheet, "A{$row}:H{$row}");
        $sheet->getStyle("F{$row}")->getNumberFormat()->setFormatCode('0.00');

        $this->autosize($sheet, 1, 6);
    }

    /** Sheet 3: detail per bulan + subtotal (SUMMARY UNPAID PERBULAN). */
    private function sheetUnpaidPerBulan(array $perRig): void
    {
        $sheet = $this->book->createSheet();
        $sheet->setTitle('SUMMARY UNPAID PERBULAN');

        $row = 1;
        $sheet->setCellValue("A{$row}", "SUMMARY NPT (SBWC & UNPAID) RIG BMS PERIODE {$this->tahun}");
        $this->titleStyle($sheet, "A{$row}", "A{$row}");
        $row += 2;

        $grand = 0.0;
        foreach ($this->bulan as $num => $nama) {
            $sheet->setCellValue("A{$row}", "PERIODE {$nama} {$this->tahun}");
            $this->subtitleStyle($sheet, "A{$row}:F{$row}");
            $row++;
            $row = $this->detailHeader($sheet, $row, false);

            $no = 0;
            $subtotal = 0.0;
            foreach ($this->rigs as $rig) {
                $rows = $this->rekap->getLogRig((int) $rig['id'], $num, $this->tahun);
                foreach ($rows as $log) {
                    $jam = 0.0;
                    foreach (array_keys(NptRekapModel::UNPAID) as $k) $jam += (float) $log[$k];
                    foreach (array_keys(NptRekapModel::SBWC) as $k)   $jam += (float) $log[$k];
                    $jam += (float) $log['dt_3rd_party'];
                    if ($jam <= 0) continue;

                    $no++;
                    $subtotal += $jam;
                    $sheet->setCellValue("A{$row}", $no);
                    $sheet->setCellValue("B{$row}", $log['tanggal']);
                    $sheet->setCellValue("C{$row}", str_replace('#', ' ', $rig['kode']));
                    $sheet->setCellValue("D{$row}", $log['nama_lokasi']);
                    $sheet->setCellValue("E{$row}", $this->remarkOf($log));
                    $sheet->setCellValue("F{$row}", $jam);
                    $sheet->getStyle("B{$row}")->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_DATE_DDMMYYYY);
                    $sheet->getStyle("F{$row}")->getNumberFormat()->setFormatCode('0.00');
                    $row++;
                }
            }

            $sheet->setCellValue("A{$row}", 'TOTAL DOWNTIME');
            $sheet->setCellValue("F{$row}", $subtotal);
            $this->totalStyle($sheet, "A{$row}:F{$row}");
            $sheet->getStyle("F{$row}")->getNumberFormat()->setFormatCode('0.00');
            $grand += $subtotal;
            $row += 2;
        }

        $sheet->setCellValue("A{$row}", 'GRAND TOTAL DOWNTIME');
        $sheet->setCellValue("F{$row}", $grand);
        $this->totalStyle($sheet, "A{$row}:F{$row}");
        $sheet->getStyle("F{$row}")->getNumberFormat()->setFormatCode('0.00');

        $this->autosize($sheet, 1, 6);
    }

    /** Sheet per rig: satu baris per kejadian (tanggal, lokasi, remark, jam). */
    private function sheetRig(array $rig, array $months): void
    {
        $sheet = $this->book->createSheet();
        $title = mb_substr(str_replace('#', ' ', $rig['kode']), 0, 28);
        $sheet->setTitle($title);

        $row = 1;
        $sheet->setCellValue("A{$row}", "SUMMARY NPT (SBWC & UNPAID) RIG " . str_replace('#', ' ', $rig['kode']) . " PERIODE {$this->tahun}");
        $this->titleStyle($sheet, "A{$row}", "A{$row}");
        $row += 2;
        $row = $this->detailHeader($sheet, $row, false);

        $no = 0;
        $total = 0.0;
        foreach ($months as $num => $data) {
            $logs = $this->rekap->getLogRig((int) $rig['id'], $num, $this->tahun);
            foreach ($logs as $log) {
                $jam = 0.0;
                foreach (array_keys(NptRekapModel::UNPAID) as $k) $jam += (float) $log[$k];
                foreach (array_keys(NptRekapModel::SBWC) as $k)   $jam += (float) $log[$k];
                $jam += (float) $log['dt_3rd_party'];
                if ($jam <= 0) continue;

                $no++;
                $total += $jam;
                $sheet->setCellValue("A{$row}", $no);
                $sheet->setCellValue("B{$row}", $log['tanggal']);
                $sheet->setCellValue("C{$row}", str_replace('#', ' ', $rig['kode']));
                $sheet->setCellValue("D{$row}", $log['nama_lokasi']);
                $sheet->setCellValue("E{$row}", $this->remarkOf($log));
                $sheet->setCellValue("F{$row}", $jam);
                $sheet->getStyle("B{$row}")->getNumberFormat()->setFormatCode(NumberFormat::FORMAT_DATE_DDMMYYYY);
                $sheet->getStyle("F{$row}")->getNumberFormat()->setFormatCode('0.00');
                $row++;
            }
        }

        $sheet->setCellValue("A{$row}", 'TOTAL DOWNTIME');
        $sheet->setCellValue("F{$row}", $total);
        $this->totalStyle($sheet, "A{$row}:F{$row}");
        $sheet->getStyle("F{$row}")->getNumberFormat()->setFormatCode('0.00');

        $this->autosize($sheet, 1, 6);
    }

    private function detailHeader($sheet, int $row, bool $withTitle = false): int
    {
        $sheet->setCellValue("A{$row}", 'NO');
        $sheet->setCellValue("B{$row}", 'DATE');
        $sheet->setCellValue("C{$row}", 'RIG');
        $sheet->setCellValue("D{$row}", 'NAME LOCATION');
        $sheet->setCellValue("E{$row}", 'REMARK');
        $sheet->setCellValue("F{$row}", 'TOTAL (HRS)');
        $this->headerStyle($sheet, "A{$row}:F{$row}");
        return $row + 1;
    }

    private function remarkOf(array $log): string
    {
        $t = trim((string) ($log['remark_unpaid'] ?? ''));
        if ($t === '') $t = trim((string) ($log['remark_npt'] ?? ''));
        return $t !== '' ? $t : '-';
    }

    private function titleStyle($sheet, string $cell, string $range): void
    {
        $sheet->getStyle($cell)->getFont()->setBold(true)->setSize(13)->getColor()->setRGB(self::NAVY);
        $sheet->mergeCells($cell . ':' . str_replace('A', 'H', $cell));
    }

    private function subtitleStyle($sheet, string $range): void
    {
        $sheet->getStyle($range)->applyFromArray([
            'font' => ['bold' => true, 'size' => 11, 'color' => ['rgb' => 'FFFFFF']],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => self::SLATE]],
        ]);
    }

    private function headerStyle($sheet, string $range): void
    {
        $sheet->getStyle($range)->applyFromArray([
            'font'      => ['bold' => true, 'size' => 10, 'color' => ['rgb' => 'FFFFFF']],
            'fill'      => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => self::NAVY]],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER, 'wrapText' => true],
            'borders'   => ['allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => self::BORDER]]],
        ]);
        $sheet->getRowDimension((int) preg_replace('/\D/', '', explode(':', $range)[0]))->setRowHeight(30);
    }

    private function totalStyle($sheet, string $range): void
    {
        $sheet->getStyle($range)->applyFromArray([
            'font' => ['bold' => true, 'size' => 10],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => self::YELLOW]],
        ]);
    }

    private function numberStyle($sheet, string $range): void
    {
        $sheet->getStyle($range)->getNumberFormat()->setFormatCode('0.00');
    }

    private function borderStyle($sheet, string $range): void
    {
        $sheet->getStyle($range)->getBorders()->getAllBorders()
            ->setBorderStyle(Border::BORDER_THIN)
            ->getColor()->setRGB(self::BORDER);
    }

    private function autosize($sheet, int $from, int $to): void
    {
        for ($c = $from; $c <= $to; $c++) {
            $L = Coordinate::stringFromColumnIndex($c);
            $sheet->getColumnDimension($L)->setAutoSize(true);
        }
    }
}
