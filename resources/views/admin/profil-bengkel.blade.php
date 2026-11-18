<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta content="width=device-width, initial-scale=1.0" name="viewport">
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,0,0" rel="stylesheet">
<link href="https://fonts.googleapis.com" rel="preconnect">
<link crossorigin href="https://fonts.gstatic.com" rel="preconnect">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=JetBrains+Mono:wght@600&family=Montserrat:wght@700;800&display=swap" rel="stylesheet">
<script src="https://cdn.tailwindcss.com"></script>
<script id="tailwind-config">
tailwind.config = {
    darkMode: "class",
    theme: {
        extend: {
            colors: {
                "on-secondary":"#ffffff","primary-container":"#e11d48","surface-container-low":"#fff0f0",
                "secondary-fixed":"#dae2fd","on-tertiary-container":"#eefff7","surface-bright":"#fff8f7",
                "error-container":"#ffdad6","on-surface":"#281718","on-secondary-fixed-variant":"#3f465c",
                "primary":"#b80035","on-primary-container":"#fffaf9","surface-container":"#ffe9e9",
                "secondary-container":"#dae2fd","slate-text":"#0f172a","surface-tint":"#be0037",
                "surface":"#fff8f7","on-surface-variant":"#5c3f40","inverse-primary":"#ffb3b6",
                "surface-container-high":"#ffe1e1","surface-base":"#ffffff","tertiary-container":"#00836c",
                "surface-subtle":"#f8fafc","surface-container-highest":"#fbdbdb","error":"#ba1a1a",
                "on-tertiary":"#ffffff","outline":"#906f70","tertiary":"#006855",
                "background":"#fff8f7","secondary":"#565e74","surface-dim":"#f2d3d3",
                "on-primary":"#ffffff"
            },
            borderRadius: {
                DEFAULT:"0.25rem",lg:"0.5rem",xl:"0.75rem",full:"9999px"
            },
            fontFamily: {
                "body-md":["Inter"],"headline-md":["Montserrat"],"headline-lg":["Montserrat"],
                "label-caps":["JetBrains Mono"]
            }
        }
    }
};
</script>
<style>
@layer base {
    html, body { margin:0; padding:0; }
    body { overscroll-behavior:none; }
}
::-webkit-scrollbar { display:none; }
</style>
</head>

<body class="bg-surface font-body-md text-on-surface antialiased">

<aside class="fixed left-0 top-0 h-full w-72 bg-white shadow-[0_1px_8px_rgba(0,0,0,0.04)] z-50 flex flex-col justify-between py-6 px-4">
    <div class="flex flex-col gap-6">
        <div class="px-3 py-2 flex items-center gap-3">
            <div class="w-10 h-10 bg-primary-container text-white flex items-center justify-center">
                <span class="material-symbols-outlined text-[24px]">build_circle</span>
            </div>
            <div class="flex flex-col">
                <span class="font-headline-md text-[15px] font-bold leading-tight uppercase tracking-tight">Zaki Jaya Motor</span>
                <span class="text-[12px] text-primary uppercase tracking-widest mt-0.5">Admin CMS</span>
            </div>
        </div>

        <nav class="flex flex-col gap-1.5">
            <a class="flex items-center gap-3 px-3 py-2.5 text-on-surface-variant hover:bg-surface-container-high transition-colors" href="{{ route('admin.dashboard') }}">
                <span class="material-symbols-outlined text-[20px]">grid_view</span>
                <span>Dashboard</span>
            </a>
            <a aria-current="page" class="flex items-center gap-3 px-3 py-2.5 bg-primary text-white font-bold" href="{{ route('admin.profil-bengkel') }}">
                <span class="material-symbols-outlined text-[20px]">apartment</span>
                <span>Profil Bengkel</span>
            </a>
        </nav>
    </div>

    <div class="px-3 py-3 bg-surface-container-low flex items-center justify-between">
        <div class="flex flex-col">
            <span class="text-[11px] text-secondary">STATUS SISTEM</span>
            <span class="text-[13px] text-tertiary flex items-center gap-1.5 mt-0.5">
                <span class="w-2 h-2 rounded-full bg-tertiary inline-block"></span>
                Operasional Aktif
            </span>
        </div>
        <span class="text-[11px] text-on-surface-variant">v1.0.4</span>
    </div>
</aside>

<div class="pl-72">
    <header class="fixed top-0 left-72 right-0 h-16 bg-white/90 backdrop-blur-xl shadow-[0_1px_8px_rgba(0,0,0,0.04)] z-40 flex items-center justify-between px-8">
        <div class="flex items-center gap-2 text-on-surface-variant text-[12px]">
            <span class="text-secondary">CMS</span>
            <span>/</span>
            <span class="text-primary font-bold uppercase">Panel Bengkel</span>
        </div>

        <div class="flex items-center gap-5">
            <a class="flex items-center gap-2 px-3 py-1.5 bg-surface-container-low text-primary hover:bg-primary hover:text-white transition-colors text-[14px]" href="{{ url('/') }}" target="_blank">
                <span class="material-symbols-outlined text-[18px]">open_in_new</span>
                <span>Lihat Website Profil</span>
            </a>
            <div class="flex items-center gap-3">
                <div class="text-right hidden sm:flex flex-col">
                    <span class="text-[14px] font-bold leading-tight">Admin</span>
                    <span class="text-[11px] text-secondary">Admin Bengkel</span>
                </div>
                <div class="w-8 h-8 rounded-full bg-primary flex items-center justify-center">
                    <span class="material-symbols-outlined text-white text-[18px]">person</span>
                </div>
            </div>
        </div>
    </header>

    <main class="relative pt-16 w-full px-8 bg-surface min-h-screen">
        <div class="flex flex-col w-full">

            <form class="w-full pb-16" id="profileForm" method="POST" action="{{ route('admin.profil-bengkel.simpan') }}">
                @csrf

                <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4 py-8">
                    <div class="flex flex-col">
                        <div class="flex items-center gap-2 mb-1">
                            <span class="text-[12px] text-primary uppercase">Pengaturan Web</span>
                            <span class="text-outline-variant">•</span>
                        </div>
                        <h1 class="font-headline-md text-2xl font-bold">Profil Bengkel & Kontak</h1>
                        <p class="text-[14px] text-on-surface-variant">Kelola identitas resmi, informasi, dan kontak bengkel.</p>
                    </div>

                    <div class="flex items-center gap-3">
                        <button class="px-5 py-2.5 bg-surface-container-low text-on-surface-variant hover:bg-surface-container font-bold text-[14px] uppercase transition-colors" onclick="window.location.reload()" type="button">
                            Batal
                        </button>
                        <button class="flex items-center gap-2 px-6 py-2.5 bg-primary hover:bg-primary-container text-white font-bold text-[14px] uppercase shadow-md transition-colors" type="submit">
                            <span class="material-symbols-outlined text-[18px]">save</span>
                            <span>Simpan Perubahan</span>
                        </button>
                    </div>
                </div>

                @if(session('success'))
                <div class="w-full mb-8 bg-tertiary-container/20 p-4 flex items-center gap-3 border-l-4 border-tertiary">
                    <span class="material-symbols-outlined text-tertiary text-[24px]">check_circle</span>
                    <div>
                        <span class="font-bold text-tertiary">Berhasil Disimpan!</span>
                        <span class="text-on-surface-variant ml-2">Perubahan berhasil disimpan.</span>
                    </div>
                </div>
                @endif

                @if($errors->any())
                <div class="w-full mb-8 bg-red-100 p-4 border-l-4 border-red-600 text-red-800">
                    <strong>Periksa kembali data yang diisi:</strong>
                    <ul class="list-disc pl-5 mt-2">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
                @endif

                <div class="w-full mb-8 bg-surface-container-low p-4 flex flex-col md:flex-row md:items-center justify-between gap-4">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 bg-tertiary text-white flex items-center justify-center">
                            <span class="material-symbols-outlined text-[22px]">verified</span>
                        </div>
                        <div class="flex flex-col">
                            <span class="font-bold text-[15px]">Status Tampilan Website Publik</span>
                            <span class="text-[13px] text-on-surface-variant">Informasi akan ditampilkan di halaman website sesuai data yang disimpan.</span>
                        </div>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="w-2.5 h-2.5 rounded-full bg-tertiary"></span>
                        <span class="text-[12px] text-tertiary uppercase font-bold">Terhubung ke Database</span>
                    </div>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

                    {{-- KOLOM KIRI --}}
                    <div class="lg:col-span-7 flex flex-col gap-6">

                        <div class="bg-white shadow-sm p-6 flex flex-col gap-5">
                            <div class="flex items-center gap-2.5">
                                <span class="material-symbols-outlined text-primary text-[24px]">storefront</span>
                                <h2 class="font-headline-md text-xl font-bold">Identitas Bengkel</h2>
                            </div>

                            <div class="flex flex-col gap-4">

                                <div class="flex flex-col gap-1.5">
                                    <label class="text-[12px] font-semibold uppercase" for="nama_toko">Nama Bengkel</label>
                                    <input class="w-full bg-surface-subtle px-4 py-3 text-[14px] focus:bg-white focus:outline-none shadow-inner" id="nama_toko" name="nama_toko" type="text" value="{{ old('nama_toko', $profil->nama_bengkel ?? 'Zaki Jaya Motor') }}" required>
                                </div>

                                <div class="flex flex-col gap-1.5">
                                    <label class="text-[12px] font-semibold uppercase" for="slogan">Slogan Bengkel</label>
                                    <input class="w-full bg-surface-subtle px-4 py-3 text-[14px] focus:bg-white focus:outline-none shadow-inner" id="slogan" name="slogan" type="text" value="{{ old('slogan', $profil->slogan ?? '') }}">
                                </div>

                                <div class="flex flex-col gap-1.5">
                                    <label class="text-[12px] font-semibold uppercase" for="deskripsi">Deskripsi Singkat</label>
                                    <textarea class="w-full bg-surface-subtle p-4 text-[14px] leading-relaxed focus:bg-white focus:outline-none shadow-inner resize-none" id="deskripsi" name="deskripsi" rows="4">{{ old('deskripsi', $profil->deskripsi ?? '') }}</textarea>
                                </div>
                            </div>
                        </div>

                        <div class="bg-white shadow-sm p-6 flex flex-col gap-5">
                            <div class="flex items-center gap-2.5">
                                <span class="material-symbols-outlined text-primary text-[24px]">history</span>
                                <h2 class="font-headline-md text-xl font-bold">Sejarah Bengkel</h2>
                            </div>
                            <textarea class="w-full bg-surface-subtle p-4 text-[14px] leading-relaxed focus:bg-white focus:outline-none shadow-inner resize-y" id="sejarah" name="sejarah" rows="6" placeholder="Ceritakan sejarah berdirinya bengkel...">{{ old('sejarah', $profil->sejarah ?? '') }}</textarea>
                        </div>

                        <div class="bg-white shadow-sm p-6 flex flex-col gap-5">
                            <div class="flex items-center gap-2.5">
                                <span class="material-symbols-outlined text-primary text-[24px]">visibility</span>
                                <h2 class="font-headline-md text-xl font-bold">Visi Bengkel</h2>
                            </div>
                            <textarea class="w-full bg-surface-subtle p-4 text-[14px] leading-relaxed focus:bg-white focus:outline-none shadow-inner resize-y" id="visi" name="visi" rows="4" placeholder="Tuliskan visi bengkel...">{{ old('visi', $profil->visi ?? '') }}</textarea>
                        </div>

                        <div class="bg-white shadow-sm p-6 flex flex-col gap-5">
                            <div class="flex items-center gap-2.5">
                                <span class="material-symbols-outlined text-primary text-[24px]">flag</span>
                                <h2 class="font-headline-md text-xl font-bold">Misi Bengkel</h2>
                            </div>
                            <textarea class="w-full bg-surface-subtle p-4 text-[14px] leading-relaxed focus:bg-white focus:outline-none shadow-inner resize-y" id="misi" name="misi" rows="5" placeholder="Tuliskan misi bengkel...">{{ old('misi', $profil->misi ?? '') }}</textarea>
                        </div>
                    </div>

                    {{-- KOLOM KANAN --}}
                    <div class="lg:col-span-5 flex flex-col gap-6">

                        <div class="bg-white shadow-sm p-6 flex flex-col gap-5">
                            <div class="flex items-center gap-2.5">
                                <span class="material-symbols-outlined text-primary text-[24px]">contacts</span>
                                <h2 class="font-headline-md text-xl font-bold">Kontak & Lokasi</h2>
                            </div>

                            <div class="flex flex-col gap-4">

                                <div class="flex flex-col gap-1.5">
                                    <label class="text-[12px] font-semibold uppercase" for="telepon">Nomor WhatsApp / Hotline</label>
                                    <input class="w-full bg-surface-subtle px-3 py-2.5 text-[14px] focus:bg-white focus:outline-none" id="telepon" name="telepon" type="text" value="{{ old('telepon', $profil->whatsapp ?? '') }}" placeholder="Contoh: 628123456789">
                                </div>

                                <div class="flex flex-col gap-1.5">
                                    <label class="text-[12px] font-semibold uppercase" for="email">Email Bengkel</label>
                                    <input class="w-full bg-surface-subtle px-3 py-2.5 text-[14px] focus:bg-white focus:outline-none" id="email" name="email" type="email" value="{{ old('email', $profil->email ?? '') }}" placeholder="contoh@email.com">
                                </div>

                                <div class="flex flex-col gap-1.5">
                                    <label class="text-[12px] font-semibold uppercase" for="alamat">Alamat Lengkap</label>
                                    <textarea class="w-full bg-surface-subtle p-3 text-[14px] focus:bg-white focus:outline-none resize-y" id="alamat" name="alamat" rows="4">{{ old('alamat', $profil->alamat ?? '') }}</textarea>
                                </div>
                            </div>
                        </div>

                        <div class="bg-surface-container-low p-5">
                            <div class="flex items-center gap-2 mb-2">
                                <span class="material-symbols-outlined text-primary">info</span>
                                <h3 class="font-bold text-[14px]">Informasi Pengisian</h3>
                            </div>
                            <p class="text-[13px] text-on-surface-variant leading-relaxed">
                                Pastikan nomor WhatsApp menggunakan kode negara 62 agar tombol WhatsApp pada website dapat mengarah ke nomor yang benar.
                            </p>
                        </div>
                    </div>
                </div>

                <div class="flex justify-end gap-3 mt-8">
                    <button class="px-5 py-2.5 bg-surface-container-low text-on-surface-variant hover:bg-surface-container font-bold text-[14px] uppercase transition-colors" onclick="window.location.reload()" type="button">
                        Batal
                    </button>
                    <button class="flex items-center gap-2 px-6 py-2.5 bg-primary hover:bg-primary-container text-white font-bold text-[14px] uppercase shadow-md transition-colors" type="submit">
                        <span class="material-symbols-outlined text-[18px]">save</span>
                        <span>Simpan Perubahan</span>
                    </button>
                </div>

            </form>
        </div>
    </main>
</div>

</body>
</html>
