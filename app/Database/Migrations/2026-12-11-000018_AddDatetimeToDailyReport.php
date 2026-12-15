<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddDatetimeToDailyReport extends Migration
{
    public function up(): void
    {
        $this->forge->addColumn('daily_report', [
            'start_datetime' => ['type' => 'DATETIME', 'null' => true, 'after' => 'tanggal_mulai'],
            'end_datetime'   => ['type' => 'DATETIME', 'null' => true, 'after' => 'tanggal_selesai'],
        ]);

        $db = $this->db;
        // Hanya backfill saat jam memang tercatat; baris legacy tanpa jam dibiarkan NULL (bukan 00:00 palsu).
        $db->query("UPDATE daily_report
            SET start_datetime = TIMESTAMP(tanggal_mulai, jam_mulai)
            WHERE tanggal_mulai IS NOT NULL AND jam_mulai IS NOT NULL AND jam_mulai > '00:00:00'");
        $db->query("UPDATE daily_report
            SET end_datetime = TIMESTAMP(tanggal_selesai, jam_selesai)
            WHERE status_job = 'JOB COMPLETED' AND tanggal_selesai IS NOT NULL AND jam_selesai IS NOT NULL");
    }

    public function down(): void
    {
        $this->forge->dropColumn('daily_report', ['start_datetime', 'end_datetime']);
    }
}
