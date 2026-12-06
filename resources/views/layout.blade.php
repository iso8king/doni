<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Aston Sawarna')</title>
    
    <!-- Anti-Flicker Script: Biar pas di-refresh nggak nge-flash putih -->
    <script>
        const getStoredTheme = () => localStorage.getItem('theme');
        const getPreferredTheme = () => {
            const storedTheme = getStoredTheme();
            if (storedTheme) return storedTheme;
            return window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
        };
        document.documentElement.setAttribute('data-bs-theme', getPreferredTheme());
    </script>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,wght@0,500;0,600;0,700;1,500&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <style>
        /* ================= LIGHT MODE (DEFAULT) ================= */
        :root {
            --ink: #18160F;
            --paper: #FFFFFF;
            --stone: #F4F1EA;
            --wine: #7A2630;
            --wine-deep: #5E1D25;
            --brass: #B08D3E;
            --muted: #726C61;
            --line: #E7E1D4;
        }

        /* ================= DARK MODE ================= */
        [data-bs-theme="dark"] {
            --ink: #F3F4F6;
            --paper: #111827;
            --stone: #1F2937;
            --wine: #9B2C3A;
            --wine-deep: #B93A4B;
            --brass: #D4AF37;
            --muted: #9CA3AF;
            --line: #374151;
        }

        /* Penyesuaian Bootstrap Component di Dark Mode */
        [data-bs-theme="dark"] body { background-color: var(--paper); color: var(--ink); }
        [data-bs-theme="dark"] .navbar { background-color: var(--paper); border-bottom: 1px solid var(--line); }
        [data-bs-theme="dark"] .card { background-color: var(--stone); color: var(--ink); }
        [data-bs-theme="dark"] .table { --bs-table-color: var(--ink); --bs-table-bg: transparent; }
        [data-bs-theme="dark"] .modal-content { background-color: var(--stone); color: var(--ink); border-color: var(--line); }
        [data-bs-theme="dark"] .form-control, [data-bs-theme="dark"] .form-select { 
            background-color: #374151; color: white; border-color: #4B5563; 
        }
        [data-bs-theme="dark"] .btn-outline-accent { background: transparent; color: #F3F4F6; border-color: var(--wine); }
        [data-bs-theme="dark"] .btn-outline-accent:hover { background: var(--wine); color: #fff; }
        [data-bs-theme="dark"] .badge-soft { background: rgba(155, 44, 58, 0.3); color: #FCA5A5; }

        /* ================= BASE STYLES ================= */
        body { font-family: 'Inter', sans-serif; background: var(--paper); color: var(--ink); transition: background-color 0.3s, color 0.3s; }
        .font-display { font-family: 'Fraunces', serif; letter-spacing: -0.01em; }
        .brand-stripe { height: 4px; background: var(--brass); }
        .navbar { background: var(--paper); border-bottom: 1px solid var(--line); transition: background-color 0.3s; }
        .brand { font-family: 'Fraunces', serif; font-weight: 600; font-size: 1.4rem; color: var(--ink) !important; }
        .brand .dot { color: var(--wine); }
        .nav-link-custom { color: var(--muted); font-weight: 500; text-decoration: none; font-size: .95rem; }
        .nav-link-custom:hover { color: var(--ink); }
        .btn-accent { background: var(--wine); color: #fff; border: 0; font-weight: 600; }
        .btn-accent:hover { background: var(--wine-deep); color: #fff; }
        .btn-outline-accent { border: 1.5px solid var(--wine); color: var(--wine); font-weight: 600; background: transparent; }
        .btn-outline-accent:hover { background: var(--wine); color: #fff; }
        .card { border: 0; border-radius: 18px; }
        .card-flat { background: var(--stone); transition: background-color 0.3s; }
        .text-accent { color: var(--wine); }
        .badge-soft { background: #F7E9E7; color: var(--wine-deep); font-weight: 600; border-radius: 999px; padding: .4rem .8rem; }
        .form-control, .form-select { border-radius: 10px; padding: .65rem .9rem; border-color: var(--line); }
        .form-control:focus, .form-select:focus { border-color: var(--wine); box-shadow: 0 0 0 .2rem rgba(122,38,48,.12); }
        footer { color: var(--muted); font-size: .9rem; transition: color 0.3s; }
        .full-bleed { width: 100vw; margin-left: calc(50% - 50vw); margin-right: calc(50% - 50vw); }

        /* ================= FIX DARK MODE CLASHES ================= */
        [data-bs-theme="dark"] .bg-warning,
        [data-bs-theme="dark"] .bg-warning-subtle,
        [data-bs-theme="dark"] .card[style*="FFF3CD" i], 
        [data-bs-theme="dark"] .card[style*="FEF3C7" i] { 
            background-color: #423A1C !important;
            color: #FCD34D !important;
            border: 1px solid #5A4D2C !important;
        }
        [data-bs-theme="dark"] .bg-warning .text-muted,
        [data-bs-theme="dark"] .card[style*="FFF3CD" i] .text-muted {
            color: #D1D5DB !important;
        }
        [data-bs-theme="dark"] .table-light,
        [data-bs-theme="dark"] thead[style*="background" i] {
            background-color: #1F2937 !important; 
            color: #F3F4F6 !important;
        }
        [data-bs-theme="dark"] .table-light th,
        [data-bs-theme="dark"] thead[style*="background" i] th {
            color: #9CA3AF !important; 
            border-bottom-color: #374151 !important;
        }
        [data-bs-theme="dark"] .form-label,
        [data-bs-theme="dark"] label {
            color: #010611 !important; /* Dibenerin balik jadi putih */
        }
        [data-bs-theme="dark"] input[type="date"]::-webkit-calendar-picker-indicator {
            filter: invert(1);
            opacity: 0.8;
            cursor: pointer;
        }
        [data-bs-theme="dark"] input[type="date"]::-webkit-calendar-picker-indicator:hover {
            opacity: 1;
        }

        /* ================= SPLIT SCREEN LOGIN ================= */
        body.login-page { margin: 0; padding: 0; overflow-x: hidden; }
        
        .login-wrapper { display: flex; min-height: 100vh; width: 100vw; overflow: hidden; }
        
        .login-image-side {
            flex: 1.2;
            background: url('https://images.unsplash.com/photo-1542314831-c6a4d1424fa1?q=80&w=2070&auto=format&fit=crop') center/cover no-repeat;
            position: relative;
            /* Batas berkelok (bukan garis lurus), bentuknya didefinisikan di <svg> bawah */
            clip-path: url(#loginWaveClip);
            z-index: 1;
        }
        .login-image-side::after {
            content: ''; position: absolute; top: 0; left: 0; right: 0; bottom: 0;
            background: linear-gradient(to right, rgba(17, 24, 39, 0.4), rgba(17, 24, 39, 0.8));
            z-index: -1;
        }
        .login-form-side {
            flex: 1;
            display: flex; align-items: center; justify-content: center;
            background-color: var(--paper); position: relative; z-index: 2; padding: 2rem;
            margin-left: -8%; 
        }
        .login-form-container { width: 100%; max-width: 400px; margin-left: 10%; }
        
        @media (max-width: 768px) {
            .login-image-side { display: none; }
            .login-form-side { margin-left: 0; width: 100vw; }
            .login-form-container { margin-left: 0; }
        }   

                /* ================= GALERI HOVER EFFECT ================= */
        .gallery-item {
            cursor: pointer;
        }
        .gallery-img {
            transition: transform 0.5s ease;
        }
        .gallery-item:hover .gallery-img {
            transform: scale(1.08); /* Zoom in 8% saat di-hover */
        }
    </style>
</head>
<!-- Cek jika sedang di halaman login, tambahkan class khusus di body -->
<body class="{{ request()->is('login') ? 'login-page' : '' }}">

    {{-- Definisi bentuk kelokan buat clip-path foto login. clipPathUnits="objectBoundingBox" artinya
         angkanya 0-1 relatif ke lebar/tinggi elemen sendiri, bukan piksel, jadi tetap pas di semua ukuran layar. --}}
    <svg width="0" height="0" style="position:absolute">
        <defs>
            <clipPath id="loginWaveClip" clipPathUnits="objectBoundingBox">
                <path d="M 0.95,0
                         C 0.90,0.08 0.86,0.12 0.90,0.18
                         C 0.94,0.24 0.84,0.30 0.78,0.36
                         C 0.74,0.40 0.80,0.46 0.76,0.52
                         C 0.72,0.58 0.64,0.62 0.68,0.68
                         C 0.72,0.74 0.62,0.80 0.56,0.86
                         C 0.52,0.90 0.58,0.95 0.52,1
                         L 0,1 L 0,0 Z" />
            </clipPath>
        </defs>
    </svg>
    
    {{-- SEMBUNYIKAN NAVBAR JIKA DI HALAMAN LOGIN --}}
    @if(!request()->is('login'))
        <div class="brand-stripe"></div>
        <nav class="navbar navbar-expand-md">
            <div class="container py-3">
                <a class="navbar-brand brand" href="/">Aston Sawarna<span class="dot">.</span></a>
                
                <div class="d-flex flex-wrap align-items-center gap-2">
                    @auth
                        @if (auth()->user()->role === 'tamu')
                            <a class="btn btn-outline-accent btn-sm px-3" href="/">Beranda</a>
                            <a class="btn btn-outline-accent btn-sm px-3" href="/booking">Booking saya</a>
                        @else
                            <a class="btn btn-outline-accent btn-sm px-3" href="/dashboard">Dashboard</a>
                            <a class="btn btn-outline-accent btn-sm px-3" href="/reservasi">Reservasi</a>
                            <a class="btn btn-outline-accent btn-sm px-3" href="/pelanggan">Pelanggan</a>
                            @can('admin')
                                <a class="btn btn-outline-accent btn-sm px-3" href="/kamar">Kamar</a>
                                <a class="btn btn-outline-accent btn-sm px-3" href="/laporan">Laporan</a>
                            @endcan
                        @endif
                        
                        <button id="theme-toggle" class="btn btn-link text-secondary p-0 border-0 shadow-none mx-2" title="Ganti Tema">
                            <i class="bi bi-moon-stars-fill fs-5"></i>
                        </button>

                        <form method="POST" action="/logout" class="mb-0">
                            @csrf
                            <button class="btn btn-outline-accent btn-sm px-3">Keluar</button>
                        </form>
                    @else
                        <button id="theme-toggle" class="btn btn-link text-secondary p-0 border-0 shadow-none me-2" title="Ganti Tema">
                            <i class="bi bi-moon-stars-fill fs-5"></i>
                        </button>
                        <a class="btn btn-outline-accent btn-sm px-3" href="/login">Masuk</a>
                        <a class="btn btn-accent btn-sm px-3" href="/register">Daftar</a>
                    @endauth
                </div>
            </div>
        </nav>
    @endif

    {{-- JIKA DI HALAMAN LOGIN, JANGAN PAKAI CONTAINER BIAR FULL SCREEN --}}
    @if(request()->is('login'))
        <main>
            @yield('content')
        </main>
    @else
        <main class="container py-4">
            @yield('content')
        </main>
    @endif

       {{-- FOOTER: KONTAK & SOSMED --}}
<style>
    .social-icon {
        width: 45px;
        height: 45px;
        background: var(--stone);
        color: var(--wine);
        transition: 0.3s;
    }

    .social-icon:hover {
        background: var(--wine);
        color: #fff;
    }
</style>

 @if(
        !request()->is('dashboard*') && 
        !request()->is('reservasi*') && 
        !request()->is('pelanggan*') && 
        !request()->is('kamar*') && 
        !request()->is('laporan*') &&
        !request()->is('login')
    )

<footer class="container py-5 mt-5 border-top" style="border-color: var(--line) !important;">
    <div class="row align-items-start justify-content-center">

        {{-- Kontak & Alamat --}}
        <div class="col-md-5 text-center mb-4 mb-md-0">
            <h6 class="fw-bold mb-3" style="color: var(--ink);">Hubungi Kami</h6>
            <ul class="list-unstyled text-muted small mb-0">
                <li class="mb-2">
                    <i class="bi bi-geo-alt-fill me-2 text-accent"></i>Jl. Jend. Sudirman No. 123, Lebak
                </li>
                <li class="mb-2">
                    <i class="bi bi-telephone-fill me-2 text-accent"></i>(+62) 881-7449-240
                </li>
                <li>
                    <i class="bi bi-envelope-fill me-2 text-accent"></i>info@astonsawarna.com
                </li>
            </ul>
        </div>

        {{-- Sosial Media --}}
        <div class="col-md-5 text-center">
            <h6 class="fw-bold mb-3" style="color: var(--ink);">Ikuti Kami</h6>
            <div class="d-flex justify-content-center gap-3">
                <a href="https://instagram.com/donyhrmwn" target="_blank" rel="noopener noreferrer"
                   class="social-icon d-flex align-items-center justify-content-center rounded-circle text-decoration-none"
                   title="Instagram" aria-label="Instagram">
                    <i class="bi bi-instagram fs-5"></i>
                </a>

                <a href="https://wa.me/628817449240" target="_blank" rel="noopener noreferrer"
                   class="social-icon d-flex align-items-center justify-content-center rounded-circle text-decoration-none"
                   title="WhatsApp" aria-label="WhatsApp">
                    <i class="bi bi-whatsapp fs-5"></i>
                </a>

                {{-- Ganti # dengan URL Facebook --}}
                <a href="#" target="_blank" rel="noopener noreferrer"
                   class="social-icon d-flex align-items-center justify-content-center rounded-circle text-decoration-none"
                   title="Facebook" aria-label="Facebook">
                    <i class="bi bi-facebook fs-5"></i>
                </a>
            </div>
        </div>
    </div>
    {{-- Copyright --}}
    <div class="border-top mt-5 pt-4 text-center text-muted small" style="border-color: var(--line) !important;">
        &copy; {{ date('Y') }} Aston Sawarna Villa. All rights reserved.
    </div>
</footer>
  @endif

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <!-- SCRIPT DARK MODE TOGGLE -->
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const toggleBtn = document.getElementById('theme-toggle');
            const htmlElement = document.documentElement;
            
            const updateIcon = (theme) => {
                if (!toggleBtn) return;
                const icon = toggleBtn.querySelector('i');
                if (theme === 'dark') {
                    icon.className = 'bi bi-sun-fill fs-5 text-warning'; 
                } else {
                    icon.className = 'bi bi-moon-stars-fill fs-5 text-secondary'; 
                }
            };

            updateIcon(htmlElement.getAttribute('data-bs-theme'));

            if(toggleBtn) {
                toggleBtn.addEventListener('click', () => {
                    const currentTheme = htmlElement.getAttribute('data-bs-theme');
                    const newTheme = currentTheme === 'dark' ? 'light' : 'dark';
                    htmlElement.setAttribute('data-bs-theme', newTheme);
                    localStorage.setItem('theme', newTheme); 
                    updateIcon(newTheme);
                });
            }
        });
    </script>
</body>
</html>
