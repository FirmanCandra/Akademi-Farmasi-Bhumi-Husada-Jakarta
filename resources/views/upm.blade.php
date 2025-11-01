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


                    {{-- Menu Collapse --}}
                    <div class="collapse navbar-collapse" id="navbarCollapse">
                        {{-- PUSATKAN MENU: mx-auto di .navbar-nav --}}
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
                                <a href="#" class="nav-link active dropdown-toggle" data-bs-toggle="dropdown">Akademik</a>
                                <div class="dropdown-menu rounded-0 rounded-bottom m-0">
                                    <a href="http://siato.akfarbhumihusada.ac.id/account/login" target="_blank" class="dropdown-item">SIATO</a>
                                    <a href="/kompetensi" class=" dropdown-item">kompetensi</a>
                                    <a href="/upm" class="drop-item active dropdown-item">UPM</a>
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
    <!-- Sticky Wrapper End -->

    <!-- Konten -->
    <div class="container my-5">
        <div class="row">
            <!-- Sidebar Profil (desktop kiri, mobile bawah) -->
            <div class="col-lg-3 order-lg-1 order-2 mt-4 mt-lg-0">
                <h5 class="heading-custom">Profil</h5>
                <hr style="border: 2px solid #041d33; width: 100px; opacity:1; margin: 10px 0 20px 0;">
                <div class="list-group custom-list">
                    <a href="http://siato.akfarbhumihusada.ac.id/account/login" class="list-group-item">SIATO</a>
                    <a href="/kompetensi" class="list-group-item ">Kompetensi</a>
                    <a href="/upm" class="list-group-item active">UPM</a>
                </div>
            </div>

            <!-- Isi Konten -->
            <div class="col-lg-9 order-lg-2 order-1 content-area">
                <!-- Judul Utama -->
                <div class="text-center">
                    <h4 class="heading-title">UPM</h4>
                    <hr class="divider">
                </div>

                <!-- Subjudul & Konten -->
                <section class="my-4">
                    <h5 class="heading-custom">Daftar Pedoman UPM</h5>
                    <div class="table-responsive">
                        <table class="table align-middle">
                            <thead>
                                <tr>
                                    <th style="width:60px">No</th>
                                    <th>Pedoman</th>
                                    <th style="width:160px" class="text-end">Download</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>1</td>
                                    <td>Buku Panduan PKL</td>
                                    <td class="text-end"><a class="btn btn-sm btn-primary" href="https://akfarbhj.ac.id/src/pdf/buku%20panduan%20pkl.pdf" target="_blank" rel="noopener">Download</a></td>
                                </tr> <!-- :contentReference[oaicite:0]{index=0} -->
                                <tr>
                                    <td>2</td>
                                    <td>Buku Panduan Tracer Study</td>
                                    <td class="text-end"><a class="btn btn-sm btn-primary" href="https://akfarbhj.ac.id/src/pdf/BUKU%20PANDUAN%20TRACER%20STUDY.pdf" target="_blank" rel="noopener">Download</a></td>
                                </tr> <!-- :contentReference[oaicite:1]{index=1} -->
                                <tr>
                                    <td>3</td>
                                    <td>Bimbingan dan Konseling Mahasiswa</td>
                                    <td class="text-end"><a class="btn btn-sm btn-primary" href="https://akfarbhj.ac.id/src/pdf/Buku%20Pedoman%20Bimbingan%20dan%20Konseling%20Mahasiswa%20%202017.pdf" target="_blank" rel="noopener">Download</a></td>
                                </tr> <!-- :contentReference[oaicite:2]{index=2} -->
                                <tr>
                                    <td>4</td>
                                    <td>Kode Etik AKFAR BHJ A5 dan SK</td>
                                    <td class="text-end"><a class="btn btn-sm btn-primary" href="https://akfarbhj.ac.id/src/pdf/Buku%20Pedoman%20KODE%20ETIK%20AKFAR%20BHJ%20A5%20dan%20SK.pdf" target="_blank" rel="noopener">Download</a></td>
                                </tr> <!-- :contentReference[oaicite:3]{index=3} -->
                                <tr>
                                    <td>5</td>
                                    <td>Panduan & Instrumen Monev Kinerja Dosen</td>
                                    <td class="text-end"><a class="btn btn-sm btn-primary" href="https://akfarbhj.ac.id/src/pdf/Panduan%20dan%20Instrumen%20Monev%20Kinerja%20Dosen%202016.pdf" target="_blank" rel="noopener">Download</a></td>
                                </tr> <!-- :contentReference[oaicite:4]{index=4} -->
                                <tr>
                                    <td>6</td>
                                    <td>Panduan & Instrumen Monev Kinerja Dosen (duplikat)</td>
                                    <td class="text-end"><a class="btn btn-sm btn-primary" href="https://akfarbhj.ac.id/src/pdf/Panduan%20dan%20Instrumen%20Monev%20Kinerja%20Dosen%202016.pdf" target="_blank" rel="noopener">Download</a></td>
                                </tr> <!-- :contentReference[oaicite:5]{index=5} -->
                                <tr>
                                    <td>7</td>
                                    <td>Panduan Kompetensi Lulusan</td>
                                    <td class="text-end"><a class="btn btn-sm btn-primary" href="https://akfarbhj.ac.id/src/pdf/Panduan%20Kompetensi%20Lulusan.pdf" target="_blank" rel="noopener">Download</a></td>
                                </tr> <!-- :contentReference[oaicite:6]{index=6} -->
                                <tr>
                                    <td>8</td>
                                    <td>Panduan Kurikulum</td>
                                    <td class="text-end"><a class="btn btn-sm btn-primary" href="https://akfarbhj.ac.id/src/pdf/Panduan%20kurikulum.pdf" target="_blank" rel="noopener">Download</a></td>
                                </tr> <!-- :contentReference[oaicite:7]{index=7} -->
                                <tr>
                                    <td>9</td>
                                    <td>Panduan Monev Penelitian</td>
                                    <td class="text-end"><a class="btn btn-sm btn-primary" href="https://akfarbhj.ac.id/src/pdf/Panduan%20Monev%20Penelitian.pdf" target="_blank" rel="noopener">Download</a></td>
                                </tr> <!-- :contentReference[oaicite:8]{index=8} -->
                                <tr>
                                    <td>10</td>
                                    <td>Panduan Monev Pengabmas</td>
                                    <td class="text-end"><a class="btn btn-sm btn-primary" href="https://akfarbhj.ac.id/src/pdf/Panduan%20Monev%20Pengabmas.pdf" target="_blank" rel="noopener">Download</a></td>
                                </tr> <!-- :contentReference[oaicite:9]{index=9} -->
                                <tr>
                                    <td>11</td>
                                    <td>Panduan Mutu Kelulusan</td>
                                    <td class="text-end"><a class="btn btn-sm btn-primary" href="https://akfarbhj.ac.id/src/pdf/PANDUAN%20MUTU%20KELULUSAN.pdf" target="_blank" rel="noopener">Download</a></td>
                                </tr> <!-- :contentReference[oaicite:10]{index=10} -->
                                <tr>
                                    <td>12</td>
                                    <td>Panduan Mutu Kepegawaian</td>
                                    <td class="text-end"><a class="btn btn-sm btn-primary" href="https://akfarbhj.ac.id/src/pdf/PANDUAN%20MUTU%20KEPEGAWAIAN.pdf" target="_blank" rel="noopener">Download</a></td>
                                </tr> <!-- :contentReference[oaicite:11]{index=11} -->
                                <tr>
                                    <td>13</td>
                                    <td>Panduan Mutu Laboratorium</td>
                                    <td class="text-end"><a class="btn btn-sm btn-primary" href="https://akfarbhj.ac.id/src/pdf/PANDUAN%20MUTU%20LABORATORIUM.pdf" target="_blank" rel="noopener">Download</a></td>
                                </tr> <!-- :contentReference[oaicite:12]{index=12} -->
                                <tr>
                                    <td>14</td>
                                    <td>Panduan Mutu Penilaian Akademik</td>
                                    <td class="text-end"><a class="btn btn-sm btn-primary" href="https://akfarbhj.ac.id/src/pdf/PANDUAN%20MUTU%20Penilaian%20Akademik.pdf" target="_blank" rel="noopener">Download</a></td>
                                </tr> <!-- :contentReference[oaicite:13]{index=13} -->
                                <tr>
                                    <td>15</td>
                                    <td>Panduan Pengabdian kepada Masyarakat</td>
                                    <td class="text-end"><a class="btn btn-sm btn-primary" href="https://akfarbhj.ac.id/src/pdf/Panduan%20Pengabdian-kepada-Masyarakat-2017.pdf" target="_blank" rel="noopener">Download</a></td>
                                </tr> <!-- :contentReference[oaicite:14]{index=14} -->
                                <tr>
                                    <td>16</td>
                                    <td>Pedoman Akademik</td>
                                    <td class="text-end"><a class="btn btn-sm btn-primary" href="https://akfarbhj.ac.id/src/pdf/Pedoman%20Akademik.pdf" target="_blank" rel="noopener">Download</a></td>
                                </tr> <!-- :contentReference[oaicite:15]{index=15} -->
                                <tr>
                                    <td>17</td>
                                    <td>Pedoman Beasiswa</td>
                                    <td class="text-end"><a class="btn btn-sm btn-primary" href="https://akfarbhj.ac.id/src/pdf/Pedoman-Beasiswa.pdf" target="_blank" rel="noopener">Download</a></td>
                                </tr> <!-- :contentReference[oaicite:16]{index=16} -->
                                <tr>
                                    <td>18</td>
                                    <td>Pedoman Evaluasi Manajemen Laboratorium</td>
                                    <td class="text-end"><a class="btn btn-sm btn-primary" href="https://akfarbhj.ac.id/src/pdf/Pedoman%20Monev%20Layanan%20Mahasiswa.pdf" target="_blank" rel="noopener">Download</a></td>
                                </tr> <!-- (judul di situs menyebut 'evaluasi manajemen lab' namun file yang tersedia adalah Monev Layanan Mhs). :contentReference[oaicite:17]{index=17} -->
                                <tr>
                                    <td>19</td>
                                    <td>Pedoman Kerjasama</td>
                                    <td class="text-end"><a class="btn btn-sm btn-primary" href="https://akfarbhj.ac.id/src/pdf/PEDOMAN%20KERJASAMA.pdf" target="_blank" rel="noopener">Download</a></td>
                                </tr> <!-- :contentReference[oaicite:18]{index=18} -->
                                <tr>
                                    <td>20</td>
                                    <td>Pedoman Layanan Bimbingan Karir</td>
                                    <td class="text-end"><a class="btn btn-sm btn-primary" href="https://akfarbhj.ac.id/src/pdf/PEDOMAN-LAYANAN-BIMBINGAN-KARIR.pdf" target="_blank" rel="noopener">Download</a></td>
                                </tr> <!-- :contentReference[oaicite:19]{index=19} -->
                                <tr>
                                    <td>21</td>
                                    <td>Pedoman Manajemen K3</td>
                                    <td class="text-end"><a class="btn btn-sm btn-primary" href="https://akfarbhj.ac.id/src/pdf/Pedoman%20Monev%20Layanan%20Mahasiswa.pdf" target="_blank" rel="noopener">Download</a></td>
                                </tr> <!-- (tautan pada situs mengarah ke file ini). :contentReference[oaicite:20]{index=20} -->
                                <tr>
                                    <td>22</td>
                                    <td>Pedoman Minat dan Bakat</td>
                                    <td class="text-end"><a class="btn btn-sm btn-primary" href="https://akfarbhj.ac.id/src/pdf/Pedoman%20Monev%20Prodi%20%28kurikulum%20dll%29.pdf" target="_blank" rel="noopener">Download</a></td>
                                </tr> <!-- (tautan pada situs mengarah ke file ini). :contentReference[oaicite:21]{index=21} -->
                                <tr>
                                    <td>23</td>
                                    <td>Pedoman Monev Layanan Mahasiswa</td>
                                    <td class="text-end"><a class="btn btn-sm btn-primary" href="https://akfarbhj.ac.id/src/pdf/Pedoman%20Monev%20Layanan%20Mahasiswa.pdf" target="_blank" rel="noopener">Download</a></td>
                                </tr> <!-- :contentReference[oaicite:22]{index=22} -->
                                <tr>
                                    <td>24</td>
                                    <td>Pedoman Monev Prodi (Kurikulum dlsb.)</td>
                                    <td class="text-end"><a class="btn btn-sm btn-primary" href="https://akfarbhj.ac.id/src/pdf/Pedoman%20Monev%20Prodi%20%28kurikulum%20dll%29.pdf" target="_blank" rel="noopener">Download</a></td>
                                </tr> <!-- :contentReference[oaicite:23]{index=23} -->
                                <tr>
                                    <td>25</td>
                                    <td>Pedoman Mutu Pengelolaan Dana</td>
                                    <td class="text-end"><a class="btn btn-sm btn-primary" href="https://akfarbhj.ac.id/src/pdf/Pedoman%20Mutu%20Pengelolaan%20Dana.pdf" target="_blank" rel="noopener">Download</a></td>
                                </tr> <!-- :contentReference[oaicite:24]{index=24} -->
                                <tr>
                                    <td>26</td>
                                    <td>Pedoman Mutu Perkuliahan 1</td>
                                    <td class="text-end"><a class="btn btn-sm btn-primary" href="https://akfarbhj.ac.id/src/pdf/Pedoman%20Mutu%20Perkuliahan_1.pdf" target="_blank" rel="noopener">Download</a></td>
                                </tr> <!-- :contentReference[oaicite:25]{index=25} -->
                                <tr>
                                    <td>27</td>
                                    <td>Pedoman Mutu Perkuliahan 2</td>
                                    <td class="text-end"><a class="btn btn-sm btn-primary" href="https://akfarbhj.ac.id/src/pdf/Pedoman%20Mutu%20Perkuliahan_2.pdf" target="_blank" rel="noopener">Download</a></td>
                                </tr> <!-- :contentReference[oaicite:26]{index=26} -->
                                <tr>
                                    <td>28</td>
                                    <td>Pedoman Penelitian (full)</td>
                                    <td class="text-end"><a class="btn btn-sm btn-primary" href="https://akfarbhj.ac.id/src/pdf/pedoman%20penelitian%20full.pdf" target="_blank" rel="noopener">Download</a></td>
                                </tr> <!-- :contentReference[oaicite:27]{index=27} -->
                                <tr>
                                    <td>29</td>
                                    <td>Pedoman Penempatan Kerja & Karir</td>
                                    <td class="text-end"><a class="btn btn-sm btn-primary" href="https://akfarbhj.ac.id/src/pdf/Pedoman%20Penempatan%20Kerja%20dan%20karir.pdf" target="_blank" rel="noopener">Download</a></td>
                                </tr> <!-- :contentReference[oaicite:28]{index=28} -->
                                <tr>
                                    <td>30</td>
                                    <td>Pedoman Penelitian Rekam Jejak Kinerja Dosen</td>
                                    <td class="text-end"><a class="btn btn-sm btn-primary" href="https://akfarbhj.ac.id/src/pdf/Pedoman%20Penilitian%20Rekam%20jejak%20Kerja%20Dosen.pdf" target="_blank" rel="noopener">Download</a></td>
                                </tr> <!-- :contentReference[oaicite:29]{index=29} -->
                                <tr>
                                    <td>31</td>
                                    <td>Pedoman Perpustakaan</td>
                                    <td class="text-end"><a class="btn btn-sm btn-primary" href="https://akfarbhj.ac.id/src/pdf/Pedoman%20Perpustakaan.pdf" target="_blank" rel="noopener">Download</a></td>
                                </tr> <!-- :contentReference[oaicite:30]{index=30} -->
                                <tr>
                                    <td>32</td>
                                    <td>Pedoman PMB</td>
                                    <td class="text-end"><a class="btn btn-sm btn-primary" href="https://akfarbhj.ac.id/src/pdf/pedoman%20pmb.pdf" target="_blank" rel="noopener">Download</a></td>
                                </tr> <!-- :contentReference[oaicite:31]{index=31} -->
                                <tr>
                                    <td>33</td>
                                    <td>Pedoman Rekruitmen KaProdi</td>
                                    <td class="text-end"><a class="btn btn-sm btn-primary" href="https://akfarbhj.ac.id/src/pdf/Pedoman%20Rekruitmen%20%20KaProdi.pdf" target="_blank" rel="noopener">Download</a></td>
                                </tr> <!-- :contentReference[oaicite:32]{index=32} -->
                                <tr>
                                    <td>34</td>
                                    <td>Pedoman Rekruitmen / Sistem Seleksi</td>
                                    <td class="text-end"><a class="btn btn-sm btn-primary" href="https://akfarbhj.ac.id/src/pdf/PEDOMAN%20REKRUITMEN%20-SISTEM-SELEKSI.pdf" target="_blank" rel="noopener">Download</a></td>
                                </tr> <!-- :contentReference[oaicite:33]{index=33} -->
                                <tr>
                                    <td>35</td>
                                    <td>Pedoman Sarana & Prasarana</td>
                                    <td class="text-end"><a class="btn btn-sm btn-primary" href="https://akfarbhj.ac.id/src/pdf/PEDOMAN%20TATA%20KELOLA%20PRODI.pdf" target="_blank" rel="noopener">Download</a></td>
                                </tr> <!-- (tautan di situs menuju file TATA KELOLA PRODI). :contentReference[oaicite:34]{index=34} -->
                                <tr>
                                    <td>36</td>
                                    <td>Pedoman Soft Skills</td>
                                    <td class="text-end"><a class="btn btn-sm btn-primary" href="https://akfarbhj.ac.id/src/pdf/PEDOMAN%20TATA%20KELOLA%20PRODI.pdf" target="_blank" rel="noopener">Download</a></td>
                                </tr> <!-- (tautan di situs menuju file TATA KELOLA PRODI). :contentReference[oaicite:35]{index=35} -->
                                <tr>
                                    <td>37</td>
                                    <td>Pedoman Tata Kelola Prodi</td>
                                    <td class="text-end"><a class="btn btn-sm btn-primary" href="https://akfarbhj.ac.id/src/pdf/PEDOMAN%20TATA%20KELOLA%20PRODI.pdf" target="_blank" rel="noopener">Download</a></td>
                                </tr> <!-- :contentReference[oaicite:36]{index=36} -->
                                <tr>
                                    <td>38</td>
                                    <td>Pedoman Tugas Akhir</td>
                                    <td class="text-end"><a class="btn btn-sm btn-primary" href="https://akfarbhj.ac.id/src/pdf/Pedoman_Tugas%20Akhir%20.pdf" target="_blank" rel="noopener">Download</a></td>
                                </tr> <!-- :contentReference[oaicite:37]{index=37} -->
                                <tr>
                                    <td>39</td>
                                    <td>Pedoman Tugas Belajar Dosen</td>
                                    <td class="text-end"><a class="btn btn-sm btn-primary" href="https://akfarbhj.ac.id/src/pdf/Pedoman%20Tugas%20Belajar%20Dosen.pdf" target="_blank" rel="noopener">Download</a></td>
                                </tr> <!-- :contentReference[oaicite:38]{index=38} -->
                                <tr>
                                    <td>40</td>
                                    <td>SOP Pedoman PKM Bidang Farmasi</td>
                                    <td class="text-end"><a class="btn btn-sm btn-primary" href="https://akfarbhj.ac.id/src/pdf/SOP%20Pedoman%20PKM%20bidang%20Farmasi.pdf" target="_blank" rel="noopener">Download</a></td>
                                </tr> <!-- :contentReference[oaicite:39]{index=39} -->
                            </tbody>
                        </table>
                    </div>
                </section>

                <!-- === END SECTION === -->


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
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="/assets/lib/wow/wow.min.js"></script>
    <script src="/assets/lib/easing/easing.min.js"></script>
    <script src="/assets/lib/waypoints/waypoints.min.js"></script>
    <script src="/assets/lib/counterup/counterup.min.js"></script>
    <script src="/assets/lib/owlcarousel/owl.carousel.min.js"></script>

    <!-- Template Javascript -->
    <script src="/assets/js/main.js"></script>
</body>

</html>