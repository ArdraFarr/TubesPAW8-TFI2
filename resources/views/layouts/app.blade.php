<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'The Forest Island Purwokerto')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root {
            --tfi-dark: #14422c;
            --tfi-primary: #1b4d34;
            --tfi-green: #25c26e;
            --tfi-green-hover: #1ea85e;
            --tfi-soft: #f5f9f6;
            --tfi-text: #1c2e24;
            --tfi-muted: #5c6f64;
        }
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #ffffff;
            color: var(--tfi-text);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        main { flex: 1; }

        .navbar-tfi {
            background-color: #ffffff;
            border-bottom: 1px solid #e9f0eb;
            padding: 0.85rem 0;
        }
        .brand-logo-circle {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            background-color: #e9f7ef;
            color: var(--tfi-dark);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
            overflow: hidden;
            flex-shrink: 0;
        }
        .brand-title {
            font-weight: 800;
            font-size: 0.98rem;
            color: var(--tfi-dark);
            line-height: 1.1;
        }
        .brand-sub {
            font-size: 0.65rem;
            font-weight: 700;
            letter-spacing: 0.08em;
            color: var(--tfi-muted);
        }
        .navbar-tfi .nav-link {
            color: #374b40;
            font-weight: 500;
            font-size: 0.9rem;
            padding: 0.5rem 0.85rem !important;
        }
        .navbar-tfi .nav-link:hover,
        .navbar-tfi .nav-link.active {
            color: var(--tfi-dark);
            font-weight: 700;
        }
        .btn-login-pill {
            border: 1.5px solid #cde6d7;
            color: #1f8a50;
            background-color: #ffffff;
            border-radius: 999px;
            font-size: 0.76rem;
            font-weight: 700;
            letter-spacing: 0.03em;
            padding: 0.5rem 1.15rem;
        }
        .btn-login-pill:hover {
            background-color: #eef9f2;
            border-color: var(--tfi-green);
            color: var(--tfi-dark);
        }
        .btn-wa-pill {
            background-color: var(--tfi-green);
            color: #ffffff;
            border: none;
            border-radius: 999px;
            font-size: 0.76rem;
            font-weight: 700;
            letter-spacing: 0.03em;
            padding: 0.55rem 1.25rem;
        }
        .btn-wa-pill:hover {
            background-color: var(--tfi-green-hover);
            color: #ffffff;
        }
        .btn-forest-dark {
            background-color: var(--tfi-primary);
            color: #ffffff;
            border: none;
            border-radius: 10px;
            font-weight: 600;
            font-size: 0.88rem;
            padding: 0.62rem 1.25rem;
        }
        .btn-forest-dark:hover {
            background-color: var(--tfi-dark);
            color: #ffffff;
        }
        .btn-forest-outline {
            background-color: #ffffff;
            color: var(--tfi-dark);
            border: 1px solid #d5e2da;
            border-radius: 10px;
            font-weight: 600;
            font-size: 0.88rem;
            padding: 0.62rem 1.25rem;
        }
        .btn-forest-outline:hover {
            background-color: var(--tfi-soft);
            color: var(--tfi-dark);
        }

        .footer-tfi {
            background-color: var(--tfi-dark);
            color: #d8ebe0;
            padding: 3.5rem 0 1.75rem;
        }
        .footer-tfi .footer-heading {
            font-size: 0.78rem;
            font-weight: 700;
            letter-spacing: 0.06em;
            text-transform: uppercase;
            color: #ffffff;
            margin-bottom: 1rem;
        }
        .footer-tfi a.footer-link {
            color: #c5dfd0;
            text-decoration: none;
            font-size: 0.86rem;
            display: block;
            margin-bottom: 0.5rem;
        }
        .footer-tfi a.footer-link:hover {
            color: #ffffff;
        }
        .footer-divider {
            border-color: rgba(255, 255, 255, 0.12);
        }
    </style>
    @stack('styles')
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-tfi sticky-top">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center gap-2 text-decoration-none" href="{{ url('/') }}">
                <span class="brand-logo-circle">
                    @if (file_exists(public_path('images/logo.png')))
                        <img src="{{ asset('images/logo.png') }}" alt="Logo" class="w-100 h-100 object-fit-cover">
                    @else
                        <i class="bi bi-tree-fill"></i>
                    @endif
                </span>
                <div>
                    <div class="brand-title">The Forest Island</div>
                    <div class="brand-sub">PURWOKERTO</div>
                </div>
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#publicNavbar">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="publicNavbar">
                <ul class="navbar-nav mx-auto align-items-lg-center">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('/') ? 'active' : '' }}" href="{{ url('/') }}">Beranda</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('wahana*') ? 'active' : '' }}" href="{{ Route::has('wahana.public') ? route('wahana.public') : url('/wahana') }}">Wahana</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('tiket-promo*') || request()->is('promo*') ? 'active' : '' }}" href="{{ Route::has('tiket-promo') ? route('tiket-promo') : url('/tiket-promo') }}">Promo</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('galeri*') ? 'active' : '' }}" href="{{ Route::has('galeri.index') ? route('galeri.index') : url('/galeri') }}">Galeri</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ url('/#lokasi') }}">Lokasi &amp; Jam Buka</a>
                    </li>
                </ul>

                <div class="d-flex align-items-center gap-2 mt-3 mt-lg-0">
                    @if (! request()->is('admin/login'))
                        <a href="{{ Route::has('login') ? route('login') : url('/admin/login') }}" class="btn btn-login-pill">
                            LOGIN ADMIN
                        </a>
                    @endif
                    <a href="https://wa.me/6281234567890?text=Halo%20The%20Forest%20Island%20Purwokerto%2C%20saya%20ingin%20bertanya%20mengenai%20informasi%20dan%20reservasi."
                       target="_blank"
                       class="btn btn-wa-pill">
                        <i class="bi bi-whatsapp me-1"></i> HUBUNGI KAMI
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <main>
        @yield('content')
    </main>

    <footer class="footer-tfi mt-5">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-3 col-md-6">
                    <div class="d-flex align-items-center gap-2 mb-3">
                        <span class="brand-logo-circle bg-white">
                            @if (file_exists(public_path('images/logo.png')))
                                <img src="{{ asset('images/logo.png') }}" alt="Logo" class="w-100 h-100 object-fit-cover">
                            @else
                                <i class="bi bi-tree-fill text-success"></i>
                            @endif
                        </span>
                        <span class="fw-bold text-white fs-6">The Forest Island</span>
                    </div>
                    <p class="small mb-3" style="color: #c5dfd0;">
                        Destinasi wisata kolam renang alami bernuansa pegunungan sejuk dengan pemandangan hutan yang asri dan memukau.
                    </p>
                    <div class="d-flex align-items-start gap-2 small">
                        <span class="rounded-circle mt-1 flex-shrink-0" style="width: 8px; height: 8px; background-color: #25c26e;"></span>
                        <div>
                            <div class="fw-semibold text-white">Buka Setiap Hari: 07.00 – 16.00 WIB</div>
                            <div style="color: #c5dfd0;">Jumat Tutup</div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6">
                    <div class="footer-heading">Tautan Cepat</div>
                    <a href="{{ url('/') }}" class="footer-link">Beranda</a>
                    <a href="{{ Route::has('wahana.public') ? route('wahana.public') : url('/wahana') }}" class="footer-link">Wahana &amp; Fasilitas</a>
                    <a href="{{ Route::has('tiket-promo') ? route('tiket-promo') : url('/tiket-promo') }}" class="footer-link">Promo Tiket</a>
                    <a href="{{ url('/#lokasi') }}" class="footer-link">Lokasi &amp; Jam Buka</a>
                    <a href="{{ Route::has('galeri.index') ? route('galeri.index') : url('/galeri') }}" class="footer-link">Galeri</a>
                </div>

                <div class="col-lg-3 col-md-6">
                    <div class="footer-heading">Sosial Media</div>
                    <a href="https://instagram.com/theforestisland" target="_blank" class="footer-link">
                        <i class="bi bi-instagram me-2"></i>Instagram (@theforestisland)
                    </a>
                    <a href="https://tiktok.com/@the_forest_island" target="_blank" class="footer-link">
                        <i class="bi bi-tiktok me-2"></i>TikTok (@the_forest_island)
                    </a>
                </div>

                <div class="col-lg-3 col-md-6">
                    <div class="footer-heading">Alamat &amp; Reservasi</div>
                    <p class="small mb-3" style="color: #c5dfd0;">
                        Jl. Raya Baturraden No. Km. 6, Dusun I Pandak, Pandak, Kec. Baturraden, Kabupaten Banyumas, Jawa Tengah 53151
                    </p>
                    <a href="https://wa.me/6281234567890?text=Halo%20The%20Forest%20Island%20Purwokerto%2C%20saya%20ingin%20melakukan%20reservasi."
                       target="_blank"
                       class="btn btn-wa-pill rounded-3 w-100 py-2">
                        <i class="bi bi-whatsapp me-1"></i> HUBUNGI KAMI VIA WHATSAPP
                    </a>
                </div>
            </div>

            <hr class="footer-divider my-4">
            <div class="text-center small" style="color: #9dc2ae;">
                &copy; {{ date('Y') }} The Forest Island Purwokerto. Seluruh Hak Cipta Dilindungi.
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>