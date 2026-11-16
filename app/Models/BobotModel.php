<?php

namespace App\Models;

use CodeIgniter\Model;

class BobotModel extends Model
{
    protected $DBGroup       = 'default';
    protected $table         = 'master_bobot';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = [
        'kode',
        'nama',
        'kategori',
        'persentase',
        'deskripsi',
        'created_at',
        'updated_at',
    ];

    /**
     * Ambil seluruh konfigurasi bobot dalam bentuk key-value array [kode => persentase]
     */
    public function getBobotMap(): array
    {
        $rows = $this->findAll();
        $map = [
            'ops_rate'                => 100.00,
            'miru_rate'               => 75.00,
            'sbwc_rain'               => 75.00,
            'sbwc_road'               => 75.00,
            'sbwc_pad'                => 65.00,
            'sbwc_phr_operator'       => 65.00,
            'sbwc_trans'              => 65.00,
            'sbwc_ce_pe'              => 65.00,
            'sbwc_3rd_party'          => 65.00,
            'sbwc_daylight'           => 65.00,
            'sbwc_cpi_well'           => 65.00,
            'sbwc_foam'               => 65.00,
            'sbwc_special_holiday'    => 65.00,
            'unpaid_rig'              => 0.00,
            'unpaid_tool'             => 0.00,
            'target_revenue_standard' => 92.00,
            'target_revenue_high'     => 94.00,
        ];

        foreach ($rows as $r) {
            $map[$r['kode']] = (float)$r['persentase'];
        }

        return $map;
    }

    /**
     * Ambil daftar terstruktur 11 pos SBWC dan 2 pos UNPAID lengkap dengan referensi Excel
     */
    public function getDetailedPosList(): array
    {
        $rows = $this->findAll();
        $indexed = [];
        foreach ($rows as $r) {
            $indexed[$r['kode']] = $r;
        }

        // Definisi Pos SBWC (11 Pos Standby / Cuaca / Pihak Ketiga)
        $sbwcDefinitions = [
            [
                'kode'       => 'sbwc_rain',
                'nama'       => 'SWA Rain (U.C) / Weather',
                'sub_title'  => 'Cuaca Hujan Lebat & Petir (Unsafe Condition)',
                'pos_excel'  => 'SBWC Kolom 1 (Col 7)',
                'default'    => 75.00,
                'tag'        => 'WEATHER',
                'badge'      => 'Billable 75%',
                'deskripsi'  => 'Standby akibat cuaca hujan lebat, angin kencang, dan petir di lokasi sumur (Safety Work Authority).',
            ],
            [
                'kode'       => 'sbwc_road',
                'nama'       => 'DRY ROAD (Akses Jalan Umum / Rusak)',
                'sub_title'  => 'Jalan Umum Berlumpur / Rusak Pasca Hujan',
                'pos_excel'  => 'SBWC Kolom 2 (Col 8)',
                'default'    => 75.00,
                'tag'        => 'ACCESS',
                'badge'      => 'Billable 75%',
                'deskripsi'  => 'Standby menunggu perbaikan / pengeringan akses jalan umum atau main road yang rusak.',
            ],
            [
                'kode'       => 'sbwc_pad',
                'nama'       => 'DRY WELL PAD (Kondisi Lokasi Pad)',
                'sub_title'  => 'Lokasi Pad Belum Siap / Berlumpur',
                'pos_excel'  => 'SBWC Kolom 3 (Col 9)',
                'default'    => 65.00,
                'tag'        => 'LOCATION',
                'badge'      => 'Billable 65%',
                'deskripsi'  => 'Standby akibat lokasi well pad klien belum siap atau tergenang.',
            ],
            [
                'kode'       => 'sbwc_phr_operator',
                'nama'       => 'PHR Operator (Menunggu Kru / Arahan)',
                'sub_title'  => 'Instruksi / Kru Perwakilan Klien',
                'pos_excel'  => 'SBWC Kolom 4 (Col 10)',
                'default'    => 65.00,
                'tag'        => 'CLIENT',
                'badge'      => 'Billable 65%',
                'deskripsi'  => 'Standby menunggu personel, representatif, atau konfirmasi program kerja dari operator klien.',
            ],
            [
                'kode'       => 'sbwc_trans',
                'nama'       => 'Trans Sharing / Trans WDR',
                'sub_title'  => 'Unit Transportasi & Truk Sharing',
                'pos_excel'  => 'SBWC Kolom 5 (Col 11)',
                'default'    => 65.00,
                'tag'        => 'TRANSPORT',
                'badge'      => 'Billable 65%',
                'deskripsi'  => 'Standby unit transportasi sharing, truk tandem, atau fokus truk saat mobilisasi.',
            ],
            [
                'kode'       => 'sbwc_ce_pe',
                'nama'       => 'CE / PE (Civil / Petroleum Engineering)',
                'sub_title'  => 'Dukungan Engineering Klien',
                'pos_excel'  => 'SBWC Kolom 6 (Col 12)',
                'default'    => 65.00,
                'tag'        => 'ENGINEERING',
                'badge'      => 'Billable 65%',
                'deskripsi'  => 'Standby menunggu penyelesaian pekerjaan tim Civil Engineering atau Petroleum Engineering.',
            ],
            [
                'kode'       => 'sbwc_3rd_party',
                'nama'       => '3rd Party (Vendor Pihak Ketiga)',
                'sub_title'  => 'Vendor Pompa, Wireline, EJP, Boh, dsb',
                'pos_excel'  => 'SBWC Kolom 7 (Col 13)',
                'default'    => 65.00,
                'tag'        => 'VENDOR',
                'badge'      => 'Billable 65%',
                'deskripsi'  => 'Standby kendala vendor pihak ketiga (menunggu material, loading, testing pihak ke-3).',
            ],
            [
                'kode'       => 'sbwc_daylight',
                'nama'       => 'WO DAYLIGHT (Kebijakan Kerja Siang)',
                'sub_title'  => 'Menunggu Jam Siang Operasional Swab',
                'pos_excel'  => 'SBWC Kolom 8 (Col 14)',
                'default'    => 65.00,
                'tag'        => 'POLICY',
                'badge'      => 'Billable 65%',
                'deskripsi'  => 'Standby malam hari menunggu jam siang kerja sesuai kebijakan keselamatan operasi swab.',
            ],
            [
                'kode'       => 'sbwc_cpi_well',
                'nama'       => 'PHR / CPI Well & Accessories',
                'sub_title'  => 'Kepala Sumur & Aksesoris Klien',
                'pos_excel'  => 'SBWC Kolom 9 (Col 15/16)',
                'default'    => 65.00,
                'tag'        => 'EQUIPMENT',
                'badge'      => 'Billable 65%',
                'deskripsi'  => 'Standby kendala komponen kepala sumur, tubing pump, atau kelengkapan sumur milik klien.',
            ],
            [
                'kode'       => 'sbwc_foam',
                'nama'       => 'W.O FOAM UNIT (Unit Busa / Nitrogen)',
                'sub_title'  => 'Menunggu Unit Busa Antar-Armada',
                'pos_excel'  => 'SBWC Kolom 10 (Col 16/17)',
                'default'    => 65.00,
                'tag'        => 'SERVICE',
                'badge'      => 'Billable 65%',
                'deskripsi'  => 'Standby menunggu ketersediaan foaming unit yang sedang beroperasi penuh di rig lain.',
            ],
            [
                'kode'       => 'sbwc_special_holiday',
                'nama'       => 'IDUL FITRI & PILGUB / Libur Khusus',
                'sub_title'  => 'Hari Libur Resmi / Kebijakan Lapangan',
                'pos_excel'  => 'SBWC Kolom 11 (Col 17/18)',
                'default'    => 65.00,
                'tag'        => 'HOLIDAY',
                'badge'      => 'Billable 65%',
                'deskripsi'  => 'Standby hari libur keagamaan nasional atau penetapan libur pemilihan kepala daerah.',
            ],
        ];

        // Definisi Pos UNPAID (2 Pos Kerusakan Internal Rig / Tools)
        $unpaidDefinitions = [
            [
                'kode'       => 'unpaid_rig',
                'nama'       => 'RIG Downtime (Kerusakan Internal Rig)',
                'sub_title'  => 'Drawworks, Mesin Carrier, Mud Pump, Winch',
                'pos_excel'  => 'UNPAID Kolom 1 (Col 18/19)',
                'default'    => 0.00,
                'tag'        => 'NON-BILLABLE',
                'badge'      => 'Unpaid 0%',
                'deskripsi'  => 'Downtime kerusakan internal peralatan rig (carrier engine, PTO, drawworks, hydraulic system).',
            ],
            [
                'kode'       => 'unpaid_tool',
                'nama'       => 'BMS TOOL (Kerusakan Tools & Personel)',
                'sub_title'  => 'Peralatan BMS & Kelalaian Kru Personel',
                'pos_excel'  => 'UNPAID Kolom 2 (Col 19/20)',
                'default'    => 0.00,
                'tag'        => 'NON-BILLABLE',
                'badge'      => 'Unpaid 0%',
                'deskripsi'  => 'Downtime kendala tools penunjang internal BMS atau kelalaian operasional kru.',
            ],
        ];

        // Definisi Pos Operasi Utama
        $operasiDefinitions = [
            [
                'kode'       => 'ops_rate',
                'nama'       => 'Operasi Normal (OPS)',
                'sub_title'  => 'Pekerjaan Pemboran & Kerja Ulang Aktif',
                'pos_excel'  => 'OPS Kolom Utama (Col 6)',
                'default'    => 100.00,
                'tag'        => 'PRODUCTIVE',
                'badge'      => 'Full 100%',
                'deskripsi'  => 'Tarif penuh per jam (ODR / 24) saat pekerjaan sumur berlangsung produktif tanpa kendala.',
            ],
            [
                'kode'       => 'miru_rate',
                'nama'       => 'Moving / MIRU Rate',
                'sub_title'  => 'Mobilisasi In, Rig Up, Rig Down, Moving Out',
                'pos_excel'  => 'MIRU Kolom Utama (Col 5)',
                'default'    => 75.00,
                'tag'        => 'MOBILIZATION',
                'badge'      => 'Billable 75%',
                'deskripsi'  => 'Tarif jam mobilisasi antar-sumur, rig up, dan moving out (standar kontrak 75% dari tarif OPS).',
            ],
        ];

        // Gabungkan dengan data riil dari DB
        $fnMerge = function ($list) use ($indexed) {
            foreach ($list as &$item) {
                if (isset($indexed[$item['kode']])) {
                    $item['id']         = (int)$indexed[$item['kode']]['id'];
                    $item['persentase'] = (float)$indexed[$item['kode']]['persentase'];
                } else {
                    $item['id']         = null;
                    $item['persentase'] = $item['default'];
                }
            }
            return $list;
        };

        return [
            'sbwc'    => $fnMerge($sbwcDefinitions),
            'unpaid'  => $fnMerge($unpaidDefinitions),
            'operasi' => $fnMerge($operasiDefinitions),
        ];
    }

    /**
     * Update batch bobot dan otomatis rekalkulasi seluruh modul
     */
    /**
     * Ambil konfigurasi bobot yang sah pada tanggal tertentu (Historical Versioning - Revisi 7)
     * Mengambil snapshot bobot dari master_bobot_history dengan effective_date <= $targetDate
     */
    public function getBobotForDate(string $targetDate): array
    {
        $history = $this->db->table('master_bobot_history')
            ->where('effective_date <=', $targetDate)
            ->orderBy('effective_date', 'DESC')
            ->orderBy('id', 'DESC')
            ->limit(1)
            ->get()->getRowArray();

        if ($history && !empty($history['bobot_data'])) {
            $decoded = json_decode((string)$history['bobot_data'], true);
            if (is_array($decoded)) {
                return $decoded;
            }
        }

        return $this->getBobotMap();
    }

    /**
     * Update batch bobot dengan mekanisme Versioning / Snapshot Historis (Revisi 7)
     * Perubahan bobot HANYA berlaku untuk periode berjalan/baru, TIDAK merusak laporan lama.
     */
    public function updateBobotBatch(array $items, ?string $effectiveDate = null, string $alasan = ''): bool
    {
        $effectiveDate = $effectiveDate ?: date('Y-m-d');

        foreach ($items as $kode => $rawVal) {
            $val = (float)str_replace(',', '.', (string)$rawVal);
            $val = max(0.0, min(100.0, round($val, 2)));

            $existing = $this->where('kode', $kode)->first();
            if ($existing) {
                $this->update($existing['id'], [
                    'persentase' => $val,
                    'updated_at' => date('Y-m-d H:i:s'),
                ]);
            }
        }

        // Ambil peta bobot terkini setelah update
        $newBobotMap = $this->getBobotMap();

        // Simpan Snapshot ke tabel master_bobot_history
        $userId = null;
        if (PHP_SAPI !== 'cli') {
            try {
                $session = session();
                $userId = $session ? $session->get('user_id') : null;
            } catch (\Throwable $e) {
                $userId = null;
            }
        }

        $this->db->table('master_bobot_history')->insert([
            'effective_date' => $effectiveDate,
            'bobot_data'     => json_encode($newBobotMap),
            'keterangan'     => !empty($alasan) ? $alasan : "Penyesuaian bobot SBWC/NPT efektif per " . date('d/m/Y', strtotime($effectiveDate)),
            'created_by'     => $userId,
            'created_at'     => date('Y-m-d H:i:s'),
        ]);

        // Rekalkulasi ISOLASI: HANYA untuk bulan berjalan dan bulan ke depan
        // Data historis bulan-bulan lalu TETAP TERKUNCI sesuai standar audit migas (Revisi 7)
        $summaryModel = new MonthlySummaryModel($this->db);
        $rigModel     = new RigModel($this->db);
        $rigs         = $rigModel->findAll();

        $currentYear  = (int)date('Y');
        $currentMonth = (int)date('n');

        foreach ($rigs as $r) {
            $rigId = (int)$r['id'];
            // Hanya rekalkulasi dari bulan berjalan hingga bulan 12 tahun berjalan
            for ($m = $currentMonth; $m <= 12; $m++) {
                $summaryModel->hitungDanSimpan($rigId, $m, $currentYear);
            }
        }

        return true;
    }

    /**
     * Reset bobot ke standar acuan Excel Oktober 2026
     */
    public function resetToExcelDefaults(): bool
    {
        $defaults = [
            'ops_rate'                => 100.00,
            'miru_rate'               => 75.00,
            'sbwc_rain'               => 75.00,
            'sbwc_road'               => 75.00,
            'sbwc_pad'                => 65.00,
            'sbwc_phr_operator'       => 65.00,
            'sbwc_trans'              => 65.00,
            'sbwc_ce_pe'              => 65.00,
            'sbwc_3rd_party'          => 65.00,
            'sbwc_daylight'           => 65.00,
            'sbwc_cpi_well'           => 65.00,
            'sbwc_foam'               => 65.00,
            'sbwc_special_holiday'    => 65.00,
            'unpaid_rig'              => 0.00,
            'unpaid_tool'             => 0.00,
            'target_revenue_standard' => 92.00,
            'target_revenue_high'     => 94.00,
        ];

        return $this->updateBobotBatch($defaults, date('Y-m-d'), 'Reset bobot ke standar acuan resmi Excel 2026');
    }
}
