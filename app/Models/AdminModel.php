<?php

namespace App\Models;

use CodeIgniter\Model;

// class AdminModel extends Model
// {
//     protected $table = 'admin';        // nama tabel
//     protected $primaryKey = 'id';       // primary key
//     protected $allowedFields = ['username', 'password']; // field yang boleh diisi
//     protected $useTimestamps = false;
// }


class AdminModel extends Model
{
    protected $table = 'admin';
    protected $primaryKey = 'id_admin';  // ubah dari 'id' jadi 'id_admin'
    protected $allowedFields = ['username', 'password'];
    protected $useTimestamps = false;
}
