<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class PesananDetailSeeder extends Seeder
{
    public function run()
    {
        $data = [
            // Detail untuk pesanan ID 1
            [
                'id_pesanan'    => 1,
                'id_produk'     => 1,
                'jumlah'        => 3,
                'satuan'        => 'kg',
                'catatan'       => '-',
                // 'harga_satuan'  => 25000.00,
            ],
            [
                'id_pesanan'    => 1,
                'id_produk'     => 2,
                'jumlah'        => 2,
                'satuan'        => 'liter',
                'catatan'       => 'Tanpa plastik',
                // 'harga_satuan'  => 30000.00,
            ],
        ];

        // Hitung subtotal otomatis untuk pesanan_detail
        // $totalHarga = 0;
        // foreach ($data as $item) {
        //     $item['subtotal'] = $item['jumlah'] * $item['harga_satuan'];
        //     $totalHarga += $item['subtotal']; // Jumlahkan subtotal untuk total_harga
        // }
        // // 3 * 25000=75000 subtotal barang 1
        // // 2 * 30000=60000 subtotal barang 1
        // $this->db->table('pesanan_detail')->insertBatch($data);
    }
}
