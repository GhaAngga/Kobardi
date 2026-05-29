<?php


namespace App\Controllers\Api;

use App\Models\PesananModel;
use CodeIgniter\RESTful\ResourceController;

class PesananApi extends ResourceController
{
    public function countNewConfirmations()
    {
        $model = new PesananModel();
        $count = $model->countKodePembeliMenungguKonfirmasi(); // ini udah menghitung unik berdasarkan kode_pembeli

        return $this->response->setJSON(['count' => $count]);
    }
}
