<?php

namespace App\Models;

use CodeIgniter\Model;

class PeminjamanModel extends Model
{
    protected $table            = 'tb_peminjaman';
    protected $primaryKey       = 'id_peminjaman';
    protected $allowedFields = [
        'id_anggota',
        'id_buku',
        'tanggal_pinjam',
        'tanggal_kembali',
        'lama_pinjam',
        'kode_pinjam',
        'status'
    ];
    protected $aturanPerpustakaanModel;

    public function __construct()
    {
        parent::__construct();
        $this->aturanPerpustakaanModel = new AturanPerpustakaanModel();
    }

    // ADMIN
    public function listDataPeminjaman()
    {
        return $this->select('tb_peminjaman.*, tb_anggota.fullname as nama_anggota, tb_buku.judul as judul_buku, tb_buku.kode_buku as kode_buku')
            ->join('tb_anggota', 'tb_anggota.id_anggota = tb_peminjaman.id_anggota')
            ->join('tb_buku', 'tb_buku.id_buku = tb_peminjaman.id_buku')
            ->where('tb_peminjaman.status !=', 3)
            ->GroupBy('tb_peminjaman.kode_pinjam')
            ->findAll();
    }
    public function getDataBukuByKodePinjam($kodePinjam)
    {
        return $this->select('tb_peminjaman.*, tb_anggota.fullname as nama_anggota, tb_buku.judul as judul_buku, tb_buku.kode_buku as kode_buku')
            ->join('tb_anggota', 'tb_anggota.id_anggota = tb_peminjaman.id_anggota')
            ->join('tb_buku', 'tb_buku.id_buku = tb_peminjaman.id_buku')
            ->where('kode_pinjam', $kodePinjam)
            ->findAll();
    }
    public function getBukuPeminjaman($id_peminjaman)
    {
        return $this->select('tb_buku.kode_buku, tb_buku.judul as judul_buku, tb_peminjaman.tanggal_pinjam, tb_peminjaman.tanggal_kembali')
            ->join('tb_buku', 'tb_buku.id_buku = tb_peminjaman.id_buku')
            ->where('tb_peminjaman.id_peminjaman', $id_peminjaman)
            ->findAll();
    }
    public function countBooksByKodePinjam($kodePinjam)
    {
        return $this->where('kode_pinjam', $kodePinjam)->countAllResults();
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
    public function getPeminjamanWithDetails($id_peminjaman)
    {
        return $this->db->table('tb_peminjaman')
            ->select('tb_peminjaman.*, tb_anggota.fullname as nama_anggota, tb_buku.judul as judul_buku, tb_buku.kode_buku as kode_buku, tb_buku.id_buku')
            ->join('tb_anggota', 'tb_anggota.id_anggota = tb_peminjaman.id_anggota')
            ->join('tb_buku', 'tb_buku.id_buku = tb_peminjaman.id_buku')
            ->where('tb_peminjaman.id_peminjaman', $id_peminjaman)
            ->get()
            ->getRowArray();
    }
    public function countPeminjaman()
    {
        return $this->where('status !=', 3)
            ->groupBy('id_anggota')
            ->countAllResults();
    }
    public function cekKuotaPeminjamanHarian($idAnggota, $tanggalPinjam, $kuotaPerHari)
    {
        $jumlahPeminjaman = $this->where('id_anggota', $idAnggota)
            ->where('tanggal_pinjam', $tanggalPinjam)
            ->countAllResults();

        return $jumlahPeminjaman < $kuotaPerHari;
    }
    public function listDataPeminjamanById($idBuku)
    {
        return $this->select('tb_peminjaman.*, tb_anggota.fullname as nama_anggota, tb_buku.judul as judul_buku, tb_buku.kode_buku as kode_buku')
            ->join('tb_anggota', 'tb_peminjaman.id_anggota = tb_anggota.id_anggota')
            ->join('tb_buku', 'tb_buku.id_buku = tb_peminjaman.id_buku')
            ->where('tb_peminjaman.status !=', 3)
            ->where('tb_peminjaman.id_buku', $idBuku)
            ->findAll();
    }

    // CHART
    public function getJumlahPeminjamanPerBulan()
    {
        return $this->db->table($this->table)
            ->select("MONTH(tanggal_pinjam) as bulan, COUNT(id_peminjaman) as jumlah")
            ->groupBy("bulan")
            ->orderBy("bulan", "ASC")
            ->get()
            ->getResultArray();
    }
    public function getBukuPopulerByKategori()
    {
        $builder = $this->db->table($this->table);
        $builder->select('tb_kategori.nama_kategori AS kategori, COUNT(*) as jumlah_peminjaman');
        $builder->join('tb_buku', 'tb_buku.id_buku = tb_peminjaman.id_buku');
        $builder->join('tb_kategori', 'tb_kategori.id_kategori = tb_buku.id_kategori');
        $builder->groupBy('tb_kategori.id_kategori');
        $builder->orderBy('jumlah_peminjaman', 'DESC');
        $builder->limit(5);
        $query = $builder->get();

        return $query->getResultArray();
    }


    // ANGGOTA
    public function getDaftarPeminjamanByAnggota($idAnggota)
    {
        return
            $this->select('tb_peminjaman.*, tb_buku.judul as judul_buku, tb_buku.kode_buku as kode_buku, COUNT(tb_peminjaman.id_peminjaman) as total_buku')
            ->join('tb_buku', 'tb_buku.id_buku = tb_peminjaman.id_buku')
            ->where('tb_peminjaman.id_anggota', $idAnggota)
            ->where('tb_peminjaman.status !=', 3)
            ->GroupBy('tb_peminjaman.kode_pinjam')
            ->findAll();
    }

    // PEMINJAMAN MODEL
    public function generateKodePinjam()
    {
        $lastPinjam = $this->orderBy('kode_pinjam', 'DESC')->first();
        if ($lastPinjam) {
            $lastKodePinjam = $lastPinjam['kode_pinjam'];
            $lastNumber = (int)substr($lastKodePinjam, 2);
            $newNumber = $lastNumber + 1;
            $newKodePinjam = 'PJ' . str_pad($newNumber, 4, '0', STR_PAD_LEFT);
        } else {
            $newKodePinjam = 'PJ0001';
        }

        return $newKodePinjam;
    }
    public function exportDataPeminjaman()
    {
        return $this->select('tb_peminjaman.*, tb_anggota.fullname as nama_anggota, tb_buku.judul as judul_buku, tb_buku.kode_buku as kode_buku')
            ->join('tb_anggota', 'tb_anggota.id_anggota = tb_peminjaman.id_anggota')
            ->join('tb_buku', 'tb_buku.id_buku = tb_peminjaman.id_buku')
            ->where('tb_peminjaman.status', 1)
            ->findAll();
    }
}
