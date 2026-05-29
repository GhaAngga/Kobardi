<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class RemoveHargaSatuanDanSubtotalDariPesananDetail extends Migration
{
    public function up()
    {
        // Menghapus kolom harga_satuan dan subtotal
        $this->forge->dropColumn('pesanan_detail', ['harga_satuan', 'subtotal']);
    }

    public function down()
    {
        // // Menambahkan kembali kolom harga_satuan dan subtotal jika rollback
        // $this->forge->addColumn('pesanan_detail', [
        //     'harga_satuan' => [
        //         'type' => 'FLOAT',
        //         'constraint' => '10,2',
        //     ],
        //     'subtotal' => [
        //         'type' => 'FLOAT',
        //         'constraint' => '10,2',
        //     ],
        // ]);
    }
}
