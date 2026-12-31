<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Jam YEARLY MAINTENANCE (MTC) = non-billable, bukan UNPAID.
 * Kolom sumber sudah ada di daily_report_log.yearly_jam; migrasi ini hanya
 * menaikkan agregatnya ke parent sumur + summary bulanan agar bisa dilaporkan.
 */
class AddYearlyJamColumns extends Migration
{
    public function up(): void
    {
        foreach ([
            ['table' => 'daily_report', 'after' => 'total_dt', 'type' => 'DECIMAL', 'constraint' => '8,2'],
            ['table' => 'monthly_summary', 'after' => 'unpaid_jam', 'type' => 'DECIMAL', 'constraint' => '10,2'],
        ] as $col) {
            if (!$this->db->fieldExists('yearly_jam', $col['table'])) {
                $this->forge->addColumn($col['table'], [
                    'yearly_jam' => [
                        'type'       => $col['type'],
                        'constraint' => $col['constraint'],
                        'null'       => false,
                        'default'    => 0,
                        'after'      => $col['after'],
                    ],
                ]);
            }
        }

        // Backfill non-destruktif dari sumber kebenaran (daily_report_log).
        $this->db->query("UPDATE daily_report dr
            SET yearly_jam = (
                SELECT COALESCE(SUM(drl.yearly_jam), 0)
                FROM daily_report_log drl
                WHERE drl.daily_report_id = dr.id
            )");
    }

    public function down(): void
    {
        foreach (['daily_report', 'monthly_summary'] as $table) {
            if ($this->db->fieldExists('yearly_jam', $table)) {
                $this->forge->dropColumn($table, 'yearly_jam');
            }
        }
    }
}
