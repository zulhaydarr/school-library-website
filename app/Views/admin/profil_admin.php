<?= $this->extend('admin/layout'); ?>
<?= $this->section('bodycontent'); ?>

<div class="content-wrapper">
  <!-- Content Header (Page header) -->
  <section class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6">
          <h1>Profil Admin</h1>
        </div>
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item"><a href="<?= base_url('admin/dashboard') ?>">Home</a></li>
            <li class="breadcrumb-item active">Profil Admin</li>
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
              <form action="<?= base_url('/admin/profil') ?>" method="post" enctype="multipart/form-data">
                <div class="row">
                  <div class="col-sm-6">
                    <input type="hidden" name="id" value="<?= session()->get('id') ?>">
                    <div class="form-group">
                      <label>Username</label>
                      <input type="text" class="form-control" name="username" placeholder="Username" value="<?= session()->get('username') ?>">
                    </div>
                    <div class="form-group">
                      <label>Fullname</label>
                      <input type="text" class="form-control" name="fullname" placeholder="Fullname" value="<?= session()->get('fullname') ?>">
                    </div>
                    <div class="form-group">
                      <label>Password</label>
                      <input type="password" class="form-control" name="password" placeholder="Password">
                    </div>
                    <div class="form-group">
                      <label>Alamat</label>
                      <textarea class="form-control" name="alamat" placeholder=""><?= session()->get('alamat') ?></textarea>
                    </div>
                  </div>
                  <div class="col-sm-6">
                    <div class="form-group">
                      <?php if (session()->getFlashdata('msg_error')) : ?>
                        <div id="error-message" class="alert alert-danger alert-dismissible fade show" role="alert">
                          <?= session()->getFlashdata('msg_error') ?>
                        </div>
                      <?php endif; ?>
                      <?php if (!empty(session()->get('foto_admin'))) : ?>
                        <img id="current-img" src="<?= base_url('assets/profil/' . session()->get('foto_admin')) ?>" class="img-responsive img-thumbnail m-4 elevation-2" style="width: 200px;" alt="#">
                      <?php else : ?>
                        <span id="no-img-text" class="text-muted">Tidak ada foto profil</span>
                      <?php endif; ?>
                      <img id="preview-img" class="img-responsive img-thumbnail m-4 elevation-2" alt="Preview Foto Profil" style="display: none; width: 200px;">
                      <div class="mt-2" style="width: 200px;">
                        <label for="cover" class="btn btn-primary btn-block text-center ml-5">Pilih Foto Profil</label>
                        <input type="file" name="img" id="cover" class="form-control-file" style="display: none;" onchange="previewFile()">
                      </div>
                    </div>
                  </div>
                </div>
                <div class="d-flex justify-content-end">
                  <a href="<?= base_url('admin/dashboard') ?>" class="btn btn-danger btn-md mr-3">Kembali</a>
                  <button type="submit" class="btn btn-primary btn-md">Update Profil</button>
                </div>
              </form>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
</div>

<?= $this->endSection(); ?>