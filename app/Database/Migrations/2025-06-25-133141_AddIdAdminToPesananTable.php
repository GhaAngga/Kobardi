<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddIdAdminToPesananTable extends Migration
{
    public function up()
    {
        $this->forge->addColumn('pesanan', [
            'id_admin' => [
                'type' => 'INT',
                'unsigned' => true,
                'null' => true,
                'after' => 'id_pembeli'
            ]
        ]);

        $this->forge->addForeignKey('id_admin', 'admin', 'id_admin', 'CASCADE', 'CASCADE');
    }

    public function down()
    {
        $this->forge->dropForeignKey('pesanan', 'pesanan_id_admin_foreign'); // 
        $this->forge->dropColumn('pesanan', 'id_admin');
    }
}
