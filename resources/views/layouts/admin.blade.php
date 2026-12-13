<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin CMS — The Forest Island Purwokerto')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root {
            --tfi-darkest: #0B2419;
            --tfi-dark: #143826;
            --tfi-active: #143826;
            --tfi-accent: #4CAB7B;
            --tfi-green: #60D59B;
            --tfi-mint: #E8F8F0;
            --tfi-bg: #F8F9FA;
            --tfi-border: #EDF2EF;
            --tfi-text: #1D2024;
            --tfi-muted: #586169;
        }
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-weight: 500;
            background-color: var(--tfi-bg);
            color: var(--tfi-text);
            overflow-x: hidden;
        }

        /* Hierarki Tipografi sesuai Panduan Desain */
        h1, h2, h3, .fw-extrabold {
            font-weight: 800 !important;
            letter-spacing: -0.02em;
        }
        h4, h5, h6 {
            font-weight: 700;
        }
        .text-muted {
            color: var(--tfi-muted) !important;
        }

        .cms-wrapper {
            display: flex;
            min-height: 100vh;
        }
        .cms-sidebar {
            width: 260px;
            background-color: #FFFFFF;
            border-right: 1px solid var(--tfi-border);
            display: flex;
            flex-direction: column;
            flex-shrink: 0;
        }
        .cms-brand {
            padding: 1.25rem 1.25rem 1rem;
            border-bottom: 1px solid var(--tfi-border);
        }
        .cms-logo-box {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background-color: var(--tfi-mint);
            color: var(--tfi-dark);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            flex-shrink: 0;
        }
        .cms-nav-label {
            font-size: 0.68rem;
            font-weight: 700;
            letter-spacing: 0.08em;
            color: #798590;
            text-transform: uppercase;
            padding: 1rem 0.75rem 0.4rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .badge-modular {
            background-color: var(--tfi-accent);
            color: #FFFFFF;
            font-size: 0.62rem;
            font-weight: 700;
            padding: 0.2rem 0.55rem;
            border-radius: 999px;
            text-transform: none;
            letter-spacing: 0;
        }
        .cms-sidebar .nav-link {
            color: var(--tfi-muted);
            font-size: 0.88rem;
            font-weight: 500;
            border-radius: 10px;
            padding: 0.65rem 0.9rem;
            margin-bottom: 0.2rem;
            display: flex;
            align-items: center;
            gap: 0.65rem;
            transition: all 0.15s ease;
        }
        .cms-sidebar .nav-link:hover {
            background-color: var(--tfi-mint);
            color: var(--tfi-dark);
        }
        .cms-sidebar .nav-link.active {
            background-color: var(--tfi-active);
            color: #FFFFFF;
            font-weight: 700;
        }
        .cms-sidebar-footer {
            padding: 1rem;
            border-top: 1px solid var(--tfi-border);
            background-color: var(--tfi-bg);
        }
        .cms-profile-card {
            background-color: #FFFFFF;
            border: 1px solid var(--tfi-border);
            border-radius: 12px;
            padding: 0.65rem 0.8rem;
        }
        .cms-main {
            flex: 1;
            display: flex;
            flex-direction: column;
            min-width: 0;
        }
        .cms-topbar {
            background-color: #FFFFFF;
            border-bottom: 1px solid var(--tfi-border);
            padding: 0.9rem 1.75rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
        }
        .status-pill {
            background-color: var(--tfi-mint);
            color: var(--tfi-dark);
            font-size: 0.76rem;
            font-weight: 700;
            padding: 0.32rem 0.8rem;
            border-radius: 999px;
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
        }
        .avatar-circle {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background-color: #CBFCE3;
            color: var(--tfi-dark);
            font-weight: 800;
            font-size: 0.82rem;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        .btn-forest-dark {
            background-color: var(--tfi-dark);
            color: #FFFFFF;
            border: none;
            border-radius: 10px;
            font-weight: 700;
            font-size: 0.86rem;
        }
        .btn-forest-dark:hover {
            background-color: var(--tfi-darkest);
            color: #FFFFFF;
        }
    </style>
    @stack('styles')
</head>
<body>
    @php
        $user = auth()->user();
        $initials = 'AD';
        if ($user && $user->name) {
            $parts = preg_split('/\s+/', trim($user->name));
            $initials = strtoupper(substr($parts[0], 0, 1) . (isset($parts[1]) ? substr($parts[1], 0, 1) : ''));
        }
    @endphp

    <div class="cms-wrapper">
        <aside class="cms-sidebar">
            <div class="cms-brand">
                <a href="{{ Route::has('admin.dashboard') ? route('admin.dashboard') : url('/admin/dashboard') }}"
                   class="d-flex align-items-center gap-2 text-decoration-none">
                    <span class="cms-logo-box">
                        @if (file_exists(public_path('images/logo.png')))
                            <img src="{{ asset('images/logo.png') }}" alt="Logo" class="w-100 h-100 object-fit-cover">
                        @else
                            <i class="bi bi-tree-fill fs-5"></i>
                        @endif
                    </span>
                    <div>
                        <div class="fw-bold text-dark lh-sm" style="font-size: 0.92rem;">The Forest Island</div>
                        <div class="text-muted" style="font-size: 0.7rem;">Purwokerto CMS</div>
                    </div>
                </a>
            </div>

            <div class="px-3 py-2 flex-grow-1">
                <div class="cms-nav-label">Utama</div>
                <ul class="nav flex-column">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('admin/dashboard') ? 'active' : '' }}"
                           href="{{ Route::has('admin.dashboard') ? route('admin.dashboard') : url('/admin/dashboard') }}">
                            <i class="bi bi-grid"></i> Dashboard
                        </a>
                    </li>
                </ul>

                <div class="cms-nav-label">
                    <span>Konten Web</span>
                    <span class="badge-modular">Modular</span>
                </div>
                <ul class="nav flex-column">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('admin/promo*') ? 'active' : '' }}"
                           href="{{ Route::has('admin.promo.index') ? route('admin.promo.index') : url('/admin/promo') }}">
                            <i class="bi bi-ticket-perforated"></i> Tiket &amp; Promo
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('admin/galleries*') ? 'active' : '' }}"
                           href="{{ Route::has('admin.galleries.index') ? route('admin.galleries.index') : url('/admin/galleries') }}">
                            <i class="bi bi-images"></i> Galeri Foto
                        </a>
                    </li>
                </ul>

                <div class="cms-nav-label">Operasional</div>
                <ul class="nav flex-column">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('admin/wahana*') ? 'active' : '' }}"
                           href="{{ Route::has('admin.wahana.index') ? route('admin.wahana.index') : url('/admin/wahana') }}">
                            <i class="bi bi-water"></i> Wahana &amp; Fasilitas
                        </a>
                    </li>

                    @if ($user && $user->role === 'Super Admin')
                        <li class="nav-item">
                            <a class="nav-link {{ request()->is('admin/users*') ? 'active' : '' }}"
                               href="{{ Route::has('admin.users.index') ? route('admin.users.index') : url('/admin/users') }}">
                                <i class="bi bi-gear"></i> Manajemen Admin
                            </a>
                        </li>
                    @endif
                </ul>
            </div>

            <div class="cms-sidebar-footer">
                <div class="cms-profile-card d-flex align-items-center justify-content-between gap-2 mb-2">
                    <div class="d-flex align-items-center gap-2 min-w-0">
                        <span class="avatar-circle text-white" style="width: 32px; height: 32px; font-size: 0.75rem; background-color: #0B2419;">
                            <i class="bi bi-person"></i>
                        </span>
                        <div class="min-w-0 lh-sm">
                            <div class="fw-bold text-truncate" style="font-size: 0.8rem;">{{ $user->name ?? 'Admin Forest' }}</div>
                            <div class="d-flex align-items-center gap-1" style="font-size: 0.7rem; color: #38825D;">
                                <span class="rounded-circle" style="width: 6px; height: 6px; background-color: #60D59B;"></span>
                                Online
                            </div>
                        </div>
                    </div>
                    @if (Route::has('logout'))
                        <form action="{{ route('logout') }}" method="POST" class="m-0">
                            @csrf
                            <button type="submit" class="btn btn-link text-secondary p-1" title="Keluar">
                                <i class="bi bi-box-arrow-right fs-6"></i>
                            </button>
                        </form>
                    @endif
                </div>

                <div class="d-flex align-items-center justify-content-between px-2 pt-1" style="font-size: 0.74rem;">
                    <span class="text-muted"><i class="bi bi-patch-check me-1" style="color: #4CAB7B;"></i>v1.4 Live Mode</span>
                    <a href="{{ url('/') }}" target="_blank" class="fw-bold text-decoration-none" style="color: #143826;">Pratinjau</a>
                </div>
            </div>
        </aside>

        <div class="cms-main">
            <header class="cms-topbar">
                <div class="small text-muted d-flex align-items-center gap-2">
                    <i class="bi bi-grid-1x2"></i>
                    <span>CMS</span>
                    <span>&rsaquo;</span>
                    <span class="fw-bold text-dark">@yield('breadcrumb', 'The Forest Island Purwokerto')</span>
                </div>

                <div class="d-flex align-items-center gap-3">
                    <span class="status-pill d-none d-md-inline-flex">
                        <span class="rounded-circle" style="width: 7px; height: 7px; background-color: #60D59B;"></span>
                        Sistem Aktif
                    </span>

                    @if ($user)
                        <div class="d-flex align-items-center gap-2">
                            <div class="text-end lh-sm">
                                <div class="fw-bold" style="font-size: 0.84rem;">{{ $user->name }}</div>
                                <div class="text-muted" style="font-size: 0.72rem;">{{ $user->role }}</div>
                            </div>
                            <span class="avatar-circle">{{ $initials }}</span>
                        </div>
                    @endif
                </div>
            </header>

            <main class="p-4">
                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm small" role="alert">
                        <i class="bi bi-check-circle-fill me-1"></i> {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @if (session('error'))
                    <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm small" role="alert">
                        <i class="bi bi-exclamation-triangle-fill me-1"></i> {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>