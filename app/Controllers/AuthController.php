<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

use App\Models\UserModel;
use App\Models\TenantModel;

class AuthController extends BaseController
{
    public function login()
    {
        return view('v_login');
    }

    public function doLogin()
    {
        $userModel = new UserModel();
        $username = $this->request->getPost('username');
        $password = $this->request->getPost('password');

        $user = $userModel->where('username', $username)->first();

        if ($user && password_verify($password, $user['password'])) {
            // Cek role
            $sessionData = [
                'isLoggedIn' => true,
                'id_user'    => $user['id_user'],
                'role'       => $user['role'],
                'status'     => $user['status'],
                'profile_img' => $user['profile_img'] ?? null,
            ];

            // Kalau tenant, ambil juga id_tenant
            if ($user['role'] === 'tenant') {
                $tenantModel = new TenantModel();
                $tenant = $tenantModel
                    ->select('tenant.*, pengajuan_tenant.nama, kamar.no_kamar, kamar.harga_sewa')
                    ->join('pengajuan_tenant', 'pengajuan_tenant.id_pengajuan = tenant.id_pengajuan', 'left')
                    ->join('kamar', 'kamar.id_kamar = tenant.id_kamar', 'left')
                    ->where('tenant.id_user', $user['id_user'])
                    ->first();


                if ($tenant) {
                    $sessionData['id_tenant'] = $tenant['id_tenant'];
                    $sessionData['nama_tenant'] = $tenant['nama'];
                    $sessionData['no_kamar'] = $tenant['no_kamar'] ?? null;
                }
            }


            session()->set($sessionData);

            // Redirect sesuai role
            if ($user['role'] === 'admin') {
                return redirect()->to('/admin/dashboard');
            } else {
                return redirect()->to('/tenant/dashboard');
            }
        } else {
            return redirect()->back()->with('error', 'Username atau password salah');
        }
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/login');
    }
}
