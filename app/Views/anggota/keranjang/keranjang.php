<?= $this->extend('anggota/layout'); ?>
<?= $this->section('bodycontent'); ?>

<div class="content-wrapper">
  <!-- Content Header (Page header) -->
  <section class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6">
          <h1>Keranjang Buku</h1>
        </div>
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item"><a href="<?= base_url('anggota/dashboard') ?>">Home</a></li>
            <li class="breadcrumb-item active">Keranjang Buku</li>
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
              <div class="d-flex justify-content-start">
                <a href="<?= base_url('anggota/katalog') ?>"><button type="submit" class="text-uppercase btn btn-default mb-3 bg-primary"><i class="fas fa-book"> </i> Katalog</button></a>
              </div>
              <table id="tabel-keranjang-buku" class="table table-striped">
                <thead>
                  <tr>
                    <th>Cover</th>
                    <th>Judul Buku</th>
                    <th>Penulis</th>
                    <th>Penerbit</th>
                    <th>Opsi</th>
                  </tr>
                </thead>
                <tbody>
                  <?php foreach ($cart as $item) : ?>
                    <tr>
                      <td>
                        <?php if (!empty($item['cover']) && $item['cover'] !== "0") : ?>
                          <img src="<?= base_url('assets/cover_buku/' . esc($item['cover'])) ?>" style="width:100px;" class="img-fluid img-thumbnail" alt="<?= esc($item['judul']) ?>">
                        <?php else : ?>
                          <img src="<?= base_url('assets/cover_buku/no-cover.png') ?>" style="width:50px;height:75px;" class="img-fluid img-thumbnail" alt="No Cover">
                        <?php endif; ?>
                      </td>
                      <td><?= esc($item['judul']) ?></td>
                      <td><?= esc($item['pengarang']) ?></td>
                      <td><?= esc($item['nama_penerbit']) ?></td>
                      <td>
                        <a href="<?= base_url('/anggota/keranjang/hapus/' . $item['id_buku']) ?>" class="btn btn-danger btn-sm">Hapus</a>
                      </td>
                    </tr>
                  <?php endforeach; ?>
                </tbody>
              </table>
            </div>
            <div class="card-footer">
              <div class="d-flex justify-content-end">
                <button type="submit" class="text-uppercase btn btn-default mb-3 bg-primary" data-toggle="modal" data-target="#modalPinjam">Pinjam</button>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
</div>

<!-- Modal Ajukan Peminjaman -->
<div class="modal fade" id="modalPinjam" tabindex="-1" role="dialog" aria-labelledby="modalPinjamLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <form action="<?= base_url('anggota/keranjang/pinjam') ?>" method="post">
        <div class="modal-header">
          <h5 class="modal-title" id="modalPinjamLabel">Konfirmasi Peminjaman</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
          <p>Apakah Anda yakin ingin meminjam daftar buku ini?</p>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-primary">Pinjam</button>
        </div>
      </form>
    </div>
  </div>
</div>

<?= $this->section('scripts'); ?>
<script>
  $(document).ready(function() {
    $("#tabel-keranjang-buku").DataTable({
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
<?= $this->endSection(); ?>
<?= $this->endSection(); ?>