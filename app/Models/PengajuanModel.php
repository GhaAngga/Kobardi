<?php

namespace App\Models;

use CodeIgniter\Model;

class PengajuanModel extends Model
{
    protected $table = 'pengajuan_tenant';
    protected $primaryKey = 'id_pengajuan';
    protected $allowedFields = [
        'id_pengajuan',
        'nama',
        'id_kamar',
        'pekerjaan',
        'status_tenant',
        'no_whatsapp',
        'kontak_darurat',
        'nama_kontak_darurat',
        'doc_ktp',
        'doc_kk',
        'doc_suratnikah',
        'tgl_pengisian'
    ];


    public function getPengajuanBelumJadiTenant()
    {
        return $this->db->table('pengajuan_tenant')
            ->select('pengajuan_tenant.id_pengajuan')
            ->join(
                'tenant',
                'tenant.id_pengajuan = pengajuan_tenant.id_pengajuan',
                'left'
            )
            ->where('tenant.id_pengajuan IS NULL')
            ->countAllResults();
    }
}
