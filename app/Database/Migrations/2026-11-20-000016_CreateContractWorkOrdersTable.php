<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateContractWorkOrdersTable extends Migration
{
    public function up()
    {
        if (!$this->db->tableExists('contract_work_orders')) {
            $this->forge->addField([
                'id' => [
                    'type'           => 'INT',
                    'constraint'     => 10,
                    'unsigned'       => true,
                    'auto_increment' => true,
                ],
                'contract_id' => [
                    'type'       => 'INT',
                    'constraint' => 10,
                    'unsigned'   => true,
                ],
                'rig_id' => [
                    'type'       => 'INT',
                    'constraint' => 10,
                    'unsigned'   => true,
                ],
                'wo_number' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 100,
                ],
                'item_name' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 255,
                ],
                'charge_type' => [
                    'type'       => 'ENUM',
                    'constraint' => ['daily_lump_sum', 'actual_usage'],
                    'default'    => 'daily_lump_sum',
                ],
                'unit_rate' => [
                    'type'       => 'DECIMAL',
                    'constraint' => '18,2',
                    'default'    => 0.00,
                ],
                'qty_days' => [
                    'type'       => 'DECIMAL',
                    'constraint' => '10,2',
                    'default'    => 0.00,
                ],
                'total_value' => [
                    'type'       => 'DECIMAL',
                    'constraint' => '18,2',
                    'default'    => 0.00,
                ],
                'start_date' => [
                    'type' => 'DATE',
                ],
                'end_date' => [
                    'type' => 'DATE',
                ],
                'status' => [
                    'type'       => 'ENUM',
                    'constraint' => ['draft', 'active', 'completed', 'cancelled'],
                    'default'    => 'active',
                ],
                'invoice_status' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 50,
                    'default'    => 'unbilled',
                ],
                'attachment_spk' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 255,
                    'null'       => true,
                ],
                'notes' => [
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
            $this->forge->addKey(['contract_id', 'rig_id']);
            $this->forge->addKey('status');
            $this->forge->addKey('wo_number');
            $this->forge->addKey(['start_date', 'end_date']);
            $this->forge->createTable('contract_work_orders', true);
        }

        // Tambah foreign key atau relasi pendukung di invoice_pipeline jika ada
        if ($this->db->tableExists('invoice_pipeline') && !$this->db->fieldExists('wo_id', 'invoice_pipeline')) {
            $this->forge->addColumn('invoice_pipeline', [
                'wo_id' => [
                    'type'       => 'INT',
                    'constraint' => 10,
                    'unsigned'   => true,
                    'null'       => true,
                    'after'      => 'rig_id',
                ],
            ]);
        }
    }

    public function down()
    {
        if ($this->db->tableExists('contract_work_orders')) {
            $this->forge->dropTable('contract_work_orders', true);
        }

        if ($this->db->tableExists('invoice_pipeline') && $this->db->fieldExists('wo_id', 'invoice_pipeline')) {
            $this->forge->dropColumn('invoice_pipeline', 'wo_id');
        }
    }
}
