<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class RemoveSatuanFromPesananDetail extends Migration
{
    public function up()
    {
        $this->forge->dropColumn('pesanan_detail', 'satuan');
    }

    public function down()
    {
        // $this->forge->addColumn('pesanan_detail', [
        //     'satuan' => [
        //         'type' => 'VARCHAR',
        //         'constraint' => 50,
        //         'after' => 'nama_produk' // sesuaikan dengan letak kolom sebelumnya
        //     ]
        // ]);
    }
}
