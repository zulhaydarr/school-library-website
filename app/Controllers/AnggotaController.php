<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\AdminModel;
use App\Models\AnggotaModel;
use App\Models\AturanPerpustakaanModel;
use App\Models\BukuModel;
use App\Models\IdentitasModel;
use App\Models\KategoriModel;
use App\Models\PeminjamanModel;
use App\Models\PenerbitModel;
use App\Models\PengembalianModel;
use Dompdf\Dompdf;
use Dompdf\Options;
use CodeIgniter\HTTP\ResponseInterface;
use PhpOffice\PhpSpreadsheet\IOFactory;

class AnggotaController extends BaseController
{
    protected $session;
    protected $bukuModel;
    protected $peminjamanModel;
    protected $pengembalianModel;
    protected $anggotaModel;
    protected $identitasModel;
    protected $aturanPerpustakaanModel;

    public function __construct()
    {
        $this->session = session();
        $this->bukuModel = new BukuModel();
        $this->peminjamanModel = new PeminjamanModel();
        $this->pengembalianModel = new PengembalianModel();
        $this->anggotaModel = new AnggotaModel();
        $this->identitasModel = new IdentitasModel();
        $this->aturanPerpustakaanModel = new AturanPerpustakaanModel();
    }
    public function dashboardAnggota()
    {
        $idAnggota = session()->get('id');

        $data = [
            'page_title' => 'E-Library | Dashboard',
            'identitas_app' => $this->identitasModel->findAll(),
            'jumlah_pinjam' => $this->anggotaModel->getSedangDipinjamCount($idAnggota),
            'riwayat_pinjam' => $this->anggotaModel->getRiwayatPeminjamanCount($idAnggota),
            'total_denda' => $this->pengembalianModel->getTotalDendaByAnggota($idAnggota)['total_denda'],
        ];

        return view('anggota/dashboard/dashboard', $data);
    }
    public function profilAnggota()
    {
        $data['page_title'] = 'E-Library | Profil';

        if ($this->request->getMethod() == 'POST') {
            $session = session();
            $id_anggota = $session->get('id');


            $data = [
                'fullname' => $this->request->getPost('fullname'),
                'alamat' => $this->request->getPost('alamat'),
            ];

            $updateData = [];
            if (!empty($data['fullname']) && $data['fullname'] !== $session->get('fullname')) {
                $updateData['fullname'] = $data['fullname'];
            }
            if (!empty($data['alamat']) && $data['alamat'] !== $session->get('alamat')) {
                $updateData['alamat'] = $data['alamat'];
            }
            if ($this->request->getPost('password') != '') {
                $updateData['password'] = password_hash($this->request->getPost('password'), PASSWORD_DEFAULT);
            }

            $newImgName = $this->handleProfilUpload($this->request->getFile('img'), $session->get('foto_anggota'));
            if ($newImgName) {
                $updateData['foto_anggota'] = $newImgName;
                $session->set('foto_anggota', $updateData['foto_anggota']);
            }

            if (!empty($updateData)) {
                if ($this->anggotaModel->update($id_anggota, $updateData)) {
                    $session->setFlashdata('msg', "Berhasil Perbarui Profil");

                    if (isset($updateData['fullname'])) {
                        $session->set('fullname', $updateData['fullname']);
                    }
                    if (isset($updateData['alamat'])) {
                        $session->set('alamat', $updateData['alamat']);
                    }

                    return redirect()->to(base_url('anggota/profil'));
                } else {
                    $session->setFlashdata('error', "Gagal mengupdate data anggota");
                    return redirect()->to(base_url('anggota/dashboard'));
                }
            } else {
                return redirect()->to(base_url('anggota/profil'));
            }
        }

        return view('anggota/profil-anggota', $data);
    }
    public function updateAnggota($id_anggota)
    {
        $data = [
            'page_title' => 'E-Library | Profil Anggota',
            'anggota' => $this->anggotaModel->find($id_anggota),
        ];

        if (!$data['anggota']) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Data anggota tidak ditemukan.');
        }

        return view('admin/masterData/dataAdmin/update', $data);
    }

    // KATALOG BUKU
    public function katalogBuku()
    {
        $id_anggota = session()->get('id');
        $tanggal_pinjam = date('Y-m-d');
        $maksimal_buku = $this->aturanPerpustakaanModel->first()['maksimal_peminjaman'];

        if (!$this->peminjamanModel->cekKuotaPeminjamanHarian(
            $id_anggota,
            $tanggal_pinjam,
            $maksimal_buku
        )) {
            $maksimal_buku = 0;
        }

        $data = [
            'page_title' => 'E-Library | Katalog Buku',
            'maksimal_buku' => $maksimal_buku,
            'buku' => $this->bukuModel->getBukuWithKategori(),
        ];

        return view('anggota/katalogBuku/data-buku', $data);
        echo view('anggota/katalogBuku/js-pagination');
    }
    public function detailBuku($id_buku)
    {
        $data = [
            'page_title' => 'E-Library | Detail Buku',
            'buku' => $this->bukuModel->getBukuWithKategoriID($id_buku),
        ];

        if (!$data['buku']) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Data buku tidak ditemukan.');
        }

        return view('anggota/katalogBuku/detail', $data);
    }
    public function searchBuku()
    {
        $bookModel = new BukuModel();
        $searchTerm = $this->request->getGet('searchTerm');
        $books = $bookModel->getBooks($searchTerm);

        return $this->response->setJSON([
            'books' => $books,
        ]);
    }

    // KERANJANG
    public function dataKeranjang()
    {
        $keranjang = $this->session->get('keranjang') ?? [];
        if (empty($keranjang)) {
            $data['cart'] = [];
        } else {
            $data['cart'] = $this->bukuModel->getDataKeranjangBukuWithKategori($keranjang);
        }
        $data['page_title'] = 'E-Library | Keranjang';

        return view('anggota/keranjang/keranjang', $data);
    }
    public function tambahKeKeranjang()
    {
        $id_buku = $this->request->getPost('id_buku');
        $id_anggota = session()->get('id');
        $tanggal_pinjam = date('Y-m-d');
        $maksimal_buku = $this->aturanPerpustakaanModel->first()['maksimal_peminjaman'];

        if (!$this->peminjamanModel->cekKuotaPeminjamanHarian(
            $id_anggota,
            $tanggal_pinjam,
            $maksimal_buku
        )) {
            return redirect()->to(base_url('anggota/katalog'))->with('msg_error', 'Maksimal peminjaman buku per hari sudah terpenuhi.');
            $maksimal_buku = 0;
        } else {
        }

        $keranjang = $this->session->get('keranjang') ?? [];

        if (count($keranjang) < $maksimal_buku) {
            if (!in_array($id_buku, $keranjang)) {
                $keranjang[] = $id_buku;
                $this->session->set('keranjang', $keranjang);
            }
        } else {
            $this->session->setFlashdata('msg_error', 'Anda sudah mencapai jumlah maksimal buku yang dapat dipinjam!');
        }

        return redirect()->to(base_url('anggota/katalog'));
    }
    public function hapusDataKeranjang($id_buku)
    {
        $keranjang = $this->session->get('keranjang') ?? [];
        if (($key = array_search($id_buku, $keranjang)) !== false) {
            unset($keranjang[$key]);
        }
        $this->session->set('keranjang', $keranjang);

        return redirect()->to(base_url('anggota/keranjang'));
    }

    // PEMINJAMAN BUKU
    public function dataPeminjaman()
    {
        $idAnggota = session()->get('id');

        $data = [
            'page_title' => 'E-Library | Data Peminjaman',
            'peminjaman' => $this->peminjamanModel->getDaftarPeminjamanByAnggota($idAnggota),
        ];

        return view('anggota/dataPeminjaman/data_peminjaman', $data);
    }
    public function detailPeminjaman($id_peminjaman)
    {
        $data['page_title'] = 'E-Library | Detail Peminjaman';

        $peminjaman = $this->peminjamanModel->getPeminjamanWithDetails($id_peminjaman);

        if (!$peminjaman) {
            return redirect()->to(base_url('/anggota/peminjaman'))->with('error', 'Data peminjaman tidak ditemukan.');
        }

        $kodePinjam = $peminjaman['kode_pinjam'];
        $peminjamanDetails = $this->peminjamanModel->getDataBukuByKodePinjam($kodePinjam);
        $buku_pinjam = $this->peminjamanModel->getBukuPeminjaman($id_peminjaman);
        $totalBooks = $this->peminjamanModel->countBooksByKodePinjam($kodePinjam);

        $data = [
            'page_title' => 'E-Library | Detail Peminjaman',
            'peminjaman' => $peminjaman,
            'peminjamanDetails' => $peminjamanDetails,
            'buku_pinjam' => $buku_pinjam,
            'totalBooks' => $totalBooks,
        ];

        return view('anggota/dataPeminjaman/detail', $data);
    }
    public function prosesPeminjaman()
    {
        if ($this->request->getMethod() === 'POST') {
            $id_user = $this->session->get('id');
            $lama = $this->aturanPerpustakaanModel->first()['waktu_peminjaman'];
            $keranjang = $this->session->get('keranjang');

            if (empty($id_user) || empty($keranjang)) {
                return redirect()->back()->with('error', 'Keranjang Anda kosong.');
            }

            $tanggal_pinjam = date('Y-m-d');
            $tanggal_kembali = date('Y-m-d', strtotime('+' . $lama . ' days'));
            $kode_pinjam = $this->peminjamanModel->generateKodePinjam();

            foreach ($keranjang as $bookId) {
                $this->peminjamanModel->save([
                    'kode_pinjam' => $kode_pinjam,
                    'id_anggota' => $id_user,
                    'id_buku' => $bookId,
                    'lama_pinjam' => $lama,
                    'tanggal_pinjam' => $tanggal_pinjam,
                    'tanggal_kembali' => $tanggal_kembali,
                    'status' => 0,
                ]);

                $buku = $this->bukuModel->find($bookId);
                if ($buku) {
                    $this->bukuModel->update($bookId, ['dipinjam' => (int) $buku['dipinjam'] + 1]);
                }
            }

            $this->session->remove('keranjang');

            return redirect()->to('/anggota/peminjaman')->with('msg', 'Pengajuan Peminjaman Buku Berhasil');
        } else {
            return redirect()->to('/anggota/keranjang')->with('error', 'Terjadi kesalahan.');
        }
    }

    // PENGEMBALIAN BUKU
    public function dataPengembalian()
    {
        $idAnggota = session()->get('id');

        $data = [
            'page_title' => 'E-Library | Data Pengembalian',
            'pengembalian' => $this->pengembalianModel->getDataPengembalianByAnggota($idAnggota),
        ];

        return view('anggota/dataPengembalian/data_pengembalian', $data);
    }
    public function detailPengembalian($id_peminjaman)
    {
        $data['page_title'] = 'E-Library | Detail Pengembalian';

        $pengembalian = $this->pengembalianModel->getPengembalianWithDetails($id_peminjaman);

        if (!$pengembalian) {
            return redirect()->to(base_url('/admin/transaksi/pengembalian'))->with('error', 'Data pengembalian tidak ditemukan.');
        }

        $kodePinjam = $pengembalian['kode_pinjam'];
        $peminjamanDetails = $this->peminjamanModel->getDataBukuByKodePinjam($kodePinjam);
        $totalBooks = $this->peminjamanModel->countBooksByKodePinjam($kodePinjam);
        $buku_pinjam = $this->peminjamanModel->getBukuPeminjaman($id_peminjaman);

        $tanggal_kembali = $pengembalian['tanggal_kembali'];
        $tanggal_balik = isset($pengembalian['tanggal_balik']) ? $pengembalian['tanggal_balik'] : date('Y-m-d');

        $tanggalBalikDateTime = new \DateTime($tanggal_balik);
        $tanggalKembaliDateTime = new \DateTime($tanggal_kembali);
        $interval = $tanggalBalikDateTime->diff($tanggalKembaliDateTime);
        $hariTerlambat = $interval->invert ? $interval->days : 0;

        $data = [
            'page_title' => 'E-Library | Detail Pengembalian',
            'pengembalian' => $pengembalian,
            'pengembalianDetails' => $peminjamanDetails,
            'buku_pinjam' => $buku_pinjam,
            'hari_terlambat' => $hariTerlambat,
            'totalBooks' => $totalBooks,
            'aturan_jumlah_denda_peminjaman' => $this->aturanPerpustakaanModel->first()['denda_peminjaman'],
        ];

        return view('anggota/dataPengembalian/detail', $data);
    }
    public function prosesPengembalian()
    {
        $idPeminjaman = $this->request->getPost('id_peminjaman');

        $peminjaman = $this->peminjamanModel->find($idPeminjaman);

        if (!$peminjaman) {
            return redirect()->to(base_url('/anggota/peminjaman'))->with('error', 'Data peminjaman tidak ditemukan.');
        }

        $tanggal_kembali = $peminjaman['tanggal_kembali'];
        $tanggal_balik = date('Y-m-d');

        $peminjamanDetails = $this->peminjamanModel->getDataBukuByKodePinjam($peminjaman['kode_pinjam']);

        foreach ($peminjamanDetails as $detail) {
            $denda = $this->pengembalianModel->hitungDenda($tanggal_kembali, $tanggal_balik);

            // $this->pengembalianModel->save([
            //     'id_peminjaman' => $detail['id_peminjaman'],
            //     'tanggal_balik' => $tanggal_balik,
            //     'denda' => $denda,
            //         'status' => 2,
            //     ]);

            $this->peminjamanModel->update($detail['id_peminjaman'], [
                'status' => 2,
            ]);

            // $this->bukuModel->kurangDipinjam($detail['id_buku'], 1);
        }


        return redirect()->to(base_url('/anggota/peminjaman'))->with('msg', 'Pengajuan Pengembalian Buku Berhasil');
    }

    // DENDA
    public function dataDenda()
    {
        $idAnggota = session()->get('id');

        $data = [
            'page_title' => 'E-Library | Data Denda',
            'peminjaman' => $this->peminjamanModel->getDaftarPeminjamanByAnggota($idAnggota),
            'total_denda' => $this->pengembalianModel->getTotalDendaByAnggota($idAnggota),
            'detail_denda' => $this->pengembalianModel->getDetailDendaByAnggota($idAnggota),
        ];

        return view('anggota/dataDenda/data_denda', $data);
    }

    // LAINNYA

    public function generateKartuById($id_anggota)
    {
        $anggota = $this->anggotaModel->find($id_anggota);

        if (!$anggota) {
            return redirect()->back()->with('error', 'Anggota tidak ditemukan.');
        }

        $options = new Options();
        $options->set('isPhpEnabled', true);
        $options->set('isHtml5ParserEnabled', true);
        $options->set('defaultFont', 'Arial');
        $options->set('isRemoteEnabled', true);
        // $options->set('chroot', ROOTPATH . "public/assets");

        $dompdf = new Dompdf($options);
        $html = view('admin/masterData/dataAnggota/kartu', ['anggota' => $anggota]);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->loadHtml($html);
        $dompdf->render();

        $filename = 'kartu_perpustakaan_' . preg_replace('/[^A-Za-z0-9_\-]/', '_', $anggota['fullname']) . '.pdf';

        header('Content-Type: application/pdf');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        echo $dompdf->output();
        exit;
    }
    private function handleProfilUpload($img, $oldImg = null)
    {
        // Tipe file yang diizinkan
        $allowedTypes = ['image/jpeg', 'image/png', 'image/jpg'];
        // Ukuran maksimum file (dalam byte)
        $maxSize = 2 * 1024 * 1024; // 2 MB

        // Validasi file
        if ($img && $img->isValid() && !$img->hasMoved()) {
            $fileType = $img->getClientMimeType();
            $fileSize = $img->getSize();

            // Cek apakah tipe file diperbolehkan
            if (!in_array($fileType, $allowedTypes)) {
                session()->setFlashdata('msg_error', 'Tipe file tidak diizinkan. Hanya file JPEG dan PNG yang diperbolehkan.');
                return null;
            }

            // Cek ukuran file
            if ($fileSize > $maxSize) {
                session()->setFlashdata('msg_error', 'Ukuran file terlalu besar. Maksimum ukuran file adalah 2 MB.');
                return null;
            }

            // Hapus gambar lama jika ada
            if ($oldImg && $oldImg !== 'no-profil.png' && file_exists(FCPATH . 'assets/profil/' . $oldImg)) {
                unlink(FCPATH . 'assets/profil/' . $oldImg);
            }

            // Buat nama file unik
            $newImgName = $img->getRandomName();

            // Pindahkan file ke direktori tujuan
            $img->move(FCPATH . 'assets/profil/', $newImgName);

            return $newImgName;
        }

        return null;
    }
}
