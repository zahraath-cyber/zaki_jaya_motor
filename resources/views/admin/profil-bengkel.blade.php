<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Profil Bengkel - Zaki Jaya Motor</title>

    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,0,0" rel="stylesheet">

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=JetBrains+Mono:wght@600&family=Montserrat:wght@700;800&display=swap" rel="stylesheet">

    <script src="https://cdn.tailwindcss.com"></script>

    <script>
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        "primary": "#b80035",
                        "primary-container": "#e11d48",
                        "surface": "#fff8f7",
                        "surface-container-low": "#fff0f0",
                        "surface-container": "#ffe9e9",
                        "surface-subtle": "#f8fafc",
                        "on-surface": "#281718",
                        "on-surface-variant": "#5c3f40",
                        "secondary": "#565e74",
                        "outline": "#906f70",
                        "tertiary": "#006855",
                        "tertiary-container": "#00836c"
                    },
                    fontFamily: {
                        "body-md": ["Inter"],
                        "headline-md": ["Montserrat"],
                        "headline-lg": ["Montserrat"],
                        "label-caps": ["JetBrains Mono"]
                    }
                }
            }
        };
    </script>

    <style>
        html, body {
            margin: 0;
            padding: 0;
        }

        body {
            overscroll-behavior: none;
            font-family: 'Inter', sans-serif;
        }

        ::-webkit-scrollbar {
            display: none;
        }

        .sidebar {
            position: fixed;
            left: 0;
            top: 0;
            width: 288px;
            height: 100vh;
            background: #ffffff;
            box-shadow: 0 1px 8px rgba(0,0,0,.04);
            z-index: 50;
            padding: 24px 16px;
        }

        .sidebar .nav-link {
            display: flex;
            align-items: center;
            gap: 12px;
            width: 100%;
            box-sizing: border-box;
            padding: 10px 12px;
            margin-bottom: 4px;
            border-radius: 6px;
            color: #5c3f40;
            text-decoration: none;
            transition: .2s;
        }

        .sidebar .nav-link:hover {
            background: #fff0f0;
        }

        .sidebar .nav-link.active {
            background: #b80035;
            color: #ffffff;
            font-weight: bold;
        }

        @media(max-width: 768px) {
            .sidebar {
                position: relative;
                width: 100%;
                height: auto;
            }

            .page-content {
                margin-left: 0 !important;
            }

            .top-header {
                position: relative !important;
                left: 0 !important;
            }
        }
    </style>
</head>

<body class="bg-surface text-on-surface antialiased">

    {{-- SIDEBAR BERSAMA: SELALU MENAMPILKAN 4 MENU --}}
    @include('admin.partials.sidebar')


    {{-- AREA KONTEN --}}
    <div class="page-content ml-72">

        {{-- HEADER --}}
        <header class="top-header fixed top-0 left-72 right-0 h-16 bg-white/90 backdrop-blur-xl shadow-sm z-40 flex items-center justify-between px-8">

            <div class="flex items-center gap-2 text-on-surface-variant text-xs">
                <span class="text-secondary">CMS</span>
                <span>/</span>
                <span class="text-primary font-bold uppercase">Panel Bengkel</span>
            </div>

            <div class="flex items-center gap-5">

                <a
                    class="flex items-center gap-2 px-3 py-1.5 bg-surface-container-low text-primary hover:bg-primary hover:text-white transition-colors text-sm"
                    href="{{ url('/') }}"
                    target="_blank"
                >
                    <span class="material-symbols-outlined text-lg">open_in_new</span>
                    <span>Lihat Website Profil</span>
                </a>

                <div class="flex items-center gap-3">
                    <div class="text-right hidden sm:flex flex-col">
                        <span class="text-sm font-bold leading-tight">
                            {{ auth()->user()->name ?? 'Admin' }}
                        </span>
                        <span class="text-xs text-secondary">
                            Admin Bengkel
                        </span>
                    </div>

                    <div class="w-8 h-8 rounded-full bg-primary flex items-center justify-center">
                        <span class="material-symbols-outlined text-white text-lg">person</span>
                    </div>
                </div>

            </div>
        </header>


        {{-- KONTEN PROFIL --}}
        <main class="relative pt-16 w-full px-8 bg-surface min-h-screen">

            <div class="flex flex-col w-full">

                <form
                    class="w-full pb-16"
                    id="profileForm"
                    method="POST"
                    action="{{ route('admin.profil-bengkel.simpan') }}"
                >

                    @csrf

                    {{-- JUDUL DAN TOMBOL --}}
                    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4 py-8">

                        <div class="flex flex-col">

                            <div class="flex items-center gap-2 mb-1">
                                <span class="text-xs text-primary uppercase">
                                    Pengaturan Web
                                </span>
                                <span class="text-outline">•</span>
                            </div>

                            <h1 class="font-headline-md text-2xl font-bold">
                                Profil Bengkel & Kontak
                            </h1>

                            <p class="text-sm text-on-surface-variant">
                                Kelola identitas resmi, informasi, dan kontak bengkel.
                            </p>

                        </div>

                        <div class="flex items-center gap-3">

                            <button
                                class="px-5 py-2.5 bg-surface-container-low text-on-surface-variant hover:bg-surface-container font-bold text-sm uppercase transition-colors"
                                onclick="window.location.reload()"
                                type="button"
                            >
                                Batal
                            </button>

                            <button
                                class="flex items-center gap-2 px-6 py-2.5 bg-primary hover:bg-primary-container text-white font-bold text-sm uppercase shadow-md transition-colors"
                                type="submit"
                            >
                                <span class="material-symbols-outlined text-lg">save</span>
                                <span>Simpan Perubahan</span>
                            </button>

                        </div>

                    </div>


                    {{-- NOTIFIKASI BERHASIL --}}
                    @if(session('success'))
                        <div class="w-full mb-8 bg-green-100 p-4 flex items-center gap-3 border-l-4 border-green-600">

                            <span class="material-symbols-outlined text-green-700 text-2xl">
                                check_circle
                            </span>

                            <div>
                                <span class="font-bold text-green-700">
                                    Berhasil Disimpan!
                                </span>

                                <span class="text-gray-700 ml-2">
                                    Perubahan berhasil disimpan.
                                </span>
                            </div>

                        </div>
                    @endif


                    {{-- NOTIFIKASI ERROR --}}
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


                    {{-- STATUS WEBSITE --}}
                    <div class="w-full mb-8 bg-surface-container-low p-4 flex flex-col md:flex-row md:items-center justify-between gap-4">

                        <div class="flex items-center gap-3">

                            <div class="w-10 h-10 bg-tertiary text-white flex items-center justify-center">
                                <span class="material-symbols-outlined text-2xl">
                                    verified
                                </span>
                            </div>

                            <div class="flex flex-col">
                                <span class="font-bold text-base">
                                    Status Tampilan Website Publik
                                </span>

                                <span class="text-sm text-on-surface-variant">
                                    Informasi akan ditampilkan di halaman website sesuai data yang disimpan.
                                </span>
                            </div>

                        </div>

                        <div class="flex items-center gap-2">
                            <span class="w-2.5 h-2.5 rounded-full bg-tertiary"></span>

                            <span class="text-xs text-tertiary uppercase font-bold">
                                Terhubung ke Database
                            </span>
                        </div>

                    </div>


                    {{-- FORM PROFIL --}}
                    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

                        {{-- KOLOM KIRI --}}
                        <div class="lg:col-span-7 flex flex-col gap-6">


                            {{-- IDENTITAS BENGKEL --}}
                            <div class="bg-white shadow-sm p-6 flex flex-col gap-5">

                                <div class="flex items-center gap-2.5">
                                    <span class="material-symbols-outlined text-primary text-2xl">
                                        storefront
                                    </span>

                                    <h2 class="font-headline-md text-xl font-bold">
                                        Identitas Bengkel
                                    </h2>
                                </div>

                                <div class="flex flex-col gap-4">

                                    <div class="flex flex-col gap-1.5">

                                        <label class="text-xs font-semibold uppercase" for="nama_toko">
                                            Nama Bengkel
                                        </label>

                                        <input
                                            class="w-full bg-surface-subtle px-4 py-3 text-sm focus:bg-white focus:outline-none shadow-inner"
                                            id="nama_toko"
                                            name="nama_toko"
                                            type="text"
                                            value="{{ old('nama_toko', $profil->nama_bengkel ?? 'Zaki Jaya Motor') }}"
                                            required
                                        >

                                    </div>


                                    <div class="flex flex-col gap-1.5">

                                        <label class="text-xs font-semibold uppercase" for="slogan">
                                            Slogan Bengkel
                                        </label>

                                        <input
                                            class="w-full bg-surface-subtle px-4 py-3 text-sm focus:bg-white focus:outline-none shadow-inner"
                                            id="slogan"
                                            name="slogan"
                                            type="text"
                                            value="{{ old('slogan', $profil->slogan ?? '') }}"
                                        >

                                    </div>


                                    <div class="flex flex-col gap-1.5">

                                        <label class="text-xs font-semibold uppercase" for="deskripsi">
                                            Deskripsi Singkat
                                        </label>

                                        <textarea
                                            class="w-full bg-surface-subtle p-4 text-sm leading-relaxed focus:bg-white focus:outline-none shadow-inner resize-none"
                                            id="deskripsi"
                                            name="deskripsi"
                                            rows="4"
                                        >{{ old('deskripsi', $profil->deskripsi ?? '') }}</textarea>

                                    </div>

                                </div>

                            </div>


                            {{-- SEJARAH BENGKEL --}}
                            <div class="bg-white shadow-sm p-6 flex flex-col gap-5">

                                <div class="flex items-center gap-2.5">

                                    <span class="material-symbols-outlined text-primary text-2xl">
                                        history
                                    </span>

                                    <h2 class="font-headline-md text-xl font-bold">
                                        Sejarah Bengkel
                                    </h2>

                                </div>

                                <textarea
                                    class="w-full bg-surface-subtle p-4 text-sm leading-relaxed focus:bg-white focus:outline-none shadow-inner resize-y"
                                    id="sejarah"
                                    name="sejarah"
                                    rows="6"
                                    placeholder="Ceritakan sejarah berdirinya bengkel..."
                                >{{ old('sejarah', $profil->sejarah ?? '') }}</textarea>

                            </div>


                            {{-- VISI BENGKEL --}}
                            <div class="bg-white shadow-sm p-6 flex flex-col gap-5">

                                <div class="flex items-center gap-2.5">

                                    <span class="material-symbols-outlined text-primary text-2xl">
                                        visibility
                                    </span>

                                    <h2 class="font-headline-md text-xl font-bold">
                                        Visi Bengkel
                                    </h2>

                                </div>

                                <textarea
                                    class="w-full bg-surface-subtle p-4 text-sm leading-relaxed focus:bg-white focus:outline-none shadow-inner resize-y"
                                    id="visi"
                                    name="visi"
                                    rows="4"
                                    placeholder="Tuliskan visi bengkel..."
                                >{{ old('visi', $profil->visi ?? '') }}</textarea>

                            </div>


                            {{-- MISI BENGKEL --}}
                            <div class="bg-white shadow-sm p-6 flex flex-col gap-5">

                                <div class="flex items-center gap-2.5">

                                    <span class="material-symbols-outlined text-primary text-2xl">
                                        flag
                                    </span>

                                    <h2 class="font-headline-md text-xl font-bold">
                                        Misi Bengkel
                                    </h2>

                                </div>

                                <textarea
                                    class="w-full bg-surface-subtle p-4 text-sm leading-relaxed focus:bg-white focus:outline-none shadow-inner resize-y"
                                    id="misi"
                                    name="misi"
                                    rows="5"
                                    placeholder="Tuliskan misi bengkel..."
                                >{{ old('misi', $profil->misi ?? '') }}</textarea>

                            </div>

                        </div>


                        {{-- KOLOM KANAN --}}
                        <div class="lg:col-span-5 flex flex-col gap-6">


                            {{-- KONTAK DAN LOKASI --}}
                            <div class="bg-white shadow-sm p-6 flex flex-col gap-5">

                                <div class="flex items-center gap-2.5">

                                    <span class="material-symbols-outlined text-primary text-2xl">
                                        contacts
                                    </span>

                                    <h2 class="font-headline-md text-xl font-bold">
                                        Kontak & Lokasi
                                    </h2>

                                </div>


                                <div class="flex flex-col gap-4">

                                    <div class="flex flex-col gap-1.5">

                                        <label class="text-xs font-semibold uppercase" for="telepon">
                                            Nomor WhatsApp / Hotline
                                        </label>

                                        <input
                                            class="w-full bg-surface-subtle px-3 py-2.5 text-sm focus:bg-white focus:outline-none"
                                            id="telepon"
                                            name="telepon"
                                            type="text"
                                            value="{{ old('telepon', $profil->whatsapp ?? '') }}"
                                            placeholder="Contoh: 628123456789"
                                        >

                                    </div>


                                    <div class="flex flex-col gap-1.5">

                                        <label class="text-xs font-semibold uppercase" for="email">
                                            Email Bengkel
                                        </label>

                                        <input
                                            class="w-full bg-surface-subtle px-3 py-2.5 text-sm focus:bg-white focus:outline-none"
                                            id="email"
                                            name="email"
                                            type="email"
                                            value="{{ old('email', $profil->email ?? '') }}"
                                            placeholder="contoh@email.com"
                                        >

                                    </div>


                                    <div class="flex flex-col gap-1.5">

                                        <label class="text-xs font-semibold uppercase" for="alamat">
                                            Alamat Lengkap
                                        </label>

                                        <textarea
                                            class="w-full bg-surface-subtle p-3 text-sm focus:bg-white focus:outline-none resize-y"
                                            id="alamat"
                                            name="alamat"
                                            rows="4"
                                        >{{ old('alamat', $profil->alamat ?? '') }}</textarea>

                                    </div>

                                </div>

                            </div>


                            {{-- INFORMASI PENGISIAN --}}
                            <div class="bg-surface-container-low p-5">

                                <div class="flex items-center gap-2 mb-2">

                                    <span class="material-symbols-outlined text-primary">
                                        info
                                    </span>

                                    <h3 class="font-bold text-sm">
                                        Informasi Pengisian
                                    </h3>

                                </div>

                                <p class="text-sm text-on-surface-variant leading-relaxed">
                                    Pastikan nomor WhatsApp menggunakan kode negara 62 agar tombol WhatsApp pada website dapat mengarah ke nomor yang benar.
                                </p>

                            </div>

                        </div>

                    </div>


                    {{-- TOMBOL SIMPAN BAGIAN BAWAH --}}
                    <div class="flex justify-end gap-3 mt-8">

                        <button
                            class="px-5 py-2.5 bg-surface-container-low text-on-surface-variant hover:bg-surface-container font-bold text-sm uppercase transition-colors"
                            onclick="window.location.reload()"
                            type="button"
                        >
                            Batal
                        </button>

                        <button
                            class="flex items-center gap-2 px-6 py-2.5 bg-primary hover:bg-primary-container text-white font-bold text-sm uppercase shadow-md transition-colors"
                            type="submit"
                        >
                            <span class="material-symbols-outlined text-lg">save</span>
                            <span>Simpan Perubahan</span>
                        </button>

                    </div>

                </form>

            </div>

        </main>

    </div>

</body>
</html>
