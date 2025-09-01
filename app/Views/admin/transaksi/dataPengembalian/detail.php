<?= $this->extend('admin/layout'); ?>
<?= $this->section('bodycontent'); ?>

<div class="content-wrapper">
  <!-- Content Header (Page header) -->
  <section class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6">
          <h1>Detail Pengembalian</h1>
        </div>
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item"><a href="<?= base_url('admin/dashboard') ?>">Home</a></li>
            <li class="breadcrumb-item"><a href="<?= base_url('admin/transaksi/pengembalian') ?>">Data Pengembalian</a></li>
            <li class="breadcrumb-item active">Detail Pengembalian</li>
          </ol>
        </div>
      </div>
    </div>
  </section>

  <!-- Main content -->
  <section class="content">
    <div class="container-fluid">
      <div class="row">
        <div class="col-12">
          <div class="card">
            <div class="card-body">
              <div class="row">
                <div class="col-12">
                  <table class="table table-striped">
                    <tr>
                      <td>Nama Anggota</td>
                      <td>:</td>
                      <td><?= esc($pengembalian['nama_anggota']) ?></td>
                    </tr>
                    <tr>
                      <td>Kode Peminjaman</td>
                      <td>:</td>
                      <td><?= esc($pengembalian['kode_pinjam']) ?></td>
                    </tr>
                    <tr>
                      <td>Tanggal Pinjam</td>
                      <td>:</td>
                      <td><?= esc($pengembalian['tanggal_pinjam']) ?></td>
                    </tr>
                    <tr>
                      <td>Tanggal Pengembalian</td>
                      <td>:</td>
                      <td><?= esc($pengembalian['tanggal_kembali']) ?></td>
                    </tr>
                    <tr>
                      <td>Tanggal Kembali</td>
                      <td>:</td>
                      <td class="<?= esc($pengembalian['tanggal_balik']) < esc($pengembalian['tanggal_kembali']) ? 'text-success' : 'text-danger' ?>">
                        <?php if ($hari_terlambat > 0) : ?>
                          <?= esc($pengembalian['tanggal_balik'])  ?> (lewat <?= $hari_terlambat; ?> hari dari <span class="font-weight-bold">Tanggal Pengembalian</span>)
                        <?php else : ?>
                          <?= esc($pengembalian['tanggal_balik'])  ?>
                        <?php endif; ?>
                      </td>
                    </tr>
                    <tr>
                      <td>Lama Pinjam</td>
                      <td>:</td>
                      <td><?= esc($pengembalian['lama_pinjam']) ?> Hari</td>
                    </tr>
                    <tr>
                      <td>Denda</td>
                      <td>:</td>
                      <td class="<?= esc($pengembalian['denda']) == 0 ? 'text-success' : 'text-danger' ?>">
                        <?= esc($pengembalian['denda']) == 0 ? 'Tidak Ada Denda' : 'Rp' . number_format(esc($pengembalian['denda']), 0, ',', '.') . ' (Rp' . number_format(esc($pengembalian['denda'] / $hari_terlambat), 0, ',', '.') . '/hari)' ?>
                      </td>
                    </tr>
                    <tr>
                      <td>Status</td>
                      <td>:</td>
                      <td class="text-danger">
                        <a class="<?= $pengembalian['status'] == 1 ? 'bg-primary' : 'bg-danger' ?> text-white rounded p-1">
                          <?= esc($pengembalian['status']) == 1 ? 'Dipinjam' : 'Dikembalikan' ?>
                        </a>
                      </td>
                    </tr>
                  </table>
                </div>
              </div>

              <!-- Tabel daftar buku yang dipinjam -->
              <div class="row mt-4">
                <div class="col-12">
                  <div class="card">
                    <div class="card-header">
                      <h3 class="card-title">Kode Peminjaman: <?= esc($pengembalian['kode_pinjam']) ?></h3>
                    </div>
                    <div class="card-body">
                      <h4>Daftar Buku yang Dipinjam</h4>
                      <div class="table-responsive">
                        <table class="table table-striped">
                          <thead>
                            <tr>
                              <th>No</th>
                              <th>Kode Buku</th>
                              <th>Judul Buku</th>
                              <th>Tanggal Pinjam</th>
                              <th>Tanggal Kembali</th>
                            </tr>
                          </thead>
                          <tbody>
                            <?php foreach ($pengembalianDetails as $index => $detail) : ?>
                              <tr>
                                <td><?= $index + 1 ?></td>
                                <td><?= esc($detail['kode_buku']) ?></td>
                                <td><?= esc($detail['judul_buku']) ?></td>
                                <td><?= esc($detail['tanggal_pinjam']) ?></td>
                                <td><?= esc($detail['tanggal_kembali']) ?></td>
                              </tr>
                            <?php endforeach; ?>
                          </tbody>
                        </table>
                      </div>
                    </div>
                  </div>
                </div>
              </div>

              <div class="d-flex justify-content-end mt-3">
                <a href="<?= base_url('/admin/transaksi/pengembalian') ?>" class="btn btn-danger btn-md mr-3">Kembali</a>
                <!-- Tambahkan tombol aksi tambahan jika diperlukan -->
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
</div>

<?= $this->endSection(); ?>