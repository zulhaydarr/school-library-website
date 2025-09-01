<?= $this->extend('anggota/layout'); ?>
<?= $this->section('bodycontent'); ?>

<div class="content-wrapper">
  <!-- Content Header (Page header) -->
  <section class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6">
          <h1>Detail Buku</h1>
        </div>
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item"><a href="<?= base_url('anggota/dashboard') ?>">Home</a></li>
            <li class="breadcrumb-item"><a href="<?= base_url('anggota/katalog/') ?>">Data Buku</a></li>
            <li class="breadcrumb-item active">Detail Buku</li>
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
              <div class="row">
                <div class="col-md-4 text-center mb-4 mb-md-0">
                  <?php if (!empty($buku['cover']) && $buku['cover'] !== "0") : ?>
                    <a href="<?= base_url('assets/cover_buku/' . esc($buku['cover'])) ?>">
                      <img src="<?= base_url('assets/cover_buku/' . esc($buku['cover'])) ?>" style="width:230px;height:340px;" class="img-fluid img-thumbnail elevation-3" alt="<?= esc($buku['judul']) ?>">
                    </a>
                  <?php else : ?>
                    <img src="<?= base_url('assets/cover_buku/no-cover.png') ?>" style="width:230px;height:340px;" class="img-fluid img-thumbnail elevation-3" alt="No Cover">
                  <?php endif; ?>
                </div>
                <div class="col-md-8">
                  <table class="table table-striped">
                    <tr>
                      <td>Kode Buku</td>
                      <td><?= esc($buku['kode_buku']) ?: '-' ?></td>
                    </tr>
                    <tr>
                      <td style="width:20%">ISBN</td>
                      <td><?= esc($buku['isbn']) ?: '-' ?></td>
                    </tr>
                    <tr>
                      <td>Judul Buku</td>
                      <td><?= esc($buku['judul']) ?: '-' ?></td>
                    </tr>
                    <tr>
                      <td>Kategori</td>
                      <td><?= esc($buku['nama_kategori']) ?: '-' ?></td>
                    </tr>
                    <tr>
                      <td>Penerbit</td>
                      <td><?= esc($buku['nama_penerbit']) ?: '-' ?></td>
                    </tr>
                    <tr>
                      <td>Pengarang</td>
                      <td><?= esc($buku['pengarang']) ?: '-' ?></td>
                    </tr>
                    <tr>
                      <td>Tahun Terbit</td>
                      <td><?= esc($buku['tahun_terbit']) ?: '-' ?></td>
                    </tr>
                    <tr>
                      <td>Tersedia</td>
                      <td>
                        <span class="badge badge-primary"><?= (int) esc($buku['stok']) - (int) esc($buku['dipinjam']) ?></span>
                      </td>
                    </tr>
                    <tr>
                      <td>Tanggal Masuk</td>
                      <td><?= esc($buku['tanggal_masuk']) ?></td>
                    </tr>
                  </table>
                </div>
              </div>
              <div class="row mt-3">
                <div class="col-md-12 d-flex justify-content-end">
                  <form action="<?= base_url('anggota/tambah-keranjang') ?>" method="post">
                    <input type="hidden" name="id_buku" value="<?= esc($buku['id_buku']) ?>">
                    <?php if ($buku['stok'] != 0) : ?>
                      <button type="submit" class="btn btn-primary btn-md mr-2">Menambahkan ke Keranjang</button>
                    <?php else : ?>
                      <button type="submit" class="btn btn-secondary btn-md mr-2" disabled>Menambahkan ke Keranjang</button>
                    <?php endif; ?>
                  </form>
                  <a href="<?= base_url('anggota/katalog') ?>" class="btn btn-danger btn-md">Kembali</a>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
</div>

<?= $this->endSection(); ?>