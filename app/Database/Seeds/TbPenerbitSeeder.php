<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class TbPenerbitSeeder extends Seeder
{
    public function run()
    {
        $data =
            [
                [
                    'id_penerbit' => 5,
                    'kode_penerbit' => 'P001',
                    'nama_penerbit' => 'Kompas Media',
                ],
                [
                    'id_penerbit' => 6,
                    'kode_penerbit' => 'P002',
                    'nama_penerbit' => 'Gramedia',
                ],
                [
                    'id_penerbit' => 7,
                    'kode_penerbit' => 'P003',
                    'nama_penerbit' => 'Airlangga',
                ],
                [
                    'id_penerbit' => 9,
                    'kode_penerbit' => 'P005',
                    'nama_penerbit' => 'Grasindo',
                ],
                [
                    'id_penerbit' => 10,
                    'kode_penerbit' => 'P006',
                    'nama_penerbit' => 'Inari',
                ],
                [
                    'id_penerbit' => 12,
                    'kode_penerbit' => 'P008',
                    'nama_penerbit' => 'Bintang Media',
                ],
                [
                    'id_penerbit' => 13,
                    'kode_penerbit' => 'P009',
                    'nama_penerbit' => 'Falcon Publishing',
                ],
                [
                    'id_penerbit' => 15,
                    'kode_penerbit' => 'P010',
                    'nama_penerbit' => 'Pusat Kurikulum dan Perbukuan',
                ],
                [
                    'id_penerbit' => 16,
                    'kode_penerbit' => 'P011',
                    'nama_penerbit' => 'Andi',
                ],
                [
                    'id_penerbit' => 18,
                    'kode_penerbit' => 'P012',
                    'nama_penerbit' => 'Kementerian Agama RI',
                ],
                [
                    'id_penerbit' => 19,
                    'kode_penerbit' => 'P013',
                    'nama_penerbit' => 'Balitbang Kemendikbud',
                ],
                [
                    'id_penerbit' => 20,
                    'kode_penerbit' => 'P014',
                    'nama_penerbit' => 'Direktorat Jenderal Pendidikan Agama',
                ],
                [
                    'id_penerbit' => 21,
                    'kode_penerbit' => 'P015',
                    'nama_penerbit' => 'Direktorat Pendidikan Madrasah',
                ],
                [
                    'id_penerbit' => 22,
                    'kode_penerbit' => 'P016',
                    'nama_penerbit' => 'Gramedia',
                ],
                [
                    'id_penerbit' => 23,
                    'kode_penerbit' => 'P017',
                    'nama_penerbit' => 'KOMPAS.COM',
                ],
            ];

        $this->db->table('tb_penerbit')->insertBatch($data);
    }
}
