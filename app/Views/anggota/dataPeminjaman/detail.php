<?= $this->extend('anggota/layout'); ?>
<?= $this->section('bodycontent'); ?>

<div class="content-wrapper">
  <!-- Content Header (Page header) -->
  <section class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6">
          <h1>Detail Peminjaman</h1>
        </div>
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item"><a href="<?= base_url('anggota/dashboard') ?>">Home</a></li>
            <li class="breadcrumb-item"><a href="<?= base_url('anggota/peminjaman') ?>">Data Peminjaman</a></li>
            <li class="breadcrumb-item active">Detail Peminjaman</li>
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
                      <td><?= esc($peminjaman['nama_anggota']) ?></td>
                    </tr>
                    <tr>
                      <td>Kode Peminjaman</td>
                      <td>:</td>
                      <td><?= esc($peminjaman['kode_pinjam']) ?></td>
                    </tr>
                    <tr>
                      <td>Tanggal Pinjam</td>
                      <td>:</td>
                      <td><?= esc($peminjaman['tanggal_pinjam']) ?></td>
                    </tr>
                    <tr>
                      <td>Tanggal Pengembalian</td>
                      <td>:</td>
                      <td><?= esc($peminjaman['tanggal_kembali']) ?></td>
                    </tr>
                    <tr>
                      <td>Tanggal Kembali</td>
                      <td>:</td>
                      <td class="text-black">Belum dikembalikan</td>
                    </tr>
                    <tr>
                      <td>Lama Pinjam</td>
                      <td>:</td>
                      <td><?= esc($peminjaman['lama_pinjam']) ?> Hari</td>
                    </tr>
                    <tr>
                      <td>Denda</td>
                      <td>:</td>
                      <td class="text-black">-</td>
                    </tr>
                    <tr>
                      <td>Status</td>
                      <td>:</td>
                      <td class="text-danger">
                        <?php if ($peminjaman['status'] == 0) : ?>
                          <a class="bg-warning text-white rounded p-1">
                            Verifikasi Peminjaman
                          </a>
                        <?php elseif ($peminjaman['status'] == 1) : ?>
                          <a class="bg-primary text-white rounded p-1">
                            Dipinjam
                          </a>
                        <?php elseif ($peminjaman['status'] == 2) : ?>
                          <a class="bg-info text-white rounded p-1">
                            Verifikasi Pengembalian
                          </a>
                        <?php else : ?>
                          <a class="bg-success text-white rounded p-1">
                            Dikembalikan
                          </a>
                        <?php endif; ?>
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
                      <h3 class="card-title">Kode Peminjaman: <?= esc($peminjaman['kode_pinjam']) ?></h3>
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
                            <?php foreach ($peminjamanDetails as $index => $detail) : ?>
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
                <?php if ($peminjaman['status'] == 1) : ?>
                  <button class="btn btn-warning btn-md mr-3 text-bold" data-toggle="modal" data-target="#modalPengembalian">Ajukan Pengembalian</button>
                <?php endif; ?>
                <a href="<?= base_url('/anggota/peminjaman') ?>" class="btn btn-danger btn-md">Kembali</a>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
</div>

<!-- Modal Pengembalian -->
<div class="modal fade" id="modalPengembalian" tabindex="-1" role="dialog" aria-labelledby="modalPengembalianLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <form action="<?= base_url('/anggota/peminjaman/prosesPengembalian') ?>" method="post">
        <div class="modal-header">
          <h5 class="modal-title" id="modalPengembalianLabel">Konfirmasi Pengajuan Pengembalian</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
          <p>Apakah Anda yakin ingin mengajukan pengembalian daftar buku ini?</p>
          <input type="hidden" name="id_peminjaman" value="<?= esc($peminjaman['id_peminjaman']) ?>">
          <input type="hidden" name="kode_pinjam" value="<?= esc($peminjaman['kode_pinjam']) ?>">
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-warning">Ajukan</button>
        </div>
      </form>
    </div>
  </div>
</div>

<?= $this->endSection(); ?>