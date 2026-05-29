<?php

namespace App\Controllers;

use App\Models\KamarModel;
use App\Models\PengajuanModel;
use App\Models\TenantModel;
use App\Models\AdminModel;
use App\Models\UserModel;


use CodeIgniter\Controller;

class AdminController extends Controller
{
    // public function index()
    // {
    //     $session = session();
    //     // if (!$session->get('isLoggedIn')) {
    //     //     return redirect()->to('/admin/login');
    //     // }


    //     return view('dashboardAdmin', [
    //         'activeMenu' => 'dashboard'
    //     ]);
    // }


    public function index()
    {
        $session = session();

        // Inisialisasi model
        $kamarModel     = new KamarModel();
        $pengajuanModel = new PengajuanModel();
        $tenantModel    = new TenantModel();

        // Hitung data
        $totalKamar        = $kamarModel->countAllResults();
        $totalPengajuan = $pengajuanModel->getPengajuanBelumJadiTenant();
        $totalTenant       = $tenantModel->countAllResults();

        return view('dashboardAdmin', [
            'activeMenu'      => 'dashboard',
            'totalKamar'      => $totalKamar,
            'totalPengajuan'  => $totalPengajuan,
            'totalTenant'     => $totalTenant
        ]);
    }

    public function profile()
    {
        $idUser = session()->get('id_user');

        $userModel = new \App\Models\UserModel();

        if (!$idUser) {
            return redirect()->back()->with('error', 'Data tenant tidak ditemukan');
        }

        // Tambahan ini 👇
        $userModel = new \App\Models\UserModel();
        $user = $userModel->find($idUser);

        return view('admin/profile', [
            // 'tenant' => $tenant,
            'user' => $user
        ]);
    }


    public function settings()
    {
        $idUser = session()->get('id_user');

        if (!$idUser) {
            return redirect()->to('/login');
        }

        $userModel = new UserModel();
        $admin = $userModel->find($idUser);

        if (!$admin) {
            return redirect()->back()->with('error', 'User tidak ditemukan');
        }

        $prefix = service('uri')->getSegment(1); // admin / tenant

        return view($prefix . '/settings', [
            'admin' => $admin
        ]);
    }

    public function uploadFoto()
    {
        $file = $this->request->getFile('profile_img');
        $idUser = session()->get('id_user');

        if (!$file || !$file->isValid()) {
            return $this->response->setJSON(['success' => false, 'message' => 'File tidak valid.']);
        }

        $newName = $file->getRandomName();
        $uploadPath = FCPATH . 'uploads/profile/';

        // Pastikan folder ada
        if (!is_dir($uploadPath)) {
            mkdir($uploadPath, 0777, true);
        }

        // Pindahkan file
        $file->move($uploadPath, $newName);

        $userModel = new \App\Models\UserModel();
        $oldUser = $userModel->find($idUser);

        // Hapus foto lama jika ada
        if (!empty($oldUser['profile_img']) && file_exists($uploadPath . $oldUser['profile_img'])) {
            unlink($uploadPath . $oldUser['profile_img']);
        }

        // Update database
        $userModel->update($idUser, ['profile_img' => $newName]);

        // Update session supaya langsung kebaca di view
        session()->set('profile_img', $newName);

        return $this->response->setJSON([
            'success' => true,
            'new_img' => $newName, // cuma kirim nama file aja
            'message' => 'Foto profil berhasil diperbarui.'
        ]);
    }

    public function updateSettings()
    {
        $idUser = session()->get('id_user');

        if (!$idUser) {
            return redirect()->to('/login');
        }

        $rules = [
            'password' => [
                'rules'  => 'permit_empty|min_length[8]',
                'errors' => [
                    'min_length' => 'Password minimal 8 karakter.'
                ]
            ],
            'password_confirm' => [
                'rules'  => 'matches[password]',
                'errors' => [
                    'matches' => 'Password harus sesuai.'
                ]
            ]
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('validation', $this->validator);
        }

        $password = $this->request->getPost('password');

        if (!empty($password)) {
            $userModel = new \App\Models\UserModel();
            $userModel->update($idUser, [
                'password' => password_hash($password, PASSWORD_DEFAULT)
            ]);
        }

        return redirect()->back()->with('success', 'Pengaturan berhasil diperbarui.');
    }
}
