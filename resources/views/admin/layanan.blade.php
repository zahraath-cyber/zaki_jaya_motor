<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Layanan - Zaki Jaya Motor</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,0,0" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; background: #fff8f7; }
        .sidebar { position: fixed; left: 0; top: 0; height: 100vh; width: 288px; background: #ffffff; box-shadow: 0 1px 8px rgba(0,0,0,0.04); padding: 24px 16px; }
        .main-content { margin-left: 288px; padding: 32px; }
        .nav-link { display: flex; align-items: center; gap: 12px; padding: 10px 12px; border-radius: 6px; color: #5c3f40; text-decoration: none; margin-bottom: 4px; }
        .nav-link.active { background: #b80035; color: white; font-weight: bold; }
        .card { background: white; border-radius: 8px; padding: 24px; box-shadow: 0 1px 3px rgba(0,0,0,0.05); margin-bottom: 24px; }
        input, textarea { width: 100%; padding: 10px 12px; border: 1px solid #ddd; border-radius: 4px; margin-top: 6px; margin-bottom: 16px; }
        button { padding: 10px 20px; border: none; border-radius: 4px; cursor: pointer; font-weight: bold; }
        .btn-primary { background: #b80035; color: white; }
        .btn-primary:hover { background: #920028; }
        .btn-danger { background: #ef4444; color: white; padding: 6px 12px; font-size: 14px; }
        .layanan-item { border-bottom: 1px solid #eee; padding: 16px 0; }
        .toast { position: fixed; bottom: 24px; right: 24px; background: #006855; color: white; padding: 16px 24px; border-radius: 6px; opacity: 0; transform: translateY(10px); transition: all 0.3s; z-index: 999; }
        .toast.show { opacity: 1; transform: translateY(0); }
    </style>
</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar">
        <div class="flex items-center gap-3 mb-8">
            <span class="material-symbols-outlined text-3xl text-[#b80035]">build_circle</span>
            <div>
                <h2 class="font-bold text-lg">Zaki Jaya Motor</h2>
                <p class="text-sm text-gray-500">Admin CMS</p>
            </div>
        </div>
        <nav>
            <a href="/admin/dashboard" class="nav-link">
                <span class="material-symbols-outlined">grid_view</span> Dashboard
            </a>
            <a href="/admin/profil-bengkel" class="nav-link">
                <span class="material-symbols-outlined">apartment</span> Profil Bengkel
            </a>
            <a href="/admin/layanan" class="nav-link active">
                <span class="material-symbols-outlined"></span> Kelola Layanan
            </a>
        </nav>
    </div>

    <!-- Konten Utama -->
    <div class="main-content">
        <h1 class="text-2xl font-bold mb-6">🛠️ Kelola Paket & Layanan</h1>

        <!-- Form Tambah/Edit -->
        <div class="card">
            <h3 class="font-bold text-lg mb-4">Tambah Layanan Baru</h3>
            <form id="formLayanan">
                <div>
                    <label class="font-semibold">Nama Layanan</label>
                    <input type="text" id="namaLayanan">
                </div>
                <div>
                    <label class="font-semibold">Harga (Rp)</label>
                    <input type="number" id="hargaLayanan">
                </div>
                <div>
                    <label class="font-semibold">Deskripsi Singkat</label>
                    <textarea id="deskripsiLayanan" rows="3"></textarea>
                </div>
                <button type="submit" class="btn-primary">Simpan Layanan</button>
            </form>
        </div>

        <!-- Daftar Layanan -->
        <div class="card">
            <h3 class="font-bold text-lg mb-4">Daftar Layanan Tersedia</h3>
            <div id="daftarLayanan">
                <p class="text-gray-500">Belum ada layanan yang ditambahkan.</p>
            </div>
        </div>
    </div>

    <!-- Notifikasi -->
    <div id="toast" class="toast">✅ Layanan berhasil disimpan!</div>

    <script>
        let layananList = JSON.parse(localStorage.getItem('layananList')) || [];
        let editIndex = null;

        renderLayanan();

        // Simpan/Ubah
        document.getElementById('formLayanan').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const nama = document.getElementById('namaLayanan').value;
            const harga = document.getElementById('hargaLayanan').value;
            const deskripsi = document.getElementById('deskripsiLayanan').value;

            if (editIndex !== null) {
                // Edit yang sudah ada
                layananList[editIndex] = { nama, harga, deskripsi };
                editIndex = null;
                document.querySelector('.btn-primary').textContent = 'Simpan Layanan';
            } else {
                // Tambah baru
                layananList.push({ nama, harga, deskripsi });
            }

            localStorage.setItem('layananList', JSON.stringify(layananList));
            renderLayanan();
            this.reset();
            showToast('✅ Layanan berhasil disimpan!');
        });

        function renderLayanan() {
            const container = document.getElementById('daftarLayanan');
            if (layananList.length === 0) {
                container.innerHTML = '<p class="text-gray-500">Belum ada layanan yang ditambahkan.</p>';
                return;
            }
            
            container.innerHTML = layananList.map((item, index) => `
                <div class="layanan-item flex justify-between items-start">
                    <div>
                        <h4 class="font-bold text-lg">${item.nama}</h4>
                        <p class="text-green-600 font-semibold">Rp ${Number(item.harga).toLocaleString('id-ID')}</p>
                        <p class="text-gray-600 text-sm mt-1">${item.deskripsi || '-'}</p>
                    </div>
                    <div class="flex gap-2">
                        <button onclick="editLayanan(${index})" class="bg-yellow-500 text-white px-3 py-1 rounded text-sm">Edit</button>
                        <button onclick="hapusLayanan(${index})" class="btn-danger">Hapus</button>
                    </div>
                </div>
            `).join('');
        }

        window.editLayanan = function(index) {
            const item = layananList[index];
            document.getElementById('namaLayanan').value = item.nama;
            document.getElementById('hargaLayanan').value = item.harga;
            document.getElementById('deskripsiLayanan').value = item.deskripsi;
            editIndex = index;
            document.querySelector('.btn-primary').textContent = 'Perbarui Layanan';
            window.scrollTo({ top: 0, behavior: 'smooth' });
        };

        window.hapusLayanan = function(index) {
            if (confirm('Yakin ingin menghapus layanan ini?')) {
                layananList.splice(index, 1);
                localStorage.setItem('layananList', JSON.stringify(layananList));
                renderLayanan();
                showToast('🗑️ Layanan berhasil dihapus!');
            }
        };

        function showToast(pesan) {
            const toast = document.getElementById('toast');
            toast.textContent = pesan;
            toast.classList.add('show');
            setTimeout(() => toast.classList.remove('show'), 3000);
        }
    </script>
</body>
</html>