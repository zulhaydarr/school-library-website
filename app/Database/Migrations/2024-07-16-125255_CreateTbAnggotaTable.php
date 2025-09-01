<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateTbAnggotaTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id_anggota' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'auto_increment' => true,
            ],
            'kode_anggota' => [
                'type'       => 'VARCHAR',
                'constraint' => '11',
                'null'       => false,
            ],
            'nism' => [
                'type'       => 'VARCHAR',
                'constraint' => '6',
                'null'       => false,
            ],
            'fullname' => [
                'type'       => 'VARCHAR',
                'constraint' => '50',
                'null'       => false,
            ],
            'password' => [
                'type'       => 'VARCHAR',
                'constraint' => '60',
                'null'       => false,
            ],
            'kelas' => [
                'type'       => 'ENUM',
                'constraint' => ['7', '8A', '8B', '9A', '9B'],
                'null'       => false,
            ],
            'alamat' => [
                'type'       => 'VARCHAR',
                'constraint' => '255',
                'null'       => false,
            ],
            'peran' => [
                'type'       => 'VARCHAR',
                'constraint' => '15',
                'null'       => false,
            ],
            'terakhir_login' => [
                'type'       => 'TIMESTAMP',
                'null'       => false,
            ],
            'foto_anggota' => [
                'type'       => 'VARCHAR',
                'constraint' => '50',
                'null'       => false,
            ],
        ]);
        $this->forge->addKey('id_anggota', true);
        $this->forge->createTable('tb_anggota');
    }

    public function down()
    {
        $this->forge->dropTable('tb_anggota');
    }
}
