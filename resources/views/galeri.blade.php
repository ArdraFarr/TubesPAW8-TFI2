@extends('layouts.app')

@section('title', 'Galeri Foto ? The Forest Island Purwokerto')

@section('content')
<div class="container py-5">
    {{-- Header & Tombol CTA --}}
    <div class="text-center mx-auto mb-5" style="max-width: 680px;">
        <h1 class="fw-bold text-dark mb-2" style="font-size: 2.25rem; letter-spacing: -0.02em;">
            Galeri Cepat: Rasakan Suasananya
        </h1>
        <p class="text-secondary mb-4" style="font-size: 1rem;">
            Preview spot foto, suasana kolam, dan area resort.
        </p>

        <div class="d-flex flex-wrap justify-content-center align-items-center gap-2">
            <a href="{{ url('/#lokasi') }}"
               class="btn bg-white text-dark border rounded-3 px-4 py-2 fw-semibold small shadow-2xs">
                Lihat Lokasi
            </a>
            <a href="https://wa.me/6281234567890"
               target="_blank"
               rel="noopener noreferrer"
               class="btn rounded-3 px-4 py-2 fw-semibold small"
               style="background-color: #123F30; color: #ffffff; border: 1px solid #123F30;">
                Reservasi via WhatsApp
            </a>
        </div>
    </div>

    @if($galleries->isEmpty())
        <div class="card border-0 shadow-sm rounded-4 text-center py-5 px-4">
            <div class="card-body">
                <i class="bi bi-images fs-1 text-secondary mb-3 d-block"></i>
                <h5 class="fw-bold text-dark">Belum Ada Foto Galeri</h5>
                <p class="text-secondary mb-0">
                    Foto-foto galeri wisata akan segera tampil di halaman ini.
                </p>
            </div>
        </div>
    @else
        <div class="row g-4">
            @foreach($galleries as $gallery)
                <div class="col-12 col-sm-6 col-lg-3">
                    <div class="card h-100 rounded-4 overflow-hidden border gallery-card"
                         style="cursor: pointer; border-color: #e2e8f0 !important; background-color: #f1f5f9;"
                         data-bs-toggle="modal"
                         data-bs-target="#galleryDetailModal"
                         data-title="{{ $gallery->title }}"
                         data-description="{{ $gallery->description }}"
                         data-image="{{ $gallery->image_path ? $gallery->image_url : '' }}">
                        <div class="position-relative overflow-hidden bg-light d-flex align-items-center justify-content-center"
                             style="height: 195px;">
                            @if($gallery->image_path)
                                <img src="{{ $gallery->image_url }}"
                                     alt="{{ $gallery->title }}"
                                     class="w-100 h-100 object-fit-cover">
                            @else
                                <div class="text-center text-secondary p-3">
                                    <i class="bi bi-image fs-1 d-block mb-1 opacity-50"></i>
                                    <small class="d-block">Pratinjau foto belum diunggah</small>
                                </div>
                            @endif
                        </div>

                        <div class="p-3" style="background-color: #f1f5f9;">
                            <h6 class="fw-bold text-dark mb-1" style="font-size: 0.98rem;">
                                {{ $gallery->title }}
                            </h6>
                            <p class="text-secondary small mb-0">
                                {{ $gallery->description }}
                            </p>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>

{{-- Modal Pratinjau Foto --}}
<div class="modal fade" id="galleryDetailModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 rounded-4 overflow-hidden">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-bold text-dark" id="modalGalleryTitle">Detail Foto</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body p-4">
                <div id="modalImageWrapper"
                     class="bg-light rounded-3 overflow-hidden mb-3 text-center d-flex align-items-center justify-content-center"
                     style="min-height: 220px;">
                    <img id="modalGalleryImage"
                         src=""
                         alt=""
                         class="img-fluid w-100 d-none"
                         style="max-height: 460px; object-fit: cover;">
                    <div id="modalImagePlaceholder" class="text-secondary p-4">
                        <i class="bi bi-image fs-1 d-block mb-1 opacity-50"></i>
                        <small class="d-block">File foto belum diunggah</small>
                    </div>
                </div>
                <p id="modalGalleryDescription" class="text-secondary mb-0"></p>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const galleryModal = document.getElementById('galleryDetailModal');
    if (galleryModal) {
        galleryModal.addEventListener('show.bs.modal', function (event) {
            const trigger = event.relatedTarget;
            if (!trigger) return;

            const title = trigger.getAttribute('data-title') || '';
            const description = trigger.getAttribute('data-description') || '';
            const imageUrl = trigger.getAttribute('data-image') || '';

            document.getElementById('modalGalleryTitle').textContent = title;
            document.getElementById('modalGalleryDescription').textContent = description;

            const imgEl = document.getElementById('modalGalleryImage');
            const placeholderEl = document.getElementById('modalImagePlaceholder');

            if (imageUrl) {
                imgEl.src = imageUrl;
                imgEl.alt = title;
                imgEl.classList.remove('d-none');
                placeholderEl.classList.add('d-none');
            } else {
                imgEl.src = '';
                imgEl.alt = '';
                imgEl.classList.add('d-none');
                placeholderEl.classList.remove('d-none');
            }
        });
    }
</script>
@endpush