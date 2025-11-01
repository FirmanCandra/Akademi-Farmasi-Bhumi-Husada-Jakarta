{{-- resources/views/home.blade.php --}}
@php
use Illuminate\Support\Str;
@endphp
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8" />
  <title>AKFAR BHUMI HUSADA JAKARTA</title>
  <meta content="width=device-width, initial-scale=1.0" name="viewport" />
  <meta content="" name="keywords" />
  <meta content="" name="description" />

  {{-- Favicon --}}
  <link href="/assets/img/AKFAR.PNG" rel="icon" />

  {{-- Google Web Fonts --}}
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link
    href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&family=Roboto:wght@700;800&display=swap"
    rel="stylesheet" />

  {{-- Icon Font Stylesheet --}}
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.4/font/bootstrap-icons.css" />

  {{-- Libraries Stylesheet --}}
  <link href="/assets/lib/animate/animate.min.css" rel="stylesheet" />
  <link href="/assets/lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet" />

  {{-- Bootstrap CSS dari CDN --}}
  <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/css/bootstrap.min.css" rel="stylesheet" />

  {{-- Template Stylesheet --}}
  <link href="/assets/css/style.css" rel="stylesheet" />
</head>

<body>
  {{-- Sticky Wrapper Start --}}
  <div class="sticky-top">
    {{-- Topbar Start --}}
    <div class="container-fluid text-white d-none d-lg-flex wow fadeIn shadow-sm"
      style="border-bottom: 3px solid #041d33; background-color: #154D71;">
      <div class="container py-3">
        <div class="d-flex align-items-center">
          <a href="/" class="d-flex align-items-center text-decoration-none">
            <img src="/assets/img/AKFAR.png" alt="Logo Akademi Farmasi" class="me-2" style="height:60px;" />
            <div class="d-flex flex-column">
              <h3 class="fw-bold m-0 text-white">AKADEMI FARMASI</h3>
              <small style="font-size: 14px; color:#ffff;">BHUMI HUSADA JAKARTA</small>
            </div>
          </a>

          <div class="ms-auto d-flex align-items-center">
            <small class="ms-4 text-white">
              <i class="fa fa-map-marker-alt me-2" style="color:#FFC107;"></i>
              Jl. Pengantin Ali No.6A Ciracas, Jakarta Timur
            </small>
            <small class="ms-4 text-white">
              <i class="fa fa-envelope me-2" style="color:#FFC107;"></i>
              info@akfarbhj.ac.id
            </small>
            <small class="ms-4 text-white">
              <i class="fa fa-phone-alt me-2" style="color:#FFC107;"></i>
              021-22821599 / 0812-1328-6914
            </small>
          </div>
        </div>
      </div>
    </div>
    {{-- Topbar End --}}

    {{-- Navbar Start --}}
    <div class="container-fluid wow fadeIn navbar-custom" data-wow-delay="0.1s">
      <div class="container">
        <nav class="navbar navbar-expand-lg navbar-dark p-lg-0">
          {{-- Brand khusus mobile --}}
          <a href="/" class="navbar-brand d-flex align-items-center d-lg-none">
            <img src="/assets/img/AKFAR.png" alt="Logo Akademi Farmasi" style="height:40px;" class="me-2" />
            <div class="d-flex flex-column">
              <span class="fw-bold text-white" style="line-height:1;">AKADEMI FARMASI</span>
              <small class="text-white" style="font-size:12px; line-height:1;">BHUMI HUSADA JAKARTA</small>
            </div>
          </a>

          {{-- Toggle button --}}
          <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
            data-bs-target="#navbarCollapse" aria-controls="navbarCollapse" aria-expanded="false"
            aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
          </button>

          {{-- Menu Collapse --}}
          <div class="collapse navbar-collapse" id="navbarCollapse">
            {{-- PUSATKAN MENU: mx-auto di .navbar-nav --}}
            <div class="navbar-nav mx-auto">
              <a href="/" class="nav-item nav-link active">Beranda</a>

              <div class="nav-item dropdown">
                <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">Profil</a>
                <div class="dropdown-menu rounded-0 rounded-bottom m-0">
                  <a href="/profil" class="dropdown-item">Tentang Akfar</a>
                  <a href="/sejarah" class="dropdown-item">Sejarah</a>
                  <a href="/visimisi" class="dropdown-item">Visi Misi</a>
                  <a href="/struktur" class="dropdown-item">Struktur Organisasi</a>
                  <a href="/akreditasi" class="dropdown-item">Akreditasi</a>
                  <a href="/lambang" class="dropdown-item">Makna Lambang</a>
                </div>
              </div>

              <div class="nav-item dropdown">
                <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">Akademik</a>
                <div class="dropdown-menu rounded-0 rounded-bottom m-0">
                  <a href="http://siato.akfarbhumihusada.ac.id/account/login" target="_blank" class="dropdown-item">SIATO</a>
                  <a href="/kompetensi" class="dropdown-item">kompetensi</a>
                  <a href="/upm" class="dropdown-item">UPM</a>
                </div>
              </div>

              <div class="nav-item dropdown">
                <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">Prodi</a>
                <div class="dropdown-menu rounded-0 rounded-bottom m-0">
                  <a href="/farmasi" class="dropdown-item">Farmasi</a>
                </div>
              </div>

              <div class="nav-item dropdown">
                <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">Lainnya</a>
                <div class="dropdown-menu rounded-0 rounded-bottom m-0">
                  <a href="/adia" class="dropdown-item">ADIA</a>
                  <a href="/ppks" class="dropdown-item">PPKS</a>
                  <a href="https://tracerstudy.kemdikbud.go.id/kuesioner" target="_blank" class="dropdown-item">Alumni</a>
                  <a href="http://library.akfarbhumihusada.ac.id/" target="_blank" class="dropdown-item">Perpustakaan</a>
                  <a href="http://sdm.akfarbhumihusada.ac.id/" target="_blank" class="dropdown-item">SIM SDM</a>
                  <a href="http://inventaris.akfarbhumihusada.ac.id/" target="_blank" class="dropdown-item">Inventaris</a>
                </div>
              </div>

              <a href="/kontak" class="nav-item nav-link">Kontak</a>
              <a href="https://docs.google.com/forms/d/e/1FAIpQLSeV3oWim5_G-CYdsVqfU6pWaPzDfQ6yMcZrD0JMtiEO-1qI-w/viewform" target="_blank" class="nav-item nav-link">PMB</a>
            </div>
          </div>
        </nav>
      </div>
    </div>
    {{-- Navbar End --}}
  </div>
  {{-- Sticky Wrapper End --}}

  {{-- Header --}}
  @php
  $slides = \App\Models\HeaderSlide::where('is_active', true)->orderBy('sort_order')->get();
  @endphp

  @if($slides->count())
  <div id="headerCarousel" class="carousel slide" data-bs-ride="carousel" data-bs-interval="5000" data-bs-touch="true">
    <div class="carousel-inner">
      @foreach($slides as $i => $s)
      <div class="carousel-item {{ $i===0 ? 'active' : '' }}">
        <img src="{{ asset('storage/'.$s->image_path) }}" class="d-block w-100 carousel-img" alt="{{ $s->title ?? 'Slide '.($i+1) }}">
        @if($s->title || $s->subtitle || $s->button_text)
        <div class="carousel-caption d-none d-md-block text-start">
          @if($s->title) <h3 class="fw-bold">{{ $s->title }}</h3> @endif
          @if($s->subtitle) <p class="mb-3">{{ $s->subtitle }}</p> @endif
          @if($s->button_text)
          <a href="{{ $s->button_url ?: '#' }}" class="btn btn-primary">{{ $s->button_text }}</a>
          @endif
        </div>
        @endif
      </div>
      @endforeach
    </div>

    <button class="carousel-control-prev" type="button" data-bs-target="#headerCarousel" data-bs-slide="prev">
      <span class="carousel-control-prev-icon" aria-hidden="true"></span>
      <span class="visually-hidden">Sebelumnya</span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#headerCarousel" data-bs-slide="next">
      <span class="carousel-control-next-icon" aria-hidden="true"></span>
      <span class="visually-hidden">Berikutnya</span>
    </button>

    <div class="carousel-indicators">
      @foreach($slides as $i => $s)
      <button type="button" data-bs-target="#headerCarousel" data-bs-slide-to="{{ $i }}" class="{{ $i===0 ? 'active' : '' }}" aria-current="{{ $i===0 ? 'true' : 'false' }}" aria-label="Slide {{ $i+1 }}"></button>
      @endforeach
    </div>
  </div>
  @endif

  {{-- Berita Terbaru --}}
  <div class="container-fluid service pt-6">
    <div class="container">
      <div class="section-header wow fadeInUp" data-wow-delay="0.1s">
        <h1 class="section-title">Berita Terbaru</h1>
        <div class="line"></div>
      </div>

      <div class="row g-4">
        @foreach(($beritas ?? collect()) as $berita)
        <div class="col-lg-3 col-md-6 wow fadeInUp" data-wow-delay="0.{{ $loop->iteration }}s">
          <div class="service-item">
            <div class="service-inner pb-5">
              {{-- gambar berita (fallback asset/noimage) --}}
              @php
              $img = $berita->gambar_url ?? ($berita->gambar ? asset('storage/'.$berita->gambar) : asset('/assets/img/noimage.jpg'));
              @endphp

              <img class="img-fluid w-100" src="{{ $img }}" alt="{{ $berita->judul }}" />

              <div class="service-text px-5 pt-4">
                <b class="text-uppercase d-block mb-1">{{ $berita->judul }}</b>
                <p class="mb-3">{{ Str::limit(strip_tags($berita->isi), 100) }}</p>
              </div>

              <a class="btn btn-light px-3" href="{{ route('berita.show', $berita->id) }}">
                Selengkapnya <i class="bi bi-chevron-double-right ms-1"></i>
              </a>
            </div>
          </div>
        </div>
        @endforeach
      </div>

      {{-- Tombol "Berita Lainnya" --}}
      <div class="row mt-4 wow fadeInUp" data-wow-delay="0.1s">
        <div class="col text-center">
          <a href="{{ route('berita.index') }}" class="btn btn-primary px-4 py-2">Berita Lainnya</a>
        </div>
      </div>
    </div>
  </div>

  {{-- Program Sorotan Section (Dinamis) --}}
  <section class="py-5 bg-white wow fadeInUp" data-wow-delay="0.1s">
    <div class="container">
      <div class="section-header program-sorotan wow fadeInUp" data-wow-delay="0.1s">
        <h1 class="section-title">Program Sorotan</h1>
        <div class="line"></div>
      </div>

      @php
      $spotlightItems = ($spotlights ?? collect())
      ->where('is_active', true)
      ->sortBy('sort_order')
      ->take(3);
      @endphp

      <div class="row g-4">
        @forelse($spotlightItems as $s)
        @php
        $btnUrl = $s->slug ? route('spotlight.program', $s->slug) : ($s->button_url ?: '#');
        $btnText = $s->button_text ?: 'Selengkapnya';
        @endphp

        <div class="col-md-4 col-sm-12">
          <div class="card program-card h-100 shadow border-0 text-center">
            <div class="card-body p-4">
              <div class="mb-3">
                <i class="{{ $s->icon_class ?: 'bi bi-star-fill' }} fs-1"></i>
              </div>
              <h5 class="card-title">{{ $s->title }}</h5>
              <p class="card-text">
                {{ $s->excerpt ?: \Illuminate\Support\Str::limit(strip_tags($s->content ?? ''), 120) }}
              </p>
              <a href="{{ $btnUrl }}" class="btn">{{ $btnText }}</a>
            </div>
          </div>
        </div>
        @empty
        {{-- Fallback statis bila belum ada data di DB --}}
        <div class="col-md-4 col-sm-12">
          <div class="card program-card h-100 shadow border-0 text-center">
            <div class="card-body">
              <div class="mb-3"><i class="bi bi-people-fill fs-1"></i></div>
              <h5 class="card-title">Pengabdian Masyarakat</h5>
              <p class="card-text">Kegiatan pengabdian kepada masyarakat sebagai bentuk kontribusi nyata dalam peningkatan kesehatan dan edukasi.</p>
              <a href="#" class="btn">Selengkapnya</a>
            </div>
          </div>
        </div>

        <div class="col-md-4 col-sm-12">
          <div class="card program-card h-100 shadow border-0 text-center">
            <div class="card-body">
              <div class="mb-3"><i class="bi bi-building-check fs-1"></i></div>
              <h5 class="card-title">Fasilitas</h5>
              <p class="card-text">Berbagai fasilitas modern untuk mendukung kegiatan akademik, laboratorium, serta kegiatan mahasiswa.</p>
              <a href="#" class="btn">Selengkapnya</a>
            </div>
          </div>
        </div>

        <div class="col-md-4 col-sm-12">
          <div class="card program-card h-100 shadow border-0 text-center">
            <div class="card-body">
              <div class="mb-3"><i class="bi bi-search-heart fs-1"></i></div>
              <h5 class="card-title">Sosialisasi Tracer Study</h5>
              <p class="card-text">Program tracer study untuk memantau dan menjalin komunikasi dengan alumni sebagai bahan evaluasi kampus.</p>
              <a href="#" class="btn">Selengkapnya</a>
            </div>
          </div>
        </div>
        @endforelse
      </div>
    </div>
  </section>

  {{-- Section Data --}}
  <section id="data-section" class="py-5 bg-white wow fadeInUp" data-wow-delay="0.1s">
    <div class="container text-center">
      <h2 class="fw-bold mb-4"><span class="section-title">Data AKFAR BHJ</span></h2>
      <hr class="mb-5 title-line" />

      <div class="row g-4">
        <div class="col-6 col-md-3">
          <h3 class="fw-bold fs-2 counter" data-target="14">0</h3>
          <div class="my-2 divider"></div>
          <p class="fw-semibold text-uppercase text-dark">Dosen</p>
        </div>
        <div class="col-6 col-md-3">
          <h3 class="fw-bold fs-2 counter" data-target="155">0</h3>
          <div class="my-2 divider"></div>
          <p class="fw-semibold text-uppercase text-dark">Mahasiswa</p>
        </div>
        <div class="col-6 col-md-3">
          <h3 class="fw-bold fs-2 counter" data-target="700">0</h3>
          <div class="my-2 divider"></div>
          <p class="fw-semibold text-uppercase text-dark">Lulusan</p>
        </div>
        <div class="col-6 col-md-3">
          <h3 class="fw-bold fs-2 counter" data-target="12">0</h3>
          <div class="my-2 divider"></div>
          <p class="fw-semibold text-uppercase text-dark">Laboratorium</p>
        </div>
      </div>
    </div>
  </section>

  {{-- Footer Start --}}
  <footer class="footer-akfar text-white">
    <div class="container">
      <div class="row justify-content-center text-center">
        <div class="col-lg-8">
          <div class="mb-3">
            <img src="{{ asset('/assets/img/AKFAR.png') }}" class="logo-img" alt="Logo" />
          </div>

          <h3 class="fw-bold mb-2 text-white">AKADEMI FARMASI</h3>
          <h3 class="fw-bold mb-4 text-white">BHUMI HUSADA JAKARTA</h3>

          <p class="address mb-3">
            <i class="fa fa-map-marker-alt me-2 text-warning"></i>
            Jl. Pengantin Ali No.6A Ciracas, Jakarta Timur
          </p>

          <div class="d-flex flex-column flex-md-row justify-content-center align-items-center gap-3">
            <span><i class="fa fa-envelope me-2 text-warning"></i> info@akfarbhj.ac.id</span>
            <span><i class="fa fa-phone me-2 text-warning"></i> 021-22821599 / 0812-1328-6914</span>
          </div>
        </div>
      </div>
    </div>

    <div class="footer-illustration"></div>
  </footer>
  {{-- Footer End --}}

  {{-- Back to Top --}}
  <a href="#" class="btn btn-lg btn-primary btn-lg-square back-to-top">
    <i class="bi bi-arrow-up"></i>
  </a>

  {{-- JavaScript Libraries --}}
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.1/jquery.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  <script src="/assets/lib/wow/wow.min.js"></script>
  <script src="/assets/lib/easing/easing.min.js"></script>
  <script src="/assets/lib/waypoints/waypoints.min.js"></script>
  <script src="/assets/lib/counterup/counterup.min.js"></script>
  <script src="/assets/lib/owlcarousel/owl.carousel.min.js"></script>

  {{-- Template Javascript --}}
  <script src="/assets/js/main.js"></script>

  {{-- (Tetap) Script navbar-mu - dipindah ke bawah agar rapi saat inspect --}}
  <script>
    document.addEventListener('DOMContentLoaded', function() {
      const toggleBtn = document.querySelector('.navbar-toggler');
      const collapse = document.querySelector('#navbarCollapse');
      if (!toggleBtn || !collapse) return;

      toggleBtn.removeAttribute('data-bs-toggle');
      toggleBtn.removeAttribute('data-bs-target');

      toggleBtn.onclick = function(e) {
        e.preventDefault();
        const isHidden = collapse.style.display === 'none' || collapse.style.display === '';
        if (isHidden) {
          collapse.style.display = 'block';
          collapse.classList.add('show');
          this.setAttribute('aria-expanded', 'true');
          this.classList.remove('collapsed');
        } else {
          collapse.style.display = 'none';
          collapse.classList.remove('show');
          this.setAttribute('aria-expanded', 'false');
          this.classList.add('collapsed');
        }
      };

      document.querySelectorAll('.dropdown-toggle').forEach((toggle) => {
        toggle.removeAttribute('data-bs-toggle');
        toggle.onclick = function(e) {
          e.preventDefault();
          e.stopPropagation();
          const menu = this.nextElementSibling;
          if (menu && menu.classList.contains('dropdown-menu')) {
            document.querySelectorAll('.dropdown-menu').forEach((otherMenu) => {
              if (otherMenu !== menu) otherMenu.style.display = 'none';
            });
            const isHidden = menu.style.display === 'none' || menu.style.display === '';
            menu.style.display = isHidden ? 'block' : 'none';
          }
        };
      });

      document.querySelectorAll('.dropdown-item').forEach((item) => {
        item.onclick = function(e) {
          const dropdown = this.closest('.dropdown-menu');
          if (dropdown) dropdown.style.display = 'none';
          if (this.getAttribute('href') === '#') e.preventDefault();
        };
      });
    });
  </script>
</body>

</html>