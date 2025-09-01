<?php

namespace App\Models;

use CodeIgniter\Model;

class KategoriModel extends Model
{
    protected $table            = 'tb_kategori';
    protected $primaryKey       = 'id_kategori';
    protected $allowedFields    = ['kode_kategori', 'nama_kategori', 'singkatan'];

    public function getAllKategori()
    {
        return $this->findAll();
    }
    public function generateKodeKategori()
    {
        $lastKategori = $this->orderBy('kode_kategori', 'DESC')->first();
        if ($lastKategori) {
            $lastKodeKategori = $lastKategori['kode_kategori'];
            $lastNumber = (int)substr($lastKodeKategori, 2);
            $newNumber = $lastNumber + 1;
            $newKodeKategori = 'KT' . str_pad($newNumber, 4, '0', STR_PAD_LEFT);
        } else {
            $newKodeKategori = 'KT0001';
        }

        return $newKodeKategori;
    }
}
