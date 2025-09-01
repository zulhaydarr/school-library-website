<?php

namespace App\Models;

use CodeIgniter\Model;

class PenerbitModel extends Model
{
    protected $table            = 'tb_penerbit';
    protected $primaryKey       = 'id_penerbit';
    protected $allowedFields    = ['kode_penerbit', 'nama_penerbit'];

    public function getAllPenerbit()
    {
        return $this->findAll();
    }
    public function generateKodePenerbit()
    {
        $lastPenerbit = $this->orderBy('kode_penerbit', 'DESC')->first();
        if ($lastPenerbit) {
            $lastKodePenerbit = $lastPenerbit['kode_penerbit'];
            $lastNumber = (int)substr($lastKodePenerbit, 2);
            $newNumber = $lastNumber + 1;
            $newKodeBuku = 'P' . str_pad($newNumber, 3, '0', STR_PAD_LEFT);
        } else {
            $newKodeBuku = 'P001';
        }

        return $newKodeBuku;
    }
}
