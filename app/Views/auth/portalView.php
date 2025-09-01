<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <title>Terapia - Physical Therapy Website Template</title>
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <meta content="" name="keywords">
  <meta content="" name="description">

  <!-- Google Web Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;500;600&family=Playfair+Display:wght@400;500;600&display=swap" rel="stylesheet">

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
  <style>
    .role-box {
      display: flex;
      justify-content: center;
      align-items: center;
      height: 80vh;
      text-align: center;
    }

    .role-card {
      border: 1px solid #007bff;
      border-radius: 10px;
      padding: 20px;
      max-width: 400px;
      width: 100%;
    }

    .role-btn {
      display: block;
      width: 100%;
      margin-bottom: 10px;
      padding: 10px;
      border: 1px solid #007bff;
      border-radius: 5px;
      color: #007bff;
      text-decoration: none;
      font-weight: bold;
    }

    .role-btn:hover {
      background-color: #007bff;
      color: #fff;
    }

    .role-back {
      margin-top: 15px;
    }

    .role-back a {
      text-decoration: none;
      color: #007bff;
      font-weight: bold;
    }
  </style>
</head>

<body>
  <!-- Navbar & Hero Start -->
  <div class="container-fluid position-relative p-0">
    <nav class="navbar navbar-expand-lg navbar-light bg-white px-4 px-lg-5 py-3 py-lg-0">
      <a href="index.html" class="navbar-brand p-0">
        <h1 class="text-primary m-0"><i class="fas fa-star-of-life me-3"></i>Terapia</h1>
      </a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
        <span class="fa fa-bars"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarCollapse">
        <div class="navbar-nav ms-auto py-0">
          <a href="#" class="nav-item nav-link active">Home</a>
          <a href="#tes" class="nav-item nav-link">About</a>
          <a href="service.html" class="nav-item nav-link">Services</a>
          <div class="nav-item dropdown">
            <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">Pages</a>
            <div class="dropdown-menu m-0">
              <a href="appointment.html" class="dropdown-item">Appointment</a>
              <a href="feature.html" class="dropdown-item">Features</a>
              <a href="blog.html" class="dropdown-item">Our Blog</a>
              <a href="team.html" class="dropdown-item">Our Team</a>
              <a href="testimonial.html" class="dropdown-item">Testimonial</a>
              <a href="404.html" class="dropdown-item">404 Page</a>
            </div>
          </div>
          <a href="contact.html" class="nav-item nav-link">Contact Us</a>
        </div>
        <a href="<?= base_url("auth/portal") ?>/" class="btn btn-primary rounded-pill text-white py-2 px-4 flex-wrap flex-sm-shrink-0">LOGIN</a>
      </div>
    </nav>
  </div>
  <!-- Navbar & Hero End -->

  <!-- Role Box Start -->
  <div class="role-box">
    <div class="role-card">
      <p class="text-lg font-weight-bold text-black">Silahkan Pilih Role Anda</p>
      <a href="<?= base_url("/login/anggota") ?>" class="role-btn">
        Anggota
      </a>
      <a href="<?= base_url("/login/admin") ?>" class="role-btn">
        Admin
      </a>
      <div class="role-back">
        <a href="<?= base_url('/') ?>">Kembali</a>
      </div>
    </div>
  </div>
  <!-- Role Box End -->

  <!-- Footer Start -->
  <div class="container-fluid footer wow fadeIn" data-wow-delay="0.2s">
    <div class="container">
      <div class="row g-5">
        <div class="col-md-6 col-lg-6 col-xl-3">
          <div class="footer-item d-flex flex-column">
            <h4 class="text-white mb-4"><i class="fas fa-star-of-life me-3"></i>Terapia</h4>
            <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Delectus dolorem impedit eos autem dolores laudantium quia, qui similique
            </p>
          </div>
        </div>
        <div class="col-md-6 col-lg-6 col-xl-3">
          <div class="footer-item d-flex flex-column">
            <h4 class="mb-4 text-white">Contact Info</h4>
            <a href=""><i class="fa fa-map-marker-alt me-2"></i> 123 Street, New York, USA</a>
            <a href=""><i class="fas fa-envelope me-2"></i> info@example.com</a>
            <a href=""><i class="fas fa-envelope me-2"></i> info@example.com</a>
            <a href=""><i class="fas fa-phone me-2"></i> +012 345 67890</a>
            <a href="" class="mb-3"><i class="fas fa-print me-2"></i> +012 345 67890</a>
          </div>
        </div>
      </div>
    </div>
  </div>
  <!-- Footer End -->

  <!-- Copyright Start -->
  <div class="container-fluid copyright py-4">
    <div class="container">
      <div class="row g-4 align-items-center">
        <div class="col-md-6 text-center text-md-start mb-md-0">
          <span class="text-white"><a href="#"><i class="fas fa-copyright text-light me-2"></i>Your Site Name</a>, All right reserved.</span>
        </div>
        <div class="col-md-6 text-center text-md-end text-white">
          Designed By <a class="border-bottom" href="https://htmlcodex.com">HTML Codex</a> Distributed By <a class="border-bottom" href="https://themewagon.com">ThemeWagon</a>
        </div>
      </div>
    </div>
  </div>
  <!-- Copyright End -->

  <!-- Back to Top -->
  <a href="#" class="btn btn-primary btn-lg-square back-to-top"><i class="fa fa-arrow-up"></i></a>

  <!-- JavaScript Libraries -->
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.4/jquery.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
  <script src="<?= base_url() ?>/plugins/wow/wow.min.js"></script>
  <script src="<?= base_url() ?>/plugins/easing/easing.min.js"></script>
  <script src="<?= base_url() ?>/plugins/waypoints/waypoints.min.js"></script>
  <script src="<?= base_url() ?>/plugins/owlcarousel/owl.carousel.min.js"></script>

  <!-- Template Javascript -->
  <script src="<?= base_url() ?>/js/main.js"></script>
</body>

</html>