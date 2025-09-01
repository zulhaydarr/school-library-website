<?= $this->extend('anggota/layout'); ?>
<?= $this->section('bodycontent'); ?>

<div class="content-wrapper">
  <!-- Content Header (Page header) -->
  <section class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6">
          <h1>Profil</h1>
        </div>
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item"><a href="<?= base_url("anggota/dashboard") ?>">Home</a></li>
            <li class="breadcrumb-item active">Profil</li>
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
              <form action="<?= base_url('/anggota/profil') ?>" method="POST" enctype="multipart/form-data">
                <div class="row">
                  <div class="col-sm-6">
                    <div class="form-group">
                      <label>NISM</label>
                      <input type="text" class="form-control" readonly value="<?= session()->get('nism') ?>" name="nism" placeholder="NISM">
                    </div>
                    <div class="form-group">
                      <label>Nama Pengguna</label>
                      <input type="text" class="form-control" value="<?= session()->get('fullname') ?>" name="fullname" placeholder="Nama Pengguna" required>
                    </div>
                    <div class="form-group">
                      <label>Password (opsional)</label>
                      <input type="password" class="form-control" name="password" placeholder="Isi Password Jika di Perlukan Ganti">
                    </div>
                  </div>
                  <div class="col-sm-6">
                    <div class="form-group">
                      <label>Alamat</label>
                      <textarea class="form-control" name="alamat"><?= session()->get('alamat') ?></textarea>
                    </div>
                    <div class="form-group">
                      <?php if (session()->getFlashdata('msg_error')) : ?>
                        <div id="error-message" class="alert alert-danger alert-dismissible fade show" role="alert">
                          <?= session()->getFlashdata('msg_error') ?>
                        </div>
                      <?php endif; ?>
                      <?php if (!empty(session()->get('foto_anggota'))) : ?>
                        <img id="current-img" src="<?= base_url("assets/profil/" . session()->get('foto_anggota')) ?>" class="img-responsive img-thumbnail m-4 elevation-2" width="200" alt="#">
                      <?php else : ?>
                        <span id="no-img-text" class="text-muted">Tidak ada foto profil</span>
                      <?php endif; ?>
                      <img id="preview-img" class="img-responsive img-thumbnail m-4 elevation-2" alt="Preview Foto Profil" style="display: none;" width="200">
                      <div class="mt-2 d-flex justify-content-start" style="width: 350px">
                        <label for="cover" class="btn btn-primary text-center">Pilih Foto Profil</label>
                        <input type="file" name="img" id="cover" class="form-control-file" style="display: none;" onchange="previewFile()">
                        <a href="<?= base_url('/anggota/kartu/' . session()->get('id')) ?>" class="btn btn-success ml-3">
                          <span class="fa fa-print"></span> Cetak Kartu
                        </a>
                      </div>
                    </div>
                  </div>
                </div>
                <div class="d-flex justify-content-between">
                  <a href="<?= base_url("anggota/dashboard") ?>" class="btn btn-danger btn-md">Kembali</a>
                  <button type="submit" class="btn btn-primary btn-md">Update Profil</button>
                </div>
              </form>
            </div>
          </div>
        </div>
      </div>
  </section>
</div>

<?= $this->endSection(); ?>