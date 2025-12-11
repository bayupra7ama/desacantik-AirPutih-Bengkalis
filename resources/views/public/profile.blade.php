@extends('layouts.public')

@section('content')
    <main class="main">

        <!-- Page Title -->
        <section class="page-title section">
            <div class="container text-center" data-aos="fade-up">
                <h1 class="fw-bold">Profil Desa Air Putih</h1>
                <p class="text-muted">Desa Cantik — Desa Cinta Statistik Kabupaten Bengkalis</p>
            </div>
        </section>

        <!-- About Desa -->
        <section class="about section">
            <div class="container">

                <div class="row gy-4 align-items-center">

                    <div class="col-lg-6" data-aos="fade-right">
                        <img src="{{ asset('assets\img\kantor-desa.jpg') }}" class="img-fluid rounded shadow"
                            alt="">
                    </div>

                    <div class="col-lg-6" data-aos="fade-left">
                        <h2 class="fw-bold">Sekilas Tentang Desa Air Putih</h2>
                        <p class="mt-3">
                            Desa Air Putih merupakan salah satu desa di Kabupaten Bengkalis, Riau.
                            Desa ini berkembang pesat dan menjadi salah satu desa yang terpilih sebagai
                            <strong>Desa Cinta Statistik (Desa Cantik)</strong> oleh BPS RI.
                        </p>
                        <p>
                            Desa Cantik adalah program kolaborasi dengan BPS untuk meningkatkan kesadaran dan pemahaman
                            tentang pentingnya data statistik dalam pengambilan keputusan desa. Kami percaya, dengan data
                            yang tepat, desa bisa berkembang lebih cepat.
                        </p>
                    </div>

                </div>

            </div>
        </section>

        <!-- Visi Misi -->
        <section class="services section light-background">
            <div class="container">

                <div class="section-title" data-aos="fade-up">
                    <h2>Visi & Misi Desa</h2>
                    <p>Pondasi pembangunan Desa Air Putih</p>
                </div>

                <div class="row gy-4">

                    <!-- Visi -->
                    <div class="col-lg-6" data-aos="fade-up">
                        <div class="service-item p-4">
                            <div class="icon"><i class="bi bi-bullseye"></i></div>
                            <h3>Visi</h3>
                            <p class="mt-2">
                                "Desa Air Putih Menuju Pelayanan Publik Digital yang Akurat,
                                Tepat, Transparan dan Berbasis Statistik."
                            </p>
                        </div>
                    </div>

                    <!-- Misi -->
                    <div class="col-lg-6" data-aos="fade-up" data-aos-delay="150">
                        <div class="service-item p-4">
                            <div class="icon"><i class="bi bi-flag"></i></div>
                            <h3>Misi</h3>
                            <ul class="mt-3">
                                <li>Menyediakan data statistik desa yang lengkap dan mutakhir.</li>
                                <li>Mempercepat layanan administrasi melalui sistem digital.</li>
                                <li>Meningkatkan partisipasi masyarakat dalam pembangunan.</li>
                                <li>Mewujudkan tata kelola pemerintahan desa yang transparan.</li>
                            </ul>
                        </div>
                    </div>

                </div>

            </div>
        </section>

        <!-- Struktur Pemerintahan -->
        <section class="section">
            <div class="container">

                <div class="section-title" data-aos="fade-up">
                    <h2>Struktur Pemerintahan Desa</h2>
                    <p>Perangkat Desa Air Putih</p>
                </div>

                <div class="row gy-4 text-center">

                    <div class="col-lg-3 col-md-6 " data-aos="fade-up">
                        <div class="p-4 shadow-sm rounded">
                            <i class="bi bi-person-badge fs-1" style="color:#00963f; !important;"></i>
                            <h5 class="mt-3">Kepala Desa</h5>
                            <p>{{ $kades ?? 'Nama Kepala Desa' }}</p>
                        </div>
                    </div>

                    <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="100">
                        <div class="p-4 shadow-sm rounded">
                            <i class="bi bi-people  fs-1" style="color:#00963f; !important;"></i>
                            <h5 class="mt-3">Sekretaris Desa</h5>
                            <p>{{ $sekdes ?? 'Nama Sekretaris Desa' }}</p>
                        </div>
                    </div>

                    <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="200">
                        <div class="p-4 shadow-sm rounded">
                            <i class="bi bi-clipboard-data fs-1 " style="color:#00963f; !important;"></i>
                            <h5 class="mt-3">Kaur Perencanaan</h5>
                            <p>{{ $kaur ?? 'Nama Kaur Perencanaan' }}</p>
                        </div>
                    </div>

                    <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="300">
                        <div class="p-4 shadow-sm rounded">
                            <i class="bi bi-person-check fs-1 " style="color:#00963f; !important;"></i>
                            <h5 class="mt-3">Kasi Pelayanan</h5>
                            <p>{{ $kasi ?? 'Nama Kasi Pelayanan' }}</p>
                        </div>
                    </div>

                </div>

            </div>
        </section>

        <!-- Maps -->
        <section id="contact" class="contact section light-background">
            <div class="container section-title" data-aos="fade-up">
                <h2>Lokasi Desa Air Putih</h2>
                <p>Lihat lokasi kantor desa pada Google Maps</p>
            </div>

            <iframe
                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3988.5243205618126!2d102.1348604!3d1.4592843!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x31d15e43592f1967%3A0xc895a43f9fcf5b20!2sKantor%20Kepala%20Desa%20Air%20Putih!5e0!3m2!1sid!2sid!4v1763521489914!5m2!1sid!2sid"
                width="100%" height="450" style="border:0;" allowfullscreen="" loading="lazy"
                referrerpolicy="no-referrer-when-downgrade"></iframe>
        </section>

    </main>
@endsection
