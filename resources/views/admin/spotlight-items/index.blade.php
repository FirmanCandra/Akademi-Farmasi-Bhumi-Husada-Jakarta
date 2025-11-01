{{-- resources/views/admin/spotlight-items/index.blade.php --}}
@php use Illuminate\Support\Str; @endphp
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <title>Kelola Item • {{ $program->title }}</title>
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet" />
    <style>
        :root {
            --brand: #041d33;
            --accent: #FFC107;
            --bg: #f6f8fb;
            --muted: #6c757d;
        }

        html,
        body {
            background: var(--bg);
            font-family: system-ui, -apple-system, Segoe UI, Roboto, Helvetica, Arial
        }

        .navbar {
            background: var(--brand)
        }

        .navbar .navbar-brand,
        .navbar .btn {
            color: #fff
        }

        .navbar .btn:hover {
            background: var(--accent);
            color: var(--brand);
            border-color: var(--accent)
        }

        .page-head {
            position: sticky;
            top: 0;
            z-index: 10;
            background: #fff;
            border-bottom: 1px solid #e9ecef;
        }

        .page-head .wrap {
            padding: .9rem 0
        }

        .btn-brand {
            background: var(--brand);
            border-color: var(--brand);
            color: #fff
        }

        .btn-brand:hover {
            background: var(--accent);
            border-color: var(--accent);
            color: var(--brand)
        }

        .card-item {
            border: 0;
            border-radius: 16px;
            box-shadow: 0 4px 14px rgba(0, 0, 0, .07);
        }

        .card-item .card-body {
            padding: 1.1rem 1.1rem
        }

        .item-meta .badge {
            background: #eef3f8;
            color: #1f2d3d;
            font-weight: 500
        }

        .item-actions .btn {
            min-width: 84px
        }

        /* Image grid */
        .image-grid {
            --gap: 12px;
            display: grid;
            gap: var(--gap)
        }

        @media (min-width:576px) {
            .image-grid {
                grid-template-columns: repeat(2, 1fr)
            }
        }

        @media (min-width:992px) {
            .image-grid {
                grid-template-columns: repeat(3, 1fr)
            }
        }

        .image-tile {
            background: #fff;
            border: 1px solid #e9ecef;
            border-radius: 12px;
            padding: 12px;
            display: flex;
            gap: 12px;
            align-items: center;
            min-height: 110px;
        }

        .image-tile:hover {
            box-shadow: 0 6px 16px rgba(4, 29, 51, .08)
        }

        .thumb {
            width: 140px;
            height: 90px;
            object-fit: cover;
            border-radius: 10px;
            background: #eaeaea;
            flex: 0 0 140px;
        }

        .image-ctrl {
            flex: 1 1 auto
        }

        .image-ctrl .form-control {
            font-size: .875rem
        }

        .image-ctrl .btn {
            font-size: .8rem
        }

        .image-ctrl .hint {
            font-size: .75rem;
            color: var(--muted)
        }

        .upload-box {
            background: #fff;
            border: 1px dashed #cfd8e3;
            border-radius: 12px;
            padding: 14px;
        }

        /* Small tweaks */
        .alert {
            border-radius: 12px
        }

        .section-space {
            margin-top: 1rem
        }

        .soft {
            color: var(--muted)
        }
    </style>
</head>

<body>
    <nav class="navbar navbar-expand-lg">
        <div class="container">
            <a class="navbar-brand" href="{{ url('/admin') }}#spotlight">Dashboard Admin</a>
            <div class="ms-auto">
                <a class="btn btn-sm btn-outline-light" href="{{ url('/admin') }}#spotlight">
                    <i class="bi bi-arrow-left"></i> Kembali ke Program
                </a>
            </div>
        </div>
    </nav>

    <header class="page-head">
        <div class="container wrap d-flex justify-content-between align-items-center">
            <div class="me-3">
                <h4 class="mb-0">{{ $program->title }}</h4>
                @if($program->excerpt)
                <div class="soft small">{{ $program->excerpt }}</div>
                @endif
            </div>
            <button class="btn btn-brand btn-sm" data-bs-toggle="modal" data-bs-target="#modalCreateItem">
                <i class="bi bi-plus-lg me-1"></i> Tambah Item
            </button>
        </div>
    </header>

    <main class="container pb-5">
        @if(session('ok')) <div class="alert alert-success mt-3">{{ session('ok') }}</div> @endif
        @if($errors->any())
        <div class="alert alert-danger mt-3">
            <ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
        </div>
        @endif

        <div class="section-space">
            @foreach($items as $item)
            <div class="card card-item mb-4">
                <div class="card-body">
                    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start">
                        <div class="pe-md-3">
                            <h5 class="mb-1">{{ $item->title }}</h5>
                            @if($item->description)
                            <div class="soft small mb-2">{{ $item->description }}</div>
                            @endif
                            <div class="item-meta d-flex flex-wrap gap-2 small">
                                <span class="badge">Slug: {{ $item->slug ?: '—' }}</span>
                                <span class="badge">Urutan: {{ $item->sort_order }}</span>
                                <span class="badge">#{{ $loop->iteration }}</span>
                            </div>
                        </div>
                        <div class="item-actions d-flex gap-2 mt-3 mt-md-0">
                            <button
                                type="button"
                                class="btn btn-warning btn-sm"
                                data-bs-toggle="modal"
                                data-bs-target="#modalEditItem"
                                data-action="{{ route('admin.spotlights.items.update', [$program, $item]) }}"
                                data-title="{{ $item->title }}"
                                data-slug="{{ $item->slug }}"
                                data-description="{{ $item->description }}"
                                data-sort="{{ $item->sort_order }}">
                                <i class="bi bi-pencil-square me-1"></i> Edit
                            </button>
                            <form method="POST" action="{{ route('admin.spotlights.items.destroy', [$program, $item]) }}"
                                onsubmit="return confirm('Hapus item ini beserta fotonya?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-outline-danger btn-sm" type="submit">
                                    <i class="bi bi-trash me-1"></i> Hapus
                                </button>
                            </form>
                        </div>
                    </div>

                    {{-- Images --}}
                    <div class="mt-3">
                        @if($item->images->count())
                        <div class="image-grid">
                            @foreach($item->images as $image)
                            @php
                            $raw = $image->path ?? null;
                            $src = $raw ? asset('storage/'.$raw) : asset('assets/img/no-image.jpg');
                            @endphp
                            <div class="image-tile">
                                <img class="thumb" src="{{ $src }}" alt="">
                                <div class="image-ctrl">
                                    <form class="d-flex gap-2 align-items-center" method="POST"
                                        action="{{ route('admin.spotlights.images.update', [$program, $item, $image]) }}"
                                        enctype="multipart/form-data">
                                        @csrf @method('PUT')
                                        <input type="file" name="image" accept="image/*" class="form-control form-control-sm"
                                            onchange="this.form.submit()">
                                        <button class="btn btn-outline-danger btn-sm"
                                            formaction="{{ route('admin.spotlights.images.destroy', [$program, $item, $image]) }}"
                                            formmethod="POST"
                                            onclick="return confirm('Hapus foto ini?')">
                                            @csrf @method('DELETE')
                                            <i class="bi bi-trash"></i>
                                            <span class="d-none d-sm-inline ms-1">Hapus</span>
                                        </button>
                                    </form>
                                    <div class="hint mt-1">Ganti foto atau hapus.</div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                        @else
                        <div class="soft">Belum ada foto.</div>
                        @endif
                    </div>

                    {{-- Upload more images --}}
                    <div class="mt-3">
                        <form class="upload-box" method="POST"
                            action="{{ route('admin.spotlights.items.update', [$program, $item]) }}"
                            enctype="multipart/form-data">
                            @csrf @method('PUT')
                            <input type="hidden" name="__only_images" value="1">
                            <label class="form-label mb-2">Tambah foto untuk: <strong>{{ $item->title }}</strong></label>
                            <div class="d-flex gap-2 flex-column flex-sm-row">
                                <input type="file" class="form-control" name="images[]" accept="image/*" multiple>
                                <button class="btn btn-brand btn-sm" type="submit">
                                    <i class="bi bi-cloud-upload me-1"></i> Upload Foto
                                </button>
                            </div>
                        </form>
                    </div>

                </div>
            </div>
            @endforeach
        </div>
    </main>

    {{-- Tambah Item --}}
    <div class="modal fade" id="modalCreateItem" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <form class="modal-content" method="POST" action="{{ url('/admin/spotlights/'.$program->getKey().'/items') }}" enctype="multipart/form-data">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Item</h5>
                    <button class="btn-close" data-bs-dismiss="modal" type="button"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-8">
                            <label class="form-label">Judul</label>
                            <input class="form-control" name="title" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Slug (opsional)</label>
                            <input class="form-control" name="slug">
                        </div>
                        <div class="col-12">
                            <label class="form-label">Deskripsi Singkat</label>
                            <textarea class="form-control" name="description" rows="2"></textarea>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Urutan</label>
                            <input class="form-control" type="number" name="sort_order" value="0">
                        </div>
                        <div class="col-12">
                            <hr>
                            <label class="form-label">Foto-foto</label>
                            <input class="form-control" type="file" name="images[]" accept="image/*" multiple>
                        </div>
                    </div>
                </div>
                <div class="modal-footer"><button class="btn btn-brand" type="submit">Simpan</button></div>
            </form>
        </div>
    </div>

    {{-- Edit Item --}}
    <div class="modal fade" id="modalEditItem" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-scrollable">
            <form id="formEditItem" class="modal-content" method="POST">
                @csrf @method('PUT')
                <div class="modal-header">
                    <h5 class="modal-title">Edit Item</h5>
                    <button class="btn-close" data-bs-dismiss="modal" type="button"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-8">
                            <label class="form-label">Judul</label>
                            <input class="form-control" name="title" id="e-title" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Slug (opsional)</label>
                            <input class="form-control" name="slug" id="e-slug">
                        </div>
                        <div class="col-12">
                            <label class="form-label">Deskripsi Singkat</label>
                            <textarea class="form-control" name="description" id="e-description" rows="2"></textarea>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Urutan</label>
                            <input class="form-control" type="number" name="sort_order" id="e-sort" value="0">
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-brand" type="submit">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.getElementById('modalEditItem').addEventListener('show.bs.modal', function(ev) {
            const btn = ev.relatedTarget;
            const form = document.getElementById('formEditItem');
            form.action = btn.dataset.action;
            const set = (id, v) => document.getElementById(id).value = v || '';
            set('e-title', btn.dataset.title);
            set('e-slug', btn.dataset.slug);
            set('e-description', btn.dataset.description);
            set('e-sort', btn.dataset.sort);
        });
    </script>
</body>

</html>