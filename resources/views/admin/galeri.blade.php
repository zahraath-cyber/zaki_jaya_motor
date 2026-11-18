<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Kelola Galeri | Zaki Jaya Motor</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght@400;500;600&display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Montserrat:wght@700;800&display=swap" rel="stylesheet">
<style>
:root{--zjm-red:#b80035;--zjm-red-bright:#e11d48;--zjm-ink:#281718;--zjm-muted:#765f60;--zjm-bg:#fff8f7;--zjm-pale:#fff0f0;--zjm-border:#f0d9da;--zjm-green:#00836c}
*{box-sizing:border-box}
body{margin:0;background:var(--zjm-bg);color:var(--zjm-ink);font-family:"Inter",sans-serif;font-size:14px}
.material-symbols-outlined{font-size:22px;line-height:1;vertical-align:middle}
.sidebar{width:260px;position:fixed;inset:0 auto 0 0;z-index:1030;background:#fff;border-right:1px solid var(--zjm-border);display:flex;flex-direction:column;justify-content:space-between;padding:24px 16px}
.brand-icon{width:42px;height:42px;display:flex;align-items:center;justify-content:center;color:#fff;background:var(--zjm-red);border-radius:6px;flex-shrink:0}
.brand-title{font-family:"Montserrat",sans-serif;font-size:14px;font-weight:800}
.brand-subtitle{color:var(--zjm-red);font-size:10px;font-weight:700;letter-spacing:2px}
.sidebar .nav-link{color:var(--zjm-muted);display:flex;align-items:center;gap:12px;border-radius:5px;padding:12px;font-weight:600}
.sidebar .nav-link:hover{background:var(--zjm-pale);color:var(--zjm-red)}
.sidebar .nav-link.active{background:var(--zjm-red);color:#fff}
.system-status{background:var(--zjm-pale);padding:14px 12px}
.status-dot{display:inline-block;width:8px;height:8px;background:var(--zjm-green);border-radius:50%;margin-right:6px}
.main-area{margin-left:260px;min-height:100vh}
.topbar{position:sticky;top:0;z-index:1020;min-height:66px;background:rgba(255,255,255,.94);border-bottom:1px solid var(--zjm-border);display:flex;align-items:center;justify-content:space-between;gap:16px;padding:12px 30px;backdrop-filter:blur(12px)}
.eyebrow{color:var(--zjm-red);font-size:10px;font-weight:700;letter-spacing:1.4px;text-transform:uppercase}
.page-content{padding:28px 30px 52px}
.panel{background:#fff;border:1px solid rgba(240,217,218,.75);border-radius:8px;box-shadow:0 3px 14px rgba(40,23,24,.035)}
.section-title{font-family:"Montserrat",sans-serif;font-weight:800;letter-spacing:-.4px}
.muted{color:var(--zjm-muted)}
.btn-zjm{background:var(--zjm-red-bright);border-color:var(--zjm-red-bright);color:#fff;font-weight:700}
.btn-zjm:hover{background:var(--zjm-red);border-color:var(--zjm-red);color:#fff}
.btn-soft{background:#f8f9fa;border-color:#f8f9fa;color:var(--zjm-ink);font-weight:600}
.btn-soft:hover{background:var(--zjm-pale);color:var(--zjm-red)}
.form-label{font-weight:700;color:var(--zjm-ink);font-size:12px}
.form-control{border-color:var(--zjm-border);border-radius:5px;padding:10px 12px}
.form-control:focus{border-color:var(--zjm-red-bright);box-shadow:0 0 0 .2rem rgba(225,29,72,.10)}
.gallery-frame{overflow:hidden;background:#f8fafc}
.gallery-img{width:100%;aspect-ratio:4/3;object-fit:cover;display:block;transition:transform .25s ease}
.gallery-frame:hover .gallery-img{transform:scale(1.04)}
.gallery-card{border:1px solid var(--zjm-border);border-radius:7px;overflow:hidden;height:100%;background:#fff}
@media(max-width:991.98px){.sidebar{width:220px}.main-area{margin-left:220px}.topbar{padding:12px 18px}.page-content{padding:22px 18px 40px}}
@media(max-width:767.98px){.sidebar{position:relative;width:100%;height:auto;padding:14px;border-right:0;border-bottom:1px solid var(--zjm-border)}.sidebar .system-status{display:none}.sidebar .nav{flex-direction:row!important;flex-wrap:wrap;margin-top:12px}.sidebar .nav-link{padding:9px 10px;font-size:12px}.main-area{margin-left:0}.topbar{position:relative;padding:12px 15px;flex-wrap:wrap}.page-content{padding:16px 12px 30px}.hide-mobile{display:none!important}}
</style>
</head>
<body>
<aside class="sidebar">
<div>
    <div class="d-flex align-items-center gap-3 px-2 mb-4">
        <div class="brand-icon"><span class="material-symbols-outlined">build_circle</span></div>
        <div><div class="brand-title text-uppercase">Zaki Jaya Motor</div><div class="brand-subtitle text-uppercase mt-1">Admin CMS</div></div>
    </div>
    <nav class="nav flex-column gap-1">
        <a class="nav-link" href="{{ route('admin.dashboard') }}"><span class="material-symbols-outlined">grid_view</span> Dashboard</a>
        <a class="nav-link" href="{{ route('admin.profil-bengkel') }}"><span class="material-symbols-outlined">apartment</span> Profil Bengkel</a>
        <a class="nav-link" href="{{ route('admin.layanan') }}"><span class="material-symbols-outlined">build</span> Kelola Layanan</a>
        <a class="nav-link active" href="{{ route('admin.galeri') }}"><span class="material-symbols-outlined">photo_library</span> Kelola Galeri</a>
    </nav>
</div>
<div>
    <div class="system-status d-flex align-items-center justify-content-between mb-3">
        <div><div class="eyebrow text-secondary">Status Sistem</div><div class="mt-2"><span class="status-dot"></span><span style="color:var(--zjm-green)">Operasional Aktif</span></div></div>
        <small class="muted">v1.0.4</small>
    </div>
    <a class="btn btn-soft w-100 d-flex align-items-center justify-content-center gap-2 mb-2" href="{{ url('/') }}" target="_blank"><span class="material-symbols-outlined">open_in_new</span> Lihat Website</a>
    <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button type="submit" class="btn btn-outline-danger w-100 d-flex align-items-center justify-content-center gap-2"><span class="material-symbols-outlined">logout</span> Keluar</button>
    </form>
</div>
</aside>

<div class="main-area">
<header class="topbar">
    <div class="small fw-semibold text-uppercase muted"><span>CMS</span><span class="mx-2">/</span><span class="eyebrow">Kelola Galeri</span></div>
    <div class="d-flex align-items-center gap-3">
        <a class="btn btn-sm btn-soft d-flex align-items-center gap-2" href="{{ url('/') }}" target="_blank"><span class="material-symbols-outlined">open_in_new</span><span class="hide-mobile">Lihat Website Profil</span></a>
        <div class="d-flex align-items-center gap-2">
            <div class="text-end hide-mobile"><div class="fw-bold">{{ auth()->user()->name ?? 'Admin' }}</div><small class="muted">Admin Bengkel</small></div>
            <div class="brand-icon rounded-circle" style="width:36px;height:36px"><span class="material-symbols-outlined">person</span></div>
        </div>
    </div>
</header>

<main class="page-content">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end gap-3 mb-4">
        <div><div class="eyebrow">Dokumentasi Website</div><h1 class="section-title h2 mt-2 mb-1">Kelola Galeri</h1><p class="muted mb-0">Tambah, perbarui, dan hapus dokumentasi kegiatan bengkel.</p></div>
        <div class="panel px-4 py-3"><div class="eyebrow">Total Dokumentasi</div><div class="section-title h3 mb-0">{{ $galeri->count() }} <small class="fs-6 muted">Foto</small></div></div>
    </div>

    @if(session('success'))<div class="alert alert-success border-0">{{ session('success') }}</div>@endif
    @if($errors->any())
        <div class="alert alert-danger border-0"><strong>Periksa kembali data berikut:</strong><ul class="mb-0 mt-2">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
    @endif

    <section class="panel p-3 p-md-4 mb-4">
        <div class="d-flex align-items-center gap-2 mb-3">
            <div class="brand-icon"><span class="material-symbols-outlined">add_a_photo</span></div>
            <div><div class="eyebrow">Upload Dokumentasi</div><h2 class="section-title h5 mb-0">Tambah Foto Galeri</h2></div>
        </div>
        <form action="{{ route('admin.galeri.simpan') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="row g-3">
                <div class="col-md-6"><label class="form-label">Judul Foto</label><input type="text" name="judul" class="form-control" value="{{ old('judul') }}">
                <div class="col-md-6"><label class="form-label">Pilih Foto</label><input type="file" name="foto" class="form-control" accept="image/jpeg,image/png,image/webp" required><small class="muted">Format JPG, JPEG, PNG, atau WEBP. Maksimal 5 MB.</small></div>
                <div class="col-12"><label class="form-label">Deskripsi Foto <span class="muted fw-normal">(Opsional)</span></label><textarea name="deskripsi" class="form-control" rows="3" placeholder="Tuliskan keterangan foto...">{{ old('deskripsi') }}</textarea></div>
                <div class="col-12"><button type="submit" class="btn btn-zjm rounded-1 px-4 py-2"><span class="material-symbols-outlined me-1">cloud_upload</span> Simpan Foto</button></div>
            </div>
        </form>
    </section>

    <section class="panel p-3 p-md-4">
        <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-2 mb-4">
            <div><div class="eyebrow">Koleksi Dokumentasi</div><h2 class="section-title h5 mt-2 mb-0">Daftar Foto Galeri</h2></div>
            <span class="badge rounded-0 px-3 py-2" style="background:var(--zjm-pale);color:var(--zjm-red)">{{ $galeri->count() }} FOTO TERSIMPAN</span>
        </div>
        <div class="row g-3">
            @forelse($galeri as $item)
                <div class="col-12 col-sm-6 col-xl-4">
                    <div class="gallery-card">
                        <div class="gallery-frame"><img class="gallery-img" src="{{ asset('storage/' . $item->foto) }}" alt="{{ $item->judul }}"></div>
                        <div class="p-3">
                            <h3 class="fw-bold h6 mb-1">{{ $item->judul }}</h3>
                            <p class="small muted mb-3">{{ $item->deskripsi ?: 'Tidak ada deskripsi.' }}</p>
                            <form action="{{ route('admin.galeri.update', $item->id) }}" method="POST" enctype="multipart/form-data" class="border-top pt-3">
                                @csrf
                                @method('PUT')
                                <div class="mb-2"><label class="form-label">Ubah Judul</label><input type="text" name="judul" class="form-control form-control-sm" value="{{ $item->judul }}" required></div>
                                <div class="mb-2"><label class="form-label">Ubah Deskripsi</label><textarea name="deskripsi" class="form-control form-control-sm" rows="2">{{ $item->deskripsi }}</textarea></div>
                                <div class="mb-3"><label class="form-label">Ganti Foto <span class="muted fw-normal">(Opsional)</span></label><input type="file" name="foto" class="form-control form-control-sm" accept="image/jpeg,image/png,image/webp"></div>
                                <button type="submit" class="btn btn-zjm btn-sm w-100"><span class="material-symbols-outlined me-1">save</span> Simpan Perubahan</button>
                            </form>
                            <form action="{{ route('admin.galeri.hapus', $item->id) }}" method="POST" class="mt-2" onsubmit="return confirm('Yakin ingin menghapus foto ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-outline-danger btn-sm w-100"><span class="material-symbols-outlined me-1">delete</span> Hapus Foto</button>
                            </form>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12"><div class="text-center py-5"><span class="material-symbols-outlined" style="font-size:48px;color:var(--zjm-red)">photo_library</span><h3 class="section-title h5 mt-3">Belum Ada Foto Galeri</h3><p class="muted mb-0">Silakan unggah foto melalui formulir di atas.</p></div></div>
            @endforelse
        </div>
    </section>
</main>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
