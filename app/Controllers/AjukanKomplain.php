<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\KomplainModel;
use App\Models\FileKomplainModel;

class AjukanKomplain extends BaseController
{
    public function ajukanKomplain()
    {
        return view('tenant/ajukanKomplain');
    }

    // public function submitKomplain()
    // {
    //     $komplainModel = new KomplainModel();
    //     $fileModel = new FileKomplainModel();


    //     $idTenant = session()->get('id_tenant');

    //     $deskripsi = $this->request->getPost('kerusakan');
    //     $waktuPerbaikan = $this->request->getPost('waktu_perbaikan');

    //     // Insert komplain
    //     $idKomplain = $komplainModel->insert([
    //         'id_tenant'        => $idTenant,
    //         'deskripsi'        => $deskripsi,
    //         'tgl_komplain'     => date('Y-m-d H:i:s'),
    //         'waktu_perbaikan'  => $waktuPerbaikan,
    //         'status_komplain'  => 'Menunggu'

    //     ]);

    //     // Handle file
    //     $files = $this->request->getFileMultiple('foto');

    //     if (!empty($files)) {

    //         if (count($files) > 3) {
    //             return redirect()->back()->with('error', 'Maksimal upload 3 foto!');
    //         }

    //         foreach ($files as $file) {
    //             if ($file->isValid() && !$file->hasMoved()) {

    //                 $newName = $file->getRandomName();
    //                 $file->move('uploads/komplain/', $newName);

    //                 // simpan ke tabel file_komplain
    //                 $fileModel->insert([
    //                     'id_komplain' => $idKomplain,
    //                     'nama_file'   => $newName
    //                 ]);
    //             }
    //         }
    //     }

    //     return redirect()->to('tenant/komplain')->with('success', 'Komplain berhasil dikirim!');
    // }





    public function submitKomplain()
    {
        $komplainModel = new KomplainModel();
        $fileModel = new FileKomplainModel();

        $idTenant = session()->get('id_tenant');

        $deskripsi = $this->request->getPost('kerusakan');
        $waktuPerbaikan = $this->request->getPost('waktu_perbaikan');

        // =====================================================
        // Generate ID komplain RANDOM 3 digit + ID Tenant
        // =====================================================
        do {
            $randomNumber = str_pad(rand(0, 999), 3, '0', STR_PAD_LEFT);
            $idKomplain   = "KP" . $randomNumber . $idTenant;
            $exists = $komplainModel->find($idKomplain);
        } while ($exists);

        // =====================================================
        // Insert komplain
        // =====================================================
        $komplainModel->insert([
            'id_komplain'     => $idKomplain,
            'id_tenant'       => $idTenant,
            'deskripsi'       => $deskripsi,
            'tgl_komplain'    => date('Y-m-d H:i:s'),
            'waktu_perbaikan' => $waktuPerbaikan,
            'status_komplain' => 'Menunggu'
        ]);

        // =====================================================
        // Upload File
        // =====================================================
        $files = $this->request->getFileMultiple('foto');

        if (!empty($files)) {

            if (count($files) > 3) {
                return redirect()->back()->with('error', 'Maksimal upload 3 foto!');
            }

            foreach ($files as $file) {
                if ($file->isValid() && !$file->hasMoved()) {

                    $newName = $file->getRandomName();
                    $file->move('uploads/komplain/', $newName);

                    $fileModel->insert([
                        'id_komplain' => $idKomplain,
                        'nama_file'   => $newName
                    ]);
                }
            }
        }

        return redirect()->to('tenant/komplain')->with('success', 'Komplain berhasil dikirim!');
    }




    public function halamanKomplain()
    {
        $idTenant = session()->get('id_tenant'); // kalau tenant login
        // $idTenant = $this->request->getGet('id_tenant');

        $komplainModel = new \App\Models\KomplainModel();
        $fileModel     = new \App\Models\FileKomplainModel();

        // Ambil semua komplain milik tenant itu
        $komplain = $komplainModel
            ->where('id_tenant', $idTenant)
            ->orderBy('tgl_komplain', 'DESC')
            ->findAll();

        // Ambil file berdasarkan id_komplain
        foreach ($komplain as &$k) {
            $k['files'] = $fileModel->where('id_komplain', $k['id_komplain'])->findAll();
        }

        return view('tenant/halamanKomplain', ['komplain' => $komplain]);
    }
}
