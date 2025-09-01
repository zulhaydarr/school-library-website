<?= $this->extend('admin/layout'); ?>
<?= $this->section('bodycontent'); ?>

<div class="content-wrapper">
  <!-- Content Header (Page header) -->
  <section class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6">
          <h1>Data Admin</h1>
        </div>
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item"><a href="<?= base_url('admin/dashboard') ?>">Home</a></li>
            <li class="breadcrumb-item active">Data Admin</li>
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
                <button type="button" class="text-uppercase btn btn-default mb-3 bg-primary"><a href="<?= base_url('/admin/data/admin/tambah') ?>"> <i class="fa fa-edit"></i> Tambah</a></button>
              </div>
              <table id="tabel-data-admin" class="table table-striped">
                <thead>
                  <tr>
                    <th>Foto Profil</th>
                    <th>User Name</th>
                    <th>Full Name</th>
                    <th>Alamat</th>
                    <th>Join Date</th>
                    <th>Terakhir Login</th>
                    <th>Opsi</th>
                  </tr>
                </thead>
                <tbody>
                  <?php if (!empty($admin) && is_array($admin)) : ?>
                    <?php foreach ($admin as $row) : ?>
                      <tr>
                        <td><img src="<?= base_url('assets/profil/' . esc($row['foto_admin'])) ?>" alt="Profile Image" class="img-thumbnail elevation-2" width="150"></td>
                        <td><?= esc($row['username']) ?></td>
                        <td><?= esc($row['fullname']) ?></td>
                        <td><?= esc($row['alamat']) ?></td>
                        <td><?= date('d-m-Y', strtotime($row['tanggal_gabung'])) ?></td>
                        <td><?= date('d-m-Y H:i:s', strtotime($row['terakhir_login'])) ?></td>
                        <td>
                          <a href="<?= base_url('/admin/data/admin/update/' . $row['id_admin']) ?>" class="btn btn-warning btn-sm">
                            <i class="fa fa-pen text-white"></i>
                          </a>
                          <?php if ($row['id_admin'] != 1) : ?>
                            <button class="btn btn-danger btn-sm btnDeleteData" id="delete-admin" data-id="<?= $row['id_admin'] ?>" data-toggle="modal" data-target="#modalDelete">
                              <i class="fa fa-trash"></i>
                            </button>
                          <?php endif; ?>
                        </td>
                      </tr>
                    <?php endforeach; ?>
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

<!-- Modal Hapus -->
<div class="modal fade" id="modalDelete" tabindex="-1" role="dialog" aria-labelledby="modalDeleteLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <form id="formEdit" action="" method="get">
        <div class="modal-header">
          <h5 class="modal-title" id="modalDeleteLabel">Konfirmasi Penghapusan</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
          <p>Anda yakin ingin menghapus data admin ini?</p>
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
<script>
  $(document).ready(function() {
    $("#tabel-data-admin").DataTable({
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
    });
  })
</script>
<script>
  $('.btnDeleteData').on('click', function() {
    var id = $(this).data('id');

    $('#formEdit').attr('action', '<?= base_url('/admin/data/admin/delete') ?>/' + id);
  });
</script>
<?= $this->endSection(); ?>

<?= $this->endSection(); ?>