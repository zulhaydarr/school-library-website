<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class IdentitasSeeder extends Seeder
{
    public function run()
    {
        $data = [
            [
                'nama_app' => 'E-Library Al-Mumin',
                'alamat_app' => 'Jl. Cikiray, Sukasari, Kab. Sukabumi, Jawa Barat 43113',
                'email_app' => 'mts.almumin@gmail.com',
                'nomor_hp' => '(0266) 235166'
            ]
        ];

        $this->db->table('identitas')->insertBatch($data);
    }
}
