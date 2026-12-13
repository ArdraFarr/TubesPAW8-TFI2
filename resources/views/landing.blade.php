@extends('layouts.app')

@section('title', 'Beranda — The Forest Island Purwokerto')

@push('styles')
<style>
    .hero-section {
        background: linear-gradient(135deg, rgba(27, 67, 50, 0.92), rgba(45, 106, 79, 0.85)),
                    url('https://images.unsplash.com/photo-1441974231531-c6227db76b6e?auto=format&fit=crop&w=1600&q=80') center/cover no-repeat;
        color: #fff;
        padding: 5.5rem 0;
    }
    .feature-card {
        border: none;
        border-radius: 1rem;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    .feature-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 10px 24px rgba(27, 67, 50, 0.12);
    }
    .icon-circle {
        width: 52px;
        height: 52px;
        border-radius: 50%;
        background-color: #d8f3dc;
        color: #1b4332;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 1.4rem;
    }
</style>
@endpush

@section('content')
<section class="hero-section">
    <div class="container">
        <div class="row align-items-center gy-4">
            <div class="col-lg-7">
                <span class="badge bg-light text-success fw-semibold px-3 py-2 mb-3">
                    <i class="bi bi-geo-alt-fill me-1"></i> Baturraden, Purwokerto
                </span>
                <h1 class="display-5 fw-bold mb-3">
                    Wisata Air Pegunungan Alami &amp; Rekreasi Keluarga
                </h1>
                <p class="lead text-white-50 mb-4">
                    Nikmati segarnya kolam renang mata air pegunungan, taman bunga yang asri,
                    serta fasilitas keluarga yang nyaman di The Forest Island Purwokerto.
                </p>
                <div class="d-flex flex-wrap gap-2">
                    <a href="{{ Route::has('tiket-promo') ? route('tiket-promo') : url('/tiket-promo') }}" class="btn btn-light text-success fw-semibold px-4 py-2">
                        <i class="bi bi-ticket-perforated me-1"></i> Lihat Tiket &amp; Promo
                    </a>
                    <a href="https://wa.me/6281234567890?text=Halo%20The%20Forest%20Island%20Purwokerto%2C%20saya%20ingin%20bertanya%20mengenai%20tiket%20dan%20reservasi."
                       target="_blank"
                       class="btn btn-outline-light px-4 py-2">
                        <i class="bi bi-whatsapp me-1"></i> Pesan via WhatsApp
                    </a>
                </div>
            </div>
            <div class="col-lg-5">
                <div class="card border-0 shadow-lg rounded-4 text-dark">
                    <div class="card-body p-4">
                        <h5 class="fw-bold text-success mb-3">
                            <i class="bi bi-clock-history me-1"></i> Informasi Kunjungan
                        </h5>
                        <ul class="list-unstyled mb-0 small">
                            <li class="d-flex justify-content-between py-2 border-bottom">
                                <span class="text-muted">Jam Operasional</span>
                                <span class="fw-semibold">07.00 – 17.00 WIB</span>
                            </li>
                            <li class="d-flex justify-content-between py-2 border-bottom">
                                <span class="text-muted">Hari Buka</span>
                                <span class="fw-semibold">Setiap Hari (Senin – Minggu)</span>
                            </li>
                            <li class="d-flex justify-content-between py-2 border-bottom">
                                <span class="text-muted">Lokasi</span>
                                <span class="fw-semibold">Jl. Raya Baturraden, Purwokerto</span>
                            </li>
                            <li class="d-flex justify-content-between pt-2">
                                <span class="text-muted">Cocok Untuk</span>
                                <span class="fw-semibold">Keluarga, Sekolah &amp; Komunitas</span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="fw-bold">Jelajahi The Forest Island</h2>
            <p class="text-muted mb-0">Temukan informasi terbaru seputar wahana, galeri, dan penawaran spesial kami.</p>
        </div>

        <div class="row g-4">
            <div class="col-md-4">
                <div class="card feature-card h-100 shadow-sm p-3">
                    <div class="card-body">
                        <div class="icon-circle mb-3">
                            <i class="bi bi-water"></i>
                        </div>
                        <h5 class="fw-bold">Wahana &amp; Fasilitas</h5>
                        <p class="text-muted small">
                            Kolam renang alami, taman bunga, gazebo keluarga, hingga area spot foto bernuansa hijau pegunungan.
                        </p>
                        <a href="{{ Route::has('wahana.public') ? route('wahana.public') : url('/wahana') }}" class="text-success fw-semibold text-decoration-none small">
                            Lihat Wahana <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card feature-card h-100 shadow-sm p-3">
                    <div class="card-body">
                        <div class="icon-circle mb-3">
                            <i class="bi bi-images"></i>
                        </div>
                        <h5 class="fw-bold">Galeri Dokumentasi</h5>
                        <p class="text-muted small">
                            Intip suasana asli lokasi, kejernihan air kolam, dan keseruan pengunjung di The Forest Island.
                        </p>
                        <a href="{{ Route::has('galeri.index') ? route('galeri.index') : url('/galeri') }}" class="text-success fw-semibold text-decoration-none small">
                            Buka Galeri <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card feature-card h-100 shadow-sm p-3">
                    <div class="card-body">
                        <div class="icon-circle mb-3">
                            <i class="bi bi-ticket-perforated"></i>
                        </div>
                        <h5 class="fw-bold">Tiket &amp; Promo</h5>
                        <p class="text-muted small">
                            Cek harga tiket reguler weekday/weekend serta promo paket rombongan terbaru yang sedang aktif.
                        </p>
                        <a href="{{ Route::has('tiket-promo') ? route('tiket-promo') : url('/tiket-promo') }}" class="text-success fw-semibold text-decoration-none small">
                            Cek Promo <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection