<?php

namespace App\Models;

use CodeIgniter\Model;

class PengembalianModel extends Model
{
    protected $table = 'tb_pengembalian';
    protected $primaryKey = 'id_pengembalian';
    protected $allowedFields = ['id_peminjaman', 'tanggal_balik', 'denda', 'status'];

    protected $aturanPerpustakaanModel;

    public function __construct()
    {
        parent::__construct();
        $this->aturanPerpustakaanModel = new AturanPerpustakaanModel();
    }

    public function listDataPengembalian()
    {
        return $this->select(
            'tb_pengembalian.*, tb_peminjaman.*, tb_anggota.fullname as nama_anggota,
             tb_buku.judul as judul_buku, tb_buku.kode_buku as kode_buku,
        tb_pengembalian.denda as denda, tb_pengembalian.tanggal_balik as tanggal_balik'
        )
            ->join('tb_peminjaman', 'tb_pengembalian.id_peminjaman = tb_peminjaman.id_peminjaman')
            ->join('tb_anggota', 'tb_anggota.id_anggota = tb_peminjaman.id_anggota')
            ->join('tb_buku', 'tb_buku.id_buku = tb_peminjaman.id_buku')
            ->where('tb_peminjaman.status =', 3)
            ->GroupBy('tb_peminjaman.kode_pinjam')
            ->findAll();
    }
    public function getPengembalianWithDetails($id_pengembalian)
    {
        return $this->select(
            'tb_pengembalian.*, tb_peminjaman.*, tb_anggota.fullname as nama_anggota,
             tb_buku.judul as judul_buku, tb_buku.kode_buku as kode_buku, denda, tb_pengembalian.tanggal_balik as tanggal_balik, tb_peminjaman.tanggal_kembali as tanggal_kembali'
        )
            ->join('tb_peminjaman', 'tb_pengembalian.id_peminjaman = tb_peminjaman.id_peminjaman')
            ->join('tb_anggota', 'tb_anggota.id_anggota = tb_peminjaman.id_anggota')
            ->join('tb_buku', 'tb_buku.id_buku = tb_peminjaman.id_buku')
            ->where('tb_pengembalian.id_pengembalian', $id_pengembalian)
            ->first();
    }
    public function getDataPengembalianByAnggota($idAnggota)
    {
        return $this->select(
            'tb_pengembalian.*, tb_peminjaman.*, tb_anggota.fullname as nama_anggota,
            tb_buku.judul as judul_buku, tb_buku.kode_buku as kode_buku, denda, tanggal_balik, tb_peminjaman.tanggal_kembali as tanggal_kembali'
        )
            ->join('tb_peminjaman', 'tb_pengembalian.id_peminjaman = tb_peminjaman.id_peminjaman')
            ->join('tb_anggota', 'tb_anggota.id_anggota = tb_peminjaman.id_anggota')
            ->join('tb_buku', 'tb_buku.id_buku = tb_peminjaman.id_buku')
            ->where('tb_peminjaman.id_anggota', $idAnggota)
            ->where('tb_peminjaman.status =', 3)
            ->GroupBy('tb_peminjaman.kode_pinjam')
            ->findAll();
    }
    public function countPengembalian()
    {
        return $this->select('tb_peminjaman.kode_pinjam')
            ->join('tb_peminjaman', 'tb_pengembalian.id_peminjaman = tb_peminjaman.id_peminjaman')
            ->where('tb_peminjaman.status', 3)
            ->groupBy('tb_peminjaman.kode_pinjam')
            ->countAllResults();
    }
    public function getTotalDendaByAnggota($id_anggota)
    {
        return $this->select('tb_pengembalian.*, SUM(denda) as total_denda')
            ->join('tb_peminjaman', 'tb_pengembalian.id_peminjaman = tb_peminjaman.id_peminjaman')
            ->join('tb_anggota', 'tb_anggota.id_anggota = tb_peminjaman.id_anggota')
            ->where('tb_anggota.id_anggota', $id_anggota)
            ->first();
    }
    public function getDetailDendaByAnggota($id_anggota)
    {
        return $this->select('tb_pengembalian.*, tb_peminjaman.kode_pinjam, tb_peminjaman.tanggal_pinjam, tb_peminjaman.tanggal_kembali, SUM(denda) as denda, tb_pengembalian.id_peminjaman')
            ->join('tb_peminjaman', 'tb_pengembalian.id_peminjaman = tb_peminjaman.id_peminjaman')
            ->join('tb_anggota', 'tb_anggota.id_anggota = tb_peminjaman.id_anggota')
            ->where('tb_anggota.id_anggota', $id_anggota)
            ->where('denda !=', 0)
            ->groupBy('tb_peminjaman.kode_pinjam')
            ->findAll();
    }
    public function hitungDenda($tglKembali, $tglBalik)
    {
        $aturan_perpustakaan = $this->aturanPerpustakaanModel->first();
        $denda = $aturan_perpustakaan['denda_peminjaman'];

        if ($tglBalik > $tglKembali) {
            $daysLate = (strtotime($tglBalik) - strtotime($tglKembali)) / (60 * 60 * 24);
            return $daysLate * $denda;
        }
        return 0;
    }
    public function exportDataPengembalian()
    {
        return $this->select('tb_pengembalian.*, tb_peminjaman.*, tb_anggota.fullname as nama_anggota, tb_buku.judul as judul_buku, tb_buku.kode_buku as kode_buku')
            ->join('tb_peminjaman', 'tb_pengembalian.id_peminjaman = tb_peminjaman.id_peminjaman')
            ->join('tb_anggota', 'tb_anggota.id_anggota = tb_peminjaman.id_anggota')
            ->join('tb_buku', 'tb_buku.id_buku = tb_peminjaman.id_buku')
            ->findAll();
    }
}
