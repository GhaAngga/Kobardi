<?php

namespace App\Models;

use CodeIgniter\Model;

class KamarModel extends Model
{
    protected $table = 'kamar';
    protected $primaryKey = 'id_kamar';
    protected $allowedFields = [
        'id_kamar',
        'no_kamar',
        'kategori',
        'img_kamar',
        'thumbnail',
        'status_kamar',
        'harga_sewa',
        'deskripsi',
        'fasilitas'
    ];
}
