<?php

namespace App\Models;

use CodeIgniter\Model;

// class PembeliModel extends Model
// {
//     protected $table = 'pembeli';
//     protected $primaryKey = 'id_pembeli';

//     protected $allowedFields = ['nama', 'no_hp', 'alamat', 'zona_pengiriman', 'metode_pembayaran', 'metode_pengambilan'];
//     protected $useTimestamps = true;
// }

class PembeliModel extends Model
{
    protected $table = 'pembeli';
    protected $primaryKey = 'id_pembeli';

    protected $allowedFields = ['nama', 'no_hp', 'alamat', 'kode_pembeli'];
    // protected $useTimestamps = true;
}
