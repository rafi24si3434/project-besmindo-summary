<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateMasterKontrakAndBobotTables extends Migration
{
    public function up()
    {
        // 1. Tabel master_kontrak / kontrak
        if (!$this->db->tableExists('kontrak')) {
            $this->forge->addField([
                'id' => [
                    'type'           => 'INT',
                    'constraint'     => 10,
                    'unsigned'       => true,
                    'auto_increment' => true,
                ],
                'nomor_kontrak' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 100,
                ],
                'nama_kontrak' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 255,
                ],
                'klien' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 100,
                    'default'    => 'PT Pertamina Hulu Rokan (PHR)',
                ],
                'tanggal_mulai' => [
                    'type' => 'DATE',
                ],
                'tanggal_selesai' => [
                    'type' => 'DATE',
                ],
                'status' => [
                    'type'       => 'ENUM',
                    'constraint' => ['Aktif', 'Akan Habis', 'Expired', 'Ditutup'],
                    'default'    => 'Aktif',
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
            $this->forge->addKey('status');
            $this->forge->createTable('kontrak', true);
        }

        // 2. Tabel pivot kontrak_rig (1 kontrak bisa banyak rig)
        if (!$this->db->tableExists('kontrak_rig')) {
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
                'odr' => [
                    'type'       => 'BIGINT',
                    'constraint' => 20,
                    'default'    => 0,
                ],
                'tanggal_mulai' => [
                    'type' => 'DATE',
                    'null' => true,
                ],
                'tanggal_selesai' => [
                    'type' => 'DATE',
                    'null' => true,
                ],
                'status' => [
                    'type'       => 'ENUM',
                    'constraint' => ['Aktif', 'Akan Habis', 'Expired', 'Non-Aktif'],
                    'default'    => 'Aktif',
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
            $this->forge->addKey('kontrak_id');
            $this->forge->addKey('rig_id');
            $this->forge->createTable('kontrak_rig', true);
        }

        // 3. Tabel kontrak_history (Riwayat Addendum, Perubahan ODR, & Penugasan Rig)
        if (!$this->db->tableExists('kontrak_history')) {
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
                    'null'       => true,
                ],
                'rig_id' => [
                    'type'       => 'INT',
                    'constraint' => 10,
                    'unsigned'   => true,
                    'null'       => true,
                ],
                'tipe_perubahan' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 50,
                ],
                'judul' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 255,
                ],
                'nilai_lama' => [
                    'type' => 'TEXT',
                    'null' => true,
                ],
                'nilai_baru' => [
                    'type' => 'TEXT',
                    'null' => true,
                ],
                'keterangan' => [
                    'type' => 'TEXT',
                    'null' => true,
                ],
                'user_id' => [
                    'type'       => 'INT',
                    'constraint' => 10,
                    'unsigned'   => true,
                    'null'       => true,
                ],
                'created_at' => [
                    'type' => 'DATETIME',
                    'null' => true,
                ],
            ]);
            $this->forge->addKey('id', true);
            $this->forge->addKey('kontrak_id');
            $this->forge->addKey('tipe_perubahan');
            $this->forge->createTable('kontrak_history', true);
        }

        // 4. Tabel master_bobot (Pengaturan Bobot SBWC & Unpaid)
        if (!$this->db->tableExists('master_bobot')) {
            $this->forge->addField([
                'id' => [
                    'type'           => 'INT',
                    'constraint'     => 10,
                    'unsigned'       => true,
                    'auto_increment' => true,
                ],
                'kategori_id' => [
                    'type'       => 'INT',
                    'constraint' => 10,
                    'unsigned'   => true,
                ],
                'kode' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 50,
                ],
                'nama' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 150,
                ],
                'tipe' => [
                    'type'       => 'ENUM',
                    'constraint' => ['SBWC', 'UNPAID'],
                    'default'    => 'SBWC',
                ],
                'bobot_persen' => [
                    'type'       => 'DECIMAL',
                    'constraint' => '5,2',
                    'default'    => 0.00,
                ],
                'keterangan' => [
                    'type' => 'TEXT',
                    'null' => true,
                ],
                'aktif' => [
                    'type'       => 'TINYINT',
                    'constraint' => 1,
                    'default'    => 1,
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
            $this->forge->addKey('kategori_id');
            $this->forge->addKey('tipe');
            $this->forge->createTable('master_bobot', true);
        }
    }

    public function down()
    {
        $this->forge->dropTable('master_bobot', true);
        $this->forge->dropTable('kontrak_history', true);
        $this->forge->dropTable('kontrak_rig', true);
        $this->forge->dropTable('kontrak', true);
    }
}
