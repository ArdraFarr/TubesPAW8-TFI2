<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'The Forest Island Purwokerto')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root {
            --forest-dark: #1b4332;
            --forest-main: #2d6a4f;
            --forest-accent: #40916c;
            --forest-soft: #f4f8f5;
        }
        body {
            background-color: var(--forest-soft);
            color: #1f2937;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        main { flex: 1; }
        .navbar-forest {
            background-color: var(--forest-dark);
        }
        .btn-forest {
            background-color: var(--forest-main);
            color: #fff;
            border: none;
        }
        .btn-forest:hover {
            background-color: var(--forest-dark);
            color: #fff;
        }
        footer {
            background-color: var(--forest-dark);
            color: #d8f3dc;
        }
    </style>
    @stack('styles')
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark navbar-forest sticky-top shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold d-flex align-items-center gap-2" href="{{ url('/') }}">
                <i class="bi bi-tree-fill text-success-emphasis"></i>
                <span>The Forest Island</span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#publicNavbar">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="publicNavbar">
                <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-2">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('/') ? 'active fw-semibold' : '' }}" href="{{ url('/') }}">Beranda</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('wahana*') ? 'active fw-semibold' : '' }}" href="{{ Route::has('wahana.public') ? route('wahana.public') : url('/wahana') }}">Wahana & Fasilitas</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('galeri*') ? 'active fw-semibold' : '' }}" href="{{ Route::has('galeri.index') ? route('galeri.index') : url('/galeri') }}">Galeri</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('tiket-promo*') || request()->is('promo*') ? 'active fw-semibold' : '' }}" href="{{ Route::has('tiket-promo') ? route('tiket-promo') : url('/tiket-promo') }}">Tiket & Promo</a>
                    </li>
                    <li class="nav-item ms-lg-2">
                        <a class="btn btn-outline-light btn-sm px-3" href="{{ Route::has('login') ? route('login') : url('/admin/login') }}">
                            <i class="bi bi-person-lock me-1"></i> Admin
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <main>
        @yield('content')
    </main>

    <footer class="py-4 mt-5">
        <div class="container">
            <div class="row gy-3 align-items-center">
                <div class="col-md-6">
                    <h6 class="fw-bold text-white mb-1">The Forest Island Purwokerto</h6>
                    <p class="small mb-0">Wisata Air Pegunungan Alami & Rekreasi Keluarga — Baturraden, Purwokerto.</p>
                </div>
                <div class="col-md-6 text-md-end small">
                    <p class="mb-0">&copy; {{ date('Y') }} The Forest Island Purwokerto. Kelompok 8 PAW.</p>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>