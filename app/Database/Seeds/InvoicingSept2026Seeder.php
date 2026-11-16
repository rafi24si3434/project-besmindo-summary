<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class InvoicingSept2026Seeder extends Seeder
{
    public function run()
    {
        $db = $this->db;

        // Ambil peta rig
        $rigRows = $db->table('rigs')->get()->getResultArray();
        $rigMap = [];
        foreach ($rigRows as $r) {
            $code = strtoupper(trim(str_replace(' ', '', $r['kode'])));
            $rigMap[$code] = (int)$r['id'];
        }

        // 1. Data Kontrak Resmi dari Report Invoicing Period Sept 2026.xlsx
        $contracts = [
            [
                'nomor_kontrak'   => 'C1479494/ 39PHR20-0021',
                'nama_kontrak'    => 'Kontrak Rig Package BMS 02, 03, 05, 08',
                'klien'           => 'PT Pertamina Hulu Rokan (PHR)',
                'nilai_kontrak'   => 76967274266.00,
                'prov_sum_value'  => 0.00,
                'tanggal_mulai'   => '2021-08-09',
                'tanggal_selesai' => '2022-08-08',
                'status'          => 'Expired',
                'remarks_eoc'     => 'EOC 2022',
                'rigs'            => ['BMS#02' => 51380000, 'BMS#03' => 51380000, 'BMS#05' => 48479000, 'BMS#08' => 48479000],
            ],
            [
                'nomor_kontrak'   => 'SPHR00236C',
                'nama_kontrak'    => 'Kontrak Workover Rig BMS#02',
                'klien'           => 'PT Pertamina Hulu Rokan (PHR)',
                'nilai_kontrak'   => 71448002626.00,
                'prov_sum_value'  => 13939080000.00,
                'tanggal_mulai'   => '2022-08-10',
                'tanggal_selesai' => '2025-01-09',
                'status'          => 'Expired',
                'remarks_eoc'     => '11 January 2025 EOC',
                'rigs'            => ['BMS#02' => 72400000],
            ],
            [
                'nomor_kontrak'   => 'SPHR00237C',
                'nama_kontrak'    => 'Kontrak Workover Rig BMS#03',
                'klien'           => 'PT Pertamina Hulu Rokan (PHR)',
                'nilai_kontrak'   => 64480697498.00,
                'prov_sum_value'  => 0.00,
                'tanggal_mulai'   => '2022-07-31',
                'tanggal_selesai' => '2025-01-30',
                'status'          => 'Expired',
                'remarks_eoc'     => '04 February 2025 EOC',
                'rigs'            => ['BMS#03' => 65800000],
            ],
            [
                'nomor_kontrak'   => 'SPHR00268C',
                'nama_kontrak'    => 'Kontrak Workover Rig BMS#05 Periode 2022-2023',
                'klien'           => 'PT Pertamina Hulu Rokan (PHR)',
                'nilai_kontrak'   => 25205400000.00,
                'prov_sum_value'  => 4628912000.00,
                'tanggal_mulai'   => '2022-08-16',
                'tanggal_selesai' => '2023-08-15',
                'status'          => 'Expired',
                'remarks_eoc'     => 'EOC',
                'rigs'            => ['BMS#05' => 67000000],
            ],
            [
                'nomor_kontrak'   => 'SPHR00747C',
                'nama_kontrak'    => 'Kontrak Workover Rig BMS#05 Periode 2023-2025',
                'klien'           => 'PT Pertamina Hulu Rokan (PHR)',
                'nilai_kontrak'   => 51320733750.00,
                'prov_sum_value'  => 11334600000.00,
                'tanggal_mulai'   => '2023-09-02',
                'tanggal_selesai' => '2025-01-01',
                'status'          => 'Expired',
                'remarks_eoc'     => '3 January 2025 EOC',
                'rigs'            => ['BMS#05' => 118100000],
            ],
            [
                'nomor_kontrak'   => 'SPHR00238C',
                'nama_kontrak'    => 'Kontrak Workover Rig BMS#08',
                'klien'           => 'PT Pertamina Hulu Rokan (PHR)',
                'nilai_kontrak'   => 65388876336.00,
                'prov_sum_value'  => 0.00,
                'tanggal_mulai'   => '2022-08-06',
                'tanggal_selesai' => '2025-01-05',
                'status'          => 'Expired',
                'remarks_eoc'     => '13 January 2025 EOC',
                'rigs'            => ['BMS#08' => 65800000],
            ],
            [
                'nomor_kontrak'   => 'C1630890/ 39PHR20-0028',
                'nama_kontrak'    => 'Kontrak Rig Package BMS#16, 09, 10',
                'klien'           => 'PT Pertamina Hulu Rokan (PHR)',
                'nilai_kontrak'   => 61959790000.00,
                'prov_sum_value'  => 0.00,
                'tanggal_mulai'   => '2021-08-09',
                'tanggal_selesai' => '2022-08-08',
                'status'          => 'Expired',
                'remarks_eoc'     => 'EOC 2022',
                'rigs'            => ['BMS#16' => 67050000, 'BMS#09' => 67050000, 'BMS#10' => 67050000],
            ],
            [
                'nomor_kontrak'   => 'SPHR00104C',
                'nama_kontrak'    => 'Kontrak Rig Package BMS#16, 09, 10 Multi-Year',
                'klien'           => 'PT Pertamina Hulu Rokan (PHR)',
                'nilai_kontrak'   => 338258691336.00,
                'prov_sum_value'  => 99000000.00,
                'tanggal_mulai'   => '2022-05-11',
                'tanggal_selesai' => '2025-11-09',
                'status'          => 'Aktif',
                'remarks_eoc'     => 'Kontrak Baru',
                'rigs'            => ['BMS#16' => 87904000, 'BMS#09' => 87904000, 'BMS#10' => 87904000],
            ],
            [
                'nomor_kontrak'   => 'C1776987/39PHR20-0226',
                'nama_kontrak'    => 'Kontrak Rig BMS#03A Periode 2021-2022',
                'klien'           => 'PT Pertamina Hulu Rokan (PHR)',
                'nilai_kontrak'   => 20553500000.00,
                'prov_sum_value'  => 0.00,
                'tanggal_mulai'   => '2021-08-09',
                'tanggal_selesai' => '2022-08-08',
                'status'          => 'Expired',
                'remarks_eoc'     => 'EOC',
                'rigs'            => ['BMS#03A' => 54250000],
            ],
            [
                'nomor_kontrak'   => 'SPHR00267C',
                'nama_kontrak'    => 'Kontrak Rig BMS#03A Periode 2022-2023',
                'klien'           => 'PT Pertamina Hulu Rokan (PHR)',
                'nilai_kontrak'   => 25205400000.00,
                'prov_sum_value'  => 3073877500.00,
                'tanggal_mulai'   => '2022-08-17',
                'tanggal_selesai' => '2023-08-15',
                'status'          => 'Expired',
                'remarks_eoc'     => 'EOC',
                'rigs'            => ['BMS#03A' => 67000000],
            ],
            [
                'nomor_kontrak'   => 'SPHR00755C',
                'nama_kontrak'    => 'Kontrak Rig BMS#03A Periode 2023-2025',
                'klien'           => 'PT Pertamina Hulu Rokan (PHR)',
                'nilai_kontrak'   => 46083768500.00,
                'prov_sum_value'  => 2438000000.00,
                'tanggal_mulai'   => '2023-09-01',
                'tanggal_selesai' => '2025-02-28',
                'status'          => 'Akan Habis',
                'remarks_eoc'     => 'EOC 28 Feb 2025',
                'rigs'            => ['BMS#03A' => 86300000],
            ],
            [
                'nomor_kontrak'   => 'C1776989/39PHR20-0227',
                'nama_kontrak'    => 'Kontrak Rig BMS#11 Periode 2021-2022',
                'klien'           => 'PT Pertamina Hulu Rokan (PHR)',
                'nilai_kontrak'   => 21329840000.00,
                'prov_sum_value'  => 0.00,
                'tanggal_mulai'   => '2021-08-09',
                'tanggal_selesai' => '2022-08-08',
                'status'          => 'Expired',
                'remarks_eoc'     => 'EOC',
                'rigs'            => ['BMS#11' => 56520000],
            ],
            [
                'nomor_kontrak'   => 'SPHR00270C',
                'nama_kontrak'    => 'Kontrak Rig BMS#11 Periode 2022-2023',
                'klien'           => 'PT Pertamina Hulu Rokan (PHR)',
                'nilai_kontrak'   => 25205400000.00,
                'prov_sum_value'  => 5048734750.00,
                'tanggal_mulai'   => '2022-08-31',
                'tanggal_selesai' => '2023-08-30',
                'status'          => 'Expired',
                'remarks_eoc'     => 'EOC',
                'rigs'            => ['BMS#11' => 67000000],
            ],
            [
                'nomor_kontrak'   => 'SPHR00749C',
                'nama_kontrak'    => 'Kontrak Rig BMS#11 Periode 2023-2025',
                'klien'           => 'PT Pertamina Hulu Rokan (PHR)',
                'nilai_kontrak'   => 43451554575.00,
                'prov_sum_value'  => 2953800000.00,
                'tanggal_mulai'   => '2023-09-02',
                'tanggal_selesai' => '2025-03-01',
                'status'          => 'Akan Habis',
                'remarks_eoc'     => '18 January 2025 EOC',
                'rigs'            => ['BMS#11' => 89700000],
            ],
            [
                'nomor_kontrak'   => 'C1776992/39PHR20-0228/SPHR00216C',
                'nama_kontrak'    => 'Kontrak Rig BMS#06 Periode 2021-2022',
                'klien'           => 'PT Pertamina Hulu Rokan (PHR)',
                'nilai_kontrak'   => 19519020000.00,
                'prov_sum_value'  => 0.00,
                'tanggal_mulai'   => '2021-08-09',
                'tanggal_selesai' => '2022-07-09',
                'status'          => 'Expired',
                'remarks_eoc'     => 'EOC',
                'rigs'            => ['BMS#06' => 56520000],
            ],
            [
                'nomor_kontrak'   => 'SPHR00269C',
                'nama_kontrak'    => 'Kontrak Rig BMS#06 Periode 2022-2023',
                'klien'           => 'PT Pertamina Hulu Rokan (PHR)',
                'nilai_kontrak'   => 25205400000.00,
                'prov_sum_value'  => 2698605600.00,
                'tanggal_mulai'   => '2022-08-17',
                'tanggal_selesai' => '2023-08-16',
                'status'          => 'Expired',
                'remarks_eoc'     => 'EOC',
                'rigs'            => ['BMS#06' => 67000000],
            ],
            [
                'nomor_kontrak'   => 'SPHR00748C',
                'nama_kontrak'    => 'Kontrak Rig BMS#06 Periode 2023-2025',
                'klien'           => 'PT Pertamina Hulu Rokan (PHR)',
                'nilai_kontrak'   => 43451554575.00,
                'prov_sum_value'  => 2646000000.00,
                'tanggal_mulai'   => '2023-09-02',
                'tanggal_selesai' => '2025-03-01',
                'status'          => 'Akan Habis',
                'remarks_eoc'     => 'EOC 11 January 2025',
                'rigs'            => ['BMS#06' => 89700000],
            ],
            [
                'nomor_kontrak'   => 'SPHR00235C',
                'nama_kontrak'    => 'Kontrak Rig BMS#17 Periode 2022-2025',
                'klien'           => 'PT Pertamina Hulu Rokan (PHR)',
                'nilai_kontrak'   => 65952002424.00,
                'prov_sum_value'  => 0.00,
                'tanggal_mulai'   => '2022-08-05',
                'tanggal_selesai' => '2025-03-04',
                'status'          => 'Akan Habis',
                'remarks_eoc'     => 'EOC 10 Maret 2025',
                'rigs'            => ['BMS#17' => 74762000],
            ],
            [
                'nomor_kontrak'   => 'SPHR00108C',
                'nama_kontrak'    => 'Kontrak Rig Package BMS#07, 15, 18',
                'klien'           => 'PT Pertamina Hulu Rokan (PHR)',
                'nilai_kontrak'   => 360850537440.00,
                'prov_sum_value'  => 5992651000.00,
                'tanggal_mulai'   => '2022-06-02',
                'tanggal_selesai' => '2026-08-01',
                'status'          => 'Aktif',
                'remarks_eoc'     => 'Kontrak Baru',
                'rigs'            => ['BMS#07' => 88197000, 'BMS#15' => 88197000, 'BMS#18' => 78197000],
            ],
            [
                'nomor_kontrak'   => 'SPHR00586C',
                'nama_kontrak'    => 'Kontrak Rig BMS#01 Periode 2023-2025',
                'klien'           => 'PT Pertamina Hulu Rokan (PHR)',
                'nilai_kontrak'   => 63087134687.00,
                'prov_sum_value'  => 1575000000.00,
                'tanggal_mulai'   => '2023-01-09',
                'tanggal_selesai' => '2025-07-07',
                'status'          => 'Aktif',
                'remarks_eoc'     => '',
                'rigs'            => ['BMS#01' => 77984000],
            ],
            [
                'nomor_kontrak'   => 'SPHR00576A',
                'nama_kontrak'    => 'Kontrak Rig BMS#19 Multi-Year 2023-2028',
                'klien'           => 'PT Pertamina Hulu Rokan (PHR)',
                'nilai_kontrak'   => 151351612500.00,
                'prov_sum_value'  => 13759237500.00,
                'tanggal_mulai'   => '2023-12-13',
                'tanggal_selesai' => '2028-12-10',
                'status'          => 'Aktif',
                'remarks_eoc'     => '',
                'rigs'            => ['BMS#19' => 81500000],
            ],
            [
                'nomor_kontrak'   => 'SPHR01003C',
                'nama_kontrak'    => 'Kontrak Rig BMS#20 Multi-Year 2024-2029',
                'klien'           => 'PT Pertamina Hulu Rokan (PHR)',
                'nilai_kontrak'   => 256250775000.00,
                'prov_sum_value'  => 23295525000.00,
                'tanggal_mulai'   => '2024-11-05',
                'tanggal_selesai' => '2029-11-04',
                'status'          => 'Aktif',
                'remarks_eoc'     => '',
                'rigs'            => ['BMS#20' => 135000000],
            ],
            [
                'nomor_kontrak'   => 'SPHR01095C',
                'nama_kontrak'    => 'Kontrak Paket Heavy Workover BMS#02, 03, 08',
                'klien'           => 'PT Pertamina Hulu Rokan (PHR)',
                'nilai_kontrak'   => 370279800000.00,
                'prov_sum_value'  => 33661800000.00,
                'tanggal_mulai'   => '2025-02-08',
                'tanggal_selesai' => '2028-02-08',
                'status'          => 'Aktif',
                'remarks_eoc'     => '',
                'rigs'            => ['BMS#02' => 108000000, 'BMS#03' => 108000000, 'BMS#08' => 105000000],
            ],
            [
                'nomor_kontrak'   => 'SPHR01071C',
                'nama_kontrak'    => 'Kontrak Rig BMS#21 Multi-Year 2025-2030',
                'klien'           => 'PT Pertamina Hulu Rokan (PHR)',
                'nilai_kontrak'   => 151348236000.00,
                'prov_sum_value'  => 5821086000.00,
                'tanggal_mulai'   => '2025-03-15',
                'tanggal_selesai' => '2030-03-14',
                'status'          => 'Aktif',
                'remarks_eoc'     => '',
                'rigs'            => ['BMS#21' => 86200000],
            ],
            [
                'nomor_kontrak'   => 'SPHR01067C',
                'nama_kontrak'    => 'Kontrak Rig BMS#06 Multi-Year 2025-2030',
                'klien'           => 'PT Pertamina Hulu Rokan (PHR)',
                'nilai_kontrak'   => 235066535000.00,
                'prov_sum_value'  => 21369685000.00,
                'tanggal_mulai'   => '2025-03-31',
                'tanggal_selesai' => '2030-03-30',
                'status'          => 'Aktif',
                'remarks_eoc'     => '',
                'rigs'            => ['BMS#06' => 123000000],
            ],
            [
                'nomor_kontrak'   => 'SPHR01002C',
                'nama_kontrak'    => 'Kontrak Rig BMS#05 Multi-Year 2025-2030',
                'klien'           => 'PT Pertamina Hulu Rokan (PHR)',
                'nilai_kontrak'   => 243494900000.00,
                'prov_sum_value'  => 22135900000.00,
                'tanggal_mulai'   => '2025-03-20',
                'tanggal_selesai' => '2030-03-19',
                'status'          => 'Aktif',
                'remarks_eoc'     => '',
                'rigs'            => ['BMS#05' => 128000000],
            ],
            [
                'nomor_kontrak'   => 'SPHR01097C',
                'nama_kontrak'    => 'Kontrak Rig BMS#03A Multi-Year 2025-2028',
                'klien'           => 'PT Pertamina Hulu Rokan (PHR)',
                'nilai_kontrak'   => 113648150000.00,
                'prov_sum_value'  => 10331650000.00,
                'tanggal_mulai'   => '2025-05-10',
                'tanggal_selesai' => '2028-05-09',
                'status'          => 'Aktif',
                'remarks_eoc'     => '',
                'rigs'            => ['BMS#03A' => 98000000],
            ],
            [
                'nomor_kontrak'   => 'SPHR01096C',
                'nama_kontrak'    => 'Kontrak Rig BMS#17 Multi-Year 2025-2028',
                'klien'           => 'PT Pertamina Hulu Rokan (PHR)',
                'nilai_kontrak'   => 119474850000.00,
                'prov_sum_value'  => 10861350000.00,
                'tanggal_mulai'   => '2025-05-09',
                'tanggal_selesai' => '2028-05-08',
                'status'          => 'Aktif',
                'remarks_eoc'     => '',
                'rigs'            => ['BMS#17' => 103000000],
            ],
            [
                'nomor_kontrak'   => 'SPHR00797A',
                'nama_kontrak'    => 'Kontrak Rig Package BMS#10, 11, 16 Periode 2026-2029',
                'klien'           => 'PT Pertamina Hulu Rokan (PHR)',
                'nilai_kontrak'   => 464481600000.00,
                'prov_sum_value'  => 42225600000.00,
                'tanggal_mulai'   => '2026-04-10',
                'tanggal_selesai' => '2029-03-17',
                'status'          => 'Aktif',
                'remarks_eoc'     => '',
                'rigs'            => ['BMS#10' => 141000000, 'BMS#11' => 141000000, 'BMS#16' => 141000000],
            ],
        ];

        $kontrakIdMap = [];
        foreach ($contracts as $c) {
            $existing = $db->table('kontrak')->where('nomor_kontrak', $c['nomor_kontrak'])->get()->getRowArray();
            if ($existing) {
                $kontrakId = (int)$existing['id'];
                $db->table('kontrak')->where('id', $kontrakId)->update([
                    'nama_kontrak'   => $c['nama_kontrak'],
                    'nilai_kontrak'  => $c['nilai_kontrak'],
                    'prov_sum_value' => $c['prov_sum_value'],
                    'tanggal_mulai'  => $c['tanggal_mulai'],
                    'tanggal_selesai'=> $c['tanggal_selesai'],
                    'status'         => $c['status'],
                    'remarks_eoc'    => $c['remarks_eoc'],
                    'updated_at'     => date('Y-m-d H:i:s'),
                ]);
            } else {
                $db->table('kontrak')->insert([
                    'nomor_kontrak'   => $c['nomor_kontrak'],
                    'nama_kontrak'    => $c['nama_kontrak'],
                    'klien'           => $c['klien'],
                    'nilai_kontrak'   => $c['nilai_kontrak'],
                    'prov_sum_value'  => $c['prov_sum_value'],
                    'tanggal_mulai'   => $c['tanggal_mulai'],
                    'tanggal_selesai' => $c['tanggal_selesai'],
                    'status'          => $c['status'],
                    'remarks_eoc'     => $c['remarks_eoc'],
                    'created_at'      => date('Y-m-d H:i:s'),
                    'updated_at'      => date('Y-m-d H:i:s'),
                ]);
                $kontrakId = $db->insertID();
            }
            $kontrakIdMap[$c['nomor_kontrak']] = $kontrakId;

            // Pasangkan Rig ke kontrak
            foreach ($c['rigs'] as $rKode => $rOdr) {
                $rId = $rigMap[$rKode] ?? null;
                if ($rId) {
                    $existKr = $db->table('kontrak_rig')
                        ->where('kontrak_id', $kontrakId)
                        ->where('rig_id', $rId)
                        ->get()->getRowArray();
                    if (!$existKr) {
                        $db->table('kontrak_rig')->insert([
                            'kontrak_id'      => $kontrakId,
                            'rig_id'          => $rId,
                            'odr'             => $rOdr,
                            'tanggal_mulai'   => $c['tanggal_mulai'],
                            'tanggal_selesai' => $c['tanggal_selesai'],
                            'status'          => ($c['status'] === 'Expired') ? 'Expired' : 'Aktif',
                            'created_at'      => date('Y-m-d H:i:s'),
                            'updated_at'      => date('Y-m-d H:i:s'),
                        ]);
                    } else {
                        $db->table('kontrak_rig')->where('id', $existKr['id'])->update([
                            'odr'             => $rOdr,
                            'status'          => ($c['status'] === 'Expired') ? 'Expired' : 'Aktif',
                            'updated_at'      => date('Y-m-d H:i:s'),
                        ]);
                    }
                }
            }
        }

        // 2. Data Baseline Tab 1 (Contract Value Status Period Sept 2026)
        $baselineData = [
            // Kontrak Aktif Utama
            ['SPHR01095C', 'BMS#02', 174955693988.83, 149668963281.00, 3741618229.00, 33661800000.00, 11904203363.83, ''],
            ['SPHR01095C', 'BMS#03', 0.00, 0.00, 0.00, 0.00, 0.00, ''],
            ['SPHR01095C', 'BMS#08', 0.00, 0.00, 0.00, 0.00, 0.00, ''],
            ['SPHR01002C', 'BMS#05', 58102399999.81, 50136266667.00, 3085600000.00, 22135900000.00, 0.00, ''],
            ['SPHR01067C', 'BMS#06', 64675685375.00, 53655129124.00, 2802259375.00, 21369685000.00, 8884551000.00, ''],
            ['SPHR00108C', 'BMS#07', 357924816263.60, 342896548351.00, 5022182159.00, 5992651000.00, 9144431974.65, ''],
            ['SPHR00108C', 'BMS#15', 0.00, 0.00, 0.00, 0.00, 0.00, ''],
            ['SPHR00108C', 'BMS#18', 0.00, 0.00, 0.00, 0.00, 0.00, ''],
            ['SPHR00104C', 'BMS#16', 325857359238.08, 325857359156.00, 1806432567.00, 0.00, 0.00, 'kontrak Baru'],
            ['SPHR00104C', 'BMS#09', 0.00, 0.00, 0.00, 0.00, 0.00, 'kontrak Baru'],
            ['SPHR00104C', 'BMS#10', 0.00, 0.00, 0.00, 0.00, 0.00, ''],
            ['SPHR01097C', 'BMS#03A', 42503713541.54, 35842354163.00, 2889136459.00, 10331650000.00, 4726500000.00, ''],
            ['SPHR01096C', 'BMS#17', 43350690416.88, 37686707915.00, 4324614583.00, 10861350000.00, 733796666.67, ''],
            ['SPHR00576A', 'BMS#19', 73179109374.76, 68128927600.00, 3442155470.00, 13759237500.00, 4563750000.00, ''],
            ['SPHR01003C', 'BMS#20', 79649929374.96, 68757890313.00, 2318906250.00, 23295525000.00, 148820000.00, ''],
            ['SPHR01071C', 'BMS#21', 43744447916.82, 38429243330.00, 3507113021.00, 5821086000.00, 4608750000.00, ''],
            ['SPHR00797A', 'BMS#10', 80112219270.84, 55188283324.00, 15951771352.00, 42225600000.00, 2835000000.00, ''],
            ['SPHR00797A', 'BMS#11', 0.00, 0.00, 0.00, 0.00, 0.00, ''],
            ['SPHR00797A', 'BMS#16', 0.00, 0.00, 0.00, 0.00, 0.00, ''],
            ['SPHR00586C', 'BMS#01', 62290841644.64, 62290841640.00, 285338000.00, 0.00, 0.00, ''],
        ];

        foreach ($baselineData as $b) {
            [$nKontrak, $rKode, $invVal, $invPay, $payMonth, $pvPagu, $pvInv, $remEoc] = $b;
            $kId = $kontrakIdMap[$nKontrak] ?? null;
            $rId = $rigMap[$rKode] ?? null;
            if ($kId && $rId) {
                $db->table('kontrak_baseline_invoicing')->replace([
                    'kontrak_id'               => $kId,
                    'rig_id'                   => $rId,
                    'baseline_invoice_value'   => $invVal,
                    'baseline_invoice_payment' => $invPay,
                    'payment_this_month'       => $payMonth,
                    'prov_sum_pagu'            => $pvPagu,
                    'prov_sum_invoice'         => $pvInv,
                    'remarks_eoc'              => $remEoc,
                    'created_at'               => date('Y-m-d H:i:s'),
                    'updated_at'               => date('Y-m-d H:i:s'),
                ]);
            }
        }

        // 3. Data Revenue Bulanan September 2026 (Tab 3: Summary Revenue)
        $revenueData = [
            ['SPHR01095C', 'BMS#02', '01-12 Sept 2026', 1046025000.00, '12-22 Sept 2026', 1032468750.00, '12-30 Sept 2026', 844425000.00, null, 0, null, 0, null, 0, 2922918750.00],
            ['SPHR01095C', 'BMS#03', '01-09 Sept 2026', 882000000.00, '01-09 Sept 2026', 882000000.00, '09-19 Sept 2026', 998156250.00, '19-30 Sept 2026', 1071337500.00, null, 0, null, 0, 3833493750.00],
            ['SPHR01095C', 'BMS#08', '01-01 Sept 2026', 65625000.00, '01-10 Sept 2026', 877406250.00, '10-15 Sept 2026', 462710937.50, '15-30 Sept 2026', 1638492187.50, null, 0, null, 0, 3044234375.00],
            ['SPHR01002C', 'BMS#05', '01-02 Sept 2026', 128000000.00, '02-11 Sept 2026', 1060133333.33, '11-20 Sept 2026', 1054000000.00, '20-30 Sept 2026', 1205733333.33, null, 0, null, 0, 3447866666.66],
            ['SPHR00797A', 'BMS#10', '01-01 Sept 2026', 123742188.00, '01-12 Sept 2026', 1348753125.00, '12-21 Sept 2026', 1142100000.00, '21-30 Sept 2026', 1225595312.50, null, 0, null, 0, 3840190625.50],
            ['SPHR00797A', 'BMS#11', '01-01 Sept 2026', 115507813.00, '01-12 Sept 2026', 1406079166.67, '12-21 Sept 2026', 1128146875.00, '21-30 Sept 2026', 1268926562.50, null, 0, null, 0, 3918660417.17],
            ['SPHR00797A', 'BMS#16', '01-01 Sept 2026', 70500000.00, '01-11 Sept 2026', 1347137500.00, '11-21 Sept 2026', 1314755208.33, '21-30 Sept 2026', 1181535937.50, null, 0, null, 0, 3913928645.83],
            ['SPHR01097C', 'BMS#03A', '01-01 Sept 2026', 24244791.67, '01-12 Sept 2026', 964023958.33, '12-21 Sept 2026', 756845833.33, '21-30 Sept 2026', 781090625.00, null, 0, null, 0, 2526205208.33],
            ['SPHR01067C', 'BMS#06', '01-01 Sept 2026', 80078125.00, '01-12 Sept 2026', 1164784375.00, '12-21 Sept 2026', 1004500000.00, '21-30 Sept 2026', 1097134375.00, null, 0, null, 0, 3346496875.00],
            ['SPHR00235C', 'BMS#17', '01-01 Sept 2026', 49354166.67, '01-12 Sept 2026', 1035364583.34, '12-23 Sept 2026', 993467187.51, '23-30 Sept 2026', 727866666.67, null, 0, null, 0, 2806052604.19],
            ['SPHR00108C', 'BMS#15', '01-07 Sept 2026', 491592265.63, '07-08 Sept 2026', 96971625.00, null, 0, null, 0, null, 0, null, 0, 588563890.63],
            ['SPHR00108C', 'BMS#07', '01-01 Sept 2026', 67985187.50, '01-09 Sept 2026', 582008328.13, '09-30 Sept 2026', 1822462384.38, null, 0, null, 0, null, 0, 2472455900.00],
            ['SPHR00108C', 'BMS#18', '01-01 Sept 2026', 52131333.33, '01-04 Sept 2026', 207507143.23, '04-05 Sept 2026', 70866031.25, null, 0, null, 0, null, 0, 330504507.81],
            ['SPHR00576A', 'BMS#19', '01-02 Sept 2026', 128829427.08, '02-11 Sept 2026', 657221093.75, '11-21 Sept 2026', 716435937.50, '21-30 Sept 2026', 676704687.50, null, 0, null, 0, 2179191145.83],
            ['SPHR01003C', 'BMS#20', '01-02 Sept 2026', 199687500.00, '02-12 Sept 2026', 1187507812.50, '12-21 Sept 2026', 1093078125.00, '21-30 Sept 2026', 1123312500.00, null, 0, null, 0, 3603585937.50],
            ['SPHR01071C', 'BMS#21', '01-02 Sept 2026', 115337395.83, '02-11 Sept 2026', 702619791.67, '11-21 Sept 2026', 750433854.17, '21-30 Sept 2026', 731128645.84, null, 0, null, 0, 2299519687.51],
        ];

        foreach ($revenueData as $rd) {
            $kId = $kontrakIdMap[$rd[0]] ?? null;
            $rId = $rigMap[$rd[1]] ?? null;
            if ($kId && $rId) {
                $db->table('invoice_revenue_monthly')->insert([
                    'bulan'             => 9,
                    'tahun'             => 2026,
                    'kontrak_id'        => $kId,
                    'rig_id'            => $rId,
                    'period_1_range'    => $rd[2],
                    'period_1_amount'   => $rd[3],
                    'period_2_range'    => $rd[4],
                    'period_2_amount'   => $rd[5],
                    'period_3_range'    => $rd[6],
                    'period_3_amount'   => $rd[7],
                    'period_4_range'    => $rd[8],
                    'period_4_amount'   => $rd[9],
                    'period_5_range'    => $rd[10],
                    'period_5_amount'   => $rd[11],
                    'period_6_range'    => $rd[12],
                    'period_6_amount'   => $rd[13],
                    'total_est_invoice' => $rd[14],
                    'keterangan'        => 'Rekapitulasi Revenue September 2026',
                    'created_at'        => date('Y-m-d H:i:s'),
                    'updated_at'        => date('Y-m-d H:i:s'),
                ]);
            }
        }

        // 4. Data Provisional Sum Items (Tab 4: Prov. Sum Value Status)
        $provSumItems = [
            ['SPHR00236C', 'BMS#02', 'Bug Blower', 0, 0, 132000, 'Daily Lump sum', '31 July 2022 - 08 Aug 2024', '2024-08-08', 'Item standar'],
            ['SPHR00236C', 'BMS#02', 'CCTV Camp Crew', 0, 0, 5000000, 'Daily Lump sum', '31 July 2022 - 08 Feb 2025', '2025-02-08', 'Camp Facility & Crew'],
            ['SPHR00236C', 'BMS#02', 'Lowbed trailer + Dozer', 5913000000, 4552200000, 8100000, 'Daily Lump sum', '2025-04-03', '2025-04-10', 'Heavy Equipment'],
            ['SPHR00747C', 'BMS#05', 'Two Man Sleeper', 2640600000, 2532600000, 5400000, 'Daily Lump sum', '02 Sept 2023 - 01 Jan 2025', '2025-01-01', 'Camp Facilities'],
            ['SPHR00747C', 'BMS#05', 'Dozer (3 Opr & Swamper) & Prime Mover', 8694000000, 7590000000, 23000000, 'Daily Lump sum', '02 Sept 2023 - 01 Jan 2025', '2025-01-01', 'Heavy Equipment'],
            ['SPHR00267C', 'BMS#03A', 'Foco Truck 8 Ton', 3073877500, 3065291250, 3900000, 'Daily Lump sum', '16 Aug 2022 - 8 Aug 2023', '2023-08-08', 'Foco & Vacuum Truck'],
            ['SPHR00755C', 'BMS#03A', 'Tandem Truck', 2438000000, 2012500000, 11500000, 'Daily Lump sum', '31 Aug 2024 - 28 Feb 2025', '2025-02-28', 'Tandem Equipment'],
            ['SPHR00108C', 'BMS#07', 'Mud Gas Separator (MGS)', 5992651000, 9144431974, 2800000, 'Actual usage', '08 July 2022 - 11 May 2025', '2025-05-11', 'MGS & BOPE Support'],
            ['SPHR00104C', 'BMS#16', '3 Unit Dozer & 2 Unit Lowbed', 29389250000, 26107075000, 16500000, 'Daily Lump sum', '16 Feb 2024 - 21 Dec 2024', '2025-01-11', 'Dozer & Lowbed Moving'],
            ['SPHR01095C', 'BMS#02', 'Dozer & Lowbed Trailer SPHR01095C', 33661800000, 11904203363, 11000000, 'Daily Lump sum', '08 Feb 2025 - 08 Feb 2028', '2028-02-08', 'Heavy Equipment Package'],
        ];

        foreach ($provSumItems as $psi) {
            $kId = $kontrakIdMap[$psi[0]] ?? null;
            $rId = $rigMap[$psi[1]] ?? null;
            if ($kId && $rId) {
                $db->table('provisional_sum_items')->insert([
                    'kontrak_id'         => $kId,
                    'rig_id'             => $rId,
                    'item_wo'            => $psi[2],
                    'pagu_item'          => $psi[3],
                    'invoice_value'      => $psi[4],
                    'charge_rate'        => $psi[5],
                    'charge_type'        => $psi[6],
                    'periode_pemakaian'  => $psi[7],
                    'target_date_finish' => $psi[8],
                    'status'             => 'Aktif',
                    'note'               => $psi[9],
                    'created_at'         => date('Y-m-d H:i:s'),
                    'updated_at'         => date('Y-m-d H:i:s'),
                ]);
            }
        }

        // 5. Data Sample Pipeline Penagihan Berjalan (Tab 2: Proses Invoice Berjalan)
        $samplePipelines = [
            ['SPHR01095C', 'BMS#02', '01-12 Sept 2026', '2026-09-01', '2026-09-12', 'ODR Operation', 1046025000.00, 'Verifikasi CA', 3, null, 'Dalam verifikasi lapangan'],
            ['SPHR01095C', 'BMS#02', '12-22 Sept 2026', '2026-09-12', '2026-09-22', 'ODR Operation', 1032468750.00, 'Prepare to CA', 1, null, 'Penyusunan berkas BA'],
            ['SPHR01095C', 'BMS#03', '01-09 Sept 2026', '2026-09-01', '2026-09-09', 'ODR Operation', 882000000.00, 'BAST', 5, null, 'Tanda tangan BAST selesai'],
            ['SPHR01002C', 'BMS#05', '01-02 Sept 2026', '2026-09-01', '2026-09-02', 'ODR Operation', 128000000.00, 'Sudah Dibayar', 12, '2026-09-25', 'Lunas masuk rekening'],
            ['SPHR01067C', 'BMS#06', '01-12 Sept 2026', '2026-09-01', '2026-09-12', 'ODR Operation', 1164784375.00, 'Finance JKT', 8, null, 'Proses verifikasi Finance Jakarta'],
            ['SPHR00108C', 'BMS#07', '01-09 Sept 2026', '2026-09-01', '2026-09-09', 'ODR Operation', 582008328.13, 'SP3', 6, null, 'Penerbitan SP3'],
            ['SPHR00797A', 'BMS#10', '01-12 Sept 2026', '2026-09-01', '2026-09-12', 'ODR Operation', 1348753125.00, 'SAP', 4, null, 'Input dokumen SAP'],
        ];

        foreach ($samplePipelines as $sp) {
            $kId = $kontrakIdMap[$sp[0]] ?? null;
            $rId = $rigMap[$sp[1]] ?? null;
            if ($kId && $rId) {
                $db->table('invoice_pipeline')->insert([
                    'kontrak_id'        => $kId,
                    'rig_id'            => $rId,
                    'periode_label'     => $sp[2],
                    'tanggal_mulai'     => $sp[3],
                    'tanggal_selesai'   => $sp[4],
                    'item_type'         => $sp[5],
                    'nominal'           => $sp[6],
                    'tahap'             => $sp[7],
                    'durasi_hari_kerja' => $sp[8],
                    'tanggal_bayar'     => $sp[9],
                    'remark'            => $sp[10],
                    'created_at'        => date('Y-m-d H:i:s'),
                    'updated_at'        => date('Y-m-d H:i:s'),
                ]);
            }
        }
    }
}
