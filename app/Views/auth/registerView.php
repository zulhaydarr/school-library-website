<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= $page_title ?></title>
  <!-- Google Font: Source Sans Pro -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
  <!-- Combined Minified CSS -->
  <link rel="stylesheet" href="<?= base_url() ?>/css/combined.min.css">
  <!-- Icon MTS Al-Mumin -->
  <link rel="icon" type="image/png" sizes="16x16" href="<?= base_url('assets/icons/favicon-16x16-almumin.png') ?>">
</head>

<body class="hold-transition register-page">
  <div class="register-box">
    <div class="card card-outline card-primary">
      <div class="card-header text-center">
        <img src="<?= base_url() ?>/assets/img/al-mumin_logo_crop_transparent.png" class="brand-image user-image img-fluid img-thumbnail img-circle elevation-3" alt="User Image">
        <div class="text-center">
          <a href="<?= base_url() ?>/index2.html" class="h1"><b>E</b>-Library</a>
        </div>
      </div>
      <div class="card-body">
        <p class="login-box-msg text-lg font-weight-bold text-primary">DAFTAR</p>
        <form action="<?= base_url('register') ?>" method="post">
          <div class="input-group mb-3">
            <input type="number" class="form-control" required id="nism" name="nism" placeholder="NISM">
            <div class="input-group-append">
              <div class="input-group-text">
                <span class="fas fa-user"></span>
              </div>
            </div>
          </div>
          <div class="input-group mb-3">
            <input type="text" class="form-control" required id="fullname" name="fullname" placeholder="Fullname">
            <div class="input-group-append">
              <div class="input-group-text">
                <span class="fas fa-user"></span>
              </div>
            </div>
          </div>
          <div class="input-group mb-3">
            <input type="password" class="form-control" required name="password" placeholder="Password">
            <div class="input-group-append">
              <div class="input-group-text">
                <span class="fas fa-lock"></span>
              </div>
            </div>
          </div>
          <div class="input-group mb-3">
            <select class="form-control" id="kelas" name="kelas" required>
              <span class="fas fa-user"></span>
              <option value="">Pilih Kelas</option>
              <option value="7A">7A</option>
              <option value="7B">7B</option>
              <option value="8">8</option>
              <option value="9A">9A</option>
              <option value="9B">9B</option>
            </select>
          </div>
          <div class="row">
            <div class="col-12 text-center pull-right">
              <button type="submit" class="btn btn-primary btn-block">Daftar</button>
            </div>
          </div>
        </form>
        <div class="mb-0 mt-1 text-center">
          <p>Sudah punya akun? <a href=" <?= base_url('login/anggota') ?>" class="text-center">Masuk</a>
        </div>
        </p>
      </div>
      <!-- /.form-box -->
    </div><!-- /.card -->
  </div>
  <!-- /.register-box -->

  <!-- jQuery -->
  <script src="<?= base_url() ?>/plugins/jquery/jquery.min.js"></script>
  <!-- Bootstrap 4 -->
  <script src="<?= base_url() ?>/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
  <!-- AdminLTE App -->
  <script src="<?= base_url() ?>/dist/js/adminlte.min.js"></script>
  <script>
    $(document).ready(function() {
      $('#nism').on('input', function() {
        if ($(this).val().length > 6) {
          $(this).val($(this).val().slice(0, 6));
        }
      });
    });
  </script>
</body>

</html>