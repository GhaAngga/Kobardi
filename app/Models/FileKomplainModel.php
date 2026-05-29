<?php

namespace App\Models;

use CodeIgniter\Model;

class FileKomplainModel extends Model
{
    protected $table = 'file_komplain';
    protected $primaryKey = 'id_file';

    protected $allowedFields = [
        'id_komplain',
        'nama_file'
    ];


    public function getFilesByKomplain($idKomplain)
    {
        return $this->where('id_komplain', $idKomplain)->findAll();
    }
}
