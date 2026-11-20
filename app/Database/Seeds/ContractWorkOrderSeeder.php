<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class ContractWorkOrderSeeder extends Seeder
{
    public function run()
    {
        $db = \Config\Database::connect();

        // Cari atau pastikan ada kontrak aktif
        $activeContracts = $db->table('kontrak')
            ->where('is_archived', 0)
            ->where('status !=', 'Ditutup')
            ->get()->getResultArray();

        // Jika belum ada kontrak aktif, aktifkan SPHR01095C (BMS#02) atau buat baru
        if (empty($activeContracts)) {
            $db->table('kontrak')
                ->where('nomor_kontrak', 'SPHR01095C')
                ->update([
                    'is_archived'     => 0,
                    'status'          => 'Aktif',
                    'prov_sum_value'  => 33661800000.00,
                    'tanggal_mulai'   => '2025-02-08',
                    'tanggal_selesai' => '2028-02-08',
                ]);

            $db->table('kontrak')
                ->where('nomor_kontrak', 'SPHR01002C')
                ->update([
                    'is_archived'     => 0,
                    'status'          => 'Aktif',
                    'prov_sum_value'  => 5821086000.00,
                    'tanggal_mulai'   => '2025-01-01',
                    'tanggal_selesai' => '2027-12-31',
                ]);

            $activeContracts = $db->table('kontrak')
                ->where('is_archived', 0)
                ->where('status !=', 'Ditutup')
                ->get()->getResultArray();
        }

        // Ambil rig id map
        $rigs = $db->table('rigs')->get()->getResultArray();
        $rigMap = [];
        foreach ($rigs as $r) {
            $rigMap[$r['kode']] = (int)$r['id'];
        }

        // Cari kontrak SPHR01095C dan SPHR01002C
        $kontrak1 = $db->table('kontrak')->where('nomor_kontrak', 'SPHR01095C')->get()->getRowArray();
        $kontrak2 = $db->table('kontrak')->where('nomor_kontrak', 'SPHR01002C')->get()->getRowArray();

        if ($kontrak1 && isset($rigMap['BMS#02'])) {
            $kId = (int)$kontrak1['id'];
            $rId = $rigMap['BMS#02'];

            // Pastikan relasi kontrak_rig ada
            $kr = $db->table('kontrak_rig')->where('kontrak_id', $kId)->where('rig_id', $rId)->get()->getRowArray();
            if (!$kr) {
                $db->table('kontrak_rig')->insert([
                    'kontrak_id'      => $kId,
                    'rig_id'          => $rId,
                    'odr'             => 108000000.00,
                    'tanggal_mulai'   => $kontrak1['tanggal_mulai'],
                    'tanggal_selesai' => $kontrak1['tanggal_selesai'],
                    'status'          => 'Aktif',
                    'created_at'      => date('Y-m-d H:i:s'),
                ]);
            }

            // Sample Work Orders autentik migas
            $samples = [
                [
                    'wo_number'      => 'WO-PHR-BMS02-2026-001',
                    'item_name'      => 'Sewa Dozer Komatsu D65P (Moving & Site Preparation)',
                    'charge_type'    => 'daily_lump_sum',
                    'unit_rate'      => 4350000.00,
                    'qty_days'       => 15.00,
                    'total_value'    => 65250000.00,
                    'start_date'     => '2026-11-01',
                    'end_date'       => '2026-11-15',
                    'status'         => 'active',
                    'invoice_status' => 'Prepare to CA',
                    'notes'          => 'Permintaan tambahan dari PHR untuk perapian akses lokasi sumur & moving rig.',
                ],
                [
                    'wo_number'      => 'WO-PHR-BMS02-2026-002',
                    'item_name'      => 'Lowbed Trailer 50 Ton Heavy Hauler',
                    'charge_type'    => 'daily_lump_sum',
                    'unit_rate'      => 6500000.00,
                    'qty_days'       => 10.00,
                    'total_value'    => 65000000.00,
                    'start_date'     => '2026-11-10',
                    'end_date'       => '2026-11-19',
                    'status'         => 'active',
                    'invoice_status' => 'unbilled',
                    'notes'          => 'Mobilisasi substructure dan mud tank ke lokasi sumur baru.',
                ],
                [
                    'wo_number'      => 'WO-PHR-BMS02-2026-003',
                    'item_name'      => 'Explosion Proof Bug Blower 36 Inch (2 Unit)',
                    'charge_type'    => 'actual_usage',
                    'unit_rate'      => 1200000.00,
                    'qty_days'       => 20.00,
                    'total_value'    => 24000000.00,
                    'start_date'     => '2026-10-15',
                    'end_date'       => '2026-11-05',
                    'status'         => 'completed',
                    'invoice_status' => 'BAST',
                    'notes'          => 'Ventilasi keselamatan rig floor dan area shale shaker selama operasi sumur gas bertekanan.',
                ],
            ];

            foreach ($samples as $s) {
                $exists = $db->table('contract_work_orders')->where('wo_number', $s['wo_number'])->get()->getRowArray();
                if (!$exists) {
                    $db->table('contract_work_orders')->insert(array_merge($s, [
                        'contract_id' => $kId,
                        'rig_id'      => $rId,
                        'created_at'  => date('Y-m-d H:i:s'),
                        'updated_at'  => date('Y-m-d H:i:s'),
                    ]));
                }
            }
        }

        if ($kontrak2 && isset($rigMap['BMS#05'])) {
            $kId = (int)$kontrak2['id'];
            $rId = $rigMap['BMS#05'];

            $kr = $db->table('kontrak_rig')->where('kontrak_id', $kId)->where('rig_id', $rId)->get()->getRowArray();
            if (!$kr) {
                $db->table('kontrak_rig')->insert([
                    'kontrak_id'      => $kId,
                    'rig_id'          => $rId,
                    'odr'             => 128000000.00,
                    'tanggal_mulai'   => $kontrak2['tanggal_mulai'],
                    'tanggal_selesai' => $kontrak2['tanggal_selesai'],
                    'status'          => 'Aktif',
                    'created_at'      => date('Y-m-d H:i:s'),
                ]);
            }

            $sampleBms05 = [
                'wo_number'      => 'WO-PHR-BMS05-2026-004',
                'item_name'      => 'CCTV Camp Security & Solar Surveillance System',
                'charge_type'    => 'daily_lump_sum',
                'unit_rate'      => 850000.00,
                'qty_days'       => 30.00,
                'total_value'    => 25500000.00,
                'start_date'     => '2026-11-01',
                'end_date'       => '2026-11-30',
                'status'         => 'active',
                'invoice_status' => 'Prepare to CA',
                'notes'          => 'Monitoring keamanan fasilitas camp dan penumpukan casing/tubular.',
            ];

            $exists = $db->table('contract_work_orders')->where('wo_number', $sampleBms05['wo_number'])->get()->getRowArray();
            if (!$exists) {
                $db->table('contract_work_orders')->insert(array_merge($sampleBms05, [
                    'contract_id' => $kId,
                    'rig_id'      => $rId,
                    'created_at'  => date('Y-m-d H:i:s'),
                    'updated_at'  => date('Y-m-d H:i:s'),
                ]));
            }
        }
    }
}
