<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateTbBukuTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id_buku' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'auto_increment' => true,
            ],
            'id_kategori' => [
                'type'       => 'INT',
                'constraint' => '11',
                'null'       => true,
            ],
            'id_penerbit' => [
                'type'       => 'INT',
                'constraint' => '11',
                'null'       => true,
            ],
            'kode_buku' => [
                'type'       => 'VARCHAR',
                'constraint' => '11',
                'null'       => false,
            ],
            'judul' => [
                'type'       => 'VARCHAR',
                'constraint' => '100',
                'null'       => false,
            ],
            'pengarang' => [
                'type'       => 'VARCHAR',
                'constraint' => '100',
                'null'       => false,
            ],
            'tahun_terbit' => [
                'type'       => 'VARCHAR',
                'constraint' => '4',
                'null'       => false,
            ],
            'isbn' => [
                'type'       => 'VARCHAR',
                'constraint' => '25',
                'null'       => false,
            ],
            'stok' => [
                'type'       => 'VARCHAR',
                'constraint' => '4',
                'null'       => false,
            ],
            'cover' => [
                'type'       => 'VARCHAR',
                'constraint' => '100',
                'null'       => false,
            ],
            'dipinjam' => [
                'type'       => 'VARCHAR',
                'constraint' => '4',
                'null'       => false,
            ],
            'tanggal_masuk' => [
                'type'       => 'VARCHAR',
                'constraint' => '20',
                'null'       => false,
            ],
        ]);
        $this->forge->addKey('id_buku', true);

        $this->forge->addForeignKey('id_kategori', 'tb_kategori', 'id_kategori', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('id_penerbit', 'tb_penerbit', 'id_penerbit', 'CASCADE', 'CASCADE');

        $this->forge->createTable('tb_buku');
    }

    public function down()
    {
        $this->forge->dropTable('tb_buku');
    }
}
