<?php

namespace App\Models;

use CodeIgniter\Model;

class RauSettingModel extends Model
{
    protected $DBGroup       = 'default';
    protected $table         = 'rau_settings';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = [
        'target_percent',
        'target_reliability',
        'target_availability',
        'target_utilization',
        'max_unpaid_hours',
        'max_lv_unpaid_hours',
        'color_pass',
        'color_fail',
        'created_at',
        'updated_at',
    ];

    /**
     * Ambil konfigurasi target RAU & Kebijakan Mutu aktif (Single Source of Truth)
     */
    public function getSetting(): array
    {
        $setting = $this->first();
        if (!$setting) {
            $default = [
                'target_percent'      => 95.00,
                'target_reliability'  => 99.00,
                'target_availability' => 98.00,
                'target_utilization'  => 90.00,
                'max_unpaid_hours'    => 16.00,
                'max_lv_unpaid_hours' => 3.00,
                'color_pass'          => 'emerald',
                'color_fail'          => 'red',
                'created_at'          => date('Y-m-d H:i:s'),
                'updated_at'          => date('Y-m-d H:i:s'),
            ];
            $id = $this->insert($default);
            return array_merge(['id' => $id], $default);
        }

        // Pastikan fallback nilai default jika kolom belum terisi
        if (!isset($setting['target_reliability']) || (float)$setting['target_reliability'] <= 0) {
            $setting['target_reliability'] = 99.00;
        }
        if (!isset($setting['target_availability']) || (float)$setting['target_availability'] <= 0) {
            $setting['target_availability'] = 98.00;
        }
        if (!isset($setting['target_utilization']) || (float)$setting['target_utilization'] <= 0) {
            $setting['target_utilization'] = 90.00;
        }
        if (!isset($setting['max_unpaid_hours']) || (float)$setting['max_unpaid_hours'] <= 0) {
            $setting['max_unpaid_hours'] = 16.00;
        }
        if (!isset($setting['max_lv_unpaid_hours']) || (float)$setting['max_lv_unpaid_hours'] <= 0) {
            $setting['max_lv_unpaid_hours'] = 3.00;
        }

        return $setting;
    }

    /**
     * Simpan / perbarui konfigurasi target RAU & Kebijakan Mutu
     */
    public function saveSetting(
        float $targetPercent,
        string $colorPass = 'emerald',
        string $colorFail = 'red',
        float $targetReliability = 99.00,
        float $targetAvailability = 98.00,
        float $targetUtilization = 90.00,
        float $maxUnpaidHours = 16.00,
        float $maxLvUnpaidHours = 3.00
    ): bool {
        $existing = $this->first();
        $data = [
            'target_percent'      => max(0.0, min(100.0, round($targetPercent, 2))),
            'target_reliability'  => max(0.0, min(100.0, round($targetReliability, 2))),
            'target_availability' => max(0.0, min(100.0, round($targetAvailability, 2))),
            'target_utilization'  => max(0.0, min(100.0, round($targetUtilization, 2))),
            'max_unpaid_hours'    => max(0.0, round($maxUnpaidHours, 2)),
            'max_lv_unpaid_hours' => max(0.0, round($maxLvUnpaidHours, 2)),
            'color_pass'          => $colorPass ?: 'emerald',
            'color_fail'          => $colorFail ?: 'red',
            'updated_at'          => date('Y-m-d H:i:s'),
        ];

        if ($existing) {
            return (bool)$this->update($existing['id'], $data);
        }

        $data['created_at'] = date('Y-m-d H:i:s');
        return (bool)$this->insert($data);
    }
}
