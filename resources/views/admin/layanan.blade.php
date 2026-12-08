<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Kelola Layanan - Zaki Jaya Motor</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,0,0" rel="stylesheet">

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Inter', sans-serif;
            background: #fff8f7;
        }

        .sidebar {
            position: fixed;
            left: 0;
            top: 0;
            height: 100vh;
            width: 288px;
            background: #fff;
            box-shadow: 0 1px 8px rgba(0,0,0,.04);
            padding: 24px 16px;
            z-index: 50;
        }

        .main-content {
            margin-left: 288px;
            padding: 32px;
            min-height: 100vh;
        }

        .nav-link {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 10px 12px;
            border-radius: 6px;
            color: #5c3f40;
            text-decoration: none;
            margin-bottom: 4px;
            transition: .2s;
        }

        .nav-link:hover {
            background: #fff0f0;
        }

        .nav-link.active {
            background: #b80035;
            color: #fff;
            font-weight: bold;
        }

        .card {
            background: #fff;
            border-radius: 8px;
            padding: 24px;
            box-shadow: 0 1px 3px rgba(0,0,0,.05);
            margin-bottom: 24px;
        }

        input, textarea {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid #ddd;
            border-radius: 4px;
            margin-top: 6px;
            margin-bottom: 16px;
        }

        button {
            padding: 10px 20px;
            border: 0;
            border-radius: 4px;
            cursor: pointer;
            font-weight: bold;
        }

        .btn-primary {
            background: #b80035;
            color: #fff;
        }

        .btn-primary:hover {
            background: #99002d;
        }

        .btn-danger {
            background: #ef4444;
            color: #fff;
            padding: 6px 12px;
            font-size: 14px;
        }

        .layanan-item {
            border-bottom: 1px solid #eee;
            padding: 16px 0;
        }

        @media(max-width:768px) {
            .sidebar {
                position: relative;
                width: 100%;
                height: auto;
            }

            .main-content {
                margin-left: 0;
                padding: 20px;
            }
        }
    </style>
</head>

<body>

    {{-- SIDEBAR BERSAMA --}}
    @include('admin.partials.sidebar')


    {{-- KONTEN UTAMA --}}
    <main class="main-content">

        <div class="flex flex-wrap justify-between items-center gap-3 mb-6">
            <div>
                <p class="text-sm text-[#b80035] font-semibold uppercase mb-1">
                    Pengaturan Website
                </p>

                <h1 class="text-2xl font-bold">
                    Kelola Paket & Layanan
                </h1>

                <p class="text-sm text-gray-500 mt-1">
                    Tambah, ubah, dan kelola daftar layanan bengkel.
                </p>
            </div>
        </div>


        {{-- PESAN BERHASIL --}}
        @if(session('success'))
            <div class="bg-green-100 text-green-800 p-4 rounded mb-5">
                {{ session('success') }}
            </div>
        @endif


        {{-- PESAN ERROR --}}
        @if($errors->any())
            <div class="bg-red-100 text-red-700 p-4 rounded mb-5">

                <strong>Terjadi kesalahan:</strong>

                <ul class="list-disc ml-5 mt-2">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>

            </div>
        @endif


        {{-- FORM TAMBAH / EDIT LAYANAN --}}
        <section class="card">

            <h3 class="font-bold text-lg mb-4">
                {{ $layananEdit ? 'Edit Layanan' : 'Tambah Layanan Baru' }}
            </h3>

            <form
                action="{{ $layananEdit ? route('admin.layanan.update', $layananEdit->id) : route('admin.layanan.simpan') }}"
                method="POST"
            >

                @csrf

                @if($layananEdit)
                    @method('PUT')
                @endif


                <label class="font-semibold">
                    Nama Layanan
                </label>

                <input
                    type="text"
                    name="nama_layanan"
                    value="{{ old('nama_layanan', $layananEdit->nama_layanan ?? '') }}"
                >


                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                    <div>
                        <label class="font-semibold">
                            Harga Minimum (Rp)
                        </label>

                        <input
                            type="number"
                            name="harga_min"
                            min="0"
                            step="1"
                            value="{{ old('harga_min', $layananEdit->harga_min ?? '') }}"
                        >
                    </div>

                    <div>
                        <label class="font-semibold">
                            Harga Maksimum (Rp)
                        </label>

                        <input
                            type="number"
                            name="harga_max"
                            min="0"
                            step="1"
                            value="{{ old('harga_max', $layananEdit->harga_max ?? '') }}"
                        >
                    </div>

                </div>


                <label class="font-semibold">
                    Deskripsi Singkat
                </label>

                <textarea
                    name="deskripsi"
                    rows="3"
                    placeholder="Masukkan deskripsi layanan"
                >{{ old('deskripsi', $layananEdit->deskripsi ?? '') }}</textarea>


                <button type="submit" class="btn-primary">

                    {{ $layananEdit ? 'Perbarui Layanan' : 'Simpan Layanan' }}

                </button>


                @if($layananEdit)

                    <a
                        href="{{ route('admin.layanan') }}"
                        class="inline-block ml-2 px-5 py-2 bg-gray-200 rounded text-gray-700"
                    >
                        Batal
                    </a>

                @endif

            </form>

        </section>


        {{-- DAFTAR LAYANAN --}}
        <section class="card">

            <div class="flex justify-between items-center mb-4">

                <h3 class="font-bold text-lg">
                    Daftar Layanan Tersedia
                </h3>

                <span class="text-sm text-gray-500">
                    Total: {{ $layanan->count() }} layanan
                </span>

            </div>


            @forelse($layanan as $item)

                <div class="layanan-item flex justify-between items-start gap-4 flex-wrap">

                    <div class="flex-1">

                        <h4 class="font-bold text-lg">
                            {{ $item->nama_layanan }}
                        </h4>

                        <p class="text-green-600 font-semibold">

                            Rp {{ number_format($item->harga_min, 0, ',', '.') }}

                            @if((int)$item->harga_min !== (int)$item->harga_max)

                                - Rp {{ number_format($item->harga_max, 0, ',', '.') }}

                            @endif

                        </p>

                        <p class="text-gray-600 text-sm mt-1">
                            {{ $item->deskripsi ?: '-' }}
                        </p>

                    </div>


                    {{-- TOMBOL EDIT DAN HAPUS --}}
                    <div class="flex gap-2 flex-wrap">

                        <a
                            href="{{ route('admin.layanan', ['edit' => $item->id]) }}"
                            class="bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-2 rounded text-sm"
                        >
                            Edit
                        </a>


                        <form
                            action="{{ route('admin.layanan.hapus', $item->id) }}"
                            method="POST"
                            onsubmit="return confirm('Yakin ingin menghapus layanan ini?')"
                        >

                            @csrf
                            @method('DELETE')

                            <button type="submit" class="btn-danger">
                                Hapus
                            </button>

                        </form>

                    </div>

                </div>

            @empty

                <p class="text-gray-500">
                    Belum ada layanan yang ditambahkan.
                </p>

            @endforelse

        </section>

    </main>

</body>
</html>