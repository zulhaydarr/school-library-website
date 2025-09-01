<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class AturanPerpustakaanSeeder extends Seeder
{
    public function run()
    {
        $data = [
            [
                'id' => 1,
                'waktu_peminjaman' => 7,
                'maksimal_peminjaman' => 3,
                'denda_peminjaman' => 2000
            ],
        ];

        $this->db->table('aturan_perpustakaan')->insertBatch($data);
    }
}
