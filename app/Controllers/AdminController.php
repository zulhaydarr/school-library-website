<?php

namespace App\Controllers;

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
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class AdminController extends BaseController
{
  protected $session;
  protected $bukuModel;
  protected $peminjamanModel;
  protected $pengembalianModel;
  protected $anggotaModel;
  protected $adminModel;
  protected $identitasModel;
  protected $aturanPerpustakaanModel;
  protected $penerbitModel;
  protected $kategoriModel;

  public function __construct()
  {
    $this->session = session();
    $this->bukuModel = new BukuModel();
    $this->peminjamanModel = new PeminjamanModel();
    $this->pengembalianModel = new PengembalianModel();
    $this->anggotaModel = new AnggotaModel();
    $this->adminModel = new AdminModel();
    $this->identitasModel = new IdentitasModel();
    $this->penerbitModel = new PenerbitModel();
    $this->kategoriModel = new KategoriModel();
    $this->aturanPerpustakaanModel = new AturanPerpustakaanModel();
  }

  // DASHBOARD ADMIN
  public function dashboardAdmin()
  {
    $data = [
      'page_title' => 'E-Library | Dashboard',
      'jumlah_anggota' => $this->anggotaModel->countAllResults(),
      'jumlah_buku' => $this->bukuModel->getBuku(),
      'jumlah_peminjaman' => $this->peminjamanModel->countPeminjaman(),
      'jumlah_pengembalian' => $this->pengembalianModel->countPengembalian(),
      'peminjaman_per_bulan' => $this->peminjamanModel->getJumlahPeminjamanPerBulan(),
      'kategori_buku_terpopuler' => $this->peminjamanModel->getBukuPopulerByKategori(),
    ];

    return view('admin/dashboard/dashboard', $data);
  }

  // PENGATURAN APLIKASI
  public function pengaturanAplikasi()
  {
    $data = [
      'page_title' => 'E-Library | Pengaturan Aplikasi',
      'identitas' => $this->identitasModel->first(),
      'aturan_perpustakaan' => $this->aturanPerpustakaanModel->first(),
    ];

    return view('pengaturan_aplikasi', $data);
  }
  public function updateIdentitas()
  {
    $id = 1;
    $data = [
      'nama_app' => $this->request->getPost('nama_app'),
      'alamat_app' => $this->request->getPost('alamat_app'),
      'email_app' => $this->request->getPost('email_app'),
      'nomor_hp' => $this->request->getPost('nomor_hp'),
    ];

    if ($this->identitasModel->update($id, $data)) {
      return redirect()->to(base_url('admin/pengaturan'))->with('msg', 'Identitas aplikasi berhasil diperbarui');
    } else {
      return redirect()->back()->withInput()->with('error', 'Gagal memperbarui identitas aplikasi');
    }
  }
  public function updateAturanPerpustakaan()
  {
    $id = 1;
    $data = [
      'waktu_peminjaman' => $this->request->getPost('waktu_peminjaman'),
      'maksimal_peminjaman' => $this->request->getPost('maksimal_peminjaman'),
      'denda_peminjaman' => $this->request->getPost('denda_peminjaman'),
    ];

    if ($this->aturanPerpustakaanModel->update($id, $data)) {
      return redirect()->to(base_url('admin/pengaturan'))->with('msg', 'Aturan perpustakaan berhasil diperbarui');
    } else {
      return redirect()->back()->withInput()->with('error', 'Gagal memperbarui aturan perpustakaan');
    }
  }

  // HALAMAN PROFIL ADMIN
  public function profilAdmin()
  {
    $data['page_title'] = 'E-Library | Profil';

    if ($this->request->getMethod() == 'POST') {
      $session = session();
      $id_admin = $this->request->getPost('id');

      $data = [
        'fullname' => $this->request->getPost('fullname'),
        'username' => $this->request->getPost('username'),
        'alamat' => $this->request->getPost('alamat'),
      ];

      $updateData = [];
      if (!empty($data['fullname']) && $data['fullname'] !== $session->get('fullname')) {
        $updateData['fullname'] = $data['fullname'];
      }
      if (!empty($data['username']) && $data['username'] !== $session->get('username')) {
        $updateData['username'] = $data['username'];
      }
      if (!empty($data['alamat']) && $data['alamat'] !== $session->get('alamat')) {
        $updateData['alamat'] = $data['alamat'];
      }
      if ($this->request->getPost('password') != '') {
        $updateData['password'] = password_hash($this->request->getPost('password'), PASSWORD_DEFAULT);
      }

      $newImgName = $this->handleProfilUpload($this->request->getFile('img'), $this->adminModel->find($id_admin)['foto_admin']);
      if ($newImgName) {
        $updateData['foto_admin'] = $newImgName;
        $session->set('foto_admin', $updateData['foto_admin']);
      }

      if (!empty($updateData)) {
        if ($this->adminModel->update($id_admin, $updateData)) {
          $session->setFlashdata('msg', "Berhasil Perbarui Profil");

          if (isset($updateData['fullname'])) {
            $session->set('fullname', $updateData['fullname']);
          }
          if (isset($updateData['username'])) {
            $session->set('username', $updateData['username']);
          }
          if (isset($updateData['alamat'])) {
            $session->set('alamat', $updateData['alamat']);
          }
          return redirect()->to(base_url('admin/profil'));
        } else {
          $session->setFlashdata('error', "Gagal mengupdate data admin");
          return redirect()->to(base_url('admin/dashboard'));
        }
      }
    }

    // return view('admin/profil_admin', $data);
    return view('admin/profil_admin', $data);
  }

  // HALAMAN DATA ANGGOTA
  public function dataAnggota()
  {

    $data = [
      'page_title' => 'E-Library | Data Anggota',
      'anggota' => $this->anggotaModel->getAllAnggota(),
      'kode_anggota' => $this->anggotaModel->generateKodeAnggota(),
    ];

    return view('admin/masterData/dataAnggota/data-anggota', $data);
  }
  public function tambahAnggota()
  {
    $data = [
      'page_title' => 'E-Library | Tambah Anggota',
      'kode_anggota' => $this->anggotaModel->generateKodeAnggota(),
    ];

    if ($this->request->getMethod() == 'POST') {
      $newData = [
        'nism' => $this->request->getPost('nism'),
        'fullname' => $this->request->getPost('fullname'),
        'password' => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
        'alamat' => $this->request->getPost('alamat'),
        'kelas' => $this->request->getPost('kelas'),
        'peran' => 'Anggota',
        'kode_anggota' => $this->anggotaModel->generateKodeAnggota(),
      ];

      $newData['foto_anggota'] = $this->uploadImage() ?? 'no-profil.png';
      $this->anggotaModel->save($newData);

      return redirect()->to('admin/data/anggota')->with('msg', 'Anggota berhasil ditambahkan');
    }

    return view('admin/masterData/dataAnggota/tambah', $data);
  }
  public function updateAnggota($id_anggota)
  {
    $data = [
      'anggota' => $this->anggotaModel->find($id_anggota),
      'page_title' => 'E-Library | Update Anggota',
    ];

    if ($this->request->getMethod() == 'POST') {
      $updateData = [
        'nism' => $this->request->getPost('nism'),
        'fullname' => $this->request->getPost('fullname'),
        'username' => $this->request->getPost('username'),
        'alamat' => $this->request->getPost('alamat'),
        'kelas' => $this->request->getPost('kelas'),
      ];

      $newImgName = $this->handleProfilUpload($this->request->getFile('current-img'), $this->anggotaModel->find($id_anggota)['foto_anggota']);

      if ($newImgName) {
        $updateData['foto_anggota'] = $newImgName;
      }

      if ($this->anggotaModel->update($id_anggota, $updateData)) {
        session()->setFlashdata('msg', "Berhasil Perbarui Data Anggota");
        return redirect()->to(base_url('admin/data/anggota'));
      } else {
        session()->setFlashdata('error', "Gagal mengupdate data Anggota");
        return redirect()->to(base_url('admin/data/anggota'));
      }
    }

    return view('admin/masterData/dataAnggota/update', $data);
  }
  public function deleteAnggota($id_anggota)
  {
    $this->anggotaModel->delete($id_anggota);

    session()->setFlashdata('msg', "Berhasil Menghapus Data Anggota");
    return redirect()->to(base_url('admin/data/anggota'));
  }
  public function exportDataAnggotaToFile()
  {
    // Memanggil model dan fungsi export
    $data = $this->anggotaModel->findAll();

    // Menentukan path file tujuan
    $filePathAnggota = WRITEPATH . 'uploads/anggota_seeder.php';

    // Membuka atau membuat file baru
    $file = fopen($filePathAnggota, 'w');

    // Membuat string data array yang disesuaikan formatnya
    $output = "<?php\n\nreturn [\n";

    foreach ($data as $anggota) {
      $output .= "    [\n";
      foreach ($anggota as $key => $value) {
        if (is_numeric($value)) {
          $output .= "        '{$key}' => {$value},\n";
        } else {
          $output .= "        '{$key}' => '" . addslashes($value) . "',\n";
        }
      }
      $output .= "    ],\n";
    }

    $output .= "];\n";

    // Menulis data ke dalam file
    fwrite($file, $output);
    fclose($file);

    return "Data berhasil diekspor ke: " . $filePathAnggota;
  }

  // HALAMAN DATA PENERBIT
  public function dataPenerbit()
  {
    $data['page_title'] = 'E-Library | Data Penerbit';
    $model = new PenerbitModel();
    $data['penerbit'] = $model->getAllPenerbit();
    $data['kode_penerbit_baru'] = $model->generateKodePenerbit();

    return view('admin/masterData/dataPenerbit/data_penerbit', $data);
  }
  public function tambahPenerbit()
  {
    $model = new PenerbitModel();
    $data = [
      'kode_penerbit' => $model->generateKodePenerbit(),
      'nama_penerbit' => $this->request->getPost('nama_penerbit'),
    ];
    $model->insert($data);
    session()->setFlashdata('msg', "Berhasil Menambah Penerbit");
    return redirect()->to('/admin/data/penerbit');
  }
  public function updatePenerbit($id_penerbit)
  {
    $model = new PenerbitModel();
    $data = [
      'kode_penerbit' => $this->request->getPost('kode_penerbit'),
      'nama_penerbit' => $this->request->getPost('nama_penerbit'),
    ];
    $model->update($id_penerbit, $data);
    session()->setFlashdata('msg', "Berhasil Perbarui Penerbit");
    return redirect()->to('/admin/data/penerbit');
  }
  public function deletePenerbit($id_penerbit)
  {
    $this->penerbitModel->delete($id_penerbit);
    session()->setFlashdata('msg', "Berhasil Menghapus Data Penerbit");
    return redirect()->to(base_url('admin/data/penerbit'));
  }
  public function exportDataPenerbitToFile()
  {
    // Memanggil model dan fungsi export
    $data = $this->penerbitModel->findAll();

    // Menentukan path file tujuan
    $filePathPenerbit = WRITEPATH . 'uploads/penerbit_seeder.php';

    // Membuka atau membuat file baru
    $file = fopen($filePathPenerbit, 'w');

    // Membuat string data array yang disesuaikan formatnya
    $output = "<?php\n\nreturn [\n";

    foreach ($data as $penerbit) {
      $output .= "    [\n";
      foreach ($penerbit as $key => $value) {
        if (is_numeric($value)) {
          $output .= "        '{$key}' => {$value},\n";
        } else {
          $output .= "        '{$key}' => '" . addslashes($value) . "',\n";
        }
      }
      $output .= "    ],\n";
    }

    $output .= "];\n";

    // Menulis data ke dalam file
    fwrite($file, $output);
    fclose($file);

    return "Data berhasil diekspor ke: " . $filePathPenerbit;
  }

  // HALAMAN DATA BUKU
  public function dataBuku()
  {
    $data = [
      'page_title' => 'E-Library | Data Buku',
      'buku' => $this->bukuModel->getBukuWithKategori(),
    ];

    return view('admin/katalogBuku/dataBuku/data-buku', $data);
  }
  public function tambahBuku()
  {
    $data = [
      'page_title' => 'E-Library | Tambah Buku',
      'kategori' => $this->kategoriModel->getAllKategori(),
      'penerbit' => $this->penerbitModel->getAllPenerbit(),
      'kode_buku' => $this->bukuModel->generateKodeBuku(),
    ];

    if ($this->request->getMethod() == 'POST') {
      $kode_buku = $this->bukuModel->generateKodeBuku();

      $data = [
        'kode_buku' => $kode_buku,
        'isbn' => $this->request->getPost('isbn'),
        'judul' => $this->request->getPost('judul'),
        'id_kategori' => $this->request->getPost('kategori'),
        'id_penerbit' => $this->request->getPost('penerbit'),
        'pengarang' => $this->request->getPost('pengarang'),
        'tahun_terbit' => $this->request->getPost('tahun_terbit'),
        'stok' => $this->request->getPost('stok'),
      ];
      $data['tanggal_masuk'] = date('Y-m-d');

      $img = $this->request->getFile('img');
      if ($img->isValid() && !$img->hasMoved()) {
        $newName = $img->getRandomName();
        $img->move(FCPATH . 'assets/cover_buku/', $newName);
        $data['cover'] = $newName;
      } else {
        $data['cover'] = 'no-cover.png';
      }

      $this->bukuModel->save($data);

      return redirect()->to('admin/data/buku')->with('msg', 'Buku berhasil ditambahkan');
    }

    return view('admin/katalogBuku/dataBuku/tambah', $data);
  }
  public function updateBuku($id_buku)
  {
    $data = [
      'page_title' => 'E-Library | Update Buku',
      'kategori' => $this->kategoriModel->getAllKategori(),
      'penerbit' => $this->penerbitModel->getAllPenerbit(),
      'admin' => $this->anggotaModel->find($id_buku),
      'buku' => $this->bukuModel->find($id_buku),
    ];

    $dipinjam = $this->bukuModel->getJumlahBukuDipinjam($id_buku);
    $data['buku']['dipinjam'] = $dipinjam['dipinjam'] ?? 0;

    if (!$data['buku']) {
      throw new \CodeIgniter\Exceptions\PageNotFoundException('Data buku tidak ditemukan.');
    }

    if ($this->request->getMethod() == 'POST') {
      $model = new BukuModel();
      $session = session();

      $updateData = [
        'isbn' => $this->request->getPost('isbn'),
        'judul' => $this->request->getPost('judul'),
        'id_kategori' => $this->request->getPost('kategori'),
        'id_penerbit' => $this->request->getPost('penerbit'),
        'pengarang' => $this->request->getPost('pengarang'),
        'tahun_terbit' => $this->request->getPost('tahun_terbit'),
        'stok' => $this->request->getPost('stok'),
        'jumlah' => $this->request->getPost('jumlah'),
        'dipinjam' => $this->request->getPost('dipinjam'),
      ];

      $newCoverName = $this->handleCoverUpload($this->request->getFile('cover'), $model->find($id_buku)['cover']);
      if ($newCoverName) {
        $updateData['cover'] = $newCoverName;
      }

      if ($model->update($id_buku, $updateData)) {
        $session->setFlashdata('msg', "Berhasil Perbarui Data Buku");
        return redirect()->to(base_url('admin/data/buku'));
      }

      $session->setFlashdata('error', "Gagal mengupdate data buku");
      return redirect()->to(base_url('admin/update/' . $id_buku));
    }

    return view('admin/katalogBuku/dataBuku/update', $data);
  }
  public function deleteBuku($id_buku)
  {
    $cover = $this->bukuModel->find($id_buku)['cover'];
    if ($cover && $cover !== 'no-cover.png' && file_exists(FCPATH . 'assets/cover_buku/' . $cover)) {
      unlink(FCPATH . 'assets/cover_buku/' . $cover);
    }
    $this->bukuModel->delete($id_buku);
    return redirect()->to(base_url('admin/data/buku'))->with('msg', 'Berhasil Menghapus Data Buku');
  }
  public function detailBuku($id_buku)
  {
    $data = [
      'page_title' => 'E-Library | Detail Buku',
      'buku' => $this->bukuModel->getBukuWithKategoriID($id_buku),
      'peminjaman' => $this->peminjamanModel->listDataPeminjamanById($id_buku),
    ];

    if (!$data['buku']) {
      throw new \CodeIgniter\Exceptions\PageNotFoundException('Data buku tidak ditemukan.');
    }

    $dipinjam = $this->bukuModel->getJumlahBukuDipinjam($id_buku);
    $data['buku']['dipinjam'] = $dipinjam['dipinjam'] ?? 0;

    return view('admin/katalogBuku/dataBuku/detail', $data);
  }
  public function exportDataBukuToFile()
  {
    // Memanggil model dan fungsi export
    $data = $this->bukuModel->exportDataBuku();

    // Menentukan path file tujuan
    $filePathBuku = WRITEPATH . 'uploads/buku_seeder.php';

    // Membuka atau membuat file baru
    $file = fopen($filePathBuku, 'w');

    // Membuat string data array yang disesuaikan formatnya
    $output = "<?php\n\nreturn [\n";

    foreach ($data as $buku) {
      $output .= "    [\n";
      foreach ($buku as $key => $value) {
        if (is_numeric($value)) {
          $output .= "        '{$key}' => {$value},\n";
        } else {
          $output .= "        '{$key}' => '" . addslashes($value) . "',\n";
        }
      }
      $output .= "    ],\n";
    }

    $output .= "];\n";

    // Menulis data ke dalam file
    fwrite($file, $output);
    fclose($file);

    return "Data berhasil diekspor ke: " . $filePathBuku;
  }

  // HALAMAN KATEGORI
  public function dataKategori()
  {
    $data = [
      'page_title' => 'E-Library | Data Kategori',
      'kategori' => $this->kategoriModel->getAllKategori(),
      'kode_kategori' => $this->kategoriModel->generateKodeKategori(),
    ];

    return view('admin/katalogBuku/kategori/data-kategori', $data);
  }
  public function tambahKategori()
  {
    $kode_kategori = $this->kategoriModel->generateKodeKategori();

    $data = [
      'kode_kategori' => $kode_kategori,
      'nama_kategori' => $this->request->getPost('nama_kategori'),
      'singkatan' => $this->request->getPost('singkatan'),
    ];
    $this->kategoriModel->insert($data);
    return redirect()->to('/admin/data/buku/kategori')->with('msg', 'Kategori Berhasil Ditambahkan');
  }
  public function updateKategori($id_kategori)
  {
    $data = [
      'nama_kategori' => $this->request->getPost('nama_kategori'),
      'singkatan' => $this->request->getPost('singkatan'),
    ];
    $this->kategoriModel->update($id_kategori, $data);
    return redirect()->to('/admin/data/buku/kategori')->with('msg', 'Berhasil Perbarui Data Kategori');
  }
  public function deleteKategori($id_kategori)
  {
    $this->kategoriModel->delete($id_kategori);
    return redirect()->to(base_url('/admin/data/buku/kategori'))->with('msg', 'Berhasil Menghapus Data Kategori');
  }
  public function exportDataKategoriToFile()
  {
    // Memanggil model dan fungsi export
    $data = $this->kategoriModel->findAll();

    // Menentukan path file tujuan
    $filePathKategori = WRITEPATH . 'uploads/kategori_seeder.php';

    // Membuka atau membuat file baru
    $file = fopen($filePathKategori, 'w');

    // Membuat string data array yang disesuaikan formatnya
    $output = "<?php\n\nreturn [\n";

    foreach ($data as $buku) {
      $output .= "    [\n";
      foreach ($buku as $key => $value) {
        if (is_numeric($value)) {
          $output .= "        '{$key}' => {$value},\n";
        } else {
          $output .= "        '{$key}' => '" . addslashes($value) . "',\n";
        }
      }
      $output .= "    ],\n";
    }

    $output .= "];\n";

    // Menulis data ke dalam file
    fwrite($file, $output);
    fclose($file);

    return "Data berhasil diekspor ke: " . $filePathKategori;
  }

  // HALAMAN DATA ADMIN
  public function dataAdmin()
  {
    $data['page_title'] = 'E-Library | Data Admin';
    $data['admin'] = $this->adminModel->findAll();

    return view('admin/masterData/dataAdmin/data-admin', $data);
  }
  public function tambahAdmin()
  {
    $data['page_title'] = 'E-Library | Tambah Admin';

    if ($this->request->getMethod() == 'POST') {
      $rules = [
        'username' => 'required|is_unique[tb_admin.username]',
        'fullname' => 'required',
        'password' => 'required|min_length[6]',
        'alamat' => 'required',
      ];

      $errors = [
        'username' => [
          'required' => 'Username harus diisi.',
          'is_unique' => 'Username sudah ada, pilih username lain.',
        ],
        'password' => [
          'required' => 'Password harus diisi.',
          'min_length' => 'Password harus terdiri dari minimal 6 karakter.',
        ],
        'alamat' => [
          'required' => 'Alamat harus diisi.',
        ],
      ];

      if (!$this->validate($rules, $errors)) {
        return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
      }

      $data = [
        'username' => $this->request->getPost('username'),
        'fullname' => $this->request->getPost('fullname'),
        'password' => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
        'alamat' => $this->request->getPost('alamat'),
        'peran' => 'Admin',
      ];

      $img = $this->uploadImage();
      if ($img) {
        $data['foto_admin'] = $img;
      } else {
        $data['foto_admin'] = 'no-profil.png';
      }

      $this->adminModel->save($data);

      return redirect()->to('admin/data/admin')->with('msg', 'Admin berhasil ditambahkan');
    }

    return view('admin/masterData/dataAdmin/tambah', $data);
  }
  public function updateAdmin($id_admin)
  {
    $data['admin'] = $this->adminModel->find($id_admin);
    $data['page_title'] = 'E-Library | Update Admin';

    if (!$data['admin']) {
      throw new \CodeIgniter\Exceptions\PageNotFoundException('Data admin tidak ditemukan.');
    }

    if ($this->request->getMethod() == 'POST') {
      $session = session();

      $updateData = [
        'fullname' => $this->request->getPost('fullname'),
        'username' => $this->request->getPost('username'),
        'alamat' => $this->request->getPost('alamat'),
      ];

      $newImgName = null;

      $newImgName = $this->handleProfilUpload($this->request->getFile('img'), $this->adminModel->find($id_admin)['foto_admin']);
      if ($newImgName) {
        $updateData['foto_admin'] = $newImgName;
      }

      if ($this->adminModel->update($id_admin, $updateData)) {
        return redirect()->to(base_url('admin/data/admin'))->with('msg', "Berhasil Perbarui Data Admin");
      }
      $session->setFlashdata('error', "Gagal mengupdate data admin");
      return redirect()->to(base_url('admin/update/' . $id_admin));
    }

    return view('admin/masterData/dataAdmin/update', $data);
  }
  public function deleteAdmin($id_admin)
  {
    $admin = $this->adminModel->find($id_admin);

    // Cek apakah user adalah superadmin
    if ($admin['id_admin'] === 1) {
      return redirect()->back()->with('error', 'Superadmin tidak bisa dihapus.');
    }

    $profil_admin = $admin['foto_admin'];
    if ($profil_admin && $profil_admin !== 'no-profil.png' && file_exists(FCPATH . 'assets/profil/' . $profil_admin)) {
      unlink(FCPATH . 'assets/profil/' . $profil_admin);
    }
    $this->adminModel->delete($id_admin);
    return redirect()->to('admin/data/admin')->with('msg', 'Berhasil Menghapus Data Admin');
  }

  // HALAMAN PEMINJAMAN
  public function dataPeminjaman()
  {
    $peminjaman = $this->peminjamanModel->listDataPeminjaman();

    foreach ($peminjaman as &$item) {
      $item['total_buku'] = $this->peminjamanModel->countBooksByKodePinjam($item['kode_pinjam']);
    }

    $data = [
      'page_title' => 'E-Library | Data Peminjaman',
      'peminjaman' => $peminjaman,
      'jumlah_peminjaman' => $this->peminjamanModel->countPeminjaman(),
    ];

    return view('admin/transaksi/dataPeminjaman/data_peminjaman', $data);
  }
  public function tambahPeminjaman()
  {
    $aturanPerpustakaan = $this->aturanPerpustakaanModel->first();
    $data = [
      'page_title' => 'E-Library | Data Peminjaman',
      'peminjaman' => $this->peminjamanModel->listDataPeminjaman(),
      'kode_pinjam' => $this->peminjamanModel->generateKodePinjam(),
      'buku' => $this->bukuModel->getBukuWithKategori(),
      'anggota' => $this->anggotaModel->findAll(),
      'lama_peminjaman' => $this->aturanPerpustakaanModel->first()['waktu_peminjaman'],
      'maksimal_buku' => $aturanPerpustakaan['maksimal_peminjaman'],
    ];

    if ($this->request->getMethod() === 'POST') {
      $nism = $this->request->getPost('nism');
      $lama = (int) $this->aturanPerpustakaanModel->first()['waktu_peminjaman'];
      $id_anggota = $this->anggotaModel->getUserByNISM($nism);
      $books_json = $this->request->getPost('books');
      $books = json_decode($books_json, true);

      if (empty($nism) || empty($lama) || empty($books)) {
        return redirect()->back()->with('error', 'Semua data harus diisi.');
      }

      if ($id_anggota && isset($id_anggota['id_anggota'])) {
        $tanggal_pinjam = date('Y-m-d');
        $tanggal_kembali = date('Y-m-d', strtotime('+' . $lama . ' days'));
        $kode_pinjam = $this->peminjamanModel->generateKodePinjam();
        $kuotaPerHari = (int) $aturanPerpustakaan['maksimal_peminjaman'];

        if (!$this->peminjamanModel->cekKuotaPeminjamanHarian(
          $id_anggota['id_anggota'],
          $tanggal_pinjam,
          $kuotaPerHari
        )) {
          return redirect()->to(base_url('/admin/transaksi/peminjaman'))->with('error', 'Maksimal peminjaman buku per hari sudah terpenuhi.');
        }

        foreach ($books as $bookId) {
          $this->peminjamanModel->save([
            'kode_pinjam' => $kode_pinjam,
            'id_anggota' => (int) $id_anggota['id_anggota'],
            'id_buku' => (int) $bookId,
            'lama_pinjam' => $lama,
            'tanggal_pinjam' => $tanggal_pinjam,
            'tanggal_kembali' => $tanggal_kembali,
            'status' => 0,
          ]);

          $buku = $this->bukuModel->find($bookId);
          if ($buku) {
            $this->bukuModel->update($bookId, ['stok' => $buku['stok'] - 1]);
          }
        }

        return redirect()->to('/admin/transaksi/peminjaman')->with('msg', 'Buku berhasil dipinjam');
      } else {
        return redirect()->back()->withInput()->with('error', 'Data anggota tidak ditemukan');
      }
    }

    return view('admin/transaksi/dataPeminjaman/tambah', $data);
  }
  public function detailPeminjaman($id_peminjaman)
  {
    $data['page_title'] = 'E-Library | Detail Peminjaman';

    $peminjaman = $this->peminjamanModel->getPeminjamanWithDetails($id_peminjaman);

    if (!$peminjaman) {
      return redirect()->to(base_url('/admin/transaksi/peminjaman'))->with('error', 'Data peminjaman tidak ditemukan.');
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

    return view('admin/transaksi/dataPeminjaman/detail', $data);
  }

  public function searchAnggota()
  {
    if ($this->request->isAJAX()) {
      $query = $this->request->getPost('query');
      $model = new AnggotaModel();
      $results = $model->like('nism', $query)->orLike('fullname', $query)->findAll();

      if ($results) {
        $output = '<ul class="list-group">';
        foreach ($results as $row) {
          $output .= '<li class="list-group-item">' . $row['nism'] . ' - ' . $row['fullname'] . '</li>';
        }
        $output .= '</ul>';
        echo $output;
      } else {
        echo '<p>No Results Found</p>';
      }
    }
  }
  public function getBookDetails()
  {
    if ($this->request->isAJAX()) {
      $id_buku = $this->request->getPost('id_buku');
      $model = new BukuModel();
      $book = $model->getBukuWithKategoriID($id_buku);

      if ($book) {
        return $this->response->setJSON(['status' => 'success', 'data' => $book]);
      } else {
        return $this->response->setJSON(['status' => 'error', 'message' => 'Book not found.']);
      }
    }

    throw new \CodeIgniter\Exceptions\PageNotFoundException();
  }
  public function getAnggotaDetails()
  {
    if ($this->request->isAJAX()) {
      $nism = $this->request->getPost('nism');
      $model = new AnggotaModel();
      $book = $model->getUserByNISM($nism);

      if ($book) {
        return $this->response->setJSON(['status' => 'success', 'data' => $book]);
      } else {
        return $this->response->setJSON(['status' => 'error', 'message' => 'Anggota tidak ditemukan.']);
      }
    }

    throw new \CodeIgniter\Exceptions\PageNotFoundException();
  }

  // HALAMAN PENGEMBALIAN
  public function dataPengembalian()
  {
    $pengembalian = $this->pengembalianModel->listDataPengembalian();
    $data = [
      'page_title' => 'E-Library | Data Pengembalian',
      'pengembalian' => $pengembalian,
      'jumlah_pengembalian' => $this->pengembalianModel->countPengembalian(),
    ];

    return view('admin/transaksi/dataPengembalian/data_pengembalian', $data);
  }
  public function detailPengembalian($id_pengembalian)
  {
    $pengembalian = $this->pengembalianModel->getPengembalianWithDetails($id_pengembalian);

    if (!$pengembalian) {
      return redirect()->to(base_url('/admin/transaksi/pengembalian'))->with('error', 'Data pengembalian tidak ditemukan.');
    }

    $kodePinjam = $pengembalian['kode_pinjam'];
    $peminjamanDetails = $this->peminjamanModel->getDataBukuByKodePinjam($kodePinjam);
    $totalBooks = $this->peminjamanModel->countBooksByKodePinjam($kodePinjam);
    $buku_pinjam = $this->peminjamanModel->getBukuPeminjaman($id_pengembalian);


    $tanggal_kembali = $pengembalian['tanggal_kembali'];
    $tanggal_balik = isset($pengembalian['tanggal_balik']) ? $pengembalian['tanggal_balik'] : date('Y-m-d');
    $denda = $this->peminjamanModel->hitungDenda($tanggal_kembali, $tanggal_balik);

    $tanggalBalikDateTime = new \DateTime($tanggal_balik);
    $tanggalKembaliDateTime = new \DateTime($tanggal_kembali);
    $interval = $tanggalBalikDateTime->diff($tanggalKembaliDateTime);
    $hariTerlambat = $interval->invert ? $interval->days : 0;

    if ($denda > 0) {
      $this->pengembalianModel->update($kodePinjam, ['denda' => $denda]);
    }

    $data = [
      'page_title' => 'E-Library | Detail Pengembalian',
      'pengembalian' => $pengembalian,
      'pengembalianDetails' => $peminjamanDetails,
      'buku_pinjam' => $buku_pinjam,
      'totalBooks' => $totalBooks,
      'hari_terlambat' => $hariTerlambat,
      'denda' => $denda,
    ];

    return view('admin/transaksi/dataPengembalian/detail', $data);
  }
  public function prosesPengembalian()
  {
    $idPeminjaman = $this->request->getPost('id_peminjaman');

    $peminjaman = $this->peminjamanModel->find($idPeminjaman);

    if (!$peminjaman) {
      return redirect()->to(base_url('/admin/transaksi/peminjaman'))->with('error', 'Data peminjaman tidak ditemukan123.');
    }
    if ($peminjaman['status'] == 1) {
      return redirect()->to(base_url('/admin/transaksi/peminjaman'))->with('error', 'Pengajuan tidak ditemukan.');
    }
    $peminjamanDetails = $this->peminjamanModel->getDataBukuByKodePinjam($peminjaman['kode_pinjam']);

    if ($peminjaman['status'] == 0) {
      foreach ($peminjamanDetails as $detail) {
        $this->peminjamanModel->update($detail['id_peminjaman'], [
          'status' => 1,
        ]);
      }
      return redirect()->to(base_url('/admin/transaksi/peminjaman'));
    }

    $tanggal_kembali = $peminjaman['tanggal_kembali'];
    $tanggal_balik = date('Y-m-d');

    $peminjamanDetails = $this->peminjamanModel->getDataBukuByKodePinjam($peminjaman['kode_pinjam']);

    foreach ($peminjamanDetails as $detail) {
      $denda = $this->pengembalianModel->hitungDenda($tanggal_kembali, $tanggal_balik);

      $this->pengembalianModel->save([
        'id_peminjaman' => $detail['id_peminjaman'],
        'tanggal_balik' => $tanggal_balik,
        'denda' => $denda,
        'status' => 3,
      ]);

      $this->peminjamanModel->update($detail['id_peminjaman'], [
        'status' => 3,
      ]);

      $this->bukuModel->kurangDipinjam($detail['id_buku'], 1);
    }

    return redirect()->to(base_url('/admin/transaksi/peminjaman'))->with('msg', 'Buku berhasil dikembalikan.');
  }

  // LAINNYA
  public function insertBatchSiswa()
  {
    $file = $this->request->getFile('file');

    if ($file->isValid() && !$file->hasMoved()) {
      $filePath = WRITEPATH . 'uploads/' . $file->getName();
      $file->move(WRITEPATH . 'uploads');

      // Load file Excel
      $spreadsheet = IOFactory::load($filePath);
      $sheet = $spreadsheet->getActiveSheet();
      $data = $sheet->toArray();

      // Mulai counter dari 1
      $counter = 1;

      // Buat array data siswa
      $dataSiswa = [];

      foreach ($data as $row) {
        if (empty($row[0])) continue; // Skip row if NISM is empty

        // Generate kode_anggota untuk setiap siswa
        $kode_anggota = 'AG' . str_pad($counter, 4, '0', STR_PAD_LEFT);

        $dataSiswa[] = [
          'nism' => $row[0],
          'fullname' => $row[1],
          'kode_anggota' => $kode_anggota,
          'password' => password_hash($row[2], PASSWORD_DEFAULT),
          'kelas' => $row[3],
          'peran' => $row[4],
        ];

        // Increment counter
        $counter++;
      }

      // Insert batch data
      $siswaModel = new AnggotaModel();
      if ($siswaModel->insertBatch($dataSiswa)) {
        return redirect()->to('/admin/dashboard')->with('message', 'Data siswa berhasil ditambahkan.');
      } else {
        return redirect()->to('/siswa')->with('error', 'Gagal menambahkan data siswa.');
      }
    } else {
      return redirect()->to('/siswa/upload')->with('error', 'Gagal mengupload file.');
    }
  }
  public function insertBatchBuku()
  {
    $file = $this->request->getFile('file');

    if ($file->isValid() && !$file->hasMoved()) {
      $filePath = WRITEPATH . 'uploads/' . $file->getName();

      // Load file Excel atau CSV
      $spreadsheet = IOFactory::load($filePath);
      $sheet = $spreadsheet->getActiveSheet();
      $data = $sheet->toArray();

      // Mulai counter dari 1
      $counter = 1;

      // Buat array data buku
      $dataBuku = [];

      // Model untuk kategori dan penerbit
      $kategoriModel = new KategoriModel();
      $penerbitModel = new PenerbitModel();

      foreach ($data as $index => $row) {
        if ($index == 0) continue; // Skip header row

        // Dapatkan id_kategori dan id_penerbit berdasarkan nama kategori dan penerbit dari CSV
        $kategori = $kategoriModel->where('id_kategori', $row[0])->first();
        $penerbit = $penerbitModel->where('id_penerbit', $row[1])->first();

        if (!$kategori || !$penerbit) {
          // Jika kategori atau penerbit tidak ditemukan, lewati
          continue;
        }

        $dataBuku[] = [
          'id_kategori' => $kategori['id_kategori'],
          'id_penerbit' => $penerbit['id_penerbit'],
          'kode_buku' => $row[2],
          'judul' => $row[3],
          'pengarang' => $row[4],
          'tahun_terbit' => $row[5],
          'isbn' => $row[6],
          'stok' => $row[7],
          'cover' => $row[8],
          'tanggal_masuk' => $row[10],
        ];

        // Increment counter
        $counter++;
      }

      // Cek apakah $dataBuku tidak kosong sebelum insertBatch
      if (!empty($dataBuku)) {
        $bukuModel = new BukuModel();
        $bukuModel->insertBatch($dataBuku);
        return redirect()->to('/admin/dashboard')->with('message', 'Data buku berhasil ditambahkan.');
      } else {
        return redirect()->to('/admin/upload')->with('error', 'Tidak ada data yang valid untuk disimpan.');
      }
    } else {
      return redirect()->to('/siswa/upload')->with('error', 'Gagal mengupload file.');
    }
  }
  public function exportPengembalian()
  {
    $dataPengembalian = $this->pengembalianModel->exportDataPengembalian();

    $spreadsheet = new Spreadsheet();
    $sheet = $spreadsheet->getActiveSheet();

    $sheet->setCellValue('A1', 'Data Pengembalian');
    $sheet->mergeCells('A1:H1');
    $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(16);
    $sheet->getStyle('A1')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);

    $headers = ['No', 'Kode Pinjam', 'Nama Anggota', 'Judul Buku', 'Tanggal Pinjam', 'Tanggal Kembali', 'Tanggal Balik', 'Denda'];
    $sheet->fromArray($headers, null, 'A3');
    $maxCellHeader = 'H3';
    $sheet->getStyle('A3:' . $maxCellHeader)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
    $sheet->getStyle('A3:' . $maxCellHeader)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('FFFF00');
    $sheet->getStyle('A3:' . $maxCellHeader)->getFont()->setBold(true);
    $sheet->getStyle('A3:' . $maxCellHeader)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);

    $row = 4;
    $no = 1;
    $totalDenda = 0;
    foreach ($dataPengembalian as $data) {
      $sheet->setCellValue('A' . $row, $no);
      $sheet->setCellValue('B' . $row, $data['kode_pinjam']);
      $sheet->setCellValue('C' . $row, $data['nama_anggota']);
      $sheet->setCellValue('D' . $row, $data['judul_buku']);
      $sheet->setCellValue('E' . $row, $data['tanggal_pinjam']);
      $sheet->setCellValue('F' . $row, $data['tanggal_kembali']);
      $sheet->setCellValue('G' . $row, $data['tanggal_balik']);
      $sheet->setCellValue('H' . $row, $data['denda']);
      $totalDenda += (int)$data['denda'];

      $sheet->getStyle('A' . $row . ':H' . $row)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
      $sheet->getStyle('A' . $row . ':H' . $row)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);

      $row++;
      $no++;
    }

    $sheet->setCellValue('G' . $row, 'Total Denda');
    $sheet->setCellValue('H' . $row, $totalDenda);
    $sheet->getStyle('G' . $row . ':H' . $row)->getFont()->setBold(true);
    $sheet->getStyle('G' . $row . ':H' . $row)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
    $sheet->getStyle('G' . $row . ':H' . $row)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);

    foreach (range('A', 'H') as $columnID) {
      $sheet->getColumnDimension($columnID)->setAutoSize(true);
    }
    $sheet->setAutoFilter('A3:' . $maxCellHeader);

    $filename = date('Y-m-d H-i-s') . '_data_pengembalian.xlsx';
    header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
    header('Content-Disposition: attachment;filename="' . $filename . '"');
    header('Cache-Control: max-age=0');

    $writer = new Xlsx($spreadsheet);
    $writer->save('php://output');
    exit;
  }
  public function exportPeminjaman()
  {
    $model = new PeminjamanModel();
    $dataPeminjaman = $model->exportDataPeminjaman();

    // Sort data by 'kode_pinjam' in descending order (newest/large first)
    usort($dataPeminjaman, function ($a, $b) {
      return strcmp($a['kode_pinjam'], $b['kode_pinjam']); // Descending order
    });

    $spreadsheet = new Spreadsheet();
    $sheet = $spreadsheet->getActiveSheet();

    // Set the title
    $sheet->setCellValue('A1', 'Data Peminjaman');
    $sheet->mergeCells('A1:F1');
    $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(16);
    $sheet->getStyle('A1')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);

    // Set headers
    $headers = ['No', 'Kode Pinjam', 'Nama Anggota', 'Judul Buku', 'Tanggal Pinjam', 'Tanggal Kembali'];
    $sheet->fromArray($headers, null, 'A3');
    $maxCellHeader = 'F3';
    $sheet->getStyle('A3:' . $maxCellHeader)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
    $sheet->getStyle('A3:' . $maxCellHeader)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('FFFF00');
    $sheet->getStyle('A3:' . $maxCellHeader)->getFont()->setBold(true);
    $sheet->getStyle('A3:' . $maxCellHeader)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);

    // Insert data
    $row = 4;
    $no = 1;

    foreach ($dataPeminjaman as $data) {
      $sheet->setCellValue('A' . $row, $no);
      $sheet->setCellValue('B' . $row, $data['kode_pinjam']);
      $sheet->setCellValue('C' . $row, $data['nama_anggota']);
      $sheet->setCellValue('D' . $row, $data['judul_buku']);
      $sheet->setCellValue('E' . $row, $data['tanggal_pinjam']);
      $sheet->setCellValue('F' . $row, $data['tanggal_kembali']);

      $sheet->getStyle('A' . $row . ':F' . $row)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
      $sheet->getStyle('A' . $row . ':F' . $row)->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);

      $row++;
      $no++;
    }

    // Adjust column sizes
    foreach (range('A', 'F') as $columnID) {
      $sheet->getColumnDimension($columnID)->setAutoSize(true);
    }

    // Set auto filter
    $sheet->setAutoFilter('B3:' . $maxCellHeader);

    // Output the file
    $filename = date('Y-m-d H-i-s') . '_data_peminjaman.xlsx';
    header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
    header('Content-Disposition: attachment;filename="' . $filename . '"');
    header('Cache-Control: max-age=0');

    $writer = new Xlsx($spreadsheet);
    $writer->save('php://output');
    exit;
  }

  public function upload()
  {
    return view('upload_siswa');
  }
  private function uploadImage()
  {
    $img = $this->request->getFile('img');
    dd($img);

    if ($img->isValid() && !$img->hasMoved()) {
      $newName = $img->getRandomName();
      $img->move(FCPATH . 'assets/profil/', $newName);
      return $newName;
    }
    return null;
  }
  public function generateKartu($id_anggota)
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
    $allowedTypes = ['image/jpeg', 'image/png', 'image/jpg'];
    $maxSize = 2 * 1024 * 1024; // 2 MB

    // Validasi file
    if ($img && $img->isValid() && !$img->hasMoved()) {
      $fileType = $img->getClientMimeType();
      $fileSize = $img->getSize();

      if (!in_array($fileType, $allowedTypes)) {
        session()->setFlashdata('msg_error', 'Tipe file tidak diizinkan. Hanya file JPEG dan PNG yang diperbolehkan.');
        return null;
      }

      if ($fileSize > $maxSize) {
        session()->setFlashdata('msg_error', 'Ukuran file terlalu besar. Maksimum ukuran file adalah 2 MB.');
        return null;
      }

      if ($oldImg && $oldImg !== 'no-profil.png' && file_exists(FCPATH . 'assets/profil/' . $oldImg)) {
        unlink(FCPATH . 'assets/profil/' . $oldImg);
      }

      // Buat nama file unik
      $newImgName = $img->getRandomName();

      // Pindahkan file ke direktori tujuan
      $img->move(FCPATH . 'assets/profil/', $newImgName);

      // Pastikan file telah dipindahkan
      if (file_exists(FCPATH . 'assets/profil/' . $newImgName)) {
        return $newImgName;
      } else {
        session()->setFlashdata('msg_error', 'Gagal memindahkan file gambar.');
        return null;
      }
    }

    return null;
  }
  private function handleCoverUpload($img, $oldCover = null)
  {
    $allowedTypes = ['image/jpeg', 'image/png', 'image/jpg'];
    $maxSize = 2 * 1024 * 1024; // 2 MB

    if ($img && $img->isValid() && !$img->hasMoved()) {
      $fileType = $img->getClientMimeType();
      $fileSize = $img->getSize();

      if (!in_array($fileType, $allowedTypes)) {
        session()->setFlashdata('msg_error', 'Tipe file tidak diizinkan. Hanya file JPEG dan PNG yang diperbolehkan.');
        return null;
      }

      if ($fileSize > $maxSize) {
        session()->setFlashdata('msg_error', 'Ukuran file terlalu besar. Maksimum ukuran file adalah 2 MB.');
        return null;
      }

      if ($oldCover && $oldCover !== 'no-cover.png' && file_exists(FCPATH . 'assets/cover_buku/' . $oldCover)) {
        unlink(FCPATH . 'assets/cover_buku/' . $oldCover);
      }

      $newCoverName = $img->getRandomName();
      $img->move(FCPATH . 'assets/cover_buku/', $newCoverName);
      return $newCoverName;
    }
    return null;
  }
}
