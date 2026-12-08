<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

@php
    $namaBengkel = $profil->nama_bengkel ?? 'Zaki Jaya Motor';
    $slogan = $profil->slogan ?? 'EXPERT MECHANICAL CARE';
    $deskripsi = $profil->deskripsi ?? 'Memberikan perawatan terbaik untuk kendaraan roda dua Anda dengan teknisi berpengalaman dan suku cadang orisinal demi kenyamanan berkendara.';

    $sejarah = $profil->sejarah ?? '';
    $visi = $profil->visi ?? '';
    $misi = $profil->misi ?? '';

    $alamat = $profil->alamat ?? 'Ruko Grand Simpati No. 8, Sukatani, Rajeg, Tangerang';
    $whatsapp = $profil->whatsapp ?? '6281290964000';
    $nomorWa = preg_replace('/\D+/', '', $whatsapp);
    $email = $profil->email ?? 'info@zakijayamotor.com';
@endphp

<title>{{ $namaBengkel }}</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700;800&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" rel="stylesheet">

<style>
:root{
    --red:#e11d48;
    --darkred:#b80035;
    --ink:#281718;
    --muted:#6b5557;
    --cream:#fff8f7;
    --soft:#fff0f0;
    --line:#ead6d7
}

html{
    scroll-behavior:smooth;
    scroll-padding-top:90px
}

body{
    font-family:Inter,sans-serif;
    color:var(--ink);
    background:var(--cream)
}

h1,h2,h3,h4,.navbar,.btn{
    font-family:Montserrat,sans-serif
}

.text-red{color:var(--red)!important}

.navbar{
    background:rgba(255,248,247,.97);
    min-height:78px
}

.navbar-brand{font-weight:800}

.nav-link{
    text-transform:uppercase;
    font-size:.82rem;
    font-weight:600
}

.nav-link:hover,.nav-link.active{
    color:var(--darkred)!important
}

.btn-red{
    background:var(--red);
    border-color:var(--red);
    color:#fff;
    font-weight:700;
    border-radius:4px
}

.btn-red:hover{
    background:var(--darkred);
    color:#fff
}

.btn-outline-dark{
    border-radius:4px;
    font-weight:700
}

.hero{
    min-height:720px;
    padding-top:100px;
    display:flex;
    align-items:center;
    background:
    linear-gradient(90deg,rgba(255,248,247,.98),rgba(255,248,247,.82),rgba(255,248,247,.25)),
    url('https://lh3.googleusercontent.com/aida-public/AB6AXuCVF1vikHnDU3lXqEO2bU7O3CNZJ7xXoWYEln733DQsdrr4wTOi-DTI44yTGA7JI6f4h0h7c9Qkxdlhfsj6P5JaBhqtFmjCR0-cPIAY5HPAO2jjXLJwQULRo6te9oLn5iZgjNBiTglD5Q-MuQeFzH3QnoCaN9DN8686c6yNm1u6raYnOI7YYKYg7rvubpwflRWYlfjAWIzN1GDd_Bin8bFXAl5uy9MHpkE9w3TLGPIn9c3QOsjyV7qKnxqtM6Vps4pDXD2Kb9IFtG6AXQ') center/cover
}

.hero h1{
    font-size:clamp(2.8rem,6vw,5rem);
    font-weight:800;
    text-transform:uppercase
}

.eyebrow{
    background:var(--red);
    color:white;
    padding:8px 12px;
    font-size:.75rem;
    font-weight:700;
    letter-spacing:.1em
}

.section-space{padding:95px 0}

.section-title{
    font-weight:800;
    text-transform:uppercase
}

.section-line{
    width:75px;
    height:4px;
    background:var(--red);
    margin:18px auto 28px
}

.muted{color:var(--muted)}

.about-photo{
    min-height:460px;
    background:url('https://lh3.googleusercontent.com/aida-public/AB6AXuCy30nxYXml6UF-fPnAHaThx4XaTe60muoPS_p_r2p28ZdLSrQrt7iIHByvc0C4_L_6vAqONRYP5fVFEqDSi2HMRAnrvbifeOJgLJa5hY7WEubhbPk_WasXlwJLtK5DLRiace6K0Z1p9_qKDEjZxyZ1q2ta5wIw1ZcVbj49GFcpWTuRD2jmM428_0oSzQ5Pyyg7_hlCpDERXYpIxhKAyYb0FYIGgUVMHRmj14kSbhlerGDpzwIhjjXOv8mzlXfj41XN9nk5_18MOkAkUg') center/cover
}

.service-card,.info-card,.gallery-card{
    height:100%;
    background:#fff;
    border:1px solid var(--line);
    border-radius:14px;
    box-shadow:0 5px 18px #2817180a
}

.service-card{
    padding:24px;
    transition:.2s
}

.service-card:hover{
    transform:translateY(-4px);
    border-color:var(--red)
}

.service-icon,.contact-icon{
    width:56px;
    height:56px;
    border-radius:12px;
    background:#ffe1e1;
    color:var(--red);
    display:grid;
    place-items:center
}

.service-icon span,.contact-icon span{font-size:32px}

.price-box{
    background:var(--soft);
    border:1px solid var(--line);
    padding:12px;
    border-radius:9px
}

.price{
    font-weight:800;
    color:var(--red)
}

.gallery-card{overflow:hidden}

.gallery-img{
    height:220px;
    background-size:cover;
    background-position:center;
    transition:.4s
}

.gallery-card:hover .gallery-img{transform:scale(1.05)}

.contact-icon{
    border-radius:50%;
    width:62px;
    height:62px;
    margin:0 auto 18px
}

footer{
    background:#fff;
    border-top:1px solid var(--line)
}

footer a{
    color:var(--muted);
    text-decoration:none
}

footer a:hover{color:var(--red)}

@media(max-width:767px){
    .hero{min-height:620px}
    .section-space{padding:65px 0}
    .about-photo{min-height:320px}
}
</style>
</head>

<body>

{{-- NAVBAR --}}
<nav class="navbar navbar-expand-lg fixed-top border-bottom shadow-sm">
<div class="container">

<a class="navbar-brand" href="#home">
    {{ $namaBengkel }}
</a>

<button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMain">
    <span class="navbar-toggler-icon"></span>
</button>

<div class="collapse navbar-collapse" id="navbarMain">
<ul class="navbar-nav ms-auto align-items-lg-center gap-lg-2">

<li class="nav-item"><a class="nav-link active" href="#home">Beranda</a></li>
<li class="nav-item"><a class="nav-link" href="#about">Tentang Kami</a></li>
<li class="nav-item"><a class="nav-link" href="#services">Layanan</a></li>
<li class="nav-item"><a class="nav-link" href="#gallery">Galeri</a></li>
<li class="nav-item"><a class="nav-link" href="#contact">Kontak</a></li>

<li class="nav-item ms-lg-2">
<a class="btn btn-red px-4 py-2"
   href="https://wa.me/{{ $nomorWa }}"
   target="_blank" rel="noopener">
   Hubungi WA
</a>
</li>

</ul>
</div>
</div>
</nav>

<main>

{{-- HERO --}}
<section class="hero" id="home">
<div class="container">
<div class="col-lg-7">

<span class="eyebrow">{{ $slogan }}</span>

<h1 class="my-4">
    {{ $namaBengkel }}
</h1>

<p class="lead muted mb-5">
    {{ $deskripsi }}
</p>

<a class="btn btn-red btn-lg px-4 me-2" href="#contact">
    Hubungi Kami
</a>

<a class="btn btn-outline-dark btn-lg px-4" href="#services">
    Lihat Layanan
</a>

</div>
</div>
</section>

{{-- TENTANG KAMI --}}
<section class="section-space bg-white" id="about">
<div class="container">
<div class="row align-items-center g-5">

<div class="col-lg-6">
<div class="about-photo rounded shadow"></div>
</div>

<div class="col-lg-6">

<h2 class="section-title">
Tentang <span class="text-red">{{ $namaBengkel }}</span>
</h2>

<div class="section-line ms-0"></div>

<h5 class="fw-bold">Sejarah Bengkel</h5>

<p class="muted">
    {{ $sejarah ?: 'Informasi sejarah bengkel belum tersedia.' }}
</p>

<div class="row mt-3">

<div class="col-md-6">
<h5>
<span class="material-symbols-outlined text-red align-middle">visibility</span>
Visi
</h5>

<p class="small muted">
    {{ $visi ?: 'Informasi visi bengkel belum tersedia.' }}
</p>
</div>

<div class="col-md-6">
<h5>
<span class="material-symbols-outlined text-red align-middle">rocket_launch</span>
Misi
</h5>

<p class="small muted">
    {{ $misi ?: 'Informasi misi bengkel belum tersedia.' }}
</p>
</div>

</div>
</div>
</div>
</div>
</section>

{{-- LAYANAN --}}
<section class="section-space" id="services">
<div class="container">

<div class="text-center mb-5">
<h2 class="section-title">Layanan <span class="text-red">Kami</span></h2>
<div class="section-line"></div>
<p class="muted">Paket perawatan motor untuk menjaga performa mesin tetap prima.</p>
</div>

<div class="row g-4">
@forelse($layanan as $item)
    <div class="col-md-6 col-xl-3">
        <div class="service-card">
            <div class="service-icon mb-3">
                <span class="material-symbols-outlined">build</span>
            </div>
            <h5 class="fw-bold">{{ $item->nama_layanan }}</h5>
            <p class="small muted">
                {{ $item->deskripsi ?: 'Informasi layanan tersedia di bengkel kami.' }}
            </p>
            <div class="price-box my-3">
                <small>Estimasi Harga</small>
                <div class="price">
                    Rp {{ number_format($item->harga_min, 0, ',', '.') }}
                    @if((int) $item->harga_min !== (int) $item->harga_max)
                        - Rp {{ number_format($item->harga_max, 0, ',', '.') }}
                    @endif
                </div>
                <small class="muted">Harga dapat berubah sesuai kondisi kendaraan.</small>
            </div>
            <a
                href="https://wa.me/{{ $nomorWa }}?text={{ urlencode('Halo, saya ingin bertanya tentang layanan ' . $item->nama_layanan) }}"
                target="_blank"
                rel="noopener"
                class="btn btn-red w-100"
            >
                Tanya Layanan
            </a>
        </div>
    </div>
@empty
    <div class="col-12 text-center">
        <div class="service-card">
            <p class="muted mb-0">Belum ada layanan yang tersedia.</p>
        </div>
    </div>
@endforelse
</div>
</div>
</section>

{{-- GALERI --}}
<section class="section-space bg-white" id="gallery">
<div class="container">

    <div class="d-flex justify-content-between align-items-end flex-wrap mb-4">
        <div>
            <h2 class="section-title">Galeri <span class="text-red">Bengkel</span></h2>
            <p class="muted">Dokumentasi aktivitas bengkel.</p>
        </div>
        <span class="badge text-bg-danger p-3">
            {{ $galeri->count() }} FOTO GALERI
        </span>
    </div>

    <div class="row g-4">
        @forelse($galeri as $foto)
            <div class="col-sm-6 col-lg-3">
                <div class="gallery-card">
                    <div class="gallery-img"
                         style="background-image: url('{{ asset('storage/' . $foto->foto) }}')"
                         role="img"
                         aria-label="{{ $foto->judul }}">
                    </div>

                    <div class="p-3">
                        <h6 class="fw-bold mb-1">{{ $foto->judul }}</h6>
                        @if($foto->deskripsi)
                            <p class="small muted mb-0">{{ $foto->deskripsi }}</p>
                        @endif
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="gallery-card text-center p-5">
                    <span class="material-symbols-outlined text-red" style="font-size:48px;">
                        photo_library
                    </span>
                    <h5 class="fw-bold mt-3">Galeri belum tersedia</h5>
                    <p class="muted mb-0">
                        Foto kegiatan bengkel akan ditampilkan di sini.
                    </p>
                </div>
            </div>
        @endforelse
    </div>

</div>
</section>

{{-- KONTAK --}}
<section class="section-space" id="contact">
<div class="container">

<div class="text-center mb-5">
<h2 class="section-title">Layanan <span class="text-red">Profesional</span></h2>
<div class="section-line"></div>
<p class="muted">Kunjungi workshop kami atau hubungi teknisi untuk konsultasi.</p>
</div>

<div class="row g-4">

<div class="col-md-4">
<div class="info-card text-center p-4">
<div class="contact-icon">
<span class="material-symbols-outlined">location_on</span>
</div>
<h5 class="fw-bold">Lokasi Kami</h5>
<p class="muted mb-0">{{ $alamat }}</p>
</div>
</div>

<div class="col-md-4">
<div class="info-card text-center p-4">
<div class="contact-icon">
<span class="material-symbols-outlined">schedule</span>
</div>
<h5 class="fw-bold">Jam Operasional</h5>
<p class="muted mb-0">
Senin - Kamis: 09:30 - 20:00<br>
Jumat: 13:00 - 20:00<br>
Sabtu - Minggu: 08:00 - Selesai
</p>
</div>
</div>

<div class="col-md-4">
<div class="info-card text-center p-4">
<div class="contact-icon">
<span class="material-symbols-outlined">call</span>
</div>
<h5 class="fw-bold">Kontak Langsung</h5>
<p class="muted">{{ $whatsapp }}</p>

<a class="btn btn-red px-4"
   href="https://wa.me/{{ $nomorWa }}"
   target="_blank" rel="noopener">
   Hubungi Sekarang
</a>

</div>
</div>

</div>

<div class="mt-5">
    <div class="ratio ratio-21x9 rounded overflow-hidden shadow-sm">
        <iframe
            src="https://www.google.com/maps?q=-6.1410083,106.512897&z=17&output=embed"
            loading="lazy"
            allowfullscreen
            referrerpolicy="no-referrer-when-downgrade"
            title="Peta Lokasi Bengkel {{ $namaBengkel }}">
        </iframe>
    </div>

    <div class="text-center mt-4">
        <a
            href="https://www.google.com/maps/dir/?api=1&destination=-6.1410083%2C106.512897"
            target="_blank"
            rel="noopener noreferrer"
            class="btn btn-red px-4 py-3">
            <span class="material-symbols-outlined align-middle me-1">directions</span>
            Petunjuk Arah ke Bengkel
        </a>
    </div>
</div>

</div>
</section>

</main>

{{-- FOOTER --}}
<footer class="py-5">
<div class="container">
<div class="row g-4">

<div class="col-md-4">
<h4 class="fw-bold">{{ $namaBengkel }}</h4>
<p class="small muted">
Workshop profesional untuk perawatan motor harian hingga motor performa tinggi.
</p>
</div>

<div class="col-md-3">
<h6 class="fw-bold">NAVIGASI</h6>
<div class="d-grid gap-2 small">
<a href="#home">Beranda</a>
<a href="#about">Tentang Kami</a>
<a href="#services">Layanan</a>
<a href="#gallery">Galeri</a>
<a href="#contact">Kontak</a>
</div>
</div>

<div class="col-md-2">
<h6 class="fw-bold">TAUTAN</h6>
<div class="d-grid gap-2 small">
<a href="https://wa.me/{{ $nomorWa }}" target="_blank" rel="noopener">WhatsApp</a>
<a href="https://maps.google.com">Google Maps</a>
</div>
</div>

<div class="col-md-3">
<h6 class="fw-bold">KONTAK INFO</h6>
<p class="small muted">
{{ $whatsapp }}<br>
{{ $email }}<br>
{{ $alamat }}
</p>
</div>

</div>

<hr>

<p class="text-center small muted mb-0">
© {{ date('Y') }} {{ $namaBengkel }}. All Rights Reserved.
</p>

</div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
