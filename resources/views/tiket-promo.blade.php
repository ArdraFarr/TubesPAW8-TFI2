@extends('layouts.app')

@section('title', 'Tiket & Promo — The Forest Island Purwokerto')

@push('styles')
<style>
    .tfi-promo-page {
        font-family: 'Plus Jakarta Sans', sans-serif;
        background-color: #F8F9FA;
        color: #1D2024;
    }
    .tfi-promo-hero {
        background: linear-gradient(135deg, #E8F8F0 0%, #FFFFFF 65%, #E8F8F0 100%);
        border-bottom: 1px solid #EDF2EF;
        padding: 56px 0 44px;
    }
    .tfi-pill-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background-color: #FFFFFF;
        color: #143826;
        border: 1px solid #60D59B;
        border-radius: 999px;
        padding: 6px 14px;
        font-size: 0.82rem;
        font-weight: 700;
    }
    .tfi-filter-box {
        background-color: #FFFFFF;
        border: 1px solid #EDF2EF;
        border-radius: 16px;
        padding: 18px;
        box-shadow: 0 4px 16px rgba(20, 56, 38, 0.04);
    }
    .tfi-filter-tab {
        border-radius: 999px;
        font-weight: 700;
        font-size: 0.85rem;
        padding: 7px 16px;
        border: 1px solid #EDF2EF;
        background-color: #F8F9FA;
        color: #586169;
        text-decoration: none;
        transition: all 0.2s ease;
    }
    .tfi-filter-tab:hover {
        background-color: #E8F8F0;
        color: #143826;
        border-color: #4CAB7B;
    }
    .tfi-filter-tab.active {
        background-color: #143826;
        color: #FFFFFF;
        border-color: #143826;
    }
    .tfi-promo-card {
        background-color: #FFFFFF;
        border: 1px solid #EDF2EF;
        border-radius: 18px;
        overflow: hidden;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
        height: 100%;
        display: flex;
        flex-direction: column;
    }
    .tfi-promo-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 12px 28px rgba(20, 56, 38, 0.08);
    }
    .tfi-promo-img-wrap {
        position: relative;
        height: 205px;
        background-color: #E8F8F0;
        overflow: hidden;
    }
    .tfi-promo-img-wrap img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
    .tfi-discount-tag {
        position: absolute;
        top: 12px;
        right: 12px;
        background-color: #60D59B;
        color: #0B2419;
        font-weight: 800;
        font-size: 0.78rem;
        padding: 5px 10px;
        border-radius: 999px;
    }
    .tfi-type-pill {
        font-size: 0.75rem;
        font-weight: 700;
        padding: 4px 10px;
        border-radius: 999px;
    }
    .tfi-type-ticket {
        background-color: #E8F8F0;
        color: #143826;
        border: 1px solid #60D59B;
    }
    .tfi-type-promo {
        background-color: #143826;
        color: #FFFFFF;
    }
    .tfi-price-now {
        font-size: 1.25rem;
        font-weight: 800;
        color: #143826;
    }
    .tfi-price-old {
        font-size: 0.85rem;
        font-weight: 500;
        color: #586169;
        text-decoration: line-through;
    }
    .btn-forest-dark {
        background-color: #143826;
        border-color: #143826;
        color: #FFFFFF;
        font-weight: 700;
    }
    .btn-forest-dark:hover,
    .btn-forest-dark:focus {
        background-color: #0B2419;
        border-color: #0B2419;
        color: #FFFFFF;
    }
    .btn-forest-outline {
        background-color: transparent;
        border-color: #4CAB7B;
        color: #143826;
        font-weight: 700;
    }
    .btn-forest-outline:hover,
    .btn-forest-outline:focus {
        background-color: #E8F8F0;
        border-color: #143826;
        color: #0B2419;
    }
    .btn-wa-pill {
        background-color: #143826;
        border: 1px solid #143826;
        color: #FFFFFF;
        font-weight: 700;
        border-radius: 999px;
        padding: 8px 16px;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        transition: all 0.2s ease;
    }
    .btn-wa-pill:hover,
    .btn-wa-pill:focus {
        background-color: #0B2419;
        border-color: #0B2419;
        color: #FFFFFF;
    }
</style>
@endpush

@section('content')
<div class="tfi-promo-page pb-5">
    {{-- Hero Section --}}
    <section class="tfi-promo-hero">
        <div class="container">
            <div class="row align-items-center g-4">
                <div class="col-lg-8">
                    <span class="tfi-pill-badge mb-3">
                        <i class="bi bi-ticket-perforated-fill" style="color: #4CAB7B;"></i>
                        The Forest Island Purwokerto
                    </span>
                    <h1 class="display-5 fw-extrabold mb-2" style="color: #143826;">
                        Tiket Masuk &amp; Promo Spesial
                    </h1>
                    <p class="lead mb-0" style="color: #586169; font-weight: 500;">
                        Temukan pilihan tiket wisata, paket bundling keluarga, serta promo menarik untuk liburan seru di tengah suasana asri Purwokerto.
                    </p>
                </div>
                <div class="col-lg-4 text-lg-end">
                    <a
                        href="https://wa.me/628112600999?text={{ urlencode('Halo Admin The Forest Island Purwokerto, saya ingin tanya info tiket & promo terbaru.') }}"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="btn-wa-pill px-4 py-3"
                    >
                        <i class="bi bi-whatsapp fs-5" style="color: #60D59B;"></i>
                        Tanya Reservasi via WhatsApp
                    </a>
                </div>
            </div>
        </div>
    </section>

    {{-- Filter & Search Section --}}
    <section class="container mt-4 mb-4">
        <div class="tfi-filter-box">
            <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
                <div class="d-flex flex-wrap gap-2">
                    <a
                        href="{{ route('tiket-promo', array_filter(['q' => $search])) }}"
                        class="tfi-filter-tab {{ empty($type) ? 'active' : '' }}"
                    >
                        Semua ({{ $counts['all'] }})
                    </a>
                    <a
                        href="{{ route('tiket-promo', array_filter(['type' => 'ticket', 'q' => $search])) }}"
                        class="tfi-filter-tab {{ $type === 'ticket' ? 'active' : '' }}"
                    >
                        Tiket ({{ $counts['ticket'] }})
                    </a>
                    <a
                        href="{{ route('tiket-promo', array_filter(['type' => 'promo', 'q' => $search])) }}"
                        class="tfi-filter-tab {{ $type === 'promo' ? 'active' : '' }}"
                    >
                        Promo ({{ $counts['promo'] }})
                    </a>
                </div>
            </div>

            <form action="{{ route('tiket-promo') }}" method="GET" class="row g-2">
                @if($type)
                    <input type="hidden" name="type" value="{{ $type }}">
                @endif
                <div class="col-md-9">
                    <div class="input-group">
                        <span class="input-group-text bg-white" style="border-color: #EDF2EF; color: #586169;">
                            <i class="bi bi-search"></i>
                        </span>
                        <input
                            type="text"
                            name="q"
                            value="{{ $search }}"
                            class="form-control"
                            style="border-color: #EDF2EF;"
                            placeholder="Cari tiket weekday, bundling keluarga, atau promo..."
                        >
                    </div>
                </div>
                <div class="col-md-3 d-flex gap-2">
                    <button type="submit" class="btn btn-forest-dark flex-fill rounded-3">
                        Cari
                    </button>
                    @if($search || $type)
                        <a href="{{ route('tiket-promo') }}" class="btn btn-forest-outline rounded-3">
                            Reset
                        </a>
                    @endif
                </div>
            </form>
        </div>
    </section>

    {{-- Catalog Grid --}}
    <section class="container">
        <div class="row g-4">
            @forelse($items as $item)
                <div class="col-md-6 col-lg-4">
                    <article class="tfi-promo-card">
                        <div class="tfi-promo-img-wrap">
                            @if($item->image_url)
                                <img src="{{ $item->image_url }}" alt="{{ $item->title }}">
                            @else
                                <div class="w-100 h-100 d-flex flex-column align-items-center justify-content-center" style="color: #143826;">
                                    <i class="bi bi-tree-fill fs-1 mb-1" style="color: #4CAB7B;"></i>
                                    <span class="small fw-bold">The Forest Island</span>
                                </div>
                            @endif

                            @if($item->discount_percent)
                                <span class="tfi-discount-tag">HEMAT {{ $item->discount_percent }}%</span>
                            @endif
                        </div>

                        <div class="p-4 d-flex flex-column flex-grow-1">
                            <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                                <span class="tfi-type-pill {{ $item->type === 'ticket' ? 'tfi-type-ticket' : 'tfi-type-promo' }}">
                                    {{ $item->type === 'ticket' ? 'Tiket' : 'Promo' }}
                                </span>
                                @if($item->badge_text)
                                    <span class="tfi-type-pill" style="background-color: #E8F8F0; color: #143826;">
                                        {{ $item->badge_text }}
                                    </span>
                                @endif
                            </div>

                            <h2 class="h5 fw-bold mb-2" style="color: #143826;">{{ $item->title }}</h2>

                            @if($item->description)
                                <p class="small mb-3" style="color: #586169; font-weight: 500;">
                                    {{ \Illuminate\Support\Str::limit($item->description, 130) }}
                                </p>
                            @endif

                            <div class="mt-auto pt-3" style="border-top: 1px solid #EDF2EF;">
                                <div class="d-flex align-items-baseline gap-2 mb-2">
                                    @if(!is_null($item->promo_price) && (float) $item->promo_price > 0)
                                        <span class="tfi-price-now">
                                            Rp {{ number_format((float) $item->promo_price, 0, ',', '.') }}
                                        </span>
                                        <span class="tfi-price-old">
                                            Rp {{ number_format((float) $item->original_price, 0, ',', '.') }}
                                        </span>
                                    @else
                                        <span class="tfi-price-now">
                                            Rp {{ number_format((float) $item->original_price, 0, ',', '.') }}
                                        </span>
                                    @endif
                                </div>

                                <div class="d-flex flex-wrap justify-content-between align-items-center small mb-3" style="color: #586169; font-weight: 500;">
                                    <span>
                                        <i class="bi bi-calendar-event me-1" style="color: #4CAB7B;"></i>
                                        @if($item->valid_from || $item->valid_until)
                                            {{ $item->valid_from ? $item->valid_from->format('d M Y') : 'Mulai' }}
                                            &ndash;
                                            {{ $item->valid_until ? $item->valid_until->format('d M Y') : 'Seterusnya' }}
                                        @else
                                            Berlaku fleksibel
                                        @endif
                                    </span>

                                    @if(!is_null($item->quota))
                                        <span>
                                            <i class="bi bi-people-fill me-1" style="color: #4CAB7B;"></i>
                                            Kuota {{ number_format($item->quota, 0, ',', '.') }}
                                        </span>
                                    @endif
                                </div>

                                <a
                                    href="https://wa.me/628112600999?text={{ urlencode('Halo Admin The Forest Island, saya tertarik dengan: ' . $item->title) }}"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="btn btn-forest-dark w-100 rounded-3"
                                >
                                    <i class="bi bi-whatsapp me-1"></i> Pesan / Info via WA
                                </a>
                            </div>
                        </div>
                    </article>
                </div>
            @empty
                <div class="col-12">
                    <div class="bg-white border rounded-4 p-5 text-center" style="border-color: #EDF2EF !important;">
                        <i class="bi bi-ticket-perforated fs-1 d-block mb-2" style="color: #4CAB7B;"></i>
                        <h3 class="h5 fw-bold" style="color: #143826;">Belum Ada Tiket atau Promo Ditemukan</h3>
                        <p class="mb-3" style="color: #586169; font-weight: 500;">
                            Coba ubah kata kunci pencarian atau pilih kategori lain.
                        </p>
                        <a href="{{ route('tiket-promo') }}" class="btn btn-forest-outline rounded-3">
                            Tampilkan Semua
                        </a>
                    </div>
                </div>
            @endforelse
        </div>

        @if($items->hasPages())
            <div class="mt-4">
                {{ $items->links() }}
            </div>
        @endif
    </section>
</div>
@endsection