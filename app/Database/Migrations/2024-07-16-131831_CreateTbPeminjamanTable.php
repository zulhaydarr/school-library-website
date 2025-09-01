<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateTbPeminjamanTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id_peminjaman' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'auto_increment' => true,
            ],
            'id_anggota' => [
                'type'       => 'INT',
                'constraint' => 11,
                'null'       => false,
            ],
            'id_buku' => [
                'type'       => 'INT',
                'constraint' => 11,
                'null'       => false,
            ],
            'status' => [
                'type'       => 'INT',
                'constraint' => 1,
                'null'       => false,
            ],
            'kode_pinjam' => [
                'type'       => 'VARCHAR',
                'constraint' => '11',
                'null'       => false,
            ],
            'lama_pinjam' => [
                'type'       => 'VARCHAR',
                'constraint' => '2',
                'null'       => false,
            ],
            'tanggal_pinjam' => [
                'type'       => 'VARCHAR',
                'constraint' => '20',
                'null'       => false,
            ],
            'tanggal_kembali' => [
                'type'       => 'VARCHAR',
                'constraint' => '20',
                'null'       => false,
            ],
        ]);
        $this->forge->addKey('id_peminjaman', true);

        $this->forge->addForeignKey('id_anggota', 'tb_anggota', 'id_anggota', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('id_buku', 'tb_buku', 'id_buku', 'CASCADE', 'CASCADE');

        $this->forge->createTable('tb_peminjaman');
    }

    public function down()
    {
        $this->forge->dropTable('tb_peminjaman');
    }
}
