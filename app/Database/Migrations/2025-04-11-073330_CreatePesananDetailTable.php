<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreatePesananDetailTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'             => ['type' => 'INT', 'auto_increment' => true],
            'id_pesanan'     => ['type' => 'INT', 'unsigned' => true],
            'id_produk'      => ['type' => 'INT', 'unsigned' => true],
            'jumlah'         => ['type' => 'INT', 'default' => 1],
            'satuan'         => ['type' => 'VARCHAR', 'constraint' => 20],
            'catatan'        => ['type' => 'TEXT', 'null' => true],
            // 'harga_satuan'   => ['type' => 'DECIMAL', 'constraint' => '12,2'],
            // 'subtotal'       => ['type' => 'DECIMAL', 'constraint' => '12,2'],
        ]);

        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('id_pesanan', 'pesanan', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('id_produk', 'produk', 'id', 'CASCADE', 'CASCADE');

        $this->forge->createTable('pesanan_detail');
    }

    public function down()
    {
        $this->forge->dropTable('pesanan_detail');
    }
}
