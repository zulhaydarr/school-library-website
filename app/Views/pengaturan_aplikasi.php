<?= $this->extend('admin/layout'); ?>
<?= $this->section('bodycontent'); ?>

<!-- Main content -->
<div class="content-wrapper">

  <!-- Content Header (Page header) -->
  <div class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6">
          <h1 class="m-0">Pengaturan Aplikasi</h1>
        </div>
      </div>
    </div>
  </div>

  <!-- Main content -->
  <section class="content">
    <div class="container-fluid">
      <div class="row">
        <div class="col-md-6">
          <div class="card">
            <div class="card-header">
              <h3 class="card-title">Identitas Aplikasi</h3>
            </div>
            <div class="card-body">
              <form action="<?= base_url('admin/pengaturan/updateIdentitas') ?>" method="post">
                <div class="form-group">
                  <label for="nama_app">Nama Aplikasi</label>
                  <input type="text" id="nama_app" name="nama_app" class="form-control" value="<?= $identitas['nama_app'] ?>">
                </div>
                <div class="form-group">
                  <label for="alamat_app">Alamat</label>
                  <textarea id="alamat_app" name="alamat_app" class="form-control"><?= $identitas['alamat_app'] ?></textarea>
                </div>
                <div class="form-group">
                  <label for="email_app">Email</label>
                  <input type="email" id="email_app" name="email_app" class="form-control" value="<?= $identitas['email_app'] ?>">
                </div>
                <div class="form-group">
                  <label for="nomor_hp">No. Telepon</label>
                  <input type="text" id="nomor_hp" name="nomor_hp" class="form-control" value="<?= $identitas['nomor_hp'] ?>">
                </div>
                <button type="submit" class="btn btn-primary">Simpan</button>
              </form>
            </div>
          </div>
        </div>

        <!-- Aturan Perpustakaan -->
        <div class="col-md-6">
          <div class="card">
            <div class="card-header">
              <h3 class="card-title">Aturan Perpustakaan</h3>
            </div>
            <div class="card-body">
              <form action="<?= base_url('admin/pengaturan/updateAturanPerpustakaan') ?>" method="post">
                <div class="form-group">
                  <label for="waktu_peminjaman">Estimasi Waktu Peminjaman (<?= $aturan_perpustakaan['waktu_peminjaman'] ?> hari)</label>
                  <input type="number" id="waktu_peminjaman" name="waktu_peminjaman" class="form-control" value="<?= $aturan_perpustakaan['waktu_peminjaman'] ?>">
                </div>
                <div class="form-group">
                  <label for="maksimal_peminjaman">Maksimum Buku yang Bisa Dipinjam (<?= $aturan_perpustakaan['maksimal_peminjaman'] ?> Buku)</label>
                  <input type="number" id="maksimal_peminjaman" name="maksimal_peminjaman" class="form-control" value="<?= $aturan_perpustakaan['maksimal_peminjaman'] ?>">
                </div>
                <div class="form-group">
                  <label for="denda_peminjaman">Besaran Denda per Hari (Rp<?= $aturan_perpustakaan['denda_peminjaman'] ?>)</label>
                  <input type="number" id="denda_peminjaman" name="denda_peminjaman" class="form-control" value="<?= $aturan_perpustakaan['denda_peminjaman'] ?>">
                </div>
                <button type="submit" class="btn btn-primary">Simpan</button>
              </form>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

</div>
<!-- END Main content -->

<?= $this->endSection(); ?>