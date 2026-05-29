<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;
use App\Models\TagihanModel;
use App\Models\PembayaranModel;
use App\Models\TenantModel;

class Pembayaran extends BaseController
{
    // public function index()
    // {
    //     //
    // }

    public function kwitansi()
    {
        // ambil data dari form modal
        $data = [
            'id_tagihan'  => $this->request->getPost('id_tagihan'),
            'periode'     => $this->request->getPost('periode'),
            'jumlah'      => $this->request->getPost('jumlah'),
            'jatuh_tempo' => $this->request->getPost('jatuh_tempo'),
            'catatan'     => $this->request->getPost('catatan'),
        ];

        // kirim ke view untuk tampilkan kwitansi
        return view('kwitansi/view', ['kwitansi' => $data]);
    }

    public function riwayatBayar($idTenant)
    {
        $tagihanModel = new TagihanModel();
        $tenantModel = new TenantModel();
        $pembayaranModel = new PembayaranModel();

        // Ambil data tenant + pengajuan
        $tenant = $tenantModel
            ->select('tenant.*, pengajuan_tenant.nama, pengajuan_tenant.no_whatsapp')
            ->join('pengajuan_tenant', 'pengajuan_tenant.id_pengajuan = tenant.id_pengajuan', 'left')
            ->where('tenant.id_tenant', $idTenant)
            ->first();

        if (!$tenant) {
            return redirect()->back()->with('error', 'Data tenant tidak ditemukan.');
        }

        // Ambil tagihan terakhir
        $tagihanTerakhir = $tagihanModel
            ->where('id_tenant', $idTenant)
            ->orderBy('tgl_tagihan', 'DESC')
            ->first();

        // Jika belum ada tagihan
        if (!$tagihanTerakhir) {
            $tagihanTerakhir['jml_tagihan'] = $tenant['harga_kamar'] ?? 0;
        }

        // Ambil semua tagihan tenant
        $tagihan = $tagihanModel
            ->where('id_tenant', $idTenant)
            ->orderBy('tgl_tagihan', 'DESC')
            ->findAll();

        // Tambahkan status pembayaran ke setiap tagihan
        foreach ($tagihan as &$t) {
            $pembayaran = $pembayaranModel
                ->where('id_tagihan', $t['id_tagihan'])
                ->first();

            $t['pembayaran'] = $pembayaran;   // ← simpan data pembayaran lengkap
            $t['ada_pembayaran'] = $pembayaran ? true : false;
        }

        $data = [
            'tenant' => $tenant,
            'tagihan' => $tagihan,
            'tagihanTerakhir' => $tagihanTerakhir
        ];

        return view('admin/riwayatBayar', $data);
    }




    // public function riwayatBayar($idTenant)
    // {
    //     $tagihanModel = new TagihanModel();
    //     $tenantModel = new TenantModel();
    //     $pembayaranModel = new PembayaranModel();



    //     // Ambil data tenant (misal buat tampil di atas tabel)
    //     $tenant = $tenantModel
    //         ->select('tenant.*, pengajuan_tenant.nama, pengajuan_tenant.no_whatsapp')
    //         ->join('pengajuan_tenant', 'pengajuan_tenant.id_pengajuan = tenant.id_pengajuan', 'left')
    //         ->where('tenant.id_tenant', $idTenant)
    //         ->first();

    //     if (!$tenant) {
    //         return redirect()->back()->with('error', 'Data tenant tidak ditemukan.');
    //     }



    //     // Ambil tagihan terakhir tenant (kalau ada)
    //     $tagihanTerakhir = $tagihanModel
    //         ->where('id_tenant', $idTenant)
    //         ->orderBy('tgl_tagihan', 'DESC')
    //         ->first();

    //     // Jika belum ada tagihan, pakai harga kamar tenant (misalnya field: harga_kamar)
    //     if (!$tagihanTerakhir) {
    //         $tagihanTerakhir['jml_tagihan'] = $tenant['harga_kamar'] ?? 0;
    //     }


    //     $tagihan = $tagihanModel
    //         ->where('id_tenant', $idTenant)
    //         ->orderBy('tgl_tagihan', 'DESC')
    //         ->findAll();

    //     $pembayaranModel = new PembayaranModel();

    //     foreach ($tagihan as &$t) {
    //         $cekPembayaran = $pembayaranModel
    //             ->where('id_tagihan', $t['id_tagihan'])
    //             ->first();

    //         $t['ada_pembayaran'] = $cekPembayaran ? true : false;
    //     }


    //     $data = [
    //         'tenant' => $tenant,
    //         'tagihan' => $tagihan,
    //         'tagihanTerakhir' => $tagihanTerakhir
    //     ];


    //     return view('admin/riwayatBayar', $data);
    // }

    public function buatTagihan()
    {
        $tagihanModel = new TagihanModel();

        // Ambil data dari form
        $idTenant = $this->request->getPost('id_tenant');
        $jml_tagihan = $this->request->getPost('jml_tagihan');
        $tgl_tagihan = $this->request->getPost('tgl_tagihan');
        $keterangan = $this->request->getPost('keterangan');
        $status_tagihan = $this->request->getPost('status_tagihan');

        // Format tanggal jadi ddmmyyyy (biar rapi)
        $tglFormatted = date('dmY', strtotime($tgl_tagihan));

        // Generate ID Tagihan otomatis
        $idTagihan = 'TG' . $idTenant . $tglFormatted;

        // 🔍 Cek apakah id_tagihan ini sudah ada
        $cekTagihan = $tagihanModel->where('id_tagihan', $idTagihan)->first();

        if ($cekTagihan) {
            // Kalau ada yang sama, jangan insert dan kirim pesan error
            return redirect()->back()->with('error', 'Tagihan dengan tanggal jatuh tempo tersebut sudah ada! Silakan pilih tanggal berbeda.');
        }

        // Data siap disimpan
        $data = [
            'id_tagihan'  => $idTagihan,
            'id_tenant'   => $idTenant,
            'tgl_tagihan' => $tgl_tagihan,
            'jml_tagihan' => $jml_tagihan,
            'status_tagihan'  => $status_tagihan,
            'keterangan'      => $keterangan,
            'bukti_pembayaran'  => '',
        ];

        $tagihanModel->insert($data);

        return redirect()->back()->with('success', 'Tagihan berhasil dibuat!');
    }

    public function updateStatusTagihan($id_tagihan)
    {
        $tagihanModel = new \App\Models\TagihanModel();

        // Ambil status dari POST form
        $statusBaru = $this->request->getPost('status_tagihan');

        // Cek apakah tagihan ada
        $tagihan = $tagihanModel->find($id_tagihan);
        if (!$tagihan) {
            return redirect()->back()->with('error', 'Tagihan tidak ditemukan!');
        }

        // Update status
        $tagihanModel->update($id_tagihan, ['status_tagihan' => $statusBaru]);

        return redirect()->back()->with('success', 'Status tagihan berhasil diperbarui!');
    }

    public function hapusTagihan($id_tagihan)
    {
        $tagihanModel = new TagihanModel();

        // Cek dulu apakah data tagihan ada
        $tagihan = $tagihanModel->find($id_tagihan);
        if (!$tagihan) {
            return redirect()->back()->with('error', 'Data tagihan tidak ditemukan!');
        }

        // Hapus data tagihan berdasarkan ID
        $tagihanModel->delete($id_tagihan);

        return redirect()->back()->with('success', 'Data tagihan berhasil dihapus!');
    }




    // bukti bayar tenant

    // public function buktiPembayaranTenant($idTagihan)
    // {
    //     $pembayaranModel = new PembayaranModel();
    //     $tagihanModel = new TagihanModel();
    //     $tenantModel   = new TenantModel();

    //     // Ambil pembayaran by id_tagihan
    //     $pembayaran = $pembayaranModel
    //         ->where('id_tagihan', $idTagihan)
    //         ->first();

    //     if (!$pembayaran) {
    //         return redirect()->back()->with('error', 'Data pembayaran tidak ditemukan.');
    //     }

    //     // Ambil nama tenant
    //     $tagihan = $tagihanModel->where('id_tagihan', $idTagihan)->first();
    //     $tenant  = $tenantModel->where('id_tenant', $tagihan['id_tenant'])->first();

    //     $pembayaran['nama'] = $tenant['nama_tenant'] ?? '-';
    //     $pembayaran['periode'] = date('d F Y', strtotime($tagihan['tgl_tagihan']));

    //     $data = [
    //         'pembayaran' => $pembayaran
    //     ];

    //     return view('admin/buktiPembayaranTenant', $data);
    // }

    public function buktiPembayaranTenant($idTagihan)
    {
        $pembayaranModel = new PembayaranModel();
        $tagihanModel    = new TagihanModel();
        $tenantModel     = new TenantModel();

        $pembayaran = $pembayaranModel->where('id_tagihan', $idTagihan)->first();
        if (!$pembayaran) {
            return redirect()->back()->with('error', 'Data pembayaran tidak ditemukan.');
        }

        $tagihan = $tagihanModel->where('id_tagihan', $idTagihan)->first();

        // Ambil data tenant
        $tenant  = $tenantModel->getTenantById($tagihan['id_tenant']);

        // Tambahkan data ke array
        $pembayaran['nama']    = $tenant['nama'] ?? '-';
        $pembayaran['periode'] = date('d F Y', strtotime($tagihan['tgl_tagihan']));

        // 🔥 DETEKSI siapa yang akses (admin / tenant)
        $akses = service('uri')->getSegment(1);
        // segment1 = 'admin' atau 'tenant'

        if ($akses === 'tenant') {
            return view('tenant/buktiPembayaranTenant', [
                'pembayaran' => $pembayaran
            ]);
        }

        // default = admin
        return view('admin/buktiPembayaranTenant', [
            'pembayaran' => $pembayaran
        ]);
    }
}
