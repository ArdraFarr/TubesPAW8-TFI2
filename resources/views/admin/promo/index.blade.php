@extends('layouts.admin')

@section('title', 'Kelola Tiket & Promo Wisata')
@section('breadcrumb', 'Tiket & Promo')

@push('styles')
<style>
    .cms-promo-wrap {
        font-family: 'Plus Jakarta Sans', sans-serif;
        color: #0F172A;
    }
    .cms-promo-card {
        background: #FFFFFF;
        border: 1px solid #E2E8F0;
        border-radius: 20px;
        overflow: hidden;
        height: 100%;
        display: flex;
        flex-direction: column;
        box-shadow: 0 4px 16px rgba(15, 23, 42, 0.04);
    }
    .cms-promo-banner {
        position: relative;
        height: 195px;
        background-color: #E8F8F0;
        overflow: hidden;
    }
    .cms-promo-banner img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }
    .cms-promo-scrim {
        position: absolute;
        inset: 0;
        background: linear-gradient(180deg, rgba(15, 23, 42, 0.08) 0%, rgba(15, 23, 42, 0.78) 100%);
        padding: 14px 16px;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }
    .cms-promo-tag {
        align-self: flex-start;
        background-color: #DCFCE7;
        color: #14532D;
        font-size: 0.7rem;
        font-weight: 800;
        padding: 4px 10px;
        border-radius: 7px;
        text-transform: uppercase;
        letter-spacing: 0.04em;
    }
    .cms-promo-input-mock {
        background-color: #F1F5F9;
        border-radius: 10px;
        padding: 9px 12px;
        font-size: 0.85rem;
        font-weight: 600;
        color: #0F172A;
    }
    .cms-promo-box-mock {
        background-color: #F1F5F9;
        border-radius: 12px;
        padding: 12px 14px;
        font-size: 0.84rem;
        font-weight: 500;
        color: #334155;
    }
</style>
@endpush

@section('content')
<div class="cms-promo-wrap">
    <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-4">
        <div>
            <h1 class="fw-extrabold mb-1" style="font-size: 2rem; color: #0F172A;">Kelola Tiket &amp; Promo Wisata</h1>
            <p class="mb-0" style="color: #64748B; font-weight: 500;">
                Atur tarif tiket masuk reguler, paket bundling, dan promo berjalan yang terhubung ke halaman publik &amp; reservasi.
            </p>
        </div>
        <a href="{{ route('admin.promo.create') }}" class="btn rounded-pill px-4 py-2 fw-bold text-white" style="background-color: #143826;">
            + Tambah Paket Baru
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-dismissible fade show border-0 rounded-3 mb-4" style="background-color: #E8F8F0; color: #143826; font-weight: 600;" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
        </div>
    @endif

    {{-- Filter & Pencarian --}}
    <form action="{{ route('admin.promo.index') }}" method="GET" class="row g-2 mb-4">
        <div class="col-md-6">
            <input type="text" name="q" value="{{ $search }}" class="form-control bg-white rounded-3" placeholder="Cari judul, label, atau deskripsi...">
        </div>
        <div class="col-md-3">
            <select name="type" class="form-select bg-white rounded-3">
                <option value="">Semua Jenis ({{ $stats['total'] }})</option>
                <option value="ticket" @selected($type === 'ticket')>Tiket ({{ $stats['tickets'] }})</option>
                <option value="promo" @selected($type === 'promo')>Promo ({{ $stats['promos'] }})</option>
            </select>
        </div>
        <div class="col-md-3 d-flex gap-2">
            <button type="submit" class="btn fw-bold text-white flex-fill rounded-3" style="background-color: #143826;">Filter</button>
            @if($search || $type)
                <a href="{{ route('admin.promo.index') }}" class="btn btn-outline-secondary rounded-3 fw-bold">Reset</a>
            @endif
        </div>
    </form>

    {{-- Grid Kartu 2 Kolom --}}
    <div class="row g-4">
        @forelse($promos as $item)
            @php
                $hasPromo = !is_null($item->promo_price) && (float) $item->promo_price > 0;
                $hargaUtama = $hasPromo ? (float) $item->promo_price : (float) $item->original_price;
            @endphp
            <div class="col-md-6">
                <div class="cms-promo-card">
                    <div class="cms-promo-banner">
                        @if($item->image_url)
                            <img src="{{ $item->image_url }}" alt="{{ $item->title }}">
                        @else
                            <div class="w-100 h-100 d-flex align-items-center justify-content-center" style="color: #143826;">
                                <i class="bi bi-image fs-1" style="color: #4CAB7B;"></i>
                            </div>
                        @endif

                        <div class="cms-promo-scrim">
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="cms-promo-tag">
                                    {{ $item->badge_text ?: ($item->type === 'ticket' ? 'TIKET REGULER' : 'PROMO SPESIAL') }}
                                </span>
                                <span class="badge rounded-pill {{ $item->is_active ? 'bg-success' : 'bg-secondary' }}">
                                    {{ $item->is_active ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </div>

                            <div class="d-flex justify-content-between align-items-end gap-2">
                                <div>
                                    @if($item->badge_text)
                                        <div class="small text-uppercase fw-bold" style="color: #E2E8F0; font-size: 0.7rem;">
                                            {{ $item->badge_text }}
                                        </div>
                                    @endif
                                    <div class="h5 fw-extrabold text-white mb-0">{{ $item->title }}</div>
                                </div>

                                <div class="d-flex gap-1">
                                    <a href="{{ route('admin.promo.edit', $item) }}" class="btn btn-sm btn-light rounded-2" title="Edit">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form action="{{ route('admin.promo.destroy', $item) }}" method="POST" onsubmit="return confirm('Hapus paket ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-light text-danger rounded-2" title="Hapus">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="p-4 d-flex flex-column gap-3 flex-grow-1">
                        <div class="row g-2">
                            <div class="col-sm-6">
                                <div class="small fw-bold mb-1" style="color: #334155;">Nama Tampilan Paket</div>
                                <div class="cms-promo-input-mock text-truncate">{{ $item->title }}</div>
                            </div>
                            <div class="col-sm-6">
                                <div class="small fw-bold mb-1" style="color: #334155;">Tarif / Harga</div>
                                <div class="cms-promo-input-mock">
                                    @if($hargaUtama > 0)
                                        Rp {{ number_format($hargaUtama, 0, ',', '.') }}
                                    @elseif($item->discount_percent)
                                        Diskon s/d {{ $item->discount_percent }}%
                                    @else
                                        Hubungi Admin
                                    @endif
                                </div>
                            </div>
                        </div>

                        <div>
                            <div class="small fw-bold mb-1" style="color: #334155;">Rincian Fasilitas / Syarat &amp; Ketentuan</div>
                            <div class="cms-promo-box-mock">
                                {{ $item->description ? \Illuminate\Support\Str::limit($item->description, 165) : 'Belum ada rincian deskripsi.' }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="bg-white border rounded-4 p-5 text-center" style="border-color: #E2E8F0 !important;">
                    <p class="fw-bold mb-3" style="color: #143826;">Belum ada data tiket atau promo.</p>
                    <a href="{{ route('admin.promo.create') }}" class="btn rounded-pill px-4 fw-bold text-white" style="background-color: #143826;">
                        + Tambah Paket Baru
                    </a>
                </div>
            </div>
        @endforelse
    </div>

    @if($promos->hasPages())
        <div class="mt-4">
            {{ $promos->links() }}
        </div>
    @endif
</div>
@endsection