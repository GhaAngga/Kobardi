<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class PembeliSeeder extends Seeder
{
    public function run()
    {
        $data = [
            [
                'nama' => 'Budi',
                'no_hp' => '08999313205',
                'alamat' => 'PPOB Evacell',
                'zona_pengiriman' => 'Ya',
                'created_at' => date('Y-m-d H:i:s'),
            ],
        ];

        $this->db->table('pembeli')->insertBatch($data);
    }
}
