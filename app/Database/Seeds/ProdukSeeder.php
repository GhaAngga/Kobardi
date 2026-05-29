<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class ProdukSeeder extends Seeder
{
    public function run()
    {
        $this->db->query("ALTER TABLE produk AUTO_INCREMENT = 1");
        $this->db->table('produk')->truncate(); // hapus semua data dulu
        $data = [
            [
                'nama_produk' => 'Kelapa - Urap',
                'kategori'    => 'Kelapa Tua',
                'satuan'      => 'butir',
                'harga'       => 10000,
                'keterangan'  => 'Kelapa Parut khusus untuk Urap (1 Kantong Parutan Kasar Kelapa Parut)',
                'foto_produk' => 'kelapaUrap.jpg',

            ],
            [
                'nama_produk' => 'Kelapa - Getuk',
                'kategori'    => 'Kelapa Tua/Sedang',
                'satuan'      => 'butir',
                'harga'       => 10000,
                'keterangan'  => 'Kelapa Parut khusus untuk Getuk (1 Kantong Parutan Halus Kelapa Parut)',
                'foto_produk' => 'kelapaGetuk.jpg',

            ],
            [
                'nama_produk' => 'Kelapa - Klepon',
                'kategori'    => 'Kelapa Tua/Sedang',
                'satuan'      => 'butir',
                'harga'       => 10000,
                'keterangan'  => 'Kelapa Parut khusus untuk Klepon (1 Kantong Parutan Halus Kelapa Parut)',
                'foto_produk' => 'kelapaKlepon.jpg',

            ],
            [
                'nama_produk' => 'Kelapa - Wajik',
                'kategori'    => 'Kelapa Tua',
                'satuan'      => 'butir',
                'harga'       => 10000,
                'keterangan'  => 'Kelapa Parut khusus untuk Wajik (1 Kantong Parutan Kasar Kelapa Parut)',
                'foto_produk' => 'kelapaWajik.jpg',

            ],
            [
                'nama_produk' => 'Kelapa - Lupis',
                'kategori'    => 'Kelapa Tua',
                'satuan'      => 'butir',
                'harga'       => 10000,
                'keterangan'  => 'Kelapa Parut khusus untuk Lupis (1 Kantong Parutan Kasar/Halus Kelapa Parut)',
                'foto_produk' => 'kelapaLupis.jpg',

            ],
            [
                'nama_produk' => 'Kelapa - Ketan',
                'kategori'    => 'Kelapa Tua',
                'satuan'      => 'butir',
                'harga'       => 10000,
                'keterangan'  => 'Kelapa Parut khusus untuk Ketan Serundeng (1 Kantong Parutan Kasar Kelapa Parut)',
                'foto_produk' => 'kelapaKetan.jpg',

            ],
            [
                'nama_produk' => 'Kelapa - KuePutu',
                'kategori'    => 'Kelapa Tua/Sedang',
                'satuan'      => 'butir',
                'harga'       => 10000,
                'keterangan'  => 'Kelapa Parut khusus untuk KuePutu (1 Kantong Parutan Halus Kelapa Parut)',
                'foto_produk' => 'kelapaKuePutu.jpg',
            ],
            [
                'nama_produk' => 'Kelapa - Uli',
                'kategori'    => 'Kelapa Sedang',
                'satuan'      => 'butir',
                'harga'       => 10000,
                'keterangan'  => 'Kelapa Parut khusus untuk Uli (1 Kantong Parutan Halus Kelapa Parut)',
                'foto_produk' => 'kelapaKetan.jpg',
            ],
            [
                'nama_produk' => 'Santan - Rendang',
                'kategori'    => 'Kelapa Tua',
                'satuan'      => 'kg',
                'harga'       => 15000,
                'keterangan'  => 'Santan Kelapa khusus untuk Rendang (1 Kantong Santan Kental & 1 Kantong Santan Encer)',
                'foto_produk' => 'santanRendang.jpg',
            ],
            [
                'nama_produk' => 'Santan - Sayur',
                'kategori'    => 'Kelapa Sedang',
                'satuan'      => 'kg',
                'harga'       => 15000,
                'keterangan'  => 'Santan Kelapa khusus untuk Sayur (1 Kantong Santan Kental & 1 Kantong Santan Encer)',
                'foto_produk' => 'santanSayur.jpg',
            ],
            [
                'nama_produk' => 'Santan - Burcang',
                'kategori'    => 'Kelapa Tua/Sedang',
                'satuan'      => 'kg',
                'harga'       => 12000,
                'keterangan'  => 'Santan Kelapa khusus untuk Bubur Kacang (1 Kantong Santan Campuran)',
                'foto_produk' => 'santanBurcang.jpg',
            ],
            [
                'nama_produk' => 'Santan - NasiUduk',
                'kategori'    => 'Kelapa Tua/Sedang',
                'satuan'      => 'kg',
                'harga'       => 12000,
                'keterangan'  => 'Santan Kelapa khusus untuk Bubur Kacang (1 Kantong Santan Campuran)',
                'foto_produk' => 'santanBurcang.jpg',
            ],
            [
                'nama_produk' => 'Santan - SotoRb',
                'kategori'    => 'Kelapa Sedang',
                'satuan'      => 'kg',
                'harga'       => 12000,
                'keterangan'  => 'Santan Kelapa khusus untuk Soto Ringan Bersantan seperti : Soto Madura (1 Kantong Santan Campuran)',
                'foto_produk' => 'santanRb.jpg',
            ],
            [
                'nama_produk' => 'Santan - SotoBs',
                'kategori'    => 'Kelapa Tua',
                'satuan'      => 'kg',
                'harga'       => 12000,
                'keterangan'  => 'Santan Kelapa khusus untuk Soto Bersantan seperti : Soto Babat, Soto Tangkar (1 Kantong Santan Campuran dengan sedikit tambahan air)',
                'foto_produk' => 'santanBs.jpg',
            ],
            [
                'nama_produk' => 'Santan - Opor',
                'kategori'    => 'Kelapa Tua',
                'satuan'      => 'kg',
                'harga'       => 15000,
                'keterangan'  => 'Santan Kelapa khusus untuk Opor Ayam(1 Kantong Santan Kental & 1 Kantong Santan Encer)',
                'foto_produk' => 'santanOpor.jpg',
            ],
            [
                'nama_produk' => 'Santan - CendolDawet',
                'kategori'    => 'Kelapa Tua/Sedang',
                'satuan'      => 'kg',
                'harga'       => 15000,
                'keterangan'  => 'Santan Kelapa khusus untuk Cendol Dawet (1 Kantong Santan Campuran dengan sedikit tambahan air)',
                'foto_produk' => 'santanCendolDawet.jpg',
            ],
            [
                'nama_produk' => 'Santan - Kolak',
                'kategori'    => 'Kelapa Tua',
                'satuan'      => 'kg',
                'harga'       => 12000,
                'keterangan'  => 'Santan Kelapa khusus untuk Kolak (1 Kantong Santan Campuran dengan sedikit tambahan air)',
                'foto_produk' => 'santanKolak.jpg',
            ],
            [
                'nama_produk' => 'MinyakKlp Mix Kunyit',
                'kategori'    => 'Minyak Kelapa',
                'satuan'      => 'kemasan',
                'harga'       => 10000,
                'keterangan'  => 'Minyak Kelapa dengan Campuran Kunyit (500 ml/kemasan) ',
                'foto_produk' => 'minyakKelapaMix.jpg',
            ],
            [
                'nama_produk' => 'MinyakKlp Murni',
                'kategori'    => 'Minyak Kelapa',
                'satuan'      => 'kemasan',
                'harga'       => 10000,
                'keterangan'  => 'Minyak Kelapa Murni tanpa Campuran (500 ml/kemasan)',
                'foto_produk' => 'minyakKelapaMurni.jpg',
            ],
            [
                'nama_produk' => 'Tusuk Sate',
                'kategori'    => 'Keperluan Tambahan',
                'satuan'      => 'per ikat',
                'harga'       => 2000,
                'keterangan'  => '1 Ikat berisi 20 Tusuk Sate',
                'foto_produk' => 'tusukSate.jpg',
            ],
            [
                'nama_produk' => 'Plastik Tengahan',
                'kategori'    => 'Keperluan Tambahan',
                'satuan'      => 'bungkus',
                'harga'       => 7500,
                'keterangan'  => 'Plastik Bawang (PE) ukuran 12x25 - 1 bungkus berisi 100 Lembar Plastik',
                'foto_produk' => 'plastikTengahan.jpg',
            ],
            [
                'nama_produk' => 'Plastik Prapatan',
                'kategori'    => 'Keperluan Tambahan',
                'satuan'      => 'bungkus',
                'harga'       => 7500,
                'keterangan'  => 'Plastik Prapatan Bawang (PE) ukuran 10x20 - 1 bungkus berisi 100 Lembar Plastik',
                'foto_produk' => 'plastikPrapatan.jpg',
            ],
            [
                'nama_produk' => 'Plastik Cowboy17',
                'kategori'    => 'Keperluan Tambahan',
                'satuan'      => 'bungkus',
                'harga'       => 7000,
                'keterangan'  => 'Plastik Cowboy Putih Uk 17 - 1 bungkus berisi 50 Lembar Plastik',
                'foto_produk' => 'plastikCowboy17.jpg',
            ],
            [
                'nama_produk' => 'Plastik Dyna17',
                'kategori'    => 'Keperluan Tambahan',
                'satuan'      => 'bungkus',
                'harga'       => 12000,
                'keterangan'  => 'Plastik Dyna Putih Uk 17 - 1 bungkus berisi 100 Lembar Plastik',
                'foto_produk' => 'plastikDyna17.jpg',
            ],
            [
                'nama_produk' => 'Koran Kiloan',
                'kategori'    => 'Keperluan Tambahan',
                'satuan'      => 'kg',
                'harga'       => 18000,
                'keterangan'  => 'Koran random (Tempo, Media China, dll) dengan Satuan Kilogram',
                'foto_produk' => 'koranKiloan.jpg',
            ],
            [
                'nama_produk' => 'Karet Merah',
                'kategori'    => 'Keperluan Tambahan',
                'satuan'      => 'g',
                'harga'       => 6000,
                'keterangan'  => 'Karet Gelang Sakura Merah (500gram)',
                'foto_produk' => 'karetMerah.jpg',
            ],
            [
                'nama_produk' => 'Santan - CehunTiau',
                'kategori'    => 'Kelapa Tua/Sedang',
                'satuan'      => 'kg',
                'harga'       => 30000,
                'keterangan'  => 'Santan Kelapa khusus untuk Ce Hun Tiau (1 Kantong Santan Kental Murni tanpa Tambahan Air)',
                'foto_produk' => 'santanKolak.jpg',
            ],
        ];
        $batch_size = 10; // Menentukan ukuran batch
        $chunks = array_chunk($data, $batch_size); // Membagi data menjadi beberapa chunk

        foreach ($chunks as $chunk) {
            $this->db->table('produk')->insertBatch($chunk); // Insert data batch per potongan
            // $this->db->table('produk')->insertBatch($data);
        }

        // Insert data ke tabel
    }
}
