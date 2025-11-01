<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>AKFAR BHUMI HUSADA JAKARTA</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="" name="keywords">
    <meta content="" name="description">

    <!-- Favicon -->
    <link href="/assets/img/AKFAR.PNG" rel="icon">

    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&family=Roboto:wght@700;800&display=swap" rel="stylesheet">

    <!-- Icon Font Stylesheet -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.4/font/bootstrap-icons.css">

    <!-- Libraries Stylesheet -->
    <link href="/assets/lib/animate/animate.min.css" rel="stylesheet">
    <link href="/assets/lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">

    <!-- Bootstrap CSS dari CDN -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/css/bootstrap.min.css" rel="stylesheet">

    <!-- Template Stylesheet -->
    <link href="/assets/css/style.css" rel="stylesheet">
    <style>
        /* ===== BERITA UTAMA ===== */
        .article-wrap {
            max-width: 780px;
            padding-right: 20px;
            /* jarak nyaman dari garis */
        }

        .article-cover {
            width: 100%;
            border-radius: .5rem;
            margin-bottom: 1.25rem;
        }

        .meta-row {
            display: flex;
            gap: 16px;
            margin-bottom: 1rem;
        }

        .date-box {
            width: 76px;
            min-width: 76px;
            background: #F6F8FB;
            border: 1px solid #e6ebf2;
            border-radius: .6rem;
            text-align: center;
            padding: .6rem .35rem;
        }

        .date-box .day {
            font-weight: 800;
            font-size: 1.65rem;
            color: #123;
        }

        .date-box .month {
            font-weight: 700;
            font-size: .85rem;
            color: #6b7a90;
            letter-spacing: 1.5px;
        }

        .news-title {
            font-weight: 800;
            font-size: 1.75rem;
            line-height: 1.25;
            margin: 0;
            color: #041d33;
            background: #FFC107;
            padding: .5rem .75rem;
            border-radius: .35rem;
            display: inline-block;
        }

        .meta-author {
            margin-top: .35rem;
            font-size: .95rem;
            color: #6c757d;
        }

        .article-body {
            font-size: 1.05rem;
            line-height: 1.8;
            text-align: justify;
        }

        /* === GARIS PEMISAH TEPAT DI TENGAH (desktop) === */
        @media (min-width: 992px) {
            .news-left {
                position: relative;
            }

            .news-left::after {
                content: "";
                position: absolute;
                top: 0;
                bottom: 0;
                width: 4px;
                background: #FFC107;
                /* tempatkan di tengah gutter antar kolom: setengah dari --bs-gutter-x */
                right: calc(var(--bs-gutter-x, 1.5rem) / -2);
            }
        }

        /* ===== BERITA LAINNYA (sedikit lebih besar + hover judul) ===== */
        .side-list .item {
            display: flex;
            gap: 12px;
        }

        .side-list .thumb {
            width: 100px;
            height: 75px;
            object-fit: cover;
            border-radius: .35rem;
        }

        .side-list .title {
            font-size: 1.05rem;
            line-height: 1.3;
            margin-bottom: .2rem;
            transition: all .2s ease;
        }

        .side-list .title:hover {
            color: #041d33;
            text-decoration: underline;
        }

        .side-list small {
            font-size: .85rem;
            color: #6c757d;
        }

        .side-list .item+.item {
            padding-top: .8rem;
            margin-top: .8rem;
            border-top: 1px dashed #eee;
        }
    </style>
</head>


<!-- Masukkan script ini sebelum </body> -->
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
            collapse.style.display = isHidden ? 'block' : 'none';
            collapse.classList.toggle('show', isHidden);
            this.setAttribute('aria-expanded', isHidden ? 'true' : 'false');
            this.classList.toggle('collapsed', !isHidden);
        };
        document.querySelectorAll('.dropdown-toggle').forEach(toggle => {
            toggle.removeAttribute('data-bs-toggle');
            toggle.onclick = function(e) {
                e.preventDefault();
                e.stopPropagation();
                const menu = this.nextElementSibling;
                if (!menu) return;
                document.querySelectorAll('.dropdown-menu').forEach(m => {
                    if (m !== menu) m.style.display = 'none';
                });
                menu.style.display = (menu.style.display === 'block') ? 'none' : 'block';
            };
        });
        document.querySelectorAll('.dropdown-item').forEach(item => {
            item.onclick = function(e) {
                const dd = this.closest('.dropdown-menu');
                if (dd) dd.style.display = 'none';
                if (this.getAttribute('href') === '#') e.preventDefault();
            };
        });
    });
</script>

<body>
    <!-- Sticky Wrapper Start -->
    <div class="sticky-top">
        <!-- Topbar Start -->
        <div class="container-fluid text-white d-none d-lg-flex wow fadeIn shadow-sm"
            style="border-bottom: 3px solid #041d33; background-color: #154D71;">
            <div class="container py-3">
                <div class="d-flex align-items-center">
                    <a href="/" class="d-flex align-items-center text-decoration-none">
                        <img src="/assets/img/AKFAR.png" alt="Logo Akademi Farmasi" class="me-2" style="height:60px;">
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
        <!-- Topbar End -->

        <!-- Navbar Start -->
        <div class="container-fluid wow fadeIn navbar-custom" data-wow-delay="0.1s">
            <div class="container">
                <nav class="navbar navbar-expand-lg navbar-dark p-lg-0">
                    <a href="/" class="navbar-brand d-flex align-items-center d-lg-none">
                        <img src="/assets/img/AKFAR.png" alt="Logo Akademi Farmasi" style="height:40px;" class="me-2">
                        <div class="d-flex flex-column">
                            <span class="fw-bold text-white" style="line-height:1;">AKADEMI FARMASI</span>
                            <small class="text-white" style="font-size:12px; line-height:1;">BHUMI HUSADA JAKARTA</small>
                        </div>
                    </a>
                    <button class="navbar-toggler" type="button"
                        data-bs-toggle="collapse" data-bs-target="#navbarCollapse"
                        aria-controls="navbarCollapse" aria-expanded="false" aria-label="Toggle navigation">
                        <span class="navbar-toggler-icon"></span>
                    </button>
                    <div class="collapse navbar-collapse" id="navbarCollapse">
                        <div class="navbar-nav mx-auto">
                            <a href="/" class="nav-item nav-link">Beranda</a>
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
                                    <a href="team.html" class="dropdown-item">Alumni</a>
                                    <a href="http://library.akfarbhumihusada.ac.id/" target="_blank" class="dropdown-item">Perpustakaan</a>
                                    <a href="http://sdm.akfarbhumihusada.ac.id/" target="_blank" class="dropdown-item">SIM SDM</a>
                                    <a href="http://inventaris.akfarbhumihusada.ac.id/" target="_blank" class="dropdown-item">Inventaris</a>
                                </div>
                            </div>
                            <a href="/kontak" class="nav-item nav-link">Kontak</a>
                            <a href="/pmb" class="nav-item nav-link">PMB</a>
                        </div>
                    </div>
                </nav>
            </div>
        </div>
        <!-- Navbar End -->
    </div>
    <!-- Sticky Wrapper End -->

    <div class="container my-4">
        <div class="row g-4">
            <!-- Kiri: Berita Utama -->
            <div class="col-lg-8 news-left">
                <article class="article-wrap">
                    @if($berita->gambar_url)
                    <img src="{{ $berita->gambar_url }}" class="article-cover" alt="{{ $berita->judul }}">
                    @endif

                    <div class="meta-row">
                        <div class="date-box">
                            <div class="day">{{ optional($berita->created_at)->format('d') }}</div>
                            <div class="month">{{ \Illuminate\Support\Str::upper(optional($berita->created_at)->format('M')) }}</div>
                        </div>
                        <div class="flex-grow-1">
                            <h1 class="news-title">{{ $berita->judul }}</h1>
                            <div class="meta-author"><i class="bi bi-person"></i> Admin</div>
                        </div>
                    </div>

                    <div class="article-body">
                        {!! nl2br(e($berita->isi)) !!}
                    </div>
                </article>
            </div>

            <!-- Kanan: Berita Lainnya -->
            <div class="col-lg-4">
                <div class="ps-lg-3 side-list">
                    <h5 class="mb-3">Berita Lainnya</h5>
                    @forelse($berita_lain as $item)
                    <div class="item">
                        <a href="{{ route('berita.show', $item->id) }}">
                            <img src="{{ $item->gambar_url }}" alt="{{ $item->judul }}" class="thumb">
                        </a>
                        <div>
                            <a href="{{ route('berita.show', $item->id) }}" class="fw-semibold text-decoration-none text-dark d-block title">
                                {{ \Illuminate\Support\Str::limit($item->judul, 80) }}
                            </a>
                            <small>{{ optional($item->created_at)->format('d M Y') }}</small>
                        </div>
                    </div>
                    @empty
                    <p class="text-muted">Belum ada berita lain.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    <!-- Footer Start -->
    <footer class="footer-akfar text-white">
        <div class="container">
            <div class="row justify-content-center text-center">
                <div class="col-lg-8">
                    <div class="mb-3">
                        <img src="{{ asset('/assets/img/AKFAR.png') }}" class="logo-img" alt="Logo">
                    </div>
                    <h3 class="fw-bold mb-2 text-white">AKADEMI FARMASI</h3>
                    <h3 class="fw-bold mb-4 text-white">BHUMI HUSADA JAKARTA</h3>
                    <p class="address mb-3"><i class="fa fa-map-marker-alt me-2 text-warning"></i>Jl. Pengantin Ali No.6A Ciracas, Jakarta Timur</p>
                    <div class="d-flex flex-column flex-md-row justify-content-center align-items-center gap-3">
                        <span><i class="fa fa-envelope me-2 text-warning"></i> info@akfarbhj.ac.id</span>
                        <span><i class="fa fa-phone me-2 text-warning"></i> 021-22821599 / 0812-1328-6914</span>
                    </div>
                </div>
            </div>
        </div>
        <div class="footer-illustration"></div>
    </footer>
    <!-- Footer End -->

    <!-- Back to Top -->
    <a href="#" class="btn btn-lg btn-primary btn-lg-square back-to-top"><i class="bi bi-arrow-up"></i></a>

    <!-- JavaScript Libraries -->
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.1/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="/assets/lib/wow/wow.min.js"></script>
    <script src="/assets/lib/easing/easing.min.js"></script>
    <script src="/assets/lib/waypoints/waypoints.min.js"></script>
    <script src="/assets/lib/counterup/counterup.min.js"></script>
    <script src="/assets/lib/owlcarousel/owl.carousel.min.js"></script>
    <script src="/assets/js/main.js"></script>
</body>

</html>