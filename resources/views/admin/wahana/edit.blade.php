@extends('layouts.admin')

@section('title', 'Edit Wahana & Fasilitas')
@section('breadcrumb', 'Edit Wahana & Fasilitas')

@section('content')
<div class="container-fluid px-0" style="max-width: 960px;">
    {{-- Tombol Kembali --}}
    <a href="{{ route('admin.wahana.index') }}" class="text-decoration-none d-inline-flex align-items-center gap-2 mb-2 fw-semibold" style="color: #1D2024; font-size: 0.88rem;">
        <i class="bi bi-arrow-left"></i>
        <span>Kembali ke Wahana &amp; Fasilitas</span>
    </a>

    <h1 class="fw-extrabold mb-4" style="color: #1D2024; font-size: 1.85rem; letter-spacing: -0.02em;">
        Edit Wahana &amp; Fasilitas
    </h1>

    @if ($errors->any())
        <div class="alert alert-danger border-0 mb-4" style="border-radius: 12px;">
            <div class="fw-bold mb-1">Periksa kembali input Anda:</div>
            <ul class="mb-0 ps-3 small">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card bg-white shadow-sm p-4 p-md-5" style="border: 1px solid #EDF2EF; border-radius: 20px;">
        <form action="{{ route('admin.wahana.update', $wahana->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            {{-- Foto Utama Wahana --}}
            <div class="mb-4">
                <label class="form-label fw-bold mb-2" style="color: #1D2024; font-size: 0.9rem;">Foto Utama Wahana</label>
                <div id="dropzone-area" class="p-4 p-md-5 text-center position-relative" style="border: 2px dashed #CBD5E1; background-color: #F8FAFC; border-radius: 16px; cursor: pointer;">
                    <input type="file" name="foto" id="foto-input" accept=".webp,.jpg,.jpeg,.png" class="d-none">

                    <div id="upload-placeholder" class="{{ $wahana->foto ? 'd-none' : '' }}">
                        <div class="mx-auto mb-3 d-flex align-items-center justify-content-center rounded-circle" style="width: 52px; height: 52px; background-color: #D1FAE5; color: #10B981;">
                            <i class="bi bi-camera fs-4"></i>
                        </div>
                        <p class="fw-bold mb-1" style="color: #1D2024; font-size: 0.92rem;">
                            Tarik &amp; lepas foto utama wahana ke sini atau klik untuk memilih file
                        </p>
                        <p class="mb-3" style="color: #94A3B8; font-size: 0.78rem;">
                            Format WEBP/JPG maksimal 1.2MB (rekomendasi 800×600 px)
                        </p>
                        <button type="button" id="btn-pilih-foto" class="btn btn-white border px-3 py-2 fw-semibold shadow-sm" style="background-color: #FFFFFF; border-radius: 10px; color: #1D2024; font-size: 0.85rem;">
                            <i class="bi bi-file-earmark-image me-1"></i> Pilih File Foto
                        </button>
                    </div>

                    <div id="preview-wrapper" class="{{ $wahana->foto ? '' : 'd-none' }}">
                        <img id="foto-preview" src="{{ $wahana->foto_url }}" alt="{{ $wahana->judul }}" class="img-fluid rounded-3 shadow-sm mb-2" style="max-height: 240px; object-fit: cover;">
                        <div>
                            <button type="button" id="btn-ganti-foto" class="btn btn-sm btn-light border mt-2 fw-semibold" style="border-radius: 8px;">
                                Ganti File Foto
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Judul Wahana & Tagline Highlight --}}
            <div class="row g-3 mb-4">
                <div class="col-md-6">
                    <label for="judul" class="form-label fw-bold mb-2" style="color: #1D2024; font-size: 0.9rem;">Judul Wahana</label>
                    <input type="text" name="judul" id="judul" value="{{ old('judul', $wahana->judul) }}" class="form-control border-0 py-2.5 px-3" placeholder="Contoh: Air Pegunungan Alami" style="background-color: #F3F4F6; border-radius: 10px; font-size: 0.9rem;" required>
                </div>
                <div class="col-md-6">
                    <label for="tagline" class="form-label fw-bold mb-2" style="color: #1D2024; font-size: 0.9rem;">Tagline Highlight</label>
                    <input type="text" name="tagline" id="tagline" value="{{ old('tagline', $wahana->tagline) }}" class="form-control border-0 py-2.5 px-3" placeholder="Contoh: SEGAR &amp; MENENANGKAN" style="background-color: #F3F4F6; border-radius: 10px; font-size: 0.9rem;">
                </div>
            </div>

            {{-- Deskripsi Singkat --}}
            <div class="mb-4">
                <label for="deskripsi" class="form-label fw-bold mb-2" style="color: #1D2024; font-size: 0.9rem;">Deskripsi Singkat</label>
                <textarea name="deskripsi" id="deskripsi" rows="4" class="form-control border-0 p-3" placeholder="Tuliskan narasi singkat daya tarik wahana..." style="background-color: #F3F4F6; border-radius: 12px; font-size: 0.9rem;" required>{{ old('deskripsi', $wahana->deskripsi) }}</textarea>
            </div>

            {{-- Tag Fasilitas Sekitar --}}
            <div class="mb-4">
                <label class="form-label fw-bold mb-2" style="color: #1D2024; font-size: 0.9rem;">Tag Fasilitas Sekitar</label>
                <input type="hidden" name="tags" id="tags-hidden" value="{{ old('tags', $wahana->tags) }}">

                <div class="d-flex flex-wrap align-items-center gap-2 p-2.5" style="background-color: #F3F4F6; border-radius: 12px;">
                    <div id="tags-container" class="d-flex flex-wrap align-items-center gap-2"></div>

                    <div id="tag-input-box" class="d-none align-items-center gap-1">
                        <input type="text" id="new-tag-input" class="form-control form-control-sm border-0 bg-white" placeholder="Nama fasilitas..." style="border-radius: 8px; width: 160px;">
                        <button type="button" id="confirm-tag-btn" class="btn btn-sm btn-forest-dark" style="border-radius: 8px;">OK</button>
                    </div>

                    <button type="button" id="add-tag-btn" class="btn btn-sm border-0 fw-bold px-3 py-1" style="background-color: #D1FAE5; color: #143826; border-radius: 8px; font-size: 0.8rem;">
                        + Tambah Tag
                    </button>
                </div>
            </div>

            {{-- Tombol Aksi Bawah --}}
            <div class="d-flex justify-content-end align-items-center gap-2 pt-3">
                <a href="{{ route('admin.wahana.index') }}" class="btn px-4 py-2.5 fw-bold" style="background-color: #F3F4F6; color: #1D2024; border-radius: 12px; font-size: 0.9rem;">
                    Batal
                </a>
                <button type="submit" class="btn btn-forest-dark px-4 py-2.5 fw-bold d-inline-flex align-items-center gap-2" style="border-radius: 12px; font-size: 0.9rem;">
                    <i class="bi bi-cloud-arrow-up"></i>
                    <span>Simpan Wahana</span>
                </button>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const dropzone = document.getElementById('dropzone-area');
    const fotoInput = document.getElementById('foto-input');
    const btnPilih = document.getElementById('btn-pilih-foto');
    const btnGanti = document.getElementById('btn-ganti-foto');
    const placeholder = document.getElementById('upload-placeholder');
    const previewWrapper = document.getElementById('preview-wrapper');
    const fotoPreview = document.getElementById('foto-preview');

    function showPreview(file) {
        if (!file) return;
        const reader = new FileReader();
        reader.onload = function (e) {
            fotoPreview.src = e.target.result;
            placeholder.classList.add('d-none');
            previewWrapper.classList.remove('d-none');
        };
        reader.readAsDataURL(file);
    }

    if (btnPilih) btnPilih.addEventListener('click', (e) => { e.stopPropagation(); fotoInput.click(); });
    if (btnGanti) btnGanti.addEventListener('click', (e) => { e.stopPropagation(); fotoInput.click(); });
    dropzone.addEventListener('click', () => fotoInput.click());
    fotoInput.addEventListener('change', (e) => showPreview(e.target.files[0]));

    dropzone.addEventListener('dragover', (e) => { e.preventDefault(); dropzone.style.borderColor = '#4CAB7B'; });
    dropzone.addEventListener('dragleave', () => { dropzone.style.borderColor = '#CBD5E1'; });
    dropzone.addEventListener('drop', (e) => {
        e.preventDefault();
        dropzone.style.borderColor = '#CBD5E1';
        if (e.dataTransfer.files.length) {
            fotoInput.files = e.dataTransfer.files;
            showPreview(e.dataTransfer.files[0]);
        }
    });

    const tagsHidden = document.getElementById('tags-hidden');
    const tagsContainer = document.getElementById('tags-container');
    const addTagBtn = document.getElementById('add-tag-btn');
    const tagInputBox = document.getElementById('tag-input-box');
    const newTagInput = document.getElementById('new-tag-input');
    const confirmTagBtn = document.getElementById('confirm-tag-btn');

    let tags = tagsHidden.value ? tagsHidden.value.split(',').map(t => t.trim()).filter(Boolean) : [];

    function renderTags() {
        tagsContainer.innerHTML = '';
        tags.forEach((tag, idx) => {
            const chip = document.createElement('span');
            chip.className = 'd-inline-flex align-items-center gap-2 px-3 py-1 fw-semibold';
            chip.style.cssText = 'background-color: #E8F8F0; color: #143826; border-radius: 8px; font-size: 0.8rem;';
            chip.innerHTML = `<span>${tag}</span><button type="button" class="btn-close" style="font-size: 0.6rem;" aria-label="Hapus"></button>`;
            chip.querySelector('button').addEventListener('click', () => {
                tags.splice(idx, 1);
                renderTags();
            });
            tagsContainer.appendChild(chip);
        });
        tagsHidden.value = tags.join(',');
    }

    addTagBtn.addEventListener('click', () => {
        tagInputBox.classList.remove('d-none');
        tagInputBox.classList.add('d-flex');
        newTagInput.focus();
    });

    function commitTag() {
        const val = newTagInput.value.trim();
        if (val && !tags.includes(val)) {
            tags.push(val);
            renderTags();
        }
        newTagInput.value = '';
        tagInputBox.classList.add('d-none');
        tagInputBox.classList.remove('d-flex');
    }

    confirmTagBtn.addEventListener('click', commitTag);
    newTagInput.addEventListener('keydown', (e) => {
        if (e.key === 'Enter') { e.preventDefault(); commitTag(); }
    });

    renderTags();
});
</script>
@endsection