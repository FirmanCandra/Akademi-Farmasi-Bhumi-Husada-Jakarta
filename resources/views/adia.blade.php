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
                                <a href="#" class="nav-link active dropdown-toggle" data-bs-toggle="dropdown">Lainnya</a>
                                <div class="dropdown-menu rounded-0 rounded-bottom m-0">
                                    <a href="/adia" class="drop-item active dropdown-item">ADIA</a>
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

    <!-- Banner -->
    <div class="container-fluid p-0">
        <div class="banner position-relative">
            <img src="assets/img/adia.png" alt="Banner"
                class="img-fluid w-100 d-none d-md-block"
                style="height: 450px; object-fit: contain;">
            <img src="assets/img/adia.png" alt="Banner Mobile"
                class="img-fluid w-100 d-block d-md-none"
                style="height: 250px; object-fit: cover;">
        </div>
    </div>
    <!-- Konten -->
    <div class="container my-5">
        <div class="row">
            <!-- Sidebar Profil (desktop kiri, mobile bawah) -->
            <div class="col-lg-3 order-lg-1 order-2 mt-4 mt-lg-0">
                <h5 class="heading-custom">Lainnya</h5>
                <hr style="border: 2px solid #041d33; width: 100px; opacity:1; margin: 10px 0 20px 0;">
                <div class="list-group custom-list">
                    <a href="/adia" class="list-group-item active">ADIA</a>
                    <a href="/ppks" class="list-group-item">PPKS</a>
                    <a href="https://tracerstudy.kemdikbud.go.id/kuesioner" class="list-group-item">Alumni</a>
                    <a href="http://library.akfarbhumihusada.ac.id/" class="list-group-item">Perpustakaan</a>
                    <a href="http://sdm.akfarbhumihusada.ac.id/" class="list-group-item">SIM SDM</a>
                    <a href="http://inventaris.akfarbhumihusada.ac.id/" class="list-group-item">Inventaris</a>
                </div>
            </div>

            <!-- Isi Konten -->
            <div class="col-lg-9 order-lg-2 order-1 content-area">
                <!-- Judul Utama -->
                <div class="text-center">
                    <h4 class="heading-title">ADIA</h4>
                    <hr class="divider">
                </div>

                <!-- Subjudul & Konten -->
                <h5 class="heading-custom">Apa itu ADIA?
                </h5>
                <p>
                    ADIA merupakan singkatan dari Anti Dosa Pendidikan dan Integritas Akademik. Program ini adalah komitmen dari Akademi Farmasi Bhumi Husada (AFBH) untuk menciptakan lingkungan akademik yang bebas dari pelanggaran etika, seperti plagiarisme, kecurangan ujian, manipulasi data, dan pelanggaran lainnya. ADIA bertujuan membentuk karakter sivitas akademika yang menjunjung tinggi kejujuran, etika, dan tanggung jawab dalam seluruh proses akademik.
                </p>
                <h5 class="heading-custom">Siapa yang Dapat Melapor?
                </h5>
                <p>
                    Setiap orang dapat melaporkan dugaan pelanggaran terhadap nilai Integritas Akademik.
                </p>
                <h5 class="heading-custom">Apa Saja yang Dapat Dilaporkan?
                </h5>
                <p>
                    Bentuk-bentuk pelanggaran integritas akademik yang dapat dilaporkan antara lain :
                    Fabrikasi merupakan pembuatan data penelitian dan/atau informasi fiktif;
                    Falsifikasi merupakan perekayasaan data dan/atau informasi penelitian;
                    Plagiat merupakan perbuatan:
                    Mengambil sebagian atau seluruh karya milik orang lain tanpa menyebut sumber secara tepat;
                    Menulis ulang tanpa menggunakan bahasa sendiri sebagian atau seluruh karya milik orang lain walaupun menyebut sumber;
                    Mengambil sebagian atau seluruh karya atau gagasan milik sendiri yang telah diterbitkan tanpa menyebut sumber secara tepat.
                </p>
                <p>Kepengarangan yang tidak sah merupakan kegiatan seseorang yang tidak memiliki kontribusi dalam sebuah Karya Ilmiah berupa gagasan, pendapat, dan/atau peran aktif yang berhubungan dengan bidang keilmuan berupa :
                    Menggabungkan diri sebagai pengarang bersama tanpa memberikan kontribusi dalam karya;
                    Menghilangkan nama seseorang yang mempunyai kontribusi dalam karya;
                    Menyuruh orang lain untuk membuat karya sebagai karyanya tanpa memberikan kontribusi.
                </p>
                <p>Konflik kepentingan merupakan perbuatan menghasilkan Karya Ilmiah yang mengikuti keinginan untuk menguntungkan dan/atau merugikan pihak tertentu;
                    Pengajuan jamak merupakan perbuatan mengajukan naskah Karya Ilmiah yang sama pada lebih dari satu Jurnal Ilmiah yang berakibat dimuat pada lebih dari satu Jurnal Ilmiah;
                    Perjokian yaitu meminta jasa orang lain (dengan atau tanpa insentif) untuk menuliskan atau mengerjakan penugasan untuk mahasiswa tertentu, contoh pembuatan laporan, tugas akhir, dan lain-lain;
                    Menyamar sebagai orang lain atau meminta seseorang menyamar sebagai diri kita dalam kegiatan ujian atau kegiatan penilaian/akademik lainnya;
                    Memalsukan surat atau dokumen akademik Institut seperti: KRS, KHS, dan atau memalsukan nama atau tanda tangan pejabat Institut, dosen maupun pihak ketiga lainnya;
                    Gratifikasi yaitu tindakan menyenangkan orang lain yang dapat memberikan keuntungan bagi mahasiswa tersebut, seperti memberikan bingkisan kepada dosen atau penguji tugas akhir sebelum pelaksanaan ujian;
                </p>
                <h5 class="heading-custom">Bagaimana Cara Melapor?
                </h5>
                <p>
                    Silakan isi formulir pelaporan pelanggaran ADIA melalui tautan berikut:
                </p>
                <a href="https://drive.google.com/file/d/1oAmOz3oPgncRhYjMOz85Uz40z1FFvPTs/view?pli=1" class="btn">Klik Disini</a>
                <p>
                    Catatan: Identitas pelapor akan dijaga kerahasiaannya. Pelaporan dapat dilakukan secara anonim, namun semakin lengkap data yang diberikan, semakin cepat proses verifikasi dan tindak lanjut yang bisa dilakukan.
                </p>
                <h5 class="heading-custom">Apa yang Terjadi Setelah Pelaporan?
                </h5>
                <p>
                    Laporan akan di tindak lanjuti oleh Majelis Integritas Akademik
                    Majelis memverifikasi kelengkapan formulir
                    Majelis Integritas Akademik melakukan analisis fakta, bukti, dan pendapat ahli
                    Hasil disampaikan secara tertulis kepada pelapor dan terlapor
                    Direktur menetapkan keputusan final dan tidak dapat diganggu gugat
                    Seluruh proses didokumentasikan dan diarsipkan.
                </p>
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