<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <title><?= $page_title ?></title>
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <meta content="" name="keywords">
  <meta content="" name="description">

  <!-- Google Web Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;500;600&family=Playfair+Display:wght@400;500;600&display=swap" rel="stylesheet">

  <!-- LOGO APP -->
  <link rel="icon" type="image/png" sizes="16x16" href="<?= base_url('assets/icons/favicon-16x16-almumin.png') ?>">

  <!-- Icon Font Stylesheet -->
  <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.15.4/css/all.css" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

  <!-- Libraries Stylesheet -->
  <link href="<?= base_url() ?>/plugins/animate/animate.min.css" rel="stylesheet">
  <link href="<?= base_url() ?>/plugins/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">

  <!-- Customized Bootstrap Stylesheet -->
  <link href="<?= base_url() ?>/css/bootstrap.min.css" rel="stylesheet">

  <!-- Template Stylesheet -->
  <link href="<?= base_url() ?>/css/style.css" rel="stylesheet">

</head>

<body>

  <!-- Spinner Start -->
  <div id="spinner" class="show bg-white position-fixed translate-middle w-100 vh-100 top-50 start-50 d-flex align-items-center justify-content-center">
    <div class="spinner-border text-primary" style="width: 3rem; height: 3rem;" role="status">
      <span class="sr-only"><i class="fas fa-star-of-life me-3"></i></span>
    </div>
  </div>

  <!-- Navbar -->
  <div class="container-fluid position-relative p-0">
    <nav class="navbar navbar-expand-lg navbar-light bg-white px-4 px-lg-5 py-3 py-lg-0">
      <a href="#" class="navbar-brand p-0 d-flex align-items-center">
        <img src="<?= base_url('assets/img/al-mumin_logo.png') ?>" class="user-image img-circle elevation-2 me-2" alt="User Image" style="width: 40px; height: 40px;">
        <h4 class="text-primary m-0 d-none d-lg-block">Perpustakaan Al-Mumin</h4>
      </a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
        <span class="fa fa-bars"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarCollapse">
        <div class="navbar-nav ms-auto py-0">
          <a href="#" class="nav-item nav-link">Home</a>
          <a href="#services" class="nav-item nav-link">Layanan</a>
          <a href="#informasi" class="nav-item nav-link">Informasi</a>
          <a href="#about" class="nav-item nav-link">Tentang</a>
        </div>
        <div class="nav-item dropdown">
          <a href="#" class="nav-link dropdown-toggle btn btn-primary rounded-pill text-white py-2 px-4 flex-wrap flex-sm-shrink-0" data-bs-toggle="dropdown"><i class="fas fa-user"></i> Login</a>
          <div class="dropdown-menu m-0">
            <a href="<?= base_url("/login/anggota") ?>" class="dropdown-item">Anggota</a>
            <a href="<?= base_url("/login/admin") ?>" class="dropdown-item">Admin</a>
          </div>
        </div>
      </div>
    </nav>

    <!-- Carousel Start -->
    <div class="header-carousel owl-carousel">
      <div class="header-carousel-item">
        <img src="<?= base_url() ?>/assets/img/perpus-1.jpg" class="img-fluid w-100" alt="Image">
        <div class="carousel-caption">
          <div class="carousel-caption-content p-3">
            <h5 class="text-white text-uppercase fw-bold mb-4" style="letter-spacing: 3px;">Perpustakaan Al-Mumin</h5>
            <h1 class="display-1 text-capitalize text-white mb-4">Temukan Pengetahuan Terbaru dengan Kami</h1>
            <p class="mb-5 fs-5">Selamat datang di Perpustakaan Al-Mumin, tempat terbaik untuk mengeksplorasi dunia pengetahuan dan literasi.</p>
          </div>
        </div>
      </div>
      <div class="header-carousel-item">
        <img src="<?= base_url() ?>/assets/img/perpus-2.jpg" class="img-fluid w-100" alt="Image">
        <div class="carousel-caption">
          <div class="carousel-caption-content p-3">
            <h5 class="text-white text-uppercase fw-bold mb-4" style="letter-spacing: 3px;">Perpustakaan Al-Mumin</h5>
            <h1 class="display-1 text-capitalize text-white mb-4">Temukan Pengetahuan Terbaru dengan Kami</h1>
            <p class="mb-5 fs-5">Selamat datang di Perpustakaan Al-Mumin, tempat terbaik untuk mengeksplorasi dunia pengetahuan dan literasi.</p>
          </div>
        </div>
      </div>
    </div>
    <!-- Carousel End -->
  </div>

  <!-- Layana Perpustakaan-->
  <section class="container-fluid service py-5" id="services">
    <div class="container py-5">
      <div class="section-title mb-5 wow fadeInUp" data-wow-delay="0.2s">
        <div class="sub-style">
          <h4 class="sub-title px-3 mb-0">Layanan</h4>
        </div>
        <p class="mb-0">Perpustakaan Al-Mumin menyediakan berbagai layanan untuk mendukung kegiatan membaca dan belajar Anda. Berikut beberapa layanan unggulan kami:</p>
      </div>
      <div class="row text-center py-5">
        <div class="col-md-4 wow fadeInUp" data-wow-delay="0.3s">
          <span class="fa-stack fa-4x">
            <i class="fas fa-circle fa-stack-2x text-primary"></i>
            <i class="fas fa-book fa-stack-1x fa-inverse"></i>
          </span>
          <h4 class="my-3">Peminjaman Buku</h4>
          <p class="text-muted">Nikmati kemudahan meminjam berbagai koleksi buku yang tersedia di perpustakaan kami.</p>
        </div>
        <div class="col-md-4 wow fadeInUp" data-wow-delay="0.4s">
          <span class="fa-stack fa-4x">
            <i class="fas fa-circle fa-stack-2x text-primary"></i>
            <i class="fas fa-book-reader fa-stack-1x fa-inverse"></i>
          </span>
          <h4 class="my-3">Baca di Tempat</h4>
          <p class="text-muted">Temukan tempat yang nyaman untuk membaca dan belajar di perpustakaan kami.</p>
        </div>
        <div class="col-md-4 wow fadeInUp" data-wow-delay="0.5s">
          <span class="fa-stack fa-4x">
            <i class="fas fa-circle fa-stack-2x text-primary"></i>
            <i class="fas fa-laptop fa-stack-1x fa-inverse"></i>
          </span>
          <h4 class="my-3">Akses Digital</h4>
          <p class="text-muted">Manfaatkan akses ke koleksi digital, e-book, dan jurnal ilmiah kami.</p>
        </div>
      </div>
    </div>
  </section>

  <!-- Informasi -->
  <div class="container-fluid service py-5" id="informasi">
    <div class="container py-5">
      <div class="section-title mb-5 wow fadeIn" data-wow-delay="0.2s">
        <div class="sub-style">
          <h4 class="sub-title px-3 mb-0">Informasi</h4>
        </div>
        <h1 class="display-3 mb-4">Buku Perpustakaan Al-Mumin</h1>
        <p class="mb-0">Perpustakaan Al-Mumin menawarkan koleksi buku yang bervariasi dan berkualitas tinggi. Berikut beberapa buku kami:</p>
      </div>
      <div class="row g-4 justify-content-center">
        <div class="col-6 col-md-4 col-lg-4 wow fadeInUp" data-wow-delay="0.1s">
          <div class="service-item rounded">
            <div class="service-img rounded overflow-hidden" style="max-height: 420px;">
              <img src="<?= base_url() ?>/assets/img/informasi_buku/1.jpeg" class="img-fluid w-100 elevation-3" style="object-fit: cover;" alt="">
            </div>
          </div>
        </div>
        <div class="col-6 col-md-4 col-lg-4 wow fadeInUp" data-wow-delay="0.3s">
          <div class="service-item rounded">
            <div class="service-img rounded overflow-hidden" style="max-height: 420px;">
              <img src="<?= base_url() ?>/assets/img/informasi_buku/2.jpeg" class="img-fluid w-100 elevation-3" style="object-fit: cover;" alt="">
            </div>
          </div>
        </div>
        <div class="col-6 col-md-4 col-lg-4 wow fadeInUp" data-wow-delay="0.5s">
          <div class="service-item rounded">
            <div class="service-img rounded overflow-hidden" style="max-height: 420px;">
              <img src="<?= base_url() ?>/assets/img/informasi_buku/3.jpg" class="img-fluid w-100 elevation-3" style="object-fit: cover;" alt="">
            </div>
          </div>
        </div>
        <div class="col-6 col-md-4 col-lg-4 wow fadeInUp" data-wow-delay="0.7s">
          <div class="service-item rounded">
            <div class="service-img rounded overflow-hidden" style="max-height: 420px;">
              <img src="<?= base_url() ?>/assets/img/informasi_buku/4.jpeg" class="img-fluid w-100 elevation-3" style="object-fit: cover;" alt="">
            </div>
          </div>
        </div>
        <div class="col-6 col-md-4 col-lg-4 wow fadeInUp" data-wow-delay="0.9s">
          <div class="service-item rounded">
            <div class="service-img rounded overflow-hidden" style="max-height: 420px;">
              <img src="<?= base_url() ?>/assets/img/informasi_buku/5.jpeg" class="img-fluid w-100 elevation-3" style="object-fit: cover;" alt="">
            </div>
          </div>
        </div>
        <div class="col-6 col-md-4 col-lg-4 wow fadeInUp" data-wow-delay="1.1s">
          <div class="service-item rounded">
            <div class="service-img rounded overflow-hidden" style="max-height: 420px;">
              <img src="<?= base_url() ?>/assets/img/informasi_buku/6.jpg" class="img-fluid w-100 elevation-3" style="object-fit: cover;" alt="">
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Footer -->
  <div class="container-fluid footer py-5 wow fadeIn" id="about" data-wow-delay="0.2s">
    <div class="container justify-content-center py-5">
      <div class="row g-5">
        <div class="col-md-4 col-lg-6 col-lg-2">
          <div class="footer-item d-flex flex-column">
            <h4 class="text-white mb-4">Perpustakaan Al-Mumin</h4>
            <p class="text-white">Perpustakaan Al-Mumin menyediakan berbagai layanan dan koleksi buku untuk mendukung kegiatan belajar dan membaca Anda. Kunjungi kami untuk mendapatkan pengalaman membaca yang menyenangkan.</p>
          </div>
        </div>
        <div class="col-md-4 col-lg-6 col-lg-2">
          <div class="footer-item d-flex flex-column">
            <?php foreach ($identitas_app as $item) : ?>
              <h4 class="mb-4 text-white">Info Kontak</h4>
              <a href="" class="text-white"><i class="fa fa-map-marker-alt me-2 text-white"></i> <?= esc($item['alamat_app']) ?></a>
              <a href="" class="text-white"><i class="fas fa-envelope me-2 text-white"></i> <?= esc($item['email_app']) ?></a>
              <a href="" class="text-white"><i class="fas fa-phone me-2 text-white"></i> <?= esc($item['nomor_hp']) ?></a>
            <?php endforeach; ?>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Copyright Start -->
  <div class="container-fluid copyright py-4">
    <div class="container text-center">
      <div class="row g-4 align-items-center">
        <div class="col-12">
          <span class="text-white"><i class="fas fa-copyright text-light me-2"></i>2024 <a href="#" class="text-white">Perpustakaan Al-Mumin</a>, All rights reserved.</span>
        </div>
      </div>
    </div>
  </div>

  <!-- Back to Top -->
  <a href="#" class="btn btn-primary btn-lg-square back-to-top"><i class="fa fa-arrow-up"></i></a>


  <!-- JavaScript Libraries -->
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.4/jquery.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
  <script src="<?= base_url() ?>plugins/wow/wow.min.js"></script>
  <script src="<?= base_url() ?>plugins/easing/easing.min.js"></script>
  <script src="<?= base_url() ?>plugins/waypoints/waypoints.min.js"></script>
  <script src="<?= base_url() ?>plugins/owlcarousel/owl.carousel.min.js"></script>

  <!-- Template Javascript -->
  <script src="<?= base_url() ?>js/main.js"></script>

</body>

</html>