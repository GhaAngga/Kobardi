<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\KamarModel;

class KamarController extends BaseController
{

    public function kamarSatu()
    {
        return view('pages/kamar/kamarSatu');
    }
    public function create()
    {
        return view('admin/kamar/create');
    }

    public function edit($id_kamar)
    {
        $kamarModel = new \App\Models\KamarModel();
        $kamar = $kamarModel->find($id_kamar);

        if (!$kamar) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException("Data kamar dengan ID $id_kamar tidak ditemukan.");
        }

        // Ambil dan pecah data galeri (kalau disimpan dalam bentuk string/JSON)
        $gambar_kamar = [];
        if (!empty($kamar['img_kamar'])) {
            // Cek apakah disimpan dalam format JSON atau string dipisah koma
            if ($this->isJson($kamar['img_kamar'])) {
                $gambar_kamar = json_decode($kamar['img_kamar'], true);
            } else {
                $gambar_kamar = explode(',', $kamar['img_kamar']);
            }
        }

        return view('admin/kamar/edit', [
            'kamar' => $kamar,
            'gambar_kamar' => $gambar_kamar
        ]);
    }

    /**
     * Cek apakah string dalam format JSON
     */
    private function isJson($string)
    {
        json_decode($string);
        return (json_last_error() == JSON_ERROR_NONE);
    }



    public function kelolaKamar()
    {
        $kamarModel = new \App\Models\KamarModel();
        $data['kamarList'] = $kamarModel->findAll();

        return view('admin/kelolaKamar', $data);
    }


    // public function store()
    // {
    //     $kamarModel = new KamarModel();

    //     // Ambil data dari form
    //     $no_kamar   = $this->request->getPost('no_kamar');
    //     $kategori   = strtolower($this->request->getPost('kategori')); // atas/bawah
    //     $deskripsi  = $this->request->getPost('deskripsi');
    //     $harga      = $this->request->getPost('harga_sewa');
    //     $status = $this->request->getPost('status_kamar') ?: 'kosong';
    //     $fasilitas  = $this->request->getPost('fasilitas') ?? [];

    //     // ✅ Generate ID kamar otomatis (contoh: K6A atau K6B)
    //     $prefix = 'K';
    //     $kodeKategori = ($kategori == 'atas') ? 'A' : 'B';
    //     $id_kamar = $prefix . $no_kamar . $kodeKategori;

    //     // ✅ Upload thumbnail utama
    //     $thumbnailFile = $this->request->getFile('thumbnail');
    //     $namaThumbnail = null;
    //     if ($thumbnailFile && $thumbnailFile->isValid() && !$thumbnailFile->hasMoved()) {
    //         $namaThumbnail = $thumbnailFile->getRandomName();
    //         $thumbnailFile->move('uploads/kamar/thumbnail', $namaThumbnail);
    //     }

    //     // ✅ Upload galeri (foto tambahan)
    //     $galeriFiles = $this->request->getFiles();
    //     $galeriNames = [];
    //     if (isset($galeriFiles['img_kamar'])) {
    //         foreach ($galeriFiles['img_kamar'] as $file) {
    //             if ($file->isValid() && !$file->hasMoved()) {
    //                 $newName = $file->getRandomName();
    //                 $file->move('uploads/kamar/galeri', $newName);
    //                 $galeriNames[] = $newName;
    //             }
    //         }
    //     }

    //     // ✅ Siapkan data untuk disimpan ke DB
    //     $data = [
    //         'id_kamar'      => $id_kamar,
    //         'no_kamar'      => $no_kamar,
    //         'kategori'      => $kategori,
    //         'img_kamar'     => json_encode($galeriNames), // semua foto galeri
    //         'thumbnail'     => $namaThumbnail,            // satu gambar utama
    //         'status_kamar'  => $status,
    //         'harga_sewa'    => $harga,
    //         'deskripsi'     => $deskripsi,
    //         'fasilitas'     => implode(', ', $fasilitas),
    //     ];

    //     // ✅ Cek duplikat biar ga dobel ID kamar
    //     if ($kamarModel->find($id_kamar)) {
    //         return redirect()->back()->with('error', 'Kamar dengan ID ' . $id_kamar . ' sudah ada!');
    //     }

    //     // ✅ Simpan ke database
    //     $kamarModel->insert($data);

    //     return redirect()->to(base_url('admin/kamar'))->with('success', 'Data kamar berhasil ditambahkan!');
    // }


    public function store()
    {
        $kamarModel = new KamarModel();

        // Ambil data dari form
        $no_kamar_input = $this->request->getPost('no_kamar');
        $no_kamar = sprintf('%02d', $no_kamar_input); // 
        $kategori = strtolower($this->request->getPost('kategori'));
        $deskripsi = $this->request->getPost('deskripsi');
        $harga = $this->request->getPost('harga_sewa');
        $status = $this->request->getPost('status_kamar') ?: 'kosong';
        $fasilitas = $this->request->getPost('fasilitas') ?? [];

        $prefix = 'K';
        $kodeKategori = ($kategori == 'atas') ? 'A' : 'B';
        $id_kamar = $prefix . $no_kamar . $kodeKategori;

        $thumbnailFile = $this->request->getFile('thumbnail');
        $namaThumbnail = null;
        if ($thumbnailFile && $thumbnailFile->isValid() && !$thumbnailFile->hasMoved()) {
            $namaThumbnail = $thumbnailFile->getRandomName();
            $thumbnailFile->move('uploads/kamar/thumbnail', $namaThumbnail);
        }

        $galeriFiles = $this->request->getFiles();
        $galeriNames = [];
        if (isset($galeriFiles['img_kamar'])) {
            foreach ($galeriFiles['img_kamar'] as $file) {
                if ($file->isValid() && !$file->hasMoved()) {
                    $newName = $file->getRandomName();
                    $file->move('uploads/kamar/galeri', $newName);
                    $galeriNames[] = $newName;
                }
            }
        }

        $data = [
            'id_kamar' => $id_kamar,
            'no_kamar' => $no_kamar,
            'kategori' => $kategori,
            'img_kamar' => json_encode($galeriNames),
            'thumbnail' => $namaThumbnail,
            'status_kamar' => $status,
            'harga_sewa' => $harga,
            'deskripsi' => $deskripsi,
            'fasilitas' => implode(', ', $fasilitas),
        ];

        // Cek duplikat biar ga dobel ID kamar
        if ($kamarModel->find($id_kamar)) {
            return redirect()->back()->with('error', 'Kamar dengan ID ' . $id_kamar . ' sudah ada!');
        }

        // Simpan ke database
        $kamarModel->insert($data);

        return redirect()->to(base_url('admin/kamar'))->with('success', 'Data kamar berhasil ditambahkan!');
    }
    public function update($id_kamar)
    {
        $kamarModel = new \App\Models\KamarModel();
        $kamarLama = $kamarModel->find($id_kamar);

        if (!$kamarLama) {
            return redirect()->back()->with('error', 'Data kamar tidak ditemukan!');
        }

        // 🔹 Ambil data dari form
        $no_kamar_input = $this->request->getPost('no_kamar') ?? $kamarLama['no_kamar'];
        $no_kamar = sprintf('%02d', $no_kamar_input); // ✅ 2 digit
        $kategori = strtolower($this->request->getPost('kategori') ?? $kamarLama['kategori']);
        $deskripsi = $this->request->getPost('deskripsi') ?? $kamarLama['deskripsi'];
        $harga = $this->request->getPost('harga_sewa') ?? $kamarLama['harga_sewa'];
        $status = $this->request->getPost('status') ?? $kamarLama['status_kamar'];
        $fasilitas = $this->request->getPost('fasilitas') ?? explode(',', $kamarLama['fasilitas']);

        // 🔹 Generate ID kamar baru sesuai format store()
        $prefix = 'K';
        $kodeKategori = ($kategori == 'atas') ? 'A' : 'B';
        $id_kamar_baru = $prefix . $no_kamar . $kodeKategori;

        // cek duplikat ID baru (kecuali sama dengan ID lama)
        if ($id_kamar_baru !== $id_kamar && $kamarModel->find($id_kamar_baru)) {
            return redirect()->back()->with('error', 'ID kamar baru ' . $id_kamar_baru . ' sudah ada!');
        }

        // 🔹 THUMBNAIL
        $thumbnailFile = $this->request->getFile('thumbnail');
        $namaThumbnail = $kamarLama['thumbnail'];
        if ($thumbnailFile && $thumbnailFile->isValid() && !$thumbnailFile->hasMoved()) {
            if (!empty($kamarLama['thumbnail']) && file_exists('uploads/kamar/thumbnail/' . $kamarLama['thumbnail'])) {
                unlink('uploads/kamar/thumbnail/' . $kamarLama['thumbnail']);
            }
            $namaThumbnail = $thumbnailFile->getRandomName();
            $thumbnailFile->move('uploads/kamar/thumbnail', $namaThumbnail);
        }

        // 🔹 GALERI
        $galeriFiles = $this->request->getFiles();
        $galeriNames = [];
        if (isset($galeriFiles['img_kamar']) && !empty($galeriFiles['img_kamar'][0]->getName())) {
            if (!empty($kamarLama['img_kamar'])) {
                $galeriLama = $this->isJson($kamarLama['img_kamar'])
                    ? json_decode($kamarLama['img_kamar'], true)
                    : array_map('trim', explode(',', $kamarLama['img_kamar']));
                foreach ($galeriLama as $img) {
                    $path = 'uploads/kamar/galeri/' . $img;
                    if (file_exists($path)) unlink($path);
                }
            }
            foreach ($galeriFiles['img_kamar'] as $file) {
                if ($file->isValid() && !$file->hasMoved()) {
                    $newName = $file->getRandomName();
                    $file->move('uploads/kamar/galeri', $newName);
                    $galeriNames[] = $newName;
                }
            }
        } else {
            if (!empty($kamarLama['img_kamar'])) {
                $galeriNames = $this->isJson($kamarLama['img_kamar'])
                    ? json_decode($kamarLama['img_kamar'], true)
                    : array_map('trim', explode(',', $kamarLama['img_kamar']));
            }
        }

        // 🔹 Data update termasuk id_kamar baru
        $dataUpdate = [
            'id_kamar'     => $id_kamar_baru, 
            'no_kamar'     => $no_kamar,
            'kategori'     => $kategori,
            'deskripsi'    => $deskripsi,
            'harga_sewa'   => $harga,
            'status_kamar' => $status,
            'fasilitas'    => implode(', ', $fasilitas),
            'thumbnail'    => $namaThumbnail,
            'img_kamar'    => json_encode($galeriNames),
        ];

        $kamarModel->update($id_kamar, $dataUpdate); // update pakai ID lama

        return redirect()->to(base_url('admin/kamar'))->with('success', 'Data kamar berhasil diperbarui!');
    }



    // public function update($id_kamar)
    // {
    //     $kamarModel = new \App\Models\KamarModel();
    //     $kamarLama = $kamarModel->find($id_kamar);

    //     if (!$kamarLama) {
    //         return redirect()->back()->with('error', 'Data kamar tidak ditemukan!');
    //     }

    //     // 🔹 Ambil data dari form
    //     $no_kamar   = $this->request->getPost('no_kamar') ?? $kamarLama['no_kamar'];
    //     $kategori   = strtolower($this->request->getPost('kategori') ?? $kamarLama['kategori']);
    //     $deskripsi  = $this->request->getPost('deskripsi') ?? $kamarLama['deskripsi'];
    //     $harga      = $this->request->getPost('harga_sewa') ?? $kamarLama['harga_sewa'];
    //     $status     = $this->request->getPost('status') ?? $kamarLama['status_kamar'];
    //     $fasilitas  = $this->request->getPost('fasilitas') ?? explode(',', $kamarLama['fasilitas']);

    //     // 🔹 THUMBNAIL
    //     $thumbnailFile = $this->request->getFile('thumbnail');
    //     $namaThumbnail = $kamarLama['thumbnail']; // default pakai lama

    //     if ($thumbnailFile && $thumbnailFile->isValid() && !$thumbnailFile->hasMoved()) {
    //         // hapus thumbnail lama
    //         if (!empty($kamarLama['thumbnail']) && file_exists('uploads/kamar/thumbnail/' . $kamarLama['thumbnail'])) {
    //             unlink('uploads/kamar/thumbnail/' . $kamarLama['thumbnail']);
    //         }

    //         // upload thumbnail baru
    //         $namaThumbnail = $thumbnailFile->getRandomName();
    //         $thumbnailFile->move('uploads/kamar/thumbnail', $namaThumbnail);
    //     }

    //     // 🔹 GALERI
    //     $galeriFiles = $this->request->getFiles();
    //     $galeriNames = [];

    //     // kalau user upload galeri baru
    //     if (isset($galeriFiles['img_kamar']) && !empty($galeriFiles['img_kamar'][0]->getName())) {

    //         // hapus semua file galeri lama dulu
    //         if (!empty($kamarLama['img_kamar'])) {
    //             if ($this->isJson($kamarLama['img_kamar'])) {
    //                 $galeriLama = json_decode($kamarLama['img_kamar'], true);
    //             } else {
    //                 $galeriLama = array_map('trim', explode(',', $kamarLama['img_kamar']));
    //             }

    //             foreach ($galeriLama as $img) {
    //                 $path = 'uploads/kamar/galeri/' . $img;
    //                 if (file_exists($path)) {
    //                     unlink($path);
    //                 }
    //             }
    //         }

    //         // upload galeri baru
    //         foreach ($galeriFiles['img_kamar'] as $file) {
    //             if ($file->isValid() && !$file->hasMoved()) {
    //                 $newName = $file->getRandomName();
    //                 $file->move('uploads/kamar/galeri', $newName);
    //                 $galeriNames[] = $newName;
    //             }
    //         }
    //     } else {
    //         // kalau gak upload baru, tetap pakai galeri lama
    //         if (!empty($kamarLama['img_kamar'])) {
    //             $galeriNames = $this->isJson($kamarLama['img_kamar'])
    //                 ? json_decode($kamarLama['img_kamar'], true)
    //                 : array_map('trim', explode(',', $kamarLama['img_kamar']));
    //         }
    //     }

    //     // 🔹 Siapkan data untuk update
    //     $dataUpdate = [
    //         'no_kamar'      => $no_kamar,
    //         'kategori'      => $kategori,
    //         'deskripsi'     => $deskripsi,
    //         'harga_sewa'    => $harga,
    //         'status_kamar'  => $status,
    //         'fasilitas'     => implode(', ', $fasilitas),
    //         'thumbnail'     => $namaThumbnail,
    //         'img_kamar'     => json_encode($galeriNames),
    //     ];

    //     $kamarModel->update($id_kamar, $dataUpdate);

    //     return redirect()->to(base_url('admin/kamar'))->with('success', 'Data kamar berhasil diperbarui!');
    // }

    public function delete($id_kamar)
    {
        $kamarModel = new \App\Models\KamarModel();
        $kamar = $kamarModel->find($id_kamar);

        if (!$kamar) {
            return redirect()->back()->with('error', 'Data kamar tidak ditemukan!');
        }

        // 🔹 Hapus thumbnail
        if (!empty($kamar['thumbnail']) && file_exists('uploads/kamar/thumbnail/' . $kamar['thumbnail'])) {
            unlink('uploads/kamar/thumbnail/' . $kamar['thumbnail']);
        }

        // 🔹 Hapus galeri
        if (!empty($kamar['img_kamar'])) {
            $galeri = $this->isJson($kamar['img_kamar'])
                ? json_decode($kamar['img_kamar'], true)
                : array_map('trim', explode(',', $kamar['img_kamar']));

            foreach ($galeri as $img) {
                $path = 'uploads/kamar/galeri/' . $img;
                if (file_exists($path)) {
                    unlink($path);
                }
            }
        }

        // 🔹 Hapus data dari DB
        $kamarModel->delete($id_kamar);

        return redirect()->to(base_url('admin/kamar'))->with('success', 'Data kamar berhasil dihapus!');
    }



    // detail per kamar
    public function detail($id_kamar)
    {
        $kamarModel = new KamarModel();
        $kamar = $kamarModel->find($id_kamar);

        if (!$kamar) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException("Kamar dengan ID $id_kamar tidak ditemukan.");
        }

        // Decode gambar galeri (img_kamar disimpan JSON)
        $galeri = json_decode($kamar['img_kamar'], true) ?? [];

        // Decode fasilitas kalau disimpan string
        $fasilitas = explode(',', $kamar['fasilitas']);

        $data = [
            'title' => 'Detail Kamar ' . $kamar['no_kamar'],
            'kamar' => $kamar,
            'galeri' => $galeri,
            'fasilitas' => $fasilitas
        ];

        return view('pages/kamar/detailKamar', $data);
    }
}
