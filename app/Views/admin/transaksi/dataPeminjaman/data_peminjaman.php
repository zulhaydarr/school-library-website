<?= $this->extend('admin/layout'); ?>
<?= $this->section('bodycontent'); ?>

<div class="content-wrapper">
  <!-- Content Header (Page header) -->
  <section class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6">
          <h1>Data Peminjaman</h1>
        </div>
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item"><a href="<?= base_url('admin/dashboard') ?>">Home</a></li>
            <li class="breadcrumb-item active">Data Peminjaman</li>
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
                <div class="col-md-12">
                  <table class="table table-bordered">
                    <tr>
                      <td style="width:20%">Total Peminjaman</td>
                      <td><span class="text-primary rounded p-2 font-weight-bold"><?= $jumlah_peminjaman ?></span></td>
                    </tr>
                  </table>
                </div>
              </div>
              <div class="d-flex justify-content-between mb-4">
                <a href="<?= base_url('admin/transaksi/peminjaman/export') ?>" class="btn btn-success">
                  <i class="fas fa-file-excel"></i>
                </a>
                <a href="<?= base_url('/admin/transaksi/peminjaman/tambah') ?>" class="ml-auto">
                  <button class="fa fa-edit text-uppercase btn btn-default bg-primary"> Tambah</button>
                </a>
              </div>
              <table id="tabel-data-peminjaman" class="table table-striped">
                <thead>
                  <tr>
                    <!-- <th>No</th> -->
                    <th>Kode Peminjaman</th>
                    <th>Nama Anggota</th>
                    <th>Tanggal Pinjam</th>
                    <th>Tanggal Pengembalian</th>
                    <th>Total Buku</th>
                    <th>Status</th>
                    <th>Opsi</th>
                  </tr>
                </thead>
                <tbody>
                  <?php if (!empty($peminjaman) && is_array($peminjaman)) : ?>
                    <?php
                    $no = 1;
                    foreach ($peminjaman as $item) : ?>
                      <?php if (!empty($item) && is_array($item)) : ?>
                        <tr>
                          <!-- <td><?= $no ?></td> -->
                          <td><?= esc($item['kode_pinjam']) ?></td>
                          <td><?= esc($item['nama_anggota']) ?></td>
                          <td><?= esc($item['tanggal_pinjam']) ?></td>
                          <td><?= esc($item['tanggal_kembali']) ?></td>
                          <td><?= esc($item['total_buku']) ?></td>
                          <td>
                            <?php if ($item['status'] == 0) : ?>
                              <span class="badge badge-warning">Verifikasi Peminjaman</span>
                            <?php elseif ($item['status'] == 1) : ?>
                              <span class="badge badge-success">Dipinjam</span>
                            <?php elseif ($item['status'] == 2) : ?>
                              <span class="badge badge-danger">Verifikasi Pengembalian</span>
                            <?php endif; ?>
                          </td>
                        <?php endif; ?>
                        <td>
                          <a href="<?= base_url('admin/transaksi/peminjaman/detail/' . esc($item['id_peminjaman'])) ?>" class="btn btn-info btn-sm">
                            <i class="fa fa-eye"></i>
                          </a>
                          <button type="submit" class="btn btn-primary btn-sm btnVerifikasiPengembalian" data-toggle="modal" data-target="#modalPengembalian" data-id="<?= esc($item['id_peminjaman']) ?>" data-kode="<?= esc($item['kode_pinjam']) ?>" <?= ($item['status'] == 1) || ($item['status'] == 3) ? 'disabled' : '' ?>>
                            <i class="fa fa-check"></i>
                          </button>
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
    </div>
  </section>
</div>

<!-- Modal Pengembalian -->
<div class="modal fade" id="modalPengembalian" tabindex="-1" role="dialog" aria-labelledby="modalPengembalianLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <form action="<?= base_url('/admin/transaksi/peminjaman/prosesPengembalian') ?>" method="post">
        <div class="modal-header">
          <?php if (!empty($item) && is_array($item)) : ?>
            <?php if ($item['status'] == 0) : ?>
              <h5 class="modal-title" id="modalPengembalianLabel">Verifikasi Pengajuan Peminjaman</h5>
            <?php else: ?>
              <h5 class="modal-title" id="modalPengembalianLabel">Verifikasi Pengajuan Pengembalian</h5>
            <?php endif; ?>
          <?php endif; ?>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <?php if (!empty($item) && is_array($item)) : ?>
          <div class="modal-body">
            <?php if ($item['status'] == 0 || $item['status'] == 0) : ?>
              <p>Apakah Anda yakin ingin memverifikasi pengajuan peminjaman anggota ini?</p>
            <?php else : ?>
              <p>Apakah Anda yakin ingin memverifikasi pengajuan pengembalian anggota ini?</p>
            <?php endif; ?>

            <input type="hidden" name="id_peminjaman" id="id_peminjaman">
            <input type="hidden" name="kode_pinjam" id="kode_peminjaman">
          </div>
        <?php endif; ?>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-primary">Terima</button>
        </div>
      </form>
    </div>
  </div>
</div>

<?= $this->section('scripts'); ?>
<script>
  // Tabel Data Penerbit
  $("#tabel-data-peminjaman").DataTable({
    "order": [
      [5, "desc"]
    ],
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
  $('#modalPengembalian').on('show.bs.modal', function(event) {
    var button = $(event.relatedTarget);
    var id_peminjaman = button.data('id');
    var kode_peminjaman = button.data('kode');

    // Set value ke input modal
    $('#id_peminjaman').val(id_peminjaman);
    $('#kode_peminjaman').val(kode_peminjaman);
  });
</script>
<?= $this->endSection(); ?>
<?= $this->endSection(); ?>