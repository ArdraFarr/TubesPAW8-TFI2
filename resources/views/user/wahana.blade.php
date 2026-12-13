<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Wahana &amp; Fasilitas | The Forest Island Purwokerto</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #FFFFFF;
            color: #1D2024;
            overflow-x: hidden;
        }

        /* Navbar Sesuai Desain */
        .navbar-forest {
            background-color: #FFFFFF;
            border-bottom: 1px solid #F1F3F2;
            padding: 14px 0;
        }
        .brand-title {
            font-weight: 800;
            font-size: 1.08rem;
            color: #163A28;
            line-height: 1.15;
            letter-spacing: -0.01em;
        }
        .brand-subtitle {
            font-weight: 700;
            font-size: 0.62rem;
            color: #6B7280;
            letter-spacing: 0.08em;
            text-transform: uppercase;
        }
        .nav-link-forest {
            color: #1D2024 !important;
            font-weight: 600;
            font-size: 0.9rem;
            padding: 8px 14px !important;
            transition: color 0.2s ease;
        }
        .nav-link-forest:hover,
        .nav-link-forest.active {
            color: #38B27B !important;
            font-weight: 700;
        }
        .btn-login-admin-pill {
            background-color: #FFFFFF;
            color: #1D2024 !important;
            font-weight: 700;
            font-size: 0.76rem;
            letter-spacing: 0.03em;
            padding: 10px 22px;
            border-radius: 999px;
            border: 1.5px solid #CBE7D8;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            transition: all 0.2s ease;
        }
        .btn-login-admin-pill:hover {
            background-color: #F2FAF6;
            border-color: #38B27B;
            color: #163A28 !important;
        }
        .btn-whatsapp-pill {
            background-color: #38B27B;
            color: #FFFFFF !important;
            font-weight: 700;
            font-size: 0.76rem;
            letter-spacing: 0.03em;
            padding: 10px 20px;
            border-radius: 999px;
            border: 1.5px solid #38B27B;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            text-decoration: none;
            transition: background-color 0.2s ease, transform 0.15s ease;
        }
        .btn-whatsapp-pill:hover {
            background-color: #2E9B6A;
            border-color: #2E9B6A;
            transform: translateY(-1px);
        }

        /* Section Utama Wahana */
        .wahana-section {
            padding: 64px 0 92px;
            background-color: #FFFFFF;
        }
        .section-heading {
            color: #163A28;
            font-weight: 800;
            font-size: clamp(1.85rem, 3.2vw, 2.45rem);
            letter-spacing: -0.025em;
            margin-bottom: 10px;
        }
        .section-subheading {
            color: #586169;
            font-weight: 500;
            font-size: 1rem;
            margin-bottom: 0;
        }

        /* Kartu Wahana Horizontal Sesuai Gambar */
        .wahana-card {
            background-color: #F7F8F7;
            border-radius: 24px;
            padding: 26px;
            height: 100%;
            display: flex;
            align-items: flex-start;
            gap: 24px;
            border: 1px solid #EFF2F0;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }
        .wahana-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 28px rgba(22, 58, 40, 0.06);
        }
        .wahana-thumb {
            width: 124px;
            height: 124px;
            border-radius: 18px;
            overflow: hidden;
            flex-shrink: 0;
            background-color: #E8F8F0;
        }
        .wahana-thumb img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        .wahana-title {
            font-weight: 800;
            font-size: 1.15rem;
            color: #1D2024;
            margin-bottom: 4px;
            letter-spacing: -0.01em;
        }
        .wahana-tagline {
            font-weight: 700;
            font-size: 0.72rem;
            color: #38B27B;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            margin-bottom: 10px;
        }
        .wahana-desc {
            font-weight: 500;
            font-size: 0.875rem;
            color: #586169;
            line-height: 1.6;
            margin-bottom: 16px;
        }
        .wahana-tags {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 8px;
            font-size: 0.76rem;
            font-weight: 600;
            color: #586169;
        }
        .wahana-tag-item {
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }
        .wahana-tag-item i {
            color: #38B27B;
            font-size: 0.82rem;
        }
        .wahana-tag-dot {
            color: #9CA3AF;
            font-weight: 700;
        }

        /* Footer Sesuai Desain */
        .footer-forest {
            background-color: #163A28;
            color: #E5ECE8;
            padding: 64px 0 32px;
            margin-top: auto;
        }
        .footer-heading {
            color: #FFFFFF;
            font-weight: 800;
            font-size: 0.8rem;
            letter-spacing: 0.05em;
            text-transform: uppercase;
            margin-bottom: 18px;
        }
        .footer-text {
            color: #C7D4CD;
            font-size: 0.86rem;
            line-height: 1.65;
        }
        .footer-link {
            display: block;
            color: #C7D4CD;
            text-decoration: none;
            font-size: 0.86rem;
            margin-bottom: 10px;
            transition: color 0.2s ease;
        }
        .footer-link:hover {
            color: #38B27B;
        }
        .footer-social {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: #C7D4CD;
            text-decoration: none;
            font-size: 0.86rem;
            margin-bottom: 10px;
            transition: color 0.2s ease;
        }
        .footer-social:hover {
            color: #38B27B;
        }
        .footer-bottom {
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            margin-top: 44px;
            padding-top: 24px;
            text-align: center;
            color: #8EA398;
            font-size: 0.8rem;
        }

        @media (max-width: 575.98px) {
            .wahana-card {
                flex-direction: column;
                padding: 20px;
            }
            .wahana-thumb {
                width: 100%;
                height: 180px;
            }
        }
    </style>
</head>
<body class="d-flex flex-column min-vh-100">

    {{-- Navbar Atas --}}
    <nav class="navbar navbar-expand-lg navbar-forest sticky-top">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center gap-2 text-decoration-none" href="{{ url('/') }}">
                <img src="{{ asset('images/logo.png') }}" alt="Logo The Forest Island" style="height: 36px; width: auto;" onerror="this.style.display='none'">
                <div>
                    <div class="brand-title">The Forest Island</div>
                    <div class="brand-subtitle">PURWOKERTO</div>
                </div>
            </a>

            <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#navbarForest" aria-controls="navbarForest" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarForest">
                <ul class="navbar-nav mx-auto align-items-lg-center gap-lg-2 my-3 my-lg-0">
                    <li class="nav-item">
                        <a class="nav-link nav-link-forest" href="{{ url('/') }}">Beranda</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link nav-link-forest active" href="{{ route('wahana.public') }}">Wahana</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link nav-link-forest" href="{{ \Illuminate\Support\Facades\Route::has('promo.public') ? route('promo.public') : url('/#promo') }}">Promo</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link nav-link-forest" href="{{ \Illuminate\Support\Facades\Route::has('galeri.public') ? route('galeri.public') : url('/#galeri') }}">Galeri</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link nav-link-forest" href="{{ url('/#lokasi') }}">Lokasi &amp; Jam Buka</a>
                    </li>
                </ul>

                <div class="d-flex flex-wrap align-items-center gap-2">
                    <a href="{{ \Illuminate\Support\Facades\Route::has('login') ? route('login') : url('/admin/login') }}" class="btn-login-admin-pill">
                        LOGIN ADMIN
                    </a>
                    <a href="https://wa.me/6281234567890?text=Halo%20Admin%20The%20Forest%20Island%20Purwokerto,%20saya%20ingin%20bertanya%20mengenai%20wahana%20dan%20tiket%20masuk." target="_blank" rel="noopener" class="btn-whatsapp-pill">
                        <i class="bi bi-whatsapp fs-6"></i>
                        <span>HUBUNGI KAMI</span>
                    </a>
                </div>
            </div>
        </div>
    </nav>

    {{-- Section Utama: Alasan Kamu Harus Berkunjung --}}
    <main class="flex-grow-1">
        <section class="wahana-section">
            <div class="container">
                <div class="text-center mx-auto mb-5" style="max-width: 680px;">
                    <h1 class="section-heading">Alasan Kamu Harus Berkunjung</h1>
                    <p class="section-subheading">Jelajahi berbagai keseruan dan fasilitas favorit di sini.</p>
                </div>

                @if ($wahanas->isEmpty())
                    <div class="text-center p-5 rounded-4 mx-auto" style="max-width: 560px; background-color: #F7F8F7; border: 1px solid #EFF2F0;">
                        <i class="bi bi-tree fs-2 mb-2 d-block" style="color: #38B27B;"></i>
                        <h2 class="fw-bold h5 mb-1" style="color: #163A28;">Data Wahana &amp; Fasilitas Belum Tersedia</h2>
                        <p class="mb-0 small" style="color: #586169;">Informasi wahana permainan dan fasilitas penunjang akan segera diperbarui oleh pengelola.</p>
                    </div>
                @else
                    <div class="row g-4">
                        @foreach ($wahanas as $wahana)
                            <div class="col-12 col-lg-6">
                                <article class="wahana-card">
                                    <div class="wahana-thumb">
                                        <img src="{{ $wahana->foto_url }}" alt="{{ $wahana->judul }}">
                                    </div>

                                    <div class="flex-grow-1">
                                        <h2 class="wahana-title">{{ $wahana->judul }}</h2>

                                        @if ($wahana->tagline)
                                            <div class="wahana-tagline">{{ $wahana->tagline }}</div>
                                        @endif

                                        <p class="wahana-desc">{{ $wahana->deskripsi }}</p>

                                        @if (count($wahana->tags_list) > 0)
                                            <div class="wahana-tags">
                                                @foreach ($wahana->tags_list as $tagIndex => $tag)
                                                    @if ($tagIndex > 0)
                                                        <span class="wahana-tag-dot">&bull;</span>
                                                    @endif
                                                    <span class="wahana-tag-item">
                                                        <i class="bi bi-stars"></i>
                                                        <span>{{ $tag }}</span>
                                                    </span>
                                                @endforeach
                                            </div>
                                        @endif
                                    </div>
                                </article>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </section>
    </main>

    {{-- Footer 4 Kolom Sesuai Desain --}}
    <footer class="footer-forest">
        <div class="container">
            <div class="row g-4 justify-content-between">
                {{-- Kolom 1: Brand & Jam Operasional --}}
                <div class="col-12 col-lg-4">
                    <div class="d-flex align-items-center gap-2 mb-3">
                        <img src="{{ asset('images/logo.png') }}" alt="Logo The Forest Island" style="height: 36px; width: auto; background: #FFFFFF; border-radius: 50%; padding: 2px;" onerror="this.style.display='none'">
                        <span class="fw-extrabold text-white" style="font-size: 1.15rem; letter-spacing: -0.01em;">The Forest Island</span>
                    </div>
                    <p class="footer-text mb-3">
                        Destinasi wisata kolam renang alami bernuansa pegunungan sejuk dengan pemandangan hutan yang asri dan memukau.
                    </p>
                    <div class="d-flex align-items-start gap-2" style="font-size: 0.84rem; color: #FFFFFF; font-weight: 600;">
                        <span class="rounded-circle mt-1 flex-shrink-0" style="width: 9px; height: 9px; background-color: #38B27B;"></span>
                        <div>
                            <div>Buka Setiap Hari: 07.00 - 16.00 WIB</div>
                            <div style="color: #C7D4CD; font-weight: 500;">Jumat Tutup</div>
                        </div>
                    </div>
                </div>

                {{-- Kolom 2: Tautan Cepat --}}
                <div class="col-6 col-md-4 col-lg-2">
                    <h3 class="footer-heading">TAUTAN CEPAT</h3>
                    <a href="{{ url('/') }}" class="footer-link">Beranda</a>
                    <a href="{{ route('wahana.public') }}" class="footer-link">Wahana &amp; Fasilitas</a>
                    <a href="{{ \Illuminate\Support\Facades\Route::has('promo.public') ? route('promo.public') : url('/#promo') }}" class="footer-link">Promo Tiket</a>
                    <a href="{{ url('/#lokasi') }}" class="footer-link">Lokasi &amp; Jam Buka</a>
                    <a href="{{ \Illuminate\Support\Facades\Route::has('galeri.public') ? route('galeri.public') : url('/#galeri') }}" class="footer-link">Galeri</a>
                </div>

                {{-- Kolom 3: Sosial Media --}}
                <div class="col-6 col-md-4 col-lg-3">
                    <h3 class="footer-heading">SOSIAL MEDIA</h3>
                    <div>
                        <a href="https://instagram.com/theforestisland" target="_blank" rel="noopener" class="footer-social">
                            <i class="bi bi-instagram"></i>
                            <span>Instagram (@theforestisland)</span>
                        </a>
                    </div>
                    <div>
                        <a href="https://www.tiktok.com/@the_forest_island" target="_blank" rel="noopener" class="footer-social">
                            <i class="bi bi-tiktok"></i>
                            <span>TikTok (@the_forest_island)</span>
                        </a>
                    </div>
                </div>

                {{-- Kolom 4: Alamat & Reservasi --}}
                <div class="col-12 col-md-4 col-lg-3">
                    <h3 class="footer-heading">ALAMAT &amp; RESERVASI</h3>
                    <p class="footer-text mb-3">
                        Jl. Raya Baturaden No. Km. 6, Dusun I Pandak, Pandak, Kec. Baturaden, Kabupaten Banyumas, Jawa Tengah 53151
                    </p>
                    <a href="https://wa.me/6281234567890?text=Halo%20Admin%20The%20Forest%20Island%20Purwokerto,%20saya%20ingin%20melakukan%20reservasi." target="_blank" rel="noopener" class="btn-whatsapp-pill">
                        <i class="bi bi-whatsapp fs-6"></i>
                        <span>HUBUNGI KAMI VIA WHATSAPP</span>
                    </a>
                </div>
            </div>

            <div class="footer-bottom">
                &copy; 2026 TheForestIsland. Seluruh Hak Cipta Dilindungi.
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>