<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateTbKategoriTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id_kategori' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'auto_increment' => true,
            ],
            'kode_kategori' => [
                'type'       => 'VARCHAR',
                'constraint' => '11',
                'null'       => false,
            ],
            'nama_kategori' => [
                'type'       => 'VARCHAR',
                'constraint' => '50',
                'null'       => false,
            ],
            'singkatan' => [
                'type'       => 'VARCHAR',
                'constraint' => '11',
                'null'       => false,
            ],
        ]);
        $this->forge->addKey('id_kategori', true);
        $this->forge->createTable('tb_kategori');
    }

    public function down()
    {
        $this->forge->dropTable('tb_kategori');
    }
}
