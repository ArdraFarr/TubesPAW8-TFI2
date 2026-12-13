@extends('layouts.app')

@section('title', 'Wahana & Fasilitas | The Forest Island Purwokerto')

@section('content')
<style>
    .wahana-section {
        padding: 64px 0 92px;
        background-color: #FFFFFF;
    }
    .wahana-heading {
        color: #163A28;
        font-weight: 800;
        font-size: clamp(1.85rem, 3.2vw, 2.45rem);
        letter-spacing: -0.025em;
        margin-bottom: 10px;
    }
    .wahana-subheading {
        color: #586169;
        font-weight: 500;
        font-size: 1rem;
        margin-bottom: 0;
    }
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

<section class="wahana-section">
    <div class="container">
        <div class="text-center mx-auto mb-5" style="max-width: 680px;">
            <h1 class="wahana-heading">Alasan Kamu Harus Berkunjung</h1>
            <p class="wahana-subheading">Jelajahi berbagai keseruan dan fasilitas favorit di sini.</p>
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
@endsection