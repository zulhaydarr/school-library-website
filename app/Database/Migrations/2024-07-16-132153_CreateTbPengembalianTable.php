<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateTbPengembalianTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id_pengembalian' => [
                'type'       => 'INT',
                'constraint' => 11,
                'auto_increment' => true,
            ],
            'id_peminjaman' => [
                'type'       => 'INT',
                'constraint' => 11,
                'null'       => false,
            ],
            'status' => [
                'type'       => 'INT',
                'constraint' => 1,
                'null'       => false,
            ],
            'tanggal_balik' => [
                'type'       => 'VARCHAR',
                'constraint' => 20,
                'null'       => false,
            ],
            'denda' => [
                'type'       => 'VARCHAR',
                'constraint' => 10,
                'null'       => false,
            ],
        ]);
        $this->forge->addKey('id_pengembalian', true);

        $this->forge->addForeignKey('id_peminjaman', 'tb_peminjaman', 'id_peminjaman', 'CASCADE', 'CASCADE');

        $this->forge->createTable('tb_pengembalian');
    }

    public function down()
    {
        $this->forge->dropTable('tb_pengembalian');
    }
}
