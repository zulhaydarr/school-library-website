<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateAturanPerpustakaanTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'auto_increment' => true,
            ],
            'waktu_peminjaman' => [
                'type'       => 'INT',
                'constraint' => '11',
                'null'       => false,
            ],
            'maksimal_peminjaman' => [
                'type'       => 'INT',
                'constraint' => '11',
                'null'       => false,
            ],
            'denda_peminjaman' => [
                'type'       => 'INT',
                'constraint' => '11',
                'null'       => false,
            ],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('aturan_perpustakaan');
    }

    public function down()
    {
        $this->forge->dropTable('aturan_perpustakaan');
    }
}
