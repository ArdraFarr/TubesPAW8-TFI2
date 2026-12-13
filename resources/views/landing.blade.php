@extends('layouts.app')

@section('title', 'Beranda — The Forest Island Purwokerto')

@push('styles')
<style>
    .pill-tag {
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
        background-color: #E8F8F0;
        color: #143826;
        font-size: 0.72rem;
        font-weight: 700;
        letter-spacing: 0.05em;
        padding: 0.4rem 0.85rem;
        border-radius: 999px;
        text-transform: uppercase;
    }
    .hero-image-wrap {
        position: relative;
        border-radius: 1.5rem;
        overflow: hidden;
        box-shadow: 0 20px 45px rgba(20, 56, 38, 0.14);
        aspect-ratio: 4 / 3;
        background-color: #E8F8F0;
    }
    .hero-floating-card {
        position: absolute;
        bottom: 1rem;
        left: 1rem;
        right: 1rem;
        background: rgba(255, 255, 255, 0.96);
        border-radius: 1rem;
        padding: 0.85rem 1.1rem;
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
    }
    .video-frame-vertical {
        position: relative;
        width: 100%;
        max-width: 280px;
        aspect-ratio: 9 / 16;
        border-radius: 1.5rem;
        background-color: #EDF2EF;
        overflow: hidden;
        box-shadow: 0 18px 36px rgba(20, 56, 38, 0.14);
        margin: 0 auto;
    }
    .video-dots {
        position: absolute;
        top: 0.85rem;
        left: 50%;
        transform: translateX(-50%);
        display: flex;
        gap: 0.4rem;
        z-index: 3;
        background: rgba(11, 36, 25, 0.45);
        padding: 0.35rem 0.6rem;
        border-radius: 999px;
        backdrop-filter: blur(4px);
    }
    .video-dot {
        width: 8px;
        height: 8px;
        border-radius: 999px;
        border: none;
        padding: 0;
        background-color: rgba(255, 255, 255, 0.45);
        transition: all 0.25s ease;
        cursor: pointer;
    }
    .video-dot.active {
        width: 22px;
        background-color: #60D59B;
    }
    .facility-icon {
        width: 52px;
        height: 52px;
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 1.25rem;
        margin-bottom: 0.75rem;
    }
    .faq-card {
        background-color: #FFFFFF;
        border: 1px solid #EDF2EF;
        border-radius: 1rem;
        padding: 1.25rem;
        height: 100%;
    }
    .faq-icon-box {
        width: 38px;
        height: 38px;
        border-radius: 10px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }
</style>
@endpush

@section('content')
@php
    $videoFiles = glob(public_path('videos/*.mp4')) ?: [];
    natsort($videoFiles);
    $videoUrls = array_values(array_map(fn ($path) => asset('videos/' . basename($path)), $videoFiles));
@endphp

<!-- 1. Hero Section -->
<section class="py-5">
    <div class="container py-lg-3">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <span class="pill-tag mb-3">
                    <span class="rounded-circle" style="width: 7px; height: 7px; background-color: #60D59B;"></span>
                    Air Pegunungan Alami &bull; Buka 07.00 – 16.00
                </span>
                <h1 class="display-5 fw-extrabold mb-3" style="color: #143826; line-height: 1.18;">
                    Nikmati Kesegaran Berenang di Tengah Sejuknya Air Pegunungan
                </h1>
                <p class="text-muted mb-4">
                    Rasakan kesegaran kolam berlatar pemandangan hutan alami. Pesan tiket harian dan paket keluarga dengan mudah via WhatsApp.
                </p>
                <div class="d-flex flex-wrap gap-2 mb-4">
                    <a href="{{ Route::has('tiket-promo') ? route('tiket-promo') : url('/tiket-promo') }}" class="btn btn-forest-outline">
                        Lihat Promo
                    </a>
                    <a href="https://wa.me/6281234567890?text=Halo%20The%20Forest%20Island%20Purwokerto%2C%20saya%20ingin%20bertanya%20tiket%20dan%20promo."
                       target="_blank"
                       class="btn btn-forest-dark">
                        <i class="bi bi-whatsapp me-1"></i> Hubungi Kami
                    </a>
                </div>
                <div class="d-flex flex-wrap gap-4 pt-3 border-top small text-muted">
                    <span><i class="bi bi-check2-circle text-success me-1"></i> Udara Sejuk 24°C</span>
                    <span><i class="bi bi-water text-success me-1"></i> Sumber Mata Air Asli</span>
                    <span><i class="bi bi-shield-check text-success me-1"></i> Aman &amp; Nyaman</span>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="hero-image-wrap">
                    @if (file_exists(public_path('images/hero.jpg')))
                        <img src="{{ asset('images/hero.jpg') }}" alt="The Forest Island Purwokerto" class="w-100 h-100 object-fit-cover">
                    @else
                        <img src="https://images.unsplash.com/photo-1576013551627-0cc20b96c2a7?auto=format&fit=crop&w=1200&q=80" alt="The Forest Island Purwokerto" class="w-100 h-100 object-fit-cover">
                    @endif
                    <div class="hero-floating-card d-flex align-items-center justify-content-between gap-2">
                        <div>
                            <div class="text-uppercase fw-bold text-muted" style="font-size: 0.65rem; letter-spacing: 0.06em;">The Forest Island Purwokerto</div>
                            <div class="fw-bold small text-dark">Kolam Renang dengan Taman Dinosaurus</div>
                        </div>
                        <span class="badge bg-warning bg-opacity-25 text-dark fw-bold px-2 py-1">
                            <i class="bi bi-star-fill text-warning me-1"></i>4.2/5
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 2. Section Video: Nikmati Keseruan (Multi-Video Autoplay Playlist) -->
<section class="py-5">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-5 text-center">
                <div class="video-frame-vertical d-flex align-items-center justify-content-center">
                    @if (count($videoUrls) > 0)
                        @if (count($videoUrls) > 1)
                            <div class="video-dots" id="playlistDots" aria-label="Indikator daftar video">
                                @foreach ($videoUrls as $index => $url)
                                    <button type="button"
                                            class="video-dot {{ $index === 0 ? 'active' : '' }}"
                                            data-index="{{ $index }}"
                                            aria-label="Putar video {{ $index + 1 }}"></button>
                                @endforeach
                            </div>
                        @endif

                        <video id="forestPlaylistVideo"
                               class="w-100 h-100 object-fit-cover"
                               src="{{ $videoUrls[0] }}"
                               autoplay
                               muted
                               playsinline
                               controls>
                        </video>
                    @else
                        <div class="p-4 text-center text-muted">
                            <i class="bi bi-play-circle fs-1 text-success d-block mb-2"></i>
                            <div class="fw-semibold small text-dark">Video Suasana Wisata</div>
                            <div style="font-size: 0.75rem;">
                                Taruh file <code>video1.mp4</code>, <code>video2.mp4</code>, dst. di folder <code>public/videos/</code> untuk memutar otomatis.
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            <div class="col-lg-7">
                <span class="pill-tag mb-3">
                    <span class="rounded-circle" style="width: 7px; height: 7px; background-color: #60D59B;"></span>
                    Air Pegunungan Alami &bull; Buka 07.00 – 16.00
                </span>
                <h2 class="fw-extrabold mb-3" style="color: #143826;">Nikmati Keseruan !</h2>
                <p class="text-muted mb-4">
                    Rasakan kesegaran kolam berlatar pemandangan hutan alami dengan 7 kolam renang mata air,
                    kolam khusus wanita, hingga Taman Dinosaurus yang ramah keluarga.
                </p>
                <div class="d-flex flex-wrap gap-2 mb-4">
                    <a href="{{ Route::has('tiket-promo') ? route('tiket-promo') : url('/tiket-promo') }}" class="btn btn-forest-outline">
                        Lihat Promo
                    </a>
                    <a href="https://wa.me/6281234567890?text=Halo%20The%20Forest%20Island%20Purwokerto%2C%20saya%20ingin%20bertanya%20paket%20kunjungan."
                       target="_blank"
                       class="btn btn-forest-dark">
                        <i class="bi bi-whatsapp me-1"></i> Hubungi Kami
                    </a>
                </div>
                <div class="d-flex flex-wrap gap-4 pt-3 border-top small text-muted">
                    <span><i class="bi bi-check2-circle text-success me-1"></i> Udara Sejuk 24°C</span>
                    <span><i class="bi bi-water text-success me-1"></i> Sumber Mata Air Asli</span>
                    <span><i class="bi bi-shield-check text-success me-1"></i> Aman &amp; Nyaman</span>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 3. Fasilitas & Kenyamanan -->
<section class="py-5" style="background-color: #F8F9FA;">
    <div class="container">
        <div class="text-center mb-4">
            <h2 class="fw-extrabold mb-1" style="color: #143826;">Fasilitas &amp; Kenyamanan</h2>
            <p class="text-muted small mb-3">Fasilitas Utama, Ruang Santai, Toilet, Gazebo, dan Area Parkir.</p>
            <div class="d-flex justify-content-center gap-2">
                <a href="{{ Route::has('wahana.public') ? route('wahana.public') : url('/wahana') }}" class="btn btn-forest-outline btn-sm px-3">Lihat Wahana</a>
                <a href="https://wa.me/6281234567890?text=Halo%2C%20saya%20ingin%20menanyakan%20fasilitas%20The%20Forest%20Island."
                   target="_blank"
                   class="btn btn-forest-dark btn-sm px-3">Tanya Fasilitas via WhatsApp</a>
            </div>
        </div>

        <div class="row g-4 text-center mt-2">
            <div class="col-6 col-md-3">
                <div class="facility-icon bg-primary bg-opacity-10 text-primary"><i class="bi bi-house-heart"></i></div>
                <div class="small text-muted">Ruang Santai</div>
                <div class="fw-bold small">Area duduk &amp; suasana nyaman</div>
            </div>
            <div class="col-6 col-md-3">
                <div class="facility-icon bg-success bg-opacity-10 text-success"><i class="bi bi-droplet-half"></i></div>
                <div class="small text-muted">Kamar Bilas &amp; Ruang Ganti</div>
                <div class="fw-bold small">Tempat bilas bersih</div>
            </div>
            <div class="col-6 col-md-3">
                <div class="facility-icon bg-warning bg-opacity-10 text-warning"><i class="bi bi-shop-window"></i></div>
                <div class="small text-muted">Gazebo</div>
                <div class="fw-bold small">Tempat berkumpul keluarga</div>
            </div>
            <div class="col-6 col-md-3">
                <div class="facility-icon bg-info bg-opacity-10 text-info"><i class="bi bi-p-square"></i></div>
                <div class="small text-muted">Area Parkir</div>
                <div class="fw-bold small">Kendaraan lebih terarah</div>
            </div>
            <div class="col-6 col-md-3">
                <div class="facility-icon bg-success bg-opacity-10 text-success"><i class="bi bi-badge-wc"></i></div>
                <div class="small text-muted">Toilet &amp; Kebersihan</div>
                <div class="fw-bold small">Fasilitas terjaga</div>
            </div>
            <div class="col-6 col-md-3">
                <div class="facility-icon bg-warning bg-opacity-10 text-warning"><i class="bi bi-water"></i></div>
                <div class="small text-muted">Perawatan Kolam</div>
                <div class="fw-bold small">Kualitas air dijaga</div>
            </div>
            <div class="col-6 col-md-3">
                <div class="facility-icon bg-danger bg-opacity-10 text-danger"><i class="bi bi-signpost-split"></i></div>
                <div class="small text-muted">Alur Kunjungan</div>
                <div class="fw-bold small">Alur pengunjung lebih mudah</div>
            </div>
            <div class="col-6 col-md-3">
                <div class="facility-icon bg-danger bg-opacity-10 text-danger"><i class="bi bi-compass"></i></div>
                <div class="small text-muted">Akses Lokasi</div>
                <div class="fw-bold small">Panduan area masuk &amp; sekitar</div>
            </div>
        </div>
    </div>
</section>

<!-- 4. Lokasi & Peta -->
<section id="lokasi" class="py-5">
    <div class="container">
        <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
            <div class="ratio ratio-21x9" style="min-height: 300px;">
                <iframe
                    src="https://www.google.com/maps?q=The+Forest+Island+Purwokerto&output=embed"
                    style="border:0;"
                    allowfullscreen=""
                    loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade">
                </iframe>
            </div>
        </div>
    </div>
</section>

<!-- 5. Alamat, Jam Buka, dan FAQ -->
<section class="py-5" style="background-color: #F8F9FA;">
    <div class="container">
        <div class="text-center mb-4">
            <h2 class="fw-extrabold mb-1" style="color: #143826;">Alamat, Jam Buka, dan Yang Sering Ditanyakan</h2>
            <p class="text-muted small mb-3">Informasi ringkas supaya calon pengunjung cepat ambil keputusan.</p>
            <a href="https://wa.me/6281234567890?text=Halo%20The%20Forest%20Island%20Purwokerto%2C%20saya%20ada%20pertanyaan."
               target="_blank"
               class="btn btn-forest-dark btn-sm px-4">
                <i class="bi bi-whatsapp me-1"></i> Hubungi Kami
            </a>
        </div>

        <div class="row g-3 mt-2">
            <div class="col-md-6">
                <div class="faq-card d-flex gap-3">
                    <span class="faq-icon-box bg-success bg-opacity-10 text-success"><i class="bi bi-geo-alt-fill"></i></span>
                    <div>
                        <h6 class="fw-bold mb-1">Alamat</h6>
                        <p class="small text-muted mb-0">Jl. Raya Baturraden No. Km. 6, Dusun I Pandak, Kec. Baturraden, Kabupaten Banyumas — mudah diakses dengan area parkir luas.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="faq-card d-flex gap-3">
                    <span class="faq-icon-box bg-warning bg-opacity-10 text-warning"><i class="bi bi-clock-fill"></i></span>
                    <div>
                        <h6 class="fw-bold mb-1">Jam Buka</h6>
                        <p class="small text-muted mb-0">Sabtu – Kamis: 07.00 – 16.00 WIB. Hari Jumat tutup rutin untuk perawatan &amp; pengurasan kolam.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="faq-card d-flex gap-3">
                    <span class="faq-icon-box bg-primary bg-opacity-10 text-primary"><i class="bi bi-ticket-perforated-fill"></i></span>
                    <div>
                        <h6 class="fw-bold mb-1">Sering Ditanyakan: Tiket Bisa Online?</h6>
                        <p class="small text-muted mb-0">Bisa reservasi rombongan via WhatsApp atau beli langsung di loket (tunai &amp; QRIS tersedia).</p>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="faq-card d-flex gap-3">
                    <span class="faq-icon-box bg-info bg-opacity-10 text-info"><i class="bi bi-stars"></i></span>
                    <div>
                        <h6 class="fw-bold mb-1">Sering Ditanyakan: Sudah Termasuk Fasilitas?</h6>
                        <p class="small text-muted mb-0">Tiket masuk sudah mencakup akses kolam renang dan area taman; penyewaan aula/sound system tersedia via WhatsApp.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="faq-card d-flex gap-3">
                    <span class="faq-icon-box bg-danger bg-opacity-10 text-danger"><i class="bi bi-people-fill"></i></span>
                    <div>
                        <h6 class="fw-bold mb-1">Sering Ditanyakan: Batas Usia Kolam Anak?</h6>
                        <p class="small text-muted mb-0">Tersedia kolam khusus anak yang aman untuk balita hingga usia 12 tahun dengan pengawasan tim kolam.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="faq-card d-flex gap-3">
                    <span class="faq-icon-box bg-success bg-opacity-10 text-success"><i class="bi bi-bag-check-fill"></i></span>
                    <div>
                        <h6 class="fw-bold mb-1">Sering Ditanyakan: Apa yang Harus Dibawa?</h6>
                        <p class="small text-muted mb-0">Pakaian renang yang nyaman, handuk, baju ganti, dan perlengkapan pribadi secukupnya.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@push('scripts')
@if (count($videoUrls) > 0)
<script>
    (function () {
        const playlist = @json($videoUrls);
        const videoEl = document.getElementById('forestPlaylistVideo');
        const dots = document.querySelectorAll('#playlistDots .video-dot');
        if (!videoEl || playlist.length === 0) return;

        let currentIndex = 0;

        function playVideoAt(index) {
            currentIndex = index % playlist.length;
            videoEl.src = playlist[currentIndex];
            videoEl.load();
            videoEl.play().catch(() => {});

            dots.forEach((dot, i) => {
                dot.classList.toggle('active', i === currentIndex);
            });
        }

        videoEl.addEventListener('ended', function () {
            if (playlist.length === 1) {
                videoEl.currentTime = 0;
                videoEl.play().catch(() => {});
            } else {
                playVideoAt(currentIndex + 1);
            }
        });

        dots.forEach((dot) => {
            dot.addEventListener('click', function () {
                playVideoAt(Number(this.dataset.index));
            });
        });
    })();
</script>
@endif
@endpush