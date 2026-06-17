<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title>Perpuspus</title>
  <meta name="description" content="">
  <meta name="keywords" content="">

  <!-- Favicons -->
  <link href="../../assets/img/logo.png" rel="icon">
  <link href="../../assets/img/logo.png" rel="apple-touch-icon">

  <!-- Fonts -->
  <link href="https://fonts.googleapis.com" rel="preconnect">
  <link href="https://fonts.gstatic.com" rel="preconnect" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Raleway:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">

  <!-- Vendor CSS Files -->
  <link href="../../homeassets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="../../homeassets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
  <link href="../../homeassets/vendor/aos/aos.css" rel="stylesheet">
  <link href="../../homeassets/vendor/glightbox/css/glightbox.min.css" rel="stylesheet">
  <link href="../../homeassets/vendor/swiper/swiper-bundle.min.css" rel="stylesheet">

  <!-- Main CSS File -->
  <link href="../../homeassets/css/main.css" rel="stylesheet">

</head>

<body class="index-page">

  <header id="header" class="header d-flex align-items-center sticky-top">
    <div class="container-fluid container-xl position-relative d-flex align-items-center justify-content-between">

      <a href="home" class="logo d-flex align-items-center">
        <img src="../../assets/img/logo.png" alt="">
         <h1 class="sitename">Perpuspus</h1>
      </a>

      <nav id="navmenu" class="navmenu">
        <ul>
          <li><a href="home">Home</a></li>
          <li><a href="home">Tentang Kami</a></li>
          <li><a href="home" class="active">Daftar Buku</a></li>
          <li><a href="home">Kelompok</a></li>
          <li><a href="home">Kontak</a></li>
        </ul>
        <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>
      </nav>

    </div>
  </header>

<body class="book-details-page">

  <main class="main">

    <!-- Page Title -->
    <div class="page-title dark-background">
      <div class="container d-lg-flex justify-content-between align-items-center">
        <h1 class="mb-2 mb-lg-0">Detail Buku</h1>
        <nav class="breadcrumbs">
          <ol>
            <li><a href="<?= base_url(); ?>">Home</a></li>
            <li><a href="<?= base_url('#services'); ?>">Detail Buku</a></li>
            <li class="current"><?= esc($buku['judul_buku']); ?></li>
          </ol>
        </nav>
      </div>
    </div><!-- End Page Title -->

<!-- Book Details Section -->
<section id="book-details" class="book-details section">
  <div class="container">
    <div class="row gy-4">
    
      <!-- Book Details Sidebar (Modified Size) -->
      <div class="col-lg-4" data-aos="fade-up" data-aos-delay="100">
        <div class="book-cover">
          <!-- Reduce the size of the cover book -->
          <img src="<?= base_url('assets/Cover_buku/' . $buku['cover_buku']); ?>" alt="<?= esc($buku['judul_buku']); ?>" class="img-fluid" style="max-width: 75%; height: auto;">
        </div>
      </div>

      <!-- Book Details Main Content -->
<div class="col-lg-8" data-aos="fade-up" data-aos-delay="200">
  <!-- Display Title and Year together -->
  <h3><?= esc($buku['judul_buku']); ?> (<?= esc($buku['tahun']); ?>)</h3>

  <!-- Book Information Below the Title -->
  <div class="book-info mt-4">
    <h4>Informasi Buku</h4>
    <table class="table table-borderless">
      <tr><td><h6>Pengarang</h6></td><td>:</td><td><h6><?= $buku['pengarang'] ?? 'Data tidak tersedia'; ?></h6></td></tr>
      <tr><td><h6>Penerbit</h6></td><td>:</td><td><h6><?= $buku['penerbit'] ?? 'Data tidak tersedia'; ?></h6></td></tr>
      <tr><td><h6>Kategori</h6></td><td>:</td><td><h6><?= $buku['nama_kategori'] ?? 'Data tidak tersedia'; ?></h6></td></tr>
      <tr>
          <td><h6>Harga Buku</h6></td>
          <td>:</td>
          <td>
              <h6 class="fw-bold text-success">
                  Rp <?= isset($buku['harga_buku']) ? number_format($buku['harga_buku'], 0, ',', '.') : '0'; ?>
              </h6>
          </td>
      </tr>
    </table>
  </div>

  <!-- Book Description Below Information -->
  <h4>Keterangan</h4>
  <tr><h6><?= $buku['keterangan'] ?? 'Data tidak tersedia'; ?></h6></td></tr>
</div>



  </main>

</body>

<footer id="footer" class="footer dark-background">

<div class="container footer-top">
  <div class="row gy-4">
    <div class="col-lg-4 col-md-6 footer-about">
      <a href="home" class="logo d-flex align-items-center">
        <span class="sitename">Perpuspus</span>
      </a>
      <div class="footer-contact pt-3">
        <p>Jl. Margonda No.8, Pondok Cina, Kecamatan Beji</p>
        <p>Kota Depok, Jawa Barat 16424</p>
        <p class="mt-3"><strong>Telepon:</strong> <span>(021) 78893140</span></p>
        <p><strong>Email:</strong> <span>perpuspus.id@gmail.com</span></p>
      </div>
      <div class="social-links d-flex mt-4">
        <a href=""><i class="bi bi-whatsapp"></i></a>
        <a href=""><i class="bi bi-instagram"></i></a>
        <a href=""><i class="bi bi-tiktok"></i></a>
        <a href=""><i class="bi bi-youtube"></i></a>
      </div>
    </div>

    <div class="col-lg-2 col-md-3 footer-links">
      <h4>Beranda</h4>
      <ul>
        <li><a href="home">Home</a></li>
        <li><a href="home">Tentang Kami</a></li>
        <li><a href="home">Daftar Buku</a></li>
        <li><a href="home">Kelompok</a></li>
        <li><a href="home">Kontak</a></li>
      </ul>
    </div>

    <div class="col-lg-2 col-md-3 footer-links">
      <h4>Layanan</h4>
      <ul>
        <li><a href="user/login-user">Detail Buku</a></li>
        <li><a href="user/login-user">Peminjaman Buku</a></li>
        <li><a href="user/login-user">Pengembalian Buku</a></li>
        <li><a href="user/login-user">Pembayaran Denda</a></li>
      </ul>
    </div>

    <div class="col-lg-4 col-md-12 footer-newsletter">
      <h4>Berlangganan Informasi</h4>
      <p>Masukkan email anda untuk mendapatkan informasi lebih banyak tentang perpustakaan kami</p>
      <form action="" method="post" class="php-email-form">
        <div class="newsletter-form"><input type="email" name="email"><input type="submit" value="Subscribe"></div>
        <div class="loading">Loading</div>
        <div class="error-message"></div>
        <div class="sent-message">Your subscription request has been sent. Thank you!</div>
      </form>
    </div>

  </div>
</div>

<div class="container copyright text-center mt-4">
  <p>© <span>Copyright</span><strong class="px-1 sitename">Perpuspus</strong><span>All Rights Reserved</span></p>
</div>

</footer>

<!-- Scroll Top -->
<a href="#" id="scroll-top" class="scroll-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>

<!-- Preloader -->
<div id="preloader"></div>

<!-- Vendor JS Files -->
<script src="../../homeassets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="../../homeassets/vendor/php-email-form/validate.js"></script>
<script src="../../homeassets/vendor/aos/aos.js"></script>
<script src="../../homeassets/vendor/glightbox/js/glightbox.min.js"></script>
<script src="../../homeassets/vendor/purecounter/purecounter_vanilla.js"></script>
<script src="../../homeassets/vendor/imagesloaded/imagesloaded.pkgd.min.js"></script>
<script src="../../homeassets/vendor/isotope-layout/isotope.pkgd.min.js"></script>
<script src="../../homeassets/vendor/swiper/swiper-bundle.min.js"></script>

<!-- Main JS File -->
<script src="../../homeassets/js/main.js"></script>