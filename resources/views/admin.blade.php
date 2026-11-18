<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta content="width=device-width, initial-scale=1.0" name="viewport">
<style>
@layer base{html,body{margin:0;padding:0;}body{overscroll-behavior:none;}main>:first-child{margin-top:0!important;}main>:last-child{margin-bottom:0!important;}}
::-webkit-scrollbar{display:none;}
</style>
<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700;800&amp;family=Inter:wght@400;600&amp;display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet">
<script src="https://cdn.tailwindcss.com"></script>
<script>
tailwind.config = {
    darkMode: "class",
    theme: {
        extend: {
            colors: {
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
            borderRadius: {
                DEFAULT: "0.25rem",
                lg: "0.5rem",
                xl: "0.75rem",
                full: "9999px"
            },
            spacing: {
                base: "8px",
                gutter: "24px",
                "margin-mobile": "20px",
                "margin-desktop": "80px",
                "section-gap": "120px"
            },
            fontFamily: {
                "display-lg-mobile": ["Montserrat"],
                "body-lg": ["Inter"],
                "headline-lg": ["Montserrat"],
                "display-lg": ["Montserrat"],
                "body-md": ["Inter"],
                "headline-md": ["Montserrat"],
                "label-caps": ["JetBrains Mono"]
            },
            fontSize: {
                "display-lg-mobile": ["40px", { lineHeight: "1.2", letterSpacing: "-0.01em", fontWeight: "800" }],
                "body-lg": ["18px", { lineHeight: "1.6", fontWeight: "400" }],
                "headline-lg": ["32px", { lineHeight: "1.2", fontWeight: "700" }],
                "display-lg": ["64px", { lineHeight: "1.1", letterSpacing: "-0.02em", fontWeight: "800" }],
                "body-md": ["16px", { lineHeight: "1.6", fontWeight: "400" }],
                "headline-md": ["24px", { lineHeight: "1.3", fontWeight: "700" }],
                "label-caps": ["12px", { lineHeight: "1.0", letterSpacing: "0.1em", fontWeight: "600" }]
            }
        }
    }
}
</script>
</head>
<body class="bg-background font-body-md text-on-background min-h-screen flex items-center justify-center">
<main class="w-full max-w-md">
    <div class="flex flex-col w-full min-h-[80vh] items-center justify-center p-margin-mobile md:p-0">
        
        <!-- Latar Belakang -->
        <div class="fixed inset-0 pointer-events-none overflow-hidden z-0">
            <div class="absolute -top-[10%] -left-[10%] w-[40%] h-[40%] rounded-full bg-primary-container/10 blur-[120px]"></div>
            <div class="absolute -bottom-[10%] -right-[10%] w-[40%] h-[40%] rounded-full bg-primary-container/15 blur-[150px]"></div>
        </div>

        <!-- Wadah Login -->
        <div class="relative w-full max-w-md z-10">
            <div class="flex flex-col items-center mb-base text-center">
                <div class="space-y-1">
                    <span class="font-label-caps text-label-caps text-primary tracking-widest uppercase">Portal Keamanan</span>
                    <h1 class="font-headline-lg text-headline-lg text-on-background">Zaki Jaya <span class="text-primary">Motor</span></h1>
                </div>
            </div>

            <!-- Kotak Login -->
            <div class="bg-surface-container-lowest/90 backdrop-blur-md p-8 md:p-10 shadow-lg border border-outline-variant/30 rounded-xl relative overflow-hidden">
                <div class="absolute top-0 left-0 w-1 h-full bg-primary"></div>

                {{-- Pesan Error Kalau Gagal --}}
                @if(session('error'))
                <div class="mb-4 p-3 bg-error-container/50 border border-error/30 rounded-lg text-error font-body-md">
                    {{ session('error') }}
                </div>
                @endif

                <form 
                    class="space-y-6"
                    id="adminLoginForm"
                    action="{{ route('admin.login.submit') }}"
                    method="POST"
                >
                    @csrf

                    <!-- Email -->
                    <div class="space-y-2">
                        <label class="font-label-caps text-label-caps text-on-surface-variant uppercase opacity-80" for="email">Username / Email</label>
                        <div class="relative group">
                            <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-on-surface-variant/60 group-focus-within:text-primary transition-colors">person</span>
                            <input 
                                class="w-full bg-surface-container-low border border-outline-variant focus:border-primary focus:ring-1 focus:ring-primary rounded-lg px-10 py-4 text-on-surface outline-none font-body-md transition-all" 
                                id="email" 
                                name="email" 
                                type="email" 
                                required
                                value="{{ old('email') }}"
                            >
                        </div>
                    </div>

                    <!-- Kata Sandi -->
                    <div class="space-y-2">
                        <label class="font-label-caps text-label-caps text-on-surface-variant uppercase opacity-80" for="password">Kata Sandi</label>
                        <div class="relative group">
                            <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-on-surface-variant/60 group-focus-within:text-primary transition-colors">lock</span>
                            <input 
                                class="w-full bg-surface-container-low border border-outline-variant focus:border-primary focus:ring-1 focus:ring-primary rounded-lg px-10 py-4 text-on-surface outline-none font-body-md transition-all" 
                                id="password" 
                                name="password" 
                                type="password" 
                                required
                            >
                            <button class="absolute right-3 top-1/2 -translate-y-1/2 text-on-surface-variant/60 hover:text-on-surface" type="button" onclick="togglePassword()">
                                <span class="material-symbols-outlined" id="passToggleIcon">visibility</span>
                            </button>
                        </div>
                    </div>

                    <!-- Ingat Saya -->
                    <div class="flex items-center justify-between">
                        <label class="flex items-center cursor-pointer group">
                            <input class="w-4 h-4 mr-2" type="checkbox" name="remember">
                            <span class="font-body-md text-sm text-on-surface-variant group-hover:text-on-surface transition-colors">Ingat Saya</span>
                        </label>
                        <a class="font-body-md text-sm text-primary hover:underline" href="#">Lupa Password?</a>
                    </div>

                    <!-- Tombol Login -->
                    <button class="w-full bg-primary-container hover:bg-primary rounded-lg transition-all py-4 text-on-primary font-headline-md uppercase tracking-wider" type="submit">
                        Masuk ke Panel Admin
                    </button>
                </form>
            </div>

            <!-- Kembali -->
            <div class="mt-8 flex justify-center">
                <a class="group flex items-center gap-2 font-label-caps text-label-caps text-on-surface-variant hover:text-on-surface transition-all" href="{{ url('/') }}">
                    <span class="material-symbols-outlined text-[18px] group-hover:-translate-x-1 transition-transform">arrow_back</span>
                    Kembali ke Beranda
                </a>
            </div>
        </div>
    </div>

    <script>
        function togglePassword() {
            const passInput = document.getElementById('password');
            const icon = document.getElementById('passToggleIcon');
            passInput.type = passInput.type === 'password' ? 'text' : 'password';
            icon.textContent = passInput.type === 'password' ? 'visibility' : 'visibility_off';
        }
    </script>
</main>
</body>
</html>
