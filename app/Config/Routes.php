<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'AuthController::homepage');
$routes->get('/auth/portal', 'AuthController::portal');
$routes->get('/login/anggota', 'AuthController::loginAnggota');
$routes->get('/login/admin', 'AuthController::loginAdmin');
$routes->match(['get', 'post'], '/register', 'AuthController::register');
$routes->post('/auth/authenticate', 'AuthController::authenticate');
$routes->get('logout', 'AuthController::logout');

// Route ADMIN
$routes->group('', ['filter' => 'auth:Admin'], function ($routes) {
  // DASHBOARD
  $routes->get('/admin/dashboard', 'AdminController::dashboardAdmin');

  // ANGGOTA
  $routes->get('/admin/data/anggota', 'AdminController::dataAnggota');
  $routes->match(['get', 'post'], '/admin/data/anggota/tambah', 'AdminController::tambahAnggota');
  $routes->match(['get', 'post'], '/admin/data/anggota/update/(:num)', 'AdminController::updateAnggota/$1');
  $routes->get('/admin/data/anggota/delete/(:num)', 'AdminController::deleteAnggota/$1');
  $routes->get('/admin/data/anggota/kartu/(:num)', 'AdminController::generateKartu/$1');
  $routes->get('/admin/anggota/export', 'AdminController::exportDataAnggotaToFile');

  // PENERBIT
  $routes->get('/admin/data/penerbit', 'AdminController::dataPenerbit');
  $routes->post('/admin/data/penerbit/tambah', 'AdminController::tambahPenerbit');
  $routes->post('/admin/data/penerbit/update/(:num)', 'AdminController::updatePenerbit/$1');
  $routes->get('/admin/data/penerbit/delete/(:num)', 'AdminController::deletePenerbit/$1');
  $routes->get('admin/penerbit/export', 'AdminController::exportDataPenerbitToFile');

  // BUKU
  $routes->get('/admin/data/buku', 'AdminController::dataBuku');
  $routes->get('/admin/data/buku/detail/(:num)', 'AdminController::detailBuku/$1');
  $routes->match(['get', 'post'], '/admin/data/buku/tambah', 'AdminController::tambahBuku');
  $routes->match(['get', 'post'], '/admin/data/buku/update/(:num)', 'AdminController::updateBuku/$1');
  $routes->get('admin/data/buku/delete/(:num)', 'AdminController::deleteBuku/$1');
  $routes->get('admin/buku/export', 'AdminController::exportDataBukuToFile');

  // KATEGORI
  $routes->get('/admin/data/buku/kategori', 'AdminController::dataKategori');
  $routes->post('/admin/data/buku/kategori/tambah', 'AdminController::tambahKategori');
  $routes->post('/admin/data/buku/kategori/update/(:num)', 'AdminController::updateKategori/$1');
  $routes->get('admin/buku/export', 'AdminController::exportDataBukuToFile');
  $routes->get('/admin/data/buku/kategori/delete/(:num)', 'AdminController::deleteKategori/$1');
  $routes->get('admin/kategori/export', 'AdminController::exportDataKategoriToFile');

  // PEMINJAMAN
  $routes->get('/admin/transaksi/peminjaman', 'AdminController::dataPeminjaman');
  $routes->get('admin/transaksi/peminjaman/detail/(:num)', 'AdminController::detailPeminjaman/$1');
  $routes->match(['get', 'post'], '/admin/transaksi/peminjaman/tambah', 'AdminController::tambahPeminjaman');
  $routes->post('admin/transaksi/searchAnggota', 'AdminController::searchAnggota');
  $routes->post('admin/transaksi/getBookDetails', 'AdminController::getBookDetails');
  $routes->post('admin/transaksi/getAnggotaDetails', 'AdminController::getAnggotaDetails');
  $routes->get('/admin/transaksi/peminjaman/export', 'AdminController::exportPeminjaman');

  // PENGEMBALIAN
  $routes->post('/admin/transaksi/peminjaman/prosesPengembalian', 'AdminController::prosesPengembalian');
  $routes->get('/admin/transaksi/pengembalian', 'AdminController::dataPengembalian');
  $routes->get('/admin/transaksi/pengembalian/detail/(:num)', 'AdminController::detailPengembalian/$1');
  $routes->get('/admin/transaksi/pengembalian/export', 'AdminController::exportPengembalian');

  // ADMIN
  $routes->get('/admin/data/admin', 'AdminController::dataAdmin');
  $routes->match(['get', 'post'], '/admin/data/admin/update/(:num)', 'AdminController::updateAdmin/$1');
  $routes->match(['get', 'post'], '/admin/data/admin/tambah', 'AdminController::tambahAdmin');
  $routes->get('/admin/data/admin/delete/(:num)', 'AdminController::deleteAdmin/$1');
  $routes->match(['get', 'post'], '/admin/profil', 'AdminController::profilAdmin');

  // PENGATURAN
  $routes->get('/admin/pengaturan', 'AdminController::pengaturanAplikasi');
  $routes->post('/admin/pengaturan/updateAturanPerpustakaan', 'AdminController::updateAturanPerpustakaan');
  $routes->post('/admin/pengaturan/updateIdentitas', 'AdminController::updateIdentitas');

  // LAINNYA
  $routes->post('admin/insert-batch', 'AdminController::insertBatchSiswa');
  $routes->post('admin/insert-batch-buku', 'AdminController::insertBatchBuku');
  $routes->get('admin/upload', 'AdminController::upload');
});

// Route ANGGOTA
$routes->group('', ['filter' => 'auth:Anggota'], function ($routes) {
  $routes->get('/anggota/dashboard', 'AnggotaController::dashboardAnggota');
  $routes->get('/anggota/logout', 'AuthController::logout');
  $routes->match(['get', 'post'], '/anggota/profil', 'AnggotaController::profilAnggota');
  $routes->get('/anggota/katalog', 'AnggotaController::katalogBuku');
  $routes->get('/anggota/katalog/detail/(:num)', 'AnggotaController::detailBuku/$1');
  $routes->get('/anggota/katalog/search', 'AnggotaController::searchBuku');
  $routes->get('/anggota/kartu/(:num)', 'AnggotaController::generateKartuById/$1');

  // KERANJANG
  $routes->get('/anggota/keranjang', 'AnggotaController::dataKeranjang');
  $routes->post('/anggota/tambah-keranjang', 'AnggotaController::tambahKeKeranjang');
  $routes->get('/anggota/keranjang/hapus/(:num)', 'AnggotaController::hapusDataKeranjang/$1');

  // PEMINJAMAN BUKU
  $routes->get('/anggota/peminjaman', 'AnggotaController::dataPeminjaman');
  $routes->get('/anggota/pengembalian', 'AnggotaController::dataPengembalian');
  $routes->get('/anggota/pengembalian/detail/(:num)', 'AnggotaController::detailPengembalian/$1');
  $routes->get('/anggota/denda', 'AnggotaController::dataDenda');
  $routes->get('/anggota/peminjaman/detail/(:num)', 'AnggotaController::detailPeminjaman/$1');
  $routes->post('/anggota/peminjaman/prosesPengembalian', 'AnggotaController::prosesPengembalian');
  $routes->post('anggota/keranjang/pinjam', 'AnggotaController::prosesPeminjaman');
});
