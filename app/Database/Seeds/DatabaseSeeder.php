<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        $this->call('AturanPerpustakaanSeeder');
        $this->call('IdentitasSeeder');
        $this->call('TbKategoriSeeder');
        $this->call('TbPenerbitSeeder');
        $this->call('TbAdminSeeder');
        $this->call('TbAnggotaSeeder');
        $this->call('TbBukuSeeder');
    }
}
