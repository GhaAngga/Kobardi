<?php

namespace App\Models;

use CodeIgniter\Model;

class KomplainModel extends Model
{
    protected $table = 'komplain';
    protected $primaryKey = 'id_komplain';
    protected $useAutoIncrement = false;

    protected $allowedFields = [
        'id_komplain',
        'id_tenant',
        'deskripsi',
        'tgl_komplain',
        'waktu_perbaikan',
        'status_komplain'
    ];

    public function getAllKomplain()
    {
        return $this->select('
            komplain.*, 
            tenant.id_tenant,
            pengajuan_tenant.nama,
            kamar.no_kamar
        ')
            ->join('tenant', 'tenant.id_tenant = komplain.id_tenant')
            ->join('pengajuan_tenant', 'pengajuan_tenant.id_pengajuan = tenant.id_pengajuan')
            ->join('kamar', 'kamar.id_kamar = tenant.id_kamar')
            ->orderBy('komplain.tgl_komplain', 'DESC')
            ->findAll();
    }

    public function getAllWithFiles()
    {
        $fileModel = new \App\Models\FileKomplainModel();

        // Ambil semua komplain
        $komplain = $this->getAllKomplain();

        // Ambil semua file
        $files = $fileModel->findAll();

        // Kelompokkan file berdasarkan id_komplain
        $groupedFiles = [];
        foreach ($files as $f) {
            $groupedFiles[(string)$f['id_komplain']][] = $f;
        }

        // Gabungkan file ke tiap komplain
        foreach ($komplain as &$k) {
            $k['files'] = $groupedFiles[$k['id_komplain']] ?? [];
        }

        return $komplain;
    }

    public function getKomplainById($idKomplain)
    {
        $komplain = $this->select('
            komplain.*, 
            tenant.id_tenant,
            pengajuan_tenant.nama,
            kamar.no_kamar
        ')
            ->join('tenant', 'tenant.id_tenant = komplain.id_tenant')
            ->join('pengajuan_tenant', 'pengajuan_tenant.id_pengajuan = tenant.id_pengajuan')
            ->join('kamar', 'kamar.id_kamar = tenant.id_kamar')
            ->where('komplain.id_komplain', $idKomplain)
            ->first();

        if ($komplain) {
            $fileModel = new \App\Models\FileKomplainModel();
            $komplain['files'] = $fileModel->where('id_komplain', $idKomplain)->findAll();
        }

        return $komplain;
    }

    public function getKomplainByTenant($idTenant)
    {
        return $this->select('komplain.*, tenant.id_tenant')
            ->join('tenant', 'tenant.id_tenant = komplain.id_tenant')
            ->where('komplain.id_tenant', $idTenant)
            ->orderBy('komplain.tgl_komplain', 'DESC')
            ->findAll();
    }
}
