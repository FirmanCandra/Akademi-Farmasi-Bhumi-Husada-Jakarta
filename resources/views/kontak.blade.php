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
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&family=Roboto:wght@700;800&display=swap"
        rel="stylesheet">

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
</head>


<!-- Masukkan script ini sebelum </body> -->
<script>
    document.addEventListener('DOMContentLoaded', function() {
        console.log('Simple navbar fix loading...');

        const toggleBtn = document.querySelector('.navbar-toggler');
        const collapse = document.querySelector('#navbarCollapse');

        if (!toggleBtn || !collapse) return;

        // Hapus Bootstrap handlers
        toggleBtn.removeAttribute('data-bs-toggle');
        toggleBtn.removeAttribute('data-bs-target');

        // Simple toggle dengan CSS langsung
        toggleBtn.onclick = function(e) {
            e.preventDefault();
            console.log('Hamburger clicked');

            const isHidden = collapse.style.display === 'none' || collapse.style.display === '';

            if (isHidden) {
                // BUKA
                collapse.style.display = 'block';
                collapse.classList.add('show');
                this.setAttribute('aria-expanded', 'true');
                this.classList.remove('collapsed');
                console.log('Navbar OPENED');
            } else {
                // TUTUP
                collapse.style.display = 'none';
                collapse.classList.remove('show');
                this.setAttribute('aria-expanded', 'false');
                this.classList.add('collapsed');
                console.log('Navbar CLOSED');
            }
        };

        // Dropdown handling yang simple
        document.querySelectorAll('.dropdown-toggle').forEach(toggle => {
            toggle.removeAttribute('data-bs-toggle');

            toggle.onclick = function(e) {
                e.preventDefault();
                e.stopPropagation();
                console.log('Dropdown clicked:', this.textContent.trim());

                const menu = this.nextElementSibling;
                if (menu && menu.classList.contains('dropdown-menu')) {
                    // Close other dropdowns
                    document.querySelectorAll('.dropdown-menu').forEach(otherMenu => {
                        if (otherMenu !== menu) {
                            otherMenu.style.display = 'none';
                        }
                    });

                    // Toggle this dropdown
                    const isHidden = menu.style.display === 'none' || menu.style.display === '';
                    menu.style.display = isHidden ? 'block' : 'none';
                    console.log('Dropdown', isHidden ? 'OPENED' : 'CLOSED');
                }
            };
        });

        // Dropdown items
        document.querySelectorAll('.dropdown-item').forEach(item => {
            item.onclick = function(e) {
                console.log('Dropdown item clicked:', this.textContent.trim());

                // Close dropdown only
                const dropdown = this.closest('.dropdown-menu');
                if (dropdown) {
                    dropdown.style.display = 'none';
                }

                // Don't close navbar - let user use hamburger
                // Only prevent default if it's # link
                if (this.getAttribute('href') === '#') {
                    e.preventDefault();
                }
            };
        });

        console.log('Simple fix applied!');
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

                    <!-- Brand khusus mobile -->
                    <a href="/" class="navbar-brand d-flex align-items-center d-lg-none">
                        <img src="/assets/img/AKFAR.png" alt="Logo Akademi Farmasi" style="height:40px;" class="me-2">
                        <div class="d-flex flex-column">
                            <span class="fw-bold text-white" style="line-height:1;">AKADEMI FARMASI</span>
                            <small class="text-white" style="font-size:12px; line-height:1;">BHUMI HUSADA JAKARTA</small>
                        </div>
                    </a>

                    <!-- Toggle button -->
                    <button class="navbar-toggler" type="button"
                        data-bs-toggle="collapse"
                        data-bs-target="#navbarCollapse"
                        aria-controls="navbarCollapse"
                        aria-expanded="false"
                        aria-label="Toggle navigation">
                        <span class="navbar-toggler-icon"></span>
                    </button>

                    <!-- Menu Collapse -->
                    <div class="collapse navbar-collapse" id="navbarCollapse">
                        <!-- PUSATKAN MENU: mx-auto di .navbar-nav -->
                        <div class="navbar-nav mx-auto">
                            <a href="/" class="nav-item nav-link">Beranda</a>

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

                            <a href="/kontak" class="nav-item nav-link active">Kontak</a>
                            <a href="/pmb" class="nav-item nav-link">PMB</a>
                        </div>

                    </div>
                </nav>
            </div>
        </div>
        <!-- Navbar End -->

    </div>
    <!-- Sticky Wrapper End -->
    <div class="container py-5">
        <div class="section-header text-center mb-4">
            <h1 class="section-title">Hubungi Kami</h1>
            <div class="line mx-auto"></div>
            <p class="text-muted mt-2">Silakan isi formulir di bawah untuk mengirim pesan kepada kami.</p>
        </div>

        {{-- pesan sukses --}}
        @if(session('ok'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('ok') }}
            <button class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        @endif

        {{-- pesan error --}}
        @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $err)
                <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        <div class="row g-4">
            {{-- Info kampus --}}
            <div class="col-lg-5">
                <div class="card h-100 shadow-sm">
                    <div class="card-body">
                        <h5 class="mb-3">Informasi Kampus</h5>
                        <p><i class="bi bi-geo-alt text-primary me-2"></i>Jl. Pengantin Ali No.6A Ciracas, Jakarta Timur</p>
                        <p><i class="bi bi-envelope text-primary me-2"></i> info@akfarbhj.ac.id</p>
                        <p><i class="bi bi-telephone text-primary me-2"></i> 021-22821599 / 0812-1328-6914</p>

                        <div class="ratio ratio-16x9 mt-3">
                            <iframe
                                src="https://www.google.com/maps?q=Jl.+Pengantin+Ali+No.6A,+Ciracas,+Jakarta+Timur&output=embed"
                                allowfullscreen loading="lazy"></iframe>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Form kontak --}}
            <div class="col-lg-7">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <h5 class="mb-3">Formulir Kontak</h5>
                        <form method="POST" action="{{ route('contact.store') }}">
                            @csrf
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label">Nama *</label>
                                    <input type="text" name="name" class="form-control" value="{{ old('name') }}" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Email *</label>
                                    <input type="email" name="email" class="form-control" value="{{ old('email') }}" required>
                                </div>
                                <div class="col-12">
                                    <label class="form-label">Subjek</label>
                                    <input type="text" name="subject" class="form-control" value="{{ old('subject') }}">
                                </div>
                                <div class="col-12">
                                    <label class="form-label">Pesan *</label>
                                    <textarea name="message" rows="6" class="form-control" required>{{ old('message') }}</textarea>
                                </div>
                            </div>
                            <button class="btn btn-primary mt-3">Kirim Pesan</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>


    <!-- Footer Start -->
    <footer class="footer-akfar text-white">
        <div class="container">
            <div class="row justify-content-center text-center">
                <div class="col-lg-8">
                    <!-- Logo -->
                    <div class="mb-3">
                        <img src="{{ asset('/assets/img/AKFAR.png') }}" class="logo-img" alt="Logo">
                    </div>

                    <!-- Nama Kampus -->
                    <h3 class="fw-bold mb-2 text-white">AKADEMI FARMASI</h3>
                    <h3 class="fw-bold mb-4 text-white">BHUMI HUSADA JAKARTA</h3>

                    <!-- Alamat -->
                    <p class="address mb-3">
                        <i class="fa fa-map-marker-alt me-2 text-warning"></i>
                        Jl. Pengantin Ali No.6A Ciracas, Jakarta Timur
                    </p>

                    <!-- Kontak sejajar -->
                    <div class="d-flex flex-column flex-md-row justify-content-center align-items-center gap-3">
                        <span><i class="fa fa-envelope me-2 text-warning"></i> info@akfarbhj.ac.id</span>
                        <span><i class="fa fa-phone me-2 text-warning"></i> 021-22821599 / 0812-1328-6914</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Dekorasi bawah -->
        <div class="footer-illustration"></div>
    </footer>

    <!-- Footer End -->


    <!-- Back to Top -->
    <a href="#" class="btn btn-lg btn-primary btn-lg-square back-to-top"><i
            class="bi bi-arrow-up"></i></a>


    <!-- JavaScript Libraries -->
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.1/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="/assets/lib/wow/wow.min.js"></script>
    <script src="/assets/lib/easing/easing.min.js"></script>
    <script src="/assets/lib/waypoints/waypoints.min.js"></script>
    <script src="/assets/lib/counterup/counterup.min.js"></script>
    <script src="/assets/lib/owlcarousel/owl.carousel.min.js"></script>

    <!-- Template Javascript -->
    <script src="/assets/js/main.js"></script>
</body>

</html>