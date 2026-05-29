<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\PengajuanModel;
use App\Models\TenantModel;
use App\Models\UserModel;

class AjukanSewa extends BaseController
{
    protected $pengajuanModel;

    public function __construct()
    {
        $this->pengajuanModel = new PengajuanModel();
    }

    // public function dataPengajuan()
    // {
    //     $pengajuanModel = new PengajuanModel();

    //     // Ambil semua data dari tabel pengajuan_tenant
    //     $data['pengajuan'] = $pengajuanModel->orderBy('id_pengajuan', 'DESC')->findAll();

    //     return view('admin/dataPengajuan', $data);
    // }

    public function dataPengajuan()
    {
        $pengajuanModel = new PengajuanModel();
        $tenantModel = new TenantModel();

        // Ambil ID pengajuan yang sudah jadi tenant
        $idSudahTenant = $tenantModel->select('id_pengajuan')->findAll();
        $idSudahTenant = array_column($idSudahTenant, 'id_pengajuan');

        // Ambil pengajuan yang belum jadi tenant
        if (!empty($idSudahTenant)) {
            $data['pengajuan'] = $pengajuanModel
                ->whereNotIn('id_pengajuan', $idSudahTenant)
                ->orderBy('id_pengajuan', 'DESC')
                ->findAll();
        } else {
            // Kalau belum ada tenant sama sekali
            $data['pengajuan'] = $pengajuanModel
                ->orderBy('id_pengajuan', 'DESC')
                ->findAll();
        }

        return view('admin/dataPengajuan', $data);
    }



    public function simpan()
    {
        // Ambil status tenant dari form
        $statusTenant = $this->request->getPost('status_tenant');

        // Base rule validasi
        $validationRule = [
            'doc_ktp' => [
                'label' => 'KTP',
                'rules' => 'uploaded[doc_ktp]|max_size[doc_ktp,1024]|ext_in[doc_ktp,jpg,jpeg,png,pdf]',
                'errors' => [
                    'uploaded' => 'File KTP wajib diunggah.',
                    'max_size' => 'Ukuran file KTP maksimal 1 MB.',
                    'ext_in'   => 'Format file KTP harus JPG, PNG, atau PDF.'
                ]
            ],
            'doc_kk' => [
                'label' => 'KK',
                'rules' => 'uploaded[doc_kk]|max_size[doc_kk,1024]|ext_in[doc_kk,jpg,jpeg,png,pdf]',
                'errors' => [
                    'uploaded' => 'File KK wajib diunggah.',
                    'max_size' => 'Ukuran file KK maksimal 1 MB.',
                    'ext_in'   => 'Format file KK harus JPG, PNG, atau PDF.'
                ]
            ],
        ];

        // Tambahkan aturan surat nikah secara dinamis
        if ($statusTenant === 'Menikah') {
            // wajib upload kalau menikah
            $validationRule['doc_suratnikah'] = [
                'label' => 'Surat Nikah',
                'rules' => 'uploaded[doc_suratnikah]|max_size[doc_suratnikah,1024]|ext_in[doc_suratnikah,jpg,jpeg,png,pdf]',
                'errors' => [
                    'uploaded' => 'File Surat Nikah wajib diunggah karena status Anda Menikah.',
                    'max_size' => 'Ukuran file Surat Nikah maksimal 1 MB.',
                    'ext_in'   => 'Format file Surat Nikah harus JPG, PNG, atau PDF.'
                ]
            ];
        } else {
            // kalau lajang -> opsional
            $validationRule['doc_suratnikah'] = [
                'label' => 'Surat Nikah',
                'rules' => 'if_exist|max_size[doc_suratnikah,1024]|ext_in[doc_suratnikah,jpg,jpeg,png,pdf]',
                'errors' => [
                    'max_size' => 'Ukuran file Surat Nikah maksimal 1 MB.',
                    'ext_in'   => 'Format file Surat Nikah harus JPG, PNG, atau PDF.'
                ]
            ];
        }

        // Cek validasi
        if (! $this->validate($validationRule)) {
            return redirect()->back()->withInput()->with('error', $this->validator->listErrors());
        }

        // Ambil data input
        $idKamar = $this->request->getPost('id_kamar');
        $tglPengisian = $this->request->getPost('tgl_pengisian');
        $tglFormatted = date('dmY', strtotime($tglPengisian));

        // Generate ID Pengajuan unik (hindari duplikat)
        do {
            $kodeUnik = 'PJ' . $tglFormatted . $idKamar . sprintf('%02d', rand(0, 99));
            $exists = $this->pengajuanModel->where('id_pengajuan', $kodeUnik)->first();
        } while ($exists);

        // Data yang disimpan
        $data = [
            'id_pengajuan' => $kodeUnik,
            'id_kamar' => $idKamar,
            'nama' => $this->request->getPost('nama'),
            'pekerjaan' => $this->request->getPost('pekerjaan'),
            'status_tenant' => $statusTenant,
            'no_whatsapp' => $this->request->getPost('no_whatsapp'),
            'kontak_darurat' => $this->request->getPost('kontak_darurat'),
            'nama_kontak_darurat' => $this->request->getPost('nama_kontak_darurat'),
            'tgl_pengisian' => $tglPengisian
        ];

        // Folder penyimpanan
        $uploadPath = FCPATH . 'uploads/dokumen/';
        if (!is_dir($uploadPath)) mkdir($uploadPath, 0777, true);

        // Upload KTP
        $ktp = $this->request->getFile('doc_ktp');
        if ($ktp && $ktp->isValid()) {
            $newName = $ktp->getRandomName();
            $ktp->move($uploadPath, $newName);
            $data['doc_ktp'] = $newName;
        }

        // Upload KK
        $kk = $this->request->getFile('doc_kk');
        if ($kk && $kk->isValid() && !$kk->hasMoved()) {
            $newName = $kk->getRandomName();
            $kk->move($uploadPath, $newName);
            $data['doc_kk'] = $newName;
        }

        // Upload Surat Nikah
        $suratNikah = $this->request->getFile('doc_suratnikah');
        if ($suratNikah && $suratNikah->isValid() && !$suratNikah->hasMoved()) {
            $newName = $suratNikah->getRandomName();
            $suratNikah->move($uploadPath, $newName);
            $data['doc_suratnikah'] = $newName;
        }

        // Simpan ke database
        $this->pengajuanModel->insert($data);

        return redirect()->back()->with('success', 'Pengajuan sewa berhasil dikirim!');
    }




    // public function simpan()
    // {
    //     // Validasi file upload (max 1MB, hanya gambar/pdf)
    //     $validationRule = [
    //         'doc_ktp' => [
    //             'label' => 'KTP',
    //             'rules' => 'uploaded[doc_ktp]|max_size[doc_ktp,1024]|ext_in[doc_ktp,jpg,jpeg,png,pdf]',
    //             'errors' => [
    //                 'uploaded' => 'File KTP wajib diunggah.',
    //                 'max_size' => 'Ukuran file KTP maksimal 1 MB.',
    //                 'ext_in'   => 'Format file KTP harus JPG, PNG, atau PDF.'
    //             ]
    //         ],
    //         'doc_kk' => [
    //             'label' => 'KK',
    //             'rules' => 'uploaded[doc_kk]|max_size[doc_kk,1024]|ext_in[doc_kk,jpg,jpeg,png,pdf]',
    //             'errors' => [
    //                 'uploaded' => 'File KK wajib diunggah.',
    //                 'max_size' => 'Ukuran file KK maksimal 1 MB.',
    //                 'ext_in'   => 'Format file KK harus JPG, PNG, atau PDF.'
    //             ]
    //         ],
    //         'doc_suratnikah' => [
    //             'label' => 'Surat Nikah',
    //             'rules' => 'if_exist|max_size[doc_suratnikah,1024]|ext_in[doc_suratnikah,jpg,jpeg,png,pdf]',
    //             'errors' => [
    //                 'max_size' => 'Ukuran file Surat Nikah maksimal 1 MB.',
    //                 'ext_in'   => 'Format file Surat Nikah harus JPG, PNG, atau PDF.'
    //             ]
    //         ]
    //     ];


    //     // Cek validasi
    //     if (! $this->validate($validationRule)) {
    //         return redirect()->back()->withInput()->with('error', $this->validator->listErrors());
    //     }

    //     // Ambil data input
    //     $idKamar = $this->request->getPost('id_kamar');
    //     $tglPengisian = $this->request->getPost('tgl_pengisian');

    //     // Format tanggal jadi ddmmyyyy
    //     $tglFormatted = date('dmY', strtotime($tglPengisian));

    //     // Generate ID Pengajuan unik langsung (2 digit random)
    //     do {
    //         $kodeUnik = 'PJ' . $tglFormatted . $idKamar . sprintf('%02d', rand(0, 99));
    //         $exists = $this->pengajuanModel->where('id_pengajuan', $kodeUnik)->first();
    //     } while ($exists); // ulangi kalau ketemu duplikat

    //     // Data yang disimpan
    //     $data = [
    //         'id_pengajuan' => $kodeUnik,
    //         'id_kamar' => $idKamar,
    //         'nama' => $this->request->getPost('nama'),
    //         'pekerjaan' => $this->request->getPost('pekerjaan'),
    //         'status_tenant' => $this->request->getPost('status_tenant'),
    //         'no_whatsapp' => $this->request->getPost('no_whatsapp'),
    //         'kontak_darurat' => $this->request->getPost('kontak_darurat'),
    //         'nama_kontak_darurat' => $this->request->getPost('nama_kontak_darurat'),
    //         'tgl_pengisian' => $tglPengisian
    //     ];

    //     // Folder penyimpanan
    //     $uploadPath = FCPATH . 'uploads/dokumen/';
    //     if (!is_dir($uploadPath)) mkdir($uploadPath, 0777, true);

    //     // Upload File KTP
    //     $ktp = $this->request->getFile('doc_ktp');
    //     if ($ktp && $ktp->isValid()) {
    //         $newName = $ktp->getRandomName();
    //         $ktp->move($uploadPath, $newName);
    //         $data['doc_ktp'] = $newName;
    //     }

    //     // Upload File KK (opsional)
    //     $kk = $this->request->getFile('doc_kk');
    //     if ($kk && $kk->isValid() && !$kk->hasMoved()) {
    //         $newName = $kk->getRandomName();
    //         $kk->move($uploadPath, $newName);
    //         $data['doc_kk'] = $newName;
    //     }

    //     // Upload Surat Nikah (opsional)
    //     $suratNikah = $this->request->getFile('doc_suratnikah');
    //     if ($suratNikah && $suratNikah->isValid() && !$suratNikah->hasMoved()) {
    //         $newName = $suratNikah->getRandomName();
    //         $suratNikah->move($uploadPath, $newName);
    //         $data['doc_suratnikah'] = $newName;
    //     }

    //     // Simpan ke database
    //     $this->pengajuanModel->insert($data);

    //     return redirect()->back()->with('success', 'Pengajuan sewa berhasil dikirim!');
    // }






    // halaman admin
    // public function hapusPengajuan($id_pengajuan)
    // {
    //     $pengajuanModel = new PengajuanModel();
    //     $pengajuan = $pengajuanModel->find($id_pengajuan);

    //     if ($pengajuan) {
    //         $pengajuanModel->delete($id_pengajuan);
    //         session()->setFlashdata('success', 'Data pengajuan berhasil dihapus!');
    //     } else {
    //         session()->setFlashdata('error', 'Data pengajuan tidak ditemukan.');
    //     }

    //     return redirect()->to(base_url('admin/data-pengajuan'));
    // }
    public function hapusPengajuan($id_pengajuan)
    {
        $pengajuanModel = new PengajuanModel();
        $tenantModel = new TenantModel();

        // Cek pengajuan
        $pengajuan = $pengajuanModel->find($id_pengajuan);

        if (!$pengajuan) {
            session()->setFlashdata('error', 'Data pengajuan tidak ditemukan.');
            return redirect()->to(base_url('admin/data-pengajuan'));
        }

        // Cek apakah pengajuan sudah masuk ke tenant
        $cekTenant = $tenantModel->where('id_pengajuan', $id_pengajuan)->first();

        if ($cekTenant) {
            // Sudah jadi tenant -> tidak boleh dihapus, tapi cukup dihilangkan dari list
            session()->setFlashdata('error', 'Pengajuan ini sudah menjadi tenant dan tetap disimpan sebagai arsip!');
        } else {
            // Belum jadi tenant -> boleh dihapus
            $pengajuanModel->delete($id_pengajuan);
            session()->setFlashdata('success', 'Data pengajuan berhasil dihapus!');
        }

        return redirect()->to(base_url('admin/data-pengajuan'));
    }





    // buat akun
    // public function terima($id_pengajuan)
    // {
    //     $pengajuan = $this->pengajuanModel->find($id_pengajuan);
    //     if (!$pengajuan) {
    //         return redirect()->back()->with('error', 'Data pengajuan tidak ditemukan.');
    //     }

    //     $tglLahir = $this->request->getPost('tgl_lahir');
    //     if (!$tglLahir) {
    //         return redirect()->back()->with('error', 'Tanggal lahir wajib diisi.');
    //     }

    //     // Generate password dari tanggal lahir (format: dd-mm-yyyy)
    //     $passwordPlain = date('d-m-Y', strtotime($tglLahir));

    //     // Buat akun tenant baru
    //     $userModel = new \App\Models\UserModel();
    //     $userModel->insert([
    //         'username'    => $pengajuan['no_whatsapp'], // ambil dari data pengajuan
    //         'password'    => password_hash($passwordPlain, PASSWORD_DEFAULT),
    //         'role'        => 'tenant',
    //         'status'      => 'aktif',
    //         'profile_img' => '' // biar gak null
    //     ]);

    //     // (opsional) hapus pengajuan setelah diterima
    //     // $this->pengajuanModel->delete($id_pengajuan);

    //     // Pesan sukses
    //     return redirect()->to('/admin/data-pengajuan')
    //         ->with('success', 'Akun tenant berhasil dibuat! Password: ' . $passwordPlain);
    // }



    // public function terima($id_pengajuan)
    // {
    //     $pengajuan = $this->pengajuanModel->find($id_pengajuan);
    //     if (!$pengajuan) {
    //         return redirect()->back()->with('error', 'Data pengajuan tidak ditemukan.');
    //     }

    //     $tglLahir = $this->request->getPost('tgl_lahir');
    //     if (!$tglLahir) {
    //         return redirect()->back()->with('error', 'Tanggal lahir wajib diisi.');
    //     }

    //     // Cek kamar
    //     $kamarModel = new \App\Models\KamarModel();
    //     $kamar = $kamarModel->find($pengajuan['id_kamar']);

    //     if (!$kamar) {
    //         return redirect()->back()->with('error', 'Kamar tidak ditemukan.');
    //     }

    //     if ($kamar['status_kamar'] === 'terisi') {
    //         return redirect()->back()->with('error', "Kamar {$kamar['id_kamar']} sudah ada tenant yang menempati.");
    //     }


    //     // 1️⃣ Generate password dari tanggal lahir
    //     $passwordPlain = date('d-m-Y', strtotime($tglLahir));

    //     // 2️⃣ Buat akun user baru
    //     $userModel = new \App\Models\UserModel();
    //     $idUser = $userModel->insert([
    //         'username'    => $pengajuan['no_whatsapp'],
    //         'password'    => password_hash($passwordPlain, PASSWORD_DEFAULT),
    //         'role'        => 'tenant',
    //         'status'      => 'aktif',
    //         'profile_img' => ''
    //     ]);

    //     // 3️⃣ Buat ID Tenant otomatis
    //     $idSuffix = substr($pengajuan['id_pengajuan'], -6); // ambil 6 karakter terakhir
    //     $idTenant = $idSuffix;

    //     // 4️⃣ Simpan data ke tabel tenant
    //     $tenantModel = new \App\Models\TenantModel();
    //     $tenantModel->insert([
    //         'id_tenant'     => $idTenant,
    //         'id_user'       => $idUser,
    //         'id_pengajuan'  => $pengajuan['id_pengajuan'],
    //         'id_kamar'      => $pengajuan['id_kamar'],
    //     ]);

    //     // 5️⃣ Update status_kamar jadi 'terisi'
    //     $kamarModel->update($pengajuan['id_kamar'], [
    //         'status_kamar' => 'terisi'
    //     ]);

    //     // 6️⃣ Notifikasi
    //     return redirect()->to('/admin/data-pengajuan')
    //         ->with('success', "Akun tenant berhasil dibuat! Password: $passwordPlain dan kamar {$kamar['id_kamar']} otomatis terisi.");
    // }








    // 10/23/2025
    // public function terima($id_pengajuan)
    // {
    //     $pengajuan = $this->pengajuanModel->find($id_pengajuan);
    //     if (!$pengajuan) {
    //         return redirect()->back()->with('error', 'Data pengajuan tidak ditemukan.');
    //     }

    //     $tglLahir = $this->request->getPost('tgl_lahir');
    //     if (!$tglLahir) {
    //         return redirect()->back()->with('error', 'Tanggal lahir wajib diisi.');
    //     }

    //     // Cek kamar
    //     $kamarModel = new \App\Models\KamarModel();
    //     $kamar = $kamarModel->find($pengajuan['id_kamar']);

    //     if (!$kamar) {
    //         return redirect()->back()->with('error', 'Kamar tidak ditemukan.');
    //     }

    //     if ($kamar['status_kamar'] === 'terisi') {
    //         return redirect()->back()->with('error', "Kamar {$kamar['id_kamar']} sudah ada tenant yang menempati.");
    //     }

    //     // 1️⃣ Generate password dari tanggal lahir
    //     $passwordPlain = date('d-m-Y', strtotime($tglLahir));

    //     // 2️⃣ Buat akun user baru
    //     $userModel = new \App\Models\UserModel();
    //     $idUser = $userModel->insert([
    //         'username'    => $pengajuan['no_whatsapp'],
    //         'password'    => password_hash($passwordPlain, PASSWORD_DEFAULT),
    //         'role'        => 'tenant',
    //         'status'      => 'aktif',
    //         'profile_img' => ''
    //     ]);

    //     // 3️⃣ Buat ID Tenant otomatis
    //     $idSuffix = substr($pengajuan['id_pengajuan'], -6); // ambil 6 karakter terakhir
    //     $idTenant = $idSuffix;

    //     // 4️⃣ Simpan data ke tabel tenant
    //     $tenantModel = new \App\Models\TenantModel();
    //     $tenantModel->insert([
    //         'id_tenant'     => $idTenant,
    //         'id_user'       => $idUser,
    //         'id_pengajuan'  => $pengajuan['id_pengajuan'],
    //         'id_kamar'      => $pengajuan['id_kamar'],
    //     ]);

    //     // 5️⃣ Update status_kamar jadi 'terisi'
    //     $kamarModel->update($pengajuan['id_kamar'], [
    //         'status_kamar' => 'terisi'
    //     ]);

    //     // 6️⃣ Buat tagihan pertama otomatis
    //     $tagihanModel = new \App\Models\TagihanModel();
    //     $tglPengisian = date('dmY', strtotime($pengajuan['tgl_pengisian']));
    //     $idTagihan = 'TG' . $idTenant . $tglPengisian;

    //     $tagihanModel->insert([
    //         'id_tagihan'   => $idTagihan,
    //         'id_tenant'    => $idTenant,
    //         'tgl_tagihan'  => $pengajuan['tgl_pengisian'],
    //         'jml_tagihan' => $kamar['harga_sewa'], // otomatis pakai harga kamar
    //         'status_tagihan'       => 'belum_bayar',
    //         'jatuh_tempo'  => date('Y-m-d', strtotime('+1 month', strtotime($pengajuan['tgl_pengisian']))),
    //         'keterangan'       => 'Tagihan Wajib (pembayaran pertama) di Tanggal Pengisian',
    //         'bukti_pembayaran'       => '',

    //     ]);

    //     // 7️⃣ Notifikasi
    //     return redirect()->to('/admin/data-pengajuan')
    //         ->with('success', "Akun tenant berhasil dibuat! Password: $passwordPlain, kamar {$kamar['id_kamar']} otomatis terisi, dan tagihan pertama telah dibuat (ID: $idTagihan).");
    // }





    public function terima($id_pengajuan)
    {
        $pengajuan = $this->pengajuanModel->find($id_pengajuan);
        if (!$pengajuan) {
            return redirect()->back()->with('error', 'Data pengajuan tidak ditemukan.');
        }

        $tglLahir = $this->request->getPost('tgl_lahir');
        if (!$tglLahir) {
            return redirect()->back()->with('error', 'Tanggal lahir wajib diisi.');
        }

        // Cek kamar
        $kamarModel = new \App\Models\KamarModel();
        $kamar = $kamarModel->find($pengajuan['id_kamar']);

        if (!$kamar) {
            return redirect()->back()->with('error', 'Kamar tidak ditemukan.');
        }

        if ($kamar['status_kamar'] === 'terisi') {
            return redirect()->back()->with('error', "Kamar {$kamar['id_kamar']} sudah ada tenant yang menempati.");
        }

        //  Generate password dari tanggal lahir
        $passwordPlain = date('d-m-Y', strtotime($tglLahir));

        //  Cek username/no_whatsapp apakah sudah ada
        $userModel = new \App\Models\UserModel();
        $existingUser = $userModel->where('username', $pengajuan['no_whatsapp'])->first();
        if ($existingUser) {
            return redirect()->back()->with('error', "Nomor WhatsApp {$pengajuan['no_whatsapp']} sudah terdaftar sebagai username.");
        }

        //  Buat akun user baru
        $idUser = $userModel->insert([
            'username'    => $pengajuan['no_whatsapp'],
            'password'    => password_hash($passwordPlain, PASSWORD_DEFAULT),
            'role'        => 'tenant',
            'status'      => 'aktif',
            'profile_img' => ''
        ]);

        //  Buat ID Tenant otomatis
        $idSuffix = substr($pengajuan['id_pengajuan'], -6); // ambil 6 karakter terakhir
        $idTenant = $idSuffix;

        //  Simpan data ke tabel tenant
        $tenantModel = new \App\Models\TenantModel();
        $tenantModel->insert([
            'id_tenant'     => $idTenant,
            'id_user'       => $idUser,
            'id_pengajuan'  => $pengajuan['id_pengajuan'],
            'id_kamar'      => $pengajuan['id_kamar'],
        ]);

        //  Update status_kamar jadi 'terisi'
        $kamarModel->update($pengajuan['id_kamar'], [
            'status_kamar' => 'terisi'
        ]);

        //  Buat tagihan pertama otomatis
        $tagihanModel = new \App\Models\TagihanModel();
        $tglPengisian = date('dmY', strtotime($pengajuan['tgl_pengisian']));
        $idTagihan = 'TG' . $idTenant . $tglPengisian;

        $tagihanModel->insert([
            'id_tagihan'       => $idTagihan,
            'id_tenant'        => $idTenant,
            'tgl_tagihan'      => $pengajuan['tgl_pengisian'],
            'jml_tagihan'      => $kamar['harga_sewa'], // otomatis pakai harga kamar
            'status_tagihan'   => 'belum_bayar',
            'jatuh_tempo'      => date('Y-m-d', strtotime('+1 month', strtotime($pengajuan['tgl_pengisian']))),
            'keterangan'       => 'Tagihan Wajib (pembayaran pertama) di Tanggal Pengisian',
            'bukti_pembayaran' => '',
        ]);

        //  Notifikasi
        return redirect()->to('/admin/data-pengajuan')
            ->with('success', "Akun tenant berhasil dibuat! Password: $passwordPlain, kamar {$kamar['id_kamar']} otomatis terisi, dan tagihan pertama telah dibuat (ID: $idTagihan).");
    }
}
