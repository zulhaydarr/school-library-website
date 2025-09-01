<?= $this->extend('admin/layout'); ?>
<?= $this->section('bodycontent'); ?>

<div class="content-wrapper">
  <!-- Content Header (Page header) -->
  <section class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6">
          <h1>Update Admin</h1>
        </div>
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item"><a href="<?= base_url('admin/dashboard') ?>">Home</a></li>
            <li class="breadcrumb-item"><a href="<?= base_url('admin/data/admin') ?>">Data Admin</a></li>
            <li class="breadcrumb-item active">Update Admin</li>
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
              <form action="<?= base_url('/admin/data/admin/update/' . esc($admin['id_admin'])) ?>" method="post" enctype="multipart/form-data">
                <div class="row">
                  <div class="col-sm-6">
                    <div class="form-group">
                      <label>Username</label>
                      <input type="text" class="form-control" name="username" placeholder="Username" value="<?= esc($admin['username']) ?>">
                    </div>
                    <div class="form-group">
                      <label>Fullname</label>
                      <input type="text" class="form-control" name="fullname" placeholder="Fullname" value="<?= esc($admin['fullname']) ?>">
                    </div>
                    <div class="form-group">
                      <label>Password</label>
                      <input type="password" class="form-control" name="password" placeholder="Password">
                    </div>
                    <div class="form-group">
                      <label>Alamat</label>
                      <textarea class="form-control" name="alamat" placeholder="<?= $admin['alamat'] ?>"><?= $admin['alamat'] ?></textarea>
                    </div>
                  </div>
                  <div class="col-sm-6">
                    <div class="form-group">
                      <label class="ml-5">Foto Profil</label>
                      <br />
                      <?php if (!empty($admin['foto_admin'])) : ?>
                        <img id="current-img" src="<?= base_url('assets/profil/' . $admin['foto_admin']) ?>" style="width: 150px;" class="img-responsive img-thumbnail m-4 elevation-2" alt="Foto Profil">
                      <?php else : ?>
                        <p id="no-img-text" class="ml-5">Tidak Tersedia</p>
                      <?php endif; ?>
                      <img id="preview-img" class="img-responsive img-thumbnail m-3 elevation-2" alt="Preview Foto Profil" style="display: none; width: 150px;">
                    </div>
                    <div class="mt-2" style="width: 150px;">
                      <label for="cover" class="btn btn-primary btn-block text-center ml-4">Pilih Foto Profil</label>
                      <input type="file" name="img" id="cover" class="form-control-file" style="display: none;" onchange="previewFile()">
                    </div>
                  </div>
                </div>
                <div class="d-flex justify-content-end">
                  <a href="<?= base_url('/admin/data/admin') ?>" class="btn btn-danger btn-md mr-3">Kembali</a>
                  <button type="submit" class="btn btn-primary btn-md">Update Admin</button>
                </div>
              </form>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
</div>

<?= $this->endSection() ?>