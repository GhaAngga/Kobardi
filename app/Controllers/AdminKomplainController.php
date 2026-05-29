<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;
use App\Models\KomplainModel;
use App\Models\FileKomplainModel;

class AdminKomplainController extends BaseController
{
    // public function index()
    // {
    //     $komplainModel = new KomplainModel();

    //     $data['komplain'] = $komplainModel->getAllWithFiles();

    //     return view('admin/dataKomplain', $data);
    // }
    public function index()
    {
        $komplainModel = new KomplainModel();

        $status = $this->request->getGet('status'); // ambil dari query string

        if ($status) {
            $data['komplain'] = $komplainModel->where('status_komplain', $status)->getAllWithFiles();
        } else {
            $data['komplain'] = $komplainModel->getAllWithFiles();
        }

        return view('admin/dataKomplain', $data);
    }




    public function detail($idKomplain)
    {
        $komplainModel = new KomplainModel();
        $fileModel     = new FileKomplainModel();

        $data['komplain'] = $komplainModel->getKomplainById($idKomplain);
        $data['file']     = $fileModel->getFilesByKomplain($idKomplain);

        return view('admin/dataKomplain', $data);
    }
    public function updateStatus()
    {
        $idKomplain = $this->request->getPost('id_komplain');
        $status     = $this->request->getPost('status_komplain');

        $komplainModel = new KomplainModel();

        $komplainModel->update($idKomplain, [
            'status_komplain'  => $status,
        ]);

        return redirect()->back()->with('success', 'Status komplain berhasil diperbarui');
    }
    public function delete($idKomplain)
    {
        $komplainModel = new KomplainModel();
        $fileModel     = new FileKomplainModel();

        // Hapus file fotonya
        $files = $fileModel->getFilesByKomplain($idKomplain);
        foreach ($files as $f) {
            $path = FCPATH . 'uploads/komplain/' . $f['nama_file'];
            if (file_exists($path)) unlink($path);
        }
        $fileModel->where('id_komplain', $idKomplain)->delete();

        // Hapus komplain
        $komplainModel->delete($idKomplain);

        return redirect()->back()->with('success', 'Komplain berhasil dihapus');
    }
}
