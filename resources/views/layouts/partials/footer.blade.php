<footer id="footer" class="footer light-background">

    <div class="container footer-top">
        <div class="row gy-4">

            <div class="col-lg-4 col-md-6 footer-about">
                <a href="{{ route('home') }}" class="logo d-flex align-items-center">
                    <span class="sitename">Desa Cantik</span>
                </a>
                <p class="pt-3">Website resmi Desa Cinta Statistik.</p>
            </div>

            <div class="col-lg-2 col-md-3 footer-links">
                <h4>Menu</h4>
                <ul>
                    <li><a href="{{ route('home') }}">Beranda</a></li>
                    <li><a href="{{ route('public.profile') }}">Profil Desa</a></li>
                    <li><a href="{{ route('statistik') }}">Statistik</a></li>
                    <li><a href="{{ route('public.contact') }}">Kontak</a></li>
                </ul>
            </div>

        </div>
    </div>

    <div class="container copyright text-center mt-4">
        <p>© {{ date('Y') }} <strong class="sitename">Desa Cantik</strong> All Rights Reserved</p>
    </div>

</footer>
