<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateIdentitasTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id_identitas' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'auto_increment' => true,
            ],
            'nama_app' => [
                'type'       => 'VARCHAR',
                'constraint' => '50',
                'null'       => false,
            ],
            'alamat_app' => [
                'type'       => 'TEXT',
                'null'       => false,
            ],
            'email_app' => [
                'type'       => 'VARCHAR',
                'constraint' => '50',
                'null'       => false,
            ],
            'nomor_hp' => [
                'type'       => 'CHAR',
                'constraint' => '15',
                'null'       => false,
            ],
        ]);
        $this->forge->addKey('id_identitas', true);
        $this->forge->createTable('identitas');
    }

    public function down()
    {
        $this->forge->dropTable('identitas');
    }
}
