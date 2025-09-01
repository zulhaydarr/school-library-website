<?= $this->extend('admin/layout'); ?>
<?= $this->section('bodycontent'); ?>

<!-- Main content -->
<div class="content-wrapper">
  <!-- Content Header (Page header) -->
  <section class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6">
          <h1>Update Buku</h1>
        </div>
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item"><a href="<?= base_url('admin/dashboard') ?>">Home</a></li>
            <li class="breadcrumb-item"><a href="<?= base_url('admin/data/buku/') ?>">Data Buku</a></li>
            <li class="breadcrumb-item active">Update Buku</li>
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
              <form action="<?= base_url('admin/data/buku/update/' . esc($buku['id_buku'])) ?>" method="post" enctype="multipart/form-data">
                <div class="row">
                  <div class="col-md-4 text-center mb-4 mb-md-0">
                    <?php if (!empty($buku['cover']) && $buku['cover'] !== "0") : ?>
                      <img id="current-img" src="<?= base_url('assets/cover_buku/' . esc($buku['cover'])) ?>" style="width:230px;height:340px;" class="img-responsive img-thumbnail img-fluid elevation-3">
                    <?php else : ?>
                      <img id="no-img-text" src="<?= base_url('assets/cover_buku/no-cover.png') ?>" style="width:230px;height:340px;" class="img-responsive img-thumbnail img-fluid elevation-3">
                    <?php endif; ?>
                    <img id="preview-img" class="img-responsive img-thumbnail img-fluid elevation-3 ml-5" alt="Preview Foto Profil" style="display: none; width:230px;height:340px;">
                    <div class="mt-4">
                      <label for="cover" class="btn btn-primary btn-block">Pilih File Cover</label>
                      <input type="file" name="cover" id="cover" class="form-control-file" style="display: none;" onchange="previewFile()">
                    </div>
                  </div>
                  <div class="col-md-8">
                    <table class="table table-striped table-bordered">
                      <tr>
                        <td style="width:20%">Kode Buku</td>
                        <td><input type="text" readonly value="<?= esc($buku['kode_buku']) ?>" class="form-control"></td>
                      </tr>
                      <tr>
                        <td style="width:20%">ISBN</td>
                        <td><input type="text" name="isbn" class="form-control" value="<?= esc($buku['isbn']) ?>"></td>
                      </tr>
                      <tr>
                        <td>Judul Buku</td>
                        <td><input type="text" name="judul" class="form-control" value="<?= esc($buku['judul']) ?>"></td>
                      </tr>
                      <tr>
                        <td>Kategori</td>
                        <td>
                          <select class="form-control" id="kategori" name="kategori" required>
                            <?php foreach ($kategori as $k) : ?>
                              <option value="<?= esc($k['id_kategori']) ?>" <?= ($k['id_kategori'] == $buku['id_kategori']) ? 'selected' : '' ?>>
                                <?= esc($k['nama_kategori']) ?>
                              </option>
                            <?php endforeach; ?>
                          </select>
                        </td>
                      </tr>
                      <tr>
                        <td>Penerbit</td>
                        <td>
                          <select class="form-control" id="penerbit" name="penerbit" required>
                            <?php foreach ($penerbit as $p) : ?>
                              <option value="<?= esc($p['id_penerbit']) ?>" <?= ($p['id_penerbit'] == $buku['id_penerbit']) ? 'selected' : '' ?>>
                                <?= esc($p['nama_penerbit']) ?>
                              </option>
                            <?php endforeach; ?>
                          </select>
                        </td>
                      </tr>
                      <tr>
                        <td>Pengarang</td>
                        <td><input type="text" name="pengarang" class="form-control" value="<?= esc($buku['pengarang']) ?>"></td>
                      </tr>
                      <tr>
                        <td>Tahun Terbit</td>
                        <td><input type="text" name="tahun_terbit" class="form-control" value="<?= esc($buku['tahun_terbit']) ?>"></td>
                      </tr>
                      <tr>
                        <td>Stok</td>
                        <td><input type="number" name="stok" class="form-control" value="<?= esc($buku['stok']) ?>"></td>
                      </tr>
                    </table>
                  </div>
                </div>
                <div class="d-flex justify-content-end mt-3">
                  <a href="<?= base_url('admin/data/buku') ?>" class="btn btn-danger btn-md mr-3">Kembali</a>
                  <button type="submit" class="btn btn-primary btn-md">Update Buku</button>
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
      theme: 'bootstrap4'
    });
    $('#penerbit').select2({
      theme: 'bootstrap4'
    });
  });
</script>
<?= $this->endSection(); ?>
<?= $this->endSection(); ?>