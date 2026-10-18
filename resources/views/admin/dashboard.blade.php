<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard Admin | Zaki Jaya Motor</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght@400;500;600&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Montserrat:wght@700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --zjm-red: #b80035;
            --zjm-red-bright: #e11d48;
            --zjm-ink: #281718;
            --zjm-muted: #765f60;
            --zjm-bg: #fff8f7;
            --zjm-pale: #fff0f0;
            --zjm-border: #f0d9da;
            --zjm-green: #00836c;
        }
        * { box-sizing: border-box; }
        body {
            margin: 0; background: var(--zjm-bg); color: var(--zjm-ink);
            font-family: "Inter", sans-serif; font-size: 14px;
        }
        .material-symbols-outlined { font-size: 22px; line-height: 1; vertical-align: middle; }
        .sidebar {
            width: 260px; position: fixed; inset: 0 auto 0 0; z-index: 1030;
            background: #fff; border-right: 1px solid var(--zjm-border);
            display: flex; flex-direction: column; justify-content: space-between;
            padding: 24px 16px;
        }
        .brand-icon { width: 42px; height: 42px; display:flex; align-items:center; justify-content:center;
            color:#fff; background:var(--zjm-red); border-radius:6px; flex-shrink:0; }
        .brand-title { font-family: "Montserrat", sans-serif; font-size: 14px; font-weight: 800; }
        .brand-subtitle { color:var(--zjm-red); font-size:10px; font-weight:700; letter-spacing:2px; }
        .sidebar .nav-link { color:var(--zjm-muted); display:flex; align-items:center; gap:12px;
            border-radius:5px; padding:12px; font-weight:600; }
        .sidebar .nav-link:hover { background:var(--zjm-pale); color:var(--zjm-red); }
        .sidebar .nav-link.active { background:var(--zjm-red); color:#fff; }
        .system-status { background:var(--zjm-pale); padding:14px 12px; }
        .status-dot { display:inline-block; width:8px; height:8px; background:var(--zjm-green); border-radius:50%; margin-right:6px; }
        .main-area { margin-left:260px; min-height:100vh; }
        .topbar { position:sticky; top:0; z-index:1020; min-height:66px; background:rgba(255,255,255,.94);
            border-bottom:1px solid var(--zjm-border); display:flex; align-items:center; justify-content:space-between;
            gap:16px; padding:12px 30px; backdrop-filter:blur(12px); }
        .eyebrow { color:var(--zjm-red); font-size:10px; font-weight:700; letter-spacing:1.4px; text-transform:uppercase; }
        .page-content { padding:28px 30px 52px; }
        .panel { background:#fff; border:1px solid rgba(240,217,218,.75); border-radius:8px; box-shadow:0 3px 14px rgba(40,23,24,.035); }
        .welcome-panel { position:relative; overflow:hidden; padding:32px; }
        .welcome-panel:after { content:""; position:absolute; width:260px; height:260px; border-radius:50%;
            right:-80px; top:-120px; background:linear-gradient(135deg,rgba(225,29,72,.10),rgba(255,225,225,.1),transparent); }
        .welcome-content { position:relative; z-index:1; }
        .section-title { font-family:"Montserrat",sans-serif; font-weight:800; letter-spacing:-.4px; }
        .muted { color:var(--zjm-muted); }
        .summary-card { height:100%; padding:22px; }
        .summary-icon { width:42px;height:42px;display:flex;align-items:center;justify-content:center;background:var(--zjm-pale);color:var(--zjm-red);border-radius:6px; }
        .summary-number { font-family:"Montserrat",sans-serif;font-size:27px;font-weight:800; }
        .btn-zjm { background:var(--zjm-red-bright); border-color:var(--zjm-red-bright); color:#fff; font-weight:700; }
        .btn-zjm:hover { background:var(--zjm-red); border-color:var(--zjm-red); color:#fff; }
        .btn-soft { background:#f8f9fa; border-color:#f8f9fa; color:var(--zjm-ink); font-weight:600; }
        .btn-soft:hover { background:var(--zjm-pale); color:var(--zjm-red); }
        .table thead th { background:#f8fafc; color:var(--zjm-muted); font-size:10px; letter-spacing:1px; font-weight:700; white-space:nowrap; }
        .table td, .table th { padding:14px 12px; vertical-align:middle; }
        .service-icon { width:34px;height:34px;display:inline-flex;align-items:center;justify-content:center;background:var(--zjm-pale);color:var(--zjm-red);border-radius:5px; }
        .badge-active { background:var(--zjm-pale); color:var(--zjm-red); font-size:10px; letter-spacing:.7px; padding:7px 9px; }
        .info-box { display:flex; gap:12px; padding:12px; background:#f8fafc; margin-top:12px; }
        .info-icon { width:34px;height:34px;flex:0 0 34px;display:flex;align-items:center;justify-content:center;background:#ffe9e9;color:var(--zjm-red);border-radius:5px; }
        .gallery-img { width:100%; aspect-ratio:1/1; object-fit:cover; display:block; transition:transform .25s ease; }
        .gallery-frame { overflow:hidden; background:#f8fafc; border-radius:5px 5px 0 0; }
        .gallery-frame:hover .gallery-img { transform:scale(1.04); }
        .mobile-brand { display:none; }
        @media (max-width: 991.98px) {
            .sidebar { width:220px; }
            .main-area { margin-left:220px; }
            .topbar { padding:12px 18px; }
            .page-content { padding:22px 18px 40px; }
        }
        @media (max-width: 767.98px) {
            .sidebar { position:relative; width:100%; height:auto; padding:14px; border-right:0; border-bottom:1px solid var(--zjm-border); }
            .sidebar .system-status { display:none; }
            .sidebar .nav { flex-direction:row !important; margin-top:12px; }
            .sidebar .nav-link { padding:9px 10px; font-size:12px; }
            .main-area { margin-left:0; }
            .topbar { position:relative; padding:12px 15px; flex-wrap:wrap; }
            .page-content { padding:16px 12px 30px; }
            .welcome-panel { padding:22px; }
            .hide-mobile { display:none !important; }
        }
    </style>
</head>
<body>
<aside class="sidebar">
    <div>
        <div class="d-flex align-items-center gap-3 px-2 mb-4">
            <div class="brand-icon"><span class="material-symbols-outlined">build_circle</span></div>
            <div>
                <div class="brand-title text-uppercase">Zaki Jaya Motor</div>
                <div class="brand-subtitle text-uppercase mt-1">Admin CMS</div>
            </div>
        </div>
        <nav class="nav flex-column gap-1">
            <a class="nav-link active" href="/admin/dashboard">
                <span class="material-symbols-outlined">grid_view</span> Dashboard
            </a>
            <a class="nav-link" href="/admin/profil-bengkel">
                <span class="material-symbols-outlined">apartment</span> Profil Bengkel
            </a>
        </nav>
    </div>
    <div class="system-status d-flex align-items-center justify-content-between">
        <div>
            <div class="eyebrow text-secondary">Status Sistem</div>
            <div class="mt-2"><span class="status-dot"></span><span style="color:var(--zjm-green)">Operasional Aktif</span></div>
        </div>
        <small class="muted">v1.0.4</small>
    </div>
</aside>

<div class="main-area">
    <header class="topbar">
        <div class="small fw-semibold text-uppercase muted">
            <span>CMS</span><span class="mx-2">/</span><span class="eyebrow">Panel Bengkel</span>
        </div>
        <div class="d-flex align-items-center gap-3">
            <a class="btn btn-sm btn-soft d-flex align-items-center gap-2" href="{{ url('/') }}" target="_blank">
                <span class="material-symbols-outlined">open_in_new</span><span class="hide-mobile">Lihat Website Profil</span>
            </a>
            <button class="btn btn-light position-relative" type="button" aria-label="Notifikasi">
                <span class="material-symbols-outlined">notifications</span>
                <span class="position-absolute top-0 start-100 translate-middle p-1 bg-danger border border-light rounded-circle"></span>
            </button>
            <div class="d-flex align-items-center gap-2">
                <div class="text-end hide-mobile">
                    <div class="fw-bold">Pak Ismail</div>
                    <small class="muted">Admin Bengkel</small>
                </div>
                <div class="brand-icon rounded-circle" style="width:36px;height:36px"><span class="material-symbols-outlined">person</span></div>
            </div>
        </div>
    </header>

    <main class="page-content">
        <div class="panel welcome-panel mb-4">
            <div class="welcome-content d-flex flex-column flex-lg-row align-items-lg-center justify-content-between gap-4">
                <div style="max-width:680px">
                    <span class="badge rounded-0 px-3 py-2 mb-3" style="background:#ffe9e9;color:var(--zjm-red)">
                        <span class="status-dot"></span> PANEL KONTROL OPERASIONAL
                    </span>
                    <h1 class="section-title h2 mb-2">Selamat Datang, Pak Ismail! 👋</h1>
                    <p class="muted mb-0">Website Profil Bengkel Aktif &amp; Siap Diakses Pelanggan. Semua data katalog, dokumentasi, dan kontak beroperasi normal.</p>
                </div>
                <div class="d-flex flex-wrap gap-2">
                    <a class="btn btn-soft rounded-1 px-3 py-3" href="{{ url('/admin/profil-bengkel') }}">
                        <span class="material-symbols-outlined me-1">edit_note</span>Edit Profil
                    </a>
                    <a class="btn btn-zjm rounded-1 px-3 py-3" href="{{ url('/admin/layanan') }}">
                        <span class="material-symbols-outlined me-1">add_circle</span>Tambah Layanan
                    </a>
                </div>
            </div>
        </div>

        <div class="row g-3 mb-4">
            <div class="col-12 col-sm-6 col-xl-4">
                <div class="panel summary-card">
                    <div class="d-flex align-items-center justify-content-between mb-4">
                        <span class="eyebrow text-secondary">Katalog Servis</span>
                        <div class="summary-icon"><span class="material-symbols-outlined">two_wheeler</span></div>
                    </div>
                    <div class="summary-number">4 Paket</div>
                    <p class="muted mb-3">Layanan siap order</p>
                    <div class="small fw-semibold" style="color:var(--zjm-green)"><span class="material-symbols-outlined me-1" style="font-size:16px">verified</span>Semua aktif di web</div>
                </div>
            </div>
            <div class="col-12 col-sm-6 col-xl-4">
                <div class="panel summary-card">
                    <div class="d-flex align-items-center justify-content-between mb-4">
                        <span class="eyebrow text-secondary">Dokumentasi</span>
                        <div class="summary-icon"><span class="material-symbols-outlined">photo_library</span></div>
                    </div>
                    <div class="summary-number">4 Foto</div>
                    <p class="muted mb-3">Galeri bengkel &amp; hasil kerja</p>
                    <div class="small muted"><span class="material-symbols-outlined me-1" style="font-size:16px">update</span>3 foto ditambahkan pekan ini</div>
                </div>
            </div>
        </div>

        <div class="row g-4 mb-4">
            <div class="col-12 col-xl-8">
                <section class="panel p-3 p-md-4 h-100">
                    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3 mb-3">
                        <div>
                            <div class="eyebrow">Katalog Prioritas</div>
                            <h2 class="section-title h5 mt-2 mb-0">Layanan Terpopuler</h2>
                        </div>
                        <a href="{{ url('/admin/layanan') }}" class="text-decoration-none fw-bold small" style="color:var(--zjm-red)">Kelola Semua Layanan <span class="material-symbols-outlined" style="font-size:17px">arrow_forward</span></a>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead><tr><th>Nama Paket</th><th>Estimasi Tarif</th><th>Status</th><th class="text-end">Aksi</th></tr></thead>
                            <tbody>
                                <tr>
                                    <td><div class="d-flex align-items-center gap-2"><span class="service-icon"><span class="material-symbols-outlined">oil_barrel</span></span><div><strong>TRANSMISI &amp; OLI</strong><div class="small muted">Perawatan sistem transmisi &amp; pelumasan mesin kendaraan</div></div></div></td>
                                    <td class="fw-bold text-nowrap" style="color:var(--zjm-red-bright)">Rp 45.000 - Rp 150.000</td>
                                    <td><span class="badge badge-active rounded-0">AKTIF</span></td>
                                    <td class="text-end"><a href="{{ url('/admin/layanan') }}" class="text-secondary" aria-label="Edit Transmisi dan Oli"><span class="material-symbols-outlined">edit</span></a></td>
                                </tr>
                                <tr>
                                    <td><div class="d-flex align-items-center gap-2"><span class="service-icon"><span class="material-symbols-outlined">settings</span></span><div><strong>SERVICE &amp; MESIN</strong><div class="small muted">Service ringan (tune up) dan service berat (overhaul)</div></div></div></td>
                                    <td class="fw-bold text-nowrap" style="color:var(--zjm-red-bright)">Rp 45.000 - Rp 500.000</td>
                                    <td><span class="badge badge-active rounded-0">AKTIF</span></td>
                                    <td class="text-end"><a href="{{ url('/admin/layanan') }}" class="text-secondary" aria-label="Edit Service dan Mesin"><span class="material-symbols-outlined">edit</span></a></td>
                                </tr>
                                <tr>
                                    <td><div class="d-flex align-items-center gap-2"><span class="service-icon"><span class="material-symbols-outlined">speed</span></span><div><strong>KELISTRIKAN &amp; LAMPU</strong><div class="small muted">Diagnosis &amp; instalasi kelistrikan menyeluruh</div></div></div></td>
                                    <td class="fw-bold text-nowrap" style="color:var(--zjm-red-bright)">Rp 20.000 - Rp 300.000</td>
                                    <td><span class="badge badge-active rounded-0">AKTIF</span></td>
                                    <td class="text-end"><a href="{{ url('/admin/layanan') }}" class="text-secondary" aria-label="Edit Kelistrikan dan Lampu"><span class="material-symbols-outlined">edit</span></a></td>
                                </tr>
                                <tr>
                                    <td><div class="d-flex align-items-center gap-2"><span class="service-icon"><span class="material-symbols-outlined">engineering</span></span><div><strong>KAKI-KAKI &amp; BODY</strong><div class="small muted">Kenyamanan kemudi &amp; stabilitas suspensi</div></div></div></td>
                                    <td class="fw-bold text-nowrap" style="color:var(--zjm-red-bright)">Rp 40.000 - Rp 500.000</td>
                                    <td><span class="badge badge-active rounded-0">AKTIF</span></td>
                                    <td class="text-end"><a href="{{ url('/admin/layanan') }}" class="text-secondary" aria-label="Edit Kaki-kaki dan Body"><span class="material-symbols-outlined">edit</span></a></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </section>
            </div>

            <div class="col-12 col-xl-4">
                <section class="panel p-4 h-100">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <span class="eyebrow">Informasi Kontak Publik</span>
                        <span class="material-symbols-outlined muted">contact_phone</span>
                    </div>
                    <h2 class="section-title h5">Hotline &amp; Lokasi</h2>
                    <p class="muted">Data yang dilihat calon konsumen di beranda web utama.</p>
                    <div class="info-box">
                        <div class="info-icon"><span class="material-symbols-outlined">call</span></div>
                        <div><div class="eyebrow text-secondary">WhatsApp Hotline</div><div class="fw-bold mt-1">+62 812-9096-4000</div></div>
                    </div>
                    <div class="info-box">
                        <div class="info-icon"><span class="material-symbols-outlined">location_on</span></div>
                        <div><div class="eyebrow text-secondary">Alamat Bengkel</div><div class="mt-1">Ruko grand simpati No.8, Sukatani, Kec. Rajeg, Kabupaten Tangerang, Banten 15560</div></div>
                    </div>
                    <a class="btn btn-light w-100 mt-3 fw-semibold" href="{{ url('/admin/profil') }}">Perbarui Jam &amp; Kontak</a>
                </section>
            </div>
        </div>

        <section class="panel p-3 p-md-4">
            <div class="mb-4">
                <div class="eyebrow">Dokumentasi Web Terbaru</div>
                <h2 class="section-title h5 mt-2 mb-0">Galeri Bengkel &amp; Servis</h2>
            </div>
            <div class="row g-3">
                <div class="col-12 col-sm-6 col-lg-4">
                    <div class="border rounded-2 overflow-hidden h-100">
                        <div class="gallery-frame"><img class="gallery-img" alt="Area servis bengkel motor" src="https://lh3.googleusercontent.com/aida-public/AB6AXuCCGPWDcFXOUqG7EG_ONXnyQLpd5VjKWSOO8TYT2wq1cFV3dooe0pesbcn7j3ywhsZQHsjzW2YE5YqGqEGv3jT-4po5YXeXZmMjO6kIu_Zn9m84B0kyq2iRBt78iw6ZfPkR25YpAzJUUcbVlo5VMQO2fcXnlMviwuDPJVZilGqGXWWnE8DodRiYvk4lELfeYiy7UiG2tksJ81_ELcTUnBv-DP1fwqgcYomhbfHNYdloql-wlAGg6MR-9ekVZHbtwrY0rAqcd6KJRwOmVg"></div>
                        <div class="p-3 d-flex justify-content-between align-items-center"><span class="fw-semibold">Area Servis</span><span class="text-success material-symbols-outlined">check_circle</span></div>
                    </div>
                </div>
                <div class="col-12 col-sm-6 col-lg-4">
                    <div class="border rounded-2 overflow-hidden h-100">
                        <div class="gallery-frame"><img class="gallery-img" alt="Pemeriksaan komponen CVT motor" src="https://lh3.googleusercontent.com/aida-public/AB6AXuDcN68HT8Q04PkG_DHQxrjovfXuMcE0E1IBVrZ-NmfNgkd0Ahw06PR0SCqj09YfAoL5ALmbnxJ9H-BzxBm9qMn7-K4enCwHv6ZpRmrCPPRWyZhtsORpfHzELM_nGI23aRklmHSernfwkl2OOXBeFZqDL7rFzfB0f-KSYZBgb2jeetZBTNOTYKjg74PHo48DDT6mTbOnFz5zlgBNl4oZ5N_6DcmPiSpIBzMa8E9nbDusq292G5hHZQocRmHW4qelPIVt3MLXXllxLKK-0Q"></div>
                        <div class="p-3 d-flex justify-content-between align-items-center"><span class="fw-semibold">Pemeriksaan CVT</span><span class="text-success material-symbols-outlined">check_circle</span></div>
                    </div>
                </div>
                <div class="col-12 col-sm-6 col-lg-4">
                    <div class="border rounded-2 overflow-hidden h-100">
                        <div class="gallery-frame"><img class="gallery-img" alt="Suku cadang bengkel motor" src="https://lh3.googleusercontent.com/aida-public/AB6AXuCgjQZwqXVdYNrzzBmZz9orDHGY0vkLLtHY-f11k1PgvSTRvCA5Mu1SDMK1JfBSN5DjpaWQkTYqaSV4wsvYxnFS43YClwBYwltfmRbjBSCkvWyRHwpaJw6SREElBM8fkZ_FNHS6i0XdWpH0NMwW0M_RlQAwrbgxnPLfOiJcLN2teojkSseZb1qvZ7IAlDWN0ok3nIMljXs_XrEnKhmGW23rIAbsu2bk79D-VAFRASeMp2jPD6li1WcB7Tf9X9O0O18qinfv8FshwaHrciw"></div>
                        <div class="p-3 d-flex justify-content-between align-items-center"><span class="fw-semibold">Suku Cadang</span><span class="text-success material-symbols-outlined">check_circle</span></div>
                    </div>
                </div>
            </div>
        </section>
    </main>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
