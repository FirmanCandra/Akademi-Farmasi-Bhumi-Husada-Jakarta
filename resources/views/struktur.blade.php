<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>AKFAR BHUMI HUSADA JAKARTA</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">

    <!-- Favicon -->
    <link href="/assets/img/AKFAR.PNG" rel="icon">

    <!-- Fonts & Icons -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&family=Roboto:wght@700;800&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.4/font/bootstrap-icons.css">

    <!-- Libraries -->
    <link href="/assets/lib/animate/animate.min.css" rel="stylesheet">
    <link href="/assets/lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">

    <!-- Bootstrap -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/css/bootstrap.min.css" rel="stylesheet">

    <!-- Template CSS -->
    <link href="/assets/css/style.css" rel="stylesheet">

    <!-- ==== Custom tweaks ==== -->
    <style>
        :root {
            --brand: #041d33;
            /* judul, teks utama */
            --accent: #FFC107;
            /* warna aksen */
        }

        /* Tombol Detail */
        .btn-detail {
            border: 2px solid var(--brand);
            color: var(--brand);
            font-weight: 600;
            transition: all .22s ease-in-out;
        }

        .btn-detail:hover,
        .btn-detail:focus {
            background: var(--accent);
            color: var(--brand);
            border-color: var(--accent);
            transform: translateY(-1px);
        }

        /* Card rapi */
        .card.rounded-3 img {
            object-fit: cover;
        }

        /* ====== MODAL: gaya modern + tema ====== */
        .modal-modern .modal-content {
            border: 0;
            border-radius: 16px;
            box-shadow: 0 12px 40px rgba(0, 0, 0, .18);
            overflow: hidden;

            /* Tema permintaan */
            background-color: rgba(4, 29, 51, 0.92);
            /* #041d33 + transparan */
            color: #fff;
            /* teks putih */
        }

        /* Close button kontras */
        .modal-modern .btn-close {
            filter: invert(1) grayscale(100%);
            opacity: .9;
        }

        .modal-modern .btn-close:hover {
            opacity: 1;
        }

        .modal-modern .avatar {
            width: 120px;
            height: 120px;
            object-fit: cover;
            border-radius: 12px;
            box-shadow: 0 6px 20px rgba(0, 0, 0, .15);
        }

        /* Backdrop: #041d33 transparan + blur halus */
        .modal-backdrop {
            transition: opacity .28s ease, backdrop-filter .28s ease;
        }

        .modal-backdrop.show {
            background-color: rgba(4, 29, 51, .6);
            backdrop-filter: blur(2px);
            opacity: 1;
        }

        .modal-backdrop.fade {
            opacity: 0;
        }

        /* Divider halus */
        .soft-divider {
            height: 1px;
            background: rgba(255, 255, 255, .15);
        }

        /* ====== INFO ITEMS (tanpa background abu) ====== */
        .info-row>div {
            display: flex;
            align-items: center;
            gap: .55rem;
            padding: .6rem .8rem;
            border-radius: 10px;

            background: transparent !important;
            /* hapus abu-abu */
            border: 1px solid rgba(255, 255, 255, .22);
            /* pemisah tipis rapi */
            color: #fff;
            /* teks putih */
        }

        .info-row b {
            color: #fff;
            font-weight: 600;
        }

        .info-row span {
            color: #f5f7fa;
        }

        /* Ikon kontras + konsisten */
        .info-row i {
            color: var(--accent);
            font-size: 1rem;
            flex: 0 0 auto;
        }

        /* Nama di header */
        #md-nama {
            color: #fff !important;
        }

        /* Footer button kontras */
        .modal-modern .modal-footer .btn {
            border-color: rgba(255, 255, 255, .35);
            color: #fff;
            background: transparent;
        }

        .modal-modern .modal-footer .btn:hover {
            background: rgba(255, 255, 255, .1);
            color: #fff;
        }

        /* ====== Animasi buka & tutup modal ======
       - Buka  : zoom-in kecil + slide-up + fade-in
       - Tutup : zoom-out kecil + slide-down + fade-out + blur tipis
    */
        .modal-modern .modal-dialog {
            transition: transform .26s cubic-bezier(.2, .7, .3, 1),
                opacity .26s ease,
                filter .26s ease;
            will-change: transform, opacity, filter;
        }

        /* state awal (sebelum .show) */
        .modal.fade .modal-dialog {
            transform: translateY(22px) scale(.96);
            opacity: 0;
            filter: blur(1px);
        }

        /* saat terbuka */
        .modal.show .modal-dialog {
            transform: translateY(0) scale(1);
            opacity: 1;
            filter: blur(0);
        }

        /* saat menutup -> class is-hiding kita tambahkan via JS */
        .modal-modern.is-hiding .modal-dialog {
            transform: translateY(18px) scale(.95);
            opacity: 0;
            filter: blur(2px);
        }
    </style>
</head>

<!-- Navbar simple handler (biar konsisten dengan kode awalmu) -->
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
        document.querySelectorAll('.dropdown-toggle').forEach(toggle => {
            toggle.removeAttribute('data-bs-toggle');
            toggle.onclick = function(e) {
                e.preventDefault();
                e.stopPropagation();
                const menu = this.nextElementSibling;
                if (menu && menu.classList.contains('dropdown-menu')) {
                    document.querySelectorAll('.dropdown-menu').forEach(other => {
                        if (other !== menu) other.style.display = 'none';
                    });
                    const isHidden = menu.style.display === 'none' || menu.style.display === '';
                    menu.style.display = isHidden ? 'block' : 'none';
                }
            };
        });
        document.querySelectorAll('.dropdown-item').forEach(item => {
            item.onclick = function(e) {
                const dropdown = this.closest('.dropdown-menu');
                if (dropdown) dropdown.style.display = 'none';
                if (this.getAttribute('href') === '#') e.preventDefault();
            };
        });
    });
</script>

<body>
    <!-- Sticky Wrapper Start -->
    <div class="sticky-top">
        <!-- Topbar -->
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

        <!-- Navbar -->
        <div class="container-fluid wow fadeIn navbar-custom" data-wow-delay="0.1s">
            <div class="container">
                <nav class="navbar navbar-expand-lg navbar-dark p-lg-0">

                    <!-- Brand mobile -->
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
                            <a href="/" class="nav-item nav-link ">Beranda</a>

                            <div class="nav-item dropdown">
                                <a href="#" class="nav-link active dropdown-toggle" data-bs-toggle="dropdown">Profil</a>
                                <div class="dropdown-menu rounded-0 rounded-bottom m-0">
                                    <a href="profil" class="dropdown-item">Tentang Akfar</a>
                                    <a href="sejarah" class="dropdown-item">Sejarah</a>
                                    <a href="visimisi" class="dropdown-item">Visi Misi</a>
                                    <a href="struktur" class="drop-item active dropdown-item">Struktur Organisasi</a>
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
    <!-- Sticky Wrapper End -->

    <!-- ====== Struktur Organisasi ====== -->
    <div class="container py-5">
        <!-- Header: tanpa tulisan "Profil" -->
        <div class="text-center mb-4">
            <h2 class="mb-2 fw-bold" style="color:#041d33; letter-spacing:.2px;">Struktur Organisasi</h2>
            <hr class="border-warning border-3 opacity-100 w-100 mx-auto m-0">
        </div>

        <!-- Dosen -->
        <h4 class="mt-4 mb-3 text-center fw-semibold" style="color:#041d33;">Dosen</h4>
        <div class="row g-3 g-md-4">
            @forelse($dosens as $d)
            <div class="col-6 col-md-3">
                <div class="card h-100 border-0 rounded-3 shadow-sm">
                    <div class="ratio ratio-4x3">
                        <img src="{{ $d->foto_url }}" class="w-100 h-100" style="object-fit:cover;" alt="">
                    </div>
                    <div class="card-body text-center">
                        <div class="fw-semibold" style="color:#041d33;">{{ $d->nama }}</div>
                        <button class="btn btn-detail btn-sm mt-2"
                            data-bs-toggle="modal" data-bs-target="#modalDetail"
                            data-nama="{{ $d->nama }}"
                            data-email="{{ $d->email }}"
                            data-kontak="{{ $d->kontak }}"
                            data-nidn="{{ $d->nidn }}"
                            data-jabatan="{{ $d->jabatan_fungsional }}"
                            data-pendidikan="{{ $d->pendidikan_tertinggi }}"
                            data-status="{{ $d->status_ikatan_kerja }}"
                            data-fokus="{{ $d->fokus_keilmuan }}"
                            data-foto="{{ $d->foto_url }}">Detail</button>
                    </div>
                </div>
            </div>
            @empty
            <p class="text-muted text-center">Belum ada data.</p>
            @endforelse
        </div>

        <!-- Tenaga Kependidikan -->
        <h4 class="mt-5 mb-3 text-center fw-semibold" style="color:#041d33;">Tenaga Kependidikan</h4>
        <div class="row g-3 g-md-4">
            @forelse($tendiks as $t)
            <div class="col-6 col-md-3">
                <div class="card h-100 border-0 rounded-3 shadow-sm">
                    <div class="ratio ratio-4x3">
                        <img src="{{ $t->foto_url }}" class="w-100 h-100" style="object-fit:cover;" alt="">
                    </div>
                    <div class="card-body text-center">
                        <div class="fw-semibold" style="color:#041d33;">{{ $t->nama }}</div>
                        <button class="btn btn-detail btn-sm mt-2"
                            data-bs-toggle="modal" data-bs-target="#modalDetail"
                            data-nama="{{ $t->nama }}"
                            data-email="{{ $t->email }}"
                            data-kontak="{{ $t->kontak }}"
                            data-jabatan="{{ $t->jabatan_fungsional }}"
                            data-pendidikan="{{ $t->pendidikan_tertinggi }}"
                            data-fokus="{{ $t->fokus_keilmuan }}"
                            data-foto="{{ $t->foto_url }}">Detail</button>
                    </div>
                </div>
            </div>
            @empty
            <p class="text-muted text-center">Belum ada data.</p>
            @endforelse
        </div>
    </div>
    <!-- ====== /Struktur Organisasi ====== -->

    <!-- Modal detail (modern + anim/backdrop) -->
    <div class="modal fade modal-modern" id="modalDetail" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">

                <div class="modal-header border-0">
                    <button class="btn-close ms-auto" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body pt-0">
                    <!-- Header foto + nama -->
                    <div class="text-center mb-3">
                        <img id="md-foto" class="avatar mb-2" alt="Foto">
                        <h5 id="md-nama" class="mb-0 fw-bold"></h5>
                    </div>

                    <div class="soft-divider mb-3"></div>

                    <!-- Grid info rapi -->
                    <div class="row g-2 info-row small">
                        <div class="col-12 col-md-6"><i class="bi bi-envelope"></i>
                            <div><b>Email:</b> <span id="md-email">-</span></div>
                        </div>
                        <div class="col-12 col-md-6"><i class="bi bi-telephone"></i>
                            <div><b>Kontak:</b> <span id="md-kontak">-</span></div>
                        </div>
                        <div class="col-12 col-md-6"><i class="bi bi-badge-ad"></i>
                            <div><b>NIDN:</b> <span id="md-nidn">-</span></div>
                        </div>
                        <div class="col-12 col-md-6"><i class="bi bi-briefcase"></i>
                            <div><b>Jabatan Fungsional:</b> <span id="md-jabatan">-</span></div>
                        </div>
                        <div class="col-12 col-md-6"><i class="bi bi-mortarboard"></i>
                            <div><b>Pendidikan Tertinggi:</b> <span id="md-pendidikan">-</span></div>
                        </div>
                        <div class="col-12 col-md-6"><i class="bi bi-card-checklist"></i>
                            <div><b>Status Ikatan Kerja:</b> <span id="md-status">-</span></div>
                        </div>
                        <div class="col-12"><i class="bi bi-compass"></i>
                            <div><b>Fokus Keilmuan:</b> <span id="md-fokus">-</span></div>
                        </div>
                    </div>
                </div>

                <div class="modal-footer border-0">
                    <button class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>

    <!-- JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        // Isi data ke modal saat show
        document.getElementById('modalDetail').addEventListener('show.bs.modal', e => {
            const b = e.relatedTarget;
            const setText = id => document.getElementById(id).innerText = (b.getAttribute('data-' + id.replace('md-', '')) || '-');
            document.getElementById('md-foto').src = b.getAttribute('data-foto') || '';
            setText('md-nama');
            setText('md-email');
            setText('md-kontak');
            setText('md-nidn');
            setText('md-jabatan');
            setText('md-pendidikan');
            setText('md-status');
            setText('md-fokus');
        });

        // Animasi keluar: toggle class is-hiding saat hide
        (function() {
            const modalEl = document.getElementById('modalDetail');
            if (!modalEl) return;

            modalEl.addEventListener('show.bs.modal', () => {
                modalEl.classList.remove('is-hiding');
            });
            modalEl.addEventListener('hide.bs.modal', () => {
                // aktifkan state animasi keluar
                modalEl.classList.add('is-hiding');
            });
            modalEl.addEventListener('hidden.bs.modal', () => {
                // bersihkan agar siap dibuka lagi
                modalEl.classList.remove('is-hiding');
            });
        })();
    </script>

    <!-- Footer -->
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

    <!-- Back to Top -->
    <a href="#" class="btn btn-lg btn-primary btn-lg-square back-to-top"><i class="bi bi-arrow-up"></i></a>

    <!-- Optional libs (jQuery & others) -->
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.1/jquery.min.js"></script>
    <script src="/assets/lib/wow/wow.min.js"></script>
    <script src="/assets/lib/easing/easing.min.js"></script>
    <script src="/assets/lib/waypoints/waypoints.min.js"></script>
    <script src="/assets/lib/counterup/counterup.min.js"></script>
    <script src="/assets/lib/owlcarousel/owl.carousel.min.js"></script>
    <script src="/assets/js