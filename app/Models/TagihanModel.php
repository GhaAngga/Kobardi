<?php

namespace App\Models;

use CodeIgniter\Model;

class TagihanModel extends Model
{
    protected $table = 'tagihan';       // nama tabel
    protected $primaryKey = 'id_tagihan'; // primary key
    protected $allowedFields = [
        'id_tagihan',
        'id_tenant',
        'tgl_tagihan',
        'jml_tagihan',
        'status_tagihan',
        'keterangan',
        'bukti_pembayaran'
    ];

    // Optional: otomatis timestamp
}
