<?= $this->extend('admin/layout'); ?>
<?= $this->section('bodycontent'); ?>

<div class="content-wrapper">
  <!-- Content Header (Page header) -->
  <section class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6">
          <h1>Data Buku</h1>
        </div>
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item"><a href="<?= base_url('admin/dashboard') ?>">Home</a></li>
            <li class="breadcrumb-item active">Data Buku</li>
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
                <button type="button" class="text-uppercase btn btn-default mb-3 bg-primary"> <a href="<?= base_url('admin/data/buku/tambah') ?>"><i class="fa fa-edit"></i> Tambah</a></button>
              </div>
              <table id="tabel-data-buku" class="table table-striped">
                <thead>
                  <tr>
                    <th>Kode Buku</th>
                    <th>Cover</th>
                    <th>Judul</th>
                    <th>Pengarang</th>
                    <th>Penerbit</th>
                    <th>Kategori</th>
                    <th>Stok</th>
                    <th>Opsi</th>
                  </tr>
                </thead>
                <tbody>
                  <?php if (!empty($buku) && is_array($buku)) : ?>
                    <?php
                    $no = 1;
                    foreach ($buku as $item) : ?>
                      <tr>
                        <td><?= esc($item['kode_buku']) ?></td>
                        <td><img src="<?= base_url('assets/cover_buku/' . esc($item['cover'])) ?>" alt="Profile Image" class="img-responsive elevation-2" style="width: 120px;"></td>
                        <td><?= esc($item['judul']) ?></td>
                        <td><?= esc($item['pengarang']) ?></td>
                        <td><?= esc($item['nama_penerbit']) ?></td>
                        <td><?= esc($item['nama_kategori']) ?></td>
                        <td>
                          <div class="bg-primary text-primary rounded p-1" style="width: fit-content;">
                            <?= esc($item['stok']) ?>
                          </div>
                        </td>
                        <td>
                          <a href=" <?= base_url('admin/data/buku/detail/' . $item['id_buku']) ?>" class="btn btn-info btn-sm">
                            <i class="fa fa-eye"></i>
                          </a>
                          <a href="<?= base_url('admin/data/buku/update/' . $item['id_buku']) ?>" class="btn btn-warning btn-sm">
                            <i class="fa fa-pen text-white"></i>
                          </a>
                          <button class="btn btn-danger btn-sm btnDeleteData" data-toggle="modal" data-target="#modalDelete" data-id="<?= $item['id_buku'] ?>">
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
          <p>Anda yakin ingin menghapus data buku ini?</p>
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
<!-- Tabel Data Buku -->
<script>
  $(document).ready(function() {
    $("#tabel-data-buku").DataTable({
      "order": [
        [0, "asc"]
      ],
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
      "lengthMenu": [10, 25, 50, 100],
    });

  })
</script>
<script>
  $('.btnDeleteData').on('click', function() {
    var id = $(this).data('id');

    $('#formEdit').attr('action', '<?= base_url('/admin/data/buku/delete') ?>/' + id);
  });
</script>
<script>
  document.addEventListener('DOMContentLoaded', function() {
    if (window.innerWidth <= 768) {
      if (document.body.classList.contains('sidebar-open')) {
        document.body.classList.add('sidebar-collapse');
        document.body.classList.remove('sidebar-open');
      }
    }
  });
</script>
<?= $this->endSection(); ?>
<?= $this->endSection(); ?>