<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class TbAdminSeeder extends Seeder
{
    public function run()
    {
        $data = [
            [
                'username' => 'admin',
                'fullname' => 'admin',
                'password' => '$2y$10$tuOP2Fv6mQK5GxPAqsKiZucK.OHRntbrquiEeGSV5u3dAWVC8IhBS',
                'alamat' => 'Sukabumi',
                'peran' => 'Admin',
                'tanggal_gabung' => '2024-06-10 07:39:55.000000',
                'terakhir_login' => '2024-07-16 10:39:55.000000',
                'foto_admin' => 'no-profil.png',
            ]
        ];

        $this->db->table('tb_admin')->insertBatch($data);
    }
}
