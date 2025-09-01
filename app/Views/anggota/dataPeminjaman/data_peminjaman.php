<?= $this->extend('anggota/layout'); ?>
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
            <li class="breadcrumb-item"><a href="<?= base_url('anggota/dashboard') ?>">Home</a></li>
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
              <table id="tabel-data-peminjaman" class="table table-striped">
                <thead>
                  <tr>
                    <th>No</th>
                    <th>Kode Peminjaman</th>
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
                    foreach ($peminjaman as $row) : ?>
                      <tr>
                        <td><?= $no ?></td>
                        <td><?= esc($row['kode_pinjam']) ?></td>
                        <td><?= date('d-m-Y', strtotime($row['tanggal_pinjam'])) ?></td>
                        <td><?= date('d-m-Y', strtotime($row['tanggal_kembali'])) ?></td>
                        <td><?= esc($row['total_buku']) ?></td>
                        <td>
                          <?php if ($row['status'] == 0) : ?>
                            <span class="badge badge-warning">Verifikasi Peminjaman</span>
                          <?php elseif ($row['status'] == 1) : ?>
                            <span class="badge badge-success">Dipinjam</span>
                          <?php elseif ($row['status'] == 2) : ?>
                            <span class="badge badge-danger">Verifikasi Pengembalian</span>
                          <?php endif; ?>
                        </td>
                        <td>
                          <a href="<?= base_url('/anggota/peminjaman/detail/' . $row['id_peminjaman']) ?>" class="btn btn-primary btn-sm">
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
<!-- Tabel Data Peminjaman -->
<script>
  $(document).ready(function() {
    $("#tabel-data-peminjaman").DataTable({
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