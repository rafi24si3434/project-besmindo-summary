<?php

namespace App\Models;

use CodeIgniter\Model;

/**
 * Agregasi Rekap NPT Tahunan dari daily_report_log (sumber kebenaran).
 * npt_harian hanya dipakai untuk split vendor 3rd Party (dedup + jam<=24).
 *
 * ponytail: total = jumlah kolom dt_* (bukan total_dt) karena total_dt 1.746 baris
 * tidak konsisten dan 246 baris masih berisi placeholder migrasi. Upgrade bila
 * total_dt sudah dibersihkan: pakai total_dt sebagai total.
 */
class NptRekapModel extends Model
{
    protected $table      = 'daily_report_log';
    protected $primaryKey = 'id';
    protected $returnType = 'array';

    /** Kolom dt_* yang tersedia di daily_report_log → label tampilan. */
    public const UNPAID = [
        'dt_rig'  => 'Repaire Rig & Equipment',
        'dt_tool' => 'Personel',
    ];

    public const SBWC = [
        'dt_rain'      => 'SWA Rain',
        'dt_dry_road'  => 'Dry Road & Public Road',
        'dt_dry_pad'   => 'Dry Well Pad',
        'dt_daylight'  => 'WO Daylight',
        'dt_phr_well'  => 'PHR Well & Accessories',
        'dt_phr_op'    => 'PHR Operator',
        'dt_trans'     => 'Sharing Units Trans',
        'dt_foam'      => 'Foam Unit',
        'dt_ce_pe'     => 'CE / PE',
        'dt_shutdown'  => 'Shutdown / Idul Fitri & Pilkada',
    ];

    private function partSum(): string
    {
        $cols = array_merge(array_keys(self::UNPAID), array_keys(self::SBWC), ['dt_3rd_party']);
        return implode(' + ', array_map(fn($c) => "SUM(drl.$c)", $cols));
    }

    /** Rekap per (rig, bulan) untuk satu tahun: [rig_id][bulan] => shape. */
    public function getRekapTahun(int $tahun): array
    {
        $selects = ['dr.rig_id', 'MONTH(drl.tanggal) AS bulan'];
        foreach (array_merge(array_keys(self::UNPAID), array_keys(self::SBWC), ['dt_3rd_party']) as $c) {
            $selects[] = "ROUND(SUM(drl.$c), 2) AS $c";
        }
        $selects[] = 'ROUND(' . $this->partSum() . ', 2) AS total';

        $rows = $this->db->table('daily_report_log drl')
            ->select(implode(', ', $selects), false)
            ->join('daily_report dr', 'dr.id = drl.daily_report_id')
            ->where('YEAR(drl.tanggal)', $tahun)
            ->groupBy(['dr.rig_id', 'MONTH(drl.tanggal)'])
            ->get()->getResultArray();

        $out = [];
        foreach ($rows as $r) {
            $rigId = (int) $r['rig_id'];
            $bulan = (int) $r['bulan'];
            $unpaid = 0.0;
            $sbwc   = 0.0;
            $detail = [];
            foreach (self::UNPAID as $col => $label) {
                $jam = (float) $r[$col];
                $detail['unpaid'][$label] = $jam;
                $unpaid += $jam;
            }
            foreach (self::SBWC as $col => $label) {
                $jam = (float) $r[$col];
                $detail['sbwc'][$label] = $jam;
                $sbwc += $jam;
            }
            // Excel menempatkan 3rd Party di dalam blok SBWC.
            $sbwc += (float) $r['dt_3rd_party'];
            $out[$rigId][$bulan] = [
                'unpaid'      => round($unpaid, 2),
                'sbwc'        => round($sbwc, 2),
                'third_party' => round((float) $r['dt_3rd_party'], 2),
                'total'       => round((float) $r['total'], 2),
                'detail'      => $detail,
            ];
        }

        $this->mergeVendorSplit($out, $tahun);

        return $out;
    }

    public function emptyMonth(): array
    {
        $m = ['unpaid' => 0.0, 'sbwc' => 0.0, 'third_party' => 0.0, 'total' => 0.0, 'vendor' => [], 'detail' => ['unpaid' => [], 'sbwc' => []]];
        foreach (self::UNPAID as $l) $m['detail']['unpaid'][$l] = 0.0;
        foreach (self::SBWC as $l)   $m['detail']['sbwc'][$l]   = 0.0;
        return $m;
    }

    /**
     * Split vendor 3rd Party dari npt_harian (kategori 10).
     * Dedup: MAX(jam) per rig+tanggal+vendor, hanya baris jam 1..24.
     * Total tetap milik dt_3rd_party: atribusi diskalakan per rig/bulan lalu
     * sisa tanpa vendor menjadi "Unassigned" — jumlah vendor selalu == total.
     */
    private function mergeVendorSplit(array &$out, int $tahun): void
    {
        $tpNames = [];
        foreach ($this->db->table('third_parties')->select('id, nama')->get()->getResultArray() as $tp) {
            $tpNames[(int) $tp['id']] = $tp['nama'];
        }

        $vendorRows = $this->db->table('npt_harian nh')
            ->select('nh.rig_id, MONTH(nh.tanggal) AS bulan, nh.tanggal, nh.third_party_id, MAX(nh.jam) AS jam', false)
            ->where('nh.kategori_id', 10)
            ->where('nh.jam >', 0)
            ->where('nh.jam <=', 24)
            ->where('YEAR(nh.tanggal)', $tahun)
            ->groupBy(['nh.rig_id', 'nh.tanggal', 'nh.third_party_id'])
            ->get()->getResultArray();

        $vendorByMonth = [];
        foreach ($vendorRows as $vr) {
            $rigId = (int) $vr['rig_id'];
            $bulan = (int) $vr['bulan'];
            $name  = $vr['third_party_id']
                ? ($tpNames[(int) $vr['third_party_id']] ?? 'Vendor #' . $vr['third_party_id'])
                : 'Unassigned';
            $vendorByMonth[$rigId][$bulan][$name] = ($vendorByMonth[$rigId][$bulan][$name] ?? 0.0) + (float) $vr['jam'];
        }

        foreach ($out as $rigId => $months) {
            foreach ($months as $bulan => $data) {
                $total = (float) $data['third_party'];
                // Tanpa dt_3rd_party di log → atribusi vendor diabaikan (data npt basi).
                if ($total <= 0.009) {
                    $out[$rigId][$bulan]['vendor'] = [];
                    continue;
                }
                $vendors = $vendorByMonth[$rigId][$bulan] ?? [];

                // Skalakan bila atribusi melebihi total resmi bulan itu.
                $assignSum = array_sum($vendors);
                $factor = ($assignSum > 0 && $total > 0 && $assignSum > $total) ? $total / $assignSum : 1.0;

                $result = [];
                foreach ($vendors as $name => $jam) {
                    $val = round($jam * $factor, 2);
                    if ($val > 0) {
                        $result[$name] = ($result[$name] ?? 0.0) + $val;
                    }
                }

                $rest = round($total - array_sum($result), 2);
                if ($rest > 0.009) {
                    $result['Unassigned'] = round(($result['Unassigned'] ?? 0.0) + $rest, 2);
                }
                arsort($result);
                $out[$rigId][$bulan]['vendor'] = $result;
            }
        }
    }

    /** Baris log NPT satu rig/bulan (untuk tab Log NPT per Rig). */
    public function getLogRig(int $rigId, int $bulan, int $tahun, ?string $lokasi = null, ?string $keyword = null): array
    {
        $builder = $this->db->table('daily_report_log drl')
            ->select('drl.*, dr.no_well, dr.job_well, IFNULL(l.nama_lokasi, \'-\') AS nama_lokasi', false)
            ->join('daily_report dr', 'dr.id = drl.daily_report_id')
            ->join('lokasi l', 'l.id = dr.lokasi_id', 'left')
            ->where('dr.rig_id', $rigId)
            ->where('MONTH(drl.tanggal)', $bulan)
            ->where('YEAR(drl.tanggal)', $tahun)
            ->orderBy('drl.tanggal', 'ASC');

        if ($lokasi !== null && $lokasi !== '') {
            $builder->where('l.nama_lokasi', $lokasi);
        }
        if ($keyword !== null && $keyword !== '') {
            $builder->groupStart()
                ->like('drl.remark_npt', $keyword)
                ->orLike('drl.remark_unpaid', $keyword)
                ->orLike('l.nama_lokasi', $keyword)
                ->groupEnd();
        }

        return $builder->get()->getResultArray();
    }

    /** Daftar nama lokasi yang muncul pada satu rig/bulan (untuk filter). */
    public function getLokasiRig(int $rigId, int $bulan, int $tahun): array
    {
        $rows = $this->db->table('daily_report_log drl')
            ->select('l.nama_lokasi AS nama', false)
            ->join('daily_report dr', 'dr.id = drl.daily_report_id')
            ->join('lokasi l', 'l.id = dr.lokasi_id', 'inner')
            ->where('dr.rig_id', $rigId)
            ->where('MONTH(drl.tanggal)', $bulan)
            ->where('YEAR(drl.tanggal)', $tahun)
            ->groupBy('l.nama_lokasi')
            ->orderBy('l.nama_lokasi', 'ASC')
            ->get()->getResultArray();

        return array_column($rows, 'nama');
    }
}
