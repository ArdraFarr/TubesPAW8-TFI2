@extends('layouts.admin')

@section('title', 'Kelola Wahana & Fasilitas')
@section('breadcrumb', 'Wahana & Fasilitas')

@section('content')
@php
    $urutanLabel = ['Pertama', 'Kedua', 'Ketiga', 'Keempat', 'Kelima', 'Keenam', 'Ketujuh', 'Kedelapan'];
@endphp

<div class="container-fluid px-0">
    {{-- Header Halaman --}}
    <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-start gap-3 mb-4">
        <div>
            <h1 class="fw-extrabold mb-1" style="color: #143826; font-size: 1.85rem; letter-spacing: -0.02em;">
                Kelola Wahana &amp; Fasilitas
            </h1>
            <p class="mb-0" style="color: #586169; font-size: 0.925rem; font-weight: 500;">
                Sesuaikan narasi daya tarik, foto utama, highlight keunggulan, serta tag fasilitas pada seksi Alasan Berkunjung di beranda
            </p>
        </div>

        <div class="d-flex flex-wrap align-items-center gap-2 shrink-0">
            <a href="{{ route('wahana.public') }}" target="_blank" class="btn btn-light border px-3 py-2 fw-semibold d-inline-flex align-items-center gap-2" style="border-radius: 10px; color: #1D2024; font-size: 0.875rem;">
                <i class="bi bi-box-arrow-up-right"></i>
                <span>Lihat Tampilan di Website</span>
            </a>
            <a href="{{ route('admin.wahana.create') }}" class="btn btn-forest-dark px-3 py-2 fw-semibold d-inline-flex align-items-center gap-2" style="border-radius: 10px; font-size: 0.875rem;">
                <i class="bi bi-plus-lg"></i>
                <span>Tambah Wahana</span>
            </a>
        </div>
    </div>

    {{-- Notifikasi Sukses --}}
    @if (session('success'))
        <div class="alert alert-success border-0 shadow-sm d-flex align-items-center justify-content-between mb-4" style="background-color: #E8F8F0; color: #143826; border-radius: 12px;">
            <div class="d-flex align-items-center gap-2 fw-semibold">
                <i class="bi bi-check-circle-fill" style="color: #4CAB7B;"></i>
                <span>{{ session('success') }}</span>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    {{-- Sub-header & Pencarian --}}
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-3">
        <div class="d-flex align-items-center gap-2">
            <h2 class="fw-bold mb-0" style="color: #1D2024; font-size: 1.05rem;">
                {{ $wahanas->count() }} Kartu Daya Tarik Utama
            </h2>
            <span class="badge rounded-pill px-3 py-1 fw-bold" style="background-color: #E8F8F0; color: #4CAB7B; font-size: 0.78rem;">
                {{ $wahanas->count() }} Terdaftar
            </span>
        </div>

        <div class="d-flex flex-wrap align-items-center gap-3">
            <form action="{{ route('admin.wahana.index') }}" method="GET" class="d-flex align-items-center gap-2">
                <div class="input-group input-group-sm">
                    <span class="input-group-text bg-white border-end-0" style="border-color: #EDF2EF; border-radius: 10px 0 0 10px;">
                        <i class="bi bi-search text-muted"></i>
                    </span>
                    <input type="text" name="search" value="{{ $search }}" class="form-control border-start-0" placeholder="Cari judul atau tag..." style="border-color: #EDF2EF; border-radius: 0 10px 10px 0; min-width: 210px;">
                </div>
                @if ($search)
                    <a href="{{ route('admin.wahana.index') }}" class="btn btn-sm btn-light border" style="border-radius: 8px;">Reset</a>
                @endif
            </form>

            <span class="small d-none d-xl-inline-flex align-items-center gap-1" style="color: #586169; font-weight: 500;">
                <i class="bi bi-grid-3x2-gap"></i> Urutan otomatis tersinkron ke beranda
            </span>
        </div>
    </div>

    {{-- Grid Kartu Wahana (2 Kolom Sesuai Desain Figma) --}}
    @if ($wahanas->isEmpty())
        <div class="card border-0 shadow-sm p-5 text-center" style="border-radius: 18px; border: 1px solid #EDF2EF !important;">
            <div class="mx-auto mb-3 d-flex align-items-center justify-content-center rounded-circle" style="width: 56px; height: 56px; background-color: #E8F8F0; color: #143826;">
                <i class="bi bi-water fs-4"></i>
            </div>
            <h3 class="fw-bold mb-1" style="color: #1D2024; font-size: 1.1rem;">Belum Ada Data Wahana &amp; Fasilitas</h3>
            <p class="mb-3" style="color: #586169; font-size: 0.9rem;">
                {{ $search ? 'Tidak ada data yang cocok dengan kata kunci pencarian Anda.' : 'Mulai tambahkan wahana atau fasilitas unggulan pertama Anda.' }}
            </p>
            <div>
                <a href="{{ route('admin.wahana.create') }}" class="btn btn-forest-dark px-4 py-2 fw-semibold" style="border-radius: 10px;">
                    <i class="bi bi-plus-lg me-1"></i> Tambah Wahana Baru
                </a>
            </div>
        </div>
    @else
        <div class="row g-4">
            @foreach ($wahanas as $index => $wahana)
                <div class="col-12 col-xl-6">
                    <div class="card h-100 bg-white shadow-sm p-4" style="border: 1px solid #EDF2EF; border-radius: 18px;">
                        {{-- Header Kartu --}}
                        <div class="d-flex align-items-center gap-2 mb-3">
                            <span class="d-inline-flex align-items-center justify-content-center rounded-circle fw-bold text-white" style="width: 26px; height: 26px; background-color: #143826; font-size: 0.8rem;">
                                {{ $index + 1 }}
                            </span>
                            <span class="fw-bold" style="color: #1D2024; font-size: 0.95rem;">
                                Kartu Unggulan {{ $urutanLabel[$index] ?? '#' . ($index + 1) }}
                            </span>
                        </div>

                        {{-- Baris Foto Utama + Tombol Aksi Edit/Hapus --}}
                        <div class="d-flex flex-column flex-sm-row align-items-start gap-3 mb-3">
                            <div class="position-relative overflow-hidden shrink-0" style="width: 175px; height: 120px; border-radius: 12px; background-color: #E8F8F0;">
                                <img src="{{ $wahana->foto_url }}" alt="{{ $wahana->judul }}" class="w-100 h-100 object-fit-cover">
                                <span class="position-absolute bottom-0 start-0 m-2 px-2 py-1 rounded text-white" style="background: rgba(11, 36, 25, 0.72); font-size: 0.68rem; font-weight: 600;">
                                    800×600 px
                                </span>
                            </div>

                            <div class="flex-grow-1">
                                <div class="fw-bold mb-1" style="color: #1D2024; font-size: 0.82rem;">Foto Utama Wahana</div>
                                <p class="mb-2" style="color: #586169; font-size: 0.78rem; line-height: 1.45;">
                                    Format WEBP/JPG maksimal 1.2MB untuk kecepatan load.
                                </p>
                                <div class="d-flex align-items-center gap-2">
                                    <a href="{{ route('admin.wahana.edit', $wahana->id) }}" class="btn btn-sm btn-light border d-inline-flex align-items-center justify-content-center" style="width: 32px; height: 32px; border-radius: 8px; color: #143826;" title="Edit Wahana">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form action="{{ route('admin.wahana.destroy', $wahana->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus wahana {{ addslashes($wahana->judul) }}?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-light border d-inline-flex align-items-center justify-content-center text-danger" style="width: 32px; height: 32px; border-radius: 8px;" title="Hapus Wahana">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>

                        {{-- Judul Wahana & Tagline Highlight --}}
                        <div class="row g-3 mb-3">
                            <div class="col-sm-6">
                                <label class="form-label fw-bold mb-1" style="color: #1D2024; font-size: 0.78rem;">Judul Wahana</label>
                                <div class="px-3 py-2 text-truncate fw-bold" style="background-color: #F8F9FA; border: 1px solid #EDF2EF; border-radius: 10px; color: #1D2024; font-size: 0.9rem;">
                                    {{ $wahana->judul }}
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <label class="form-label fw-bold mb-1" style="color: #1D2024; font-size: 0.78rem;">Tagline Highlight</label>
                                <div class="pt-1">
                                    <span class="d-inline-block px-3 py-1 rounded-pill fw-bold text-uppercase" style="background-color: #E8F8F0; color: #4CAB7B; font-size: 0.74rem; letter-spacing: 0.03em;">
                                        {{ $wahana->tagline ?: 'DAYA TARIK UTAMA' }}
                                    </span>
                                </div>
                            </div>
                        </div>

                        {{-- Deskripsi Singkat --}}
                        <div class="mb-3">
                            <label class="form-label fw-bold mb-1" style="color: #1D2024; font-size: 0.78rem;">Deskripsi Singkat</label>
                            <div class="px-3 py-2" style="background-color: #F8F9FA; border: 1px solid #EDF2EF; border-radius: 10px; color: #586169; font-size: 0.84rem; line-height: 1.5; min-height: 62px;">
                                {{ $wahana->deskripsi }}
                            </div>
                        </div>

                        {{-- Tag Fasilitas Sekitar --}}
                        <div class="mt-auto">
                            <label class="form-label fw-bold mb-1" style="color: #1D2024; font-size: 0.78rem;">Tag Fasilitas Sekitar</label>
                            <div class="d-flex flex-wrap align-items-center gap-2">
                                @forelse ($wahana->tags_list as $tag)
                                    <span class="d-inline-flex align-items-center gap-1 px-2.5 py-1 rounded-pill" style="background-color: #F8F9FA; border: 1px solid #EDF2EF; color: #1D2024; font-size: 0.76rem; font-weight: 600;">
                                        <i class="bi bi-stars" style="color: #4CAB7B;"></i>
                                        <span>{{ $tag }}</span>
                                    </span>
                                @empty
                                    <span class="text-muted small">Belum ada tag fasilitas</span>
                                @endforelse
                                <a href="{{ route('admin.wahana.edit', $wahana->id) }}" class="badge text-decoration-none px-2.5 py-1.5 rounded-pill fw-bold" style="background-color: #E8F8F0; color: #143826; font-size: 0.75rem;">
                                    + Tambah Tag
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection