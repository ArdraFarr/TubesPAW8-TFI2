<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin CMS — The Forest Island')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root {
            --sidebar-bg: #1b4332;
            --sidebar-hover: #2d6a4f;
        }
        body {
            background-color: #f3f6f4;
            overflow-x: hidden;
        }
        .admin-wrapper {
            display: flex;
            min-height: 100vh;
        }
        .admin-sidebar {
            width: 260px;
            background-color: var(--sidebar-bg);
            color: #fff;
            flex-shrink: 0;
        }
        .admin-sidebar .nav-link {
            color: #d8f3dc;
            border-radius: 0.5rem;
            padding: 0.65rem 0.9rem;
            margin-bottom: 0.25rem;
            display: flex;
            align-items: center;
            gap: 0.65rem;
        }
        .admin-sidebar .nav-link:hover,
        .admin-sidebar .nav-link.active {
            background-color: var(--sidebar-hover);
            color: #fff;
            font-weight: 600;
        }
        .admin-content {
            flex: 1;
            display: flex;
            flex-direction: column;
            min-width: 0;
        }
    </style>
    @stack('styles')
</head>
<body>
    <div class="admin-wrapper">
        <aside class="admin-sidebar p-3 d-flex flex-column">
            <a href="{{ Route::has('admin.dashboard') ? route('admin.dashboard') : url('/admin/dashboard') }}"
               class="text-white text-decoration-none d-flex align-items-center gap-2 pb-3 mb-3 border-bottom border-success">
                <i class="bi bi-tree-fill fs-4"></i>
                <div>
                    <div class="fw-bold lh-sm">Forest Island</div>
                    <small class="text-white-50">Admin CMS</small>
                </div>
            </a>

            <ul class="nav flex-column flex-grow-1">
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('admin/dashboard') ? 'active' : '' }}"
                       href="{{ Route::has('admin.dashboard') ? route('admin.dashboard') : url('/admin/dashboard') }}">
                        <i class="bi bi-speedometer2"></i> Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('admin/wahana*') ? 'active' : '' }}"
                       href="{{ Route::has('admin.wahana.index') ? route('admin.wahana.index') : url('/admin/wahana') }}">
                        <i class="bi bi-water"></i> Wahana & Fasilitas
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('admin/galleries*') ? 'active' : '' }}"
                       href="{{ Route::has('admin.galleries.index') ? route('admin.galleries.index') : url('/admin/galleries') }}">
                        <i class="bi bi-images"></i> Galeri Foto
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('admin/promo*') ? 'active' : '' }}"
                       href="{{ Route::has('admin.promo.index') ? route('admin.promo.index') : url('/admin/promo') }}">
                        <i class="bi bi-ticket-perforated"></i> Tiket & Promo
                    </a>
                </li>

                @if (auth()->check() && auth()->user()->role === 'Super Admin')
                    <li class="nav-item mt-2 pt-2 border-top border-success">
                        <a class="nav-link {{ request()->is('admin/users*') ? 'active' : '' }}"
                           href="{{ Route::has('admin.users.index') ? route('admin.users.index') : url('/admin/users') }}">
                            <i class="bi bi-people-fill"></i> Manajemen Admin
                        </a>
                    </li>
                @endif
            </ul>

            <div class="pt-3 border-top border-success">
                <a href="{{ url('/') }}" target="_blank" class="nav-link small">
                    <i class="bi bi-box-arrow-up-right"></i> Lihat Halaman Publik
                </a>
            </div>
        </aside>

        <div class="admin-content">
            <header class="bg-white border-bottom px-4 py-3 d-flex justify-content-between align-items-center">
                <h5 class="mb-0 fw-semibold">@yield('page-title', 'Dashboard')</h5>
                <div class="d-flex align-items-center gap-3">
                    @auth
                        <div class="text-end lh-sm">
                            <div class="fw-semibold small">{{ auth()->user()->name }}</div>
                            <span class="badge {{ auth()->user()->role === 'Super Admin' ? 'bg-success' : 'bg-secondary' }}">
                                {{ auth()->user()->role }}
                            </span>
                        </div>
                        @if (Route::has('logout'))
                            <form action="{{ route('logout') }}" method="POST" class="m-0">
                                @csrf
                                <button type="submit" class="btn btn-outline-danger btn-sm">
                                    <i class="bi bi-box-arrow-right me-1"></i> Keluar
                                </button>
                            </form>
                        @endif
                    @endauth
                </div>
            </header>

            <main class="p-4">
                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @if (session('error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        {{ session('error') }}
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