<?php

namespace App\Models;

use CodeIgniter\Model;

class AnggotaModel extends Model
{
    protected $table = 'tb_anggota';
    protected $primaryKey = 'id_anggota';
    protected $allowedFields = [
        'kode_anggota',
        'nism',
        'fullname',
        'password',
        'peran',
        'kelas',
        'alamat',
        'terakhir_login',
        'foto_anggota'
    ];
    protected $updatedField = 'terakhir_login';

    protected function beforeInsert(array $data)
    {
        $data['peran'] = 'Anggota';
        return $data;
    }
    public function getAllAnggota()
    {
        return $this->where('peran', 'Anggota')->findAll();
    }
    public function getUserByNISM($nism)
    {
        return $this->where('nism', $nism)->first();
    }
    public function generateKodeAnggota()
    {
        $lastAnggota = $this->orderBy('kode_anggota', 'DESC')->first();
        if ($lastAnggota) {
            $lastKodeAnggota = $lastAnggota['kode_anggota'];
            $lastNumber = (int)substr($lastKodeAnggota, 2);
            $newNumber = $lastNumber + 1;
            $newKodeAnggota = 'AG' . str_pad($newNumber, 4, '0', STR_PAD_LEFT);
        } else {
            $newKodeAnggota = 'AG0001';
        }

        return $newKodeAnggota;
    }
    public function getSedangDipinjamCount($id_anggota)
    {
        return $this->db->table('tb_peminjaman')
            ->select('COUNT(tb_peminjaman.id_peminjaman) as total_peminjaman')
            ->join('tb_buku', 'tb_buku.id_buku = tb_peminjaman.id_buku')
            ->where('tb_peminjaman.status !=', 3)
            ->where('tb_peminjaman.id_anggota', $id_anggota)
            ->get()
            ->getRowArray()['total_peminjaman'];
    }
    public function getRiwayatPeminjamanCount($id_anggota)
    {
        return $this->db->table('tb_peminjaman')
            ->select('COUNT(tb_peminjaman.id_peminjaman) as total_peminjaman')
            ->join('tb_buku', 'tb_buku.id_buku = tb_peminjaman.id_buku')
            ->where('tb_peminjaman.status', 3)
            ->where('tb_peminjaman.id_anggota', $id_anggota)
            ->get()
            ->getRowArray()['total_peminjaman'];
    }
}
