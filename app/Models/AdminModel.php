<?php

namespace App\Models;

use CodeIgniter\Model;

class AdminModel extends Model
{
    protected $table = 'tb_admin';
    protected $primaryKey = 'id_admin';
    protected $allowedFields = [
        'id_admin', 'username', 'fullname', 'password', 'alamat', 'peran', 'tanggal_gabung', 'terakhir_login', 'foto_admin'
    ];
    protected $useTimestamps = true;
    protected $createdField = 'tanggal_gabung';
    protected $updatedField = 'terakhir_login';

    protected function beforeInsert(array $data)
    {
        $data['peran'] = 'Admin';
        return $data;
    }

    protected function beforeUpdate(array $data)
    {
        return $data;
    }

    public function getAdminByUsername($username)
    {
        return $this->where('username', $username)->first();
    }
}
