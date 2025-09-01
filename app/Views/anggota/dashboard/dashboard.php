<?= $this->extend('anggota/layout'); ?>
<?= $this->section('bodycontent'); ?>

<div class="content-wrapper">

  <!-- Content Header (Page header) -->
  <div class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6">
          <h1 class="m-0">
            Dashboard
            <span class="text-md">
              <small>
                <script type='text/javascript'>
                  var months = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
                  var myDays = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jum&#39;at', 'Sabtu'];
                  var date = new Date();
                  var day = date.getDate();
                  var month = date.getMonth();
                  var thisDay = date.getDay(),
                    thisDay = myDays[thisDay];
                  var yy = date.getYear();
                  var year = (yy < 1000) ? yy + 1900 : yy;
                  document.write(thisDay + ', ' + day + ' ' + months[month] + ' ' + year);
                </script>
              </small>
            </span>
          </h1>
        </div>
      </div>
    </div>
  </div>

  <!-- Main content -->
  <section class="content">
    <div class="container-fluid">
      <!-- Small boxes (Stat box) -->
      <div class="row mb-5">
        <!-- ANGGOTA -->
        <div class="col-lg-4 col-6">
          <div class="small-box bg-info">
            <div class="inner">
              <h3><?= $jumlah_pinjam ?> <span class="text-md">Buku</span></h3>
              <p>Sedang Dipinjam</p>
            </div>
            <div class="icon">
              <i class="fas fa-book-open"></i>
            </div>
            <a href="<?= base_url('anggota/peminjaman') ?>" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
          </div>
        </div>

        <!-- BUKU -->
        <div class="col-lg-4 col-6">
          <!-- small box -->
          <div class="small-box bg-success">
            <div class="inner">
              <h3><?= $riwayat_pinjam ?> <span class="text-md">Buku</span></h3>
              <p>Selesai Dipinjam</p>
            </div>
            <div class="icon">
              <i class="fas fa-history"></i>
            </div>
            <a href="<?= base_url('anggota/pengembalian') ?>" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
          </div>
        </div>

        <!-- PEMINJAMAN -->
        <div class="col-lg-4 col-6">
          <!-- small box -->
          <div class="small-box bg-warning">
            <div class="inner">
              <?php if ($total_denda > 0) : ?>
                <h3>Rp<?= number_format(esc($total_denda), 0, ',', '.') ?></h3>
              <?php else : ?>
                <h3>Rp0</h3>
              <?php endif; ?>
              <p>Total Denda</p>
            </div>
            <div class="icon">
              <i class="fas fa-dollar-sign"></i>
            </div>
            <a href="<?= base_url('/anggota/denda') ?>" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
          </div>
        </div>

      </div>
      <!-- Info Aplikasi -->
      <div class="row mt-5">
        <div class="col-lg-12 text-center">
          <?php foreach ($identitas_app as $item) : ?>
            <img src="<?= base_url('assets/img/al-mumin_logo_crop_transparent.png') ?>" width="120px" height="120px" style="display: inline-block; margin-bottom: 20px;">
            <h4><?= esc($item['nama_app']) ?></h4>
            <p>Alamat: <?= esc($item['alamat_app']) ?> | Email: <?= esc($item['email_app']) ?> | Nomor Telepon: <?= esc($item['nomor_hp']) ?></p>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
  </section>
</div>

<?= $this->endSection(); ?>