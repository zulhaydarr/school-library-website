<?= $this->extend('admin/layout'); ?>
<?= $this->section('bodycontent'); ?>

<div class="content-wrapper">
  <!-- Content Header (Page header) -->
  <section class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6">
          <h1>Data Penerbit</h1>
        </div>
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item"><a href="<?= base_url('admin/dashboard') ?>">Home</a></li>
            <li class="breadcrumb-item active">Data Penerbit</li>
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
                <button type="button" class="btn btn-primary mb-3 text-uppercase btnTambahPenerbit" data-kode_tambah="<?= esc($kode_penerbit_baru) ?>" data-toggle="modal" data-target="#modalTambah"><i class="fa fa-edit"></i> Tambah</button>
              </div>
              <table id="tabel-data-penerbit" class="table table-striped">
                <thead>
                  <tr>
                    <th>No</th>
                    <th>Kode Penerbit</th>
                    <th>Nama Penerbit</th>
                    <th>Opsi</th>
                  </tr>
                </thead>
                <tbody>
                  <?php if (!empty($penerbit) && is_array($penerbit)) : ?>
                    <?php
                    $no = 1;
                    foreach ($penerbit as $row) : ?>
                      <tr>
                        <td><?= $no ?></td>
                        <td><?= esc($row['kode_penerbit']) ?></td>
                        <td><?= esc($row['nama_penerbit']) ?></td>
                        <td>
                          <button class="btn btn-warning btn-sm btnEditPenerbit" data-id="<?= esc($row['id_penerbit']) ?>" data-kode="<?= esc($row['kode_penerbit']) ?>" data-nama="<?= esc($row['nama_penerbit']) ?>" data-toggle="modal" data-target="#modalEdit">
                            <i class="fa fa-pen text-white"></i></button>
                          <button class="btn btn-danger btn-sm btnDeleteData" data-toggle="modal" data-target="#modalDelete" data-id="<?= esc($row['id_penerbit']) ?>">
                            <i class="fa fa-trash"></i>
                          </button>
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
<div class="modal fade" id="modalTambah" tabindex="-1" role="dialog" aria-labelledby="modalTambahLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <form action="<?= base_url('admin/data/penerbit/tambah') ?>" method="post">
        <div class="modal-header">
          <h5 class="modal-title" id="modalTambahLabel">Tambah Penerbit</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
          <div class="form-group">
            <label for="kode_penerbit">Kode Penerbit</label>
            <input type="text" class="form-control" id="kode_tambah" name="kode_penerbit" name="kode_penerbit" readonly>
          </div>
          <div class="form-group">
            <label for="nama_penerbit">Nama Penerbit</label>
            <input type="text" class="form-control" id="nama_penerbit" name="nama_penerbit" required>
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
          <h5 class="modal-title" id="modalEditLabel">Edit Penerbit</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
          <input type="hidden" id="id_penerbit" name="id">
          <div class="form-group">
            <label for="edit_kode_penerbit">Kode Penerbit</label>
            <input type="text" class="form-control" id="edit_kode_penerbit" name="kode_penerbit" readonly>
          </div>
          <div class="form-group">
            <label for="edit_nama_penerbit">Nama Penerbit</label>
            <input type="text" class="form-control" id="edit_nama_penerbit" name="nama_penerbit" required>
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
          <p>Anda yakin ingin menghapus data penerbit ini?</p>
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
    // Modal Data Penerbit
    $('.btnEditPenerbit').on('click', function() {
      var id = $(this).data('id');
      var kode = $(this).data('kode');
      var nama = $(this).data('nama');
      var verifikasi = $(this).data('verifikasi');
      var kode_tambah = $(this).data('kodetambah');

      $('#id_kategori').val(id);
      $('#edit_kode_penerbit').val(kode);
      $('#edit_nama_penerbit').val(nama);
      $('#edit_verifikasi').val(verifikasi);
      $('#kode_tambah').val(kode_tambah);

      $('#formUpdate').attr('action', '<?= base_url('admin/data/penerbit/update') ?>/' + id);
    });
    $('.btnTambahPenerbit').on('click', function() {
      var kode_tambah = $(this).data('kode_tambah');
      $('#kode_tambah').val(kode_tambah);
    });

    $('.btnDeleteData').on('click', function() {
      var id = $(this).data('id');

      $('#formDelete').attr('action', '<?= base_url('/admin/data/penerbit/delete') ?>/' + id);
    });

    // Tabel Data Penerbit
    $("#tabel-data-penerbit").DataTable({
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
  });
</script>
<?= $this->endSection(); ?>

<?= $this->endSection(); ?>