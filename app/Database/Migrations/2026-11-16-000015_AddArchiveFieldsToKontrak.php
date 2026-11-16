<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddArchiveFieldsToKontrak extends Migration
{
    public function up()
    {
        if ($this->db->tableExists('kontrak')) {
            $fieldsToAdd = [];
            if (!$this->db->fieldExists('is_archived', 'kontrak')) {
                $fieldsToAdd['is_archived'] = [
                    'type'       => 'TINYINT',
                    'constraint' => 1,
                    'default'    => 0,
                    'after'      => 'status',
                ];
            }
            if (!$this->db->fieldExists('archived_at', 'kontrak')) {
                $fieldsToAdd['archived_at'] = [
                    'type' => 'DATETIME',
                    'null' => true,
                    'after' => 'is_archived',
                ];
            }
            if (!$this->db->fieldExists('archive_reason', 'kontrak')) {
                $fieldsToAdd['archive_reason'] = [
                    'type'       => 'VARCHAR',
                    'constraint' => 255,
                    'null'       => true,
                    'after'      => 'archived_at',
                ];
            }
            if (!$this->db->fieldExists('archived_by', 'kontrak')) {
                $fieldsToAdd['archived_by'] = [
                    'type'       => 'INT',
                    'constraint' => 10,
                    'unsigned'   => true,
                    'null'       => true,
                    'after'      => 'archive_reason',
                ];
            }

            if (!empty($fieldsToAdd)) {
                $this->forge->addColumn('kontrak', $fieldsToAdd);
            }

            // Tambahkan index jika belum ada
            try {
                $this->db->query("ALTER TABLE kontrak ADD INDEX idx_is_archived (is_archived)");
            } catch (\Throwable $e) {
                // Ignore jika index sudah ada
            }

            // Auto-archive kontrak yang statusnya 'Ditutup' atau tanggal_selesai < CURDATE()
            $this->db->query("
                UPDATE kontrak 
                SET is_archived = 1, 
                    archived_at = COALESCE(archived_at, NOW()), 
                    archive_reason = COALESCE(archive_reason, 'Masa kontrak berakhir (Auto-Archive)') 
                WHERE status = 'Ditutup' OR tanggal_selesai < CURDATE()
            ");
        }
    }

    public function down()
    {
        if ($this->db->tableExists('kontrak')) {
            $cols = ['archived_by', 'archive_reason', 'archived_at', 'is_archived'];
            foreach ($cols as $c) {
                if ($this->db->fieldExists($c, 'kontrak')) {
                    $this->forge->dropColumn('kontrak', $c);
                }
            }
        }
    }
}
