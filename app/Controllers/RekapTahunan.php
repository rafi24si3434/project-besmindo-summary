<?php

namespace App\Controllers;

use App\Models\RigModel;
use App\Models\MonthlySummaryModel;
use App\Models\KontrakModel;
use App\Models\RauSettingModel;
use App\Models\ActivityLogModel;

class RekapTahunan extends BaseController
{
    protected $rigModel;
    protected $monthlySummaryModel;
    protected $kontrakModel;
    protected $rauSettingModel;

    public function __construct()
    {
        $this->rigModel            = new RigModel();
        $this->monthlySummaryModel = new MonthlySummaryModel();
        $this->kontrakModel        = new KontrakModel();
        $this->rauSettingModel     = new RauSettingModel();
    }

    public function index()
    {
        $tahun = (int)$this->request->getGet('tahun') ?: (int)date('Y');
        return redirect()->to(base_url("rekap-tahunan/{$tahun}"));
    }

    public function view(int $tahun)
    {
        $rigs = $this->rigModel->getRigAktif();

        // Ambil seluruh rekap tahunan yang sudah tersimpan di database dalam 1 query cepat
        $existing = $this->monthlySummaryModel->where('tahun', $tahun)->orderBy('bulan', 'ASC')->findAll();

        // Jika data tahun ini benar-benar belum pernah digenerate sama sekali, lakukan inisialisasi awal
        if (empty($existing)) {
            for ($m = 1; $m <= 12; $m++) {
                foreach ($rigs as $r) {
                    $this->monthlySummaryModel->hitungDanSimpan($r['id'], $m, $tahun);
                }
            }
            $existing = $this->monthlySummaryModel->where('tahun', $tahun)->orderBy('bulan', 'ASC')->findAll();
        }

        // Kelompokkan data per armada rig di memori PHP (0 query tambahan)
        $summariesByRig = [];
        foreach ($existing as $row) {
            $summariesByRig[$row['rig_id']][] = $row;
        }

        $targetDate = ($tahun == (int)date('Y')) ? date('Y-m-d') : sprintf('%04d-06-15', $tahun);
        $kontrakSahByRig = $this->kontrakModel->getKontrakSahByRigAndDateAll($targetDate);
        $annualData = [];
        foreach ($rigs as $r) {
            $annualData[$r['id']] = [
                'rig'        => $r,
                'months'     => $summariesByRig[$r['id']] ?? [],
                'kontrakSah' => $kontrakSahByRig[(int)$r['id']] ?? null,
            ];
        }

        $rauSetting = $this->rauSettingModel->getSetting();

        $data = [
            'title'         => "Rekap Tahunan {$tahun} - Seluruh Rig",
            'page_title'    => "Rekapitulasi Tahunan Operasi Rig Tahun {$tahun}",
            'page_subtitle' => "Akumulasi kinerja 12 bulan (Januari - Desember) per armada rig",
            'tahun'         => $tahun,
            'rigs'          => $rigs,
            'annualData'    => $annualData,
            'rauSetting'    => $rauSetting,
        ];

        return view('rekap_tahunan/view', $data);
    }

    public function viewRig(int $rigId, int $tahun)
    {
        $rig = $this->rigModel->find($rigId);
        if (!$rig) {
            return redirect()->to(base_url('rekap-tahunan'))->with('error', 'Rig tidak ditemukan.');
        }

        $months = $this->monthlySummaryModel->getByRigTahun($rigId, $tahun);
        if (empty($months)) {
            for ($m = 1; $m <= 12; $m++) {
                $this->monthlySummaryModel->hitungDanSimpan($rigId, $m, $tahun);
            }
            $months = $this->monthlySummaryModel->getByRigTahun($rigId, $tahun);
        }

        $rigs = $this->rigModel->getRigAktif();

        $targetDate = ($tahun == (int)date('Y')) ? date('Y-m-d') : sprintf('%04d-06-15', $tahun);
        $kontrakSah = $this->kontrakModel->getKontrakSahByRigAndDate($rigId, $targetDate);

        $rauSetting = $this->rauSettingModel->getSetting();

        $data = [
            'title'         => "Rekap Tahunan {$rig['kode']} - Tahun {$tahun}",
            'page_title'    => "Rekap Tahunan: {$rig['kode']} ({$rig['nama_rig']})",
            'page_subtitle' => "Historis performa bulanan armada dalam satu tahun kalender",
            'rig'           => $rig,
            'rigs'          => $rigs,
            'tahun'         => $tahun,
            'months'        => $months,
            'kontrakSah'    => $kontrakSah,
            'rauSetting'    => $rauSetting,
        ];

        return view('rekap_tahunan/view_rig', $data);
    }

    /**
     * Rekap NPT Tahunan — 4 tab: log per rig, unpaid per rig, unpaid per bulan, all rig.
     * Sumber: daily_report_log (agregasi live, selalu mengikuti Daily Report).
     */
    public function npt(int $tahun = 2026)
    {
        $rekap = new \App\Models\NptRekapModel();
        $rigs  = $this->rigModel->getRigAktif();

        $tab    = (string)($this->request->getGet('tab') ?: 'log');
        if (!in_array($tab, ['log', 'rig', 'bulan', 'all'], true)) {
            $tab = 'log';
        }
        $bulan  = (int)($this->request->getGet('bulan') ?: date('n'));
        $bulan  = max(1, min(12, $bulan));
        $rigId  = (int)($this->request->getGet('rig_id') ?: ($rigs[0]['id'] ?? 1));
        $lokasi = (string)($this->request->getGet('lokasi') ?: '');
        $keyword = trim((string)($this->request->getGet('q') ?: ''));

        $tahunRekap = $rekap->getRekapTahun($tahun);
        $empty      = $rekap->emptyMonth();

        // Lengkapi 12 bulan untuk semua rig aktif agar tampilan tidak bolong.
        $perRig = [];
        foreach ($rigs as $r) {
            for ($m = 1; $m <= 12; $m++) {
                $perRig[(int)$r['id']][$m] = $tahunRekap[(int)$r['id']][$m] ?? $empty;
            }
        }

        // Tab 1: log NPT rig terpilih.
        $events = $tab === 'log'
            ? $rekap->getLogRig($rigId, $bulan, $tahun, $lokasi ?: null, $keyword ?: null)
            : [];
        $lokasiList = $tab === 'log' ? $rekap->getLokasiRig($rigId, $bulan, $tahun) : [];

        // Tab 2 & 4: agregat tahunan per rig.
        $ringkasRig = [];
        foreach ($perRig as $id => $months) {
            $u = $s = $t = $tp = 0.0;
            foreach ($months as $m => $d) {
                $u  += $d['unpaid'];
                $s  += $d['sbwc'];
                $t  += $d['total'];
                $tp += $d['third_party'];
            }
            $ringkasRig[$id] = [
                'unpaid' => round($u, 2), 'sbwc' => round($s, 2),
                'total' => round($t, 2), 'third_party' => round($tp, 2),
            ];
        }

        // Tab 3: agregat per bulan.
        $ringkasBulan = [];
        for ($m = 1; $m <= 12; $m++) {
            $u = $s = $t = 0.0;
            $topRig = null;
            $topJam = 0.0;
            foreach ($perRig as $id => $months) {
                $u += $months[$m]['unpaid'];
                $s += $months[$m]['sbwc'];
                $t += $months[$m]['total'];
                if ($months[$m]['unpaid'] > $topJam) {
                    $topJam = $months[$m]['unpaid'];
                    $topRig = $id;
                }
            }
            $ringkasBulan[$m] = ['unpaid' => round($u, 2), 'sbwc' => round($s, 2), 'total' => round($t, 2), 'top_rig' => $topRig, 'top_jam' => round($topJam, 2)];
        }

        $aktifRig = null;
        foreach ($rigs as $r) {
            if ((int)$r['id'] === $rigId) { $aktifRig = $r; break; }
        }

        return view('rekap_tahunan/npt', [
            'title'         => "Rekap NPT {$tahun}",
            'tahun'         => $tahun,
            'tab'           => $tab,
            'bulan'         => $bulan,
            'rigId'         => $rigId,
            'aktifRig'      => $aktifRig,
            'rigs'          => $rigs,
            'lokasi'        => $lokasi,
            'keyword'       => $keyword,
            'lokasiList'    => $lokasiList,
            'events'        => $events,
            'perRig'        => $perRig,
            'ringkasRig'    => $ringkasRig,
            'ringkasBulan'  => $ringkasBulan,
            'sumber'        => 'daily_report_log',
        ]);
    }

    /**
     * Tombol "Sinkronkan Data NPT": rekalkulasi agregasi turunan dari daily_report_log.
     * Rekap NPT sendiri dihitung live, jadi yang di-refresh adalah monthly_summary
     * (dipakai Dashboard / Monthly Report / Rekap Tahunan).
     */
    public function sinkronNpt(int $tahun)
    {
        $rigs = $this->rigModel->getRigAktif();

        // Bulan yang memang punya log tahun ini saja → hemat query.
        $db = \Config\Database::connect();
        $bulanAda = array_map('intval', array_column(
            $db->table('daily_report_log')->select('DISTINCT MONTH(tanggal) AS bulan', false)
                ->where('YEAR(tanggal)', $tahun)->get()->getResultArray(),
            'bulan'
        ));

        if (empty($bulanAda)) {
            return redirect()->back()->with('error', "Tidak ada log NPT untuk tahun {$tahun}.");
        }
        sort($bulanAda);

        $jumlah = 0;
        foreach ($rigs as $r) {
            foreach ($bulanAda as $b) {
                $this->monthlySummaryModel->hitungDanSimpan((int)$r['id'], $b, $tahun);
                $jumlah++;
            }
        }

        ActivityLogModel::record(
            'NPT',
            'SINKRON',
            "Rekalkulasi agregasi NPT {$tahun}: {$jumlah} kombinasi rig/bulan dari daily_report_log."
        );

        return redirect()->to(base_url("rekap-tahunan/npt/{$tahun}?tab=" . ($this->request->getPost('tab') ?: 'rig')))
            ->with('success', "Data NPT {$tahun} tersinkron: {$jumlah} rekap rig/bulan dihitung ulang dari Daily Report.");
    }
}
