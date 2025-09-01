<?= $this->extend('anggota/layout'); ?>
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
            <li class="breadcrumb-item"><a href="<?= base_url('anggota/dashboard') ?>">Home</a></li>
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
              <table id="tabel-data-pengembalian" class="table table-striped">
                <thead>
                  <tr>
                    <th>No</th>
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
                    foreach ($pengembalian as $row) : ?>
                      <tr>
                        <td><?= $no ?></td>
                        <td><?= esc($row['kode_pinjam']) ?></td>
                        <td><?= date('d-m-Y', strtotime($row['tanggal_pinjam'])) ?></td>
                        <td><?= date('d-m-Y', strtotime($row['tanggal_kembali'])) ?></td>
                        <td class="<?= esc($row['denda']) == 0 ? '' : 'text-danger' ?>"><?= date('d-m-Y', strtotime($row['tanggal_balik'])) ?></td>
                        <td class="<?= esc($row['denda']) == 0 ? 'text-success' : 'text-danger' ?>">
                          <?= esc($row['denda']) == 0 ? 'Tidak Ada Denda' : 'Rp' . number_format(esc($row['denda']), 0, ',', '.') ?>
                        </td>
                        <td>
                          <a href="<?= base_url('anggota/pengembalian/detail/' . esc($row['id_pengembalian'])) ?>" class="btn btn-info btn-sm">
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