<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\PengajuanModel;
use App\Models\PembayaranModel;
use App\Models\TenantModel;
use App\Models\TagihanModel;

use CodeIgniter\HTTP\ResponseInterface;

class TenantController extends BaseController
{

    protected $session;
    protected $tenantModel;
    protected $tagihanModel;
    protected $pembayaranModel;

    public function __construct()
    {
        // Biar bisa dipake di semua method
        $this->session = session();
        $this->tenantModel = new TenantModel();
        $this->tagihanModel = new TagihanModel();
        $this->pembayaranModel = new PembayaranModel();
    }
    public function index()
    {
        $idTenant = $this->session->get('id_tenant');

        // Ambil data tenant
        $tenant = $this->tenantModel->getTenantById($idTenant);

        // Ambil tagihan tenant
        $tagihan = $this->tagihanModel->where('id_tenant', $idTenant)->findAll();

        return view('dashboardTenant', [
            'activeMenu' => 'dashboard',
            'tenant' => $tenant,
            'tagihan' => $tagihan
        ]);
    }


    public function dataTenant()
    {
        $tenantModel = new TenantModel();
        $data['tenants'] = $tenantModel->getAllTenant();

        return view('admin/dataTenant', $data);
    }


    // public function profile()
    // {
    //     $idTenant = session()->get('id_tenant'); // ambil dari session

    //     $tenantModel = new \App\Models\TenantModel();
    //     $tenant = $tenantModel->getTenantById($idTenant); // ambil data lengkap tenant

    //     if (!$tenant) {
    //         return redirect()->back()->with('error', 'Data tenant tidak ditemukan');
    //     }

    //     return view('tenant/profile', ['tenant' => $tenant]);
    // }
    public function profile()
    {
        $idUser = session()->get('id_user');

        $tenantModel = new \App\Models\TenantModel();
        $tenant = $tenantModel->getTenantByUserId($idUser);

        if (!$tenant) {
            return redirect()->back()->with('error', 'Data tenant tidak ditemukan');
        }

        // Tambahan ini 👇
        $userModel = new \App\Models\UserModel();
        $user = $userModel->find($idUser);

        return view('tenant/profile', [
            'tenant' => $tenant,
            'user' => $user
        ]);
    }



    // public function uploadFoto()
    // {
    //     $file = $this->request->getFile('profile_img');
    //     $idUser = session()->get('id_user');

    //     if ($file->isValid() && !$file->hasMoved()) {
    //         $newName = $file->getRandomName();
    //         $file->move('uploads/profile', $newName);

    //         $userModel = new \App\Models\UserModel();
    //         $userModel->update($idUser, ['profile_img' => $newName]);

    //         return redirect()->back()->with('success', 'Foto berhasil diganti!');
    //     }

    //     return redirect()->back()->with('error', 'Gagal mengupload foto.');
    // }


    // UPLOAD FOTO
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








    // Tambahkan di TenantController
    public function getProfileImg()
    {
        return $this->response->setJSON([
            'profile_img' => session()->get('profile_img')
        ]);
    }




    public function informasiTenant()
    {
        return view('tenant/informasiTenant');
    }
    // public function pembayaran()
    // {
    //     $idTenant = $this->session->get('id_tenant');

    //     // Ambil data tenant + join pengajuan_tenant (biar sama kayak di PembayaranController)
    //     $tenant = $this->tenantModel
    //         ->select('tenant.*, pengajuan_tenant.nama, pengajuan_tenant.no_whatsapp')
    //         ->join('pengajuan_tenant', 'pengajuan_tenant.id_pengajuan = tenant.id_pengajuan', 'left')
    //         ->where('tenant.id_tenant', $idTenant)
    //         ->first();

    //     if (!$tenant) {
    //         return redirect()->back()->with('error', 'Data tenant tidak ditemukan.');
    //     }

    //     // Ambil data tagihan urut DESC biar sama kayak di riwayatBayar()
    //     $tagihan = $this->tagihanModel
    //         ->where('id_tenant', $idTenant)
    //         ->orderBy('tgl_tagihan', 'DESC')
    //         ->findAll();

    //     return view('tenant/pembayaran', [
    //         'tenant' => $tenant,
    //         'tagihan' => $tagihan
    //     ]);
    // }



    public function riwayatBayar()
    {
        $idTenant = $this->session->get('id_tenant');

        // Pastikan tenant login
        if (!$idTenant) {
            return redirect()->to('/tenant/login')->with('error', 'Silakan login terlebih dahulu.');
        }

        // Ambil data tenant lengkap
        $tenant = $this->tenantModel
            ->select('tenant.*, pengajuan_tenant.nama, pengajuan_tenant.no_whatsapp')
            ->join('pengajuan_tenant', 'pengajuan_tenant.id_pengajuan = tenant.id_pengajuan', 'left')
            ->where('tenant.id_tenant', $idTenant)
            ->first();

        if (!$tenant) {
            return redirect()->back()->with('error', 'Data tenant tidak ditemukan.');
        }

        // Ambil semua tagihan tenant
        $tagihan = $this->tagihanModel
            ->where('id_tenant', $idTenant)
            ->orderBy('tgl_tagihan', 'DESC')
            ->findAll();

        // Kirim ke view tenant
        $data = [
            'tenant' => $tenant,
            'tagihan' => $tagihan
        ];

        return view('tenant/riwayatBayar', $data);
    }




    // public function prosesBayar()
    // {
    //     $idTagihan = $this->request->getPost('id_tagihan');
    //     $idTenant  = session()->get('id_tenant');

    //     $metode = $this->request->getPost('metode');
    //     $bank   = $this->request->getPost('bank');
    //     $ewallet = $this->request->getPost('ewallet');
    //     $tglDatang = $this->request->getPost('tanggal_kedatangan');
    //     $jamDatang = $this->request->getPost('jam_kedatangan');

    //     // Upload bukti (jika ada)
    //     $fileBukti = $this->request->getFile('bukti');
    //     $namaBukti = null;

    //     if ($fileBukti && $fileBukti->isValid() && !$fileBukti->hasMoved()) {
    //         $namaBukti = $fileBukti->getRandomName();
    //         $fileBukti->move('uploads/bukti/', $namaBukti);
    //     }

    //     // Insert ke tabel pembayaran
    //     $this->pembayaranModel->insert([
    //         'id_tagihan'      => $idTagihan,
    //         'id_tenant'       => $idTenant,
    //         'metode'          => $metode,
    //         'bank_ewallet'    => $bank ?: $ewallet,
    //         'bukti'           => $namaBukti,
    //         'tgl_kedatangan'  => $tglDatang,
    //         'jam_kedatangan'  => $jamDatang,
    //         'tgl_pembayaran'  => date('Y-m-d H:i:s')
    //     ]);

    //     return redirect()->to('/tenant/pembayaran')->with('success', 'Pembayaran berhasil dikirim!');
    // }
    // public function prosesBayar()
    // {
    //     $idTagihan = $this->request->getPost('id_tagihan');
    //     $idTenant  = session()->get('id_tenant');

    //     $metode = $this->request->getPost('metode');
    //     $bank   = $this->request->getPost('bank');
    //     $ewallet = $this->request->getPost('ewallet');
    //     $tglDatang = $this->request->getPost('tanggal_kedatangan');
    //     $jamDatang = $this->request->getPost('jam_kedatangan');

    //     // Upload bukti (jika ada)
    //     $fileBukti = $this->request->getFile('bukti');
    //     $namaBukti = null;

    //     if ($fileBukti && $fileBukti->isValid() && !$fileBukti->hasMoved()) {
    //         $namaBukti = $fileBukti->getRandomName();
    //         $fileBukti->move('uploads/bukti/', $namaBukti);
    //     }

    //     // Insert ke tabel pembayaran
    //     $this->pembayaranModel->insert([
    //         'id_tagihan'      => $idTagihan,
    //         'id_tenant'       => $idTenant,
    //         'metode'          => $metode,
    //         'bank_ewallet'    => $bank ?: $ewallet,
    //         'bukti'           => $namaBukti,
    //         'tgl_kedatangan'  => $tglDatang,
    //         'jam_kedatangan'  => $jamDatang,
    //         'tgl_pembayaran'  => date('Y-m-d H:i:s')
    //     ]);

    //     //  UPDATE STATUS TAGIHAN
    //     $this->tagihanModel->update($idTagihan, [
    //         'status_tagihan' => 'Menunggu Konfirmasi'
    //     ]);

    //     return redirect()->to('/tenant/pembayaran')->with('success', 'Pembayaran berhasil dikirim!');
    // }




    // public function prosesBayar()
    // {
    //     $idPembayaran = $this->request->getPost('id_pembayaran'); // untuk upload bukti belakangan
    //     $idTagihan = $this->request->getPost('id_tagihan');
    //     $idTenant  = session()->get('id_tenant');

    //     // Upload bukti jika ada
    //     $fileBukti = $this->request->getFile('bukti');
    //     $namaBukti = null;

    //     if ($fileBukti && $fileBukti->isValid() && !$fileBukti->hasMoved()) {
    //         $namaBukti = $fileBukti->getRandomName();
    //         $fileBukti->move('uploads/bukti/', $namaBukti);
    //     }

    //     // ================================================================
    //     //  MODE UPLOAD BUKTI BELAKANGAN → UPDATE TABEL PEMBAYARAN
    //     // ================================================================
    //     if (!empty($idPembayaran)) {

    //         $this->pembayaranModel->update($idPembayaran, [
    //             'bukti'          => $namaBukti,
    //             'tgl_pembayaran' => date('Y-m-d H:i:s')
    //         ]);

    //         return redirect()->to('/tenant/pembayaran')
    //             ->with('success', 'Bukti pembayaran berhasil diupload!');
    //     }

    //     // ================================================================
    //     // MODE PEMBAYARAN BARU → INSERT PEMBAYARAN
    //     // ================================================================
    //     $metode = $this->request->getPost('metode');
    //     $bank   = $this->request->getPost('bank');
    //     $ewallet = $this->request->getPost('ewallet');

    //     $tglDatang = $this->request->getPost('tanggal_kedatangan');
    //     $jamDatang = $this->request->getPost('jam_kedatangan');

    //     // Jika BUKAN cash → jadwal kedatangan harus NULL
    //     if ($metode !== 'cash') {
    //         $tglDatang = null;
    //         $jamDatang = null;
    //     }

    //     $this->pembayaranModel->insert([
    //         'id_tagihan'      => $idTagihan,
    //         'id_tenant'       => $idTenant,
    //         'metode'          => $metode,
    //         'bank_ewallet'    => $bank ?: $ewallet,
    //         'bukti'           => $namaBukti,
    //         'tgl_kedatangan'  => $tglDatang,
    //         'jam_kedatangan'  => $jamDatang,
    //         'tgl_pembayaran'  => date('Y-m-d H:i:s')
    //     ]);

    //     // Update status tagihan
    //     $this->tagihanModel->update($idTagihan, [
    //         'status_tagihan' => 'Menunggu Konfirmasi'
    //     ]);

    //     return redirect()->to('/tenant/pembayaran')->with('success', 'Pembayaran berhasil dikirim!');
    // }




    // LAST
    public function prosesBayar()
    {
        $idPembayaran = $this->request->getPost('id_pembayaran');
        $idTagihan = $this->request->getPost('id_tagihan');
        $idTenant = session()->get('id_tenant');

        // Upload bukti jika ada
        $fileBukti = $this->request->getFile('bukti');
        $namaBukti = null;

        if ($fileBukti && $fileBukti->isValid() && !$fileBukti->hasMoved()) {
            $namaBukti = $fileBukti->getRandomName();
            $fileBukti->move('uploads/bukti/', $namaBukti);
        }

        // MODE UPDATE BUKTI SAJA
        if (!empty($idPembayaran)) {

            $this->pembayaranModel->update($idPembayaran, [
                'bukti'          => $namaBukti,
                'tgl_pembayaran' => date('Y-m-d H:i:s')
            ]);

            return redirect()->to('/tenant/pembayaran')
                ->with('success', 'Bukti pembayaran berhasil diupload!');
        }

        // PEMBAYARAN BARU
        $metode = $this->request->getPost('metode');
        $bank = $this->request->getPost('bank');
        $ewallet = $this->request->getPost('ewallet');

        $tglDatang = $this->request->getPost('tanggal_kedatangan');
        $jamDatang = $this->request->getPost('jam_kedatangan');

        if ($metode !== 'cash') {
            $tglDatang = null;
            $jamDatang = null;
        }

        // Format kode metode pembayaran
        // $kodeMetode = ($metode === 'transfer') ? '01' : (($metode === 'ewallet') ? '02' : '03');
        switch ($metode) {
            case 'transfer':
                $kodeMetode = '01';
                break;
            case 'ewallet':
                $kodeMetode = '02';
                break;
            default:
                $kodeMetode = '03'; // cash
        }


        // Format tanggal
        $kodeTanggal = date('d-m-Y');

        // Generate kode random 3 digit
        $kodeRandom = str_pad(rand(1, 999), 3, '0', STR_PAD_LEFT);

        // Buat ID pembayaran baru
        $idPembayaranBaru = $kodeMetode . '/' . $kodeTanggal . '/' . $kodeRandom;

        // Insert data pembayaran
        $this->pembayaranModel->insert([
            'id_pembayaran'  => $idPembayaranBaru,
            'id_tagihan'     => $idTagihan,
            'id_tenant'      => $idTenant,
            'metode'         => $metode,
            'bank_ewallet'   => $bank ?: $ewallet,
            'bukti'          => $namaBukti,
            'tgl_kedatangan' => $tglDatang,
            'jam_kedatangan' => $jamDatang,
            'tgl_pembayaran' => date('Y-m-d H:i:s')
        ]);

        // Update tagihan
        $this->tagihanModel->update($idTagihan, [
            'status_tagihan' => 'Menunggu Konfirmasi'
        ]);

        return redirect()->to('/tenant/pembayaran')->with('success', 'Pembayaran berhasil dikirim!');
    }


    public function ajukanKomplain()
    {
        return view('tenant/ajukanKomplain');
    }
    public function bayarSekarang()
    {
        $idTagihan = $this->request->getGet('id');
        $idTenant = $this->session->get('id_tenant');

        $tagihan = $this->tagihanModel
            ->select('tagihan.*, pengajuan_tenant.nama, pengajuan_tenant.no_whatsapp')
            ->join('tenant', 'tenant.id_tenant = tagihan.id_tenant')
            ->join('pengajuan_tenant', 'pengajuan_tenant.id_pengajuan = tenant.id_pengajuan')
            ->where('tagihan.id_tagihan', $idTagihan)
            ->where('tagihan.id_tenant', $idTenant)
            ->first();

        if (!$tagihan) {
            return redirect()->back()->with('error', 'Tagihan tidak ditemukan.');
        }

        // Format tanggal ke Bahasa Indonesia
        setlocale(LC_TIME, 'id_ID.UTF-8', 'Indonesian', 'id_ID');
        $tanggalTagihan = strftime('%d %B %Y', strtotime($tagihan['tgl_tagihan']));

        // Kirim ke view
        return view('tenant/bayarSekarang', [
            'tagihan' => $tagihan,
            'tanggal_tagihan' => $tanggalTagihan
        ]);
    }


    public function pembayaranBerhasil()
    {

        return view('tenant/pembayaranBerhasil');
    }
    public function pembayaranPending()
    {
        return view('tenant/pembayaranPending');
    }





    public function settings()
    {
        $idUser = session()->get('id_user');

        if (!$idUser) {
            return redirect()->to('/tenant/login');
        }

        $tenant = $this->tenantModel->getTenantByUserId($idUser);

        if (!$tenant) {
            return redirect()->back()->with('error', 'Data tenant tidak ditemukan');
        }

        return view('tenant/settings', [
            'tenant' => $tenant
        ]);
    }

    public function updateSettings()
    {
        $idUser = session()->get('id_user');

        if (!$idUser) {
            return redirect()->to('/tenant/login');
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




    public function hapusDataTenant($id)
    {
        $tenantModel = new \App\Models\TenantModel();
        $kamarModel = new \App\Models\KamarModel();
        $tagihanModel = new \App\Models\TagihanModel();
        $userModel = new \App\Models\UserModel();
        $pengajuanModel = new \App\Models\PengajuanModel();

        // Ambil data tenant
        $tenant = $tenantModel->find($id);

        if (!$tenant) {
            return redirect()->back()->with('error', 'Data tenant tidak ditemukan.');
        }

        $idKamar = $tenant['id_kamar'];
        $idUser = $tenant['id_user'];
        $idTenant = $tenant['id_tenant'];
        $idPengajuan = $tenant['id_pengajuan'];

        // 1️⃣ Hapus semua tagihan tenant terlebih dahulu
        $tagihanModel->where('id_tenant', $idTenant)->delete();

        // 2️⃣ Hapus tenant
        $tenantModel->delete($id);

        // 3️⃣ Hapus akun user
        $userModel->delete($idUser);

        // 4️⃣ Kembalikan status kamar jadi kosong
        $kamarModel->update($idKamar, ['status_kamar' => 'kosong']);

        // 5️⃣ Hapus data pengajuan yang terkait dengan tenant
        $pengajuanModel->delete($idPengajuan);

        return redirect()->back()->with('success', 'Tenant & seluruh data terkait berhasil dihapus. Kamar berhasil dikosongkan.');
    }








    public function pembayaran()
    {
        $idTenant = $this->session->get('id_tenant');

        // Ambil data tenant
        $tenant = $this->tenantModel
            ->select('tenant.*, pengajuan_tenant.nama, pengajuan_tenant.no_whatsapp')
            ->join('pengajuan_tenant', 'pengajuan_tenant.id_pengajuan = tenant.id_pengajuan', 'left')
            ->where('tenant.id_tenant', $idTenant)
            ->first();

        if (!$tenant) {
            return redirect()->back()->with('error', 'Data tenant tidak ditemukan.');
        }

        // Ambil semua tagihan
        $tagihan = $this->tagihanModel
            ->where('id_tenant', $idTenant)
            ->orderBy('tgl_tagihan', 'DESC')
            ->findAll();

        //  CEK PEMBAYARAN UNTUK SETIAP TAGIHAN
        $pembayaranModel = new \App\Models\PembayaranModel();

        foreach ($tagihan as &$t) {
            $cekPembayaran = $pembayaranModel->where('id_tagihan', $t['id_tagihan'])->first();

            // tambahin key baru untuk dipakai di view
            $t['ada_pembayaran'] = $cekPembayaran ? true : false;
        }

        return view('tenant/pembayaran', [
            'tenant' => $tenant,
            'tagihan' => $tagihan
        ]);
    }



    public function logout()
    {
        session()->destroy();
        return redirect()->to('/tenant/login');
    }
}
