<?php

namespace App\Models;

use CodeIgniter\Model;

class IdentitasModel extends Model
{
    protected $table            = 'identitas';
    protected $primaryKey       = 'id_identitas';
    protected $allowedFields    = ['nama_app', 'alamat_app', 'email_app', 'nomor_hp'];
}
