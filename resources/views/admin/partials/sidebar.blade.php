<aside class="sidebar">
    <div class="flex items-center gap-3 mb-8">
        <span class="material-symbols-outlined text-3xl text-[#b80035]">build_circle</span>
        <div>
            <h2 class="font-bold text-lg">Zaki Jaya Motor</h2>
            <p class="text-sm text-gray-500">Admin CMS</p>
        </div>
    </div>

    <nav>
        <a href="{{ route('admin.dashboard') }}"
           class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            <span class="material-symbols-outlined">grid_view</span>
            Dashboard
        </a>

        <a href="{{ route('admin.profil-bengkel') }}"
           class="nav-link {{ request()->routeIs('admin.profil-bengkel') ? 'active' : '' }}">
            <span class="material-symbols-outlined">apartment</span>
            Profil Bengkel
        </a>

        <a href="{{ route('admin.layanan') }}"
           class="nav-link {{ request()->routeIs('admin.layanan') ? 'active' : '' }}">
            <span class="material-symbols-outlined">build</span>
            Kelola Layanan
        </a>

        <a href="{{ route('admin.galeri') }}"
           class="nav-link {{ request()->routeIs('admin.galeri') ? 'active' : '' }}">
            <span class="material-symbols-outlined">photo_library</span>
            Kelola Galeri
        </a>
    </nav>
</aside>