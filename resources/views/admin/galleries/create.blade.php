@extends('layouts.admin')

@section('title', 'Unggah Foto Baru — The Forest Island CMS')
@section('breadcrumb', 'Galeri Foto › Unggah Foto Baru')

@section('content')
<div class="container-fluid px-0" style="max-width: 960px;">
    <a href="{{ route('admin.galleries.index') }}" class="text-decoration-none d-inline-flex align-items-center gap-2 mb-2 fw-semibold" style="color: #1D2024; font-size: 0.88rem;">
        <i class="bi bi-arrow-left"></i>
        <span>Kembali ke Galeri Foto</span>
    </a>

    <h1 class="fw-extrabold mb-4" style="color: #1D2024; font-size: 1.85rem; letter-spacing: -0.02em;">
        Unggah Foto Baru
    </h1>

    <div class="card bg-white shadow-sm p-4 p-md-5" style="border: 1px solid #EDF2EF; border-radius: 20px;">
        <form action="{{ route('admin.galleries.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="mb-4">
                <label class="form-label fw-bold mb-2" style="color: #1D2024; font-size: 0.9rem;">Tambah Foto</label>

                <label for="imageInput"
                       id="dropZone"
                       class="d-block p-4 p-md-5 text-center"
                       style="cursor: pointer; border: 2px dashed #CBD5E1; background-color: #F8FAFC; border-radius: 16px;">
                    <div id="previewContainer" class="d-none mb-3">
                        <img id="imagePreview"
                             src=""
                             alt="Preview Foto"
                             class="img-fluid rounded-3 shadow-sm mx-auto"
                             style="max-height: 240px; object-fit: cover;">
                    </div>

                    <div id="placeholderContent">
                        <div class="mx-auto mb-3 d-flex align-items-center justify-content-center rounded-circle"
                             style="width: 52px; height: 52px; background-color: #D1FAE5; color: #10B981;">
                            <i class="bi bi-camera fs-4"></i>
                        </div>
                        <p class="fw-bold mb-1" style="color: #1D2024; font-size: 0.92rem;">
                            Tarik &amp; lepas foto ke sini atau klik untuk pilih file
                        </p>
                        <p class="mb-3" style="color: #94A3B8; font-size: 0.78rem;">
                            Format yang didukung: JPG, PNG, atau WEBP (Maks. 5MB)
                        </p>
                    </div>

                    <span class="btn btn-white border px-3 py-2 fw-semibold shadow-sm" style="background-color: #FFFFFF; border-radius: 10px; color: #1D2024; font-size: 0.85rem;">
                        <i class="bi bi-upload me-1"></i> Pilih File Foto
                    </span>
                </label>

                <input type="file"
                       name="image"
                       id="imageInput"
                       accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                       class="d-none @error('image') is-invalid @enderror">

                @error('image')
                    <div class="text-danger small mt-2">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-4">
                <label for="title" class="form-label fw-bold mb-2" style="color: #1D2024; font-size: 0.9rem;">Judul Foto</label>
                <input type="text"
                       name="title"
                       id="title"
                       value="{{ old('title') }}"
                       placeholder="Contoh: Kolam Anak, Outdoor Luas..."
                       class="form-control border-0 py-2.5 px-3 @error('title') is-invalid @enderror"
                       style="background-color: #F3F4F6; border-radius: 10px; font-size: 0.9rem;"
                       required>
                @error('title')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-4">
                <label for="description" class="form-label fw-bold mb-2" style="color: #1D2024; font-size: 0.9rem;">Deskripsi</label>
                <textarea name="description"
                          id="description"
                          rows="4"
                          placeholder="Tuliskan deskripsi singkat foto..."
                          class="form-control border-0 p-3 @error('description') is-invalid @enderror"
                          style="background-color: #F3F4F6; border-radius: 12px; font-size: 0.9rem;"
                          required>{{ old('description') }}</textarea>
                @error('description')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="d-flex justify-content-end align-items-center gap-2 pt-3">
                <a href="{{ route('admin.galleries.index') }}" class="btn px-4 py-2.5 fw-bold" style="background-color: #F3F4F6; color: #1D2024; border-radius: 12px; font-size: 0.9rem;">
                    Batal
                </a>
                <button type="submit" class="btn btn-forest-dark px-4 py-2.5 fw-bold d-inline-flex align-items-center gap-2" style="border-radius: 12px; font-size: 0.9rem;">
                    <i class="bi bi-cloud-arrow-up"></i>
                    <span>Simpan &amp; Unggah Foto</span>
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const dropZone = document.getElementById('dropZone');
    const imageInput = document.getElementById('imageInput');
    const previewContainer = document.getElementById('previewContainer');
    const imagePreview = document.getElementById('imagePreview');
    const placeholderContent = document.getElementById('placeholderContent');

    function showPreview(file) {
        if (!file || !file.type.startsWith('image/')) return;
        const reader = new FileReader();
        reader.onload = function (e) {
            imagePreview.src = e.target.result;
            previewContainer.classList.remove('d-none');
            placeholderContent.classList.add('d-none');
        };
        reader.readAsDataURL(file);
    }

    imageInput.addEventListener('change', function () {
        if (this.files && this.files[0]) {
            showPreview(this.files[0]);
        }
    });

    ['dragenter', 'dragover'].forEach(eventName => {
        dropZone.addEventListener(eventName, function (e) {
            e.preventDefault();
            dropZone.style.borderColor = '#4CAB7B';
        });
    });

    ['dragleave', 'drop'].forEach(eventName => {
        dropZone.addEventListener(eventName, function (e) {
            e.preventDefault();
            dropZone.style.borderColor = '#CBD5E1';
        });
    });

    dropZone.addEventListener('drop', function (e) {
        const files = e.dataTransfer.files;
        if (files && files.length > 0) {
            imageInput.files = files;
            showPreview(files[0]);
        }
    });
</script>
@endpush