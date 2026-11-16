<?php

namespace App\Models;

use CodeIgniter\Model;

class KontrakHistoryModel extends Model
{
    protected $DBGroup       = 'default';
    protected $table         = 'kontrak_history';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = [
        'kontrak_id',
        'rig_id',
        'nilai_kontrak',
        'tipe_perubahan',
        'judul',
        'nilai_lama',
        'nilai_baru',
        'keterangan',
        'user_id',
        'created_at',
    ];

    /**
     * Ambil seluruh riwayat perubahan / addendum untuk 1 kontrak
     */
    public function getHistoryByKontrak(int $kontrakId): array
    {
        return $this->db->table('kontrak_history kh')
            ->select('kh.*, k.nomor_kontrak, k.nilai_kontrak as kontrak_nilai_kontrak, u.nama, u.username, r.kode as kode_rig')
            ->join('kontrak k', 'k.id = kh.kontrak_id', 'left')
            ->join('users u', 'u.id = kh.user_id', 'left')
            ->join('rigs r', 'r.id = kh.rig_id', 'left')
            ->where('kh.kontrak_id', $kontrakId)
            ->orderBy('kh.id', 'DESC')
            ->get()->getResultArray();
    }

    /**
     * Ambil riwayat aktivitas kontrak terbaru secara sistemik
     */
    public function getRecentHistory(int $limit = 10): array
    {
        return $this->db->table('kontrak_history kh')
            ->select('kh.*, k.nomor_kontrak, k.nama_kontrak, k.nilai_kontrak as kontrak_nilai_kontrak, u.nama, u.username, r.kode as kode_rig')
            ->join('kontrak k', 'k.id = kh.kontrak_id', 'left')
            ->join('users u', 'u.id = kh.user_id', 'left')
            ->join('rigs r', 'r.id = kh.rig_id', 'left')
            ->orderBy('kh.id', 'DESC')
            ->limit($limit)
            ->get()->getResultArray();
    }

    /**
     * Ambil seluruh riwayat kontrak lengkap dengan detail untuk Tab Riwayat
     */
    public function getAllHistory(?int $kontrakId = null, ?int $rigId = null, int $limit = 200): array
    {
        $builder = $this->db->table('kontrak_history kh')
            ->select('kh.*, k.nomor_kontrak, k.nama_kontrak, k.nilai_kontrak as kontrak_nilai_kontrak, k.klien, u.nama as operator_nama, u.username, r.kode as kode_rig, r.nama_rig')
            ->join('kontrak k', 'k.id = kh.kontrak_id', 'left')
            ->join('users u', 'u.id = kh.user_id', 'left')
            ->join('rigs r', 'r.id = kh.rig_id', 'left')
            ->orderBy('kh.id', 'DESC');

        if ($kontrakId) {
            $builder->where('kh.kontrak_id', $kontrakId);
        }
        if ($rigId) {
            $builder->where('kh.rig_id', $rigId);
        }

        return $builder->limit($limit)->get()->getResultArray();
    }
}
