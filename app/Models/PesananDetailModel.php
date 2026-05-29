<?php

namespace App\Models;

use CodeIgniter\Model;

// class PesananDetailModel extends Model
// {
//     protected $table = 'pesanan_detail';
//     protected $primaryKey = 'id_detail';

//     protected $allowedFields = ['id_pesanan', 'id_produk', 'jumlah', 'harga_satuan', 'subtotal'];
//     // id,id,jumlah
//     // protected $useTimestamps = true;
// }


class PesananDetailModel extends Model
{
    protected $table = 'pesanan_detail';
    protected $primaryKey = 'id_pesanan_detail';  // ubah dari 'id_detail' jadi 'id_pesanan_detail'

    protected $allowedFields = ['id_pesanan', 'id_produk', 'jumlah_unit', 'harga_satuan', 'subtotal'];
}
