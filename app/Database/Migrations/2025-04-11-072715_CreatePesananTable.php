<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreatePesananTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'id_pembeli' => [
                'type'     => 'INT',
                'unsigned' => true,
            ],
            'tanggal_pesanan' => [
                'type' => 'DATETIME',
            ],
            'metode_pembayaran' => [
                'type'       => 'VARCHAR',
                'constraint' => 20, // contoh: 'cod', 'midtrans', 'tf'
            ],
            'metode_pengambilan' => [
                'type'       => 'VARCHAR',
                'constraint' => 20, // contoh: 'antar', 'ambil'
            ],
            'total_harga' => [
                'type'       => 'DECIMAL',
                'constraint' => '12,2',
            ],
            'status_pesanan' => [
                'type'       => 'VARCHAR',
                'constraint' => 50, // contoh: 'diproses', 'siap', 'selesai'
            ],
            'status_pembayaran' => [
                'type'       => 'VARCHAR',
                'constraint' => 50, // contoh: 'belum bayar', 'berhasil'
            ],
            'created_at' => [
                'type'    => 'TIMESTAMP',
                'null'    => true,
                'default' => null,
            ],
        ]);

        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('id_pembeli', 'pembeli', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('pesanan');
    }

    public function down()
    {
        $this->forge->dropTable('pesanan');
    }
}
