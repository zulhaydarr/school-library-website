<?= $this->extend('admin/layout'); ?>
<?= $this->section('bodycontent'); ?>

<!-- Main content -->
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
      <div class="row">

        <!-- ANGGOTA -->
        <div class="col-lg-3 col-6">
          <!-- small box -->
          <div class="small-box bg-info">
            <div class="inner">
              <h3><?= $jumlah_anggota ?></h3>
              <p>Anggota</p>
            </div>
            <div class="icon">
              <i class="fas fa-users"></i>
            </div>
            <a href="data/anggota" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
          </div>
        </div>

        <!-- BUKU -->
        <div class="col-lg-3 col-6">
          <!-- small box -->
          <div class="small-box bg-success">
            <div class="inner">
              <h3><?= $jumlah_buku ?></h3>
              <p>Buku</p>
            </div>
            <div class="icon">
              <i class="fas fa-book"></i>
            </div>
            <a href="<?= base_url('admin/data/buku') ?>" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
          </div>
        </div>

        <!-- PEMINJAMAN -->
        <div class="col-lg-3 col-6">
          <!-- small box -->
          <div class="small-box bg-warning">
            <div class="inner">
              <h3><?= $jumlah_peminjaman ?></h3>
              <p>Peminjaman</p>
            </div>
            <div class="icon">
              <i class="fas fa-upload"></i>
            </div>
            <a href="<?= base_url('/admin/transaksi/peminjaman') ?>" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
          </div>
        </div>

        <!-- PENGEMBALIAN -->
        <div class="col-lg-3 col-6">
          <!-- small box -->
          <div class="small-box bg-danger">
            <div class="inner">
              <h3><?= $jumlah_pengembalian ?></h3>
              <p>Pengembalian</p>
            </div>
            <div class="icon">
              <i class="fas fa-download"></i>
            </div>
            <a href="<?= base_url('/admin/transaksi/pengembalian') ?>" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
          </div>
        </div>
      </div>

      <!-- Chart.js Graphs -->
      <div class="row">
        <div class="col-lg-6">
          <div class="card card-primary">
            <div class="card-header">
              <h3 class="card-title">Jumlah Buku Dipinjam Per Bulan</h3>
            </div>
            <div class="card-body">
              <div class="chart">
                <canvas id="bukuDipinjamPerBulan"></canvas>
              </div>
            </div>
          </div>
        </div>
        <div class="col-lg-6">
          <div class="card card-success">
            <div class="card-header">
              <h3 class="card-title">Kategori Buku Terpopuler</h3>
            </div>
            <div class="card-body">
              <div class="chart">
                <canvas id="kategoriBukuTerpopuler"></canvas>
              </div>
            </div>
          </div>
        </div>
      </div>

    </div>
  </section>
</div>
<!-- END Main content -->

<?= $this->section('scripts'); ?>
<!-- ChartJS -->
<script src="<?= base_url() ?>/plugins/chart.js/Chart.min.js"></script>

<script>
  // Jumlah Buku Dipinjam Per Bulan
  var ctx2 = document.getElementById('bukuDipinjamPerBulan').getContext('2d');
  var bukuDipinjamPerBulanChart = new Chart(ctx2, {
    type: 'bar',
    data: {
      labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
      datasets: [{
        label: 'Jumlah Buku Dipinjam',
        data: [
          <?php
          $jumlahPerBulan = array_fill(0, 12, 0);
          foreach ($peminjaman_per_bulan as $row) {
            $jumlahPerBulan[$row['bulan'] - 1] = $row['jumlah'];
          }
          echo implode(',', $jumlahPerBulan);
          ?>
        ],
        backgroundColor: 'rgba(75, 192, 192, 1)',
        borderColor: 'rgba(75, 192, 192, 1)',
        borderWidth: 1
      }]
    },
    options: {
      responsive: true,
    }
  });

  // Ambil data dari PHP
  var kategori = [
    <?php foreach ($kategori_buku_terpopuler as $kategori) : ?> '<?= $kategori['kategori'] ?>',
    <?php endforeach; ?>
  ];

  var dataValues = [
    <?php foreach ($kategori_buku_terpopuler as $kategori) : ?>
      <?= $kategori['jumlah_peminjaman'] ?>,
    <?php endforeach; ?>
  ];

  // Buat array warna secara dinamis
  var backgroundColors = [];
  var borderColors = [];

  for (var i = 0; i < kategori.length; i++) {
    var r = Math.floor(Math.random() * 255);
    var g = Math.floor(Math.random() * 255);
    var b = Math.floor(Math.random() * 255);

    backgroundColors.push(`rgba(${r}, ${g}, ${b}, 1)`);
    borderColors.push(`rgba(${r}, ${g}, ${b}, 1)`);
  }

  // Kategori Buku Terpopuler
  var ctx3 = document.getElementById('kategoriBukuTerpopuler').getContext('2d');
  var kategoriBukuTerpopulerChart = new Chart(ctx3, {
    type: 'pie',
    data: {
      labels: kategori,
      datasets: [{
        label: 'Kategori Buku',
        data: dataValues,
        backgroundColor: backgroundColors,
        borderColor: borderColors,
        borderWidth: 1
      }]
    },
    options: {
      responsive: true,
    }
  });
</script>
<?= $this->endSection(); ?>

<?= $this->endSection(); ?>