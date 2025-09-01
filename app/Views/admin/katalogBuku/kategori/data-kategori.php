<?= $this->extend('admin/layout'); ?>
<?= $this->section('bodycontent'); ?>

<div class="content-wrapper">
  <!-- Content Header (Page header) -->
  <section class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6">
          <h1>Data Kategori</h1>
        </div>
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item"><a href="<?= base_url('admin/dashboard') ?>">Home</a></li>
            <li class="breadcrumb-item active">Data Kategori</li>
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
                <button type="button" class="btn btn-primary mb-3 text-uppercase btn" data-toggle="modal" data-target="#modalTambah"><i class="fa fa-edit"></i> Tambah</button>
              </div>
              <table id="tabel-data-kategori-buku" class="table table-striped">
                <thead>
                  <tr>
                    <th>Kode Kategori</th>
                    <th>Nama Kategori</th>
                    <th>Singkatan</th>
                    <th>Opsi</th>
                  </tr>
                </thead>
                <tbody>
                  <?php if (!empty($kategori) && is_array($kategori)) : ?>
                    <?php foreach ($kategori as $item) : ?>
                      <tr>
                        <td><?= esc($item['kode_kategori']) ?></td>
                        <td><?= esc($item['nama_kategori']) ?></td>
                        <td>
                          <div class="bg-success rounded p-1" style="width: fit-content;">
                            <?= esc($item['singkatan']) ?>
                          </div>
                        </td>
                        <td>
                          <button class="btn btn-warning btn-sm btnEditKategori" data-toggle="modal" data-target="#modalEdit"
                            data-id="<?= esc($item['id_kategori']) ?>"
                            data-kode="<?= esc($item['kode_kategori']) ?>"
                            data-nama="<?= esc($item['nama_kategori']) ?>"
                            data-singkatan="<?= esc($item['singkatan']) ?>">
                            <i class="fa fa-pen text-white"></i>
                          </button>

                          <button class="btn btn-danger btn-sm btnDeleteData" data-toggle="modal" data-target="#modalDelete" data-id="<?= esc($item['id_kategori']) ?>">
                            <i class="fa fa-trash"></i>
                          </button>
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

<!-- Modal Tambah -->
<div class="modal fade" id="modalTambah" tabindex="-1" role="dialog" aria-labelledby="modalTambahLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <form action="<?= base_url('admin/data/buku/kategori/tambah') ?>" method="post">
        <div class="modal-header">
          <h5 class="modal-title" id="modalTambahLabel">Tambah Kategori</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
          <div class="form-group">
            <label for="kode_kategori">Kode Kategori</label>
            <input type="text" class="form-control" value="<?= esc($kode_kategori) ?>" id="kode_kategori" name="kode_kategori" readonly>
          </div>
          <div class="form-group">
            <label for="nama_kategori">Nama Kategori</label>
            <input type="text" class="form-control" id="nama_kategori" name="nama_kategori" required>
          </div>
          <div class="form-group">
            <label for="singkatan">Singkatan</label>
            <input type="text" class="form-control" id="singkatan" name="singkatan" required>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-primary">Simpan</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Modal Edit -->
<div class="modal fade" id="modalEdit" tabindex="-1" role="dialog" aria-labelledby="modalEditLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <form id="formUpdate" action="" method="post">
        <div class="modal-header">
          <h5 class="modal-title" id="modalEditLabel">Edit Kategori</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
          <input type="hidden" id="id_kategori" name="id">
          <div class="form-group">
            <label for="edit_kode_kategori">Kode Kategori</label>
            <input type="text" class="form-control" value="<?= esc($item['kode_kategori']) ?>" id="edit_kode_kategori" readonly>
          </div>
          <div class="form-group">
            <label for="edit_nama_kategori">Nama Kategori</label>
            <input type="text" class="form-control" id="edit_nama_kategori" name="nama_kategori" required>
          </div>
          <div class="form-group">
            <label for="edit_singkatan">Singkatan</label>
            <input type="text" class="form-control" id="edit_singkatan" name="singkatan" required>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-primary">Update</button>
        </div>
      </form>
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
          <p>Anda yakin ingin menghapus data kategori ini?</p>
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
<!-- Tabel Data Kategori Buku -->
<script>
  $(document).ready(function() {
    $("#tabel-data-kategori-buku").DataTable({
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
  $(document).ready(function() {
    $('.btnEditKategori').on('click', function() {
      var id = $(this).data('id');
      var nama = $(this).data('nama');
      var singkatan = $(this).data('singkatan');

      $('#id_kategori').val(id);
      $('#edit_nama_kategori').val(nama);
      $('#edit_singkatan').val(singkatan);

      $('#formUpdate').attr('action', '<?= base_url('admin/data/buku/kategori/update') ?>/' + id);
    });
  });
</script>
<script>
  $('.btnDeleteData').on('click', function() {
    var id = $(this).data('id');

    $('#formDelete').attr('action', '<?= base_url('/admin/data/buku/kategori/delete') ?>/' + id);
  });
</script>
<?= $this->endSection(); ?>

<?= $this->endSection(); ?>