<!DOCTYPE html><html class="" lang="id" style=""><head><meta charset="utf-8"><meta content="width=device-width, initial-scale=1.0" name="viewport"><link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800&amp;family=Inter:wght@400;500&amp;family=JetBrains+Mono:wght@600&amp;display=swap" rel="stylesheet"><link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=block" rel="stylesheet"><script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script><script id="tailwind-config">
  tailwind.config = {
    darkMode: "class",
    theme: {
      extend: {
        "colors": {
                "outline-variant": "#e5bdbe",
                "surface": "#fff8f7",
                "on-tertiary-container": "#eefff7",
                "slate-text": "#0f172a",
                "inverse-surface": "#3f2b2c",
                "primary-container": "#e11d48",
                "on-primary-fixed": "#40000c",
                "on-tertiary": "#ffffff",
                "inverse-on-surface": "#ffedec",
                "primary-fixed-dim": "#ffb3b6",
                "secondary-fixed": "#dae2fd",
                "error": "#ba1a1a",
                "on-secondary": "#ffffff",
                "on-error": "#ffffff",
                "on-surface": "#281718",
                "on-surface-variant": "#5c3f40",
                "outline": "#906f70",
                "tertiary-fixed": "#90f5d9",
                "surface-variant": "#fbdbdb",
                "racing-red": "#e11d48",
                "tertiary-container": "#00836c",
                "surface-container-high": "#ffe1e1",
                "tertiary-fixed-dim": "#74d8bd",
                "surface-container-lowest": "#ffffff",
                "primary-fixed": "#ffdada",
                "surface-dim": "#f2d3d3",
                "on-secondary-fixed-variant": "#3f465c",
                "on-secondary-fixed": "#131b2e",
                "secondary-fixed-dim": "#bec6e0",
                "inverse-primary": "#ffb3b6",
                "secondary-container": "#dae2fd",
                "error-container": "#ffdad6",
                "surface-subtle": "#f8fafc",
                "on-error-container": "#93000a",
                "surface-container": "#ffe9e9",
                "on-secondary-container": "#5c647a",
                "on-background": "#281718",
                "primary": "#b80035",
                "surface-base": "#ffffff",
                "surface-bright": "#fff8f7",
                "surface-tint": "#be0037",
                "tertiary": "#006855",
                "surface-container-highest": "#fbdbdb",
                "surface-container-low": "#fff0f0",
                "on-primary-fixed-variant": "#920028",
                "background": "#fff8f7",
                "on-tertiary-fixed-variant": "#005142",
                "on-primary": "#ffffff",
                "on-tertiary-fixed": "#002019",
                "silver-industrial": "#94a3b8",
                "secondary": "#565e74",
                "on-primary-container": "#fffaf9"
        },
        "borderRadius": {
                "DEFAULT": "0.25rem",
                "lg": "0.5rem",
                "xl": "0.75rem",
                "full": "9999px"
        },
        "spacing": {
                "base": "8px",
                "gutter": "24px",
                "margin-mobile": "20px",
                "margin-desktop": "80px",
                "section-gap": "120px"
        },
        "fontFamily": {
                "display-lg-mobile": [
                        "Montserrat"
                ],
                "body-lg": [
                        "Inter"
                ],
                "headline-lg": [
                        "Montserrat"
                ],
                "display-lg": [
                        "Montserrat"
                ],
                "body-md": [
                        "Inter"
                ],
                "headline-md": [
                        "Montserrat"
                ],
                "label-caps": [
                        "JetBrains Mono"
                ]
        },
        "fontSize": {
                "display-lg-mobile": [
                        "40px",
                        {
                                "lineHeight": "1.2",
                                "letterSpacing": "-0.01em",
                                "fontWeight": "800"
                        }
                ],
                "body-lg": [
                        "18px",
                        {
                                "lineHeight": "1.6",
                                "fontWeight": "400"
                        }
                ],
                "headline-lg": [
                        "32px",
                        {
                                "lineHeight": "1.2",
                                "fontWeight": "700"
                        }
                ],
                "display-lg": [
                        "64px",
                        {
                                "lineHeight": "1.1",
                                "letterSpacing": "-0.02em",
                                "fontWeight": "800"
                        }
                ],
                "body-md": [
                        "16px",
                        {
                                "lineHeight": "1.6",
                                "fontWeight": "400"
                        }
                ],
                "headline-md": [
                        "24px",
                        {
                                "lineHeight": "1.3",
                                "fontWeight": "700"
                        }
                ],
                "label-caps": [
                        "12px",
                        {
                                "lineHeight": "1.0",
                                "letterSpacing": "0.1em",
                                "fontWeight": "600"
                        }
                ]
        }
},
    },
  }
</script><meta charset="utf-8"></head><body class="bg-background text-on-surface font-body-md selection:bg-primary-container selection:text-white">
<!-- TopNavBar -->
<nav class="fixed top-0 w-full z-50 backdrop-blur-md border-b border-outline-variant/30 h-20 flex justify-between items-center px-margin-mobile md:px-margin-desktop transition-all duration-300 ease-in-out bg-background/90 shadow-sm">
<div class="flex items-center gap-4">

</div>
<!-- Desktop Nav -->
<div class="hidden md:flex items-center gap-8">
<a class="font-display-lg text-body-md uppercase tracking-wider transition-all text-primary border-b-2 border-primary pb-1" href="#home">Beranda</a>
<a class="font-display-lg text-body-md uppercase tracking-wider text-on-surface/70 hover:text-on-surface transition-colors" href="#about">Tentang Kami</a>
<a class="font-display-lg text-body-md uppercase tracking-wider text-on-surface/70 hover:text-on-surface transition-colors" href="#services">Layanan</a>
<a class="font-display-lg text-body-md uppercase tracking-wider text-on-surface/70 hover:text-on-surface transition-colors" href="#gallery">Galeri</a>
<a class="font-display-lg text-body-md uppercase tracking-wider text-on-surface/70 hover:text-on-surface transition-colors" href="#contact">Kontak</a>
<a class="font-display-lg text-body-md uppercase tracking-wider text-on-surface/70 hover:text-on-surface transition-colors flex items-center gap-2" href="{{ route('admin.login') }}"><span class="material-symbols-outlined text-sm">lock</span>Login</a>
<div class="hidden md:block">
<a class="bg-primary-container text-white px-6 py-3 font-display-lg text-label-caps uppercase tracking-widest hover:bg-red-700 transition-all shadow-md text-on-surface/70" href="https://wa.me/6281290964000">Hubungi WA</a>
</div>
<!-- Mobile Menu Button -->
<button class="md:hidden text-on-surface" onclick="document.getElementById('mobile-menu').classList.toggle('hidden')">
<span class="material-symbols-outlined text-3xl">menu</span>
</button>
</nav>
<!-- Mobile Menu Overlay -->
<div class="hidden fixed inset-0 z-[60] bg-background flex flex-col items-center justify-center gap-8 p-8" id="mobile-menu">
<button class="absolute top-6 right-6 text-on-surface" onclick="document.getElementById('mobile-menu').classList.add('hidden')">
<span class="material-symbols-outlined text-4xl">close</span>
</button>
<a class="font-display-lg text-headline-md uppercase text-on-surface" href="#home" onclick="document.getElementById('mobile-menu').classList.add('hidden')">Beranda</a>
<a class="font-display-lg text-headline-md uppercase text-on-surface" href="#about" onclick="document.getElementById('mobile-menu').classList.add('hidden')">Tentang Kami</a>
<a class="font-display-lg text-headline-md uppercase text-on-surface" href="#services" onclick="document.getElementById('mobile-menu').classList.add('hidden')">Layanan</a>
<a class="font-display-lg text-headline-md uppercase text-on-surface" href="#gallery" onclick="document.getElementById('mobile-menu').classList.add('hidden')">Galeri</a>
<a class="font-display-lg text-headline-md uppercase text-on-surface" href="#contact" onclick="document.getElementById('mobile-menu').classList.add('hidden')">Kontak</a>
</div>
<main>
<!-- Section 1: Hero -->
<section class="relative min-h-screen flex items-center justify-center overflow-hidden" id="home">
<div class="absolute inset-0 z-0">
<div class="absolute inset-0 bg-gradient-to-r from-background via-background/80 to-transparent z-10"></div>
<div class="w-full h-full grayscale opacity-30" data-alt="A cinematic, high-contrast shot of a professional automotive workshop interior at night. Gleaming motorcycles are lined up on lifts under sharp LED spotlights. The environment is clean and organized with silver tool chests and red accents throughout. Deep shadows and vibrant red highlights create a premium performance atmosphere." style="background-image: url(&quot;https://lh3.googleusercontent.com/aida-public/AB6AXuCVF1vikHnDU3lXqEO2bU7O3CNZJ7xXoWYEln733DQsdrr4wTOi-DTI44yTGA7JI6f4h0h7c9Qkxdlhfsj6P5JaBhqtFmjCR0-cPIAY5HPAO2jjXLJwQULRo6te9oLn5iZgjNBiTglD5Q-MuQeFzH3QnoCaN9DN8686c6yNm1u6raYnOI7YYKYg7rvubpwflRWYlfjAWIzN1GDd_Bin8bFXAl5uy9MHpkE9w3TLGPIn9c3QOsjyV7qKnxqtM6Vps4pDXD2Kb9IFtG6AXQ&quot;);"></div>
</div>
<div class="relative z-20 w-full px-margin-mobile md:px-margin-desktop max-w-7xl mx-auto mt-20">
<div class="max-w-2xl">
<span class="inline-block bg-racing-red px-3 py-1 text-white font-label-caps uppercase mb-6 shadow-sm">Expert Mechanical Care</span>
<h1 class="font-display-lg text-display-lg-mobile md:text-display-lg text-on-surface mb-6 uppercase leading-none">
                        Solusi Servis <span class="text-racing-red">Motor</span> Terpercaya
                    </h1>
<p class="font-body-lg text-on-surface-variant mb-10 max-w-lg">
                        Memberikan perawatan terbaik untuk kendaraan roda dua Anda dengan teknisi berpengalaman dan suku cadang orisinal demi kenyamanan berkendara.
                    </p>
<div class="flex flex-col sm:flex-row gap-4">
<a class="bg-racing-red text-white px-10 py-5 font-display-lg text-body-md uppercase font-bold text-center transition-all hover:bg-red-700 shadow-md" href="#contact">Hubungi Kami</a>
<a class="border border-outline text-on-surface px-10 py-5 font-display-lg text-body-md uppercase font-bold text-center transition-all hover:bg-surface-container-high hover:text-on-surface" href="#services">Lihat Layanan</a>
</div>
</div>
</div>
<!-- Scroll Indicator -->
<div class="absolute bottom-10 left-1/2 -translate-x-1/2 animate-bounce">
<span class="material-symbols-outlined text-on-surface-variant text-3xl" data-original-icon="expand_more">expand_more</span>
</div>
</section>
<!-- Section 2: About Us -->
<section class="py-section-gap bg-surface-container-lowest" id="about">
<div class="px-margin-mobile md:px-margin-desktop max-w-7xl mx-auto grid grid-cols-1 lg:grid-cols-2 gap-gutter items-center">
<div class="relative group">
<div class="absolute -top-4 -left-4 w-24 h-24 border-t-4 border-l-4 border-racing-red"></div>
<div class="absolute -bottom-4 -right-4 w-24 h-24 border-b-4 border-r-4 border-racing-red"></div>
<div class="aspect-[4/5] overflow-hidden grayscale group-hover:grayscale-0 transition-all duration-700 shadow-lg">
<div class="w-full h-full bg-cover bg-center" data-alt="A focused close-up of a skilled mechanic's grease-stained hands working on a complex motorcycle engine block. Soft industrial lighting highlights the metallic textures of the tools and the engine. The background is a blurred workshop setting with a dark, professional color grade and subtle red lighting." style="background-image: url(&quot;https://lh3.googleusercontent.com/aida-public/AB6AXuCy30nxYXml6UF-fPnAHaThx4XaTe60muoPS_p_r2p28ZdLSrQrt7iIHByvc0C4_L_6vAqONRYP5fVFEqDSi2HMRAnrvbifeOJgLJa5hY7WEubhbPk_WasXlwJLtK5DLRiace6K0Z1p9_qKDEjZxyZ1q2ta5wIw1ZcVbj49GFcpWTuRD2jmM428_0oSzQ5Pyyg7_hlCpDERXYpIxhKAyYb0FYIGgUVMHRmj14kSbhlerGDpzwIhjjXOv8mzlXfj41XN9nk5_18MOkAkUg&quot;);"></div>
</div>
</div>
<div class="lg:pl-12">
<h2 class="font-display-lg text-headline-lg text-on-surface uppercase mb-4">Tentang <span class="text-racing-red">Zaki Jaya</span></h2>
<div class="w-20 h-1 bg-racing-red mb-8"></div>
<p class="font-body-lg text-on-surface-variant mb-6"></p><div class="">Sejarah Bengkel</div><div><br></div><div class="">Bengkel ini didirikan pada tahun 2007 oleh Muhammad Ismail. Awalnya berlokasi di Cadas, Sepatan, kemudian pindah ke Gedong Kosong, Tangerang pada tahun 2012, dan sejak 2019 beroperasi di Kampung Larangan, Rajeg, Kabupaten Tangerang.</div><div><br></div><div class="">Muhammad Ismail merupakan lulusan STM HKTI Purwareja Klampok tahun 2000. Setelah lulus, beliau magang di sebuah bengkel motor di kawasan Kuta, Bali selama dua tahun. Sepulangnya pada tahun 2002, beliau melanjutkan pendidikan di Pondok Pesantren Kunci Cahaya sambil bekerja, hingga akhirnya mendirikan bengkel sendiri pada tahun 2007.</div><p class=""></p>
<div class="grid grid-cols-1 md:grid-cols-2 gap-8">
<div>
<h4 class="font-display-lg text-body-md text-on-surface uppercase mb-2 flex items-center gap-2">
<span class="material-symbols-outlined text-racing-red">visibility</span> Visi
                            </h4>
<p class="text-sm text-on-surface-variant">Menjadi mitra terpercaya bagi pengendara motor di seluruh wilayah dengan standar kualitas bengkel resmi.</p>
</div>
<div>
<h4 class="font-display-lg text-body-md text-on-surface uppercase mb-2 flex items-center gap-2">
<span class="material-symbols-outlined text-racing-red" data-original-icon="rocket_launch">rocket_launch</span> Misi
                            </h4>
<p class="text-sm text-on-surface-variant">Memberikan solusi teknis yang tepat sasaran, transparan dalam biaya, dan cepat dalam pelayanan.</p>
</div>
</div>
</div>
</div>
</section>
<!-- Section 3: Services -->
<section class="py-section-gap bg-background" id="services">
<div class="px-margin-mobile md:px-margin-desktop max-w-7xl mx-auto">
<div class="text-center mb-16">
<h2 class="font-display-lg text-headline-lg text-on-surface uppercase mb-4">Layanan <span class="text-racing-red">Kami</span></h2>
<p class="font-body-md text-on-surface-variant max-w-xl mx-auto">Kami menawarkan berbagai paket perawatan motor yang dirancang khusus untuk menjaga performa mesin tetap prima.</p>
</div>
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-gutter"><div class="bg-surface border border-outline-variant/30 p-6 rounded-2xl flex flex-col justify-between transition-all duration-300 hover:border-racing-red group shadow-sm hover:shadow-md"><div class="space-y-4"><div class="flex items-center justify-between"><div class="w-14 h-14 bg-surface-container-high flex items-center justify-center group-hover:bg-racing-red transition-all rounded-xl"><span class="material-symbols-outlined text-3xl text-racing-red group-hover:text-white" style="font-variation-settings: &quot;FILL&quot; 1;">oil_barrel</span></div></div><div><h3 class="font-display-lg text-headline-md text-on-surface uppercase mb-1">Transmisi &amp; Oli</h3><p class="text-on-surface-variant text-xs">Perawatan sistem transmisi &amp; pelumasan mesin kendaraan</p></div><div class="bg-surface-container-low p-3 rounded-xl border border-outline-variant/30"><div class="text-xs text-on-surface-variant font-medium">Estimasi Harga</div><div class="text-lg font-bold text-racing-red">Rp 45.000 - Rp 150.000</div><div class="text-[11px] text-on-surface-variant">Tergantung merk &amp; tipe oli</div></div><ul class="text-xs text-on-surface-variant space-y-1.5 pt-1"><li class="flex items-start gap-2"><span class="material-symbols-outlined text-racing-red text-sm flex-shrink-0">check_circle</span> Oli mesin matic/manual orisinal</li><li class="flex items-start gap-2"><span class="material-symbols-outlined text-racing-red text-sm flex-shrink-0">check_circle</span> Kuras oli gardan berkala</li><li class="flex items-start gap-2"><span class="material-symbols-outlined text-racing-red text-sm flex-shrink-0">check_circle</span> Pembersihan transmisi mesin</li></ul></div><div class="mt-6 pt-4 border-t border-outline-variant/30 flex items-center justify-between text-xs text-on-surface-variant"></div></div><div class="bg-surface border border-outline-variant/30 p-6 rounded-2xl flex flex-col justify-between transition-all duration-300 hover:border-racing-red group shadow-sm hover:shadow-md relative overflow-hidden"><div class="space-y-4"><div class="flex items-center justify-between"><div class="w-14 h-14 bg-surface-container-high flex items-center justify-center group-hover:bg-racing-red transition-all rounded-xl"><span class="material-symbols-outlined text-3xl text-racing-red group-hover:text-white" style="font-variation-settings: &quot;FILL&quot; 1;">settings</span></div></div><div><h3 class="font-display-lg text-headline-md text-on-surface uppercase mb-1">service &amp; Mesin</h3><p class="text-on-surface-variant text-xs">service ringan (tune up)</p><div class="">service berat (over haule)</div><p></p></div><div class="bg-surface-container-low p-3 rounded-xl border border-outline-variant/30"><div class="text-xs text-on-surface-variant font-medium">Estimasi Harga</div><div class="text-lg font-bold text-racing-red">Rp 45.000 - Rp 500.000</div><div class="text-[11px] text-on-surface-variant">Tune up ringan s/d overhaul mesin</div></div><ul class="text-xs text-on-surface-variant space-y-1.5 pt-1"><li class="flex items-start gap-2"><span class="material-symbols-outlined text-racing-red text-sm flex-shrink-0">check_circle</span> Service CVT, Inject, Karbu, Kopling, Troothel body&nbsp;&nbsp;</li><li class="flex items-start gap-2"><span class="material-symbols-outlined text-racing-red text-sm flex-shrink-0">check_circle</span> penyetelan klep, dan langsam</li><li class="flex items-start gap-2"><span class="material-symbols-outlined text-racing-red text-sm flex-shrink-0">check_circle</span> Turun mesin tegak &amp; rebah&nbsp;</li></ul></div><div class="mt-6 pt-4 border-t border-outline-variant/30 flex items-center justify-between text-xs text-on-surface-variant"></div></div><div class="bg-surface border border-outline-variant/30 p-6 rounded-2xl flex flex-col justify-between transition-all duration-300 hover:border-racing-red group shadow-sm hover:shadow-md"><div class="space-y-4"><div class="flex items-center justify-between"><div class="w-14 h-14 bg-surface-container-high flex items-center justify-center group-hover:bg-racing-red transition-all rounded-xl"><span class="material-symbols-outlined text-3xl text-racing-red group-hover:text-white" style="font-variation-settings: &quot;FILL&quot; 1;">bolt</span></div></div><div><h3 class="font-display-lg text-headline-md text-on-surface uppercase mb-1">Kelistrikan &amp; Lampu</h3><p class="text-on-surface-variant text-xs">Diagnosis &amp; instalasi kelistrikan menyeluruh</p></div><div class="bg-surface-container-low p-3 rounded-xl border border-outline-variant/30"><div class="text-xs text-on-surface-variant font-medium">Estimasi Harga</div><div class="text-lg font-bold text-racing-red">Rp 20.000 - Rp 300.000</div><div class="text-[11px] text-on-surface-variant">Pengecekan accu, kabel bodi &amp; lampu</div></div><ul class="text-xs text-on-surface-variant space-y-1.5 pt-1"><li class="flex items-start gap-2"><span class="material-symbols-outlined text-racing-red text-sm flex-shrink-0">check_circle</span> Cek tegangan accu &amp; sistem spul</li><li class="flex items-start gap-2"><span class="material-symbols-outlined text-racing-red text-sm flex-shrink-0">check_circle</span> Lampu LED utama, rem &amp; sen</li><li class="flex items-start gap-2"><span class="material-symbols-outlined text-racing-red text-sm flex-shrink-0">check_circle</span> Starter elektrik &amp; klakson</li></ul></div><div class="mt-6 pt-4 border-t border-outline-variant/30 flex items-center justify-between text-xs text-on-surface-variant"></div></div><div class="bg-surface border border-outline-variant/30 p-6 rounded-2xl flex flex-col justify-between transition-all duration-300 hover:border-racing-red group shadow-sm hover:shadow-md"><div class="space-y-4"><div class="flex items-center justify-between"><div class="w-14 h-14 bg-surface-container-high flex items-center justify-center group-hover:bg-racing-red transition-all rounded-xl"><span class="material-symbols-outlined text-3xl text-racing-red group-hover:text-white" style="font-variation-settings: &quot;FILL&quot; 1;">tire_repair</span></div></div><div><h3 class="font-display-lg text-headline-md text-on-surface uppercase mb-1">Kaki-Kaki &amp; Body</h3><p class="text-on-surface-variant text-xs">Kenyamanan kemudi &amp; stabilitas suspensi</p></div><div class="bg-surface-container-low p-3 rounded-xl border border-outline-variant/30"><div class="text-xs text-on-surface-variant font-medium">Estimasi Harga</div><div class="text-lg font-bold text-racing-red">Rp 40.000 - Rp 500.000</div><div class="text-[11px] text-on-surface-variant">Ganti ban, bearing, kampas &amp; shock</div></div><ul class="text-xs text-on-surface-variant space-y-1.5 pt-1"><li class="flex items-start gap-2"><span class="material-symbols-outlined text-racing-red text-sm flex-shrink-0">check_circle</span> Pasang ban tubeless mesin press</li><li class="flex items-start gap-2"><span class="material-symbols-outlined text-racing-red text-sm flex-shrink-0">check_circle</span> Penggantian bearing laher roda</li><li class="flex items-start gap-2"><span class="material-symbols-outlined text-racing-red text-sm flex-shrink-0">check_circle</span> Servis shockbreaker &amp; kampas rem</li></ul></div><div class="mt-6 pt-4 border-t border-outline-variant/30 flex items-center justify-between text-xs text-on-surface-variant"></div></div></div>
</div>
</section>
<!-- Section 4: Gallery -->
<section class="py-section-gap bg-surface-container-lowest" id="gallery">
<div class="px-margin-mobile md:px-margin-desktop max-w-7xl mx-auto">
<div class="flex flex-col md:flex-row md:items-end justify-between mb-12 gap-6">
<div>
<h2 class="font-display-lg text-headline-lg text-on-surface uppercase mb-2">GALERI&nbsp;<span class="text-racing-red">Bengkel</span></h2>
</div>
<div class="flex gap-4">
<span class="font-label-caps text-racing-red bg-surface-container-high px-4 py-2 rounded-full">50+ MOTOR SERVICED WEEKLY</span>
</div>
</div>
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6"><div class="bg-surface border border-outline-variant/30 rounded-2xl overflow-hidden shadow-sm hover:shadow-md transition-all duration-300 group flex flex-col"><div class="relative aspect-[4/3] overflow-hidden"><div class="w-full h-full bg-cover bg-center transition-transform duration-700 group-hover:scale-110" style="background-image: url(&quot;https://lh3.googleusercontent.com/aida-public/AB6AXuBNrKbKHkinYa24K3g1ooMR6ifRpnfycs2Z9Plw8hm1c8S08Blueh45HCEX_tyDj576xbMtrJHtrchR418hj0D042qlmL6l0ucsr_3EH9sx0butQwGlD3LA48Twq8FurLKFHxrYhfOBI7mN-L1IFEJpmdzIdusWFbSzsAkJClUG2wlh4bzWGj05zy4aUWpSBf4jFfc5OWHl25WKTpSLu53dXAz4Z_OSVp7ywRLthjWclb6tNptlPvJOeMnEJjXK7gYNCdAYLOhuNeAhsA&quot;);"></div><div class="absolute inset-0 bg-racing-red/80 opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-center justify-center"><span class="material-symbols-outlined text-white text-3xl">zoom_in</span></div></div><div class="p-4 flex-1 flex flex-col justify-between"></div></div><div class="bg-surface border border-outline-variant/30 rounded-2xl overflow-hidden shadow-sm hover:shadow-md transition-all duration-300 group flex flex-col"><div class="relative aspect-[4/3] overflow-hidden"><div class="w-full h-full bg-cover bg-center transition-transform duration-700 group-hover:scale-110" style="background-image: url(&quot;https://lh3.googleusercontent.com/aida-public/AB6AXuBQ1-h8-FKqziN71XbME0_Rsa3b291f78Zm0qzz_lPfGKnVzAc_XIcza7SO4kTr9Z7-Lw_hiXFOWW6FfTGS_OStdZgU5r6c9UYDiBdEHmrPfQrqk-TsW7QCWd8CSzNph5QIhKCSbrq-Wl51tVPDLJpLLqgal0fc865m88lRdcpkD1d4vPvuEHtgvtWqieBbWwm62r2rbduz91XunXBfUslGdpKa7wYb2Kn244OTltFCgmwjz3NiHfoByeB7c2NDMvPO-VqSi2N0mbhYOA&quot;);"></div><div class="absolute inset-0 bg-racing-red/80 opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-center justify-center"><span class="material-symbols-outlined text-white text-3xl">zoom_in</span></div></div><div class="p-4 flex-1 flex flex-col justify-between"></div></div><div class="bg-surface border border-outline-variant/30 rounded-2xl overflow-hidden shadow-sm hover:shadow-md transition-all duration-300 group flex flex-col"><div class="relative aspect-[4/3] overflow-hidden"><div class="w-full h-full bg-cover bg-center transition-transform duration-700 group-hover:scale-110" style="background-image: url(&quot;https://lh3.googleusercontent.com/aida-public/AB6AXuC5xCluBWDCwesNdJlagcYJxDscGgaxk7KCqnjrCeYLnvBOnUoXFZJ40gsNtAWJtXo_wIqG0sRU9l5x4r8Kg_QuZ4_ejQfra-rYd1T1a4UGu3ClZpXDOlLUM4pMsCdswxeNYukymvTnUbAHxDcydDhT2WxeHMP6vuHYXkmFzoXRtyT1F4zRVid0ZxFYrBSj0y1hFY5Zk240pHKbPyM-csRUhQ8O1LYvnalLvgSkHoalJrpUxwjn-3yj6s9YhxLohuWBVN_ro9GedIcvpQ&quot;);"></div><div class="absolute inset-0 bg-racing-red/80 opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-center justify-center"><span class="material-symbols-outlined text-white text-3xl">zoom_in</span></div></div><div class="p-4 flex-1 flex flex-col justify-between"></div></div><div class="bg-surface border border-outline-variant/30 rounded-2xl overflow-hidden shadow-sm hover:shadow-md transition-all duration-300 group flex flex-col"><div class="relative aspect-[4/3] overflow-hidden"><div class="w-full h-full bg-cover bg-center transition-transform duration-700 group-hover:scale-110" style="background-image: url(&quot;https://lh3.googleusercontent.com/aida-public/AB6AXuAa9Gf4AVHZueWjxTH2YR-Ctx-Bv5K3BjrQGC0DgovQbZnrKxCn_uoiRNPpSfVQC1dIU6R5LV26D5-F0v40Do3gNKhp3ZHidMrWowvUfrYUBD7rSHxmFxg53oXeNyykbAlzcFo8ApAULjScAYlRyg7bG6cpZFmO_74f1FyEnmtLvhzmgBEYuQ0MPvp17gLod-gNfs8QOMK2vvjWmeS8S-i4cqgsoO4IZg69wJGn-UryQQ09OZVSlq63UcR3Zl90E18gKs4Xd1vp-YZORQ&quot;);"></div><div class="absolute inset-0 bg-racing-red/80 opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-center justify-center"><span class="material-symbols-outlined text-white text-3xl">zoom_in</span></div></div></div></div>
</div>
</section>
<!-- Section 5: Contact -->
<section class="py-section-gap bg-background" id="contact">
<div class="px-margin-mobile md:px-margin-desktop max-w-7xl mx-auto">
<div class="max-w-4xl mx-auto space-y-12"><div class="text-center"><h2 class="font-display-lg text-headline-lg text-on-surface uppercase mb-4">Layanan <span class="text-racing-red">Profesional</span></h2><div class="w-20 h-1 bg-racing-red mx-auto mb-4"></div><p class="font-body-md text-on-surface-variant max-w-xl mx-auto">Kunjungi workshop kami atau hubungi langsung teknisi kami untuk konsultasi dan penanganan motor Anda.</p></div><div class="grid grid-cols-1 md:grid-cols-3 gap-6"><div class="flex flex-col items-center text-center p-6 bg-surface rounded-lg shadow-sm border border-outline-variant/30"><div class="bg-surface-container-high p-4 rounded-full mb-4"><span class="material-symbols-outlined text-racing-red text-3xl">location_on</span></div><h5 class="font-display-lg text-body-md text-on-surface uppercase font-semibold mb-2">Lokasi Kami</h5><p class="text-on-surface-variant text-sm">Ruko grand simpati No.8, Sukatani, Kec. Rajeg, Kabupaten Tangerang, Banten 15560</p></div><div class="flex flex-col items-center text-center p-6 bg-surface rounded-lg shadow-sm border border-outline-variant/30"><div class="bg-surface-container-high p-4 rounded-full mb-4"><span class="material-symbols-outlined text-racing-red text-3xl">schedule</span></div><h5 class="font-display-lg text-body-md text-on-surface uppercase font-semibold mb-2">Jam Operasional</h5><p class="text-on-surface-variant text-sm">Senin - Kamis: 09:30 - 20:00<br>Jumat: 13:00 - 20:00<br>Sabtu - Minggu: 08:00 - Selesai</p></div><div class="flex flex-col items-center text-center p-6 bg-surface rounded-lg shadow-sm border border-outline-variant/30"><div class="bg-surface-container-high p-4 rounded-full mb-4"><span class="material-symbols-outlined text-racing-red text-3xl">call</span></div><h5 class="font-display-lg text-body-md text-on-surface uppercase font-semibold mb-2">Kontak Langsung</h5><p class="text-on-surface-variant text-sm mb-4">+62 812-9096-4000</p><a class="bg-racing-red text-white px-6 py-2 font-display-lg text-label-caps uppercase rounded-md hover:bg-red-700 transition-all shadow-md" href="https://wa.me/6281290964000">Hubungi Sekarang</a></div></div><div class="w-full h-64 bg-surface-container-high grayscale overflow-hidden border border-outline-variant/30 relative rounded-lg shadow-sm"><div class="w-full h-full bg-cover bg-center" style="background-image: url(&quot;https://lh3.googleusercontent.com/aida-public/AB6AXuA7Fl_P09dvZlASqKk0JxVM37prE43tnucI_UwyUraNJ3AuakaQD4gseIzOixl1qC-Xdj_oUMkLpnU08MDm8zIyC-PlouVraAFgG0fqKHwxtNwW-XS-71PMKtLoPVQxJnQXkMEOQPCbqXjUUNfVVSG1jIeoHt_jOLD1Rgc8Z-GmDpqk2B10nbUcT78-5exGUOveS8kjwHkTFyLFSFm4kApBbCsMVfl1peLXX5Wjdc1lIDs-yza6VmZAAAwgqAbhz9zmpDlm8Lq0rDk&quot;);"></div><div class="absolute inset-0 flex items-center justify-center bg-white/30 backdrop-blur-sm opacity-0 hover:opacity-100 transition-opacity duration-300"><a class="bg-white text-background px-6 py-2 font-display-lg text-label-caps uppercase hover:bg-racing-red hover:text-white transition-all rounded-md shadow-md" href="https://maps.app.goo.gl/ngk2VbxhgtmvyyBX8" target="_blank">Buka Google Maps</a></div></div></div>
</div>
</section>
</main>
<!-- Footer -->
<footer class="bg-surface w-full py-section-gap border-t border-outline-variant/30">
<div class="grid grid-cols-1 md:grid-cols-4 gap-gutter px-margin-mobile md:px-margin-desktop mx-auto max-w-7xl">
<div class="md:col-span-1">
<div class="flex items-center gap-4 mb-6">

</div>
<p class="font-body-md text-on-surface-variant mb-6 text-sm">Workshop profesional dengan standar tinggi untuk perawatan motor harian hingga motor performa tinggi.</p>
<div class="flex gap-4">
<a class="w-10 h-10 bg-surface-container-high rounded-full flex items-center justify-center hover:bg-racing-red group transition-all" href="#"><span class="material-symbols-outlined text-on-surface group-hover:text-white text-sm">facebook</span></a>
<a class="w-10 h-10 bg-surface-container-high rounded-full flex items-center justify-center hover:bg-racing-red group transition-all" href="#"><span class="material-symbols-outlined text-on-surface group-hover:text-white text-sm" data-original-icon="photo_camera">photo_camera</span></a>
</div>
</div>
<div>
<h4 class="font-display-lg text-body-md text-on-surface uppercase mb-6 font-semibold">Navigasi</h4>
<ul class="space-y-4 font-body-md text-on-surface-variant">
<li class="hover:translate-x-1 transition-transform cursor-pointer hover:text-racing-red">Beranda</li>
<li class="hover:translate-x-1 transition-transform cursor-pointer hover:text-racing-red">Tentang Kami</li>
<li class="hover:translate-x-1 transition-transform cursor-pointer hover:text-racing-red">Layanan</li>
<li class="hover:translate-x-1 transition-transform cursor-pointer hover:text-racing-red">Galeri</li>
</ul>
</div>
<div>
<h4 class="font-display-lg text-body-md text-on-surface uppercase mb-6 font-semibold">Links</h4>
<ul class="space-y-4 font-body-md text-on-surface-variant">
<li class="hover:translate-x-1 transition-transform cursor-pointer hover:text-racing-red">WhatsApp</li>
<li class="hover:translate-x-1 transition-transform cursor-pointer hover:text-racing-red">Google Maps</li>
</ul>
</div>
<div>
<h4 class="font-display-lg text-body-md text-on-surface uppercase mb-6 font-semibold">Kontak Info</h4>
<ul class="space-y-4 font-body-md text-on-surface-variant text-sm">
<li class="flex items-center gap-3"><span class="material-symbols-outlined text-racing-red text-sm">call</span> +62 812-9096-4000</li>
<li class="flex items-center gap-3"><span class="material-symbols-outlined text-racing-red text-sm">mail</span> info@zakijayamotor.com</li>
<li class="flex items-center gap-3"><span class="material-symbols-outlined text-racing-red text-sm" data-original-icon="location_on">location_on</span> Kab Tangerang, Indonesia</li>
</ul>
</div>
</div>
<div class="mt-16 pt-8 border-t border-outline-variant/30 text-center px-margin-mobile">
<p class="font-body-md text-on-surface-variant text-xs uppercase tracking-widest">© 2026 Bengkel Zaki Jaya Motor. All Rights Reserved.</p>
</div>
</footer>
<!-- Interactive Scripts -->
<script>
        // Header scroll effect
        window.addEventListener('scroll', () => {
            const nav = document.querySelector('nav');
            if (window.scrollY > 100) {
                nav.classList.add('bg-background', 'shadow-md');
                nav.classList.remove('bg-background/90', 'shadow-sm');
            } else {
                nav.classList.add('bg-background/90', 'shadow-sm');
                nav.classList.remove('bg-background', 'shadow-md');
            }
        });

        // Intersection Observer for Active Nav
        const sections = document.querySelectorAll('section');
        const navLinks = document.querySelectorAll('nav a');

        window.addEventListener('scroll', () => {
            let current = '';
            sections.forEach(section => {
                const sectionTop = section.offsetTop;
                const sectionHeight = section.clientHeight;
                if (pageYOffset >= (sectionTop - 100)) {
                    current = section.getAttribute('id');
                }
            });

            navLinks.forEach(link => {
                link.classList.remove('text-primary', 'border-b-2', 'border-primary', 'pb-1');
                link.classList.add('text-on-surface/70');
                if (link.getAttribute('href') === `#${current}`) {
                    link.classList.add('text-primary', 'border-b-2', 'border-primary', 'pb-1');
                    link.classList.remove('text-on-surface/70');
                }
            });
        });
    </script>








</body></html>