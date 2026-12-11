<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddCostCenterAndTimeToDailyReport extends Migration
{
    public function up(): void
    {
        $this->forge->addColumn('daily_report', [
            'cost_center'        => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true, 'after' => 'job_well'],
            'jam_mulai'          => ['type' => 'TIME', 'null' => true, 'after' => 'tanggal_mulai'],
            'jam_selesai'        => ['type' => 'TIME', 'null' => true, 'after' => 'tanggal_selesai'],
        ]);
    }

    public function down(): void
    {
        $this->forge->dropColumn('daily_report', ['cost_center', 'jam_mulai', 'jam_selesai']);
    }
}
