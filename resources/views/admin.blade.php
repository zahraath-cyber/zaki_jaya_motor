<!DOCTYPE html><html lang="id"><head><meta charset="utf-8"><meta content="width=device-width, initial-scale=1.0" name="viewport"><style>@layer base{html,body{margin:0;padding:0;}body{overscroll-behavior:none;}main>:first-child{margin-top:0!important;}main>:last-child{margin-bottom:0!important;}}::-webkit-scrollbar{display:none;}</style><link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700;800&amp;family=Inter:wght@400;600&amp;display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"><script src="https://cdn.tailwindcss.com"></script><script id="tailwind-config">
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
</script></head><body class="bg-background font-body-md text-on-background min-h-screen flex items-center justify-center"><main class="w-full max-w-md"><div class="flex flex-col w-full min-h-[80vh] items-center justify-center p-margin-mobile md:p-0">
<!-- Subtle Background Ambient Glow -->
<div class="fixed inset-0 pointer-events-none overflow-hidden z-0">
<div class="absolute -top-[10%] -left-[10%] w-[40%] h-[40%] rounded-full bg-primary-container/10 blur-[120px]"></div>
<div class="absolute -bottom-[10%] -right-[10%] w-[40%] h-[40%] rounded-full bg-primary-container/15 blur-[150px]"></div>
</div>
<!-- Login Container -->
<div class="relative w-full max-w-md z-10">
<!-- Brand Header -->
<div class="flex flex-col items-center mb-base text-center">
<div class="w-24 h-24 mb-6 relative group">
<div class="absolute inset-0 bg-primary-container/20 rounded-full blur-xl group-hover:bg-primary-container/40 transition-all duration-700"></div>

</div>
<div class="space-y-1">
<span class="font-label-caps text-label-caps text-primary tracking-widest uppercase">Portal Keamanan</span>
<h1 class="font-headline-lg text-headline-lg text-on-background">Zaki Jaya <span class="text-primary">Motor</span></h1>
</div>
</div>
<!-- Glassmorphism Card -->
<div class="bg-surface-container-lowest/90 backdrop-blur-md p-8 md:p-10 shadow-lg border border-outline-variant/30 rounded-xl relative overflow-hidden">
<!-- Machined Detail Line -->
<div class="absolute top-0 left-0 w-1 h-full bg-primary"></div>
<form
    class="space-y-6"
    id="adminLoginForm"
    action="{{ route('admin.login.submit') }}"
    method="POST"
>
    @csrf
<!-- Field: Username -->
<div class="space-y-2">
<label class="font-label-caps text-label-caps text-on-surface-variant uppercase opacity-80" for="username">Username / Email</label>
<div class="relative group">
<span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-on-surface-variant/60 group-focus-within:text-primary transition-colors">person</span>
<input class="w-full bg-surface-container-low border border-outline-variant focus:border-primary focus:ring-1 focus:ring-primary rounded-lg px-10 py-4 text-on-surface outline-none font-body-md transition-all placeholder:text-on-surface-variant/40" id="email" name="email" placeholder="username/email" required="" type="email">
</div>
</div>
<!-- Field: Password -->
<div class="space-y-2">
<div class="flex justify-between items-end">
<label class="font-label-caps text-label-caps text-on-surface-variant uppercase opacity-80" for="password">Password</label>
</div>
<div class="relative group">
<span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-on-surface-variant/60 group-focus-within:text-primary transition-colors">lock</span>
<input class="w-full bg-surface-container-low border border-outline-variant focus:border-primary focus:ring-1 focus:ring-primary rounded-lg px-10 py-4 text-on-surface outline-none font-body-md transition-all placeholder:text-on-surface-variant/40" id="password" name="password" placeholder="••••••••" required="" type="password">
<button class="absolute right-3 top-1/2 -translate-y-1/2 text-on-surface-variant/60 hover:text-on-surface" onclick="togglePassword()" type="button">
<span class="material-symbols-outlined" id="passToggleIcon">visibility</span>
</button>
</div>
</div>
<!-- Remember & Forgot -->
<div class="flex items-center justify-between">
<label class="flex items-center cursor-pointer group">
<input class="hidden peer" type="checkbox">
<div class="w-5 h-5 border border-outline-variant bg-surface-container-lowest rounded peer-checked:bg-primary peer-checked:border-primary flex items-center justify-center transition-all">
<span class="material-symbols-outlined text-[14px] text-on-primary scale-0 peer-checked:scale-100 transition-transform">check</span>
</div>
<span class="ml-3 font-body-md text-sm text-on-surface-variant group-hover:text-on-surface transition-colors">Ingat Saya</span>
</label>
<a class="font-body-md text-sm text-primary hover:underline underline-offset-4 decoration-primary/30 transition-all" href="#">Lupa Password?</a>
</div>
<!-- Submit Button -->
<button class="group relative w-full bg-primary-container hover:bg-primary rounded-lg transition-all duration-300 py-4 overflow-hidden shadow-md hover:shadow-lg" type="submit">
<div class="absolute inset-0 w-0 bg-white/10 group-hover:w-full transition-all duration-500"></div>
<span class="relative font-headline-md text-on-primary text-base uppercase tracking-wider flex items-center justify-center gap-2">
                        Login Ke Panel Admin
                        <span class="material-symbols-outlined">login</span>
</span>
</button>
</form>
</div>
<!-- Footer Actions -->
<div class="mt-8 flex justify-center">
<a class="group flex items-center gap-2 font-label-caps text-label-caps text-on-surface-variant hover:text-on-surface transition-all" href="/">
<span class="material-symbols-outlined text-[18px] group-hover:-translate-x-1 transition-transform">arrow_back</span>
                Kembali ke Beranda
            </a>
</div>
</div>
<!-- Background Decoration: Technical Metadata -->
<div class="fixed bottom-margin-desktop left-margin-desktop opacity-40 pointer-events-none hidden lg:block">
<div class="font-label-caps text-[10px] space-y-1 text-on-surface-variant uppercase tracking-[0.2em]">
<p class="">System Status: Secure</p>
<p class="">Admin Protocol v2.4.0</p>
<p class="">Encryption: AES-256-GCM</p>
</div>
</div>
<div class="fixed top-margin-desktop right-margin-desktop opacity-40 pointer-events-none hidden lg:block">
<div class="[writing-mode:vertical-rl] font-label-caps text-[10px] text-on-surface-variant uppercase tracking-[0.5em]">
            BENGKEL ZAKI JAYA MOTOR • AUTHORIZED ACCESS ONLY
        </div>
</div>
</div>
<script>
    function togglePassword() {
        const passInput = document.getElementById('password');
        const icon = document.getElementById('passToggleIcon');
        if (passInput.type === 'password') {
            passInput.type = 'text';
            icon.textContent = 'visibility_off';
        } else {
            passInput.type = 'password';
            icon.textContent = 'visibility';
        }
    }

    document.getElementById('adminLoginForm').addEventListener('submit', function(e) {
        e.preventDefault();
        const btn = e.target.querySelector('button[type="submit"]');
        const originalContent = btn.innerHTML;
        
        // Visual feedback for login attempt
        btn.disabled = true;
        btn.innerHTML = `<span class="animate-spin material-symbols-outlined">autorenew</span> <span class="ml-2">Mengotentikasi...</span>`;
        
        setTimeout(() => {
            btn.innerHTML = `<span class="material-symbols-outlined">check_circle</span> <span class="ml-2">Akses Diterima</span>`;
            btn.classList.remove('bg-primary-container');
            btn.classList.add('bg-tertiary-container');
            
            setTimeout(() => {
                // In a real scenario, this would redirect
                alert('Sistem simulasi: Login berhasil ke Dashboard Admin Zaki Jaya Motor');
                window.location.href='/admin/dashboard'; //IJ
                btn.disabled = false;
                btn.innerHTML = originalContent;
                btn.classList.add('bg-primary-container');
                btn.classList.remove('bg-tertiary-container');
            }, 1000);
        }, 1500);
    });
</script></main>

</body></html>