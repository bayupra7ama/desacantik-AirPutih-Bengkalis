  <header id="header" class="header sticky-top">

      <div class="topbar d-flex align-items-center">
          <div class="container d-flex justify-content-center justify-content-md-between">
              <div class="d-none d-md-flex align-items-center">
                  <i class="bi bi-clock me-1"></i> Senin - Jumat, 8AM to 5PM
              </div>
              <div class="d-flex align-items-center">
                  <i class="bi bi-phone me-1"></i> Hubungi Kami  +62 852 1234 6789
              </div>
          </div>
      </div><!-- End Top Bar -->

      <div class="branding d-flex align-items-center">

          <div class="container position-relative d-flex align-items-center justify-content-end">
              <a href="{{ route('home') }}" class="logo d-flex align-items-center me-auto">
                  <img src="assets/img/logo.png" alt="">
                  <!-- Uncomment the line below if you also wish to use a text logo -->
                  <!-- <h1 class="sitename">Medicio</h1>  -->
              </a>

              <nav id="navmenu" class="navmenu">
                  <ul>
                      <li><a href="{{ route('home') }}">Beranda</a></li>
                      <li><a href="{{ route('public.profile') }}">Profil Desa</a></li>
                      <li><a href="{{ route('statistik') }}">Statistik</a></li>
                      <li><a href="{{ route('letters.create') }}">Layanan Surat</a></li>
                    
                  </ul>
                  <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>
              </nav>


          </div>

      </div>

  </header>
