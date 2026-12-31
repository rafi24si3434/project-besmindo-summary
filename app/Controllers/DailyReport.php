<?php

namespace App\Controllers;

use App\Models\RigModel;
use App\Models\KategoriDowntimeModel;
use App\Models\ThirdPartyModel;
use App\Models\LokasiModel;
use App\Models\DailyReportModel;
use App\Models\DailyReportDtModel;
use App\Models\MonthlySummaryModel;
use App\Models\NptModel;
use App\Models\ActivityLogModel;

class DailyReport extends BaseController
{
    protected $rigModel;
    protected $lokasiModel;
    protected $dailyReportModel;
    protected $dailyReportDtModel;
    protected $kategoriModel;
    protected $nptModel;
    protected $thirdPartyModel;

    public function __construct()
    {
        $this->rigModel = new RigModel();
        $this->lokasiModel = new LokasiModel();
        $this->dailyReportModel = new DailyReportModel();
        $this->dailyReportDtModel = new DailyReportDtModel();
        $this->kategoriModel = new KategoriDowntimeModel();
        $this->nptModel = new NptModel();
        $this->thirdPartyModel = new \App\Models\ThirdPartyModel();
    }

    /** Combine date and 24-hour time into a validated database datetime. */
    private function resolveWellDateTime(?string $date, ?string $time): ?string
    {
        $date = trim((string)$date);
        $time = trim((string)$time);
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $date) || !preg_match('/^\d{2}:\d{2}$/', $time)) {
            return null;
        }
        $dt = \DateTimeImmutable::createFromFormat('!Y-m-d H:i', "{$date} {$time}");
        return $dt && $dt->format('Y-m-d H:i') === "{$date} {$time}" ? $dt->format('Y-m-d H:i:s') : null;
    }

    public function index()
    {
        $rigs = $this->rigModel->getRigAktif();
        $firstRigId = $rigs[0]['id'] ?? 1;

        // Prioritaskan query param, lalu session terakhir kita stay, lalu fallback ke default
        $rigId = (int)$this->request->getGet('rig_id') 
            ?: (int)session('last_rig_id') 
            ?: $firstRigId;

        $bulan = (int)$this->request->getGet('bulan') 
            ?: (int)session('last_bulan') 
            ?: (int)date('n');

        $tahun = (int)$this->request->getGet('tahun') 
            ?: (int)session('last_tahun') 
            ?: (int)date('Y');

        return redirect()->to(base_url("daily-report/{$rigId}/{$bulan}/{$tahun}"));
    }

    public function grid(int $rigId, int $bulan, int $tahun)
    {
        $rig = $this->rigModel->find($rigId);
        if (!$rig) {
            return redirect()->to(base_url('daily-report'))->with('error', 'Rig tidak ditemukan.');
        }

        // Simpan state rig, bulan, tahun terakhir ke session agar user stay di rig terakhir
        session()->set([
            'last_rig_id' => $rigId,
            'last_bulan'  => $bulan,
            'last_tahun'  => $tahun,
        ]);

        $allRigs = $this->rigModel->getRigAktif();
        $reports = $this->dailyReportModel->getByRigBulanTahun($rigId, $bulan, $tahun);
        $kategoriList = $this->kategoriModel->getKategoriAktif();

        // Ambil rincian breakdown downtime per daily_report_id
        $dtDetails = [];
        if (!empty($reports)) {
            $reportIds = array_column($reports, 'id');
            $db = \Config\Database::connect('default');
            $dtRows = $db->table('daily_report_dt')
                ->whereIn('daily_report_id', $reportIds)
                ->get()->getResultArray();

            foreach ($dtRows as $dtr) {
                $dtDetails[$dtr['daily_report_id']][$dtr['kategori_id']] =
                    ($dtDetails[$dtr['daily_report_id']][$dtr['kategori_id']] ?? 0.0) + (float)$dtr['jam'];
            }

            // Ambil rincian log harian per tanggal dari tabel daily_report_log
            $logRows = $db->table('daily_report_log')
                ->whereIn('daily_report_id', $reportIds)
                ->orderBy('tanggal', 'ASC')
                ->get()->getResultArray();

            $dailyLogs = [];
            foreach ($logRows as $lr) {
                $dailyLogs[$lr['daily_report_id']][] = $lr;
            }
        } else {
            $dailyLogs = [];
        }

        $totalMiru = $this->dailyReportModel->getTotalMIRU($rigId, $bulan, $tahun);
        $totalOps = $this->dailyReportModel->getTotalOPS($rigId, $bulan, $tahun);
        $totalJam = $this->dailyReportModel->getTotalJam($rigId, $bulan, $tahun);
        $totalWellJob = $this->dailyReportModel->getTotalWellJob($rigId, $bulan, $tahun);
        $rawWellCount = count($reports);
        $wellJobCount = $totalWellJob;

        // Hitung total per pos downtime di footer
        $footerKatTotals = [];
        $grandTotalDt = 0;
        $totalYearlyGrid = 0.0;
        foreach ($reports as $rep) {
            $grandTotalDt += (float)$rep['total_dt'];
            $totalYearlyGrid += (float)($rep['yearly_jam'] ?? 0);
            foreach ($kategoriList as $k) {
                $val = $dtDetails[$rep['id']][$k['id']] ?? 0;
                $footerKatTotals[$k['id']] = ($footerKatTotals[$k['id']] ?? 0) + $val;
            }
        }

        // Cari Kontrak Sah untuk Rig pada periode tersebut (Single Source of Truth)
        $kontrakModel = new \App\Models\KontrakModel();
        $targetDate   = sprintf('%04d-%02d-15', $tahun, $bulan);
        $kontrakSah   = $kontrakModel->getKontrakSahByRigAndDate($rigId, $targetDate);

        // Tarif rate breakdown per jam
        $odr = ($kontrakSah && (float)$kontrakSah['odr'] > 0) ? (float)$kontrakSah['odr'] : (float)($rig['odr'] ?? 0);
        $rateMiru = $odr > 0 ? ($odr / 24.0 * 0.75) : 0;
        $rateOps = $odr > 0 ? ($odr / 24.0) : 0;
        $rateSbwc = $odr > 0 ? ($odr / 24.0 * 0.65) : 0;

        $reportMeta = $this->getReportMeta($rigId, $bulan, $tahun);

        // Ambil info Work Order (SPK Tambahan) aktif di rig ini untuk badge informasi lapangan
        $woModel   = new \App\Models\ContractWorkOrderModel();
        $activeWos = $woModel->getActiveWorkOrdersByRig($rigId);

        $data = [
            'kontrakSah'       => $kontrakSah,
            'activeWos'        => $activeWos,
            'title'            => "Rekap Sumur {$rig['kode']} - Bulan {$bulan}/{$tahun}",
            'page_title'       => "Rekap Sumur (Well): {$rig['kode']} ({$rig['nama_rig']})",
            'page_subtitle'    => "Pusat ringkasan pekerjaan sumur, durasi operasi, MIRU moving, dan pos downtime",
            'rig'              => $rig,
            'rigId'            => $rigId,
            'bulan'            => $bulan,
            'tahun'            => $tahun,
            'reportMeta'       => $reportMeta,
            'allRigs'          => $allRigs,
            'reports'          => $reports,
            'kategoriList'     => $kategoriList,
            'dtDetails'        => $dtDetails,
            'dailyLogs'        => $dailyLogs,
            'footerKatTotals'  => $footerKatTotals,
            'grandTotalDt'     => $grandTotalDt,
            'totalMiru'        => $totalMiru,
            'totalOps'         => $totalOps,
            'totalJam'         => $totalJam,
            'totalYearly'      => $totalYearlyGrid,
            'totalWellJob'     => $totalWellJob,
            'rawWellCount'     => $rawWellCount,
            'wellJobCount'     => $wellJobCount,
            'odr'              => $odr,
            'rateMiru'         => $rateMiru,
            'rateOps'          => $rateOps,
            'rateSbwc'         => $rateSbwc,
        ];

        return view('daily_report/grid', $data);
    }

    public function tambah(int $rigId, int $bulan, int $tahun)
    {
        $rig = $this->rigModel->find($rigId);
        $lokasiList = $this->lokasiModel->getAktif();
        $kategoriList = $this->kategoriModel->getKategoriAktif();
        $nextNoWell = $this->dailyReportModel->getNextNoWell($rigId, $bulan, $tahun);
        $existingWells = $this->dailyReportModel->getByRigBulanTahun($rigId, $bulan, $tahun);

        $maxDaysPeriod = cal_days_in_month(CAL_GREGORIAN, $bulan, $tahun);
        $minDatePeriod = sprintf('%04d-%02d-01', $tahun, $bulan);
        $maxDatePeriod = sprintf('%04d-%02d-%02d', $tahun, $bulan, $maxDaysPeriod);

        $lastWell = null;
        $latestEndDate = '';
        foreach ($existingWells as $ew) {
            $ewEnd = $ew['tanggal_selesai'] ?? $ew['tanggal_mulai'] ?? '';
            if (!$lastWell || $ewEnd >= $latestEndDate) {
                $latestEndDate = $ewEnd;
                $lastWell = $ew;
            }
        }

        $smartStartDate = $minDatePeriod;
        $sameDayOption = null;
        $nextDayOption = null;

        if ($lastWell && !empty($latestEndDate)) {
            $db = \Config\Database::connect('default');
            $rowUsed = $db->table('daily_report_log drl')
                ->select('SUM(drl.total_hrs) as used_hrs')
                ->join('daily_report dr', 'dr.id = drl.daily_report_id')
                ->where('dr.rig_id', $rigId)
                ->where('drl.tanggal', $latestEndDate)
                ->get()->getRowArray();

            $usedOnEndDay = (float)($rowUsed['used_hrs'] ?? 0.0);
            $nextDayTs = strtotime($latestEndDate . ' +1 day');
            $nextDayStr = date('Y-m-d', $nextDayTs);
            if ($nextDayStr > $maxDatePeriod) {
                $nextDayStr = $maxDatePeriod;
            }
            $nextDayOption = $nextDayStr;

            if ($usedOnEndDay > 0 && $usedOnEndDay < 23.99) {
                $sisaJam = max(0.0, 24.0 - $usedOnEndDay);
                $smartStartDate = $latestEndDate;
                $sameDayOption = [
                    'date'     => $latestEndDate,
                    'used_hrs' => $usedOnEndDay,
                    'sisa_hrs' => $sisaJam,
                ];
            } else {
                $smartStartDate = $nextDayStr;
            }
        }

        $smartEndTs = strtotime($smartStartDate . ' +3 days');
        $smartEndDate = date('Y-m-d', $smartEndTs);
        if ($smartEndDate > $maxDatePeriod) {
            $smartEndDate = $maxDatePeriod;
        }

        $data = [
            'title'          => "Tambah Well Job - {$rig['kode']}",
            'page_title'     => "Pendaftaran Well Job Baru: {$rig['kode']}",
            'page_subtitle'  => "Input rincian operasi sumur, jadwal tanggal mulai/selesai, dan lokasi",
            'rig'            => $rig,
            'rigId'          => $rigId,
            'bulan'          => $bulan,
            'tahun'          => $tahun,
            'lokasiList'     => $lokasiList,
            'kategoriList'   => $kategoriList,
            'nextNoWell'     => $nextNoWell,
            'existingWells'  => $existingWells,
            'lastWell'       => $lastWell,
            'smartStartDate' => $smartStartDate,
            'smartEndDate'   => $smartEndDate,
            'sameDayOption'  => $sameDayOption,
            'nextDayOption'  => $nextDayOption,
        ];

        return view('daily_report/form', $data);
    }

    public function simpan()
    {
        $rigId = (int)$this->request->getPost('rig_id');
        $bulan = (int)$this->request->getPost('bulan');
        $tahun = (int)$this->request->getPost('tahun');

        $tglMulai   = $this->request->getPost('tanggal_mulai') ?: sprintf('%04d-%02d-01', $tahun, $bulan);
        $tglSelesai = $this->request->getPost('tanggal_selesai') ?: $tglMulai;

        if ($tglSelesai < $tglMulai) {
            // Jika terbalik, sesuaikan agar mulai <= selesai
            $tmp = $tglMulai;
            $tglMulai = $tglSelesai;
            $tglSelesai = $tmp;
        }

        // Well Job baru selalu mulai sebagai JOB PROGRESS; JOB COMPLETED hanya lewat completeJob().
        $statusJob = strtoupper(trim((string)$this->request->getPost('status_job') ?: 'JOB PROGRESS'));
        if (!in_array($statusJob, ['JOB PROGRESS', 'YEARLY MAINTENANCE'], true)) {
            $statusJob = 'JOB PROGRESS';
        }
        $targetHariYearly = (int)$this->request->getPost('target_hari_yearly') ?: null;
        $tanggalSelesaiJadwal = null;
        $newJarak = (float)str_replace(',', '.', (string)$this->request->getPost('jarak'));
        $jamMulaiInput = (string)$this->request->getPost('jam_mulai');
        $startDateTime = $this->resolveWellDateTime($tglMulai, $jamMulaiInput);
        if (!$startDateTime) {
            return redirect()->back()->withInput()->with('error', 'Tanggal dan jam mulai wajib valid.');
        }
        $costCenter = trim((string)$this->request->getPost('cost_center')) ?: null;

        if ($statusJob === 'YEARLY MAINTENANCE') {
            // Sesuai aturan SIMOR: Pekerjaan Yearly Maintenance otomatis berlokasi di YARD BMS (ID 1333)
            $finalLokasiId = 1333;
            $newJarak = 0.0;
            if ($targetHariYearly && $targetHariYearly > 0) {
                $tanggalSelesaiJadwal = date('Y-m-d', strtotime($tglMulai . ' +' . ($targetHariYearly - 1) . ' days'));
            } else {
                $days = (int)ceil((strtotime($tglSelesai) - strtotime($tglMulai)) / 86400) + 1;
                $targetHariYearly = max(1, $days);
                $tanggalSelesaiJadwal = $tglSelesai;
            }
            $tglSelesai = $tanggalSelesaiJadwal;
        } else {
            $lokasiIdInput   = (int)$this->request->getPost('lokasi_id');
            $namaLokasiInput = (string)$this->request->getPost('nama_lokasi_input');
            $finalLokasiId   = $this->lokasiModel->findOrCreate($namaLokasiInput, $lokasiIdInput);

            if ($finalLokasiId <= 0) {
                return redirect()->back()->withInput()->with('error', 'Silakan ketik atau pilih Nama Sumur / Lokasi.');
            }
        }

        // Upload Dokumen Laporan Well Job (Opsional saat pendaftaran)
        $fileReport = $this->request->getFile('file_report');
        $savedFileName = null;
        $savedOrigName = null;
        $savedFileSize = null;
        if ($fileReport && $fileReport->isValid() && !$fileReport->hasMoved()) {
            $allowedExts = ['pdf', 'xls', 'xlsx', 'doc', 'docx', 'jpg', 'jpeg', 'png'];
            $ext = strtolower($fileReport->getClientExtension());
            if (in_array($ext, $allowedExts, true)) {
                $uploadDir = WRITEPATH . 'uploads/report_well';
                if (!is_dir($uploadDir)) {
                    mkdir($uploadDir, 0755, true);
                }
                $savedFileName = $fileReport->getRandomName();
                $fileReport->move($uploadDir, $savedFileName);
                $savedOrigName = $fileReport->getClientName();
                $savedFileSize = $fileReport->getSize();
            }
        }

        $isReportRequired = $this->request->getPost('is_report_required') ? 1 : 0;

        $dailyReportId = $this->dailyReportModel->insert([
            'rig_id'                 => $rigId,
            'lokasi_id'              => $finalLokasiId,
            'no_well'                => (int)$this->request->getPost('no_well'),
            'tanggal_mulai'          => $tglMulai,
            'tanggal_selesai'        => $tglSelesai,
            'target_hari_yearly'     => $targetHariYearly,
            'tanggal_selesai_jadwal' => $tanggalSelesaiJadwal,
            'jarak'                  => $newJarak,
            'miru_jam'               => 0,
            'ops_jam'                => 0,
            'total_dt'               => 0,
            'total_jam'              => 0,
            'status_job'             => $statusJob,
            'job_well'               => ($statusJob === 'YEARLY MAINTENANCE') ? 'Yearly Maintenance' : 'Workover',
            'cost_center'            => $costCenter,
            'start_datetime'         => $startDateTime,
            'end_datetime'           => null,
            'jam_mulai'              => date('H:i:s', strtotime($startDateTime)),
            'jam_selesai'            => null,
            'remark'                 => null,
            'remark_unpaid'          => null,
            'file_report'        => $savedFileName,
            'file_report_name'   => $savedOrigName,
            'file_report_size'   => $savedFileSize,
            'is_report_required' => $isReportRequired,
            'bulan'              => $bulan,
            'tahun'              => $tahun,
            'created_at'         => date('Y-m-d H:i:s'),
        ]);

        // Sinkronisasi ke Monthly Summary
        $summaryModel = new MonthlySummaryModel();
        $summaryModel->hitungDanSimpan($rigId, $bulan, $tahun);

        // Catat jejak audit aktivitas
        $rig = $this->rigModel->find($rigId);
        $rigKode = $rig['kode'] ?? "Rig #{$rigId}";
        $noWell = (int)$this->request->getPost('no_well');
        $docAudit = $savedFileName ? " (Dokumen Laporan: {$savedOrigName})" : "";
        ActivityLogModel::record(
            'DAILY_REPORT',
            'TAMBAH_SUMUR',
            "Mendaftarkan pekerjaan sumur No. {$noWell} pada {$rigKode} (Jadwal: {$tglMulai} s/d {$tglSelesai}){$docAudit}.",
            $rigId
        );

        $redirectAction = $this->request->getPost('redirect_action') ?? 'log_harian';
        if ($redirectAction === 'log_harian') {
            return redirect()->to(base_url("daily-report/log-harian/{$rigId}/{$bulan}/{$tahun}?well_id={$dailyReportId}&tanggal=" . urlencode($tglMulai)))
                ->with('success', "Sumur #{$noWell} (Jadwal: " . date('d/m/Y', strtotime($tglMulai)) . " s/d " . date('d/m/Y', strtotime($tglSelesai)) . ") berhasil didaftarkan! Silakan isi jam MIRU, OPS, & Downtime sesuai tanggal tersebut.");
        }

        return redirect()->to(base_url("daily-report/{$rigId}/{$bulan}/{$tahun}"))
            ->with('success', "Sumur #{$noWell} berhasil didaftarkan (Jadwal: " . date('d/m/Y', strtotime($tglMulai)) . " s/d " . date('d/m/Y', strtotime($tglSelesai)) . ").");
    }

    public function detail($param1, $param2 = null)
    {
        $db = \Config\Database::connect('default');

        // Resolusi apakah dipanggil sebagai detail($id) atau detail($rigSegment, $wellSegment)
        $rig = null;
        $report = null;

        if ($param2 === null) {
            if (is_numeric($param1)) {
                // Mode legacy: detail($id) → primary key daily_report
                $wellId = (int)$param1;
                $report = $this->dailyReportModel->find($wellId);
                if ($report) {
                    $rig = $this->rigModel->find((int)$report['rig_id']);
                }
            } else {
                // Mode modern: detail($rigSlug) → sumur terbaru pada rig tersebut
                $rigSegment = (string)$param1;
                $cleanRig   = strtolower(preg_replace('/[^a-zA-Z0-9]/', '', $rigSegment));
                foreach ($this->rigModel->findAll() as $r) {
                    $rClean = strtolower(preg_replace('/[^a-zA-Z0-9]/', '', (string)$r['kode']));
                    if ($rClean === $cleanRig || strtolower((string)$r['kode']) === strtolower($rigSegment)) {
                        $rig = $r;
                        break;
                    }
                }
                if ($rig) {
                    $report = $this->dailyReportModel
                        ->where('rig_id', (int)$rig['id'])
                        ->orderBy('id', 'DESC')
                        ->first();
                }
            }
        } else {
            // Mode modern: detail($rigSegment, $wellSegment)
            $rigSegment = (string)$param1;
            $wellSegment = (string)$param2;

            // 1. Resolusi Rig
            if (is_numeric($rigSegment)) {
                $rig = $this->rigModel->find((int)$rigSegment);
            }
            if (!$rig) {
                $cleanRig = strtolower(preg_replace('/[^a-zA-Z0-9]/', '', $rigSegment));
                $allRigs = $this->rigModel->findAll();
                foreach ($allRigs as $r) {
                    $rClean = strtolower(preg_replace('/[^a-zA-Z0-9]/', '', (string)$r['kode']));
                    if ($rClean === $cleanRig || strtolower($r['kode']) === strtolower($rigSegment)) {
                        $rig = $r;
                        break;
                    }
                }
            }

            // 2. Resolusi Well
            if ($rig) {
                $rigId = (int)$rig['id'];

                if (is_numeric($wellSegment)) {
                    // Cek ID primary key terlebih dahulu
                    $w = $this->dailyReportModel->find((int)$wellSegment);
                    if ($w && (int)$w['rig_id'] === $rigId) {
                        $report = $w;
                    } else {
                        // Cek no_well di rig ini
                        $report = $this->dailyReportModel
                            ->where('rig_id', $rigId)
                            ->where('no_well', (int)$wellSegment)
                            ->orderBy('id', 'DESC')
                            ->first();
                        if (!$report && $w) {
                            $report = $w;
                        }
                    }
                } elseif (preg_match('/(?:well|sumur)[-_ ]*(\d+)/i', $wellSegment, $m)) {
                    // Format misal "well1", "well-1", "sumur02"
                    $noWellNum = (int)$m[1];
                    $report = $this->dailyReportModel
                        ->where('rig_id', $rigId)
                        ->where('no_well', $noWellNum)
                        ->orderBy('id', 'DESC')
                        ->first();
                }

                if (!$report) {
                    // Coba search by job_well
                    $report = $this->dailyReportModel
                        ->where('rig_id', $rigId)
                        ->like('job_well', $wellSegment)
                        ->first();
                }
            } else {
                // Jika rig tidak ditemukan via segment, coba cari well by numeric id
                if (is_numeric($wellSegment)) {
                    $report = $this->dailyReportModel->find((int)$wellSegment);
                    if ($report) {
                        $rig = $this->rigModel->find((int)$report['rig_id']);
                    }
                }
            }
        }

        if (!$report || !$rig) {
            return redirect()->to(base_url('daily-report'))->with('error', 'Data pekerjaan sumur atau unit rig tidak ditemukan.');
        }

        $id = (int)$report['id'];
        $rigId = (int)$rig['id'];
        // JANGAN panggil recalcParentWell() di GET: itu operasi tulis (DELETE+INSERT
        // daily_report_dt) dan menghancurkan baris yang tak bisa dihitung ulang dari log.
        // Recalc hanya dipicu oleh aksi yang mengubah log (simpanLog / hapusLog).
        $report = $this->dailyReportModel->find($id);

        $bulan = (int)$report['bulan'];
        $tahun = (int)$report['tahun'];
        $lokasi = $this->lokasiModel->find($report['lokasi_id']);
        $namaLokasi = $lokasi['nama_lokasi'] ?? ($report['job_well'] ?: ('Sumur #' . $report['no_well']));

        // Ambil rincian log harian per tanggal
        $logs = $db->table('daily_report_log')
            ->where('daily_report_id', $id)
            ->orderBy('tanggal', 'ASC')
            ->get()->getResultArray();

        // Ambil rincian pos downtime terinci
        // Catatan: tabel kategori_downtime tidak punya kolom `kode` (hanya id, nama, tipe, urutan, aktif).
        $dtRows = $db->table('daily_report_dt')
            ->select('daily_report_dt.*, kategori_downtime.nama as nama_kategori, kategori_downtime.tipe')
            ->join('kategori_downtime', 'kategori_downtime.id = daily_report_dt.kategori_id', 'left')
            ->where('daily_report_id', $id)
            ->get()->getResultArray();

        $kategoriList = $this->kategoriModel->getKategoriAktif();

        // Cari Kontrak Sah untuk Rig pada periode tersebut (Single Source of Truth)
        $kontrakModel = new \App\Models\KontrakModel();
        $targetDate   = !empty($report['tanggal_mulai']) ? $report['tanggal_mulai'] : sprintf('%04d-%02d-15', $tahun, $bulan);
        $kontrakSah   = $kontrakModel->getKontrakSahByRigAndMonth($rigId, $bulan, $tahun)
                     ?? $kontrakModel->getKontrakSahByRigAndDate($rigId, $targetDate);

        if ($kontrakSah && (float)$kontrakSah['odr'] > 0) {
            $odr = (float)$kontrakSah['odr'];
        } else {
            $odr = (float)($rig['odr'] ?? 0);
        }

        // Ambil Konfigurasi Bobot Rate
        $bobotModel = new \App\Models\BobotModel();
        $bobotMap   = $bobotModel->getBobotForDate($targetDate);

        $pctOps       = ($bobotMap['ops_rate'] ?? 100.0) / 100.0;
        $pctMiru      = ($bobotMap['miru_rate'] ?? 75.0) / 100.0;
        $pctRainRoad  = ($bobotMap['sbwc_rain'] ?? 75.0) / 100.0;
        $pctSbwcOther = ($bobotMap['sbwc_pad'] ?? 65.0) / 100.0;
        $targetStd    = ($bobotMap['target_revenue_standard'] ?? 92.0) / 100.0;
        $targetHigh   = ($bobotMap['target_revenue_high'] ?? 94.0) / 100.0;

        $rateOps    = ($odr > 0 ? $odr / 24.0 : 0) * $pctOps;
        $rateMiru   = $rateOps * $pctMiru;
        $rateSbwc75 = $rateOps * $pctRainRoad;
        $rateSbwc65 = $rateOps * $pctSbwcOther;

        // Hitung akumulasi jam
        $opsJam   = (float)($report['ops_jam'] ?? 0);
        $miruJam  = (float)($report['miru_jam'] ?? 0);
        $jarak    = (float)($report['jarak'] ?? 0);
        $statusJob= strtoupper(trim((string)($report['status_job'] ?? 'PROGRESS')));
        $isYearly = ($statusJob === 'YEARLY MAINTENANCE');

        // Breakdown DT
        $sbwc75Jam   = 0.0;
        $sbwc65Jam   = 0.0;
        $unpaidJam   = 0.0;
        $shutdownJam = 0.0;
        $yearlyJam   = (float)($report['yearly_jam'] ?? 0);

        foreach ($dtRows as $dtr) {
            $tipe = strtoupper((string)($dtr['tipe'] ?? ''));
            $nama = strtolower((string)($dtr['nama_kategori'] ?? ''));
            $kId  = (int)($dtr['kategori_id'] ?? 0);
            $jam  = (float)($dtr['jam'] ?? 0);

            if ($tipe === 'UNPAID') {
                $unpaidJam += $jam;
            } elseif ($tipe === 'SBWC') {
                if (in_array($kId, [3, 4], true) || str_contains($nama, 'rain') || str_contains($nama, 'dry road')) {
                    $sbwc75Jam += $jam;
                } else {
                    $sbwc65Jam += $jam;
                }
            }
        }

        // Hitung shutdown dari log harian jika ada
        foreach ($logs as $lg) {
            $shutdownJam += (float)($lg['dt_shutdown'] ?? 0);
            if ($yearlyJam <= 0) {
                $yearlyJam += (float)($lg['yearly_jam'] ?? 0);
            }
        }

        // Fallback dari log jika dtRows kosong
        if (!empty($logs) && ($sbwc75Jam + $sbwc65Jam + $unpaidJam) == 0) {
            foreach ($logs as $lg) {
                $unpaidJam += (float)($lg['dt_rig'] ?? 0) + (float)($lg['dt_tool'] ?? 0);
                $sbwc75Jam += (float)($lg['dt_rain'] ?? 0) + (float)($lg['dt_dry_road'] ?? 0);
                $sbwc65Jam += (float)($lg['dt_dry_pad'] ?? 0) + (float)($lg['dt_phr_op'] ?? 0)
                            + (float)($lg['dt_trans'] ?? 0)   + (float)($lg['dt_ce_pe'] ?? 0)
                            + (float)($lg['dt_3rd_party'] ?? 0) + (float)($lg['dt_daylight'] ?? 0)
                            + (float)($lg['dt_phr_well'] ?? 0) + (float)($lg['dt_foam'] ?? 0);
            }
        }

        $sbwcJam = $sbwc75Jam + $sbwc65Jam;
        $totalDt = (float)($report['total_dt'] ?? 0);
        if ($totalDt <= 0) {
            $totalDt = $sbwcJam + $unpaidJam + $shutdownJam;
        }

        $totalJam = (float)($report['total_jam'] ?? 0);
        if ($totalJam <= 0) {
            $totalJam = $opsJam + $miruJam + $totalDt;
        }

        // Schedule MTC
        $scheduleMtc = 0.0;
        if ($isYearly) {
            $scheduleMtc = $totalJam;
        } else {
            // Cek apakah ada di remark atau catatan perawatan
            $remarkStr = (string)($report['remark'] ?? '');
            if (preg_match('/(\d+(?:[.,]\d+)?)\s*(?:hr|hrs|jam)\b.*?preventive\s+maintenance/i', $remarkStr, $m)) {
                $scheduleMtc = (float)str_replace(',', '.', $m[1]);
            }
        }

        // 3 Pilar RAU & Indeks Operasi
        $reliability  = $totalJam > 0 ? max(0.0, min(1.0, ($totalJam - $unpaidJam) / $totalJam)) * 100 : 100.0;
        $availability = $totalJam > 0 ? max(0.0, min(1.0, ($totalJam - ($unpaidJam + $scheduleMtc)) / $totalJam)) * 100 : 100.0;
        $utilization  = $totalJam > 0 ? min(1.0, max(0.0, ($opsJam + $miruJam) / $totalJam)) * 100 : 0.0;
        $rauIndex     = $totalJam > 0 ? round((($opsJam + $miruJam) / $totalJam) * 100, 1) : 0.0;

        // Efisiensi Waktu
        $avgMiru   = $miruJam;
        $cycleTime = $totalJam;

        // Revenue Breakdown
        $revOps    = (float)$opsJam * $rateOps;
        $revMiru   = (float)$miruJam * $rateMiru;
        $revSbwc75 = (float)$sbwc75Jam * $rateSbwc75;
        $revSbwc65 = (float)$sbwc65Jam * $rateSbwc65;
        $revActual = (int)round($revOps + $revMiru + $revSbwc75 + $revSbwc65);

        // Incentive Target
        $cleanRigCode = strtoupper(str_replace([' ', '-', '#'], '', (string)$rig['kode']));
        $target94List = ['BMS10','BMS11','BMS15','BMS17','BMS18','BMS19','BMS20','BMS21'];
        $targetRatio  = in_array($cleanRigCode, $target94List, true) ? $targetHigh : $targetStd;
        $targetRatioPct = round($targetRatio * 100, 1);
        $revTarget    = (int)round($odr * ($totalJam / 24.0) * $targetRatio);
        $revPct       = $revTarget > 0 ? round(($revActual / $revTarget) * 100, 1) : 0.0;
        $isRevAchieved= ($revActual >= $revTarget);

        // URLs & Navigasi
        $rigSlug      = strtolower(preg_replace('/[^a-zA-Z0-9]/', '', (string)$rig['kode']));
        $backUrl      = base_url("daily-report/{$rigId}/{$bulan}/{$tahun}");
        $logUrl       = base_url("daily-report/log-harian/{$rigId}/{$bulan}/{$tahun}?well_id={$id}");
        $editMasterUrl= base_url("daily-report/edit/{$id}");

        // Ambil info Work Order (SPK Tambahan) aktif di rig ini untuk badge informasi lapangan
        $woModel   = new \App\Models\ContractWorkOrderModel();
        $activeWos = $woModel->getActiveWorkOrdersByRig($rigId);

        $data = [
            'title'           => "Detail Sumur {$namaLokasi} — Rig {$rig['kode']}",
            'report'          => $report,
            'rig'             => $rig,
            'rigSlug'         => $rigSlug,
            'lokasi'          => $lokasi,
            'namaLokasi'      => $namaLokasi,
            'kontrakSah'      => $kontrakSah,
            'activeWos'       => $activeWos,
            'logs'            => $logs,
            'dtRows'          => $dtRows,
            'kategoriList'    => $kategoriList,
            'odr'             => $odr,
            'rateOps'         => $rateOps,
            'rateMiru'        => $rateMiru,
            'rateSbwc75'      => $rateSbwc75,
            'rateSbwc65'      => $rateSbwc65,
            'opsJam'          => $opsJam,
            'miruJam'         => $miruJam,
            'sbwc75Jam'       => $sbwc75Jam,
            'sbwc65Jam'       => $sbwc65Jam,
            'sbwcJam'         => $sbwcJam,
            'unpaidJam'       => $unpaidJam,
            'shutdownJam'     => $shutdownJam,
            'yearlyJam'       => $yearlyJam,
            'totalDt'         => $totalDt,
            'totalJam'        => $totalJam,
            'scheduleMtc'     => $scheduleMtc,
            'reliability'     => round($reliability, 2),
            'availability'    => round($availability, 2),
            'utilization'     => round($utilization, 2),
            'rauIndex'        => $rauIndex,
            'avgMiru'         => $avgMiru,
            'cycleTime'       => $cycleTime,
            'revOps'          => (int)round($revOps),
            'revMiru'         => (int)round($revMiru),
            'revSbwc75'       => (int)round($revSbwc75),
            'revSbwc65'       => (int)round($revSbwc65),
            'revActual'       => $revActual,
            'revTarget'       => $revTarget,
            'revPct'          => $revPct,
            'targetRatioPct'  => $targetRatioPct,
            'isRevAchieved'   => $isRevAchieved,
            'backUrl'         => $backUrl,
            'logUrl'          => $logUrl,
            'editMasterUrl'   => $editMasterUrl,
        ];

        return view('daily_report/detail', $data);
    }

    public function edit(int $id)
    {
        $this->recalcParentWell($id);
        $report = $this->dailyReportModel->find($id);
        if (!$report) {
            return redirect()->to(base_url('daily-report'))->with('error', 'Data tidak ditemukan.');
        }

        $rig = $this->rigModel->find($report['rig_id']);
        $lokasiList = $this->lokasiModel->getAktif();
        $kategoriList = $this->kategoriModel->getKategoriAktif();

        // Ambil existing downtime per kategori
        $db = \Config\Database::connect('default');
        $dtRows = $db->table('daily_report_dt')->where('daily_report_id', $id)->get()->getResultArray();
        $dtMap = [];
        foreach ($dtRows as $row) {
            $dtMap[$row['kategori_id']] = (float)$row['jam'];
        }

        $data = [
            'title'         => "Edit Well Job #{$report['no_well']} - {$rig['kode']}",
            'page_title'    => "Edit Pekerjaan Well Job #{$report['no_well']}: {$rig['kode']}",
            'page_subtitle' => "Perbarui identitas lokasi, jarak, dan rentang tanggal pengerjaan sumur",
            'rig'           => $rig,
            'report'        => $report,
            'lokasiList'    => $lokasiList,
            'kategoriList'  => $kategoriList,
            'dtMap'         => $dtMap,
        ];

        return view('daily_report/form', $data);
    }

    public function update(int $id)
    {
        $report = $this->dailyReportModel->find($id);
        if (!$report) {
            return redirect()->back()->with('error', 'Data tidak ditemukan.');
        }

        $tglMulai   = $this->request->getPost('tanggal_mulai') ?: $report['tanggal_mulai'];
        $tglSelesai = $this->request->getPost('tanggal_selesai') ?: ($report['tanggal_selesai'] ?: $tglMulai);
        if (!empty($tglMulai) && !empty($tglSelesai) && $tglSelesai < $tglMulai) {
            $tmp = $tglMulai;
            $tglMulai = $tglSelesai;
            $tglSelesai = $tmp;
        }

        $statusJob = strtoupper(trim((string)$this->request->getPost('status_job') ?: ($report['status_job'] ?? 'JOB PROGRESS')));
        // JOB COMPLETED tidak bisa ditetapkan lewat form edit; hanya completeJob() yang mengurusnya.
        if ($statusJob === 'JOB COMPLETED' && strtoupper((string)($report['status_job'] ?? '')) !== 'JOB COMPLETED') {
            $statusJob = 'JOB PROGRESS';
        }
        $targetHariYearly = (int)$this->request->getPost('target_hari_yearly') ?: ($report['target_hari_yearly'] ?? null);
        $tanggalSelesaiJadwal = null;
        $newJarak = (float)str_replace(',', '.', (string)$this->request->getPost('jarak'));

        $jamMulaiInput = (string)$this->request->getPost('jam_mulai');
        $startDateTime = $this->resolveWellDateTime($tglMulai, $jamMulaiInput);
        if (!$startDateTime) {
            return redirect()->back()->withInput()->with('error', 'Tanggal dan jam mulai wajib valid.');
        }

        if ($statusJob === 'YEARLY MAINTENANCE') {
            $finalLokasiId = 1333; // YARD BMS
            $newJarak = 0.0;
            if ($targetHariYearly && $targetHariYearly > 0) {
                $tanggalSelesaiJadwal = date('Y-m-d', strtotime($tglMulai . ' +' . ($targetHariYearly - 1) . ' days'));
            } else {
                $days = (int)ceil((strtotime($tglSelesai) - strtotime($tglMulai)) / 86400) + 1;
                $targetHariYearly = max(1, $days);
                $tanggalSelesaiJadwal = $tglSelesai;
            }
            $tglSelesai = $tanggalSelesaiJadwal;
        } else {
            $lokasiIdInput   = (int)$this->request->getPost('lokasi_id');
            $namaLokasiInput = (string)$this->request->getPost('nama_lokasi_input');
            $finalLokasiId   = $this->lokasiModel->findOrCreate($namaLokasiInput, $lokasiIdInput);
            if ($finalLokasiId <= 0) {
                $finalLokasiId = (int)$report['lokasi_id'];
            }
        }

        $updateFields = [
            'lokasi_id'              => $finalLokasiId,
            'no_well'                => (int)$this->request->getPost('no_well'),
            'tanggal_mulai'          => $tglMulai ?: null,
            'tanggal_selesai'        => $tglSelesai ?: null,
            'target_hari_yearly'     => $targetHariYearly,
            'tanggal_selesai_jadwal' => $tanggalSelesaiJadwal,
            'jarak'                  => $newJarak,
            'status_job'             => $statusJob,
            'job_well'               => ($statusJob === 'YEARLY MAINTENANCE') ? 'Yearly Maintenance' : 'Workover',
            'cost_center'            => trim((string)$this->request->getPost('cost_center')) ?: null,
            'start_datetime'         => $startDateTime,
            'jam_mulai'              => date('H:i:s', strtotime($startDateTime)),
        ];

        // Handle upload berkas laporan baru jika ada
        $fileReport = $this->request->getFile('file_report');
        if ($fileReport && $fileReport->isValid() && !$fileReport->hasMoved()) {
            $allowedExts = ['pdf', 'xls', 'xlsx', 'doc', 'docx', 'jpg', 'jpeg', 'png'];
            $ext = strtolower($fileReport->getClientExtension());
            if (in_array($ext, $allowedExts, true)) {
                $uploadDir = WRITEPATH . 'uploads/report_well';
                if (!is_dir($uploadDir)) {
                    mkdir($uploadDir, 0755, true);
                }
                // Hapus berkas lama jika ada
                if (!empty($report['file_report']) && file_exists($uploadDir . DIRECTORY_SEPARATOR . $report['file_report'])) {
                    @unlink($uploadDir . DIRECTORY_SEPARATOR . $report['file_report']);
                }
                $savedFileName = $fileReport->getRandomName();
                $fileReport->move($uploadDir, $savedFileName);
                $updateFields['file_report']      = $savedFileName;
                $updateFields['file_report_name'] = $fileReport->getClientName();
                $updateFields['file_report_size'] = $fileReport->getSize();
            }
        }

        $isReportRequired = $this->request->getPost('is_report_required');
        if ($isReportRequired !== null) {
            $updateFields['is_report_required'] = $isReportRequired ? 1 : 0;
        }

        if ($this->request->getPost('status_job')) {
            $updateFields['status_job'] = $this->request->getPost('status_job');
        }

        $this->dailyReportModel->update($id, $updateFields);

        // Sinkronkan jarak ke log pertama sumur agar recalcParentWell tidak menimpa jarak baru
        $db = \Config\Database::connect('default');
        $firstLog = $db->table('daily_report_log')->where('daily_report_id', $id)->orderBy('tanggal', 'ASC')->get()->getRowArray();
        if ($firstLog) {
            $db->table('daily_report_log')->where('id', $firstLog['id'])->update(['jarak' => $newJarak]);
        }

        // Pastikan total jam & rincian DT tetap dihitung akurat dari daily_report_log
        $this->recalcParentWell($id);

        $summaryModel = new MonthlySummaryModel();
        $summaryModel->hitungDanSimpan($report['rig_id'], $report['bulan'], $report['tahun']);

        // Catat jejak audit aktivitas
        $updatedReport = $this->dailyReportModel->find($id);
        $totalJam = (float)($updatedReport['total_jam'] ?? 0);
        $rig = $this->rigModel->find($report['rig_id']);
        $rigKode = $rig['kode'] ?? "Rig #{$report['rig_id']}";
        $noWell = (int)$this->request->getPost('no_well');
        ActivityLogModel::record(
            'DAILY_REPORT',
            'UPDATE_SUMUR',
            "Memperbarui data pekerjaan sumur No. {$noWell} pada {$rigKode} (Jadwal: {$tglMulai} s/d {$tglSelesai}, Total Jam: {$totalJam}j).",
            $report['rig_id']
        );

        return redirect()->to(base_url("daily-report/{$report['rig_id']}/{$report['bulan']}/{$report['tahun']}"))->with('success', 'Data pekerjaan sumur berhasil diperbarui.');
    }

    public function hapus(int $id)
    {
        $report = $this->dailyReportModel->find($id);
        if ($report) {
            $rigId = (int)$report['rig_id'];
            $bulan = (int)$report['bulan'];
            $tahun = (int)$report['tahun'];
            $db = \Config\Database::connect('default');

            // 1. Ambil seluruh tanggal log yang tercatat pada sumur ini
            $logs = $db->table('daily_report_log')
                ->select('tanggal')
                ->where('daily_report_id', $id)
                ->get()->getResultArray();
            $logDates = array_unique(array_filter(array_column($logs, 'tanggal')));

            // 2. Hapus seluruh baris log harian milik sumur ini
            $db->table('daily_report_log')->where('daily_report_id', $id)->delete();

            // Hapus file fisik laporan jika ada
            if (!empty($report['file_report'])) {
                $filepath = WRITEPATH . 'uploads/report_well' . DIRECTORY_SEPARATOR . $report['file_report'];
                if (file_exists($filepath)) {
                    @unlink($filepath);
                }
            }

            // 3. Hapus rincian daily_report_dt & header sumur
            $this->dailyReportDtModel->where('daily_report_id', $id)->delete();
            $this->dailyReportModel->delete($id);

            // 4. Sinkronkan ulang NPT Harian untuk setiap tanggal terkait (hapus NPT jika tidak ada sumur lain)
            foreach ($logDates as $tgl) {
                $this->syncRigDateToNpt($rigId, $tgl);
                // Pastikan jika tidak ada lagi log harian di tanggal tersebut, npt_harian bersih total
                $remainingLogs = $db->table('daily_report_log drl')
                    ->join('daily_report dr', 'dr.id = drl.daily_report_id')
                    ->where('dr.rig_id', $rigId)
                    ->where('drl.tanggal', $tgl)
                    ->countAllResults();
                if ($remainingLogs === 0) {
                    $db->table('npt_harian')->where('rig_id', $rigId)->where('tanggal', $tgl)->delete();
                }
            }

            // Jika sumur di bulan ini sudah kosong, pastikan npt_harian bulan ini juga bersih
            $remainingWells = $this->dailyReportModel->where('rig_id', $rigId)->where('bulan', $bulan)->where('tahun', $tahun)->countAllResults();
            if ($remainingWells === 0) {
                $db->table('npt_harian')
                    ->where('rig_id', $rigId)
                    ->where('MONTH(tanggal)', $bulan)
                    ->where('YEAR(tanggal)', $tahun)
                    ->delete();
            }

            // 5. Rekalkulasi Monthly Summary
            $summaryModel = new MonthlySummaryModel();
            $summaryModel->hitungDanSimpan($rigId, $bulan, $tahun);

            // Catat jejak audit aktivitas
            $rig = $this->rigModel->find($rigId);
            $rigKode = $rig['kode'] ?? "Rig #{$rigId}";
            ActivityLogModel::record(
                'DAILY_REPORT',
                'HAPUS_SUMUR',
                "Menghapus data pekerjaan sumur No. {$report['no_well']} pada {$rigKode} (Periode " . sprintf('%02d/%04d', $bulan, $tahun) . ") dan menyinkronkan NPT.",
                $rigId
            );

            return redirect()->to(base_url("daily-report/{$rigId}/{$bulan}/{$tahun}"))->with('success', 'Pekerjaan sumur dan seluruh log/NPT terkait berhasil dihapus & disinkronkan.');
        }

        return redirect()->back()->with('error', 'Data gagal dihapus.');
    }


    public function logHarianDefault()
    {
        $rigs = $this->rigModel->getRigAktif();
        $firstRigId = $rigs[0]['id'] ?? 1;

        $rigId = (int)$this->request->getGet('rig_id') 
            ?: (int)session('last_rig_id') 
            ?: $firstRigId;

        $bulan = (int)$this->request->getGet('bulan') 
            ?: (int)session('last_bulan') 
            ?: (int)date('n');

        $tahun = (int)$this->request->getGet('tahun') 
            ?: (int)session('last_tahun') 
            ?: (int)date('Y');

        $wellId    = (int)$this->request->getGet('well_id');
        $dateParam = $this->request->getGet('date') ?: $this->request->getGet('tanggal');

        // Jika well_id disediakan, arahkan langsung ke halaman input log harian untuk well tersebut
        if ($wellId > 0) {
            $url = "daily-report/log-harian/{$rigId}/{$bulan}/{$tahun}?well_id={$wellId}";
            if (!empty($dateParam)) {
                $url .= "&date=" . urlencode($dateParam);
            }
            return redirect()->to(base_url($url));
        }

        // Alur tegas SIMOR BMS: Operator wajib memilih Well Job terlebih dahulu di daily-report
        return redirect()->to(base_url("daily-report/{$rigId}/{$bulan}/{$tahun}"))
            ->with('info', 'Silakan pilih salah satu Well Job terlebih dahulu untuk menginput Log Harian.');
    }

    /**
     * FORM & TABEL INPUT LOG OPERASI HARIAN (PER TANGGAL)
     * Tempat petugas mencatat aktivitas harian: Tanggal, Sumur apa, Jarak, MIRU, OPS, Pos Downtime
     */
    public function logHarian(int $rigId, int $bulan, int $tahun)
    {
        $rig = $this->rigModel->find($rigId);
        if (!$rig) {
            return redirect()->to(base_url('daily-report'))->with('error', 'Rig tidak ditemukan.');
        }

        $wellId    = (int)$this->request->getGet('well_id');
        $dateParam = $this->request->getGet('date') ?: $this->request->getGet('tanggal');

        // Alur tegas SIMOR BMS: Operator wajib memilih Well Job terlebih dahulu dari Daily Report
        if ($wellId <= 0) {
            return redirect()->to(base_url("daily-report/{$rigId}/{$bulan}/{$tahun}"))
                ->with('info', 'Silakan pilih salah satu Well Job terlebih dahulu untuk menginput Log Harian.');
        }

        // Dapatkan data sumur yang dipilih
        $selectedWell = $this->dailyReportModel->find($wellId);
        if (!$selectedWell) {
            return redirect()->to(base_url("daily-report/{$rigId}/{$bulan}/{$tahun}"))
                ->with('error', 'Pekerjaan sumur yang dipilih tidak ditemukan.');
        }

        // Simpan state rig, bulan, tahun terakhir ke session
        session()->set([
            'last_rig_id' => $rigId,
            'last_bulan'  => $bulan,
            'last_tahun'  => $tahun,
        ]);

        $allRigs = $this->rigModel->getRigAktif();
        $wells = $this->dailyReportModel->getByRigBulanTahun($rigId, $bulan, $tahun);
        $kategoriList = $this->kategoriModel->getKategoriAktif();
        $lokasiList = $this->lokasiModel->getAktif();
        $thirdParties = $this->thirdPartyModel->getAktif();

        $db = \Config\Database::connect('default');
        $recentLogs = $db->table('daily_report_log drl')
            ->select('drl.*, dr.no_well, l.nama_lokasi')
            ->join('daily_report dr', 'dr.id = drl.daily_report_id')
            ->join('lokasi l', 'l.id = dr.lokasi_id', 'left')
            ->where('dr.rig_id', $rigId)
            ->where('MONTH(drl.tanggal)', $bulan)
            ->where('YEAR(drl.tanggal)', $tahun)
            ->orderBy('drl.tanggal', 'DESC')
            ->get()->getResultArray();

        // Batch query seluruh tp_breakdown bulan ini dalam 1 query (menghilangkan N+1 query loop)
        $tpData = $db->table('npt_harian')
            ->where('rig_id', $rigId)
            ->where('MONTH(tanggal)', $bulan)
            ->where('YEAR(tanggal)', $tahun)
            ->where('kategori_id', 10)
            ->get()->getResultArray();

        $tpMapByDate = [];
        foreach ($tpData as $t) {
            $tDate = $t['tanggal'];
            $tpKey = $t['third_party_id'] !== null ? (int)$t['third_party_id'] : 0;
            $tpMapByDate[$tDate][$tpKey] = ($tpMapByDate[$tDate][$tpKey] ?? 0.0) + (float)$t['jam'];
        }

        // Susun rincian log harian
        foreach ($recentLogs as &$rl) {
            $rl['unpaid_hrs'] = (float)($rl['dt_rig'] ?? 0) + (float)($rl['dt_tool'] ?? 0);
            $rl['sbwc_hrs']   = max(0.0, (float)($rl['total_dt'] ?? 0) - $rl['unpaid_hrs']);
            $rl['tp_breakdown'] = [];
            if ((float)$rl['dt_3rd_party'] > 0) {
                if (!empty($tpMapByDate[$rl['tanggal']])) {
                    $rl['tp_breakdown'] = $tpMapByDate[$rl['tanggal']];
                } else {
                    $rl['tp_breakdown'][0] = (float)$rl['dt_3rd_party'];
                }
            }
        }
        unset($rl);

        $kontrakModel = new \App\Models\KontrakModel();
        $targetDate   = sprintf('%04d-%02d-15', $tahun, $bulan);
        $kontrakSah   = $kontrakModel->getKontrakSahByRigAndDate($rigId, $targetDate);

        $data = [
            'title'         => "Input Daily Report - {$rig['kode']} (" . ($selectedWell['nama_lokasi'] ?? '') . ")",
            'page_title'    => "Input Daily Report: {$rig['kode']} ({$rig['nama_rig']})",
            'page_subtitle' => "Pencatatan laporan operasi harian rig per tanggal (00:00 - 24:00)",
            'rig'           => $rig,
            'rigId'         => $rigId,
            'bulan'         => $bulan,
            'tahun'         => $tahun,
            'allRigs'       => $allRigs,
            'rigs'          => $allRigs,
            'wells'         => $wells,
            'selectedWell'  => $selectedWell,
            'selectedWellId'=> $wellId,
            'selectedDate'  => $dateParam,
            'kategoriList'  => $kategoriList,
            'lokasiList'    => $lokasiList,
            'thirdParties'  => $thirdParties,
            'recentLogs'    => $recentLogs,
            'kontrakSah'    => $kontrakSah,
        ];

        return view('daily_report/log_harian', $data);
    }

    /**
     * SIMPAN / UPDATE LOG HARIAN
     * Menyimpan ke daily_report_log, update subtotal di daily_report, dan auto-sync ke NPT Harian
     */
    public function simpanLog()
    {
        $rigId   = (int)$this->request->getPost('rig_id');
        $bulan   = (int)$this->request->getPost('bulan');
        $tahun   = (int)$this->request->getPost('tahun');
        $repId   = (int)$this->request->getPost('daily_report_id');
        $tanggal = $this->request->getPost('tanggal');

        // Alur AJAX (modal upload otomatis): error dikirim sebagai JSON, bukan redirect.
        $isAjax = $this->request->isAJAX();
        $fail = static function (string $msg) use ($isAjax) {
            if ($isAjax) {
                return service('response')->setJSON([
                    'status'    => 'error',
                    'message'   => $msg,
                    'csrf_hash' => (PHP_SAPI !== 'cli') ? csrf_hash() : 'cli_test_hash',
                ]);
            }
            return redirect()->back()->withInput()->with('error', $msg);
        };

        if (!$repId || empty($tanggal)) {
            return $fail('Silakan pilih sumur dan tanggal operasi.');
        }

        // Validasi Tanggal Laporan terhadap Rentang Tanggal Sumur (tanggal_mulai s/d tanggal_selesai)
        $well = $this->dailyReportModel->find($repId);
        if (!$well) {
            return $fail('Sumur tidak ditemukan.');
        }

        $wellStart = !empty($well['tanggal_mulai']) ? $well['tanggal_mulai'] : null;
        $wellEnd   = !empty($well['tanggal_selesai']) ? $well['tanggal_selesai'] : null;

        if ($wellStart && $tanggal < $wellStart) {
            $fmtStart = date('d/m/Y', strtotime($wellStart));
            $fmtInput = date('d/m/Y', strtotime($tanggal));
            return $fail("Gagal menyimpan: Tanggal {$fmtInput} mendahului tanggal mulai Sumur #{$well['no_well']} ({$fmtStart}).");
        }

        // Kaidah Operasional Lapangan:
        // Pekerjaan sumur tidak menentu kapan habisnya dan berlanjut terus hari demi hari.
        // Jika tanggal log lebih besar dari tanggal_selesai sebelumnya (atau tanggal_selesai belum diset),
        // otomatis perpanjang tanggal_selesai sumur agar mencakup tanggal log ini.
        if (empty($wellEnd) || $tanggal > $wellEnd) {
            $this->dailyReportModel->update($well['id'], [
                'tanggal_selesai' => $tanggal,
            ]);
            $well['tanggal_selesai'] = $tanggal;
            $wellEnd = $tanggal;
        }

        $toDec = static fn($v): float => (float)str_replace(',', '.', (string)$v);

        $jarak      = $toDec($this->request->getPost('jarak'));
        $miruJam    = $toDec($this->request->getPost('miru_jam'));
        $opsJam     = $toDec($this->request->getPost('ops_jam'));

        // Pos SBWC
        $dtRain     = $toDec($this->request->getPost('dt_rain'));
        $dtDryRoad  = $toDec($this->request->getPost('dt_dry_road'));
        $dtDryPad   = $toDec($this->request->getPost('dt_dry_pad'));
        $dtPhrOp    = $toDec($this->request->getPost('dt_phr_op'));
        $dtTrans    = $toDec($this->request->getPost('dt_trans'));
        $dtCePe     = $toDec($this->request->getPost('dt_ce_pe'));
        $dt3rdParty = $toDec($this->request->getPost('dt_3rd_party'));
        $dtDaylight = $toDec($this->request->getPost('dt_daylight'));
        $dtPhrWell  = $toDec($this->request->getPost('dt_phr_well'));
        $dtFoam     = $toDec($this->request->getPost('dt_foam'));

        // Pos UNPAID
        $dtRig      = $toDec($this->request->getPost('dt_rig'));
        $dtTool     = $toDec($this->request->getPost('dt_tool'));

        // Pos YEARLY MAINTENANCE (MTC): non-billable, bukan UNPAID, hanya memakai kuota 24 jam.
        $yearlyJam  = $toDec($this->request->getPost('yearly_jam'));

        // DETEKSI LOGIKA YEARLY MAINTENANCE & PENALTI OVER-SCHEDULE (0% RATE UNPAID)
        $postedStatus = strtoupper(trim((string)$this->request->getPost('status_job')));
        $isYearlyJob = ($postedStatus === 'YEARLY MAINTENANCE' || ($well['status_job'] ?? '') === 'YEARLY MAINTENANCE');
        $isOverScheduleYearly = false;
        $yearlyOverdueDays = 0;

        if ($isYearlyJob) {
            // Jika status log diubah ke YEARLY MAINTENANCE, otomatis lokasikan ke YARD BMS
            if ($postedStatus === 'YEARLY MAINTENANCE' && ($well['status_job'] !== 'YEARLY MAINTENANCE' || (int)$well['lokasi_id'] !== 1333)) {
                $this->dailyReportModel->update($well['id'], [
                    'status_job' => 'YEARLY MAINTENANCE',
                    'lokasi_id'  => 1333,
                    'job_well'   => 'Yearly Maintenance',
                ]);
                $well['status_job'] = 'YEARLY MAINTENANCE';
                $well['lokasi_id']  = 1333;
                $well['job_well']   = 'Yearly Maintenance';
            }

            $targetDays = (int)($well['target_hari_yearly'] ?? 0);
            $targetEndDate = $well['tanggal_selesai_jadwal'] ?? null;

            // Pengecekan 1: Tanggal melewati batas tanggal_selesai_jadwal
            if (!empty($targetEndDate) && $tanggal > $targetEndDate) {
                $isOverScheduleYearly = true;
                $yearlyOverdueDays = (int)ceil((strtotime($tanggal) - strtotime($targetEndDate)) / 86400);
            }

            // Pengecekan 2: Posisi hari pengerjaan sejak tanggal_mulai melebihi target_hari_yearly
            if (!$isOverScheduleYearly && $targetDays > 0 && !empty($well['tanggal_mulai'])) {
                $dayIndex = (int)floor((strtotime($tanggal) - strtotime($well['tanggal_mulai'])) / 86400) + 1;
                if ($dayIndex > $targetDays) {
                    $isOverScheduleYearly = true;
                    $yearlyOverdueDays = $dayIndex - $targetDays;
                }
            }

            // KETENTUAN SIMOR: Jam Yearly MTC bersifat NETRAL (non-billable, bukan UNPAID).
            // Lewat jadwal TIDAK dialihkan ke pos UNPAID — jam operasi tetap di pos aslinya,
            // MTC hanya menyerap kuota 24 jam harian. Over-schedule sekadar penanda catatan.

        }

        // Shutdown
        $dtShutdown = $toDec($this->request->getPost('dt_shutdown'));

        // Proses Rincian 3rd Party (Bisa Tanpa Perusahaan [id=0] maupun Pilih Perusahaan [id>0])
        $tpCompanies = $this->request->getPost('tp_company') ?? [];
        $tpHours     = $this->request->getPost('tp_hours') ?? [];
        $tpJam       = [];
        $sumTpHours  = 0.0;

        if (is_array($tpCompanies) && is_array($tpHours)) {
            foreach ($tpCompanies as $idx => $compId) {
                $hrs = $toDec($tpHours[$idx] ?? 0);
                if ($hrs > 0) {
                    $cKey = (int)$compId; // 0 = Tanpa Perusahaan (NULL), >0 = ID Perusahaan
                    $tpJam[$cKey] = ($tpJam[$cKey] ?? 0.0) + $hrs;
                    $sumTpHours += $hrs;
                }
            }
        }

        // Jika ada rincian baris 3rd party, sinkronkan dt3rdParty dengan total rinciannya
        if ($sumTpHours > 0) {
            $dt3rdParty = $sumTpHours;
        } elseif ($dt3rdParty > 0 && empty($tpJam)) {
            // Jika diisi langsung angka total tanpa rincian baris, catat sebagai Tanpa Perusahaan (key 0)
            $tpJam[0] = $dt3rdParty;
        }

        $totalDt  = $dtRain + $dtDryRoad + $dtDryPad + $dtPhrOp + $dtTrans + $dtCePe + $dt3rdParty + $dtDaylight + $dtPhrWell + $dtFoam + $dtRig + $dtTool + $dtShutdown;
        $totalHrs = $miruJam + $opsJam + $totalDt + $yearlyJam;

        $db = \Config\Database::connect('default');

        // Cek apakah ada sumur lain (Lokasi A) pada rig & tanggal yang sama (Transisi Pindah Sumur di Hari yang Sama)
        $otherWellsRow = $db->table('daily_report_log drl')
            ->select('SUM(drl.total_hrs) as other_hrs, GROUP_CONCAT(CONCAT("Well #", dr.no_well, " (", drl.total_hrs, "j)") SEPARATOR ", ") as info_wells')
            ->join('daily_report dr', 'dr.id = drl.daily_report_id')
            ->where('dr.rig_id', $rigId)
            ->where('drl.tanggal', $tanggal)
            ->where('drl.daily_report_id !=', $repId)
            ->get()->getRowArray();

        $otherWellsHrs = (float)($otherWellsRow['other_hrs'] ?? 0.0);

        if ($totalHrs > 24.001) {
            return $fail('Gagal menyimpan: Total jam harian (' . number_format($totalHrs, 2) . ' Jam) tidak boleh melebihi 24.00 Jam!');
        }

        if (($otherWellsHrs + $totalHrs) > 24.001) {
            $sisaMaks = max(0, 24.0 - $otherWellsHrs);
            $fmtTgl   = date('d/m/Y', strtotime($tanggal));
            return $fail("Gagal menyimpan: Pada tanggal {$fmtTgl} sudah tercatat {$otherWellsRow['info_wells']}. Sisa waktu maksimal untuk Sumur #{$well['no_well']} di tanggal ini adalah " . number_format($sisaMaks, 2) . " Jam (Total gabungan hari ini tidak boleh lewat 24.00 Jam)!");
        }

        $remarkNpt    = trim((string)$this->request->getPost('remark_npt'));
        $remarkUnpaid = trim((string)$this->request->getPost('remark_unpaid'));

        // Format otomatis standar Besmindo (Contoh: "0,5 HR SWA Heavy Rain + Thunder. 5,5 HR WO Dry Road.")
        $fmtHr = static function (float $val): string {
            $rounded = round($val, 2);
            return str_replace('.', ',', (string)$rounded);
        };

        $autoNptParts = [];
        $autoUnpaidParts = [];

        if ($dtRain > 0)     $autoNptParts[] = $fmtHr($dtRain) . ' HR SWA Heavy Rain + Thunder.';
        if ($dtDryRoad > 0)  $autoNptParts[] = $fmtHr($dtDryRoad) . ' HR WO Dry Road.';
        if ($dtDryPad > 0)   $autoNptParts[] = $fmtHr($dtDryPad) . ' HR WO Dry Well Pad.';
        if ($dtPhrOp > 0)    $autoNptParts[] = $fmtHr($dtPhrOp) . ' HR WO PHR Operator.';
        if ($dtTrans > 0)    $autoNptParts[] = $fmtHr($dtTrans) . ' HR WO Trans Sharing.';
        if ($dtCePe > 0)     $autoNptParts[] = $fmtHr($dtCePe) . ' HR WO CE/PE.';

        if ($dt3rdParty > 0) {
            if (!empty($tpJam)) {
                $tpRowsDb = $db->table('third_parties')->get()->getResultArray();
                $tpNameMap = [];
                foreach ($tpRowsDb as $tr) {
                    $tpNameMap[(int)$tr['id']] = $tr['nama'];
                }
                foreach ($tpJam as $tpIdKey => $hrsVal) {
                    if ($hrsVal > 0) {
                        $tpName = $tpNameMap[(int)$tpIdKey] ?? '';
                        if ($tpName !== '') {
                            $autoNptParts[] = $fmtHr((float)$hrsVal) . " HR WO 3rd Party ({$tpName}).";
                        } else {
                            $autoNptParts[] = $fmtHr((float)$hrsVal) . ' HR WO 3rd Party.';
                        }
                    }
                }
            } else {
                $autoNptParts[] = $fmtHr($dt3rdParty) . ' HR WO 3rd Party.';
            }
        }

        if ($dtDaylight > 0) $autoNptParts[] = $fmtHr($dtDaylight) . ' HR WO Daylight.';
        if ($dtPhrWell > 0)  $autoNptParts[] = $fmtHr($dtPhrWell) . ' HR WO PHR Well & Accessories.';
        if ($dtFoam > 0)     $autoNptParts[] = $fmtHr($dtFoam) . ' HR WO Foam Unit.';
        if ($dtShutdown > 0) $autoNptParts[] = $fmtHr($dtShutdown) . ' HR SWA Shut Down.';

        if ($dtRig > 0) {
            $p = $fmtHr($dtRig) . ' HR Repair Rig.';
            $autoNptParts[] = $p;
            $autoUnpaidParts[] = $p;
        }
        if ($dtTool > 0) {
            $p = $fmtHr($dtTool) . ' HR WO BMS Tool.';
            $autoNptParts[] = $p;
            $autoUnpaidParts[] = $p;
        }
        if ($yearlyJam > 0) {
            $autoNptParts[] = $fmtHr($yearlyJam) . ' HR Yearly Maintenance (MTC).';
        }

        $autoNptStr    = implode(' ', $autoNptParts);
        $autoUnpaidStr = implode(' ', $autoUnpaidParts);

        // 1. Jika user mengisi/mengubah Remark Unpaid secara manual (bukan template otomatis),
        //    sedangkan Remark NPT masih berisi template otomatis, sinkronkan ke Remark NPT
        if ($remarkUnpaid !== '' && $remarkUnpaid !== $autoUnpaidStr && ($remarkNpt === '' || $remarkNpt === $autoNptStr)) {
            if ($autoUnpaidStr !== '' && $remarkNpt !== '' && strpos($remarkNpt, $autoUnpaidStr) !== false) {
                $remarkNpt = str_replace($autoUnpaidStr, $remarkUnpaid, $remarkNpt);
            } else {
                $remarkNpt = $remarkUnpaid;
            }
        }

        // 2. Jika user mengisi/mengubah Remark NPT secara manual (bukan template otomatis),
        //    jangan biarkan Remark Unpaid tetap menyimpan template otomatis ("1 HR Repair Rig.")
        if ($remarkNpt !== '' && $remarkNpt !== $autoNptStr && ($remarkUnpaid === '' || $remarkUnpaid === $autoUnpaidStr)) {
            $remarkUnpaid = ($dtRig > 0 || $dtTool > 0) ? $remarkNpt : '';
        }

        // 3. Hanya isi dengan template otomatis JIKA kolom remark benar-benar dikosongkan oleh user
        if ($remarkNpt === '' && $autoNptStr !== '') {
            $remarkNpt = $autoNptStr;
        }
        if ($remarkUnpaid === '' && $autoUnpaidStr !== '') {
            $remarkUnpaid = $autoUnpaidStr;
        } elseif ($dtRig <= 0 && $dtTool <= 0 && $remarkUnpaid === $autoUnpaidStr) {
            $remarkUnpaid = '';
        }

        if (!empty($isOverScheduleYearly)) {
            $targetDays = (int)($well['target_hari_yearly'] ?? 0);
            $overNote = "Over-Schedule Yearly Maintenance (+{$yearlyOverdueDays} Hari lewat alokasi " . ($targetDays > 0 ? "{$targetDays} Hari" : "jadwal") . ") - Jam MTC non-billable.";
            if (empty($remarkNpt)) {
                $remarkNpt = $overNote;
            } elseif (!str_contains($remarkNpt, 'Over-Schedule Yearly')) {
                $remarkNpt = $overNote . ' ' . $remarkNpt;
            }
        }

        $logData = [
            'daily_report_id' => $repId,
            'tanggal'         => $tanggal,
            'jarak'           => $jarak,
            'miru_jam'        => $miruJam,
            'ops_jam'         => $opsJam,
            'dt_rain'         => $dtRain,
            'dt_dry_road'     => $dtDryRoad,
            'dt_dry_pad'      => $dtDryPad,
            'dt_phr_op'       => $dtPhrOp,
            'dt_trans'        => $dtTrans,
            'dt_ce_pe'        => $dtCePe,
            'dt_3rd_party'    => $dt3rdParty,
            'dt_daylight'     => $dtDaylight,
            'dt_phr_well'     => $dtPhrWell,
            'dt_foam'         => $dtFoam,
            'dt_rig'          => $dtRig,
            'dt_tool'         => $dtTool,
            'dt_shutdown'     => $dtShutdown,
            'yearly_jam'      => $yearlyJam,
            'total_dt'        => $totalDt,
            'total_hrs'       => $totalHrs,
            'remark_npt'      => $remarkNpt,
            'remark_unpaid'   => $remarkUnpaid,
            'tp_jam'          => $tpJam, // Untuk rincian 3rd party
        ];

        $dbData = $logData;
        unset($dbData['tp_jam']);

        // PENTING: Cari apakah sudah ada log pada tanggal ini KHUSUS UNTUK SUMUR INI ($repId)
        // Agar jika Lokasi A & Lokasi B dikerjakan di tanggal yang sama (misal tgl 1), Lokasi B TIDAK menimpa Lokasi A!
        $existing = $db->table('daily_report_log')
            ->where('daily_report_id', $repId)
            ->where('tanggal', $tanggal)
            ->get()->getRowArray();

        // Lampiran bersifat OPSIONAL: log tetap bisa disimpan tanpa file laporan.
        // Jika file dipilih, file terikat pada baris log (daily_report_log.id) milik
        // tanggal yang sedang diisi — sehingga laporan tidak tertukar antar tanggal.
        $fileReport      = $this->request->getFile('file_report');
        $hasNewFile      = ($fileReport && $fileReport->isValid() && !$fileReport->hasMoved());

        $savedFileName = $existing['file_report'] ?? null;
        $savedOrigName = $existing['file_report_name'] ?? null;
        $savedFileSize = $existing['file_report_size'] ?? null;

        if ($hasNewFile) {
            $allowedExts = ['pdf', 'xls', 'xlsx', 'doc', 'docx', 'jpg', 'jpeg', 'png'];
            $ext = strtolower($fileReport->getClientExtension());
            if (!in_array($ext, $allowedExts, true)) {
                return $fail('Format file tidak didukung. Harap unggah file dokumen atau gambar (PDF, XLS, XLSX, DOC, DOCX, JPG, PNG).');
            }
            if ($fileReport->getSize() > 20 * 1024 * 1024) {
                return $fail('Ukuran file terlalu besar. Maksimal ukuran file laporan adalah 20MB.');
            }

            $uploadDir = WRITEPATH . 'uploads/report_well';
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }
            // Hapus file fisik lama jika ada penggantian berkas
            if (!empty($existing['file_report']) && file_exists($uploadDir . DIRECTORY_SEPARATOR . $existing['file_report'])) {
                @unlink($uploadDir . DIRECTORY_SEPARATOR . $existing['file_report']);
            }

            $savedFileName = $fileReport->getRandomName();
            $fileReport->move($uploadDir, $savedFileName);
            $savedOrigName = $fileReport->getClientName();
            $savedFileSize = $fileReport->getSize();
        }

        $dbData['file_report']      = $savedFileName;
        $dbData['file_report_name'] = $savedOrigName;
        $dbData['file_report_size'] = $savedFileSize;

        if ($existing) {
            $db->table('daily_report_log')->where('id', $existing['id'])->update($dbData);
        } else {
            $db->table('daily_report_log')->insert($dbData);
        }

        // Sinkronkan file ke parent daily_report jika parent belum memiliki file
        if (!empty($savedFileName) && empty($well['file_report'])) {
            $this->dailyReportModel->update($repId, [
                'file_report'      => $savedFileName,
                'file_report_name' => $savedOrigName,
                'file_report_size' => $savedFileSize,
            ]);
        }

        // 1. REKALKULASI TOTAL SUMUR DI daily_report
        $this->recalcParentWell($repId);

        // Log harian hanya memperbarui status ringan; JOB COMPLETED hanya lewat completeJob().
        $postedStatus     = strtoupper(trim((string)$this->request->getPost('status_job')));
        $afterSaveAction  = (string)$this->request->getPost('after_save_action');
        if (in_array($postedStatus, ['JOB PROGRESS', 'JOB SUSPEND', 'YEARLY MAINTENANCE'], true)) {
            $upData = ['status_job' => $postedStatus];
            if ($postedStatus === 'YEARLY MAINTENANCE') {
                $upData['lokasi_id'] = 1333; // YARD BMS
                $upData['job_well']  = 'Yearly Maintenance';
            }
            $this->dailyReportModel->update($repId, $upData);
        }

        // Update remark pada header sumur jika diisi
        if (!empty($remarkUnpaid)) {
            $db->table('daily_report')->where('id', $repId)->update(['remark_unpaid' => $remarkUnpaid]);
        }
        if (!empty($remarkNpt)) {
            $db->table('daily_report')->where('id', $repId)->update(['remark' => $remarkNpt]);
        }

        // 2. AUTO-SYNC KE NPT HARIAN (Gabungkan semua log sumur pada tanggal & rig yang sama)
        $this->syncRigDateToNpt($rigId, $tanggal, $tpJam);

        // 3. AUTO-SYNC KE MONTHLY SUMMARY
        $summaryModel = new MonthlySummaryModel();
        $summaryModel->hitungDanSimpan($rigId, $bulan, $tahun);

        // Catat jejak audit aktivitas
        $rig = $this->rigModel->find($rigId);
        $rigKode = $rig['kode'] ?? "Rig #{$rigId}";
        $activityText = "Mencatat log operasi harian tanggal {$tanggal} pada {$rigKode} Sumur #{$well['no_well']} (MIRU: {$miruJam}j, OPS: {$opsJam}j, Total DT: {$totalDt}j, Total: {$totalHrs}j).";
        ActivityLogModel::record(
            'DAILY_REPORT',
            'SIMPAN_LOG_HARIAN',
            $activityText,
            $rigId
        );

        if ($afterSaveAction === 'open_new_well') {
            return redirect()->to(base_url("daily-report/tambah/{$rigId}/{$bulan}/{$tahun}"))
                ->with('success', "Log tanggal " . date('d/m/Y', strtotime($tanggal)) . " ({$totalHrs} Jam) berhasil disimpan. Silakan daftarkan Well Job baru bila pekerjaan sudah berganti sumur.");
        }

        if ($afterSaveAction === 'next_day') {
            $nextDate = date('Y-m-d', strtotime($tanggal . ' +1 day'));
            $maxDaysInMonth = cal_days_in_month(CAL_GREGORIAN, $bulan, $tahun);
            $maxPeriod = sprintf('%04d-%02d-%02d', $tahun, $bulan, $maxDaysInMonth);

            if ($nextDate <= $maxPeriod) {
                if (empty($wellEnd) || $nextDate > $wellEnd) {
                    $this->dailyReportModel->update($repId, [
                        'tanggal_selesai' => $nextDate,
                    ]);
                    $this->recalcParentWell($repId);
                }
                return redirect()->to(base_url("daily-report/log-harian/{$rigId}/{$bulan}/{$tahun}?well_id={$repId}&tanggal={$nextDate}"))
                    ->with('success', "Log tanggal " . date('d/m/Y', strtotime($tanggal)) . " ({$totalHrs} Jam) berhasil disimpan beserta file lampiran! Silakan lanjutkan mengisi log untuk tanggal " . date('d/m/Y', strtotime($nextDate)) . ".");
            }
        }

        $extraSuccessNote = !empty($isOverScheduleYearly)
            ? " ⓘ Catatan: Tanggal " . date('d/m/Y', strtotime($tanggal)) . " melewati alokasi kuota Yearly Maintenance ({$yearlyOverdueDays} hari). Jam MTC tetap non-billable dan tidak dihitung sebagai UNPAID."
            : "";
        $successMsg = "Log tanggal " . date('d/m/Y', strtotime($tanggal)) . " untuk Sumur #{$well['no_well']} ({$totalHrs} Jam) berhasil disimpan!" . $extraSuccessNote;

        // ─── Alur AJAX: sukses → JSON (modal upload laporan muncul otomatis di klien) ───
        if ($isAjax) {
            $db2 = \Config\Database::connect('default');
            $savedLog = $db2->table('daily_report_log')
                ->where('daily_report_id', $repId)
                ->where('tanggal', $tanggal)
                ->get()->getRowArray();

            return service('response')->setJSON([
                'status'             => 'success',
                'message'            => $successMsg,
                'daily_report_id'    => $repId,
                'tanggal'            => $tanggal,
                'no_well'            => $well['no_well'],
                'log_id'             => $savedLog['id'] ?? null,
                'has_file'           => !empty($savedLog['file_report']),
                'file_report_name'   => $savedLog['file_report_name'] ?? null,
                'file_report_size'   => isset($savedLog['file_report_size']) ? (int)$savedLog['file_report_size'] : null,
                'well_completed'     => (!empty($wellEnd) && $tanggal >= $wellEnd),
                'over_schedule'      => !empty($isOverScheduleYearly),
                'csrf_hash'          => (PHP_SAPI !== 'cli') ? csrf_hash() : 'cli_test_hash',
            ]);
        }

        $queryExtra = '';
        if (!empty($wellEnd) && $tanggal >= $wellEnd) {
            $queryExtra = '&well_completed_prompt=1';
        }

        return redirect()->to(base_url("daily-report/log-harian/{$rigId}/{$bulan}/{$tahun}?well_id={$repId}{$queryExtra}"))
            ->with('success', $successMsg);
    }

    /**
     * Helper: Gabungkan seluruh daily_report_log pada ($rigId, $tanggal) lintas sumur lalu sinkronkan ke npt_harian
     */
    private function syncRigDateToNpt(int $rigId, string $tanggal, array $latestTpJam = []): void
    {
        $db = \Config\Database::connect('default');
        $rowsOnDate = $db->table('daily_report_log drl')
            ->select('drl.*')
            ->join('daily_report dr', 'dr.id = drl.daily_report_id')
            ->where('dr.rig_id', $rigId)
            ->where('drl.tanggal', $tanggal)
            ->get()->getResultArray();

        $aggLog = [
            'tanggal'       => $tanggal,
            'dt_rain'       => 0.0,
            'dt_dry_road'   => 0.0,
            'dt_dry_pad'    => 0.0,
            'dt_phr_op'     => 0.0,
            'dt_trans'      => 0.0,
            'dt_ce_pe'      => 0.0,
            'dt_3rd_party'  => 0.0,
            'dt_daylight'   => 0.0,
            'dt_phr_well'   => 0.0,
            'dt_foam'       => 0.0,
            'dt_rig'        => 0.0,
            'dt_tool'       => 0.0,
            'dt_shutdown'   => 0.0,
            'yearly_jam'    => 0.0,
            'remark_npt'    => null,
            'remark_unpaid' => null,
            'tp_jam'        => $latestTpJam,
        ];

        $remarksNpt = [];
        $remarksUnpaid = [];
        foreach ($rowsOnDate as $r) {
            $aggLog['dt_rain']      += (float)$r['dt_rain'];
            $aggLog['dt_dry_road']  += (float)$r['dt_dry_road'];
            $aggLog['dt_dry_pad']   += (float)$r['dt_dry_pad'];
            $aggLog['dt_phr_op']    += (float)$r['dt_phr_op'];
            $aggLog['dt_trans']     += (float)$r['dt_trans'];
            $aggLog['dt_ce_pe']     += (float)$r['dt_ce_pe'];
            $aggLog['dt_3rd_party'] += (float)$r['dt_3rd_party'];
            $aggLog['dt_daylight']  += (float)$r['dt_daylight'];
            $aggLog['dt_phr_well']  += (float)$r['dt_phr_well'];
            $aggLog['dt_foam']      += (float)$r['dt_foam'];
            $aggLog['dt_rig']       += (float)$r['dt_rig'];
            $aggLog['dt_tool']      += (float)$r['dt_tool'];
            $aggLog['dt_shutdown']  += (float)$r['dt_shutdown'];
            $aggLog['yearly_jam']   += (float)($r['yearly_jam'] ?? 0);
            if (!empty($r['remark_npt'])) {
                $remarksNpt[] = $r['remark_npt'];
            }
            if (!empty($r['remark_unpaid'])) {
                $remarksUnpaid[] = $r['remark_unpaid'];
            }
        }

        if (!empty($remarksNpt)) {
            $aggLog['remark_npt'] = implode(' | ', array_unique($remarksNpt));
        }
        if (!empty($remarksUnpaid)) {
            $aggLog['remark_unpaid'] = implode(' | ', array_unique($remarksUnpaid));
        }

        $this->nptModel->syncFromDailyLog($rigId, $aggLog);
    }

    /**
     * Helper: Hitung ulang subtotal jam di tabel parent daily_report & daily_report_dt berdasarkan semua daily_report_log miliknya
     */
    private function recalcParentWell(int $wellId): void
    {
        $db = \Config\Database::connect('default');
        $allLogs = $db->table('daily_report_log')
            ->where('daily_report_id', $wellId)
            ->orderBy('tanggal', 'ASC')
            ->get()->getResultArray();

        // Tidak ada log = tidak ada sumber kebenaran. Jangan sentuh apa pun;
        // recalc berbasis log hanya akan menghasilkan nol dan menghapus data lama.
        if (empty($allLogs)) {
            return;
        }

        $sumMiru = 0.0;
        $sumOps  = 0.0;
        $sumDt   = 0.0;
        $sumYearly = 0.0;
        $maxJarak = 0.0;

        // Akumulasi per kategori_id untuk daily_report_dt
        $katSums = [
            1  => 0.0, // Repair Rig (UNPAID)
            2  => 0.0, // Tool / Personnel (UNPAID)
            3  => 0.0, // Rain
            4  => 0.0, // Dry Road
            5  => 0.0, // Dry Pad
            6  => 0.0, // Daylight
            8  => 0.0, // PHR Well
            10 => 0.0, // 3rd Party
            11 => 0.0, // Trans Sharing
            12 => 0.0, // Foam
            13 => 0.0, // PHR Operator
            14 => 0.0, // CE/PE
            15 => 0.0, // Shutdown
        ];

        $firstDate = null;
        foreach ($allLogs as $al) {
            if ($firstDate === null && !empty($al['tanggal'])) {
                $firstDate = $al['tanggal'];
            }
            $sumMiru  += (float)$al['miru_jam'];
            $sumOps   += (float)$al['ops_jam'];
            $sumDt    += (float)$al['total_dt'];
            $sumYearly += (float)($al['yearly_jam'] ?? 0);
            if ((float)$al['jarak'] > $maxJarak) {
                $maxJarak = (float)$al['jarak'];
            }

            $katSums[1]  += (float)($al['dt_rig'] ?? 0);
            $katSums[2]  += (float)($al['dt_tool'] ?? 0);
            $katSums[3]  += (float)($al['dt_rain'] ?? 0);
            $katSums[4]  += (float)($al['dt_dry_road'] ?? 0);
            $katSums[5]  += (float)($al['dt_dry_pad'] ?? 0);
            $katSums[6]  += (float)($al['dt_daylight'] ?? 0);
            $katSums[8]  += (float)($al['dt_phr_well'] ?? 0);
            $katSums[10] += (float)($al['dt_3rd_party'] ?? 0);
            $katSums[11] += (float)($al['dt_trans'] ?? 0);
            $katSums[12] += (float)($al['dt_foam'] ?? 0);
            $katSums[13] += (float)($al['dt_phr_op'] ?? 0);
            $katSums[14] += (float)($al['dt_ce_pe'] ?? 0);
            $katSums[15] += (float)($al['dt_shutdown'] ?? 0);
        }

        $updateParent = [
            'miru_jam'   => $sumMiru,
            'ops_jam'    => $sumOps,
            'total_dt'   => $sumDt,
            'yearly_jam' => $sumYearly,
            // MTC tidak masuk total_jam: Kuota 24 jam dipakai, tetapi non-billable,
            // sehingga target/revenue/RAU tetap bersih dari jam MTC.
            'total_jam'  => $sumMiru + $sumOps + $sumDt,
        ];
        if ($maxJarak > 0) {
            $updateParent['jarak'] = $maxJarak;
        }

        $db->table('daily_report')->where('id', $wellId)->update($updateParent);

        // Sinkronkan rincian daily_report_dt agar SBWC & UNPAID muncul akurat di tabel /daily-report.
        // NON-DESTRUKTIF: baris lama hanya di-update nilainya. Baris dengan jam 0 dihapus
        // (nol tidak informatif), baris yang tidak bisa dihitung ulang TIDAK disentuh.
        $existing = $db->table('daily_report_dt')
            ->where('daily_report_id', $wellId)
            ->get()->getResultArray();
        $byKat = [];
        foreach ($existing as $ex) {
            $byKat[(int)$ex['kategori_id']][] = $ex;
        }

        $tglRef = $firstDate ?: date('Y-m-d');
        foreach ($katSums as $kId => $jamTotal) {
            $kId = (int)$kId;
            $rows = $byKat[$kId] ?? [];

            if ($jamTotal <= 0) {
                // Nol: hapus baris nol yang ada, biarkan baris lain apa adanya.
                if ($rows) {
                    $db->table('daily_report_dt')
                        ->where('daily_report_id', $wellId)
                        ->where('kategori_id', $kId)
                        ->where('jam', 0)
                        ->delete();
                }
                continue;
            }

            if (!$rows) {
                // Belum ada baris untuk kategori ini → insert baru.
                $db->table('daily_report_dt')->insert([
                    'daily_report_id' => $wellId,
                    'tanggal'         => $tglRef,
                    'kategori_id'     => $kId,
                    'jam'             => $jamTotal,
                ]);
                continue;
            }

            // Sudah ada → update baris pertama, sisanya biarkan (hindari duplikasi).
            $db->table('daily_report_dt')
                ->where('id', (int)$rows[0]['id'])
                ->update(['jam' => $jamTotal]);
        }
    }

    /**
     * HAPUS LOG HARIAN TERTENTU
     * Menghapus log, mengkalkulasi ulang subtotal sumur, me-reset sync NPT tanggal terkait, dan update monthly summary
     */
    public function hapusLog(int $id)
    {
        $db = \Config\Database::connect('default');
        $log = $db->table('daily_report_log drl')
            ->select('drl.*, dr.rig_id, dr.bulan, dr.tahun')
            ->join('daily_report dr', 'dr.id = drl.daily_report_id')
            ->where('drl.id', $id)
            ->get()->getRowArray();

        if (!$log) {
            return redirect()->back()->with('error', 'Catatan log tidak ditemukan.');
        }

        $rigId   = (int)$log['rig_id'];
        $bulan   = (int)$log['bulan'];
        $tahun   = (int)$log['tahun'];
        $wellId  = (int)$log['daily_report_id'];
        $tanggal = $log['tanggal'];

        // 1. Hapus record log harian
        $db->table('daily_report_log')->where('id', $id)->delete();

        // 2. Rekalkulasi subtotal jam di sumur parent
        $this->recalcParentWell($wellId);

        // 3. Sinkronkan ulang NPT Harian untuk tanggal ini dari sisa sumur lain (jika ada) atau reset ke 0
        $this->syncRigDateToNpt($rigId, $tanggal);

        $remainingLogs = $db->table('daily_report_log drl')
            ->join('daily_report dr', 'dr.id = drl.daily_report_id')
            ->where('dr.rig_id', $rigId)
            ->where('drl.tanggal', $tanggal)
            ->countAllResults();
        if ($remainingLogs === 0) {
            $db->table('npt_harian')->where('rig_id', $rigId)->where('tanggal', $tanggal)->delete();
        }

        // 4. Rekalkulasi Monthly Summary
        $summaryModel = new MonthlySummaryModel();
        $summaryModel->hitungDanSimpan($rigId, $bulan, $tahun);


        // 5. Catat jejak audit aktivitas
        $rig = $this->rigModel->find($rigId);
        $rigKode = $rig['kode'] ?? "Rig #{$rigId}";
        ActivityLogModel::record(
            'DAILY_REPORT',
            'HAPUS_LOG_HARIAN',
            "Menghapus log operasi harian tanggal {$tanggal} pada {$rigKode}.",
            $rigId
        );

        return redirect()->to(base_url("daily-report/log-harian/{$rigId}/{$bulan}/{$tahun}?well_id={$wellId}"))
            ->with('success', "Log tanggal {$tanggal} berhasil dihapus. Subtotal sumur & NPT telah disinkronkan kembali.");
    }

    public function simpanSumurCepat()
    {
        $rigId           = (int)$this->request->getPost('rig_id');
        $bulan           = (int)$this->request->getPost('bulan');
        $tahun           = (int)$this->request->getPost('tahun');
        $noWell          = (int)$this->request->getPost('no_well');
        $lokasiIdInput   = (int)$this->request->getPost('lokasi_id');
        $namaLokasiInput = (string)$this->request->getPost('nama_lokasi_input');
        $jarak           = (float)str_replace(',', '.', (string)$this->request->getPost('jarak'));
        $tglMulai        = $this->request->getPost('tanggal_mulai') ?: sprintf('%04d-%02d-01', $tahun, $bulan);
        $tglSelesai      = $this->request->getPost('tanggal_selesai') ?: $tglMulai;

        if ($tglSelesai < $tglMulai) {
            $tmp = $tglMulai;
            $tglMulai = $tglSelesai;
            $tglSelesai = $tmp;
        }

        $lokasiModel   = new \App\Models\LokasiModel();
        $finalLokasiId = $lokasiModel->findOrCreate($namaLokasiInput, $lokasiIdInput);

        if (!$rigId || !$bulan || !$tahun || !$noWell || $finalLokasiId <= 0) {
            return ($this->response ?? service('response'))->setJSON(['status' => 'error', 'message' => 'Silakan isi No. Well dan ketik/pilih Nama Lokasi Sumur!']);
        }

        $lokasi = $lokasiModel->find($finalLokasiId);

        $startDateTime = $this->resolveWellDateTime($tglMulai, (string)$this->request->getPost('jam_mulai'));
        if (!$startDateTime) {
            return ($this->response ?? service('response'))->setJSON([
                'status'    => 'error',
                'message'   => 'Tanggal dan jam mulai wajib valid.',
                'csrf_hash' => (PHP_SAPI !== 'cli') ? csrf_hash() : 'cli_test_hash',
            ]);
        }

        $db = \Config\Database::connect('default');
        
        $data = [
            'rig_id'          => $rigId,
            'lokasi_id'       => $finalLokasiId,
            'no_well'         => $noWell,
            'jarak'           => $jarak,
            'tanggal_mulai'   => $tglMulai,
            'tanggal_selesai' => $tglSelesai,
            'cost_center'     => trim((string)$this->request->getPost('cost_center')) ?: null,
            'start_datetime'  => $startDateTime,
            'end_datetime'    => null,
            'jam_mulai'       => date('H:i:s', strtotime($startDateTime)),
            'jam_selesai'     => null,
            'bulan'           => $bulan,
            'tahun'           => $tahun,
            'status_job'      => 'JOB PROGRESS',
            'created_at'      => date('Y-m-d H:i:s')
        ];
        
        try {
            $db->table('daily_report')->insert($data);
            $newId = (int)$db->insertID();

            // Sinkronisasi ke Monthly Summary & Activity Log
            $summaryModel = new MonthlySummaryModel();
            $summaryModel->hitungDanSimpan($rigId, $bulan, $tahun);

            $rig = $this->rigModel->find($rigId);
            $rigKode = $rig['kode'] ?? "Rig #{$rigId}";
            $namaLokFinal = $lokasi['nama_lokasi'] ?? strtoupper(trim($namaLokasiInput));
            ActivityLogModel::record(
                'DAILY_REPORT',
                'TAMBAH_SUMUR_CEPAT',
                "Mendaftarkan pekerjaan sumur No. {$noWell} ({$namaLokFinal}) pada {$rigKode} (Jadwal: {$tglMulai} s/d {$tglSelesai}).",
                $rigId
            );

            return ($this->response ?? service('response'))->setJSON([
                'status'          => 'success',
                'id'              => $newId,
                'lokasi_id'       => $finalLokasiId,
                'no_well'         => $noWell,
                'nama_lokasi'     => $namaLokFinal,
                'jarak'           => $jarak,
                'tanggal_mulai'   => $tglMulai,
                'tanggal_selesai' => $tglSelesai,
                'status_job'      => 'JOB PROGRESS',
                'csrf_hash'       => (PHP_SAPI !== 'cli') ? csrf_hash() : 'cli_test_hash',
            ]);
        } catch (\Exception $e) {
            return ($this->response ?? service('response'))->setJSON([
                'status'    => 'error',
                'message'   => $e->getMessage(),
                'csrf_hash' => (PHP_SAPI !== 'cli') ? csrf_hash() : 'cli_test_hash',
            ]);
        }
    }

    /**
     * SELESAIKAN SUMUR (Pengguna Menentukan Sendiri Tanggal Berakhir Ketika Inputan Selesai)
     */
    /** Complete Well Job dari halaman log harian: wajib tanggal + jam selesai, tidak boleh sebelum start. */
    public function completeJob(int $wellId)
    {
        $well = $this->dailyReportModel->find($wellId);
        if (!$well) {
            return redirect()->back()->with('error', 'Pekerjaan sumur tidak ditemukan.');
        }
        if (strtoupper((string)$well['status_job']) === 'JOB COMPLETED') {
            return redirect()->back()->with('error', 'Pekerjaan sumur ini sudah berstatus JOB COMPLETED.');
        }

        $endDateTime = $this->resolveWellDateTime(
            (string)$this->request->getPost('tanggal_selesai'),
            (string)$this->request->getPost('jam_selesai')
        );
        if (!$endDateTime) {
            return redirect()->back()->withInput()->with('error', 'Tanggal dan jam selesai wajib valid.');
        }

        $startDateTime = $well['start_datetime']
            ?? $this->resolveWellDateTime((string)($well['tanggal_mulai'] ?? ''), (string)($well['jam_mulai'] ?? ''));
        if ($startDateTime && $endDateTime < $startDateTime) {
            return redirect()->back()->withInput()->with('error', 'Waktu selesai tidak boleh lebih awal dari waktu mulai (' . date('d/m/Y H:i', strtotime($startDateTime)) . ').');
        }

        // Lampiran laporan opsional saat complete (ganti file lama bila ada).
        $fileFields = [];
        $fileReport = $this->request->getFile('file_report');
        if ($fileReport && $fileReport->isValid() && !$fileReport->hasMoved()) {
            $ext = strtolower($fileReport->getClientExtension());
            if (in_array($ext, ['pdf', 'xls', 'xlsx', 'doc', 'docx', 'jpg', 'jpeg', 'png'], true)) {
                $uploadDir = WRITEPATH . 'uploads/report_well';
                if (!is_dir($uploadDir)) {
                    mkdir($uploadDir, 0755, true);
                }
                if (!empty($well['file_report']) && file_exists($uploadDir . DIRECTORY_SEPARATOR . $well['file_report'])) {
                    @unlink($uploadDir . DIRECTORY_SEPARATOR . $well['file_report']);
                }
                $newName = $fileReport->getRandomName();
                $fileReport->move($uploadDir, $newName);
                $fileFields = [
                    'file_report'      => $newName,
                    'file_report_name' => $fileReport->getClientName(),
                    'file_report_size' => $fileReport->getSize(),
                ];
            }
        }

        if (!empty($well['is_report_required']) && empty($well['file_report']) && empty($fileFields)) {
            return redirect()->back()->with('error', 'Pekerjaan sumur tidak dapat diselesaikan: Dokumen Laporan Well diwajibkan sebelum status diselesaikan!');
        }

        $this->dailyReportModel->update($wellId, [
            'status_job'      => 'JOB COMPLETED',
            'end_datetime'    => $endDateTime,
            'tanggal_selesai' => date('Y-m-d', strtotime($endDateTime)),
            'jam_selesai'     => date('H:i:s', strtotime($endDateTime)),
        ] + $fileFields);

        $summaryModel = new MonthlySummaryModel();
        $summaryModel->hitungDanSimpan((int)$well['rig_id'], (int)$well['bulan'], (int)$well['tahun']);

        $rig = $this->rigModel->find($well['rig_id']);
        $rigKode = $rig['kode'] ?? "Rig #{$well['rig_id']}";
        $durasi = $startDateTime ? round((strtotime($endDateTime) - strtotime($startDateTime)) / 3600, 2) : null;
        ActivityLogModel::record(
            'DAILY_REPORT',
            'SELESAIKAN_SUMUR',
            "Menyelesaikan pekerjaan sumur No. {$well['no_well']} pada {$rigKode} (Selesai: " . date('d/m/Y H:i', strtotime($endDateTime))
                . ($durasi !== null ? ", Durasi aktual: {$durasi} jam" : '') . ').',
            (int)$well['rig_id']
        );

        $lokasi = $this->lokasiModel->find($well['lokasi_id'] ?? 0);
        $namaLokasi = $lokasi['nama_lokasi'] ?? ('Sumur #' . $well['no_well']);
        return redirect()->to(base_url("daily-report/log-harian/{$well['rig_id']}/{$well['bulan']}/{$well['tahun']}?well_id={$wellId}"))
            ->with('success', "Sumur #{$well['no_well']} ({$namaLokasi}) selesai pada " . date('d/m/Y H:i', strtotime($endDateTime))
                . ($durasi !== null ? " (durasi aktual {$durasi} jam)" : '') . '.');
    }

    private function getReportMeta(int $rigId, int $bulan, int $tahun): array
    {
        $db = \Config\Database::connect('default');
        $row = $db->table('monthly_summary')
            ->where('rig_id', $rigId)
            ->where('bulan', $bulan)
            ->where('tahun', $tahun)
            ->get()->getRowArray();

        $default = [
            'schedule_mtc' => 0.0,
            'notes'        => [],
        ];

        if (!$row || empty($row['remark'])) {
            return $default;
        }

        $decoded = json_decode((string)$row['remark'], true);
        if (is_array($decoded) && (isset($decoded['notes']) || isset($decoded['schedule_mtc']))) {
            return [
                'schedule_mtc' => (float)($decoded['schedule_mtc'] ?? 0.0),
                'notes'        => is_array($decoded['notes'] ?? null) ? array_values($decoded['notes']) : [],
            ];
        }

        $plain = trim((string)$row['remark']);
        if ($plain !== '') {
            $default['notes'][] = [
                'id'      => 'note_legacy_1',
                'lokasi'  => 'CATATAN LAPORAN',
                'tanggal' => sprintf('%02d/%04d', $bulan, $tahun),
                'isi'     => $plain,
                'waktu'   => '',
            ];
        }

        return $default;
    }

    private function saveReportMeta(int $rigId, int $bulan, int $tahun, array $meta): void
    {
        $summaryModel = new MonthlySummaryModel();
        $existing = $summaryModel->where('rig_id', $rigId)
            ->where('bulan', $bulan)
            ->where('tahun', $tahun)
            ->first();

        if (!$existing) {
            $summaryModel->hitungDanSimpan($rigId, $bulan, $tahun);
            $existing = $summaryModel->where('rig_id', $rigId)
                ->where('bulan', $bulan)
                ->where('tahun', $tahun)
                ->first();
        }

        $jsonStr = json_encode([
            'schedule_mtc' => (float)($meta['schedule_mtc'] ?? 0.0),
            'notes'        => array_values($meta['notes'] ?? []),
        ], JSON_UNESCAPED_UNICODE);

        if ($existing) {
            $summaryModel->update($existing['id'], ['remark' => $jsonStr]);
        }
    }

    public function simpanCatatan()
    {
        $rigId   = (int)$this->request->getPost('rig_id');
        $bulan   = (int)$this->request->getPost('bulan');
        $tahun   = (int)$this->request->getPost('tahun');

        if (!$rigId || !$bulan || !$tahun) {
            return redirect()->back()->with('error', 'Parameter periode laporan tidak valid.');
        }

        $meta = $this->getReportMeta($rigId, $bulan, $tahun);

        if ($this->request->getPost('schedule_mtc') !== null && $this->request->getPost('schedule_mtc') !== '') {
            $meta['schedule_mtc'] = max(0.0, (float)str_replace(',', '.', (string)$this->request->getPost('schedule_mtc')));
        }

        $lokasi  = trim((string)$this->request->getPost('note_lokasi'));
        $tanggal = trim((string)$this->request->getPost('note_tanggal'));
        $isi     = trim((string)$this->request->getPost('note_isi'));
        $waktu   = trim((string)$this->request->getPost('note_waktu'));
        $noteId  = trim((string)$this->request->getPost('note_id'));

        if ($isi !== '' || $lokasi !== '') {
            $newNote = [
                'id'      => $noteId !== '' ? $noteId : ('note_' . uniqid()),
                'lokasi'  => $lokasi !== '' ? $lokasi : 'CATATAN RIG',
                'tanggal' => $tanggal !== '' ? $tanggal : date('d-M'),
                'isi'     => $isi,
                'waktu'   => $waktu,
            ];

            $found = false;
            foreach ($meta['notes'] as $idx => $n) {
                if (($n['id'] ?? '') === $newNote['id']) {
                    $meta['notes'][$idx] = $newNote;
                    $found = true;
                    break;
                }
            }
            if (!$found) {
                $meta['notes'][] = $newNote;
            }
        }

        $this->saveReportMeta($rigId, $bulan, $tahun, $meta);

        return redirect()->to(base_url("daily-report/{$rigId}/{$bulan}/{$tahun}"))
            ->with('success', 'Catatan / Note Laporan & Schedule MTC berhasil disimpan.');
    }

    public function hapusCatatan()
    {
        $rigId  = (int)$this->request->getPost('rig_id');
        $bulan  = (int)$this->request->getPost('bulan');
        $tahun  = (int)$this->request->getPost('tahun');
        $noteId = trim((string)$this->request->getPost('note_id'));

        if ($rigId && $bulan && $tahun && $noteId !== '') {
            $meta = $this->getReportMeta($rigId, $bulan, $tahun);
            $meta['notes'] = array_values(array_filter($meta['notes'], static fn($n) => ($n['id'] ?? '') !== $noteId));
            $this->saveReportMeta($rigId, $bulan, $tahun, $meta);
        }

        return redirect()->to(base_url("daily-report/{$rigId}/{$bulan}/{$tahun}"))
            ->with('success', 'Catatan laporan berhasil dihapus.');
    }

    public function updateOdr()
    {
        $rigId = (int)$this->request->getPost('rig_id');
        $bulan = (int)$this->request->getPost('bulan') ?: (int)date('n');
        $tahun = (int)$this->request->getPost('tahun') ?: (int)date('Y');
        $rawOdr = (string)$this->request->getPost('odr');
        $cleanOdr = (int)preg_replace('/[^\d]/', '', $rawOdr);

        $rig = $this->rigModel->find($rigId);
        if (!$rig) {
            return redirect()->back()->with('error', 'Armada rig tidak ditemukan.');
        }

        if ($cleanOdr <= 0) {
            return redirect()->back()->with('error', 'Nilai tarif ODR harus berupa angka lebih dari 0.');
        }

        // Simpan ODR baru ke tabel rigs
        $this->rigModel->update($rigId, ['odr' => $cleanOdr]);

        // Rekalkulasi Monthly Summary seketika agar langsung sinkron
        $summaryModel = new MonthlySummaryModel();
        $summaryModel->hitungDanSimpan($rigId, $bulan, $tahun);

        return redirect()->to(base_url("daily-report/{$rigId}/{$bulan}/{$tahun}"))
            ->with('success', "Tarif ODR {$rig['kode']} berhasil diubah menjadi Rp " . number_format($cleanOdr, 0, ',', '.') . " dan otomatis disinkronkan ke seluruh ringkasan KPI!");
    }

    /**
     * Download / Buka Dokumen Laporan Well Job
     */
    public function downloadLampiran(int $id)
    {
        $report = $this->dailyReportModel->find($id);
        if (!$report || empty($report['file_report'])) {
            return redirect()->back()->with('error', 'Dokumen laporan tidak ditemukan.');
        }

        $filepath = WRITEPATH . 'uploads/report_well' . DIRECTORY_SEPARATOR . $report['file_report'];
        if (!file_exists($filepath)) {
            return redirect()->back()->with('error', 'File fisik laporan tidak ditemukan di server.');
        }

        $downloadName = !empty($report['file_report_name']) ? $report['file_report_name'] : $report['file_report'];
        return $this->response->download($filepath, null)->setFileName($downloadName);
    }

    /**
     * Hapus Lampiran Dokumen Laporan Well Job
     */
    public function hapusLampiran(int $id)
    {
        $report = $this->dailyReportModel->find($id);
        if (!$report) {
            return redirect()->back()->with('error', 'Pekerjaan sumur tidak ditemukan.');
        }

        if (!empty($report['file_report'])) {
            $filepath = WRITEPATH . 'uploads/report_well' . DIRECTORY_SEPARATOR . $report['file_report'];
            if (file_exists($filepath)) {
                @unlink($filepath);
            }
            $this->dailyReportModel->update($id, [
                'file_report'      => null,
                'file_report_name' => null,
                'file_report_size' => null,
            ]);

            ActivityLogModel::record(
                'DAILY_REPORT',
                'HAPUS_LAMPIRAN',
                "Menghapus lampiran dokumen laporan pada Well #{$report['no_well']}.",
                (int)$report['rig_id']
            );
        }

        return redirect()->back()->with('success', 'Lampiran dokumen laporan berhasil dihapus.');
    }

    /**
     * Buka / View Lampiran Dokumen Laporan Well Job di Tab Baru
     */
    public function viewLampiran(int $id)
    {
        $report = $this->dailyReportModel->find($id);
        if (!$report || empty($report['file_report'])) {
            return redirect()->back()->with('error', 'Dokumen laporan tidak ditemukan.');
        }

        $filepath = WRITEPATH . 'uploads/report_well' . DIRECTORY_SEPARATOR . $report['file_report'];
        if (!file_exists($filepath)) {
            return redirect()->back()->with('error', 'File fisik laporan tidak ditemukan di server.');
        }

        $mime = mime_content_type($filepath) ?: 'application/octet-stream';
        return $this->response
            ->setHeader('Content-Type', $mime)
            ->setHeader('Content-Disposition', 'inline; filename="' . basename($report['file_report_name'] ?: $report['file_report']) . '"')
            ->setBody(file_get_contents($filepath));
    }

    /**
     * Download Lampiran File Laporan Harian Spesifik per Log / Tanggal
     */
    public function downloadLampiranLog(int $logId)
    {
        $db = \Config\Database::connect('default');
        $log = $db->table('daily_report_log drl')
            ->select('drl.*, dr.no_well')
            ->join('daily_report dr', 'dr.id = drl.daily_report_id')
            ->where('drl.id', $logId)
            ->get()->getRowArray();

        if (!$log || empty($log['file_report'])) {
            return redirect()->back()->with('error', 'Dokumen laporan harian tidak ditemukan.');
        }

        $filepath = WRITEPATH . 'uploads/report_well' . DIRECTORY_SEPARATOR . $log['file_report'];
        if (!file_exists($filepath)) {
            return redirect()->back()->with('error', 'File fisik laporan tidak ditemukan di server.');
        }

        $downloadName = !empty($log['file_report_name']) ? $log['file_report_name'] : $log['file_report'];
        return $this->response->download($filepath, null)->setFileName($downloadName);
    }

    /**
     * View / Buka Lampiran File Laporan Harian di Tab Baru
     */
    public function viewLampiranLog(int $logId)
    {
        $db = \Config\Database::connect('default');
        $log = $db->table('daily_report_log')->where('id', $logId)->get()->getRowArray();
        if (!$log || empty($log['file_report'])) {
            return redirect()->back()->with('error', 'Dokumen laporan harian tidak ditemukan.');
        }

        $filepath = WRITEPATH . 'uploads/report_well' . DIRECTORY_SEPARATOR . $log['file_report'];
        if (!file_exists($filepath)) {
            return redirect()->back()->with('error', 'File fisik laporan tidak ditemukan di server.');
        }

        $mime = mime_content_type($filepath) ?: 'application/octet-stream';
        return $this->response
            ->setHeader('Content-Type', $mime)
            ->setHeader('Content-Disposition', 'inline; filename="' . basename($log['file_report_name'] ?: $log['file_report']) . '"')
            ->setBody(file_get_contents($filepath));
    }

    /**
     * Hapus Lampiran File Laporan Harian Spesifik per Tanggal
     */
    public function hapusLampiranLog(int $logId)
    {
        $db = \Config\Database::connect('default');
        $log = $db->table('daily_report_log drl')
            ->select('drl.*, dr.no_well, dr.rig_id')
            ->join('daily_report dr', 'dr.id = drl.daily_report_id')
            ->where('drl.id', $logId)
            ->get()->getRowArray();

        if (!$log) {
            return redirect()->back()->with('error', 'Catatan log harian tidak ditemukan.');
        }

        if (!empty($log['file_report'])) {
            $filepath = WRITEPATH . 'uploads/report_well' . DIRECTORY_SEPARATOR . $log['file_report'];
            if (file_exists($filepath)) {
                @unlink($filepath);
            }
            $db->table('daily_report_log')->where('id', $logId)->update([
                'file_report'      => null,
                'file_report_name' => null,
                'file_report_size' => null,
            ]);

            ActivityLogModel::record(
                'DAILY_REPORT',
                'HAPUS_LAMPIRAN_LOG',
                "Menghapus lampiran file laporan tanggal " . date('d/m/Y', strtotime($log['tanggal'])) . " pada Well #{$log['no_well']}.",
                (int)$log['rig_id']
            );
        }

        return redirect()->back()->with('success', 'File lampiran laporan untuk tanggal ' . date('d/m/Y', strtotime($log['tanggal'])) . ' berhasil dihapus.');
    }

    /**
     * UPLOAD LAMPIRAN UNTUK TANGGAL TERTENTU (fleksibel, tanpa syarat).
     * Bila baris log untuk (well, tanggal) belum ada, dibuatkan baris kosong agar
     * file punya rumah tanggal yang benar. Data log lain tidak disentuh.
     */
    public function uploadLampiranTanggal()
    {
        $wellId = (int)$this->request->getPost('daily_report_id');
        $tanggal = trim((string)$this->request->getPost('tanggal'));

        $jsonErr = static fn(string $msg, int $code = 422) => service('response')
            ->setStatusCode($code)->setJSON([
                'status'    => 'error',
                'message'   => $msg,
                'csrf_hash' => (PHP_SAPI !== 'cli') ? csrf_hash() : 'cli_test_hash',
            ]);

        if (!$wellId || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $tanggal)) {
            return $jsonErr('Sumur dan tanggal laporan wajib dipilih.');
        }

        $well = $this->dailyReportModel->find($wellId);
        if (!$well) {
            return $jsonErr('Pekerjaan sumur tidak ditemukan.', 404);
        }

        $file = $this->request->getFile('file_report');
        if (!$file || !$file->isValid() || $file->hasMoved()) {
            return $jsonErr('Berkas tidak diterima server. Silakan pilih ulang file laporan.');
        }

        $allowedExts = ['pdf', 'xls', 'xlsx', 'doc', 'docx', 'jpg', 'jpeg', 'png'];
        $ext = strtolower($file->getClientExtension());
        if (!in_array($ext, $allowedExts, true)) {
            return $jsonErr('Format file tidak didukung. Harap unggah file dokumen atau gambar (PDF, XLS, XLSX, DOC, DOCX, JPG, PNG).');
        }
        if ($file->getSize() > 20 * 1024 * 1024) {
            return $jsonErr('Ukuran file terlalu besar. Maksimal ukuran file laporan adalah 20MB.');
        }

        $db = \Config\Database::connect('default');
        $log = $db->table('daily_report_log')
            ->where('daily_report_id', $wellId)
            ->where('tanggal', $tanggal)
            ->get()->getRowArray();

        $uploadDir = WRITEPATH . 'uploads/report_well';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }
        if (!empty($log['file_report']) && file_exists($uploadDir . DIRECTORY_SEPARATOR . $log['file_report'])) {
            @unlink($uploadDir . DIRECTORY_SEPARATOR . $log['file_report']);
        }

        $savedFileName = $file->getRandomName();
        $file->move($uploadDir, $savedFileName);
        $fileFields = [
            'file_report'      => $savedFileName,
            'file_report_name' => $file->getClientName(),
            'file_report_size' => $file->getSize(),
        ];

        if ($log) {
            // Update baris log tanggal tsb — angka operasional TIDAK diubah.
            $db->table('daily_report_log')->where('id', $log['id'])->update($fileFields);
            $logId = (int)$log['id'];
        } else {
            // Belum ada log tanggal ini: buat baris kosong agar relasi tanggal benar.
            $db->table('daily_report_log')->insert($fileFields + [
                'daily_report_id' => $wellId,
                'tanggal'         => $tanggal,
            ]);
            $logId = (int)$db->insertID();
        }

        if (empty($well['file_report'])) {
            $this->dailyReportModel->update($wellId, $fileFields);
        }

        ActivityLogModel::record(
            'DAILY_REPORT',
            'UPLOAD_LAMPIRAN_LOG',
            'Mengunggah lampiran file laporan tanggal ' . date('d/m/Y', strtotime($tanggal))
                . " pada Well #{$well['no_well']} ({$file->getClientName()}).",
            (int)$well['rig_id']
        );

        return service('response')->setJSON([
            'status'           => 'success',
            'message'          => 'Laporan berhasil diupload',
            'log_id'           => $logId,
            'daily_report_id'  => $wellId,
            'tanggal'          => $tanggal,
            'file_report'      => $savedFileName,
            'file_report_name' => $file->getClientName(),
            'file_report_size' => $file->getSize(),
            'view_url'         => base_url('daily-report/view-lampiran-log/' . $logId),
            'download_url'     => base_url('daily-report/download-lampiran-log/' . $logId),
            'csrf_hash'        => (PHP_SAPI !== 'cli') ? csrf_hash() : 'cli_test_hash',
        ]);
    }

    /**
     * UPLOAD / GANTI LAMPIRAN LOG HARIAN VIA AJAX (modal upload otomatis pasca simpan).
     * Dipakai oleh modal di /daily-report/log-harian dengan progress bar XHR.
     */
    public function uploadLampiranLogAjax(int $logId)
    {
        $db = \Config\Database::connect('default');
        $log = $db->table('daily_report_log drl')
            ->select('drl.*, dr.no_well, dr.rig_id, dr.file_report as parent_file')
            ->join('daily_report dr', 'dr.id = drl.daily_report_id')
            ->where('drl.id', $logId)
            ->get()->getRowArray();

        $jsonErr = static function (string $msg) {
            return service('response')->setStatusCode(422)->setJSON([
                'status'    => 'error',
                'message'   => $msg,
                'csrf_hash' => (PHP_SAPI !== 'cli') ? csrf_hash() : 'cli_test_hash',
            ]);
        };

        if (!$log) {
            return $jsonErr('Catatan log harian tidak ditemukan. Muat ulang halaman lalu simpan ulang log.');
        }

        $file = $this->request->getFile('file_report');
        if (!$file || !$file->isValid() || $file->hasMoved()) {
            return $jsonErr('Berkas tidak diterima server. Silakan pilih ulang file laporan.');
        }

        $allowedExts = ['pdf', 'xls', 'xlsx', 'doc', 'docx', 'jpg', 'jpeg', 'png'];
        $ext = strtolower($file->getClientExtension());
        if (!in_array($ext, $allowedExts, true)) {
            return $jsonErr('Format file tidak didukung. Harap unggah file dokumen atau gambar (PDF, XLS, XLSX, DOC, DOCX, JPG, PNG).');
        }
        if ($file->getSize() > 20 * 1024 * 1024) {
            return $jsonErr('Ukuran file terlalu besar. Maksimal ukuran file laporan adalah 20MB.');
        }

        $uploadDir = WRITEPATH . 'uploads/report_well';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }
        // Ganti file fisik lama bila ada
        if (!empty($log['file_report']) && file_exists($uploadDir . DIRECTORY_SEPARATOR . $log['file_report'])) {
            @unlink($uploadDir . DIRECTORY_SEPARATOR . $log['file_report']);
        }

        $savedFileName = $file->getRandomName();
        $file->move($uploadDir, $savedFileName);

        $db->table('daily_report_log')->where('id', $logId)->update([
            'file_report'      => $savedFileName,
            'file_report_name' => $file->getClientName(),
            'file_report_size' => $file->getSize(),
        ]);

        // Sinkronkan ke parent bila parent belum ber-file (kaidah single source of truth)
        if (empty($log['parent_file'])) {
            $db->table('daily_report')->where('id', (int)$log['daily_report_id'])->update([
                'file_report'      => $savedFileName,
                'file_report_name' => $file->getClientName(),
                'file_report_size' => $file->getSize(),
            ]);
        }

        ActivityLogModel::record(
            'DAILY_REPORT',
            'UPLOAD_LAMPIRAN_LOG',
            'Mengunggah lampiran file laporan tanggal ' . date('d/m/Y', strtotime($log['tanggal'])) . " pada Well #{$log['no_well']} ({$file->getClientName()}).",
            (int)$log['rig_id']
        );

        return service('response')->setJSON([
            'status'           => 'success',
            'message'          => 'Laporan berhasil diupload',
            'log_id'           => $logId,
            'file_report_name' => $file->getClientName(),
            'file_report_size' => $file->getSize(),
            'view_url'         => base_url('daily-report/view-lampiran-log/' . $logId),
            'download_url'     => base_url('daily-report/download-lampiran-log/' . $logId),
            'csrf_hash'        => (PHP_SAPI !== 'cli') ? csrf_hash() : 'cli_test_hash',
        ]);
    }

    /**
     * TAMBAH HARI (+ Hari) PADA JADWAL WELL JOB AKTIF
     */
    public function tambahHari(int $wellId)
    {
        $well = $this->dailyReportModel->find($wellId);
        if (!$well) {
            return ($this->response ?? service('response'))->setJSON([
                'status'    => 'error',
                'message'   => 'Pekerjaan sumur tidak ditemukan.',
                'csrf_hash' => (PHP_SAPI !== 'cli') ? csrf_hash() : 'cli_test_hash',
            ]);
        }

        $bulan = (int)$well['bulan'];
        $tahun = (int)$well['tahun'];
        $maxDays = cal_days_in_month(CAL_GREGORIAN, $bulan, $tahun);
        $maxDatePeriod = sprintf('%04d-%02d-%02d', $tahun, $bulan, $maxDays);
        $minDatePeriod = sprintf('%04d-%02d-01', $tahun, $bulan);

        $currentStart = $well['tanggal_mulai'] ?: $minDatePeriod;
        $currentEnd   = $well['tanggal_selesai'] ?: $currentStart;

        $newEnd = date('Y-m-d', strtotime($currentEnd . ' +1 day'));

        if ($newEnd > $maxDatePeriod) {
            return ($this->response ?? service('response'))->setJSON([
                'status'    => 'error',
                'message'   => "Jadwal sudah mencapai batas akhir bulan (" . date('d/m/Y', strtotime($maxDatePeriod)) . "). Jika operasi berlanjut ke bulan depan, silakan daftarkan di periode bulan berikutnya.",
                'csrf_hash' => (PHP_SAPI !== 'cli') ? csrf_hash() : 'cli_test_hash',
            ]);
        }

        // Simpan tanggal selesai baru ke database.
        // Lampiran laporan TIDAK menjadi syarat: pengguna bebas menambah hari kerja
        // lalu mengunggah laporan tanggal mana pun kapan saja.
        $this->dailyReportModel->update($wellId, [
            'tanggal_selesai' => $newEnd,
        ]);

        $this->recalcParentWell($wellId);

        // Rekalkulasi Monthly Summary
        $summaryModel = new MonthlySummaryModel();
        $summaryModel->hitungDanSimpan((int)$well['rig_id'], $bulan, $tahun);

        $rig = $this->rigModel->find($well['rig_id']);
        $rigKode = $rig['kode'] ?? "Rig #{$well['rig_id']}";
        $totalDays = (int)round((strtotime($newEnd) - strtotime($currentStart)) / 86400) + 1;

        ActivityLogModel::record(
            'DAILY_REPORT',
            'TAMBAH_HARI_WELL',
            "Menambah 1 hari kerja pada Well #{$well['no_well']} ({$rigKode}). Jadwal selesai diperpanjang ke " . date('d/m/Y', strtotime($newEnd)) . " (Total: {$totalDays} Hari).",
            (int)$well['rig_id']
        );

        return ($this->response ?? service('response'))->setJSON([
            'status'          => 'success',
            'message'         => "Jadwal Well #{$well['no_well']} berhasil ditambah 1 hari hingga " . date('d/m/Y', strtotime($newEnd)) . " (Total {$totalDays} hari)!",
            'tanggal_mulai'   => $currentStart,
            'tanggal_selesai' => $newEnd,
            'added_date'      => $newEnd,
            'total_hari'      => $totalDays,
            'csrf_hash'       => (PHP_SAPI !== 'cli') ? csrf_hash() : 'cli_test_hash',
        ]);
    }

    /**
     * KURANG / HAPUS HARI (- Hari) PADA JADWAL WELL JOB AKTIF
     */
    public function kurangHari(int $wellId)
    {
        $well = $this->dailyReportModel->find($wellId);
        if (!$well) {
            return ($this->response ?? service('response'))->setJSON([
                'status'    => 'error',
                'message'   => 'Pekerjaan sumur tidak ditemukan.',
                'csrf_hash' => (PHP_SAPI !== 'cli') ? csrf_hash() : 'cli_test_hash',
            ]);
        }

        $bulan = (int)$well['bulan'];
        $tahun = (int)$well['tahun'];
        $minDatePeriod = sprintf('%04d-%02d-01', $tahun, $bulan);

        $currentStart = $well['tanggal_mulai'] ?: $minDatePeriod;
        $currentEnd   = $well['tanggal_selesai'] ?: $currentStart;

        if ($currentEnd <= $currentStart) {
            return ($this->response ?? service('response'))->setJSON([
                'status'    => 'error',
                'message'   => "Jadwal sumur sudah mencapai batas minimum (1 hari kerja: " . date('d/m/Y', strtotime($currentStart)) . "). Tidak dapat dikurangi lagi.",
                'csrf_hash' => (PHP_SAPI !== 'cli') ? csrf_hash() : 'cli_test_hash',
            ]);
        }

        $dateToRemove = $currentEnd;
        $newEnd = date('Y-m-d', strtotime($currentEnd . ' -1 day'));

        $db = \Config\Database::connect('default');

        // Cek apakah tanggal yang dihapus memiliki catatan log harian
        $existingLog = $db->table('daily_report_log')
            ->where('daily_report_id', $wellId)
            ->where('tanggal', $dateToRemove)
            ->get()->getRowArray();

        $deletedLogHours = 0;
        if ($existingLog) {
            $deletedLogHours = (float)($existingLog['total_hrs'] ?? ($existingLog['miru_jam'] + $existingLog['ops_jam'] + $existingLog['total_dt']));

            // Hapus rincian DT terkait pada tanggal tersebut
            $this->dailyReportDtModel
                ->where('daily_report_id', $wellId)
                ->where('tanggal', $dateToRemove)
                ->delete();

            // Hapus baris daily_report_log
            $db->table('daily_report_log')->where('id', $existingLog['id'])->delete();

            // Sinkronkan ulang NPT Harian untuk tanggal tersebut
            $this->syncRigDateToNpt((int)$well['rig_id'], $dateToRemove);
        }

        // Update tanggal selesai baru ke database
        $this->dailyReportModel->update($wellId, [
            'tanggal_selesai' => $newEnd,
        ]);

        $this->recalcParentWell($wellId);

        // Rekalkulasi Monthly Summary seketika agar sinkron 100%
        $summaryModel = new MonthlySummaryModel();
        $summaryModel->hitungDanSimpan((int)$well['rig_id'], $bulan, $tahun);

        $rig = $this->rigModel->find($well['rig_id']);
        $rigKode = $rig['kode'] ?? "Rig #{$well['rig_id']}";
        $totalDays = (int)round((strtotime($newEnd) - strtotime($currentStart)) / 86400) + 1;

        $logNotes = $deletedLogHours > 0 ? " (Catatan log {$deletedLogHours} jam pada {$dateToRemove} telah dihapus)" : "";
        ActivityLogModel::record(
            'DAILY_REPORT',
            'KURANG_HARI_WELL',
            "Mengurangi 1 hari kerja pada Well #{$well['no_well']} ({$rigKode}). Jadwal selesai disesuaikan ke " . date('d/m/Y', strtotime($newEnd)) . "{$logNotes}.",
            (int)$well['rig_id']
        );

        return ($this->response ?? service('response'))->setJSON([
            'status'          => 'success',
            'message'         => "Jadwal Well #{$well['no_well']} berhasil dikurangi 1 hari (Tanggal selesai sekarang: " . date('d/m/Y', strtotime($newEnd)) . ")" . ($deletedLogHours > 0 ? " serta {$deletedLogHours} jam log pada tanggal " . date('d/m/Y', strtotime($dateToRemove)) . " telah dibersihkan." : "."),
            'tanggal_mulai'   => $currentStart,
            'tanggal_selesai' => $newEnd,
            'removed_date'    => $dateToRemove,
            'had_log'         => ($deletedLogHours > 0),
            'deleted_hours'   => $deletedLogHours,
            'total_hari'      => $totalDays,
            'csrf_hash'       => (PHP_SAPI !== 'cli') ? csrf_hash() : 'cli_test_hash',
        ]);
    }
}
