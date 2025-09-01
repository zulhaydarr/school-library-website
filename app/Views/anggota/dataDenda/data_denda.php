<?= $this->extend('anggota/layout'); ?>
<?= $this->section('bodycontent'); ?>

<!-- Main content -->
<div class="content-wrapper">
  <!-- Content Header (Page header) -->
  <section class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6">
          <h1>Data Denda</h1>
        </div>
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item"><a href="<?= base_url('anggota/dashboard') ?>">Home</a></li>
            <li class="breadcrumb-item active">Data Denda</li>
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
                <div class="col-md-12">
                  <table class="table table-bordered">
                    <tr>
                      <td style="width:20%">Total Denda</td>
                      <td><span class="bg-primary rounded p-2">Rp<?= number_format(esc($total_denda['total_denda']), 0, ',', '.') ?: '0' ?></span></td>
                    </tr>
                  </table>
                </div>
              </div>
              <div class="row mt-4">
                <div class="col-12">
                  <h5>Detail Denda</h5>
                  <table id="tabel-data-denda" class="table table-striped">
                    <thead>
                      <tr>
                        <th>Kode Pinjam</th>
                        <th>Tanggal Pinjam</th>
                        <th>Tanggal Pengembalian</th>
                        <th>Tanggal Kembali</th>
                        <th>Total Denda</th>
                      </tr>
                    </thead>
                    <tbody>
                      <?php foreach ($detail_denda as $denda) : ?>
                        <tr>
                          <td><?= esc($denda['kode_pinjam']) ?></td>
                          <td><?= esc($denda['tanggal_pinjam']) ?></td>
                          <td><?= esc($denda['tanggal_kembali']) ?></td>
                          <td><?= esc($denda['tanggal_balik']) ?></td>
                          <td>Rp<?= number_format(esc($denda['denda']), 0, ',', '.') ?></td>
                        </tr>
                      <?php endforeach; ?>
                    </tbody>
                  </table>
                </div>
              </div>
              <div class="d-flex justify-content-end mt-3">
                <a href="<?= base_url('anggota/dashboard') ?>" class="btn btn-danger btn-md mr-3">Kembali</a>
              </div>
            </div>
          </div>
        </div>
      </div>
  </section>

</div>
<!-- END Main content -->

<?= $this->section('scripts'); ?>
<!-- Tabel Data Denda -->
<script>
  $(document).ready(function() {
    $("#tabel-data-denda").DataTable({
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