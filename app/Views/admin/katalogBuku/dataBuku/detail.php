<?= $this->extend('admin/layout'); ?>
<?= $this->section('bodycontent'); ?>

<!-- Main content -->
<div class="content-wrapper">
  <!-- Content Header (Page header) -->
  <section class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6">
          <h1>Detail Buku</h1>
        </div>
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item"><a href="<?= base_url('admin/dashboard') ?>">Home</a></li>
            <li class="breadcrumb-item"><a href="<?= base_url('admin/data/buku/') ?>">Data Buku</a></li>
            <li class="breadcrumb-item active">Detail Buku</li>
          </ol>
        </div>
      </div>
    </div>
  </section>

  <section class="content">
    <div class="container-fluid">
      <div class="row">
        <div class="col-12">
          <div class="card">
            <div class="card-body">
              <div class="row">
                <div class="col-md-4 text-center mb-4 mb-md-0">
                  <?php if (!empty($buku['cover']) && $buku['cover'] !== "0") : ?>
                    <a href="<?= base_url('assets/cover_buku/' . esc($buku['cover'])) ?>">
                      <img src="<?= base_url('assets/cover_buku/' . esc($buku['cover'])) ?>" style="width:230px;height:340px;" class="img-responsive img-thumbnail img-fluid elevation-3">
                    </a>
                  <?php else : ?>
                    <img src="<?= base_url('assets/cover_buku/no-cover.png') ?>" style="width:230px;height:340px;" class="img-responsive img-thumbnail img-fluid elevation-3">
                  <?php endif; ?>
                </div>
                <div class="col-md-8">
                  <table class="table table-striped table-bordered">
                    <tr>
                      <td>Kode Buku</td>
                      <td><?= esc($buku['kode_buku']) ?: '-' ?></td>
                    </tr>
                    <tr>
                      <td style="width:20%">ISBN</td>
                      <td><?= esc($buku['isbn']) ?: '-' ?></td>
                    </tr>
                    <tr>
                      <td>Judul Buku</td>
                      <td><?= esc($buku['judul']) ?: '-' ?></td>
                    </tr>
                    <tr>
                      <td>Kategori</td>
                      <td><?= esc($buku['nama_kategori']) ?: '-' ?></td>
                    </tr>
                    <tr>
                      <td>Penerbit</td>
                      <td><?= esc($buku['nama_penerbit']) ?: '-' ?></td>
                    </tr>
                    <tr>
                      <td>Pengarang</td>
                      <td><?= esc($buku['pengarang']) ?: '-' ?></td>
                    </tr>
                    <tr>
                      <td>Tahun Terbit</td>
                      <td><?= esc($buku['tahun_terbit']) ?: '-' ?></td>
                    </tr>
                    <tr>
                      <td>Stok</td>
                      <td>
                        <span class="bg-primary rounded p-2">
                          <?= esc($buku['stok']) ?>
                        </span>
                      </td>
                    </tr>
                    <tr>
                      <td>Jumlah Pinjam</td>
                      <td>
                        <?= esc($buku['dipinjam']) ?: '-' ?>
                        <button type="button" class="btn btn-info btn-sm ml-2" data-toggle="modal" data-target="#modalDaftarPeminjam">
                          Lihat Daftar
                        </button>
                      </td>
                    </tr>
                    <tr>
                      <td>Tanggal Masuk</td>
                      <td><?= esc($buku['tanggal_masuk']) ?></td>
                    </tr>
                  </table>
                </div>
              </div>
              <div class="d-flex justify-content-end mt-3">
                <a href="<?= base_url('admin/data/buku') ?>" class="btn btn-danger btn-md mr-3">Kembali</a>
              </div>
            </div>
          </div>
        </div>
      </div>
  </section>
</div>
<!-- END Main content -->

<!-- Modal Daftar Peminjam -->
<div class="modal" id="modalDaftarPeminjam" tabindex="-1" aria-labelledby="modalDaftarPeminjamLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="modalDaftarPeminjamLabel">Daftar Peminjam Buku - <small><?= esc($buku['judul']) ?: '-' ?></small></h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <table id="tabel-data-peminjaman-buku-by-id" class="table table-striped">
          <thead>
            <tr>
              <!-- <th>No</th> -->
              <th>Kode Buku</th>
              <th>Kode Peminjaman</th>
              <th>Nama Anggota</th>
              <th>Tanggal Pinjam</th>
              <th>Tanggal Pengembalian</th>
              <th>Opsi</th>
            </tr>
          </thead>
          <tbody>
            <?php if (!empty($peminjaman) && is_array($peminjaman)) : ?>
              <?php
              $no = 1;
              foreach ($peminjaman as $item) : ?>
                <tr>
                  <!-- <td><?= $no ?></td> -->
                  <td><?= esc($item['kode_buku']) ?></td>
                  <td><?= esc($item['kode_pinjam']) ?></td>
                  <td><?= esc($item['nama_anggota']) ?></td>
                  <td><?= esc($item['tanggal_pinjam']) ?></td>
                  <td><?= esc($item['tanggal_kembali']) ?></td>
                  <td>
                    <a href="<?= base_url('admin/transaksi/peminjaman/detail/' . esc($item['id_peminjaman'])) ?>" class="btn btn-info btn-sm">
                      <i class="fa fa-eye"></i>
                    </a>
                  </td>
                </tr>
              <?php
                $no++;
              endforeach; ?>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>
<!-- END Modal Daftar Peminjam -->
<?= $this->section('scripts'); ?>
<script>
  // Tabel Data Penerbit
  $("#tabel-data-peminjaman-buku-by-id").DataTable({
    "responsive": true,
    "lengthChange": true,
    "autoWidth": false,
    "scrollX": true,
    "paging": true,
    "layout": {
      "topStart": {
        "buttons ": ['pageLength']
      },
    },
  });
</script>
<script>
  $(document).ready(function() {
    var table = $('#tabel-data-peminjaman-buku-by-id').DataTable();

    $('#modalDaftarPeminjam').on('shown.bs.modal', function() {
      table.columns.adjust();
    });
  });
</script>
<?= $this->endSection(); ?>
<?= $this->endSection(); ?>