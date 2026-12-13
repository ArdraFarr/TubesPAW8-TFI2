@extends('layouts.admin')

@section('title', 'Kelola Tiket & Promo')
@section('breadcrumb', 'Tiket & Promo')

@push('styles')
<style>
    .promo-admin-wrap {
        font-family: 'Plus Jakarta Sans', sans-serif;
        color: #1D2024;
    }
    .promo-stat-card {
        background: #FFFFFF;
        border: 1px solid #EDF2EF;
        border-radius: 14px;
        padding: 18px 20px;
    }
    .promo-stat-label {
        font-size: 0.82rem;
        font-weight: 500;
        color: #586169;
    }
    .promo-stat-value {
        font-size: 1.5rem;
        font-weight: 800;
        color: #143826;
        line-height: 1.2;
    }
    .promo-panel {
        background: #FFFFFF;
        border: 1px solid #EDF2EF;
        border-radius: 16px;
    }
    .promo-table thead th {
        background-color: #E8F8F0;
        color: #143826;
        font-weight: 700;
        font-size: 0.82rem;
        border-bottom: 1px solid #EDF2EF;
        white-space: nowrap;
    }
    .promo-table tbody td {
        font-size: 0.88rem;
        font-weight: 500;
        color: #1D2024;
        border-color: #EDF2EF;
        vertical-align: middle;
    }
    .promo-thumb {
        width: 56px;
        height: 42px;
        object-fit: cover;
        border-radius: 8px;
        border: 1px solid #EDF2EF;
        background-color: #E8F8F0;
    }
    .badge-type-ticket {
        background-color: #E8F8F0;
        color: #143826;
        border: 1px solid #60D59B;
        font-weight: 700;
    }
    .badge-type-promo {
        background-color: #143826;
        color: #FFFFFF;
        font-weight: 700;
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
</style>
@endpush

@section('content')
<div class="promo-admin-wrap">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h1 class="h3 fw-extrabold mb-1" style="color: #143826;">Manajemen Tiket &amp; Promo</h1>
            <p class="mb-0" style="color: #586169; font-weight: 500;">
                Kelola daftar tiket masuk, paket bundling, dan promo aktif The Forest Island Purwokerto.
            </p>
        </div>
        <a href="{{ route('admin.promo.create') }}" class="btn btn-forest-dark px-3 py-2 rounded-3">
            <i class="bi bi-plus-lg me-1"></i> Tambah Tiket / Promo
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show border-0 rounded-3 mb-4" style="background-color: #E8F8F0; color: #143826; font-weight: 500;" role="alert">
            <i class="bi bi-check-circle-fill me-2" style="color: #4CAB7B;"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
        </div>
    @endif

    <div class="row g-3 mb-4">
        <div class="col-6 col-lg-3">
            <div class="promo-stat-card">
                <div class="promo-stat-label">Total Item</div>
                <div class="promo-stat-value mt-1">{{ $stats['total'] }}</div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="promo-stat-card">
                <div class="promo-stat-label">Kategori Tiket</div>
                <div class="promo-stat-value mt-1">{{ $stats['tickets'] }}</div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="promo-stat-card">
                <div class="promo-stat-label">Kategori Promo</div>
                <div class="promo-stat-value mt-1">{{ $stats['promos'] }}</div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="promo-stat-card">
                <div class="promo-stat-label">Status Aktif</div>
                <div class="promo-stat-value mt-1" style="color: #4CAB7B;">{{ $stats['active'] }}</div>
            </div>
        </div>
    </div>

    <div class="promo-panel p-3 p-md-4">
        <form action="{{ route('admin.promo.index') }}" method="GET" class="row g-2 mb-4">
            <div class="col-md-6">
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
                        placeholder="Cari judul, badge, atau deskripsi tiket/promo..."
                    >
                </div>
            </div>
            <div class="col-md-3">
                <select name="type" class="form-select" style="border-color: #EDF2EF;">
                    <option value="">Semua Jenis</option>
                    <option value="ticket" @selected($type === 'ticket')>Tiket</option>
                    <option value="promo" @selected($type === 'promo')>Promo</option>
                </select>
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-forest-dark flex-fill rounded-3">
                    Filter
                </button>
                @if($search || $type)
                    <a href="{{ route('admin.promo.index') }}" class="btn btn-forest-outline rounded-3">
                        Reset
                    </a>
                @endif
            </div>
        </form>

        <div class="table-responsive">
            <table class="table promo-table align-middle mb-0">
                <thead>
                    <tr>
                        <th style="width: 52px;">#</th>
                        <th>Gambar</th>
                        <th>Judul &amp; Jenis</th>
                        <th>Harga</th>
                        <th>Masa Berlaku</th>
                        <th>Kuota</th>
                        <th>Status</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($promos as $index => $item)
                        <tr>
                            <td>{{ $promos->firstItem() + $index }}</td>
                            <td>
                                @if($item->image_url)
                                    <img src="{{ $item->image_url }}" alt="{{ $item->title }}" class="promo-thumb">
                                @else
                                    <div class="promo-thumb d-flex align-items-center justify-content-center" style="color: #143826;">
                                        <i class="bi bi-ticket-perforated"></i>
                                    </div>
                                @endif
                            </td>
                            <td>
                                <div class="fw-bold" style="color: #143826;">{{ $item->title }}</div>
                                <div class="d-flex flex-wrap align-items-center gap-1 mt-1">
                                    <span class="badge rounded-pill {{ $item->type === 'ticket' ? 'badge-type-ticket' : 'badge-type-promo' }}">
                                        {{ $item->type === 'ticket' ? 'Tiket' : 'Promo' }}
                                    </span>
                                    @if($item->badge_text)
                                        <span class="badge rounded-pill" style="background-color: #E8F8F0; color: #143826; font-weight: 700;">
                                            {{ $item->badge_text }}
                                        </span>
                                    @endif
                                    @if($item->discount_percent)
                                        <span class="badge rounded-pill" style="background-color: #60D59B; color: #0B2419; font-weight: 700;">
                                            -{{ $item->discount_percent }}%
                                        </span>
                                    @endif
                                </div>
                            </td>
                            <td>
                                @if(!is_null($item->promo_price) && (float) $item->promo_price > 0)
                                    <div class="fw-bold" style="color: #143826;">
                                        Rp {{ number_format((float) $item->promo_price, 0, ',', '.') }}
                                    </div>
                                    <div class="small text-decoration-line-through" style="color: #586169;">
                                        Rp {{ number_format((float) $item->original_price, 0, ',', '.') }}
                                    </div>
                                @else
                                    <div class="fw-bold" style="color: #143826;">
                                        Rp {{ number_format((float) $item->original_price, 0, ',', '.') }}
                                    </div>
                                @endif
                            </td>
                            <td>
                                @if($item->valid_from || $item->valid_until)
                                    <div class="small">
                                        {{ $item->valid_from ? $item->valid_from->format('d M Y') : 'Awal' }}
                                        &ndash;
                                        {{ $item->valid_until ? $item->valid_until->format('d M Y') : 'Seterusnya' }}
                                    </div>
                                @else
                                    <span class="small" style="color: #586169;">Fleksibel</span>
                                @endif
                            </td>
                            <td>
                                @if(!is_null($item->quota))
                                    <span>{{ number_format($item->quota, 0, ',', '.') }}</span>
                                @else
                                    <span class="small" style="color: #586169;">Tidak terbatas</span>
                                @endif
                            </td>
                            <td>
                                @if($item->is_active)
                                    <span class="badge rounded-pill" style="background-color: #E8F8F0; color: #143826; border: 1px solid #4CAB7B; font-weight: 700;">
                                        Aktif
                                    </span>
                                @else
                                    <span class="badge rounded-pill bg-light text-secondary border" style="font-weight: 700;">
                                        Nonaktif
                                    </span>
                                @endif
                            </td>
                            <td class="text-end">
                                <div class="d-inline-flex gap-1">
                                    <a href="{{ route('admin.promo.edit', $item) }}" class="btn btn-sm btn-forest-outline rounded-2" title="Edit">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>
                                    <form action="{{ route('admin.promo.destroy', $item) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus data ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger rounded-2" title="Hapus">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-5" style="color: #586169;">
                                <i class="bi bi-inbox fs-3 d-block mb-2" style="color: #4CAB7B;"></i>
                                Belum ada data tiket atau promo yang sesuai.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($promos->hasPages())
            <div class="mt-4">
                {{ $promos->links() }}
            </div>
        @endif
    </div>
</div>
@endsection