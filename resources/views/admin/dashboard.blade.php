{{-- resources/views/admin/dashboard.blade.php --}}
@php use Illuminate\Support\Str; @endphp
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard Admin</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet"> {{-- opsional ikon --}}

    <style>
        :root {
            --brand: #041d33;
            --accent: #FFC107;
            --bg: #ffffff;
            --sidebar: #4e73df;
            --sidebar-hover: #3d5ec2;
            --divider: rgba(0, 0, 0, .08);
        }

        :root {
            --sidebar-w: 260px;
        }

        /* Gaya offcanvas agar tampil seperti sidebar */
        .app-sidebar {
            width: var(--sidebar-w);
            background: var(--sidebar);
            color: #fff;
        }

        .app-sidebar .sidebar-wrap {
            height: 100%;
        }

        /* Saat layar ≥ lg, offcanvas jadi statis (bukan overlay) */
        @media (min-width: 992px) {
            .offcanvas-lg {
                position: sticky;
                top: 0;
                transform: none !important;
                visibility: visible !important;
                height: 100vh;
                border-right: 1px solid rgba(255, 255, 255, .15);
            }
        }

        html,
        body {
            height: 100%;
            background: var(--bg);
            font-family: "Poppins", system-ui, -apple-system, Segoe UI, Roboto, Helvetica, Arial, sans-serif;
        }

        main.container-fluid {
            padding: 0 !important;
        }

        .layout {
            min-height: 100vh;
        }

        .sidebar-wrap {
            background: var(--sidebar);
            color: #fff;
            height: 100%;
            display: flex;
            flex-direction: column;
            overflow: hidden;
            /* cegah scroll bar aneh */
        }

        .sidebar-header {
            padding: 14px 16px;
            font-weight: 600;
            letter-spacing: .2px;
        }

        .sidebar-divider {
            height: 1px;
            background: rgba(255, 255, 255, .25);
            margin: 4px 10px 6px;
            border-radius: 1px;
        }

        .sidebar-list {
            padding: 4px 6px 6px;
            flex: 1 1 auto;
            overflow-y: auto;
            overflow-x: hidden;
            /* HAPUS SCROLL HORIZONTAL */
            -ms-overflow-style: none;
            scrollbar-width: none;
            /* sembunyikan scrollbar di Firefox/Edge lama */
        }

        .sidebar-list::-webkit-scrollbar {
            width: 0;
            height: 0;
        }

        /* sembunyikan scrollbar di WebKit */

        .nav-pill {
            width: 100%;
            display: flex;
            align-items: center;
            gap: 10px;
            border: 0;
            border-radius: 10px !important;
            margin: 2px 4px;
            padding: 10px 12px;
            color: #fff;
            background: transparent;
            font-weight: 500;
            line-height: 1.2;
            white-space: nowrap;
        }

        .nav-pill:hover {
            background: var(--sidebar-hover);
            color: #fff;
        }

        .nav-pill.active {
            background: var(--sidebar-hover) !important;
            color: #fff !important;
            box-shadow: inset 0 0 0 1px rgba(255, 255, 255, .12);
        }

        .nav-pill .i {
            display: inline-flex;
            width: 20px;
            justify-content: center;
            opacity: .95;
        }

        .nav-pill .t {
            flex: 1 1 auto;
            min-width: 0;
        }

        .nav-pill+.nav-pill {
            border-top: 1px solid rgba(255, 255, 255, .35);
        }

        .sidebar-footer {
            padding: 10px;
            border-top: 1px solid rgba(255, 255, 255, .25);
        }

        .btn-logout {
            width: 100%;
            color: #4e73df;
            background: #fff;
            border: 0;
            font-weight: 600;
            border-radius: 10px;
            padding: 10px 12px;
        }

        .btn-logout:hover {
            filter: brightness(.95);
        }

        /* pembatas vertikal konten */
        .content-col {
            position: relative;
        }

        .content-col::before {
            content: "";
            position: absolute;
            left: 0;
            top: 0;
            bottom: 0;
            width: 1px;
            background: var(--divider);
        }

        .content {
            padding: 18px 22px;
        }

        .pane-card {
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, .06);
        }

        .stat-card {
            border: 0;
            border-radius: 12px;
            background: linear-gradient(135deg, var(--brand), #154D71);
            color: #fff;
            box-shadow: 0 4px 12px rgba(0, 0, 0, .1);
            transition: transform .2s, box-shadow .2s;
        }

        .stat-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 22px rgba(0, 0, 0, .12);
        }

        .stat-card .text-muted {
            color: rgba(255, 255, 255, .85) !important;
        }

        .table thead {
            background: var(--brand);
            color: #fff;
        }

        .table img.thumb {
            height: 56px;
            object-fit: cover;
            border-radius: 6px;
        }

        .table>:not(caption)>*>* {
            vertical-align: middle;
        }

        .table tbody tr:hover {
            background: rgba(4, 29, 51, .04);
        }

        .btn-primary {
            background: var(--brand);
            border-color: var(--brand);
        }

        .btn-primary:hover {
            background: var(--accent);
            border-color: var(--accent);
            color: var(--brand);
        }

        .btn-info {
            background: #0dcaf0;
            border-color: #0dcaf0;
        }

        .modal-content {
            border-radius: 14px;
        }

        .modal-header {
            background: var(--brand);
            color: #fff;
        }

        .modal-header .btn-close {
            filter: invert(1) grayscale(100%);
        }

        /* ====== RESPONSIVE ====== */
        @media (max-width: 767.98px) {
            .content {
                padding: 14px 14px;
            }

            .sidebar-header {
                padding: 12px 14px;
            }

            .nav-pill {
                margin: 0 6px;
                padding: 10px 12px;
                border-radius: 8px !important;
            }

            .nav-pill+.nav-pill {
                margin-top: 2px;
            }

            .sidebar-footer {
                padding: 8px 10px;
            }

            .btn-logout {
                padding: 10px 12px;
                border-radius: 8px;
            }

            .content-col::before {
                display: none;
            }
        }

        /* ==== METRICS (lebih clean) ==== */
        .metrics {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 14px;
            /* jarak antar kartu */
            margin-top: 6px;
        }

        .metric {
            border-radius: 12px;
            background: #fff;
            border: 1px solid rgba(4, 29, 51, .07);
            /* garis tipis */
            box-shadow: 0 2px 10px rgba(4, 29, 51, .05);
            /* shadow halus */
            padding: 14px 16px;
            display: flex;
            align-items: center;
            gap: 12px;
            transition: transform .15s ease, box-shadow .15s ease;
        }

        .metric:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 22px rgba(4, 29, 51, .08);
        }

        .metric .badge-icon {
            width: 40px;
            height: 40px;
            border-radius: 10px;
            display: grid;
            place-items: center;
            background: linear-gradient(135deg, var(--brand), #154D71);
            color: #fff;
            font-size: 18px;
            flex: 0 0 40px;
        }

        .metric .label {
            font-size: 12px;
            letter-spacing: .2px;
            color: #4a5568;
            /* abu lembut */
            margin-bottom: 2px;
        }

        .metric .value {
            font-weight: 700;
            font-size: 22px;
            color: #0f172a;
            line-height: 1;
        }

        /* ukuran rapat di mobile */
        @media (max-width: 575.98px) {
            .metrics {
                gap: 10px;
            }

            .metric {
                padding: 12px;
            }

            .metric .value {
                font-size: 20px;
            }
        }

        #pane-dashboard .m-0 {
            letter-spacing: .2px;
        }

        #pane-dashboard .d-flex {
            margin-bottom: 8px !important;
        }
    </style>
</head>

<body>

    {{-- === TOPBAR: hanya di HP/Tablet === --}}
    <nav class="navbar navbar-dark bg-primary sticky-top d-lg-none">
        <div class="container-fluid">
            <button class="navbar-toggler" type="button"
                data-bs-toggle="offcanvas" data-bs-target="#appSidebar"
                aria-controls="appSidebar" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <span class="navbar-brand ms-2">Dashboard Admin</span>
        </div>
    </nav>

    {{-- === OFFCANVAS: sidebar versi mobile === --}}
    <div class="offcanvas offcanvas-start app-sidebar d-lg-none" tabindex="-1" id="appSidebar"
        aria-labelledby="appSidebarLabel" data-bs-scroll="true">
        <div class="offcanvas-header">
            <h5 class="offcanvas-title" id="appSidebarLabel">Menu</h5>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div>

        <div class="offcanvas-body p-0">
            <div class="sidebar-wrap">
                <div class="sidebar-header">Dashboard Admin</div>
                <div class="sidebar-divider"></div>

                {{-- SALIN MENU YANG SAMA DENGAN SIDEBAR DESKTOP --}}
                <div class="sidebar-list" id="adminPillsMobile" role="tablist">
                    <button class="nav-pill active" data-hash="dashboard" data-bs-toggle="pill" data-bs-target="#pane-dashboard" type="button" role="tab">
                        <span class="i">🏠</span><span class="t">Data</span>
                    </button>
                    <button class="nav-pill" data-hash="header" data-bs-toggle="pill" data-bs-target="#pane-header" type="button" role="tab">
                        <span class="i">🖼️</span><span class="t">Gambar Utama</span>
                    </button>
                    <button class="nav-pill" data-hash="berita" data-bs-toggle="pill" data-bs-target="#pane-berita" type="button" role="tab">
                        <span class="i">📰</span><span class="t">Berita</span>
                    </button>
                    <button class="nav-pill" data-hash="pesan" data-bs-toggle="pill" data-bs-target="#pane-pesan" type="button" role="tab">
                        <span class="i">📬</span><span class="t">Pesan</span>
                    </button>
                    <button class="nav-pill" data-hash="struktur" data-bs-toggle="pill" data-bs-target="#pane-struktur" type="button" role="tab">
                        <span class="i">🏢</span><span class="t">Dosen dan Tendik</span>
                    </button>
                    <button class="nav-pill" data-hash="spotlight" data-bs-toggle="pill" data-bs-target="#pane-spotlight" type="button" role="tab">
                        <span class="i">⭐</span><span class="t">Program Sorotan</span>
                    </button>
                </div>

                <div class="sidebar-footer p-3">
                    <form method="POST" action="{{ route('logout') }}">@csrf
                        <button class="btn-logout">Logout</button>
                    </form>
                </div>
            </div>
        </div>
    </div>


    <main class="container-fluid">
        <div class="row g-0 layout">
            {{-- ===== SIDEBAR ===== --}}
            <div class="col-12 col-md-3 col-lg-2 d-none d-lg-block">
                <div class="sidebar-wrap">
                    <div class="sidebar-header">Dashboard Admin</div>
                    <div class="sidebar-divider"></div>

                    <div class="sidebar-list" id="adminPills" role="tablist">
                        <button class="nav-pill active" id="pill-dashboard" data-hash="dashboard"
                            data-bs-toggle="pill" data-bs-target="#pane-dashboard" type="button" role="tab">
                            <span class="i">🏠</span><span class="t">Data</span>
                        </button>

                        <button class="nav-pill" id="pill-header" data-hash="header"
                            data-bs-toggle="pill" data-bs-target="#pane-header" type="button" role="tab">
                            <span class="i">🖼️</span><span class="t">Gambar Utama</span>
                        </button>

                        <button class="nav-pill" id="pill-berita" data-hash="berita"
                            data-bs-toggle="pill" data-bs-target="#pane-berita" type="button" role="tab">
                            <span class="i">📰</span><span class="t">Berita</span>
                        </button>

                        <button class="nav-pill" id="pill-pesan" data-hash="pesan"
                            data-bs-toggle="pill" data-bs-target="#pane-pesan" type="button" role="tab">
                            <span class="i">📬</span><span class="t">Pesan</span>
                        </button>

                        <button class="nav-pill" id="pill-struktur" data-hash="struktur"
                            data-bs-toggle="pill" data-bs-target="#pane-struktur" type="button" role="tab">
                            <span class="i">🏢</span><span class="t">Dosen dan Tendik</span>
                        </button>

                        <button class="nav-pill" id="pill-spotlight" data-hash="spotlight"
                            data-bs-toggle="pill" data-bs-target="#pane-spotlight" type="button" role="tab">
                            <span class="i">⭐</span><span class="t">Program Sorotan</span>
                        </button>


                    </div>

                    <div class="sidebar-footer">
                        <form method="POST" action="{{ route('logout') }}">@csrf
                            <button class="btn-logout">Logout</button>
                        </form>
                    </div>
                </div>
            </div>

            {{-- ===== KONTEN ===== --}}
            <div class="col-12 col-md-9 col-lg-10 content-col">
                <div class="content">
                    <div class="tab-content">

                        {{-- DASHBOARD --}}
                        <div class="tab-pane fade show active" id="pane-dashboard" role="tabpanel" aria-labelledby="pill-dashboard">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h4 class="m-0">Data</h4>
                            </div>
                            <div class="metrics">
                                <div class="metric">
                                    <div class="badge-icon">📰</div>
                                    <div>
                                        <div class="label">Total Berita</div>
                                        <div class="value">{{ $stats['berita_total'] ?? 0 }}</div>
                                    </div>
                                </div>

                                <div class="metric">
                                    <div class="badge-icon">📬</div>
                                    <div>
                                        <div class="label">Pesan Masuk</div>
                                        <div class="value">{{ $stats['pesan_total'] ?? 0 }}</div>
                                    </div>
                                </div>

                                <div class="metric">
                                    <div class="badge-icon">🔔</div>
                                    <div>
                                        <div class="label">Belum Dibaca</div>
                                        <div class="value">{{ $stats['pesan_unread'] ?? 0 }}</div>
                                    </div>
                                </div>

                                <div class="metric">
                                    <div class="badge-icon">👨‍🏫</div>
                                    <div>
                                        <div class="label">Total Dosen</div>
                                        <div class="value">{{ $stats['dosen_total'] ?? ($dosens->count() ?? 0) }}</div>
                                    </div>
                                </div>

                                <div class="metric">
                                    <div class="badge-icon">👩‍💼</div>
                                    <div>
                                        <div class="label">Total Tenaga Kependidikan</div>
                                        <div class="value">{{ $stats['tendik_total'] ?? ($tendiks->count() ?? 0) }}</div>
                                    </div>
                                </div>

                                <div class="metric">
                                    <div class="badge-icon">🤝</div>
                                    <div>
                                        <div class="label">Program: Pengabdian Masyarakat</div>
                                        <div class="value">{{ $stats['spot_pengabdian'] ?? 0 }}</div>
                                    </div>
                                </div>

                                <div class="metric">
                                    <div class="badge-icon">🏢</div>
                                    <div>
                                        <div class="label">Program: Fasilitas</div>
                                        <div class="value">{{ $stats['spot_fasilitas'] ?? 0 }}</div>
                                    </div>
                                </div>

                                <div class="metric">
                                    <div class="badge-icon">📣</div>
                                    <div>
                                        <div class="label">Program: Sosialisasi Tracer Study</div>
                                        <div class="value">{{ $stats['spot_sosialisasi'] ?? 0 }}</div>
                                    </div>
                                </div>

                                <div class="metric">
                                    <div class="badge-icon">🖼️</div>
                                    <div>
                                        <div class="label">Total Gambar Utama</div>
                                        <div class="value">{{ $stats['header_total'] ?? ($headerSlides?->count() ?? \App\Models\HeaderSlide::count()) }}</div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- BERITA --}}
                        <div class="tab-pane fade" id="pane-berita" role="tabpanel" aria-labelledby="pill-berita">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h5 class="m-0">Kelola Berita</h5>
                                <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modalCreateBerita">+ Tambah</button>
                            </div>
                            <div class="table-responsive">
                                <table class="table align-middle">
                                    <thead>
                                        <tr>
                                            <th>Judul</th>
                                            <th>Gambar</th>
                                            <th>Dibuat</th>
                                            <th class="text-end">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse(($beritas ?? collect()) as $b)
                                        <tr>
                                            <td>{{ Str::limit($b->judul,80) }}</td>
                                            <td style="width:110px">@if($b->gambar)<img src="{{ asset('storage/'.$b->gambar) }}" class="thumb">@endif</td>
                                            <td>{{ optional($b->created_at)->format('d M Y') }}</td>
                                            <td class="text-end">
                                                <button class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#modalEditBerita"
                                                    data-id="{{ $b->id }}" data-judul="{{ $b->judul }}" data-isi="{{ e($b->isi) }}"
                                                    data-gambar="{{ $b->gambar ? asset('storage/'.$b->gambar) : '' }}">Edit</button>
                                                <form action="{{ route('admin.berita.destroy',$b) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus berita?')">
                                                    @csrf @method('DELETE') <button class="btn btn-sm btn-danger">Hapus</button>
                                                </form>
                                            </td>
                                        </tr>
                                        @empty
                                        <tr>
                                            <td colspan="4" class="text-center text-muted">Belum ada berita.</td>
                                        </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        {{-- PESAN --}}
                        <div class="tab-pane fade" id="pane-pesan" role="tabpanel" aria-labelledby="pill-pesan">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h5 class="m-0">Kotak Masuk</h5>
                            </div>
                            <div class="table-responsive">
                                <table class="table align-middle">
                                    <thead>
                                        <tr>
                                            <th>Nama</th>
                                            <th>Email</th>
                                            <th>Subjek</th>
                                            <th>Status</th>
                                            <th class="text-end">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($messages as $m)
                                        <tr>
                                            <td>{{ $m->name }}</td>
                                            <td>{{ $m->email }}</td>
                                            <td>{{ $m->subject ?: '(Tanpa Subjek)' }}</td>
                                            <td>@if($m->is_read)<span class="badge bg-success">Dibaca</span>@else<span class="badge bg-warning text-dark">Baru</span>@endif</td>
                                            <td class="text-end">
                                                <button class="btn btn-sm btn-info" data-bs-toggle="modal" data-bs-target="#modalShowMessage"
                                                    data-id="{{ $m->id }}" data-name="{{ $m->name }}" data-email="{{ $m->email }}"
                                                    data-subject="{{ $m->subject }}" data-message="{{ e($m->message) }}"
                                                    data-isread="{{ $m->is_read ? '1' : '0' }}">Lihat</button>
                                            </td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        {{-- STRUKTUR --}}
                        <div class="tab-pane fade" id="pane-struktur" role="tabpanel" aria-labelledby="pill-struktur">
                            <div class="row">
                                <div class="col-lg-6">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <h5 class="m-0">Dosen</h5>
                                        <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modalCreateDosen">+ Tambah</button>
                                    </div>
                                    <div class="table-responsive">
                                        <table class="table align-middle">
                                            <thead>
                                                <tr>
                                                    <th>Foto</th>
                                                    <th>Nama</th>
                                                    <th>NIDN</th>
                                                    <th class="text-end">Aksi</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @forelse(($dosens ?? collect()) as $d)
                                                <tr>
                                                    <td style="width:70px"><img src="{{ $d->foto_url ?? asset('assets/img/no-image.jpg') }}" class="thumb"></td>
                                                    <td>{{ $d->nama }}</td>
                                                    <td>{{ $d->nidn }}</td>
                                                    <td class="text-end">
                                                        <button class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#modalEditDosen"
                                                            data-id="{{ $d->id }}" data-nama="{{ $d->nama }}" data-email="{{ $d->email }}"
                                                            data-kontak="{{ $d->kontak }}" data-nidn="{{ $d->nidn }}" data-jabatan="{{ $d->jabatan_fungsional }}"
                                                            data-pendidikan="{{ $d->pendidikan_tertinggi }}" data-status="{{ $d->status_ikatan_kerja }}"
                                                            data-fokus="{{ $d->fokus_keilmuan }}">Edit</button>
                                                        <form method="POST" action="{{ route('admin.dosen.destroy',$d) }}" class="d-inline" onsubmit="return confirm('Hapus dosen?')">
                                                            @csrf @method('DELETE') <button class="btn btn-danger btn-sm">Hapus</button>
                                                        </form>
                                                    </td>
                                                </tr>
                                                @empty
                                                <tr>
                                                    <td colspan="4" class="text-center text-muted">Belum ada data.</td>
                                                </tr>
                                                @endforelse
                                            </tbody>
                                        </table>
                                    </div>
                                </div>

                                <div class="col-lg-6 mt-4 mt-lg-0">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <h5 class="m-0">Tenaga Kependidikan</h5>
                                        <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modalCreateTendik">+ Tambah</button>
                                    </div>
                                    <div class="table-responsive">
                                        <table class="table align-middle">
                                            <thead>
                                                <tr>
                                                    <th>Foto</th>
                                                    <th>Nama</th>
                                                    <th>Jabatan</th>
                                                    <th class="text-end">Aksi</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @forelse(($tendiks ?? collect()) as $t)
                                                <tr>
                                                    <td style="width:70px"><img src="{{ $t->foto_url ?? asset('assets/img/no-image.jpg') }}" class="thumb"></td>
                                                    <td>{{ $t->nama }}</td>
                                                    <td>{{ $t->jabatan_fungsional }}</td>
                                                    <td class="text-end">
                                                        <button class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#modalEditTendik"
                                                            data-id="{{ $t->id }}" data-nama="{{ $t->nama }}" data-email="{{ $t->email }}"
                                                            data-kontak="{{ $t->kontak }}" data-jabatan="{{ $t->jabatan_fungsional }}"
                                                            data-pendidikan="{{ $t->pendidikan_tertinggi }}" data-fokus="{{ $t->fokus_keilmuan }}">Edit</button>
                                                        <form method="POST" action="{{ route('admin.tendik.destroy',$t) }}" class="d-inline" onsubmit="return confirm('Hapus tendik?')">
                                                            @csrf @method('DELETE') <button class="btn btn-danger btn-sm">Hapus</button>
                                                        </form>
                                                    </td>
                                                </tr>
                                                @empty
                                                <tr>
                                                    <td colspan="4" class="text-center text-muted">Belum ada data.</td>
                                                </tr>
                                                @endforelse
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- PROGRAM SOROTAN --}}
                        <div class="tab-pane fade" id="pane-spotlight" role="tabpanel" aria-labelledby="pill-spotlight">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h5 class="m-0">Kelola Program Sorotan</h5>
                            </div>
                            <div class="table-responsive">
                                <table class="table align-middle">
                                    <thead>
                                        <tr>
                                            <th>Urutan</th>
                                            <th>Judul</th>
                                            <th>Icon</th>
                                            <th>Aktif</th>
                                            <th class="text-end">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse(($spotlights ?? collect()) as $p)
                                        <tr>
                                            <td style="width:90px">{{ $p->sort_order }}</td>
                                            <td>{{ $p->title }}</td>
                                            <td><i class="{{ $p->icon_class }}"></i> <small class="text-muted ms-2">{{ $p->icon_class }}</small></td>
                                            <td>{!! $p->is_active ? '<span class="badge bg-success">Ya</span>' : '<span class="badge bg-secondary">Tidak</span>' !!}</td>
                                            <td class="text-end"><a href="{{ route('admin.spotlights.items.index', $p) }}" class="btn btn-sm btn-secondary">Kelola Item</a></td>
                                        </tr>
                                        @empty
                                        <tr>
                                            <td colspan="5" class="text-center text-muted">Belum ada data.</td>
                                        </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                            <p class="text-muted small mt-2">Tip: Program tidak memiliki “gambar utama”. Tambahkan foto di setiap <em>item</em> program.</p>
                        </div>

                        {{-- HEADER SLIDER --}}
                        <div class="tab-pane fade" id="pane-header" role="tabpanel" aria-labelledby="pill-header">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h5 class="m-0">Kelola Gambar Utama</h5>
                                <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modalCreateSlide">+ Tambah</button>
                            </div>
                            <div class="alert alert-light border small">Urutkan slide dengan tombol ↑/↓. Slider aktif saja yang tampil di homepage.</div>
                            <div class="table-responsive">
                                <table class="table align-middle">
                                    <thead>
                                        <tr>
                                            <th style="width:90px">Urutan</th>
                                            <th>Preview</th>
                                            <th>Judul</th>
                                            <th>Button</th>
                                            <th>Aktif</th>
                                            <th class="text-end">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse(($headerSlides ?? \App\Models\HeaderSlide::orderBy('sort_order')->get()) as $s)
                                        <tr>
                                            <td>
                                                <form method="POST" action="{{ route('admin.header-slides.reorder') }}" class="d-inline">@csrf
                                                    <input type="hidden" name="orders[0][id]" value="{{ $s->id }}">
                                                    <input type="hidden" name="orders[0][order]" value="{{ max(0,$s->sort_order-1) }}">
                                                    <button class="btn btn-sm btn-outline-secondary">↑</button>
                                                </form>
                                                <form method="POST" action="{{ route('admin.header-slides.reorder') }}" class="d-inline">@csrf
                                                    <input type="hidden" name="orders[0][id]" value="{{ $s->id }}">
                                                    <input type="hidden" name="orders[0][order]" value="{{ $s->sort_order+1 }}">
                                                    <button class="btn btn-sm btn-outline-secondary">↓</button>
                                                </form>
                                                <div class="small text-muted mt-1">Now: {{ $s->sort_order }}</div>
                                            </td>
                                            <td style="width:180px"><img src="{{ $s->image_url }}" class="img-fluid rounded" style="height:70px;object-fit:cover;"></td>
                                            <td>
                                                <div class="fw-semibold">{{ $s->title ?: '—' }}</div>
                                                <div class="text-muted small">{{ $s->subtitle ?: '' }}</div>
                                            </td>
                                            <td>
                                                @if($s->button_text)
                                                <span class="badge bg-light text-dark">{{ $s->button_text }}</span>
                                                <div class="small text-muted">{{ $s->button_url }}</div>
                                                @else
                                                <span class="text-muted small">—</span>
                                                @endif
                                            </td>
                                            <td>{!! $s->is_active ? '<span class="badge bg-success">Ya</span>' : '<span class="badge bg-secondary">Tidak</span>' !!}</td>
                                            <td class="text-end">
                                                <form action="{{ route('admin.header-slides.toggle',$s) }}" method="POST" class="d-inline">@csrf
                                                    <button class="btn btn-sm {{ $s->is_active?'btn-outline-secondary':'btn-outline-success' }}">{{ $s->is_active?'Nonaktifkan':'Aktifkan' }}</button>
                                                </form>
                                                <button class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#modalEditSlide"
                                                    data-action="{{ route('admin.header-slides.update',$s) }}"
                                                    data-title="{{ $s->title }}" data-subtitle="{{ $s->subtitle }}"
                                                    data-btext="{{ $s->button_text }}" data-burl="{{ $s->button_url }}"
                                                    data-order="{{ $s->sort_order }}" data-active="{{ $s->is_active ? 1 : 0 }}"
                                                    data-image="{{ $s->image_url }}">Edit</button>
                                                <form action="{{ route('admin.header-slides.destroy',$s) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus slide ini?')">
                                                    @csrf @method('DELETE') <button class="btn btn-sm btn-danger">Hapus</button>
                                                </form>
                                            </td>
                                        </tr>
                                        @empty
                                        <tr>
                                            <td colspan="6" class="text-center text-muted">Belum ada slide.</td>
                                        </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </main>

    {{-- ===== MODALS ===== --}}

    {{-- Tambah Berita --}}
    <div class="modal fade" id="modalCreateBerita" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-scrollable">
            <form class="modal-content" method="POST" action="{{ route('admin.berita.store') }}" enctype="multipart/form-data">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Berita</h5><button class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3"><label class="form-label">Judul</label><input name="judul" class="form-control" required></div>
                    <div class="mb-3"><label class="form-label">Isi</label><textarea name="isi" rows="6" class="form-control" required></textarea></div>
                    <div class="mb-3"><label class="form-label">Gambar (opsional)</label><input type="file" name="gambar" class="form-control" accept="image/*"></div>
                </div>
                <div class="modal-footer"><button class="btn btn-primary">Simpan</button></div>
            </form>
        </div>
    </div>

    {{-- Edit Berita --}}
    <div class="modal fade" id="modalEditBerita" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-scrollable">
            <form id="formEditBerita" class="modal-content" method="POST" enctype="multipart/form-data">
                @csrf @method('PUT')
                <div class="modal-header">
                    <h5 class="modal-title">Edit Berita</h5><button class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3"><label class="form-label">Judul</label><input id="editBeritaJudul" name="judul" class="form-control" required></div>
                    <div class="mb-3"><label class="form-label">Isi</label><textarea id="editBeritaIsi" name="isi" rows="6" class="form-control" required></textarea></div>
                    <div class="mb-2" id="editBeritaPreviewWrap" style="display:none"><img id="editBeritaPreview" style="height:80px" class="mb-2"></div>
                    <div class="mb-3"><label class="form-label">Gambar (opsional)</label><input type="file" name="gambar" class="form-control" accept="image/*"></div>
                </div>
                <div class="modal-footer"><button class="btn btn-primary">Simpan Perubahan</button></div>
            </form>
        </div>
    </div>

    {{-- Tambah Dosen --}}
    <div class="modal fade" id="modalCreateDosen" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-scrollable">
            <form class="modal-content" method="POST" action="{{ route('admin.dosen.store') }}" enctype="multipart/form-data">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Dosen</h5><button class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-2"><label class="form-label">Foto</label><input type="file" name="foto" class="form-control" accept="image/*"></div>
                    <div class="mb-2"><label class="form-label">Nama</label><input name="nama" class="form-control" required></div>
                    <div class="mb-2"><label class="form-label">Email</label><input name="email" type="email" class="form-control"></div>
                    <div class="mb-2"><label class="form-label">Kontak</label><input name="kontak" class="form-control"></div>
                    <div class="mb-2"><label class="form-label">NIDN</label><input name="nidn" class="form-control"></div>
                    <div class="mb-2"><label class="form-label">Jabatan Fungsional</label><input name="jabatan_fungsional" class="form-control"></div>
                    <div class="mb-2"><label class="form-label">Pendidikan Tertinggi</label><input name="pendidikan_tertinggi" class="form-control"></div>
                    <div class="mb-2"><label class="form-label">Status Ikatan Kerja</label><input name="status_ikatan_kerja" class="form-control"></div>
                    <div class="mb-2"><label class="form-label">Fokus Keilmuan</label><input name="fokus_keilmuan" class="form-control"></div>
                </div>
                <div class="modal-footer"><button class="btn btn-primary">Simpan</button></div>
            </form>
        </div>
    </div>

    {{-- Edit Dosen --}}
    <div class="modal fade" id="modalEditDosen" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-scrollable">
            <form id="formEditDosen" class="modal-content" method="POST" enctype="multipart/form-data">
                @csrf @method('PUT')
                <div class="modal-header">
                    <h5 class="modal-title">Edit Dosen</h5><button class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-2"><label class="form-label">Foto (opsional)</label><input type="file" name="foto" class="form-control" accept="image/*"></div>
                    <div class="mb-2"><label class="form-label">Nama</label><input id="dosen-nama" name="nama" class="form-control" required></div>
                    <div class="mb-2"><label class="form-label">Email</label><input id="dosen-email" name="email" type="email" class="form-control"></div>
                    <div class="mb-2"><label class="form-label">Kontak</label><input id="dosen-kontak" name="kontak" class="form-control"></div>
                    <div class="mb-2"><label class="form-label">NIDN</label><input id="dosen-nidn" name="nidn" class="form-control"></div>
                    <div class="mb-2"><label class="form-label">Jabatan Fungsional</label><input id="dosen-jabatan" name="jabatan_fungsional" class="form-control"></div>
                    <div class="mb-2"><label class="form-label">Pendidikan Tertinggi</label><input id="dosen-pendidikan" name="pendidikan_tertinggi" class="form-control"></div>
                    <div class="mb-2"><label class="form-label">Status Ikatan Kerja</label><input id="dosen-status" name="status_ikatan_kerja" class="form-control"></div>
                    <div class="mb-2"><label class="form-label">Fokus Keilmuan</label><input id="dosen-fokus" name="fokus_keilmuan" class="form-control"></div>
                </div>
                <div class="modal-footer"><button class="btn btn-primary">Simpan Perubahan</button></div>
            </form>
        </div>
    </div>

    {{-- Tambah Tendik --}}
    <div class="modal fade" id="modalCreateTendik" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-scrollable">
            <form class="modal-content" method="POST" action="{{ route('admin.tendik.store') }}" enctype="multipart/form-data">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Tenaga Kependidikan</h5><button class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-2"><label class="form-label">Foto</label><input type="file" name="foto" class="form-control" accept="image/*"></div>
                    <div class="mb-2"><label class="form-label">Nama</label><input name="nama" class="form-control" required></div>
                    <div class="mb-2"><label class="form-label">Email</label><input name="email" type="email" class="form-control"></div>
                    <div class="mb-2"><label class="form-label">Kontak</label><input name="kontak" class="form-control"></div>
                    <div class="mb-2"><label class="form-label">Jabatan Fungsional</label><input name="jabatan_fungsional" class="form-control"></div>
                    <div class="mb-2"><label class="form-label">Pendidikan Tertinggi</label><input name="pendidikan_tertinggi" class="form-control"></div>
                    <div class="mb-2"><label class="form-label">Fokus Keilmuan</label><input name="fokus_keilmuan" class="form-control"></div>
                </div>
                <div class="modal-footer"><button class="btn btn-primary">Simpan</button></div>
            </form>
        </div>
    </div>

    {{-- Edit Tendik --}}
    <div class="modal fade" id="modalEditTendik" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-scrollable">
            <form id="formEditTendik" class="modal-content" method="POST" enctype="multipart/form-data">
                @csrf @method('PUT')
                <div class="modal-header">
                    <h5 class="modal-title">Edit Tenaga Kependidikan</h5><button class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-2"><label class="form-label">Foto (opsional)</label><input type="file" name="foto" class="form-control" accept="image/*"></div>
                    <div class="mb-2"><label class="form-label">Nama</label><input id="tendik-nama" name="nama" class="form-control" required></div>
                    <div class="mb-2"><label class="form-label">Email</label><input id="tendik-email" name="email" type="email" class="form-control"></div>
                    <div class="mb-2"><label class="form-label">Kontak</label><input id="tendik-kontak" name="kontak" class="form-control"></div>
                    <div class="mb-2"><label class="form-label">Jabatan Fungsional</label><input id="tendik-jabatan" name="jabatan_fungsional" class="form-control"></div>
                    <div class="mb-2"><label class="form-label">Pendidikan Tertinggi</label><input id="tendik-pendidikan" name="pendidikan_tertinggi" class="form-control"></div>
                    <div class="mb-2"><label class="form-label">Fokus Keilmuan</label><input id="tendik-fokus" name="fokus_keilmuan" class="form-control"></div>
                </div>
                <div class="modal-footer"><button class="btn btn-primary">Simpan Perubahan</button></div>
            </form>
        </div>
    </div>

    {{-- Lihat/Balas Pesan --}}
    <div class="modal fade" id="modalShowMessage" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="msg-subject">(Subjek)</h5><button class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-2 text-muted" id="msg-from"></div>
                    <div class="card card-body mb-3" id="msg-body"></div>
                    <form id="formReply" method="POST" class="d-inline">@csrf
                        <label class="form-label">Balasan (opsional)</label>
                        <textarea name="reply" rows="4" class="form-control"></textarea>
                        <button class="btn btn-primary mt-2">Tandai Dibalas</button>
                    </form>
                    <form id="formRead" method="POST" class="d-inline">@csrf</form>
                </div>
                <div class="modal-footer">
                    <form id="formDeleteMsg" method="POST" onsubmit="return confirm('Hapus pesan ini?')">@csrf @method('DELETE')
                        <button class="btn btn-danger">Hapus</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    {{-- Tambah Slide --}}
    <div class="modal fade" id="modalCreateSlide" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <form class="modal-content" method="POST" action="{{ route('admin.header-slides.store') }}" enctype="multipart/form-data">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Slide</h5><button class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-8"><label class="form-label">Judul</label><input class="form-control" name="title"></div>
                        <div class="col-md-4"><label class="form-label">Urutan</label><input class="form-control" type="number" name="sort_order" value="0"></div>
                        <div class="col-md-8"><label class="form-label">Subjudul</label><input class="form-control" name="subtitle"></div>
                        <div class="col-md-4 d-flex align-items-end">
                            <div class="form-check"><input class="form-check-input" type="checkbox" id="sl-active" name="is_active" value="1" checked>
                                <label class="form-check-label" for="sl-active">Aktif</label>
                            </div>
                        </div>
                        <div class="col-md-4"><label class="form-label">Teks Tombol</label><input class="form-control" name="button_text" placeholder="opsional"></div>
                        <div class="col-md-8"><label class="form-label">URL Tombol</label><input class="form-control" name="button_url" placeholder="https:// atau /route"></div>
                        <div class="col-12"><label class="form-label">Gambar (JPG/PNG, max 4MB)</label>
                            <input class="form-control" type="file" name="image" accept="image/*" required>
                            <div class="form-text">Rasio lebar ≥ tinggi (mis. 2560×1000) agar penuh.</div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer"><button class="btn btn-primary">Simpan</button></div>
            </form>
        </div>
    </div>

    {{-- Edit Slide --}}
    <div class="modal fade" id="modalEditSlide" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <form id="formEditSlide" class="modal-content" method="POST" enctype="multipart/form-data">
                @csrf @method('PUT')
                <div class="modal-header">
                    <h5 class="modal-title">Edit Slide</h5><button class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-8"><label class="form-label">Judul</label><input id="es-title" class="form-control" name="title"></div>
                        <div class="col-md-4"><label class="form-label">Urutan</label><input id="es-order" class="form-control" type="number" name="sort_order" value="0"></div>
                        <div class="col-md-8"><label class="form-label">Subjudul</label><input id="es-subtitle" class="form-control" name="subtitle"></div>
                        <div class="col-md-4 d-flex align-items-end">
                            <div class="form-check">
                                <input id="es-active" class="form-check-input" type="checkbox" name="is_active" value="1">
                                <label class="form-check-label" for="es-active">Aktif</label>
                            </div>
                        </div>
                        <div class="col-md-4"><label class="form-label">Teks Tombol</label><input id="es-btext" class="form-control" name="button_text"></div>
                        <div class="col-md-8"><label class="form-label">URL Tombol</label><input id="es-burl" class="form-control" name="button_url"></div>
                        <div class="col-12"><label class="form-label">Ganti Gambar (opsional)</label>
                            <input class="form-control" type="file" name="image" accept="image/*">
                            <div class="mt-2"><img id="es-preview" style="height:80px;border-radius:6px;object-fit:cover"></div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer"><button class="btn btn-primary">Simpan Perubahan</button></div>
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        (function() {
            const rawHash = window.location.hash.replace('#', '');
            if (rawHash) {
                const map = {
                    dashboard: '#pill-dashboard',
                    berita: '#pill-berita',
                    pesan: '#pill-pesan',
                    struktur: '#pill-struktur',
                    spotlight: '#pill-spotlight',
                    header: '#pill-header'
                };
                const btn = document.querySelector(map[rawHash]);
                if (btn) new bootstrap.Tab(btn).show();
            }
            document.querySelectorAll('#adminPills [data-bs-toggle="pill"]').forEach(el => {
                el.addEventListener('shown.bs.tab', e => {
                    const hash = e.target.getAttribute('data-hash');
                    if (hash) history.replaceState(null, '', '#' + hash);
                });
            });

            // Edit Berita
            const editBerita = document.getElementById('modalEditBerita');
            if (editBerita) {
                editBerita.addEventListener('show.bs.modal', e => {
                    const b = e.relatedTarget,
                        id = b.getAttribute('data-id');
                    document.getElementById('editBeritaJudul').value = b.getAttribute('data-judul') || '';
                    document.getElementById('editBeritaIsi').value = b.getAttribute('data-isi') || '';
                    document.getElementById('formEditBerita').action = "{{ url('/admin/berita') }}/" + id;
                    const g = b.getAttribute('data-gambar'),
                        wrap = document.getElementById('editBeritaPreviewWrap'),
                        img = document.getElementById('editBeritaPreview');
                    if (g) {
                        img.src = g;
                        wrap.style.display = 'block';
                    } else {
                        wrap.style.display = 'none';
                    }
                });
            }

            // Pesan show + mark read
            const showMsg = document.getElementById('modalShowMessage');
            if (showMsg) {
                showMsg.addEventListener('show.bs.modal', e => {
                    const b = e.relatedTarget,
                        id = b.getAttribute('data-id');
                    document.getElementById('msg-subject').innerText = b.getAttribute('data-subject') || '(Tanpa Subjek)';
                    document.getElementById('msg-from').innerText = (b.getAttribute('data-name') || '') + ' • ' + (b.getAttribute('data-email') || '');
                    document.getElementById('msg-body').innerText = b.getAttribute('data-message') || '';
                    const base = "{{ url('/admin/messages') }}";
                    document.getElementById('formReply').action = `${base}/${id}/reply`;
                    document.getElementById('formRead').action = `${base}/${id}/read`;
                    document.getElementById('formDeleteMsg').action = `${base}/${id}`;
                    if (b.getAttribute('data-isread') !== '1') {
                        fetch(`${base}/${id}/read`, {
                            method: 'POST',
                            headers: {
                                'X-CSRF-TOKEN': '{{ csrf_token() }}'
                            }
                        }).catch(() => {});
                    }
                });
            }

            // Edit Dosen
            const editDosen = document.getElementById('modalEditDosen');
            if (editDosen) {
                editDosen.addEventListener('show.bs.modal', e => {
                    const b = e.relatedTarget,
                        id = b.getAttribute('data-id');
                    const set = (i, v) => document.getElementById(i).value = v || '';
                    set('dosen-nama', b.getAttribute('data-nama'));
                    set('dosen-email', b.getAttribute('data-email'));
                    set('dosen-kontak', b.getAttribute('data-kontak'));
                    set('dosen-nidn', b.getAttribute('data-nidn'));
                    set('dosen-jabatan', b.getAttribute('data-jabatan'));
                    set('dosen-pendidikan', b.getAttribute('data-pendidikan'));
                    set('dosen-status', b.getAttribute('data-status'));
                    set('dosen-fokus', b.getAttribute('data-fokus'));
                    document.getElementById('formEditDosen').action = "{{ url('/admin/dosen') }}/" + id;
                });
            }

            // Edit Tendik
            const editTendik = document.getElementById('modalEditTendik');
            if (editTendik) {
                editTendik.addEventListener('show.bs.modal', e => {
                    const b = e.relatedTarget,
                        id = b.getAttribute('data-id');
                    const set = (i, v) => document.getElementById(i).value = v || '';
                    set('tendik-nama', b.getAttribute('data-nama'));
                    set('tendik-email', b.getAttribute('data-email'));
                    set('tendik-kontak', b.getAttribute('data-kontak'));
                    set('tendik-jabatan', b.getAttribute('data-jabatan'));
                    set('tendik-pendidikan', b.getAttribute('data-pendidikan'));
                    set('tendik-fokus', b.getAttribute('data-fokus'));
                    document.getElementById('formEditTendik').action = "{{ url('/admin/tendik') }}/" + id;
                });
            }

            // Edit Slide
            const modalEditSlide = document.getElementById('modalEditSlide');
            if (modalEditSlide) {
                modalEditSlide.addEventListener('show.bs.modal', ev => {
                    const b = ev.relatedTarget;
                    document.getElementById('formEditSlide').action = b.dataset.action;
                    document.getElementById('es-title').value = b.dataset.title || '';
                    document.getElementById('es-subtitle').value = b.dataset.subtitle || '';
                    document.getElementById('es-btext').value = b.dataset.btext || '';
                    document.getElementById('es-burl').value = b.dataset.burl || '';
                    document.getElementById('es-order').value = b.dataset.order || 0;
                    document.getElementById('es-active').checked = (b.dataset.active === '1');
                    document.getElementById('es-preview').src = b.dataset.image || '';
                });
            }
        })();

        (function() {
            const ocEl = document.getElementById('appSidebar');
            if (!ocEl) return;

            const oc = bootstrap.Offcanvas.getOrCreateInstance(ocEl);

            // Semua tombol menu di sidebar mobile
            document.querySelectorAll('#adminPillsMobile [data-bs-toggle="pill"]').forEach(btn => {
                // Setelah tab benar-benar pindah, sinkronkan hash + tutup offcanvas
                btn.addEventListener('shown.bs.tab', (e) => {
                    const hash = e.target.getAttribute('data-hash');
                    if (hash) {
                        history.replaceState(null, '', '#' + hash);

                        // Sinkronkan juga active di sidebar desktop biar konsisten saat dibuka di layar besar
                        const desktopBtn = document.querySelector(`#adminPills [data-hash="${hash}"]`);
                        if (desktopBtn) new bootstrap.Tab(desktopBtn).show();
                    }
                    oc && oc.hide();
                });

                // (cadangan) kalau user cepat-cepat klik: tetap pastikan tertutup
                btn.addEventListener('click', () => setTimeout(() => oc && oc.hide(), 80));
            });

            // Kalau tombol Logout di offcanvas ditekan, langsung tutup juga
            const logoutBtn = ocEl.querySelector('.sidebar-footer form');
            if (logoutBtn) {
                logoutBtn.addEventListener('submit', () => oc && oc.hide());
            }
        })();
    </script>
</body>

</html>