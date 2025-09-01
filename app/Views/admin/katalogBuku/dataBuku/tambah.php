<?= $this->extend('admin/layout'); ?>
<?= $this->section('bodycontent'); ?>

<!-- Main content -->
<div class="content-wrapper">
  <!-- Content Header (Page header) -->
  <section class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6">
          <h1>Tambah Buku</h1>
        </div>
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item"><a href="<?= base_url('admin/dashboard') ?>">Home</a></li>
            <li class="breadcrumb-item"><a href="<?= base_url('admin/data/buku/') ?>">Data Buku</a></li>
            <li class="breadcrumb-item active">Tambah Buku</li>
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
              <form action="<?= base_url('admin/data/buku/tambah') ?>" method="POST" enctype="multipart/form-data">
                <div class="row">
                  <div class="col-md-4 text-center mb-4 mb-md-0">
                    <?php if (session()->getFlashdata('msg_error')) : ?>
                      <div id="error-message" class="alert alert-danger alert-dismissible fade show" role="alert">
                        <?= session()->getFlashdata('msg_error') ?>
                      </div>
                    <?php endif; ?>
                    <?php if (!empty($buku['cover']) && $buku['cover'] !== "0") : ?>
                      <img id="current-img" src="<?= base_url('assets/cover_buku/' . esc($buku['cover'])) ?>" style="width:230px;height:340px;" class="img-responsive img-thumbnail img-fluid elevation-3">
                    <?php else : ?>
                      <div class="text-center mt-5">
                        <h1 id="no-img-text">Tidak Ada Cover Buku</h1>
                      </div>
                    <?php endif; ?>
                    <img id="preview-img" class="img-responsive img-thumbnail ml-5 mb-4 elevation-2" alt="Preview Foto Profil" style="display: none; width:230px;height:340px;">
                    <div class="mt-2">
                      <label for="cover" class="btn btn-primary btn-block">Pilih File Cover</label>
                      <input type="file" name="img" id="cover" class="form-control-file" style="display: none;" onchange="previewFile()">
                    </div>
                  </div>
                  <div class="col-md-8">
                    <table class="table table-striped table-bordered">
                      <tr>
                        <td style="width:20%">Kode Buku</td>
                        <td><input type="text" readonly value="<?= esc($kode_buku) ?>" class="form-control"></td>
                      </tr>
                      <tr>
                        <td style="width:20%">ISBN</td>
                        <td><input type="text" name="isbn" class="form-control"></td>
                      </tr>
                      <tr>
                        <td>Judul Buku</td>
                        <td><input type="text" name="judul" class="form-control"></td>
                      </tr>
                      <tr>
                        <td>Kategori</td>
                        <td>
                          <select class="form-control" id="kategori" name="kategori" required>
                            <option value="">Pilih Kategori</option>
                            <?php foreach ($kategori as $k) : ?>
                              <option value="<?= esc($k['id_kategori']) ?>"><?= esc($k['nama_kategori']) ?></option>
                            <?php endforeach; ?>
                          </select>
                        </td>
                      </tr>
                      <td>Penerbit</td>
                      <td><select class="form-control" id="penerbit" name="penerbit" required>
                          <option value="">Pilih Penerbit</option>
                          <?php foreach ($penerbit as $p) : ?>
                            <option value="<?= esc($p['id_penerbit']) ?>"><?= esc($p['nama_penerbit']) ?></option>
                          <?php endforeach; ?>
                        </select>
                      </td>
                      </tr>
                      <tr>
                        <td>Pengarang</td>
                        <td><input type="text" name="pengarang" class="form-control"></td>
                      </tr>
                      <tr>
                        <td>Tahun Terbit</td>
                        <td><input type="text" name="tahun_terbit" class="form-control"></td>
                      </tr>
                      <tr>
                        <td>Jumlah Buku</td>
                        <td><input type="number" name="stok" class="form-control"></td>
                      </tr>
                    </table>
                  </div>
                </div>
                <div class="d-flex justify-content-end mt-3">
                  <a href="<?= base_url('admin/data/buku') ?>" class="btn btn-danger btn-md mr-3">Kembali</a>
                  <button type="submit" class="btn btn-primary btn-md">Tambah Buku</button>
                </div>
              </form>
            </div>
          </div>
        </div>
      </div>
  </section>
</div>
<!-- END Main content -->
<?= $this->section('scripts'); ?>
<script>
  $(document).ready(function() {
    $('#kategori').select2({
      placeholder: "Pilih Kategori",
      theme: 'bootstrap4'
    });
    $('#penerbit').select2({
      placeholder: "Pilih Penerbit",
      theme: 'bootstrap4'
    });
  });
</script>
<?= $this->endSection(); ?>
<?= $this->endSection(); ?>