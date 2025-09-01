<?= $this->extend('admin/layout'); ?>
<?= $this->section('bodycontent'); ?>

<div class="content-wrapper">
  <!-- Content Header (Page header) -->
  <section class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6">
          <h1>Data Pengembalian</h1>
        </div>
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item"><a href="<?= base_url('admin/dashboard') ?>">Home</a></li>
            <li class="breadcrumb-item active">Data Pengembalian</li>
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
                      <td style="width:20%">Total Pengembalian</td>
                      <td><span class="text-primary rounded p-2 font-weight-bold"><?= $jumlah_pengembalian ?></span></td>
                    </tr>
                  </table>
                </div>
              </div>
              <div class="d-flex justify-content-start mb-4">
                <a href="<?= base_url('admin/transaksi/pengembalian/export') ?>" class="btn btn-success">
                  <i class="fas fa-file-excel"></i>
                </a>
              </div>
              <table id="tabel-data-pengembalian" class="table table-striped">
                <thead>
                  <tr>
                    <!-- <th>No</th> -->
                    <th>Kode Peminjaman</th>
                    <!-- <th>Kode Buku</th> -->
                    <th>Tanggal Pinjam</th>
                    <th>Tanggal Pengembalian</th>
                    <th>Tanggal Kembali</th>
                    <th>Total Denda</th>
                    <th>Opsi</th>
                  </tr>
                </thead>
                <tbody>
                  <?php if (!empty($pengembalian) && is_array($pengembalian)) : ?>
                    <?php
                    $no = 1;
                    foreach ($pengembalian as $item) : ?>
                      <tr>
                        <!-- <td><?= $no ?></td> -->
                        <td><?= esc($item['kode_pinjam']) ?></td>
                        <!-- <td><?= esc($item['kode_buku']) ?></td> -->
                        <td><?= date('d-m-Y', strtotime($item['tanggal_pinjam'])) ?></td>
                        <td><?= date('d-m-Y', strtotime($item['tanggal_kembali'])) ?></td>
                        <td class="<?= esc($item['denda']) == 0 ? '' : 'text-danger' ?>"><?= date('d-m-Y', strtotime($item['tanggal_balik'])) ?></td>
                        <td class="<?= esc($item['denda']) == 0 ? 'text-success' : 'text-danger' ?>">
                          <?= esc($item['denda']) == 0 ? 'Tidak Ada Denda' : 'Rp' . number_format(esc($item['denda']), 0, ',', '.') ?>
                        </td>
                        <td>
                          <a href="<?= base_url('admin/transaksi/pengembalian/detail/' . esc($item['id_pengembalian'])) ?>" class="btn btn-info btn-sm">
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
    </div>
  </section>
</div>

<?= $this->section('scripts'); ?>
<!-- Tabel Data Pengembalian -->
<script>
  $(document).ready(function() {
    $("#tabel-data-pengembalian").DataTable({
      "order": [
        [0, "desc"]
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
      "lengthMenu": [25, 50, 100]
    });

  })
</script>
<?= $this->endSection(); ?>
<?= $this->endSection(); ?>