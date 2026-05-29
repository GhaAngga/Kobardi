<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreatePembeliTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'                => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'nama'              => ['type' => 'VARCHAR', 'constraint' => 100],
            'no_hp'             => ['type' => 'VARCHAR', 'constraint' => 20],
            'alamat'            => ['type' => 'TEXT'],
            'zona_pengiriman'   => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
            'created_at'        => ['type' => 'DATETIME', 'null' => true],
            'updated_at'        => ['type' => 'DATETIME', 'null' => true],
        ]);

        $this->forge->addKey('id', true); // primary key
        $this->forge->createTable('pembeli');
    }

    public function down()
    {
        $this->forge->dropTable('pembeli');
    }
}
