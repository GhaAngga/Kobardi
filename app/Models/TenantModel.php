<?php

namespace App\Models;

use CodeIgniter\Model;

class TenantModel extends Model
{
    protected $table = 'tenant';
    protected $primaryKey = 'id_tenant';
    protected $allowedFields = ['id_tenant', 'id_user', 'id_pengajuan', 'id_kamar'];

    // Ambil semua data tenant lengkap untuk admin
    public function getAllTenant()
    {
        return $this->select('
        tenant.*, 
        pengajuan_tenant.nama, 
        pengajuan_tenant.no_whatsapp,
        pengajuan_tenant.doc_ktp,
        pengajuan_tenant.doc_kk,
        pengajuan_tenant.doc_suratnikah,
        pengajuan_tenant.kontak_darurat,
        pengajuan_tenant.nama_kontak_darurat,
        pengajuan_tenant.pekerjaan,
        pengajuan_tenant.tgl_pengisian,
        kamar.no_kamar, 
        kamar.status_kamar, 
        kamar.kategori,
        kamar.harga_sewa, 
        users.username, 
        users.status AS status_akun
    ')
            ->join('pengajuan_tenant', 'pengajuan_tenant.id_pengajuan = tenant.id_pengajuan')
            ->join('users', 'users.id_user = tenant.id_user', 'left')
            ->join('kamar', 'kamar.id_kamar = tenant.id_kamar', 'left')
            ->findAll();
    }


    public function getTenantById($id)
    {
        return $this->select('
        tenant.*, 
        pengajuan_tenant.nama, 
        pengajuan_tenant.no_whatsapp,
        pengajuan_tenant.doc_ktp,
        pengajuan_tenant.doc_kk,
        pengajuan_tenant.doc_suratnikah,
        pengajuan_tenant.status_tenant,
        pengajuan_tenant.kontak_darurat,
        pengajuan_tenant.nama_kontak_darurat,
        pengajuan_tenant.pekerjaan,
        pengajuan_tenant.tgl_pengisian,
        kamar.no_kamar, 
        kamar.harga_sewa, 
        users.username, 
        users.status AS status_akun
    ')
            ->join('pengajuan_tenant', 'pengajuan_tenant.id_pengajuan = tenant.id_pengajuan', 'left')
            ->join('users', 'users.id_user = tenant.id_user', 'left')
            ->join('kamar', 'kamar.id_kamar = tenant.id_kamar', 'left')
            ->where('tenant.id_tenant', $id)
            ->first();
    }




    public function getTenantByUserId($idUser)
    {
        return $this->select('
        tenant.*, 
        pengajuan_tenant.nama, 
        pengajuan_tenant.no_whatsapp,
        pengajuan_tenant.doc_ktp,
        pengajuan_tenant.doc_kk,
        pengajuan_tenant.doc_suratnikah,
        pengajuan_tenant.kontak_darurat,
        pengajuan_tenant.nama_kontak_darurat,
        pengajuan_tenant.pekerjaan,
        pengajuan_tenant.status_tenant,
        pengajuan_tenant.tgl_pengisian,
        kamar.no_kamar, 
        kamar.status_kamar, 
        kamar.kategori,
        kamar.harga_sewa, 
        users.username, 
        users.status AS status_akun,
        users.profile_img
    ')
            ->join('pengajuan_tenant', 'pengajuan_tenant.id_pengajuan = tenant.id_pengajuan', 'left')
            ->join('users', 'users.id_user = tenant.id_user', 'left')
            ->join('kamar', 'kamar.id_kamar = tenant.id_kamar', 'left')
            ->where('tenant.id_user', $idUser)
            ->first();
    }
}
