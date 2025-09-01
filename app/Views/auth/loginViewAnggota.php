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

<body class="hold-transition login-page">
  <div class="login-box">
    <!-- /.login-logo -->
    <div class="card card-outline card-primary">
      <div class="card-header text-center">
        <img src="<?= base_url() ?>/assets/img/al-mumin_logo_crop_transparent.png" class="brand-image user-image img-fluid img-thumbnail img-circle elevation-3" alt="User Image">
        <div class="text-center mt-3">
          <p class="h2"><b>E</b>-Library</p>
        </div>
      </div>
      <div class="card-body">
        <p class="login-box-msg text-lg font-weight-bold text-primary">LOGIN ANGGOTA</p>
        <form action="<?= base_url() ?>auth/authenticate" method="post">
          <input type="hidden" name="role" value="Anggota">
          <div class="input-group mb-3">
            <input type="number" class="form-control" id="nism" name="nism" placeholder="NISM" required>
            <div class="input-group-append">
              <div class="input-group-text">
                <span class="fas fa-id-card"></span>
              </div>
            </div>
          </div>
          <div class="input-group mb-3">
            <input type="password" class="form-control" id="password" name="password" placeholder="Password" required>
            <div class="input-group-append">
              <div class="input-group-text">
                <span class="fas fa-lock"></span>
              </div>
            </div>
          </div>
          <div class="row">
            <div class="col-12 text-center">
              <button type="submit" class="btn btn-primary btn-block">Sign In</button>
            </div>
          </div>
        </form>
        <div class="mb-0 mt-2 text-center">
          <p>Belum punya akun? <a href=" <?= base_url('register') ?>" class="text-center">Daftar</a>
        </div>
        <div class="text-center">
          <a href=" <?= base_url('/') ?>" class="text-center text-black">Kembali</a>
        </div>
      </div>
    </div>
  </div>

  <!-- jQuery -->
  <script src="<?= base_url() ?>/plugins/jquery/jquery.min.js"></script>
  <!-- Bootstrap 4 -->
  <script src="<?= base_url() ?>/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
  <!-- AdminLTE App -->
  <script src="<?= base_url() ?>/dist/js/adminlte.min.js"></script>
  <!-- SweetAlert2 -->
  <script src="<?= base_url() ?>/plugins/sweetalert2/sweetalert2.min.js"></script>
  <!-- Toastr -->
  <script src="<?= base_url() ?>/plugins/toastr/toastr.min.js"></script>
  <script>
    toastr.options = {
      "closeButton": false,
      "debug": false,
      "newestOnTop": false,
      "progressBar": false,
      "positionClass": "toast-top-right",
      "preventDuplicates": false,
      "onclick": null,
      "showDuration": "300",
      "hideDuration": "1000",
      "timeOut": "2000",
      "extendedTimeOut": "1000",
      "showEasing": "swing",
      "hideEasing": "linear",
      "showMethod": "fadeIn",
      "hideMethod": "fadeOut"
    }

    $(document).ready(function() {
      $('#nism').on('input', function() {
        if ($(this).val().length > 6) {
          $(this).val($(this).val().slice(0, 6));
        }
      });
    });

    <?php if (session()->getFlashdata('msg')) : ?>
      toastr.error('<?= session()->getFlashdata('msg') ?>')
    <?php endif; ?>

    <?php if (session()->getFlashdata('register_success')) : ?>
      toastr.success('<?= session()->getFlashdata('register_success') ?>')
    <?php endif; ?>
  </script>
</body>

</html>