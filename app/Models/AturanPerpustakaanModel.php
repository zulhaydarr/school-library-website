<?php

namespace App\Models;

use CodeIgniter\Model;

class AturanPerpustakaanModel extends Model
{
    protected $table            = 'aturan_perpustakaan';
    protected $primaryKey       = 'id';
    protected $allowedFields    = ['waktu_peminjaman', 'maksimal_peminjaman', 'denda_peminjaman'];
}
