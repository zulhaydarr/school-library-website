<?php

namespace App\Models;

use CodeIgniter\Model;

class BukuModel extends Model
{
    protected $table            = 'tb_buku';
    protected $primaryKey       = 'id_buku';
    protected $allowedFields = [
        'kode_buku',
        'judul',
        'id_kategori',
        'id_penerbit',
        'pengarang',
        'tahun_terbit',
        'isbn',
        'stok',
        'cover',
        'dipinjam',
        'tanggal_masuk'
    ];
    public function getBukuWithKategori()
    {
        return $this->db->table($this->table)
            ->select('tb_buku.*, tb_kategori.nama_kategori, tb_penerbit.nama_penerbit')
            ->join('tb_kategori', 'tb_kategori.id_kategori = tb_buku.id_kategori')
            ->join('tb_penerbit', 'tb_penerbit.id_penerbit = tb_buku.id_penerbit')
            ->get()
            ->getResultArray();
    }
    public function getDataKeranjangBukuWithKategori($keranjang)
    {
        return $this->db->table($this->table)
            ->select('tb_buku.*, tb_penerbit.nama_penerbit')
            ->join('tb_penerbit', 'tb_penerbit.id_penerbit = tb_buku.id_penerbit')
            ->whereIn('tb_buku.id_buku', $keranjang)
            ->get()
            ->getResultArray();
    }
    public function getBukuWithKategoriID($id_buku)
    {
        return $this->db->table('tb_buku')
            ->select('tb_buku.*, tb_kategori.nama_kategori, tb_penerbit.nama_penerbit')
            ->join('tb_kategori', 'tb_kategori.id_kategori = tb_buku.id_kategori')
            ->join('tb_penerbit', 'tb_penerbit.id_penerbit = tb_buku.id_penerbit')
            ->where('tb_buku.id_buku', $id_buku)
            ->get()
            ->getRowArray();
    }
    public function getJumlahBukuDipinjam($idBuku)
    {
        return $this->db->table('tb_peminjaman')
            ->select('COUNT(tb_peminjaman.id_peminjaman) as dipinjam')
            ->join('tb_buku', 'tb_buku.id_buku = tb_peminjaman.id_buku')
            ->where('tb_peminjaman.id_buku', $idBuku)
            ->where('tb_peminjaman.status', 1)
            ->groupBy('tb_peminjaman.id_buku')
            ->get()
            ->getRowArray();
    }
    public function getBuku()
    {
        return $this->countAll();
    }
    public function getBooks($searchTerm = '')
    {
        $builder = $this->select('tb_buku.*, tb_penerbit.nama_penerbit')
            ->join('tb_penerbit', 'tb_penerbit.id_penerbit = tb_buku.id_penerbit');

        if ($searchTerm) {
            $builder->like('judul', $searchTerm)
                ->orLike('pengarang', $searchTerm)
                ->orLike('tb_penerbit.nama_penerbit', $searchTerm);
        }
        return $this->findAll();
    }
    public function generateKodeBuku()
    {
        $lastBuku = $this->orderBy('kode_buku', 'DESC')->first();
        if ($lastBuku) {
            $lastKodeBuku = $lastBuku['kode_buku'];
            $lastNumber = (int)substr($lastKodeBuku, 2);
            $newNumber = $lastNumber + 1;
            $newKodeBuku = 'BK' . str_pad($newNumber, 4, '0', STR_PAD_LEFT);
        } else {
            $newKodeBuku = 'BK0001';
        }

        return $newKodeBuku;
    }
    public function kurangDipinjam($idBuku, $jumlah)
    {
        $this->db->table('tb_buku')
            ->where('id_buku', $idBuku)
            ->set('dipinjam', 'dipinjam - ' . intval($jumlah), false)
            ->update();
    }

    public function exportDataBuku()
    {
        $bukuData = $this->findAll();

        $exportArray = [];
        foreach ($bukuData as $buku) {
            $exportArray[] = [
                'kode_buku' => $buku['kode_buku'],
                'isbn' => $buku['isbn'],
                'judul' => $buku['judul'],
                'id_kategori' => $buku['id_kategori'],
                'id_penerbit' => $buku['id_penerbit'],
                'pengarang' => $buku['pengarang'],
                'tahun_terbit' => $buku['tahun_terbit'],
                'stok' => $buku['stok'],
                'cover' => $buku['cover'],
                'dipinjam' => $buku['dipinjam'],
                'tanggal_masuk' => $buku['tanggal_masuk'],
            ];
        }

        return $exportArray;
    }
}
