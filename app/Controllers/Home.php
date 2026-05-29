<?php

namespace App\Controllers;

class Home extends BaseController
{
    public function index()
    {
        $kamarModel = new \App\Models\KamarModel();

        // Ambil semua data kamar
        $data['kamar'] = $kamarModel->findAll();

        // Kirim ke view
        return view('pages/halamanUtama', $data);
    }
}
