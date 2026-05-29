<?php

namespace App\Models;

use CodeIgniter\Model;

// class ProdukModel extends Model
// {
//     protected $table = 'produk';
//     protected $primaryKey = 'id';
//     protected $allowedFields = ['nama_produk', 'kategori', 'satuan', 'harga', 'keterangan', 'stok', 'foto_produk'];
// }



class ProdukModel extends Model
{
    protected $table = 'produk';
    protected $primaryKey = 'id_produk';
    protected $allowedFields = ['nama_produk', 'kategori', 'satuan', 'harga', 'keterangan', 'stok', 'foto_produk', 'id_admin'];
    protected $returnType = 'array';
    // protected $returnType = 'object';
}
