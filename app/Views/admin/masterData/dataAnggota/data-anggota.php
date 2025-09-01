<?= $this->extend('admin/layout'); ?>
<?= $this->section('bodycontent'); ?>

<div class="content-wrapper">
  <!-- Content Header (Page header) -->
  <section class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6">
          <h1>Data Anggota</h1>
        </div>
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item"><a href="<?= base_url('admin/dashboard') ?>">Home</a></li>
            <li class="breadcrumb-item active">Data Anggota</li>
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
              <div class="d-flex justify-content-end">
                <button type="button" class="text-uppercase btn btn-default mb-3 bg-primary" data-toggle="modal" data-target="#modalTambah"><i class="fa fa-edit"></i> Tambah</button>
              </div>
              <table id="tabel-data-anggota" class="table table-striped">
                <thead>
                  <tr>
                    <th>No</th>
                    <th>NISM</th>
                    <th>Kode Anggota</th>
                    <th>Nama Lengkap</th>
                    <th>Kelas</th>
                    <th>Alamat</th>
                    <th>Terakhir Login</th>
                    <th>Opsi</th>
                  </tr>
                </thead>
                <tbody>
                  <?php if (!empty($anggota) && is_array($anggota)) : ?>
                    <?php
                    $no = 1;
                    foreach ($anggota as $row) : ?>
                      <tr>
                        <td><?= $no ?></td>
                        <td><?= esc($row['nism']) ?></td>
                        <td><?= esc($row['kode_anggota']) ?></td>
                        <td><?= esc($row['fullname']) ?></td>
                        <td><?= esc($row['kelas']) ?></td>
                        <td><?= esc($row['alamat']) ?></td>
                        <td><?= date('d-m-Y H:i:s', strtotime($row['terakhir_login'])) ?></td>
                        <td>
                          <!-- <a href="<?= base_url('/admin/data/anggota/update/' . $row['id_anggota']) ?>" class="btn btn-warning btn-sm">
                            <i class="fa fa-pen text-white"></i>
                          </a> -->
                          <button class="btn btn-warning btn-sm btnUpdateAnggota" data-toggle="modal" data-target="#modalEdit"
                            data-id="<?= esc($row['id_anggota']) ?>"
                            data-kodeanggota="<?= esc($row['kode_anggota']) ?>"
                            data-nism="<?= esc($row['nism']) ?>"
                            data-kelas="<?= esc($row['kelas']) ?>"
                            data-fullname="<?= esc($row['fullname']) ?>"
                            data-alamat="<?= esc($row['alamat']) ?>"
                            data-foto="<?= base_url('assets/profil/' . esc($row['foto_anggota'])) ?>">
                            <i class="fa fa-pen text-white"></i>
                          </button>
                          <button class="btn btn-danger btn-sm btnDeleteAnggota" data-toggle="modal" data-target="#modalDelete" data-id="<?= $row['id_anggota'] ?>">
                            <i class="fa fa-trash"></i>
                          </button>
                          <a href="<?= base_url('/admin/data/anggota/kartu/' . $row['id_anggota']) ?>" class="btn btn-success btn-sm">
                            <i class="fa fa-print"></i>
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

<!-- Modal Tambah -->
<div class="modal fade" id="modalTambah" tabindex="-1" aria-labelledby="modalTambahLabel" aria-hidden="true">
  <div class="modal-dialog modal-md">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="modalTambahLabel">Tambah Anggota</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <form action="<?= base_url('/admin/data/anggota/tambah') ?>" method="POST" enctype="multipart/form-data">
          <div class="row">
            <!-- Form Fields -->
            <div class="col-sm-12">
              <div class="form-group">
                <label>Kode Anggota</label>
                <input type="text" class="form-control" value="<?= esc($kode_anggota) ?>" readonly>
              </div>
              <div class="form-group">
                <label>NISM</label>
                <input type="number" class="form-control" name="nism" id="nism" placeholder="NISM" required>
              </div>
              <div class="form-group">
                <label>Fullname</label>
                <input type="text" class="form-control" name="fullname" placeholder="Fullname" required>
              </div>
              <div class="form-group">
                <label>Password</label>
                <input type="password" class="form-control" name="password" placeholder="Password" required>
              </div>
              <div class="form-group">
                <label>Alamat</label>
                <textarea class="form-control" name="alamat" placeholder="Alamat" required></textarea>
              </div>
              <div class="form-group">
                <label>Kelas</label>
                <select class="form-control" id="kelas" name="kelas" required>
                  <option value="">Pilih Kelas</option>
                  <option value="7A">7A</option>
                  <option value="7B">7B</option>
                  <option value="8">8</option>
                  <option value="9A">9A</option>
                  <option value="9B">9B</option>
                </select>
              </div>
            </div>

            <!-- Foto Profil -->
            <div class="col-sm-12 text-center">
              <div class="form-group">
                <label>Foto Profil</label>
                <br />
                <div class="d-flex justify-content-center">
                  <img id="preview-img" class="img-thumbnail mt-2 mb-2 elevation-3" alt="Preview Foto Profil" style="display: none; width: 150px;">
                </div>
              </div>
              <div>
                <label for="cover" class="btn btn-primary btn-block text-center">Pilih Foto Profil</label>
                <input type="file" name="img" id="cover" class="form-control-file" style="display: block;" onchange="previewFile()">
              </div>
            </div>
          </div>
          <div class="d-flex justify-content-end mt-3">
            <button type="button" class="btn btn-danger mr-1" data-dismiss="modal">Batal</button>
            <button type="submit" class="btn btn-primary">Tambah Anggota</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>

<!-- Modal Edit -->
<div class="modal fade" id="modalEdit" tabindex="-1" aria-labelledby="modalEditLabel" aria-hidden="true">
  <div class="modal-dialog modal-md">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="modalEditLabel">Update Anggota</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <form id="formUpdate" action="" method="POST" enctype="multipart/form-data">
          <div class="row">
            <input type="hidden" id="update-id" name="id_anggota">
            <!-- Form Fields -->
            <div class="col-sm-12">
              <div class="form-group">
                <label>Kode Anggota</label>
                <input type="text" class="form-control" name="kode_anggota" id="update-kode-anggota" readonly>
              </div>
              <div class="form-group">
                <label>NISM</label>
                <input type="number" class="form-control" name="nism" id="update-nism" placeholder="NISM" readonly>
              </div>
              <div class="form-group">
                <label>Fullname</label>
                <input type="text" class="form-control" name="fullname" id="update-fullname" placeholder="Fullname" required>
              </div>
              <div class="form-group">
                <label>Password</label>
                <input type="password" class="form-control" name="password" placeholder="Password">
              </div>
              <div class="form-group">
                <label>Alamat</label>
                <textarea class="form-control" name="alamat" id="update-alamat" placeholder="Alamat"></textarea>
              </div>
              <div class="form-group">
                <label>Kelas</label>
                <select class="form-control" id="update-kelas" name="kelas" required>
                  <option value="7A">7A</option>
                  <option value="7B">7B</option>
                  <option value="8">8</option>
                  <option value="9A">9A</option>
                  <option value="9B">9B</option>
                </select>
              </div>
            </div>

            <!-- Foto Profil -->
            <div class="col-sm-12">
              <div class="form-group text-center">
                <label>Foto Profil</label>
                <br />
                <img id="current-img" class="img-thumbnail elevation-2" style="width: 150px;" alt="Preview Foto Profil">
              </div>
              <div class="mt-2 text-center">
                <label for="cover1" class="btn btn-primary btn-block text-center">Pilih Foto Profil</label>
                <input type="file" name="current-img" id="cover1" class="form-control-file" style="display: none;" onchange="previewFile()">
              </div>
            </div>
          </div>
          <div class="d-flex justify-content-end mt-3">
            <button type="button" class="btn btn-danger btn-md mr-3" data-dismiss="modal">Batal</button>
            <button type="submit" class="btn btn-primary btn-md">Update Anggota</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>


<!-- Modal Hapus -->
<div class="modal fade" id="modalDelete" tabindex="-1" role="dialog" aria-labelledby="modalDeleteLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <form id="formDelete" action="" method="get">
        <div class="modal-header">
          <h5 class="modal-title" id="modalDeleteLabel">Konfirmasi Penghapusan</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
          <p>Anda yakin ingin menghapus data anggota ini?</p>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-primary">Hapus</button>
        </div>
      </form>
    </div>
  </div>
</div>

<?= $this->section('scripts'); ?>
<!-- Tabel Data Anggota -->
<script>
  $(document).ready(function() {
    $("#tabel-data-anggota").DataTable({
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

<script>
  $('.btnUpdateAnggota').on('click', function() {
    var id = $(this).data('id');
    var nism = $(this).data('nism');
    var kode_anggota = $(this).data('kodeanggota');
    var fullname = $(this).data('fullname');
    var kelas = $(this).data('kelas');
    var alamat = $(this).data('alamat');
    var foto = $(this).data('foto');

    $('#update-id').val(id);
    $('#update-nism').val(nism);
    $('#update-kode-anggota').val(kode_anggota);
    $('#update-fullname').val(fullname);
    $('#update-kelas').val(kelas);
    $('#update-alamat').val(alamat);
    $('#current-img').attr('src', foto);

    $('#formUpdate').attr('action', '<?= base_url('/admin/data/anggota/update/') ?>/' + id);
  });
  $('.btnDeleteAnggota').on('click', function() {
    var id = $(this).data('id');

    $('#formDelete').attr('action', '<?= base_url('/admin/data/anggota/delete') ?>/' + id);
  });
</script>
<?= $this->endSection(); ?>
<?= $this->endSection(); ?>