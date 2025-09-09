<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title>Air Panas Desa Tambosupa</title>
  <meta name="description" content="">
  <meta name="keywords" content="">

  <!-- Favicons -->
  <link href="assets/img/logo.png" rel="icon">
  <link href="assets/img/apple-touch-icon.png" rel="apple-touch-icon">

  <!-- Fonts -->
  <link href="https://fonts.googleapis.com" rel="preconnect">
  <link href="https://fonts.gstatic.com" rel="preconnect" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Raleway:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">

  <!-- Vendor CSS Files -->
  <link href="{{asset('assets/vendor/bootstrap/css/bootstrap.min.css')}}" rel="stylesheet">
  <link href="{{asset('assets/vendor/bootstrap-icons/bootstrap-icons.css')}}" rel="stylesheet">
  <link href="{{asset('assets/vendor/aos/aos.css')}}" rel="stylesheet">
  <link href="{{asset('assets/vendor/glightbox/css/glightbox.min.css')}}" rel="stylesheet">
  <link href="{{asset('assets/vendor/swiper/swiper-bundle.min.css')}}" rel="stylesheet">

  <!-- Main CSS File -->
  <link href="{{asset('assets/css/main.css')}}" rel="stylesheet">

  <!-- =======================================================
  * Template Name: Squadfree
  * Template URL: https://bootstrapmade.com/squadfree-free-bootstrap-template-creative/
  * Updated: Aug 07 2024 with Bootstrap v5.3.3
  * Author: BootstrapMade.com
  * License: https://bootstrapmade.com/license/
  ======================================================== -->
</head>

<body class="index-page">

  <header id="header" class="header d-flex align-items-center fixed-top">
    <div class="container-fluid container-xl position-relative d-flex align-items-center justify-content-between">

      <a href="index.html" class="logo d-flex align-items-center">
        <!-- Uncomment the line below if you also wish to use an image logo -->
        <!-- <img src="assets/img/logo.png" alt=""> -->
        <h1 class="sitename">Wisata Air Panas Tambosupa</h1>
      </a>

      <nav id="navmenu" class="navmenu">
        <ul>
          <li><a href="#hero" class="active">Beranda</a></li>
          <li><a href="#sejarah">Sejarah</a></li>
          <li><a href="#about">Daya Tarik</a></li>
          <li><a href="#services">Fasilitas</a></li>
          <li><a href="#galeri">Galeri</a></li>
          </li>
          <li><a href="#contact">Contact</a></li>
        </ul>
        <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>
      </nav>

    </div>
  </header>

  <main class="main">

    <!-- Hero Section -->
    <section id="hero" class="hero section accent-background">

      <img src="{{asset('storage/'.$banner->image)}}" alt="" data-aos="fade-in">

      <div class="container text-center" data-aos="fade-up" data-aos-delay="100">
        <h2>{{ $banner->header }}</h2>
        <p>{{ $banner->description }}</p>
        <a href="#sejarah" class="btn-scroll" title="Scroll Down"><i class="bi bi-chevron-down"></i></a>
      </div>

    </section><!-- /Hero Section -->

    <!-- sejarah Section -->
    <section id="sejarah" class="services section">

      <!-- Section Title -->
      <div class="container section-title" data-aos="fade-up" data-aos-delay="200">
        <h2>Sejarah</h2>
        <p>Sejarah Wisata Air Panas Tambosupa</p>
      </div><!-- End Section Title -->

      <div class="container">
        <div class="row align-items-center" data-aos="fade-up" data-aos-delay="200">
                    <div class="col-lg-6">
                        <div class="sejarah-text " style="text-align: justify;">
                            <p>{!! str($sejarah->content)->markdown()->sanitizeHtml() !!}</p>

                        </div>
                    </div>
                    <div class="col-lg-6 mb-4 mb-lg-0">
                        <img style="max-height: 450px;" src="{{ asset('storage/' . $sejarah->image) }}"
                             alt="Air Panas Tambosupa" class="img-fluid rounded">
                    </div>

                </div>

      </div>

    </section><!-- /Services Section -->

    <!-- Daya Tarik Section -->
    <section class="section-gap info-area light-background services section" id="about">
      <div class="container">
        <div class="row d-flex justify-content-center">
          <div class="menu-content pb-40 col-lg-8">
            <div class="container section-title" data-aos="fade-up">
              <h2 class="mb-10">Kenapa Harus Air Panas Tambosupa?</h2>
              <p>Destinasi wisata alami yang menenangkan, sehat, dan penuh pengalaman berkesan.</p>
            </div>
          </div>
        </div>
        <div class="single-info row mt-3" data-aos="fade-up" data-aos-delay="200">
          <div class="col-lg-6 col-md-12 mt-12 text-center no-padding info-left">
            <div class="info-thumb">
              <img src="{{ asset('storage/' . $dayaTarik->image) }}" class="img-fluid rounded" alt="Air Panas Tambosupa">
            </div>
          </div>
          <div class="col-lg-6 col-md-12 no-padding info-right" data-aos="fade-up" data-aos-delay="200">
            <div class="info-content ">
              <h2 class="pb-5">{{$dayaTarik->subtitle}}</h2>
                {!! str($dayaTarik->description)->markdown()->sanitizeHtml() !!}
            </div>
          </div>
        </div>
      </div>
    </section>



    <!-- Services Section -->
    <section id="services" class="services section">

      <!-- Section Title -->
      <div class="container section-title" data-aos="fade-up">
        <h2>Fasilitas</h2>
        <p>Fasilitas yang tersedia di Wisata Air Panas Tambosupa</p>
      </div><!-- End Section Title -->

      <div class="container">

        <div class="row gy-4" data-aos="fade-up" data-aos-delay="200">
            @foreach ($facilities as $facility)
                <div class=" col-md-6 d-flex align-items-stretch" data-aos="fade-up" data-aos-delay="100">
                    <div class="card h-300 w-100" >
                    <img src="{{ asset('storage/' . $facility->image) }}" class="card-img-top" alt="...">
                    <div class="card-body">
                        <h5 class="card-title fw-bold">{{ $facility->name }}</h5>
                        <p class="card-text">{{ $facility->deskripsi }}</p>
                    </div>
                    </div>
                </div><!-- End Service Item -->
            @endforeach

        </div>

      </div>

    </section><!-- /Services Section -->


    <!-- Portfolio Section -->
    <section id="galeri" class="portfolio section light-background">

      <!-- Section Title -->
      <div class="container section-title" data-aos="fade-up">
        <h2>Galeri</h2>
        <p>Kumpulan foto-foto indah wisata Air Panas Desa Tambosupa.</p>
      </div><!-- End Section Title -->

      <div class="container">

        <div class="isotope-layout" data-default-filter="*" data-layout="masonry" data-sort="original-order">

          <div class="row gy-4 isotope-container" data-aos="fade-up" data-aos-delay="200">
            @foreach ($galeries as $galery )
                 <div class="col-lg-4 col-md-6 portfolio-item isotope-item">
                    <img src="{{ asset('storage/' . $galery->image) }}" class="img-fluid border shadow-sm " alt="">
                    <div class="portfolio-info">
                        <h4>{{ $galery->title }}</h4>
                        <a href="{{ asset('storage/' . $galery->image) }}" title="{{ $galery->title }}" data-gallery="portfolio-gallery-branding" class="glightbox preview-link"><i class="bi bi-zoom-in"></i></a>
                    </div>
                </div><!-- End Portfolio Item -->
            @endforeach
        </div>

      </div>

    </section><!-- /Portfolio Section -->


    {{-- <section id="services" class="services section">

      <!-- Section Title -->
      <div class="container section-title" data-aos="fade-up">
        <h2>Artikel</h2>
        <p>Artikel terbaru mengenai Wisata Air Panas Tambosupa</p>
      </div><!-- End Section Title -->

      <div class="container">

        <div class="row" data-aos="fade-up" data-aos-delay="200">
             <div class="col-lg-6 mb-4">
                <div class="news-card main-news" style="background-image: url('{{ asset('storage/' . $artikel->image) }}')" onclick="openNews(1)">
                    {{-- <span class="badge-category">Pelatihan</span> --}}
                    <div class="news-content">
                        <h3 class="news-title">{{$artikel->title}}</h3>
                        <div class="news-date">
                            <i class="fas fa-calendar-alt"></i>
                            {{ $artikel->created_at->format('F d, Y') }}
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="row">
                    <!-- News 2 -->
                    <div class="col-6 mb-3">
                        <div class="news-card secondary-news news-2" onclick="openNews(2)">
                            <span class="badge-category">Pelantikan</span>
                            <div class="news-content">
                                <h4 class="news-title">Pelantikan Ketua, Wakil Ketua, dan Pengurus HIMATRIL FT-UHO Periode 2025 Resmi Digelar</h4>
                                <div class="news-date">
                                    <i class="fas fa-calendar-alt"></i>
                                    June 26, 2025
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- News 3 -->
                    <div class="col-6 mb-3">
                        <div class="news-card secondary-news news-3" onclick="openNews(3)">
                            <span class="badge-category">Event</span>
                            <div class="news-content">
                                <h4 class="news-title">FONTAIN 2025: HIMATRIL FT-UHO Cetak Regenerasi Berkarakter, Visioner, dan Intelektual</h4>
                                <div class="news-date">
                                    <i class="fas fa-calendar-alt"></i>
                                    June 26, 2025
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        </div>
      </div>

    </section><!-- /Services Section --> --}}


<section id="contact" class="contact section">

      <!-- Section Title -->
      <div class="container section-title aos-init aos-animate" data-aos="fade-up">
        <h2>Kontak</h2>
        <p>Hubungi Kami melalui Kontak yang tertera dan berikan kami masukan. Terima Kasih.</p>
      </div><!-- End Section Title -->

      <div class="container aos-init aos-animate" data-aos="fade-up" data-aos-delay="100">

        <div class="row gy-4">

          <div class="col-lg-5">

            <div class="info-wrap">
              <div class="info-item d-flex" data-aos="fade-up" data-aos-delay="200">
                <i class="bi bi-geo-alt flex-shrink-0"></i>
                <div>
                  <h3>Alamat</h3>
                  <p>{{ $contact->alamat }}</p>
                </div>
              </div>
              <!-- End Info Item -->

              <div class="info-item d-flex " data-aos="fade-up" data-aos-delay="300">
                <i class="bi bi-telephone flex-shrink-0"></i>
                <div>
                  <h3>Nomor Telepon</h3>
                  <p>{{ $contact->nomor_telepon }}</p>
                </div>
              </div><!-- End Info Item -->

              <div class="info-item d-flex" data-aos="fade-up" data-aos-delay="400">
                <i class="bi bi-envelope flex-shrink-0"></i>
                <div>
                  <h3>Email </h3>
                  <p>{{ $contact->email }}</p>
                </div>
              </div><!-- End Info Item -->

              <!--<iframe src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d48389.78314118045!2d-74.006138!3d40.710059!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x89c25a22a3bda30d%3A0xb89d1fe6bc499443!2sDowntown%20Conference%20Center!5e0!3m2!1sen!2sus!4v1676961268712!5m2!1sen!2sus" frameborder="0" style="border:0; width: 100%; height: 270px;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>-->
            </div>
          </div>

          <div class="col-lg-7">
            <form action="forms/contact.php" method="post" class="php-email-form aos-init aos-animate" data-aos="fade-up" data-aos-delay="200">
              <div class="row gy-4">

                <div class="col-md-6">
                  <label for="name-field" class="pb-2">Nama Anda</label>
                  <input type="text" name="name" id="name-field" class="form-control" required="">
                </div>

                <div class="col-md-6">
                  <label for="email-field" class="pb-2">Email Anda</label>
                  <input type="email" class="form-control" name="email" id="email-field" required="">
                </div>

                <div class="col-md-12">
                  <label for="subject-field" class="pb-2">Subyek</label>
                  <input type="text" class="form-control" name="subject" id="subject-field" required="">
                </div>

                <div class="col-md-12">
                  <label for="message-field" class="pb-2">Isi Pesan</label>
                  <textarea class="form-control" name="message" rows="10" id="message-field" required=""></textarea>
                </div>

                <div class="col-md-12 text-center">
                  <div class="loading">Memuat</div>
                  <div class="error-message"></div>
                  <div class="sent-message">Pesan Anda Terkirim. Terima Kasih.</div>

                  <button type="submit">Kirim Pesan</button>
                </div>

              </div>
            </form>
          </div><!-- End Contact Form -->

        </div>
         <div class="mt-5">
              <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d4871.005536560313!2d122.62409932198203!3d-4.1403485229593695!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2d989b73fe19c929%3A0xaf4a6f9b0724e95d!2sMata%20air%20panas%20scepter!5e0!3m2!1sen!2sid!4v1757262393215!5m2!1sen!2sid" width="100%" height="450" class="shadow-md" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
        </div>
      </div>

    </section>

  </main>

  <footer id="footer" class="footer dark-background">

    <div class="container footer-top">
      <div class="row">
        <div class="text-center mb-4">{{ date('Y') }} © All rights reserved by <a href="#">Wisata Air Panas Tambosupa</a></div>

      </div>
    </div>


  </footer>

  <!-- Scroll Top -->
  <a href="#" id="scroll-top" class="scroll-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>

  <!-- Preloader -->
  <div id="preloader"></div>

  <!-- Vendor JS Files -->
  <script src="{{asset('assets/vendor/bootstrap/js/bootstrap.bundle.min.js')}}"></script>
  <script src="{{asset('assets/vendor/php-email-form/validate.js')}}"></script>
  <script src="{{asset('assets/vendor/aos/aos.js')}}"></script>
  <script src="{{asset('assets/vendor/purecounter/purecounter_vanilla.js')}}"></script>
  <script src="{{asset('assets/vendor/glightbox/js/glightbox.min.js')}}"></script>
  <script src="{{asset('assets/vendor/imagesloaded/imagesloaded.pkgd.min.js')}}"></script>
  <script src="{{asset('assets/vendor/isotope-layout/isotope.pkgd.min.js')}}"></script>
  <script src="{{asset('assets/vendor/swiper/swiper-bundle.min.js')}}"></script>

  <!-- Main JS File -->
  <script src="{{asset('assets/js/main.js')}}"></script>

</body>

</html>
