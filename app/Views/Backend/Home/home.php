  <main class="main">

    <!-- Hero Section -->
    <section id="hero" class="hero section dark-background">

      <div class="container">
        <div class="row gy-4">
          <div class="col-lg-5 order-lg-last hero-img" data-aos="zoom-out" data-aos-delay="100">
            <img src="assets/img/logo.png" class="img-fluid animated" alt="">
          </div>
          <div class="col-lg-6 d-flex flex-column justify-content-center" data-aos="fade-in">
            <h1>Selamat Datang di Perpuspus!</h1>
            <p>Jelajahi dunia pengetahuan yang tak terbatas di genggaman tangan Anda. Temukan berbagai buku menarik dan mulailah perjalanan belajar yang seru dan bermanfaat bersama kami.</p>
            <div class="d-flex">
              <a href="user/login-user" class="btn-get-started">Ayo Mulai!</a>
             <!-- <a href="admin/login-admin" class="btn-get-started">Login Admin</a> -->
            </div>
          </div>
        </div>
      </div>

    </section><!-- /Hero Section -->

<!-- About Section -->
<section id="about" class="about section">

  <div class="container">

    <div class="row gy-4">

      <div class="col-lg-6 position-relative align-self-start order-lg-last order-first" data-aos="fade-up" data-aos-delay="200">
        <img src="homeassets/img/about.svg" class="img-fluid" alt="">
        <a href="https://youtu.be/zVgKnfN9i34?si=LYGLg7y9afrFTKns" class="glightbox pulsating-play-btn"></a>
      </div>

      <div class="col-lg-6 content order-last  order-lg-first" data-aos="fade-up" data-aos-delay="100">
        <h3>Tentang Kami</h3>
        <p>
          Perpuspus adalah ruang pengetahuan, inspirasi, dan eksplorasi. Perpustakaan ini bertujuan untuk mendukung pendidikan, penelitian, dan hiburan dengan menyediakan koleksi buku, jurnal, dan sumber daya digital yang lengkap dan terkini.
        </p>
        <ul>
          <li>
            <i class="bi bi-diagram-3"></i>
            <div>
              <h5>Berbagai Sumber Daya yang Tersedia</h5>
              <p>Perpustakaan kami menyediakan berbagai sumber daya yang berguna, termasuk buku, jurnal, dan materi digital lainnya.</p>
            </div>
          </li>
          <li>
            <i class="bi bi-fullscreen-exit"></i>
            <div>
              <h5>Fasilitas Belajar yang Nyaman</h5>
              <p>Fasilitas kami dapat digunakan untuk belajar dengan nyaman dan mendukung semua kebutuhan akademik Anda.</p>
            </div>
          </li>
          <li>
            <i class="bi bi-broadcast"></i>
            <div>
              <h5>Akses ke Koleksi Terbaru</h5>
              <p>Perpustakaan ini memberikan akses ke koleksi buku dan sumber daya digital yang terus diperbarui untuk menunjang pembelajaran Anda.</p>
            </div>
          </li>
        </ul>
      </div>

    </div>

  </div>

</section><!-- /About Section -->

<!-- Features Section -->
<section id="features" class="features section">

  <div class="container">

    <div class="row gy-4 align-items-center features-item">
      <div class="col-md-5 d-flex align-items-center" data-aos="zoom-out" data-aos-delay="100">
        <img src="homeassets/img/features-1.svg" class="img-fluid" alt="">
      </div>
      <div class="col-md-7" data-aos="fade-up" data-aos-delay="100">
        <h3>Keunggulan Kami dalam Memberikan Akses Pengetahuan</h3>
        <p class="fst-italic">
          Kami menyediakan berbagai sumber daya yang dirancang untuk membantu Anda dalam belajar dan berkembang.
        </p>
        <ul>
          <li><i class="bi bi-check"></i><span> Kami menyediakan akses ke buku dan materi pembelajaran terkini.</span></li>
          <li><i class="bi bi-check"></i> <span>Akses ke jurnal dan artikel penelitian terbaru.</span></li>
          <li><i class="bi bi-check"></i> <span>Fasilitas yang nyaman untuk belajar dan berkolaborasi.</span></li>
        </ul>
      </div>
    </div><!-- Features Item -->

    <div class="row gy-4 align-items-center features-item">
  <div class="col-md-5 order-lg-last d-flex align-items-center" data-aos="zoom-out" data-aos-delay="200">
    <img src="homeassets/img/features-2.svg" class="img-fluid" alt="">
  </div>
  <div class="col-md-7" data-aos="fade-up" data-aos-delay="200">
    <h3>Bisa Diakses Dimana Saja dan Kapan Saja</h3>
    <p class="fst-italic">
      Kami memberikan kemudahan untuk mengakses layanan kami kapanpun dan dimanapun Anda berada. 
      Tidak ada batasan waktu atau lokasi, layanan kami selalu siap kapan pun Anda membutuhkannya.
    </p>
    <p>
      Dengan perangkat yang Anda miliki, seperti smartphone, tablet, atau komputer, Anda dapat mengakses semua fitur kami dengan cepat dan mudah, 
      memberikan pengalaman yang nyaman dan efisien tanpa hambatan.
    </p>
  </div>
</div><!-- Features Item -->


  </div>

</section><!-- /Features Section -->


    <!-- Services Section -->
    <section id="services" class="services section light-background">

      <!-- Section Title -->
      <div class="container section-title" data-aos="fade-up">
        <h2>Daftar Buku</h2>
        <p>Jelajahi koleksi buku yang tersedia di perpustakaan kami.</p>
      </div><!-- End Section Title -->


      <div class="container">
    <div class="row gy-4">
      <?php foreach ($bukuList as $buku): ?>
        <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="100">
          <div class="service-item position-relative">
            <div class="icon">
              <i class="bi bi-book" style="color: #0dcaf0;"></i>
            </div>
            <a href="<?= base_url('home/detail/' . sha1($buku['id_buku'])); ?>" class="stretched-link">
  <h3><?= esc($buku['judul_buku']); ?></h3>
</a>
            <p><?= esc($buku['keterangan']); ?></p>
          </div>
        </div><!-- End Service Item -->
      <?php endforeach; ?>
    </div>
  </div>

    </section><!-- /Services Section -->

    <!-- Why Us Section -->
    <section id="why-us" class="why-us section dark-background">

      <!-- Section Title -->
      <div class="container section-title" data-aos="fade-up">
        <h2>Kenapa Memilih Perpuspus?</h2>
        <p>Berikut beberapa alasan mengapa kamu harus meminjam buku di Perpuspus.</p>
      </div><!-- End Section Title -->

      <div class="container">

        <div class="row gy-4">

          <div class="col-lg-4" data-aos="fade-up" data-aos-delay="100">
            <div class="card-item">
              <span>01</span>
              <h4><a href="user/registrasi" class="stretched-link">Proses Pendaftaran yang Mudah</a></h4>
              <p>Daftar dengan mudah dan cepat, hanya dalam beberapa langkah sederhana.</p>
            </div>
          </div><!-- Card Item -->

          <div class="col-lg-4" data-aos="fade-up" data-aos-delay="200">
            <div class="card-item">
              <span>02</span>
              <h4><a href="#services" class="stretched-link">Koleksi Buku yang Lengkap</a></h4>
              <p>Temukan berbagai koleksi buku yang tersedia dan siap untuk kamu pinjam.</p>
            </div>
          </div><!-- Card Item -->

          <div class="col-lg-4" data-aos="fade-up" data-aos-delay="300">
            <div class="card-item">
              <span>03</span>
              <h4><a href="user/login-user" class="stretched-link">Transaksi Peminjaman yang Mudah</a></h4>
              <p>Proses peminjaman dan pengembalian buku yang cepat, praktis, dan tanpa ribet.</p>
            </div>
          </div><!-- Card Item -->

        </div>

      </div>

    </section><!-- /Why Us Section -->

<!-- Stats Section -->
<section id="stats" class="stats section dark-background">

  <div class="container" data-aos="fade-up" data-aos-delay="100">

    <div class="row gy-4">

      <!-- Jumlah Anggota -->
      <div class="col-lg-3 col-md-6">
        <div class="stats-item">
          <i class="bi bi-people"></i>
          <span data-purecounter-start="0" data-purecounter-end="<?= $jumlahAnggota; ?>" data-purecounter-duration="1" class="purecounter"></span>
          <p><strong>Jumlah Anggota</strong> <span>Total anggota terdaftar</span></p>
        </div>
      </div><!-- End Stats Item -->

      <!-- Jumlah Buku -->
      <div class="col-lg-3 col-md-6">
        <div class="stats-item">
          <i class="bi bi-journal-bookmark"></i>
          <span data-purecounter-start="0" data-purecounter-end="<?= $jumlahBuku; ?>" data-purecounter-duration="1" class="purecounter"></span>
          <p><strong>Jumlah Buku</strong> <span>Total koleksi buku</span></p>
        </div>
      </div><!-- End Stats Item -->

      <!-- Jumlah Kategori -->
      <div class="col-lg-3 col-md-6">
        <div class="stats-item">
          <i class="bi bi-grid"></i>
          <span data-purecounter-start="0" data-purecounter-end="<?= $jumlahKategori; ?>" data-purecounter-duration="1" class="purecounter"></span>
          <p><strong>Jumlah Kategori</strong> <span>Kategori buku tersedia</span></p>
        </div>
      </div><!-- End Stats Item -->

      <!-- Jumlah Rak -->
      <div class="col-lg-3 col-md-6">
        <div class="stats-item">
          <i class="bi bi-bookshelf"></i>
          <span data-purecounter-start="0" data-purecounter-end="<?= $jumlahRak; ?>" data-purecounter-duration="1" class="purecounter"></span>
          <p><strong>Jumlah Rak</strong> <span>Rak buku terorganisir</span></p>
        </div>
      </div><!-- End Stats Item -->

    </div>

  </div>

</section><!-- /Stats Section -->


    <!-- Testimonials Section -->
    <section id="testimonials" class="testimonials section light-background">

      <!-- Section Title -->
      <div class="container section-title" data-aos="fade-up">
        <h2>Testimoni Pengunjung</h2>
        <p>Simak pendapat mereka tentang perpustakaan kami.</p>
      </div><!-- End Section Title -->

      <div class="container" data-aos="fade-up" data-aos-delay="100">

        <div class="swiper init-swiper">
          <script type="application/json" class="swiper-config">
            {
              "loop": true,
              "speed": 600,
              "autoplay": {
                "delay": 5000
              },
              "slidesPerView": "auto",
              "pagination": {
                "el": ".swiper-pagination",
                "type": "bullets",
                "clickable": true
              }
            }
          </script>
          <div class="swiper-wrapper">

            <div class="swiper-slide">
              <div class="testimonial-item">
                <div class="row gy-4 justify-content-center">
                  <div class="col-lg-6">
                    <div class="testimonial-content">
                      <p>
                        <i class="bi bi-quote quote-icon-left"></i>
                        <span>Perpustakaan ini sangat membantu saya dalam menemukan berbagai sumber informasi dengan mudah. Desain website yang sederhana dan mudah digunakan membuat saya nyaman untuk mencari buku-buku yang saya butuhkan. Saya juga senang dengan fitur peminjaman online yang membuat proses pinjam buku jadi lebih praktis. Terima kasih, Perpuspus!</span>
                        <i class="bi bi-quote quote-icon-right"></i>
                      </p>
                      <h3>Fitra Lesmana</h3>
                      <h4>15220217</h4>
                      <div class="stars">
                        <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i>
                      </div>
                    </div>
                  </div>
                  <div class="col-lg-2 text-center">
                    <img src="homeassets/img/testimonials/fitra.jpg" class="img-fluid testimonial-img" alt="">
                  </div>
                </div>
              </div>
            </div><!-- End testimonial item -->

            <div class="swiper-slide">
              <div class="testimonial-item">
                <div class="row gy-4 justify-content-center">
                  <div class="col-lg-6">
                    <div class="testimonial-content">
                      <p>
                        <i class="bi bi-quote quote-icon-left"></i>
                        <span>Web ini membantu saya agar mempermudah meminjam buku pada perpustakaan tanpa harus susah payah mencari sendiri satu persatu disetiap pada saat diperpustakaan.</span>
                        <i class="bi bi-quote quote-icon-right"></i>
                      </p>
                      <h3>Fajri Alfaiz</h3>
                      <h4>15220244r</h4>
                      <div class="stars">
                        <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i>
                      </div>
                    </div>
                  </div>
                  <div class="col-lg-2 text-center">
                    <img src="homeassets/img/testimonials/cikon.jpg" class="img-fluid testimonial-img" alt="">
                  </div>
                </div>
              </div>
            </div><!-- End testimonial item -->

          </div>
          <div class="swiper-pagination"></div>
        </div>

      </div>

    </section><!-- /Testimonials Section -->

    <!-- Team Section -->
    <section id="team" class="team section">

      <!-- Section Title -->
      <div class="container section-title" data-aos="fade-up">
        <h2>Kelompok Kami</h2>
        <p>Perkenalkan, ini adalah anggota kelompok kami.</p>
      </div><!-- End Section Title -->

      <div class="container">

        <div class="row gy-5">



          <div class="col-lg-4 col-md-6 member" data-aos="fade-up" data-aos-delay="200">
            <div class="member-img">
              <img src="homeassets/img/team/hamid.jpeg" class="img-fluid" alt="">
              <div class="social">
                <a href="https://wa.me/6282211367258"><i class="bi bi-whatsapp"></i></a>
                <a href="#"><i class="bi bi-instagram"></i></a>
                <a href="#"><i class="bi bi-tiktok"></i></a>
                <a href="#"><i class="bi bi-youtube"></i></a>
              </div>
            </div>
            <div class="member-info text-center">
              <h4>Abdul Hamid Musawir</h4>
              <span>15230020</span>
              <p>Jangan Lupa Senyum</p>
            </div>
          </div><!-- End Team Member -->

          <div class="col-lg-4 col-md-6 member" data-aos="fade-up" data-aos-delay="300">
            <div class="member-img">
              <img src="homeassets/img/team/Dimas.jpeg" class="img-fluid" alt="">
              <div class="social">
                <a href="https://wa.me/62895332196341"><i class="bi bi-whatsapp"></i></a>
                <a href="https://www.instagram.com/arsya_085/"><i class="bi bi-instagram"></i></a>
                <a href="#"><i class="bi bi-tiktok"></i></a>
                <a href="#"><i class="bi bi-youtube"></i></a>
              </div>
            </div>
            <div class="member-info text-center">
              <h4>Dimas Arsya Maulana</h4>
              <span>15230195</span>
              <p>Hidup Cuma Sekali, Sekalianya Hidup Jadi WNI </p>
            </div>
          </div><!-- End Team Member -->

        <div class="col-lg-4 col-md-6 member" data-aos="fade-up" data-aos-delay="300">
            <div class="member-img">
              <img src="homeassets/img/team/barok.jpg" class="img-fluid" alt="">
              <div class="social">
                <a href="https://wa.me/6281292517020"><i class="bi bi-whatsapp"></i></a>
                <a href="https://www.instagram.com/gapskie_id/"><i class="bi bi-instagram"></i></a>
                <a href="#"><i class="bi bi-tiktok"></i></a>
                <a href="#"><i class="bi bi-youtube"></i></a>
              </div>
            </div>
            <div class="member-info text-center">
              <h4>Rizky Mubarok</h4>
              <span>15220402</span>
              <p>Lakukanlah yang terbaik untuk saat ini, Hasil akan mengikuti </p>
            </div>
          </div><!-- End Team Member -->

          <div class="col-lg-4 col-md-6 member" data-aos="fade-up" data-aos-delay="300">
            <div class="member-img">
              <img src="homeassets/img/team/Agil.jpeg" class="img-fluid" alt="">
              <div class="social">
                <a href="https://wa.me/6289514461882"><i class="bi bi-whatsapp"></i></a>
                <a href="https://www.instagram.com/4gilsss/"><i class="bi bi-instagram"></i></a>
                <a href="#"><i class="bi bi-tiktok"></i></a>
                <a href="#"><i class="bi bi-youtube"></i></a>
              </div>
            </div>
            <div class="member-info text-center">
              <h4>Agil Aqshol Mahenda</h4>
              <span>15230212</span>
              <p>Ora Udud Paru Paru Ora Smile </p>
            </div>
          </div><!-- End Team Member -->

          <div class="col-lg-4 col-md-6 member" data-aos="fade-up" data-aos-delay="300">
            <div class="member-img">
              <img src="homeassets/img/team/Nabiel.jpeg" class="img-fluid" alt="">
              <div class="social">
                <a href="https://wa.me/6285951348327"><i class="bi bi-whatsapp"></i></a>
                <a href="https://www.instagram.com/kiritokaxuya/"><i class="bi bi-instagram"></i></a>
                <a href="#"><i class="bi bi-tiktok"></i></a>
                <a href="#"><i class="bi bi-youtube"></i></a>
              </div>
            </div>
            <div class="member-info text-center">
              <h4>Muhammad Nabiel Alfarizi</h4>
              <span>15230240</span>
              <p>Dunia Adalah Sebuah Cermin Bagi Pikiran Kita Sendiri</p>
            </div>
          </div><!-- End Team Member -->

        </div>
        
      </div>

    </section><!-- /Team Section -->

    <!-- Clients Section -->
    <section id="clients" class="clients section light-background">

      <div class="container" data-aos="fade-up" data-aos-delay="100">

        <div class="row g-0 clients-wrap">

          <div class="col-xl-3 col-md-4 client-logo">
            <img src="assets/img/logo.png" class="img-fluid" alt="">
          </div><!-- End Client Item -->

          <div class="col-xl-3 col-md-4 client-logo">
            <img src="homeassets/img/clients/php.svg" class="img-fluid" alt="">
          </div><!-- End Client Item -->

          <div class="col-xl-3 col-md-4 client-logo">
            <img src="homeassets/img/clients/codeigniter.png" class="img-fluid" alt="">
          </div><!-- End Client Item -->

          <div class="col-xl-3 col-md-4 client-logo">
            <img src="homeassets/img/clients/lanjiao.png" class="img-fluid" alt="">
          </div><!-- End Client Item -->

          <div class="col-xl-3 col-md-4 client-logo">
            <img src="homeassets/img/clients/bsi.png" class="img-fluid" alt="">
          </div><!-- End Client Item -->

          <div class="col-xl-3 col-md-4 client-logo">
            <img src="homeassets/img/clients/vscode.svg" class="img-fluid" alt="">
          </div><!-- End Client Item -->

          <div class="col-xl-3 col-md-4 client-logo">
            <img src="homeassets/img/clients/xampp.svg" class="img-fluid" alt="">
          </div><!-- End Client Item -->

          <div class="col-xl-3 col-md-4 client-logo">
            <img src="homeassets/img/clients/bootstrap.svg" class="img-fluid" alt="">
          </div><!-- End Client Item -->

        </div>

      </div>

    </section><!-- /Clients Section -->

    <!-- Contact Section -->
    <section id="contact" class="contact section">

      <!-- Section Title -->
      <div class="container section-title" data-aos="fade-up">
        <h2>Kontak Kami</h2>
        <p>Silahkan hubungi kami untuk memberikan saran, kritik, atau pertanyaan.</p>
      </div><!-- End Section Title -->

      <div class="container" data-aos="fade" data-aos-delay="100">

        <div class="row gy-4">

          <div class="col-lg-4">
            <div class="info-item d-flex" data-aos="fade-up" data-aos-delay="200">
              <i class="bi bi-geo-alt flex-shrink-0"></i>
              <div>
                <h3>Alamat</h3>
                <p>Jl. Margonda No.8, Pondok Cina, Kecamatan Beji, Kota Depok, Jawa Barat 16424</p>
              </div>
            </div><!-- End Info Item -->

            <div class="info-item d-flex" data-aos="fade-up" data-aos-delay="300">
              <i class="bi bi-telephone flex-shrink-0"></i>
              <div>
                <h3>Telepon</h3>
                <p>(021) 78893140</p>
              </div>
            </div><!-- End Info Item -->

            <div class="info-item d-flex" data-aos="fade-up" data-aos-delay="400">
              <i class="bi bi-envelope flex-shrink-0"></i>
              <div>
                <h3>Email</h3>
                <p>perpuspus.id@gmail.com</p>
              </div>
            </div><!-- End Info Item -->

          </div>

          <div class="col-lg-8">
            <form action="forms/contact.php" method="post" class="php-email-form" data-aos="fade-up" data-aos-delay="200">
              <div class="row gy-4">

                <div class="col-md-6">
                  <input type="text" name="name" class="form-control" placeholder="Nama Anda" required="">
                </div>

                <div class="col-md-6 ">
                  <input type="email" class="form-control" name="email" placeholder="Email Anda" required="">
                </div>

                <div class="col-md-12">
                  <input type="text" class="form-control" name="subject" placeholder="Subjek" required="">
                </div>

                <div class="col-md-12">
                  <textarea class="form-control" name="message" rows="6" placeholder="Pesan" required=""></textarea>
                </div>

                <div class="col-md-12 text-center">

                  <button type="submit">Kirim Pesan</button>
                </div>

              </div>
            </form>
          </div><!-- End Contact Form -->

        </div>

      </div>

    </section><!-- /Contact Section -->

  </main>

</body>

</html>