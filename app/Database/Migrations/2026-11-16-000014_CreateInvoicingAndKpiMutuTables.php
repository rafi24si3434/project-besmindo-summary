<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateInvoicingAndKpiMutuTables extends Migration
{
    public function up()
    {
        // 1. Update rau_settings jika kolom kebijakan mutu belum ada
        if ($this->db->tableExists('rau_settings')) {
            $fieldsToAdd = [];
            if (!$this->db->fieldExists('target_reliability', 'rau_settings')) {
                $fieldsToAdd['target_reliability'] = [
                    'type'       => 'DECIMAL',
                    'constraint' => '5,2',
                    'default'    => 99.00,
                    'after'      => 'target_percent',
                ];
            }
            if (!$this->db->fieldExists('target_availability', 'rau_settings')) {
                $fieldsToAdd['target_availability'] = [
                    'type'       => 'DECIMAL',
                    'constraint' => '5,2',
                    'default'    => 98.00,
                    'after'      => 'target_reliability',
                ];
            }
            if (!$this->db->fieldExists('target_utilization', 'rau_settings')) {
                $fieldsToAdd['target_utilization'] = [
                    'type'       => 'DECIMAL',
                    'constraint' => '5,2',
                    'default'    => 90.00,
                    'after'      => 'target_availability',
                ];
            }
            if (!$this->db->fieldExists('max_unpaid_hours', 'rau_settings')) {
                $fieldsToAdd['max_unpaid_hours'] = [
                    'type'       => 'DECIMAL',
                    'constraint' => '5,2',
                    'default'    => 16.00,
                    'after'      => 'target_utilization',
                ];
            }
            if (!$this->db->fieldExists('max_lv_unpaid_hours', 'rau_settings')) {
                $fieldsToAdd['max_lv_unpaid_hours'] = [
                    'type'       => 'DECIMAL',
                    'constraint' => '5,2',
                    'default'    => 3.00,
                    'after'      => 'max_unpaid_hours',
                ];
            }
            if (!empty($fieldsToAdd)) {
                $this->forge->addColumn('rau_settings', $fieldsToAdd);
            }
            // Update default row 1 agar memiliki target kebijakan mutu
            $this->db->query("UPDATE rau_settings SET target_reliability = 99.00, target_availability = 98.00, target_utilization = 90.00, max_unpaid_hours = 16.00, max_lv_unpaid_hours = 3.00 WHERE id = 1");
        }

        // 2. Update kontrak jika kolom prov_sum_value dan remarks_eoc belum ada
        if ($this->db->tableExists('kontrak')) {
            $kontrakFields = [];
            if (!$this->db->fieldExists('prov_sum_value', 'kontrak')) {
                $kontrakFields['prov_sum_value'] = [
                    'type'       => 'DECIMAL',
                    'constraint' => '18,2',
                    'default'    => 0.00,
                    'after'      => 'nilai_kontrak',
                ];
            }
            if (!$this->db->fieldExists('remarks_eoc', 'kontrak')) {
                $kontrakFields['remarks_eoc'] = [
                    'type'       => 'VARCHAR',
                    'constraint' => 255,
                    'null'       => true,
                    'after'      => 'keterangan',
                ];
            }
            if (!empty($kontrakFields)) {
                $this->forge->addColumn('kontrak', $kontrakFields);
            }
        }

        // 3. Tabel invoice_pipeline (Tab 2: Alur Penagihan 7 Tahap)
        if (!$this->db->tableExists('invoice_pipeline')) {
            $this->forge->addField([
                'id' => [
                    'type'           => 'INT',
                    'constraint'     => 10,
                    'unsigned'       => true,
                    'auto_increment' => true,
                ],
                'kontrak_id' => [
                    'type'       => 'INT',
                    'constraint' => 10,
                    'unsigned'   => true,
                ],
                'rig_id' => [
                    'type'       => 'INT',
                    'constraint' => 10,
                    'unsigned'   => true,
                ],
                'periode_label' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 150,
                ],
                'tanggal_mulai' => [
                    'type' => 'DATE',
                    'null' => true,
                ],
                'tanggal_selesai' => [
                    'type' => 'DATE',
                    'null' => true,
                ],
                'item_type' => [
                    'type'       => 'ENUM',
                    'constraint' => ['ODR Operation', 'Provisional Sum / WO', 'Penyesuaian Tarif', 'Mobilisasi / Demobilisasi'],
                    'default'    => 'ODR Operation',
                ],
                'nominal' => [
                    'type'       => 'DECIMAL',
                    'constraint' => '18,2',
                    'default'    => 0.00,
                ],
                'tahap' => [
                    'type'       => 'ENUM',
                    'constraint' => ['Prepare to CA', 'Verifikasi CA', 'BAST', 'SAP', 'SP3', 'Finance JKT', 'Sudah Dibayar'],
                    'default'    => 'Prepare to CA',
                ],
                'durasi_hari_kerja' => [
                    'type'       => 'INT',
                    'constraint' => 5,
                    'default'    => 0,
                ],
                'tanggal_bayar' => [
                    'type' => 'DATE',
                    'null' => true,
                ],
                'remark' => [
                    'type' => 'TEXT',
                    'null' => true,
                ],
                'created_at' => [
                    'type' => 'DATETIME',
                    'null' => true,
                ],
                'updated_at' => [
                    'type' => 'DATETIME',
                    'null' => true,
                ],
            ]);
            $this->forge->addKey('id', true);
            $this->forge->addKey(['kontrak_id', 'rig_id']);
            $this->forge->addKey('tahap');
            $this->forge->createTable('invoice_pipeline', true);
        }

        // 4. Tabel invoice_revenue_monthly (Tab 3: Summary Revenue Bulanan per 6 Periode)
        if (!$this->db->tableExists('invoice_revenue_monthly')) {
            $this->forge->addField([
                'id' => [
                    'type'           => 'INT',
                    'constraint'     => 10,
                    'unsigned'       => true,
                    'auto_increment' => true,
                ],
                'bulan' => [
                    'type'       => 'INT',
                    'constraint' => 2,
                ],
                'tahun' => [
                    'type'       => 'INT',
                    'constraint' => 4,
                ],
                'kontrak_id' => [
                    'type'       => 'INT',
                    'constraint' => 10,
                    'unsigned'   => true,
                ],
                'rig_id' => [
                    'type'       => 'INT',
                    'constraint' => 10,
                    'unsigned'   => true,
                ],
                'period_1_range' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 50,
                    'null'       => true,
                ],
                'period_1_amount' => [
                    'type'       => 'DECIMAL',
                    'constraint' => '18,2',
                    'default'    => 0.00,
                ],
                'period_2_range' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 50,
                    'null'       => true,
                ],
                'period_2_amount' => [
                    'type'       => 'DECIMAL',
                    'constraint' => '18,2',
                    'default'    => 0.00,
                ],
                'period_3_range' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 50,
                    'null'       => true,
                ],
                'period_3_amount' => [
                    'type'       => 'DECIMAL',
                    'constraint' => '18,2',
                    'default'    => 0.00,
                ],
                'period_4_range' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 50,
                    'null'       => true,
                ],
                'period_4_amount' => [
                    'type'       => 'DECIMAL',
                    'constraint' => '18,2',
                    'default'    => 0.00,
                ],
                'period_5_range' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 50,
                    'null'       => true,
                ],
                'period_5_amount' => [
                    'type'       => 'DECIMAL',
                    'constraint' => '18,2',
                    'default'    => 0.00,
                ],
                'period_6_range' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 50,
                    'null'       => true,
                ],
                'period_6_amount' => [
                    'type'       => 'DECIMAL',
                    'constraint' => '18,2',
                    'default'    => 0.00,
                ],
                'total_est_invoice' => [
                    'type'       => 'DECIMAL',
                    'constraint' => '18,2',
                    'default'    => 0.00,
                ],
                'keterangan' => [
                    'type' => 'TEXT',
                    'null' => true,
                ],
                'created_at' => [
                    'type' => 'DATETIME',
                    'null' => true,
                ],
                'updated_at' => [
                    'type' => 'DATETIME',
                    'null' => true,
                ],
            ]);
            $this->forge->addKey('id', true);
            $this->forge->addKey(['bulan', 'tahun', 'rig_id']);
            $this->forge->createTable('invoice_revenue_monthly', true);
        }

        // 5. Tabel provisional_sum_items (Tab 4: Prov. Sum Value Status & Work Order Items)
        if (!$this->db->tableExists('provisional_sum_items')) {
            $this->forge->addField([
                'id' => [
                    'type'           => 'INT',
                    'constraint'     => 10,
                    'unsigned'       => true,
                    'auto_increment' => true,
                ],
                'kontrak_id' => [
                    'type'       => 'INT',
                    'constraint' => 10,
                    'unsigned'   => true,
                ],
                'rig_id' => [
                    'type'       => 'INT',
                    'constraint' => 10,
                    'unsigned'   => true,
                ],
                'item_wo' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 255,
                ],
                'pagu_item' => [
                    'type'       => 'DECIMAL',
                    'constraint' => '18,2',
                    'default'    => 0.00,
                ],
                'invoice_value' => [
                    'type'       => 'DECIMAL',
                    'constraint' => '18,2',
                    'default'    => 0.00,
                ],
                'charge_rate' => [
                    'type'       => 'DECIMAL',
                    'constraint' => '18,2',
                    'default'    => 0.00,
                ],
                'charge_type' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 50,
                    'default'    => 'Daily Lump sum',
                ],
                'periode_pemakaian' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 150,
                    'null'       => true,
                ],
                'target_date_finish' => [
                    'type' => 'DATE',
                    'null' => true,
                ],
                'status' => [
                    'type'       => 'ENUM',
                    'constraint' => ['Aktif', 'Selesai', 'Pending'],
                    'default'    => 'Aktif',
                ],
                'note' => [
                    'type' => 'TEXT',
                    'null' => true,
                ],
                'created_at' => [
                    'type' => 'DATETIME',
                    'null' => true,
                ],
                'updated_at' => [
                    'type' => 'DATETIME',
                    'null' => true,
                ],
            ]);
            $this->forge->addKey('id', true);
            $this->forge->addKey(['kontrak_id', 'rig_id']);
            $this->forge->createTable('provisional_sum_items', true);
        }

        // 6. Tabel kontrak_baseline_invoicing (Arsip Baseline Angka Excel September 2026)
        if (!$this->db->tableExists('kontrak_baseline_invoicing')) {
            $this->forge->addField([
                'id' => [
                    'type'           => 'INT',
                    'constraint'     => 10,
                    'unsigned'       => true,
                    'auto_increment' => true,
                ],
                'kontrak_id' => [
                    'type'       => 'INT',
                    'constraint' => 10,
                    'unsigned'   => true,
                ],
                'rig_id' => [
                    'type'       => 'INT',
                    'constraint' => 10,
                    'unsigned'   => true,
                ],
                'baseline_invoice_value' => [
                    'type'       => 'DECIMAL',
                    'constraint' => '18,2',
                    'default'    => 0.00,
                ],
                'baseline_invoice_payment' => [
                    'type'       => 'DECIMAL',
                    'constraint' => '18,2',
                    'default'    => 0.00,
                ],
                'payment_this_month' => [
                    'type'       => 'DECIMAL',
                    'constraint' => '18,2',
                    'default'    => 0.00,
                ],
                'prov_sum_pagu' => [
                    'type'       => 'DECIMAL',
                    'constraint' => '18,2',
                    'default'    => 0.00,
                ],
                'prov_sum_invoice' => [
                    'type'       => 'DECIMAL',
                    'constraint' => '18,2',
                    'default'    => 0.00,
                ],
                'remarks_eoc' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 255,
                    'null'       => true,
                ],
                'created_at' => [
                    'type' => 'DATETIME',
                    'null' => true,
                ],
                'updated_at' => [
                    'type' => 'DATETIME',
                    'null' => true,
                ],
            ]);
            $this->forge->addKey('id', true);
            $this->forge->addKey(['kontrak_id', 'rig_id']);
            $this->forge->createTable('kontrak_baseline_invoicing', true);
        }
    }

    public function down()
    {
        $this->forge->dropTable('kontrak_baseline_invoicing', true);
        $this->forge->dropTable('provisional_sum_items', true);
        $this->forge->dropTable('invoice_revenue_monthly', true);
        $this->forge->dropTable('invoice_pipeline', true);
        if ($this->db->tableExists('kontrak')) {
            if ($this->db->fieldExists('remarks_eoc', 'kontrak')) {
                $this->forge->dropColumn('kontrak', 'remarks_eoc');
            }
            if ($this->db->fieldExists('prov_sum_value', 'kontrak')) {
                $this->forge->dropColumn('kontrak', 'prov_sum_value');
            }
        }
    }
}
