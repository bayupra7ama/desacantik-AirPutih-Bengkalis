@extends('layouts.public')

@section('content')
    <main class="main">

        <!-- Hero Section -->
        <section id="hero" class="hero section">
            <div id="hero-carousel" class="carousel slide carousel-fade" data-bs-ride="carousel" data-bs-interval="4000">

                <div class="carousel-item active">
                    <img src="{{ asset('assets/img/desa/hero1.jpg') }}" alt="">
                    <div class="container text-center">
                        <h2>Selamat Datang di Desa Air Putih</h2>
                        <p>Desa Cinta Statistik — Merupakan program kolaborasi dengan BPS untuk mendorong penggunaan data akurat dalam pembangunan desa</p>
                        <a href="{{ route('statistik') }}" class="btn-get-started">Lihat Statistik</a>
                    </div>
                </div>

                <div class="carousel-item">
                    <img src="{{ asset('assets/img/desa/hero2.jpg') }}" alt="">
                    <div class="container text-center">
                        <h2>Layanan Administrasi Lebih Mudah</h2>
                        <p>Ajukan surat keterangan secara online tanpa harus datang ke kantor desa.</p>
                        <a href="#" class="btn-get-started">Ajukan Surat</a>
                    </div>
                </div>

                <a class="carousel-control-prev" href="#hero-carousel" role="button" data-bs-slide="prev">
                    <span class="carousel-control-prev-icon bi bi-chevron-left"></span>
                </a>

                <a class="carousel-control-next" href="#hero-carousel" role="button" data-bs-slide="next">
                    <span class="carousel-control-next-icon bi bi-chevron-right"></span>
                </a>

                <ol class="carousel-indicators"></ol>
            </div>
        </section>
        <!-- End Hero -->

        <!-- Stats Section -->
        <section id="stats" class="stats section">
            <div class="container" data-aos="fade-up">

                <div class="row gy-4">

                    <div class="col-lg-3 col-md-6">
                        <div class="stats-item d-flex align-items-center">
                            <i class="bi bi-people-fill"></i>
                            <div>
                                <span data-purecounter-start="0" data-purecounter-end="{{ $totalPenduduk }}"
                                    class="purecounter"></span>
                                <p>Total Penduduk</p>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-3 col-md-6">
                        <div class="stats-item d-flex align-items-center">
                            <i class="bi bi-house-door"></i>
                            <div>
                                <span data-purecounter-start="0" data-purecounter-end="{{ $totalKK }}"
                                    class="purecounter"></span>
                                <p>Jumlah KK</p>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-3 col-md-6">
                        <div class="stats-item d-flex align-items-center">
                            <i class="bi bi-pie-chart"></i>
                            <div>
                                <span data-purecounter-start="0" data-purecounter-end="1" class="purecounter"></span>
                                <p>Desa Cinta Statistik</p>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-3 col-md-6">
                        <div class="stats-item d-flex align-items-center">
                            <i class="bi bi-file-earmark-text"></i>
                            <div>
                                <span data-purecounter-start="0" data-purecounter-end="{{ $totalLayanan }}"
                                    class="purecounter"></span>
                                <p>Layanan Surat</p>
                            </div>
                        </div>
                    </div>

                </div>

            </div>
        </section>
        <!-- End Stats -->

        <!-- About Desa -->
        <section id="about" class="about section">
            <div class="container">

                <div class="row gy-4">
                    <div class="col-lg-6" data-aos="fade-up">
                        <img src="{{ asset('assets\img\kantor-desa.jpg') }}" class="img-fluid rounded shadow"
                            alt="">
                    </div>

                    <div class="col-lg-6 content" data-aos="fade-up" data-aos-delay="200">
                        <h2>Profil Desa Air Putih</h2>
                        <p class="mt-3">
                            Desa Air Putih terletak di Kabupaten Bengkalis, Riau. Sebagai salah satu desa yang
                            ditetapkan sebagai <strong>Desa Cinta Statistik (Desa Cantik)</strong>,
                            Desa Air Putih berkomitmen menghadirkan data yang akurat, layanan publik yang
                            lebih cepat, serta sistem digital yang modern.
                        </p>
                        <ul>
                            <li><i class="bi bi-check2-all"></i> Layanan administrasi online berbasis website</li>
                            <li><i class="bi bi-check2-all"></i> Statistik desa yang akurat & selalu diperbarui</li>
                            <li><i class="bi bi-check2-all"></i> Transparansi informasi untuk masyarakat</li>
                        </ul>
                    </div>
                </div>

            </div>
        </section>
        <!-- End About -->

        <!-- Fitur Website Desa -->
        <section id="fitur" class="services section">
            <div class="container">

                <div class="section-title" data-aos="fade-up">
                    <h2>Fitur Website Desa</h2>
                    <p>Layanan digital yang memudahkan masyarakat Desa Air Putih</p>
                </div>

                <div class="row gy-4">

                    <div class="col-lg-4 col-md-6" data-aos="fade-up">
                        <div class="service-item">
                            <div class="icon"><i class="bi bi-graph-up-arrow"></i></div>
                            <h3>Statistik Desa</h3>
                            <p>Informasi kependudukan, pendidikan, pekerjaan, dan data penting lainnya.</p>
                        </div>
                    </div>

                    <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="200">
                        <div class="service-item">
                            <div class="icon"><i class="bi bi-file-text"></i></div>
                            <h3>Pengajuan Surat Online</h3>
                            <p>Ajukan surat keterangan tanpa harus datang ke kantor desa.</p>
                        </div>
                    </div>

                    <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="300">
                        <div class="service-item">
                            <div class="icon"><i class="bi bi-geo-alt"></i></div>
                            <h3>Profil Desa</h3>
                            <p>Sejarah, visi misi, struktur pemerintahan, dan informasi wilayah.</p>
                        </div>
                    </div>

                </div>

            </div>
        </section>
        <!-- End Fitur -->

        <!-- Gallery -->
        <section id="gallery" class="gallery section">

            <!-- Section Title -->
            <div class="container section-title" data-aos="fade-up">
                <h2>Galeri Desa</h2>
                <p>Dokumentasi kegiatan masyarakat Desa Air Putih</p>
            </div>

            <div class="container" data-aos="fade-up" data-aos-delay="100">

                <div class="swiper init-swiper">

                    {{-- Swiper Configuration --}}
                    <script type="application/json" class="swiper-config">
            {
                "loop": true,
                "speed": 600,
                "autoplay": {
                    "delay": 4000
                },
                "slidesPerView": "auto",
                "centeredSlides": true,
                "pagination": {
                    "el": ".swiper-pagination",
                    "type": "bullets",
                    "clickable": true
                },
                "breakpoints": {
                    "320": {
                        "slidesPerView": 1,
                        "spaceBetween": 0
                    },
                    "768": {
                        "slidesPerView": 3,
                        "spaceBetween": 20
                    },
                    "1200": {
                        "slidesPerView": 5,
                        "spaceBetween": 20
                    }
                }
            }
            </script>

                    <div class="swiper-wrapper align-items-center">
                        @for ($i = 1; $i <= 8; $i++)
                            <div class="swiper-slide">
                                <a class="glightbox" data-gallery="gallery-desa"
                                    href="{{ asset('assets/img/gallery/gallery-' . $i . '.jpg') }}">
                                    <img src="{{ asset('assets/img/gallery/gallery-' . $i . '.jpg') }}"
                                        class="img-fluid rounded" alt="Foto Gallery Desa {{ $i }}">
                                </a>
                            </div>
                        @endfor
                    </div>

                    <div class="swiper-pagination"></div>

                </div>

            </div>

        </section>


    </main>
@endsection
