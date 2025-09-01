<?= $this->extend('admin/layout'); ?>
<?= $this->section('bodycontent'); ?>

<!-- Main content -->
<div class="content-wrapper">
  <!-- Content Header (Page header) -->
  <section class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6">
          <h1>Update Anggota</h1>
        </div>
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item"><a href="<?= base_url('admin/dashboard') ?>">Home</a></li>
            <li class="breadcrumb-item"><a href="<?= base_url('admin/data/anggota/') ?>">Data Anggota</a></li>
            <li class="breadcrumb-item active">Update Anggota</li>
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
              <form action="<?= base_url('/admin/data/anggota/update/'  . esc($anggota['id_anggota'])) ?>" method="POST" enctype="multipart/form-data">
                <div class="row">
                  <div class="col-sm-6">
                    <div class="form-group">
                      <label>Kode Anggota</label>
                      <input type="text" class="form-control" value="<?= esc($anggota['kode_anggota']) ?>" readonly>
                    </div>
                    <div class="form-group">
                      <label>NISM</label>
                      <input type="number" class="form-control" name="nism" id="nism" value="<?= esc($anggota['nism']) ?>" placeholder="NISM" required>
                    </div>
                    <div class="form-group">
                      <label>Fullname</label>
                      <input type="text" class="form-control" name="fullname" value="<?= esc($anggota['fullname']) ?>" placeholder="Fullname" required>
                    </div>
                    <div class="form-group">
                      <label>Password</label>
                      <input type="password" class="form-control" name="password" value="" placeholder="Password">
                    </div>
                    <div class="form-group">
                      <label>Alamat</label>
                      <textarea class="form-control" name="alamat" placeholder="Alamat"><?= esc($anggota['alamat']) ?></textarea>
                    </div>
                    <div class="form-group">
                      <label>Kelas</label>
                      <select class="form-control" id="kelas" name="kelas" required>
                        <option value="<?= esc($anggota['kelas']) ?>"><?= esc($anggota['kelas']) ?></option>
                        <?php
                        $listKelas = ['7', '8A', '8B', '9A', '9B'];
                        $currentClass = $anggota['kelas'];
                        foreach ($listKelas as $kls) :
                          if ($kls !== $currentClass) : ?>
                            <option value="<?= esc($kls) ?>">
                              <?= esc($kls) ?>
                            </option>
                        <?php
                          endif;
                        endforeach;
                        ?>
                      </select>
                    </div>
                  </div>
                  <div class="col-sm-6">
                    <div class="form-group">
                      <label class="ml-5">Foto Profil</label>
                      <br />
                      <?php if (!empty($anggota['foto_anggota'])) : ?>
                        <img id="current-img" src="<?= base_url('assets/profil/' . $anggota['foto_anggota']) ?>" style="width: 150px;" class="img-responsive img-thumbnail ml-3 mt-2 mb-2 elevation-2" alt="Foto Profil">
                      <?php else : ?>
                        <p id="no-img-text" class="ml-5">Tidak Tersedia</p>
                      <?php endif; ?>
                      <img id="preview-img" class="img-responsive img-thumbnail m-4 elevation-2" alt="Preview Foto Profil" style="display: none; width: 150px;">
                    </div>
                    <div class="mt-2" style="width: 150px;">
                      <label for="cover" class="btn btn-primary btn-block text-center ml-3">Pilih Foto Profil</label>
                      <input type="file" name="img" id="cover" class="form-control-file" style="display: none;" onchange="previewFile()">
                    </div>
                  </div>
                </div>
                <div class="d-flex justify-content-end mt-3">
                  <a href="<?= base_url('admin/data/anggota') ?>" class="btn btn-danger btn-md mr-3">Kembali</a>
                  <button type="submit" class="btn btn-primary btn-md">Update Anggota</button>
                </div>
              </form>
            </div>
          </div>
        </div>
      </div>
  </section>
</div>
<!-- END Main content -->

<?= $this->endSection(); ?>