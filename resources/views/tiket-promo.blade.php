@extends('layouts.app')

@section('title', 'Tiket & Promo — The Forest Island Purwokerto')

@push('styles')
<style>
    .promo-page-wrap {
        font-family: 'Plus Jakarta Sans', sans-serif;
        background-color: #FFFFFF;
        color: #1D2024;
    }
    .promo-heading-title {
        font-size: 2.35rem;
        font-weight: 800;
        color: #0F172A;
        letter-spacing: -0.02em;
    }
    .promo-heading-sub {
        color: #64748B;
        font-size: 1rem;
        font-weight: 500;
    }
    .promo-card-item {
        background: #FFFFFF;
        border: 1px solid #E2E8F0;
        border-radius: 20px;
        overflow: hidden;
        height: 100%;
        display: flex;
        flex-direction: column;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    .promo-card-item.is-featured {
        border: 2px solid #22A06B;
    }
    .promo-card-item:hover {
        transform: translateY(-3px);
        box-shadow: 0 12px 26px rgba(15, 23, 42, 0.08);
    }
    .promo-card-media {
        position: relative;
        height: 195px;
        background-color: #E8F8F0;
        overflow: hidden;
    }
    .promo-card-media img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }
    .promo-badge-topleft {
        position: absolute;
        top: 12px;
        left: 12px;
        background-color: #B91C3C;
        color: #FFFFFF;
        font-size: 0.7rem;
        font-weight: 800;
        padding: 4px 10px;
        border-radius: 6px;
        text-transform: uppercase;
        letter-spacing: 0.04em;
    }
    .promo-badge-bottomright {
        position: absolute;
        bottom: 10px;
        right: 10px;
        background-color: rgba(15, 23, 42, 0.85);
        color: #FFFFFF;
        font-size: 0.72rem;
        font-weight: 700;
        padding: 4px 10px;
        border-radius: 7px;
    }
    .promo-cat-label {
        font-size: 0.72rem;
        font-weight: 800;
        letter-spacing: 0.05em;
        text-transform: uppercase;
        margin-bottom: 4px;
    }
    .promo-price-text {
        font-size: 1.7rem;
        font-weight: 800;
        color: #0F172A;
        line-height: 1.15;
    }
    .promo-price-unit {
        font-size: 0.85rem;
        color: #64748B;
        font-weight: 500;
    }
    .promo-btn-dark {
        display: block;
        width: 100%;
        background-color: #143826;
        color: #FFFFFF;
        font-weight: 700;
        font-size: 0.9rem;
        padding: 11px 16px;
        border-radius: 10px;
        text-decoration: none;
        text-align: center;
        border: none;
    }
    .promo-btn-dark:hover {
        background-color: #0B2419;
        color: #FFFFFF;
    }
    .promo-btn-light {
        display: block;
        width: 100%;
        background-color: #F1F5F9;
        color: #334155;
        font-weight: 700;
        font-size: 0.9rem;
        padding: 11px 16px;
        border-radius: 10px;
        text-decoration: none;
        text-align: center;
        border: none;
    }
    .promo-btn-light:hover {
        background-color: #E2E8F0;
        color: #0F172A;
    }
    .promo-event-banner {
        background: radial-gradient(circle at 85% 35%, #2A6245 0%, #143826 55%, #0B2419 100%);
        border-radius: 22px;
        padding: 36px;
        color: #FFFFFF;
    }
</style>
@endpush

@section('content')
<div class="promo-page-wrap py-5">
    <div class="container">
        <div class="text-center mb-4">
            <h1 class="promo-heading-title mb-2">Tiket &amp; Promo</h1>
            <p class="promo-heading-sub mb-0">Klik &ldquo;Pesan Sekarang&rdquo; untuk langsung ke WhatsApp.</p>
        </div>

        {{-- Filter & Pencarian Ringkas --}}
        <div class="row justify-content-center mb-4">
            <div class="col-xl-11">
                <form action="{{ route('tiket-promo') }}" method="GET" class="row g-2 align-items-center justify-content-between">
                    <div class="col-auto d-flex flex-wrap gap-2">
                        <a href="{{ route('tiket-promo', array_filter(['q' => $search])) }}"
                           class="btn btn-sm rounded-pill px-3 fw-bold {{ empty($type) ? 'btn-success' : 'btn-outline-secondary' }}">
                            Semua ({{ $counts['all'] }})
                        </a>
                        <a href="{{ route('tiket-promo', array_filter(['type' => 'ticket', 'q' => $search])) }}"
                           class="btn btn-sm rounded-pill px-3 fw-bold {{ $type === 'ticket' ? 'btn-success' : 'btn-outline-secondary' }}">
                            Tiket ({{ $counts['ticket'] }})
                        </a>
                        <a href="{{ route('tiket-promo', array_filter(['type' => 'promo', 'q' => $search])) }}"
                           class="btn btn-sm rounded-pill px-3 fw-bold {{ $type === 'promo' ? 'btn-success' : 'btn-outline-secondary' }}">
                            Promo ({{ $counts['promo'] }})
                        </a>
                    </div>
                    <div class="col-md-4">
                        <div class="input-group input-group-sm">
                            <input type="text" name="q" value="{{ $search }}" class="form-control" placeholder="Cari tiket atau promo...">
                            <button type="submit" class="btn fw-bold text-white" style="background-color: #143826;">Cari</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        {{-- Grid Kartu 3 Kolom --}}
        <div class="row g-4">
            @forelse($items as $item)
                @php
                    $hasPromo = !is_null($item->promo_price) && (float) $item->promo_price > 0;
                    $hargaTampil = $hasPromo ? (float) $item->promo_price : (float) $item->original_price;
                    $catColor = $item->type === 'ticket' ? '#15803D' : '#7E22CE';
                    $catLabel = $item->type === 'ticket' ? 'TIKET MASUK' : 'PROMO SPESIAL';
                    $ctaText = $item->type === 'ticket' ? 'Pesan Tiket' : 'Klaim Promo Ini';
                @endphp
                <div class="col-md-6 col-lg-4">
                    <div class="promo-card-item {{ $loop->first ? 'is-featured' : '' }}">
                        <div class="promo-card-media">
                            @if($item->image_url)
                                <img src="{{ $item->image_url }}" alt="{{ $item->title }}">
                            @else
                                <div class="w-100 h-100 d-flex flex-column align-items-center justify-content-center" style="color: #143826;">
                                    <i class="bi bi-ticket-perforated fs-1 mb-1" style="color: #4CAB7B;"></i>
                                    <span class="small fw-bold">The Forest Island</span>
                                </div>
                            @endif

                            @if($item->discount_percent)
                                <span class="promo-badge-topleft">HEMAT {{ $item->discount_percent }}%</span>
                            @endif

                            @if($item->badge_text)
                                <span class="promo-badge-bottomright">{{ $item->badge_text }}</span>
                            @endif
                        </div>

                        <div class="p-4 d-flex flex-column flex-grow-1">
                            <div class="promo-cat-label" style="color: {{ $catColor }};">{{ $catLabel }}</div>
                            <h2 class="h5 fw-bold mb-2" style="color: #0F172A;">{{ $item->title }}</h2>

                            <div class="mb-2">
                                @if($hargaTampil > 0)
                                    <span class="promo-price-text">Rp {{ number_format($hargaTampil, 0, ',', '.') }}</span>
                                    @if($hasPromo)
                                        <span class="promo-price-unit text-decoration-line-through ms-1">
                                            Rp {{ number_format((float) $item->original_price, 0, ',', '.') }}
                                        </span>
                                    @endif
                                @elseif($item->discount_percent)
                                    <span class="promo-price-text">Diskon s/d {{ $item->discount_percent }}%</span>
                                @else
                                    <span class="promo-price-text">Hubungi Admin</span>
                                @endif
                            </div>

                            @if($item->description)
                                <p class="small mb-4" style="color: #64748B; font-weight: 500;">
                                    {{ \Illuminate\Support\Str::limit($item->description, 120) }}
                                </p>
                            @endif

                            <div class="mt-auto">
                                <a
                                    href="https://wa.me/628112600999?text={{ urlencode('Halo Admin The Forest Island Purwokerto, saya ingin pesan/info: ' . $item->title) }}"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="{{ $loop->first ? 'promo-btn-dark' : 'promo-btn-light' }}"
                                >
                                    {{ $ctaText }}
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="border rounded-4 p-5 text-center" style="border-color: #E2E8F0 !important;">
                        <p class="fw-bold mb-3" style="color: #143826;">Belum ada data tiket atau promo yang tampil.</p>
                        <a href="{{ route('tiket-promo') }}" class="btn btn-sm btn-outline-success rounded-pill px-4">Reset Filter</a>
                    </div>
                </div>
            @endforelse
        </div>

        @if($items->hasPages())
            <div class="mt-4">
                {{ $items->links() }}
            </div>
        @endif

        {{-- Banner Bawah --}}
        <div class="promo-event-banner mt-5">
            <div class="row align-items-center g-3">
                <div class="col-lg-8">
                    <h2 class="h3 fw-extrabold mb-1">Rencanakan Acara Anda Tanpa Ribet</h2>
                    <p class="mb-0" style="color: rgba(255,255,255,0.85); font-weight: 500;">
                        Jangan sampai kehabisan tempat untuk acara spesial Anda. Amankan slot rombongan atau acara via WhatsApp sekarang.
                    </p>
                </div>
                <div class="col-lg-4 d-flex flex-wrap gap-2 justify-content-lg-end">
                    <a
                        href="https://wa.me/628112600999?text={{ urlencode('Halo Admin The Forest Island Purwokerto, saya ingin reservasi acara/rombongan.') }}"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="btn fw-bold px-3 py-2 rounded-3"
                        style="background-color: #25D366; color: #FFFFFF;"
                    >
                        <i class="bi bi-chat-dots-fill me-1"></i> Hubungi Kami!
                    </a>
                    <a href="{{ route('tiket-promo') }}" class="btn btn-outline-light fw-bold px-3 py-2 rounded-3">
                        Lihat Paket Lagi &uarr;
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection