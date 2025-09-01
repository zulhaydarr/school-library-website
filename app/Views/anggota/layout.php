<?php
$role = session()->get('peran');
$keranjang = session()->get('keranjang') ?? [];
$jumlahDipinjam = count($keranjang);
?>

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
  <style>
    /* Atur padding lebih kecil hanya saat mobile */
    @media (max-width: 767px) {
      .main-footer {
        padding: 13px 0;
        /* Kompak saat layar kecil */
      }
    }
  </style>
</head>

<body class="control-sidebar-slide-open layout-fixed sidebar-mini-xs sidebar-open">
  <div class="wrapper">
    <!-- Navbar -->
    <nav class="main-header navbar navbar-expand navbar-<?= $role === 'Admin' ? 'primary' : 'lightblue' ?> navbar-dark border-bottom-0">
      <!-- Left navbar links -->

      <ul class="navbar-nav">
        <li class="nav-item nav-white">
          <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
        </li>
      </ul>

      <!-- Right navbar links -->
      <ul class="navbar-nav ml-auto">
        <?php if ($role === 'Anggota') : ?>
          <!-- Cart Icon -->
          <li class="nav-item">
            <a class="nav-link" href="<?= base_url('anggota/keranjang') ?>">
              <i class="fas fa-shopping-cart"></i>
              <span class="badge badge-primary navbar-badge"><?= count($keranjang ?? []) ?></span>
            </a>
          </li>
        <?php endif; ?>

        <!-- User Profile -->
        <li class="nav-item dropdown user-menu">
          <a href="#" class="nav-link dropdown-toggle" data-toggle="dropdown">
            <?php if ($role === 'Admin') : ?>
              <img src="<?= base_url('assets/profil/' . session()->get('foto_admin')) ?>" class="user-image img-circle elevation-2" alt="User Image">
            <?php elseif ($role === 'Anggota') : ?>
              <img src="<?= base_url('assets/profil/' . session()->get('foto_anggota')) ?>" class="user-image img-circle elevation-2" alt="User Image">
            <?php endif; ?>
            <span class="d-none d-md-inline"><?= session()->get('fullname') ?></span>
          </a>
          <ul class="dropdown-menu dropdown-menu-lg dropdown-menu-right">
            <!-- User image -->
            <li class="user-header bg-white">
              <?php if ($role === 'Admin') : ?>
                <img src="<?= base_url('assets/profil/' . session()->get('foto_admin')) ?>" class="img-circle elevation-2" alt="User Image">
              <?php elseif ($role === 'Anggota') : ?>
                <img src="<?= base_url('assets/profil/' . session()->get('foto_anggota')) ?>" class="img-circle elevation-2" alt="User Image">
              <?php endif; ?>
              <div class="text-lg mt-1">
                <?= session()->get('fullname') ?>
              </div>
              <div class="text-xs">
                Terakhir Masuk : <italic><?= session()->get('terakhir_login') ?></italic>
              </div>
            </li>
            <!-- Menu Footer-->
            <li class="user-footer">
              <?php if ($role === 'Admin') : ?>
                <a href="<?= base_url('admin/profil') ?>" class="btn btn-default bg-primary">Profil</a>
              <?php elseif ($role === 'Anggota') : ?>
                <a href="<?= base_url('anggota/profil') ?>" class="btn btn-default bg-primary">Profil</a>
              <?php endif; ?>
              <a href="<?= base_url('logout') ?>" class="btn btn-default bg-primary float-right" id="logout-link">Logout</a>
            </li>
          </ul>
        </li>
      </ul>
    </nav>

    <!-- Sidebar -->
    <aside class="main-sidebar sidebar-light-primary">
      <!-- Brand Logo -->
      <a href="<?= base_url('/anggota/dashboard') ?>" class="brand-link bg-lightblue">
        <img src="<?= base_url() ?>/assets/img/al-mumin_logo.png" alt="AdminLTE Logo" class="brand-image user-image img-fluid img-circle elevation-4">
        <span class="brand-text font-weight-light">E-Library Al-Mumin</span>
      </a>

      <!-- Sidebar -->
      <div class="sidebar">
        <!-- Sidebar user panel (optional) -->

        <nav class="mt-2">
          <ul class="nav nav-pills nav-sidebar flex-column nav-child-indent" data-widget="treeview" role="menu" data-accordion="false">
            <!-- Add icons to the links using the .nav-icon class
        with font-awesome or any other icon font library -->

            <!-- Sidebar Menu -->

            <!-- Dashboard -->
            <li class="nav-header">MAIN MENU</li>
            <li class="nav-item">
              <a href="<?= base_url('/anggota/dashboard') ?>" class="nav-link <?= set_active('anggota/dashboard') ?>">
                <i class="nav-icon fas fa-house-user"></i>
                <p>
                  Dashboard
                </p>
              </a>
            </li>

            <!-- Katalog Buku -->
            <li class="nav-item">
              <a href="<?= base_url('/anggota/katalog') ?>" class="nav-link <?= set_active('/anggota/katalog') ?>">
                <i class="nav-icon fas fa-book"></i>
                <p>
                  Katalog Buku
                </p>
              </a>
            </li>

            <!-- Data Keranjang -->
            <li class="nav-item">
              <a href="<?= base_url('/anggota/keranjang') ?>" class="nav-link <?= set_active('/anggota/keranjang') ?>">
                <i class="nav-icon fas fa-shopping-cart"></i>
                <p>
                  Keranjang
                </p>
              </a>
            </li>

            <!-- Data Peminjaman -->
            <li class="nav-item">
              <a href="<?= base_url('/anggota/peminjaman') ?>" class="nav-link <?= set_active('/anggota/peminjaman') ?>">
                <i class="nav-icon fas fa-book-open"></i>
                <p>
                  Peminjaman
                </p>
              </a>
            </li>

            <!-- Data Pengembalian -->
            <li class="nav-item">
              <a href="<?= base_url('/anggota/pengembalian') ?>" class="nav-link <?= set_active('/anggota/pengembalian') ?>">
                <i class="nav-icon fas fa-history"></i>
                <p>
                  Pengembalian
                </p>
              </a>
            </li>

            <!-- Data Denda -->
            <li class="nav-item">
              <a href="<?= base_url('/anggota/denda') ?>" class="nav-link <?= set_active('/anggota/denda') ?>">
                <i class="nav-icon fas fa-dollar-sign"></i>
                <p>
                  Denda
                </p>
              </a>
            </li>

            <!-- Keluar -->
            <li class="nav-header">LAIN-LAIN</li>
            <li class="nav-item">
              <a href="<?= base_url('logout') ?>" class="nav-link" id="logout-link1">
                <i class="nav-icon fas fa-arrow-right"></i>
                <i class="fa-solid fa-arrow-right-from-bracket"></i>
                <p>Keluar</p>
              </a>
            </li>
          </ul>
        </nav>
      </div>
    </aside>

    <!-- Render Body Content -->
    <?= $this->renderSection('bodycontent'); ?>
    <!-- End of Body Content -->

    <!-- Footer -->
    <footer class="main-footer">
      <div class="row">
        <div class="col-12 col-md-6 text-center text-md-left">
          <strong>Hak Cipta &copy; <?= date('Y'); ?> MTS Al-Mumin.</strong> All rights reserved.
        </div>
        <div class="col-12 col-md-6 text-center text-md-right">
          <div class="float-md-right d-none d-md-inline-block">
            <b>Version</b> 1.0
          </div>
        </div>
      </div>
    </footer>
    <!-- End Footer -->
  </div>
  <!-- Javascript Core Depedency -->
  <!-- jQuery -->
  <script src="<?= base_url() ?>/plugins/jquery/jquery.min.js"></script>
  <!-- jQuery UI 1.11.4 -->
  <script src="<?= base_url() ?>/plugins/jquery-ui/jquery-ui.min.js"></script>
  <!-- Bootstrap 4 -->
  <script src="<?= base_url() ?>/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
  <!-- pace-progress -->
  <script src="<?= base_url() ?>/plugins/pace-progress/pace.min.js"></script>
  <!-- AdminLTE App -->
  <script src="<?= base_url() ?>/dist/js/adminlte.js"></script>
  <!-- SweetAlert2 -->
  <script src="<?= base_url() ?>/plugins/sweetalert2/sweetalert2.min.js"></script>
  <!-- Select2 -->
  <script src="<?= base_url() ?>/plugins/select2/js/select2.full.min.js"></script>
  <!-- Toastr -->
  <script src="<?= base_url() ?>/plugins/toastr/toastr.min.js"></script>
  <!-- DataTables & Plugins -->
  <script src="<?= base_url() ?>/plugins/datatables/jquery.dataTables.min.js"></script>
  <script src="<?= base_url() ?>/plugins/datatables-bs4/js/dataTables.bootstrap4.min.js"></script>
  <script src="<?= base_url() ?>/plugins/datatables-responsive/js/dataTables.responsive.min.js"></script>
  <script src="<?= base_url() ?>/plugins/datatables-responsive/js/responsive.bootstrap4.min.js"></script>
  <script src="<?= base_url() ?>/plugins/datatables-buttons/js/dataTables.buttons.min.js"></script>
  <script src="<?= base_url() ?>/plugins/datatables-buttons/js/buttons.bootstrap4.min.js"></script>
  <!-- Modal Logout -->
  <script>
    function addLogoutEventListener(selector) {
      document.querySelector(selector).addEventListener('click', function(e) {
        e.preventDefault();
        Swal.fire({
          title: 'LOGOUT',
          text: "Kamu yakin ingin keluar akun?",
          icon: 'warning',
          showCancelButton: true,
          confirmButtonColor: '#3085d6',
          cancelButtonColor: '#d33',
          confirmButtonText: 'Yes',
          cancelButtonText: 'Cancel'
        }).then((result) => {
          if (result.isConfirmed) {
            window.location.href = '<?= base_url('logout') ?>';
          }
        });
      });
    }

    document.addEventListener('DOMContentLoaded', function() {
      addLogoutEventListener('#logout-link');
      addLogoutEventListener('#logout-link1');
    });
  </script>

  <script>
    document.addEventListener('DOMContentLoaded', function() {
      if (window.innerWidth <= 768) {
        if (document.body.classList.contains('sidebar-open')) {
          document.body.classList.remove('sidebar-open');
          document.body.classList.remove('sidebar-mini-xs');
          document.body.classList.add('sidebar-collapse');
        }
      }
    });
    document.addEventListener('DOMContentLoaded', function() {
      var errorMessage = document.getElementById('error-message');
      if (errorMessage) {
        setTimeout(function() {
          var alert = new bootstrap.Alert(errorMessage);
          alert.close();
        }, 3000);
      }
    });
  </script>

  <!-- Preview Image Cover/Profil -->
  <script>
    function previewFile() {
      const preview = document.getElementById('preview-img');
      const currentImg = document.getElementById('current-img');
      const noImgText = document.getElementById('no-img-text');
      const file = document.getElementById('cover').files[0];
      const reader = new FileReader();

      reader.addEventListener("load", function() {
        preview.src = reader.result;
        preview.style.display = 'block';
        if (currentImg) currentImg.style.display = 'none';
        if (noImgText) noImgText.style.display = 'none';
      }, false);

      if (file) {
        reader.readAsDataURL(file);
      }
    }
  </script>
  <script>
    $(document).ready(function() {
      $('#nism').on('input', function() {
        if ($(this).val().length > 6) {
          $(this).val($(this).val().slice(0, 6));
        }
      });
    });
  </script>

  <!-- Message Toast -->
  <script>
    <?php if (session()->getFlashdata('msg')) : ?>
      toastr.success('<?= session()->getFlashdata('msg') ?>')
    <?php endif; ?>
    <?php if (session()->getFlashdata('error')) : ?>
      toastr.error('<?= session()->getFlashdata('error') ?>')
    <?php endif; ?>
    <?php if (session()->getFlashdata('errors')) : ?>
      let errorMsg = '<ul>';
      <?php foreach (session()->getFlashdata('errors') as $error) : ?>
        errorMsg += '<li><?= $error ?></li>';
      <?php endforeach ?>
      errorMsg += '</ul>';
      Swal.fire({
        icon: 'error',
        title: 'Error',
        html: errorMsg,
        toast: true,
        position: 'top-end',
        showConfirmButton: false,
        timer: 6000,
        timerProgressBar: true,
        didOpen: (toast) => {
          toast.addEventListener('mouseenter', Swal.stopTimer)
          toast.addEventListener('mouseleave', Swal.resumeTimer)
        }
      });
    <?php endif; ?>
  </script>

  <!-- Toastr Notifications -->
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
  </script>

  <?= $this->renderSection('scripts'); ?>
</body>

</html>