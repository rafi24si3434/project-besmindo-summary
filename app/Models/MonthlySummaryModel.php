<?php

namespace App\Models;

use CodeIgniter\Model;

class MonthlySummaryModel extends Model
{
    protected $DBGroup       = 'default';
    protected $table         = 'monthly_summary';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = [
        'rig_id', 'bulan', 'tahun', 'reliability', 'availability', 'utilization',
        'total_miru', 'total_ops', 'avg_miru', 'avg_cycle_time', 'total_well_job',
        'sbwc_jam', 'unpaid_jam', 'yearly_jam', 'revenue_target', 'revenue_actual', 'total_jam', 'remark'
    ];

    public function getByBulanTahun(int $bulan, int $tahun): array
    {
        $rows = $this->db->table('rigs r')
            ->select('r.id as rig_id, r.kode, r.nama_rig, r.odr as master_odr, ms.*')
            ->join('monthly_summary ms', 'ms.rig_id = r.id AND ms.bulan = ' . (int)$bulan . ' AND ms.tahun = ' . (int)$tahun, 'left')
            ->where('r.aktif', 1)
            ->orderBy('r.id', 'ASC')
            ->get()->getResultArray();

        $kontrakModel = new KontrakModel($this->db);
        $targetDate = sprintf('%04d-%02d-15', $tahun, $bulan);

        // Ambil daftar rig yang menjalani Yearly Maintenance di bulan berjalan
        $yearlyRows = $this->db->table('daily_report')
            ->select('rig_id')
            ->where('bulan', $bulan)
            ->where('tahun', $tahun)
            ->where('status_job', 'YEARLY MAINTENANCE')
            ->get()->getResultArray();
        $yearlyRigMap = array_flip(array_column($yearlyRows, 'rig_id'));

        foreach ($rows as &$row) {
            $row['has_yearly_mtc'] = isset($yearlyRigMap[(int)$row['rig_id']]);
            $kontrakSah = $kontrakModel->getKontrakSahByRigAndMonth((int)$row['rig_id'], $bulan, $tahun)
                       ?? $kontrakModel->getKontrakSahByRigAndDate((int)$row['rig_id'], $targetDate);
            if ($kontrakSah) {
                $row['kontrak_id']      = (int)$kontrakSah['kontrak_id'];
                $row['nomor_kontrak']   = $kontrakSah['nomor_kontrak'];
                $row['nama_kontrak']    = $kontrakSah['nama_kontrak'];
                $row['nilai_kontrak']   = (float)$kontrakSah['nilai_kontrak'];
                $row['kontrak_status']  = $kontrakSah['status'];
                $row['odr']             = (float)$kontrakSah['odr'];
                $row['has_kontrak']     = true;
            } else {
                $row['kontrak_id']      = null;
                $row['nomor_kontrak']   = '- Belum Ada Kontrak Aktif -';
                $row['nama_kontrak']    = '';
                $row['nilai_kontrak']   = 0.0;
                $row['kontrak_status']  = 'Non-Aktif';
                $row['odr']             = (float)($row['master_odr'] ?? 0);
                $row['has_kontrak']     = false;
            }
        }
        unset($row);

        return $rows;
    }

    public function getByRigTahun(int $rig_id, int $tahun): array
    {
        return $this->where('rig_id', $rig_id)
            ->where('tahun', $tahun)
            ->orderBy('bulan', 'ASC')
            ->findAll();
    }

    /**
     * Versi batch: semua rig dalam satu tahun, satu query. Hasil: [rig_id => rows[]].
     */
    public function getAllByRigTahun(int $tahun): array
    {
        $map = [];
        foreach ($this->where('tahun', $tahun)->orderBy('bulan', 'ASC')->findAll() as $row) {
            $map[(int)$row['rig_id']][] = $row;
        }
        return $map;
    }

    public function hitungDanSimpan(int $rig_id, int $bulan, int $tahun): array
    {
        $rigModel = new RigModel($this->db);
        $nptModel = new NptModel($this->db);
        $dailyReportModel = new DailyReportModel($this->db);

        $rig = $rigModel->find($rig_id);
        $odr = (float)($rig['odr'] ?? 0);

        $days = cal_days_in_month(CAL_GREGORIAN, $bulan, $tahun);
        $nominal_jam = $days * 24.0;

        $unpaid_jam = $nptModel->getTotalUnpaid($rig_id, $bulan, $tahun);
        $sbwc_jam = $nptModel->getTotalSBWC($rig_id, $bulan, $tahun);
        $yearly_jam = $nptModel->getTotalYearly($rig_id, $bulan, $tahun);
        $total_miru = $dailyReportModel->getTotalMIRU($rig_id, $bulan, $tahun);
        $total_ops = $dailyReportModel->getTotalOPS($rig_id, $bulan, $tahun);
        $total_well_job = $dailyReportModel->getTotalWellJob($rig_id, $bulan, $tahun);
        $reported_jam = $dailyReportModel->getTotalJam($rig_id, $bulan, $tahun);

        // Jika rig beroperasi parsial bulan (misal BMS#15 = 192 jam, BMS#18 = 120 jam)
        $total_jam = $reported_jam > 0 ? $reported_jam : $nominal_jam;

        $existing = $this->where('rig_id', $rig_id)
            ->where('bulan', $bulan)
            ->where('tahun', $tahun)
            ->first();

        // 1. Ekstrak Schedule MTC dari remark JSON atau catatan perawatan
        $schedule_mtc = 0.0;
        if ($existing && !empty($existing['remark'])) {
            $decoded = json_decode((string)$existing['remark'], true);
            if (is_array($decoded)) {
                if (isset($decoded['schedule_mtc'])) {
                    $schedule_mtc = (float)$decoded['schedule_mtc'];
                }
                // Jika schedule_mtc bernilai 0 di form, periksa otomatis apakah ada di catatan notes
                if ($schedule_mtc <= 0 && !empty($decoded['notes']) && is_array($decoded['notes'])) {
                    foreach ($decoded['notes'] as $note) {
                        $txt = (string)($note['isi'] ?? '');
                        if (preg_match('/(\d+(?:[.,]\d+)?)\s*(?:hr|hrs|jam)\b.*?preventive\s+maintenance/i', $txt, $m)) {
                            $schedule_mtc += (float)str_replace(',', '.', $m[1]);
                        }
                    }
                }
            }
        }

        // 2. Proteksi ini hanya berlaku untuk bulan arsip statis historis (Jan–Ags 2026).
        // Untuk bulan operasional live (Bulan >= 9), data harus 100% dinamis mengikuti Daily Report & NPT Harian.
        $isHistoricalArchived = ($tahun == 2026 && $bulan < 9);
        if ($isHistoricalArchived && $existing && (float)($existing['revenue_actual'] ?? 0) > 0 && $total_well_job == 0 && $total_miru == 0 && $total_ops == 0) {
            return $existing;
        }

        // 3. FORMULA DEFINITIF OPERASIONAL:
        // Reliability = (Total Jam - Unpaid Jam) / Total Jam
        $reliability = $total_jam > 0 ? max(0, ($total_jam - $unpaid_jam) / $total_jam) : 1.0;

        // Availability = (Total Jam - (Unpaid Jam + Schedule MTC)) / Total Jam
        $availability = $total_jam > 0 ? max(0, ($total_jam - ($unpaid_jam + $schedule_mtc)) / $total_jam) : 1.0;

        // Utilization: Jika tidak ada jam operasi & miru (rig belum/tidak kerja), utilitas wajib 0.0 (0%)
        if ($total_ops <= 0.001 && $total_miru <= 0.001) {
            $utilization = 0.0;
        } else {
            // Utilization = (Total OPS + Total MIRU) / Total Jam
            $utilization = $total_jam > 0 ? min(1.0, max(0, ($total_ops + $total_miru) / $total_jam)) : 0;
        }

        // Average MIRU = Total MIRU / Total Well Job (0 jika belum ada sumur)
        $avg_miru = $total_well_job > 0 ? ($total_miru / $total_well_job) : 0;

        // Average Cycle Time = (Total Jam - (Total Well Job - 1)) / Total Well Job (0 jika belum ada sumur)
        $avg_cycle_time = $total_well_job > 0 ? max(0, ($total_jam - ($total_well_job - 1)) / $total_well_job) : 0;


        // 4. INCENTIVE TARGET, TARIF ODR KONTRAK SAH & BOBOT DINAMIS (HISTORICAL VERSIONING - REVISI 7):
        $bobotModel   = new BobotModel($this->db);
        $kontrakModel = new KontrakModel($this->db);
        $targetDate   = sprintf('%04d-%02d-15', $tahun, $bulan);

        // Ambil konfigurasi bobot yang berlaku pada periode tersebut
        $bobotMap = $bobotModel->getBobotForDate($targetDate);

        // Cari Kontrak Sah untuk Rig ini pada periode tersebut (Single Source of Truth)
        $kontrakSah = $kontrakModel->getKontrakSahByRigAndMonth($rig_id, $bulan, $tahun)
                   ?? $kontrakModel->getKontrakSahByRigAndDate($rig_id, $targetDate);
        if ($kontrakSah && (float)$kontrakSah['odr'] > 0) {
            $odr = (float)$kontrakSah['odr'];
        } else {
            $odr = (float)($rig['odr'] ?? 0);
        }

        $pctOps       = ($bobotMap['ops_rate'] ?? 100.0) / 100.0;
        $pctMiru      = ($bobotMap['miru_rate'] ?? 75.0) / 100.0;
        $pctRainRoad  = ($bobotMap['sbwc_rain'] ?? 75.0) / 100.0;
        $pctSbwcOther = ($bobotMap['sbwc_pad'] ?? 65.0) / 100.0;
        $targetStd    = ($bobotMap['target_revenue_standard'] ?? 92.0) / 100.0;
        $targetHigh   = ($bobotMap['target_revenue_high'] ?? 94.0) / 100.0;

        $cleanRigCode = strtoupper(str_replace([' ', '-', '#'], '', (string)($rig['kode'] ?? '')));
        $target94List = ['BMS10', 'BMS11', 'BMS15', 'BMS17', 'BMS18', 'BMS19', 'BMS20', 'BMS21'];
        $targetRatio  = in_array($cleanRigCode, $target94List, true) ? $targetHigh : $targetStd;
        $revenue_target = (int)round($odr * ($total_jam / 24.0) * $targetRatio);

        // 5. REVENUE ACTUAL:
        $rate_ops = ($odr / 24.0) * $pctOps;
        $rate_miru = $rate_ops * $pctMiru;
        $rate_sbwc75 = $rate_ops * $pctRainRoad;
        $rate_sbwc65 = $rate_ops * $pctSbwcOther;

        $sbwc75_jam = $nptModel->getTotalSBWC75($rig_id, $bulan, $tahun);
        $sbwc65_jam = $nptModel->getTotalSBWC65($rig_id, $bulan, $tahun);

        // Fallback jika belum masuk ke npt_harian namun tercatat di daily_report_dt
        if ($sbwc_jam > 0 && ($sbwc75_jam + $sbwc65_jam) == 0) {
            $rowDt = $this->db->table('daily_report_dt dt')
                ->select('
                    SUM(CASE WHEN kd.tipe = "SBWC" AND (kd.id IN (3,4) OR LOWER(kd.nama) LIKE "%rain%" OR LOWER(kd.nama) LIKE "%dry road%") THEN dt.jam ELSE 0 END) as sbwc75,
                    SUM(CASE WHEN kd.tipe = "SBWC" AND kd.id NOT IN (3,4) AND LOWER(kd.nama) NOT LIKE "%rain%" AND LOWER(kd.nama) NOT LIKE "%dry road%" THEN dt.jam ELSE 0 END) as sbwc65
                ')
                ->join('daily_report dr', 'dr.id = dt.daily_report_id')
                ->join('kategori_downtime kd', 'kd.id = dt.kategori_id')
                ->where('dr.rig_id', $rig_id)
                ->where('dr.bulan', $bulan)
                ->where('dr.tahun', $tahun)
                ->get()->getRowArray();
            $sbwc75_jam = (float)($rowDt['sbwc75'] ?? 0);
            $sbwc65_jam = (float)($rowDt['sbwc65'] ?? 0);
        }

        // Fallback jika tidak ada breakdown sama sekali
        if ($sbwc_jam > 0 && ($sbwc75_jam + $sbwc65_jam) == 0) {
            $sbwc65_jam = $sbwc_jam;
        }

        $revenue_actual = (int)round(
            ($total_ops * $rate_ops) +
            ($total_miru * $rate_miru) +
            ($sbwc75_jam * $rate_sbwc75) +
            ($sbwc65_jam * $rate_sbwc65)
        );

        $data = [
            'rig_id'         => $rig_id,
            'bulan'          => $bulan,
            'tahun'          => $tahun,
            'reliability'    => round($reliability, 6),
            'availability'   => round($availability, 6),
            'utilization'    => round($utilization, 6),
            'total_miru'     => $total_miru,
            'total_ops'      => $total_ops,
            'avg_miru'       => round($avg_miru, 2),
            'avg_cycle_time' => round($avg_cycle_time, 2),
            'total_well_job' => $total_well_job,
            'sbwc_jam'       => $sbwc_jam,
            'unpaid_jam'     => $unpaid_jam,
            'yearly_jam'     => $yearly_jam,
            'revenue_target' => $revenue_target,
            'revenue_actual' => $revenue_actual,
            'total_jam'      => $total_jam,
        ];

        // Pertahankan remark JSON (termasuk notes dan schedule_mtc)
        if ($existing && !empty($existing['remark'])) {
            $data['remark'] = $existing['remark'];
        }

        if ($existing) {
            $this->update($existing['id'], $data);
            $data['id'] = $existing['id'];
        } else {
            $data['id'] = $this->insert($data);
        }

        return $data;
    }

    public function upsertSummary(array $data)
    {
        $existing = $this->where('rig_id', (int)$data['rig_id'])
                         ->where('bulan', (int)$data['bulan'])
                         ->where('tahun', (int)$data['tahun'])
                         ->first();

        if ($existing) {
            $this->update($existing['id'], $data);
            return $existing['id'];
        } else {
            return $this->insert($data);
        }
    }
}
