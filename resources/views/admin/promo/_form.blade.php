@php
    $isEdit = $isEdit ?? (isset($promo) && !empty($promo->exists));
@endphp
@csrf
@if($isEdit)
    @method('PUT')
@endif

<style>
    .tfi-form-shell {
        font-family: 'Plus Jakarta Sans', sans-serif;
        max-width: 820px;
        width: 100%;
        margin: 0 auto;
    }
    .tfi-back-link {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        color: #6B7280;
        font-size: 0.85rem;
        font-weight: 600;
        text-decoration: none;
        margin-bottom: 10px;
    }
    .tfi-back-link:hover {
        color: #143826;
    }
    .tfi-page-heading {
        font-size: 2rem;
        font-weight: 800;
        color: #111827;
        letter-spacing: -0.02em;
        margin-bottom: 22px;
    }
    .tfi-form-card {
        background: #FFFFFF;
        border: 1px solid #EEF2F0;
        border-radius: 20px;
        padding: 32px;
        box-shadow: 0 4px 20px rgba(15, 23, 42, 0.03);
    }
    .tfi-field-label {
        display: block;
        font-size: 0.88rem;
        font-weight: 700;
        color: #111827;
        margin-bottom: 8px;
    }
    .tfi-dropzone {
        background-color: #F4F5F7;
        border: 1.5px dashed #E2E5E9;
        border-radius: 16px;
        padding: 32px 20px;
        text-align: center;
        cursor: pointer;
        transition: border-color 0.2s ease, background-color 0.2s ease;
    }
    .tfi-dropzone:hover,
    .tfi-dropzone.is-dragover {
        border-color: #4CAB7B;
        background-color: #EAF7F0;
    }
    .tfi-dropzone-icon {
        width: 44px;
        height: 44px;
        border-radius: 12px;
        background-color: #DCFCE7;
        color: #16A34A;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 1.25rem;
        margin-bottom: 10px;
    }
    .tfi-pick-btn {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background-color: #FFFFFF;
        color: #1F2937;
        border: 1px solid #E5E7EB;
        border-radius: 9px;
        padding: 7px 14px;
        font-size: 0.82rem;
        font-weight: 700;
        box-shadow: 0 1px 2px rgba(0, 0, 0, 0.04);
    }
    .tfi-soft-input,
    .tfi-soft-textarea {
        width: 100%;
        background-color: #F4F5F7;
        border: 1px solid transparent;
        border-radius: 10px;
        padding: 12px 14px;
        font-size: 0.88rem;
        font-weight: 500;
        color: #111827;
    }
    .tfi-soft-input::placeholder,
    .tfi-soft-textarea::placeholder {
        color: #9CA3AF;
        font-weight: 400;
    }
    .tfi-soft-input:focus,
    .tfi-soft-textarea:focus {
        outline: none;
        background-color: #FFFFFF;
        border-color: #4CAB7B;
        box-shadow: 0 0 0 3px rgba(76, 171, 123, 0.15);
    }
    .tfi-btn-cancel {
        background-color: #F3F4F6;
        color: #374151;
        border: none;
        border-radius: 10px;
        padding: 10px 20px;
        font-size: 0.88rem;
        font-weight: 700;
        text-decoration: none;
    }
    .tfi-btn-cancel:hover {
        background-color: #E5E7EB;
        color: #111827;
    }
    .tfi-btn-save {
        background-color: #143826;
        color: #FFFFFF;
        border: none;
        border-radius: 10px;
        padding: 10px 20px;
        font-size: 0.88rem;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        gap: 7px;
    }
    .tfi-btn-save:hover {
        background-color: #0B2419;
        color: #FFFFFF;
    }
</style>

<div class="tfi-form-shell">
    <a href="{{ route('admin.promo.index') }}" class="tfi-back-link">
        &larr; Kembali ke Tiket &amp; Promo
    </a>

    <h1 class="tfi-page-heading">
        {{ $isEdit ? 'Edit Paket Tiket & Promo' : 'Tambah Paket Tiket & Promo' }}
    </h1>

    @if($errors->any())
        <div class="alert alert-danger rounded-3 mb-4" role="alert">
            <ul class="mb-0 small">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="tfi-form-card">
        {{-- Foto Banner Paket --}}
        <div class="mb-4">
            <label for="imageInput" class="tfi-field-label">Foto Banner Paket</label>

            <div id="promoDropzone" class="tfi-dropzone">
                @if($isEdit && !empty($promo->image_url))
                    <img id="promoImagePreview" src="{{ $promo->image_url }}" alt="{{ $promo->title }}" class="img-fluid rounded-3 mb-3" style="max-height: 180px; object-fit: cover;">
                    <div id="promoDropzoneText" class="d-none">
                @else
                    <img id="promoImagePreview" src="" alt="Pratinjau Banner" class="img-fluid rounded-3 mb-3 d-none" style="max-height: 180px; object-fit: cover;">
                    <div id="promoDropzoneText">
                @endif
                    <div class="tfi-dropzone-icon">
                        <i class="bi bi-image-fill"></i>
                    </div>
                    <div class="fw-bold" style="color: #1F2937; font-size: 0.92rem;">
                        Tarik &amp; lepas foto banner ke sini atau klik untuk pilih file
                    </div>
                    <div class="mt-1 mb-3" style="color: #9CA3AF; font-size: 0.78rem;">
                        Format yang didukung: JPG, PNG, atau WEBP (Maks. 5MB)
                    </div>
                </div>

                <span id="promoPickTrigger" class="tfi-pick-btn">
                    <i class="bi bi-upload"></i> Pilih File Foto
                </span>
                <div id="promoFileName" class="small mt-2 fw-semibold" style="color: #143826;"></div>
            </div>

            <input
                id="imageInput"
                type="file"
                name="image"
                accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                class="d-none @error('image') is-invalid @enderror"
            >
            @error('image')
                <div class="text-danger small mt-1 fw-semibold">{{ $message }}</div>
            @enderror
        </div>

        {{-- Nama Tampilan Paket / Judul Promo --}}
        <div class="mb-4">
            <label for="title" class="tfi-field-label">Nama Tampilan Paket / Judul Promo</label>
            <input
                id="title"
                type="text"
                name="title"
                value="{{ old('title', $promo->title ?? '') }}"
                required
                class="tfi-soft-input @error('title') is-invalid @enderror"
                placeholder="Contoh: Weekdays & Weekend Pass / Diskon Spesial Rombongan"
            >
            @error('title')
                <div class="text-danger small mt-1 fw-semibold">{{ $message }}</div>
            @enderror
        </div>

        {{-- Sub-judul / Label Singkat --}}
        <div class="mb-4">
            <label for="badge_text" class="tfi-field-label">Sub-judul / Label Singkat</label>
            <input
                id="badge_text"
                type="text"
                name="badge_text"
                value="{{ old('badge_text', $promo->badge_text ?? '') }}"
                class="tfi-soft-input @error('badge_text') is-invalid @enderror"
                placeholder="Contoh: Pass Masuk Wisatawan / Khusus Rombongan & Komunitas"
            >
            @error('badge_text')
                <div class="text-danger small mt-1 fw-semibold">{{ $message }}</div>
            @enderror
        </div>

        {{-- Tarif / Harga & Satuan / Durasi --}}
        @php
            $initialPrice = old('original_price', $promo->original_price ?? '');
            $initialUnit = old('unit_label', '');
            if ($initialUnit === '' && isset($promo)) {
                $initialUnit = $promo->type === 'promo' ? 'promo' : '/org';
            }
        @endphp
        <div class="row g-3 mb-4">
            <div class="col-md-6">
                <label for="original_price" class="tfi-field-label">Tarif / Harga</label>
                <input
                    id="original_price"
                    type="number"
                    step="1"
                    min="0"
                    name="original_price"
                    value="{{ $initialPrice !== '' ? (int) $initialPrice : '' }}"
                    required
                    class="tfi-soft-input @error('original_price') is-invalid @enderror"
                    placeholder="Contoh: 15000 (atau 0 untuk diskon)"
                >
                @error('original_price')
                    <div class="text-danger small mt-1 fw-semibold">{{ $message }}</div>
                @enderror
            </div>
            <div class="col-md-6">
                <label for="unit_label" class="tfi-field-label">Satuan / Durasi</label>
                <input
                    id="unit_label"
                    type="text"
                    name="unit_label"
                    value="{{ $initialUnit }}"
                    class="tfi-soft-input"
                    placeholder="Contoh: /org, / 4 Jam, / paket"
                >
            </div>
        </div>

        {{-- Field pendukung type & discount_percent agar tetap sinkron dengan database --}}
        <div class="row g-3 mb-4">
            <div class="col-md-6">
                <label for="type" class="tfi-field-label">Jenis Item</label>
                <select id="type" name="type" class="tfi-soft-input">
                    <option value="ticket" @selected(old('type', $promo->type ?? 'ticket') === 'ticket')>Tiket</option>
                    <option value="promo" @selected(old('type', $promo->type ?? '') === 'promo')>Promo</option>
                </select>
            </div>
            <div class="col-md-6">
                <label for="discount_percent" class="tfi-field-label">Diskon (%) (Opsional)</label>
                <input
                    id="discount_percent"
                    type="number"
                    min="0"
                    max="100"
                    name="discount_percent"
                    value="{{ old('discount_percent', $promo->discount_percent ?? '') }}"
                    class="tfi-soft-input"
                    placeholder="Contoh: 25"
                >
            </div>
        </div>

        {{-- Batas Berlaku Promo (Opsional) --}}
        <div class="mb-4">
            <label for="valid_until" class="tfi-field-label">Batas Berlaku Promo (Opsional)</label>
            <input
                id="valid_until"
                type="date"
                name="valid_until"
                value="{{ old('valid_until', isset($promo->valid_until) && $promo->valid_until ? $promo->valid_until->format('Y-m-d') : '') }}"
                class="tfi-soft-input @error('valid_until') is-invalid @enderror"
            >
            @error('valid_until')
                <div class="text-danger small mt-1 fw-semibold">{{ $message }}</div>
            @enderror
        </div>

        {{-- Rincian Fasilitas / Syarat & Ketentuan --}}
        <div class="mb-4">
            <div class="d-flex justify-content-between align-items-baseline mb-2">
                <label for="description" class="tfi-field-label mb-0">Rincian Fasilitas / Syarat &amp; Ketentuan</label>
                <span style="color: #9CA3AF; font-size: 0.76rem;">(Tuliskan satu poin per baris)</span>
            </div>
            <textarea
                id="description"
                name="description"
                rows="4"
                class="tfi-soft-textarea @error('description') is-invalid @enderror"
                placeholder="Contoh:&#10;Berenang di 7 kolam mata air alami pegunungan&#10;Akses Waterpark anak dengan seluncuran & ember tumpah&#10;Gratis saung gazebo santai & spot foto taman dinosaurus"
            >{{ old('description', $promo->description ?? '') }}</textarea>
            @error('description')
                <div class="text-danger small mt-1 fw-semibold">{{ $message }}</div>
            @enderror
        </div>

        <input type="hidden" name="is_active" value="1">

        <div class="d-flex justify-content-end align-items-center gap-2 pt-2">
            <a href="{{ route('admin.promo.index') }}" class="tfi-btn-cancel">Batal</a>
            <button type="submit" class="tfi-btn-save">
                <i class="bi bi-cloud-arrow-up"></i>
                <span>{{ $isEdit ? 'Simpan Perubahan' : 'Simpan Paket' }}</span>
            </button>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const dropzone = document.getElementById('promoDropzone');
    const input = document.getElementById('imageInput');
    const preview = document.getElementById('promoImagePreview');
    const dropzoneText = document.getElementById('promoDropzoneText');
    const fileNameEl = document.getElementById('promoFileName');

    if (!dropzone || !input) return;

    function handleFile(file) {
        if (!file) return;
        if (fileNameEl) {
            fileNameEl.textContent = 'File dipilih: ' + file.name;
        }
        const reader = new FileReader();
        reader.onload = function (e) {
            if (preview) {
                preview.src = e.target.result;
                preview.classList.remove('d-none');
            }
            if (dropzoneText) {
                dropzoneText.classList.add('d-none');
            }
        };
        reader.readAsDataURL(file);
    }

    dropzone.addEventListener('click', function () {
        input.click();
    });

    input.addEventListener('change', function () {
        if (this.files && this.files[0]) {
            handleFile(this.files[0]);
        }
    });

    ['dragenter', 'dragover'].forEach(function (eventName) {
        dropzone.addEventListener(eventName, function (e) {
            e.preventDefault();
            e.stopPropagation();
            dropzone.classList.add('is-dragover');
        });
    });

    ['dragleave', 'drop'].forEach(function (eventName) {
        dropzone.addEventListener(eventName, function (e) {
            e.preventDefault();
            e.stopPropagation();
            dropzone.classList.remove('is-dragover');
        });
    });

    dropzone.addEventListener('drop', function (e) {
        const files = e.dataTransfer && e.dataTransfer.files;
        if (files && files[0]) {
            input.files = files;
            handleFile(files[0]);
        }
    });
});
</script>