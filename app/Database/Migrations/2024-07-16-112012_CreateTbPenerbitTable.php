<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateTbPenerbitTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id_penerbit' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'auto_increment' => true,
                'null'       => true,
            ],
            'kode_penerbit' => [
                'type'       => 'VARCHAR',
                'constraint' => 11,
                'null'       => false,
            ],
            'nama_penerbit' => [
                'type'       => 'VARCHAR',
                'constraint' => 50,
                'null'       => false,
            ],
        ]);
        $this->forge->addKey('id_penerbit', true);
        $this->forge->createTable('tb_penerbit');
    }

    public function down()
    {
        $this->forge->dropTable('tb_penerbit');
    }
}
