{{-- resources/views/programs/show.blade.php --}}
@php use Illuminate\Support\Str; @endphp
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>AKFAR BHUMI HUSADA JAKARTA</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">

    <link href="/assets/img/AKFAR.PNG" rel="icon">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&family=Roboto:wght@700;800&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.4/font/bootstrap-icons.css">
    <link href="/assets/lib/animate/animate.min.css" rel="stylesheet">
    <link href="/assets/lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/css/bootstrap.min.css" rel="stylesheet">
    <link href="/assets/css/style.css" rel="stylesheet">

    <style>
        :root {
            --brand: #041d33;
            --accent: #FFC107;
        }

        /* Title area */
        .page-title-wrap {
            text-align: center;
            margin-top: 1.5rem;
        }

        .page-title-badge {
            display: inline-block;
            background: var(--accent);
            color: var(--brand);
            padding: .25rem .75rem;
            border-radius: .4rem;
            font-weight: 700;
        }

        .page-subtitle {
            color: var(--brand);
            margin-top: .5rem;
            margin-bottom: .75rem;
        }

        .page-underline {
            height: 6px;
            width: 100%;
            background: var(--accent);
            border-radius: 3px;
            margin-bottom: 1.25rem;
        }

        /* Items */
        .program-item {
            margin-bottom: 2.25rem;
        }

        .program-item h5 {
            text-align: center;
            color: #111;
            margin-bottom: .25rem;
        }

        .program-item .desc {
            text-align: center;
            color: #333;
            margin-bottom: 1rem;
        }

        .gallery-img {
            height: 160px;
            object-fit: cover;
            border-radius: .5rem;
            width: 100%;
        }

        /* small spacing tweak on mobile */
        @media (max-width: 575.98px) {
            .gallery-img {
                height: 140px;
            }
        }
    </style>
</head>

<!-- simple navbar fix (punyamu) -->
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const toggleBtn = document.querySelector('.navbar-toggler');
        const collapse = document.querySelector('#navbarCollapse');
        if (!toggleBtn || !collapse) return;
        toggleBtn.removeAttribute('data-bs-toggle');
        toggleBtn.removeAttribute('data-bs-target');
        toggleBtn.onclick = function(e) {
            e.preventDefault();
            const show = (collapse.style.display === 'none' || collapse.style.display === '');
            collapse.style.display = show ? 'block' : 'none';
            collapse.classList.toggle('show', show);
            this.setAttribute('aria-expanded', show ? 'true' : 'false');
            this.classList.toggle('collapsed', !show);
        };
        document.querySelectorAll('.dropdown-toggle').forEach(t => {
            t.removeAttribute('data-bs-toggle');
            t.onclick = function(e) {
                e.preventDefault();
                e.stopPropagation();
                const menu = this.nextElementSibling;
                if (!menu) return;
                document.querySelectorAll('.dropdown-menu').forEach(m => {
                    if (m !== menu) m.style.display = 'none';
                });
                const show = (menu.style.display === 'none' || menu.style.display === '');
                menu.style.display = show ? 'block' : 'none';
            };
        });
        document.querySelectorAll('.dropdown-item').forEach(i => {
            i.onclick = function(e) {
                const dd = this.closest('.dropdown-menu');
                if (dd) dd.style.display = 'none';
                if (this.getAttribute('href') === '#') e.preventDefault();
            };
        });
    });
</script>

<body>
    {{-- ===== Topbar & Navbar (punyamu, tidak diubah) ===== --}}
    <div class="sticky-top">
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
                        <small class="ms-4 text-white"><i class="fa fa-map-marker-alt me-2" style="color:#FFC107;"></i>Jl. Pengantin Ali No.6A Ciracas, Jakarta Timur</small>
                        <small class="ms-4 text-white"><i class="fa fa-envelope me-2" style="color:#FFC107;"></i>info@akfarbhj.ac.id</small>
                        <small class="ms-4 text-white"><i class="fa fa-phone-alt me-2" style="color:#FFC107;"></i>021-22821599 / 0812-1328-6914</small>
                    </div>
                </div>
            </div>
        </div>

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
                    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarCollapse"
                        aria-controls="navbarCollapse" aria-expanded="false" aria-label="Toggle navigation">
                        <span class="navbar-toggler-icon"></span>
                    </button>
                    <div class="collapse navbar-collapse" id="navbarCollapse">
                        <div class="navbar-nav mx-auto">
                            <a href="/" class="nav-item nav-link active">Beranda</a>
                            <div class="nav-item dropdown">
                                <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">Profil</a>
                                <div class="dropdown-menu rounded-0 rounded-bottom m-0">
                                    <a href="profil" class="dropdown-item">Tentang Akfar</a>
                                    <a href="sejarah" class="dropdown-item">Sejarah</a>
                                    <a href="visimisi" class="dropdown-item">Visi Misi</a>
                                    <a href="struktur" class="dropdown-item">Struktur Organisasi</a>
                                    <a href="akreditasi" class="dropdown-item">Akreditasi</a>
                                    <a href="lambang" class="dropdown-item">Makna Lambang</a>
                                </div>
                            </div>
                            <div class="nav-item dropdown">
                                <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">Akademik</a>
                                <div class="dropdown-menu rounded-0 rounded-bottom m-0">
                                    <a href="http://siato.akfarbhumihusada.ac.id/account/login" target="_blank" class="dropdown-item">SIATO</a>
                                    <a href="kompetensi" class="dropdown-item">kompetensi</a>
                                    <a href="upm" class="dropdown-item">UPM</a>
                                </div>
                            </div>
                            <div class="nav-item dropdown">
                                <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">Prodi</a>
                                <div class="dropdown-menu rounded-0 rounded-bottom m-0">
                                    <a href="farmasi" class="dropdown-item">Farmasi</a>
                                </div>
                            </div>
                            <div class="nav-item dropdown">
                                <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">Lainnya</a>
                                <div class="dropdown-menu rounded-0 rounded-bottom m-0">
                                    <a href="adia" class="dropdown-item">ADIA</a>
                                    <a href="ppks" class="dropdown-item">PPKS</a>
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
    </div>
    {{-- ===== End Topbar & Navbar ===== --}}

    <div class="container py-4">

        {{-- HAPUS tombol kembali: sudah tidak ada --}}

        {{-- Judul + subtitle + garis --}}
        <div class="page-title-wrap">
            <h2 class="mb-0">
                <span class="page-title-badge">{{ $program->title }}</span>
            </h2>
            @if($program->excerpt)
            <p class="page-subtitle">{{ $program->excerpt }}</p>
            @endif
            <div class="page-underline"></div>
        </div>

        {{-- LIST ITEM tanpa card/border, judul & deskripsi di tengah --}}
        @forelse(($program->items ?? []) as $item)
        <section class="program-item">
            <h5>{{ $item->title }}</h5>

            @if($item->description)
            <div class="desc">{{ $item->description }}</div>
            @endif

            @php $images = collect($item->images ?? [])->pluck('path')->filter(); @endphp
            @if($images->count())
            <div class="row g-3">
                @foreach($images as $img)
                <div class="col-6 col-md-3">
                    <img class="gallery-img"
                        src="{{ Str::startsWith($img, ['http://','https://']) ? $img : asset('storage/'.$img) }}"
                        alt="foto">
                </div>
                @endforeach
            </div>
            @endif
        </section>
        @empty
        <div class="alert alert-light border">Belum ada item pada program ini.</div>
        @endforelse
    </div>

    {{-- Footer (punyamu) --}}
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

    <a href="#" class="btn btn-lg btn-primary btn-lg-square back-to-top"><i class="bi bi-arrow-up"></i></a>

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