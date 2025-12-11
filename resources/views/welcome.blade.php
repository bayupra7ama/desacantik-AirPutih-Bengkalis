<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@100;200;300;400;500;600;700;800;900&display=swap"
        rel="stylesheet">

    <title>WoOx Travel Bootstrap 5 Theme</title>

    <!-- Bootstrap core CSS -->
    <!-- Bootstrap core CSS -->
    <link href="{{ asset('vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">

    <!-- Additional CSS Files -->
    <link rel="stylesheet" href="{{ asset('assets/css/fontawesome.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/templatemo-woox-travel.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/owl.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/animate.css') }}">
    <link rel="stylesheet" href="https://unpkg.com/swiper@7/swiper-bundle.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>


    <!--

TemplateMo 580 Woox Travel

https://templatemo.com/tm-580-woox-travel

-->

</head>

<body>

    <!-- ***** Preloader Start ***** -->
    <div id="js-preloader" class="js-preloader">
        <div class="preloader-inner">
            <span class="dot"></span>
            <div class="dots">
                <span></span>
                <span></span>
                <span></span>
            </div>
        </div>
    </div>
    <!-- ***** Preloader End ***** -->

    <!-- ***** Header Area Start ***** -->
    <header class="header-area header-sticky">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <nav class="main-nav">

                        <a href="/" class="logo">
                            {{-- <h3>logo desa </h3> --}}
                            <img src="assets/images/logo.png" alt="Logo Desa Cinta Statistik">
                        </a>

                        <ul class="nav">
                            <li><a href="/" class="active">Home</a></li>
                            <li><a href="/tentang">Tentang Kami</a></li>
                            <li><a href="/layanan">Layanan Administrasi</a></li>
                            <li><a href="/statistik">Statistik Desa</a></li>
                        </ul>

                        <a class='menu-trigger'>
                            <span>Menu</span>
                        </a>
                    </nav>
                </div>
            </div>
        </div>
    </header>

    <!-- ***** Main Banner Area Start ***** -->
    <section id="section-1">
        <div class="content-slider">
            <input type="radio" id="banner1" class="sec-1-input" name="banner" checked>
            <input type="radio" id="banner2" class="sec-1-input" name="banner">

            <div class="slider">

                <!-- Banner 1 -->
                <div id="top-banner-1" class="banner">
                    <div class="banner-inner-wrapper header-text">
                        <div class="main-caption">
                            <h2>Selamat Datang di Website Resmi</h2>
                            <h1>Desa Air Putih</h1>
                            <div class="border-button"><a href="/tentang">Profil Desa</a></div>
                        </div>
                    </div>
                </div>

                <!-- Banner 2 -->
                <div id="top-banner-2" class="banner">
                    <div class="banner-inner-wrapper header-text">
                        <div class="main-caption">
                            <h2>Sistem Layanan Administrasi Desa</h2>
                            <h1>Pelayanan Cepat & Mudah</h1>
                            <div class="border-button"><a href="/layanan">Buat Surat Sekarang</a></div>
                        </div>
                    </div>
                </div>

            </div>

            <nav>
                <div class="controls">
                    <label for="banner1"><span class="progressbar"><span class="progressbar-fill"></span></span><span
                            class="text">1</span></label>
                    <label for="banner2"><span class="progressbar"><span class="progressbar-fill"></span></span><span
                            class="text">2</span></label>
                </div>
            </nav>
        </div>
    </section>
    <!-- ***** Main Banner Area End ***** -->

    <!-- ***** Main Banner Area End ***** -->

    <div class="visit-country">
        <div class="container">
            <div class="row">
                <div class="col-lg-5">
                    <div class="section-heading">
                        <h2>Profil Desa</h2>
                        <p>Desa Cinta Statistik adalah desa yang berkomitmen untuk memanfaatkan data dan teknologi dalam
                            meningkatkan pelayanan publik, pembangunan desa, dan keterlibatan masyarakat.</p>
                    </div>
                </div>
            </div>

            <div class="row">

                <!-- Potensi 1 -->
                <div class="col-lg-12">
                    <div class="item">
                        <div class="row">
                            <div class="col-lg-4 col-sm-5">
                                <div class="image">
                                    <canvas id="grafikPertanian"></canvas>
                                </div>
                            </div>
                            <div class="col-lg-8 col-sm-7">
                                <div class="right-content">
                                    <h4>Potensi Pertanian</h4>
                                    <span>Hasil Bumi Desa</span>
                                    <p>Desa kami memiliki potensi pertanian yang melimpah seperti padi, jagung, dan
                                        hortikultura
                                        yang menjadi sumber utama perekonomian masyarakat.</p>
                                    <div class="text-button">
                                        <a href="/tentang">Selengkapnya <i class="fa fa-arrow-right"></i></a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>


                <div class="col-lg-12">
                    <div class="item last-item">
                        <div class="row">
                            <div class="col-lg-4 col-sm-5">
                                <div class="image">
                                    <canvas id="grafikWisata"></canvas>
                                </div>
                            </div>
                            <div class="col-lg-8 col-sm-7">
                                <div class="right-content">
                                    <h4>Potensi Wisata</h4>
                                    <span>Wisata Alam</span>
                                    <p>Desa memiliki potensi wisata alam seperti persawahan, pegunungan, dan area
                                        perkampungan
                                        yang asri.</p>
                                    <div class="text-button">
                                        <a href="/tentang">Lihat Lebih Banyak <i class="fa fa-arrow-right"></i></a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>


            </div>
        </div>
    </div>

    <!-- MAP SECTION -->
    <div class="container my-5">
        <h2 class="mb-4">Lokasi Kantor Desa</h2>
        <iframe
            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3988.5243205618126!2d102.1348604!3d1.4592843!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x31d15e43592f1967%3A0xc895a43f9fcf5b20!2sKantor%20Kepala%20Desa%20Air%20Putih!5e0!3m2!1sid!2sid!4v1763090103937!5m2!1sid!2sid"
            width="100%" height="450" style="border:0; border-radius: 15px;" allowfullscreen="" loading="lazy"
            referrerpolicy="no-referrer-when-downgrade"></iframe>
    </div>
    <!-- END MAP SECTION -->


    <div class="call-to-action">
        <div class="container">
            <div class="row">
                <div class="col-lg-8">
                    <h2>Perlu Membuat Surat Desa?</h2>
                    <h4>Gunakan layanan administrasi online kami.</h4>
                </div>
                <div class="col-lg-4">
                    <div class="border-button">
                        <a href="/layanan">Buat Surat Sekarang</a>
                    </div>
                </div>
            </div>
        </div>
    </div>


    <footer>
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <p>Copyright © 2025 <a href="#">Desa Cantik</a> Desa Air Putih, Bengkalis.
                        <br>Design: <a href="#" target="_blank" title="free CSS templates">Febiola</a>
                    </p>
                </div>
            </div>
        </div>
    </footer>


    <!-- Scripts -->
    <!-- Bootstrap core JavaScript -->
    <!-- Bootstrap core JavaScript -->
    <script src="{{ asset('vendor/jquery/jquery.min.js') }}"></script>
    <script src="{{ asset('vendor/bootstrap/js/bootstrap.min.js') }}"></script>

    <!-- Additional Scripts -->
    <script src="{{ asset('assets/js/isotope.min.js') }}"></script>
    <script src="{{ asset('assets/js/owl-carousel.js') }}"></script>
    <script src="{{ asset('assets/js/wow.js') }}"></script>
    <script src="{{ asset('assets/js/tabs.js') }}"></script>
    <script src="{{ asset('assets/js/popup.js') }}"></script>
    <script src="{{ asset('assets/js/custom.js') }}"></script>


    <script>
        function bannerSwitcher() {
            next = $('.sec-1-input').filter(':checked').next('.sec-1-input');
            if (next.length) next.prop('checked', true);
            else $('.sec-1-input').first().prop('checked', true);
        }

        var bannerTimer = setInterval(bannerSwitcher, 5000);

        $('nav .controls label').click(function() {
            clearInterval(bannerTimer);
            bannerTimer = setInterval(bannerSwitcher, 5000)
        });
    </script>

    <script>
        // Grafik Pertanian
        new Chart(document.getElementById('grafikPertanian'), {
            type: 'bar',
            data: {
                labels: ['Padi', 'Jagung', 'Sayur', 'Buah'],
                datasets: [{
                    label: 'Ton / Tahun',
                    data: [120, 90, 75, 60],
                    backgroundColor: ['#4e73df', '#1cc88a', '#36b9cc', '#f6c23e'],
                }]
            }
        });

        // Grafik Wisata
        new Chart(document.getElementById('grafikWisata'), {
            type: 'doughnut',
            data: {
                labels: ['Sawah', 'Gunung', 'Perkampungan'],
                datasets: [{
                    data: [50, 30, 20],
                    backgroundColor: ['#ff6384', '#36a2eb', '#ffcd56'],
                }]
            }
        });
    </script>


</body>

</html>
