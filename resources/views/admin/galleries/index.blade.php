@extends('layouts.admin')

@section('title', 'Kelola Galeri Foto Resort ? The Forest Island CMS')
@section('breadcrumb', 'Galeri Foto')

@section('content')
<div class="container-fluid px-0">
    {{-- Header --}}
    <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-4">
        <div>
            <h1 class="h3 fw-bold text-dark mb-1">Kelola Galeri Foto Resort</h1>
            <p class="text-secondary mb-0" style="max-width: 560px;">
                Atur foto suasana, urutan tampilan grid, dan label kategori untuk pengunjung beranda web The Forest Island Purwokerto.
            </p>
        </div>
        <a href="{{ route('admin.galleries.create') }}"
           class="btn rounded-3 px-4 py-2 d-inline-flex align-items-center gap-2 fw-semibold shadow-sm"
           style="background-color: #123F30; color: #ffffff; border: 1px solid #123F30;">
            <i class="bi bi-image"></i>
            <i class="bi bi-plus-lg"></i>
            <span>Unggah Foto Baru</span>
        </a>
    </div>

{{-- Banner Status Slot --}}
    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body p-3 p-md-4 d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div class="d-flex align-items-center gap-3">
                <div class="rounded-circle d-flex align-items-center justify-content-center bg-success bg-opacity-10 text-success"
                     style="width: 44px; height: 44px;">
                    <i class="bi bi-check-circle fs-4"></i>
                </div>
                <div>
                    <div class="fw-bold text-dark" style="font-size: 0.98rem;">
                        {{ $galleries->count() }} dari 8 slot foto terisi &amp; aktif di live website
                    </div>
                    <small class="text-secondary">
                        Terhubung dengan galeri web &amp; API <code>/api/galeri</code>
                    </small>
                </div>
            </div>

            <div class="d-flex align-items-center gap-2">
                <span class="badge rounded-pill bg-success bg-opacity-10 text-success px-3 py-2 fw-semibold">
                    {{ $galleries->count() >= 8 ? 'Slot Maksimal Terpenuhi' : 'Galeri Aktif' }}
                </span>
                <a href="{{ route('galeri.index') }}"
                   target="_blank"
                   class="btn btn-outline-secondary btn-sm rounded-3 px-3 py-2 fw-medium">
                    Lihat Web <i class="bi bi-arrow-up-right ms-1"></i>
                </a>
            </div>
        </div>
    </div>

    @if($galleries->isEmpty())
        <div class="card border-0 shadow-sm rounded-4 text-center py-5 px-4">
            <div class="card-body">
                <div class="rounded-circle bg-light d-inline-flex align-items-center justify-content-center mb-3"
                     style="width: 64px; height: 64px;">
                    <i class="bi bi-images fs-2 text-secondary"></i>
                </div>
                <h5 class="fw-bold text-dark">Belum Ada Foto Galeri</h5>
                <p class="text-secondary mb-4">
                    Mulai tambahkan foto suasana resort untuk ditampilkan pada halaman galeri pengunjung.
                </p>
                <a href="{{ route('admin.galleries.create') }}" class="btn btn-forest rounded-3 px-4 py-2">
                    <i class="bi bi-plus-lg me-1"></i> Unggah Foto Pertama
                </a>
            </div>
        </div>
    @else
        <div class="row g-4">
            @foreach($galleries as $gallery)
                <div class="col-12 col-sm-6 col-xl-3">
                    <div class="card border-0 shadow-sm rounded-4 h-100 p-2 bg-white">
                        <div class="position-relative rounded-4 overflow-hidden bg-light d-flex align-items-center justify-content-center"
                             style="height: 195px;">
                            @if($gallery->image_path)
                                <img src="{{ $gallery->image_url }}"
                                     alt="{{ $gallery->title }}"
                                     class="w-100 h-100 object-fit-cover">
                            @else
                                <div class="text-center text-secondary p-3">
                                    <i class="bi bi-image fs-1 d-block mb-1 opacity-50"></i>
                                    <small class="d-block">Belum ada file foto</small>
                                </div>
                            @endif

                            {{-- Tombol Aksi Pojok Kanan Atas --}}
                            <div class="position-absolute top-0 end-0 p-2 d-flex gap-1">
                                <a href="{{ route('admin.galleries.edit', $gallery) }}"
                                   class="btn btn-light btn-sm rounded-circle shadow-sm d-flex align-items-center justify-content-center"
                                   style="width: 34px; height: 34px;"
                                   title="Edit Foto">
                                    <i class="bi bi-pencil text-dark" style="font-size: 0.85rem;"></i>
                                </a>

                                <form action="{{ route('admin.galleries.destroy', $gallery) }}"
                                      method="POST"
                                      onsubmit="return confirm('Yakin ingin menghapus foto &quot;{{ addslashes($gallery->title) }}&quot;?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="btn btn-light btn-sm rounded-circle shadow-sm d-flex align-items-center justify-content-center"
                                            style="width: 34px; height: 34px;"
                                            title="Hapus Foto">
                                        <i class="bi bi-trash text-danger" style="font-size: 0.85rem;"></i>
                                    </button>
                                </form>
                            </div>
                        </div>

                        <div class="card-body px-1 pt-3 pb-1 d-flex flex-column gap-2">
                            <div>
                                <div class="text-secondary mb-1" style="font-size: 0.75rem;">Judul Foto</div>
                                <div class="bg-light border border-light-subtle rounded-3 px-3 py-2 fw-bold text-dark small">
                                    {{ $gallery->title }}
                                </div>
                            </div>

                            <div>
                                <div class="text-secondary mb-1" style="font-size: 0.75rem;">Sub-deskripsi (Caption)</div>
                                <div class="bg-light border border-light-subtle rounded-3 px-3 py-2 text-secondary small">
                                    {{ $gallery->description }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection