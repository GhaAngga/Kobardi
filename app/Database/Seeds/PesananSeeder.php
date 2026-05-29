<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class PesananSeeder extends Seeder
{
    public function run()
    {
        $this->db->query("ALTER TABLE produk AUTO_INCREMENT = 1");
        $data = [
            [
                'id_pembeli'         => 1,
                'tanggal_pesanan'    => date('Y-m-d H:i:s'),
                'metode_pembayaran'  => 'cod',
                'metode_pengambilan' => 'antar',
                'total_harga'        => 1000,
                'status_pesanan'     => 'diproses',
                'status_pembayaran'  => 'belum bayar',
                'created_at'         => date('Y-m-d H:i:s'),
            ],
        ];

        $this->db->table('pesanan')->insertBatch($data);
    }
}
