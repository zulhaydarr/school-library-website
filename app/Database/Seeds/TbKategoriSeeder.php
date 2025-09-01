<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class TbKategoriSeeder extends Seeder
{
    public function run()
    {
        $data =
            [
                [
                    'id_kategori' => 1,
                    'kode_kategori' => 'KT0001',
                    'nama_kategori' => 'Sejarah',
                    'singkatan' => 'SEJ',
                ],
                [
                    'id_kategori' => 4,
                    'kode_kategori' => 'KT0002',
                    'nama_kategori' => 'Drama',
                    'singkatan' => 'DR',
                ],
                [
                    'id_kategori' => 5,
                    'kode_kategori' => 'KT0003',
                    'nama_kategori' => 'Fiksi',
                    'singkatan' => 'FIK',
                ],
                [
                    'id_kategori' => 6,
                    'kode_kategori' => 'KT0004',
                    'nama_kategori' => 'Pengembangan Diri',
                    'singkatan' => 'PD',
                ],
                [
                    'id_kategori' => 7,
                    'kode_kategori' => 'KT0005',
                    'nama_kategori' => 'Keuangan',
                    'singkatan' => 'KEU',
                ],
                [
                    'id_kategori' => 8,
                    'kode_kategori' => 'KT0006',
                    'nama_kategori' => 'Filosofi',
                    'singkatan' => 'FIL',
                ],
                [
                    'id_kategori' => 10,
                    'kode_kategori' => 'KT0007',
                    'nama_kategori' => 'Agama',
                    'singkatan' => 'AG',
                ],
                [
                    'id_kategori' => 11,
                    'kode_kategori' => 'KT0008',
                    'nama_kategori' => 'Pemrograman',
                    'singkatan' => 'PEM',
                ],
                [
                    'id_kategori' => 26,
                    'kode_kategori' => 'KT0009',
                    'nama_kategori' => 'Bahasa',
                    'singkatan' => 'BA',
                ],
                [
                    'id_kategori' => 28,
                    'kode_kategori' => 'KT0011',
                    'nama_kategori' => 'Seni Budaya',
                    'singkatan' => 'SY',
                ],
                [
                    'id_kategori' => 30,
                    'kode_kategori' => 'KT0013',
                    'nama_kategori' => 'Pendidikan Pancasila dan Kewarganegaraan',
                    'singkatan' => 'PPKN',
                ],
                [
                    'id_kategori' => 31,
                    'kode_kategori' => 'KT0014',
                    'nama_kategori' => 'Olahraga',
                    'singkatan' => 'OG',
                ],
                [
                    'id_kategori' => 32,
                    'kode_kategori' => 'KT0015',
                    'nama_kategori' => 'Matematika',
                    'singkatan' => 'MTK',
                ],
                [
                    'id_kategori' => 33,
                    'kode_kategori' => 'KT0016',
                    'nama_kategori' => 'Non Fiksi',
                    'singkatan' => 'NFIK',
                ],
            ];

        $this->db->table('tb_kategori')->insertBatch($data);
    }
}
