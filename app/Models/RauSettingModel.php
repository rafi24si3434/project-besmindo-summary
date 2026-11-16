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
        'color_pass',
        'color_fail',
        'created_at',
        'updated_at',
    ];

    /**
     * Ambil konfigurasi target RAU aktif (Single Source of Truth)
     */
    public function getSetting(): array
    {
        $setting = $this->first();
        if (!$setting) {
            $default = [
                'target_percent' => 95.00,
                'color_pass'     => 'emerald',
                'color_fail'     => 'red',
                'created_at'     => date('Y-m-d H:i:s'),
                'updated_at'     => date('Y-m-d H:i:s'),
            ];
            $id = $this->insert($default);
            return array_merge(['id' => $id], $default);
        }
        return $setting;
    }

    /**
     * Simpan / perbarui konfigurasi target RAU
     */
    public function saveSetting(float $targetPercent, string $colorPass = 'emerald', string $colorFail = 'red'): bool
    {
        $existing = $this->first();
        $data = [
            'target_percent' => max(0.0, min(100.0, round($targetPercent, 2))),
            'color_pass'     => $colorPass ?: 'emerald',
            'color_fail'     => $colorFail ?: 'red',
            'updated_at'     => date('Y-m-d H:i:s'),
        ];

        if ($existing) {
            return (bool)$this->update($existing['id'], $data);
        }

        $data['created_at'] = date('Y-m-d H:i:s');
        return (bool)$this->insert($data);
    }
}
