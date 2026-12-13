@php
    $isEdit = $isEdit ?? (isset($promo) && !empty($promo->exists));
@endphp
@csrf
@if($isEdit)
    @method('PUT')
@endif

<div class="mb-4">
    <a href="{{ route('admin.promo.index') }}" class="text-decoration-none fw-semibold small" style="color: #64748B;">
        &larr; Kembali ke Tiket &amp; Promo
    </a>
    <h1 class="fw-extrabold mt-2 mb-1" style="font-size: 2rem; color: #0F172A;">
        {{ $isEdit ? 'Edit Paket Tiket & Promo' : 'Tambah Paket Tiket & Promo' }}
    </h1>
</div>

@if($errors->any())
    <div class="alert alert-danger rounded-3 mb-4" role="alert">
        <ul class="mb-0 small">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="bg-white border rounded-4 p-4 p-md-5" style="border-color: #E2E8F0 !important; max-width: 780px;">
    {{-- Foto Banner Paket --}}
    <div class="mb-4">
        <label for="imageInput" class="form-label fw-bold" style="color: #0F172A;">Foto Banner Paket</label>

        <label for="imageInput" class="d-block text-center p-4 rounded-4" style="background-color: #F8FAFC; border: 1.5px dashed #CBD5E1; cursor: pointer;">
            @if($isEdit && !empty($promo->image_url))
                <img id="promoImagePreview" src="{{ $promo->image_url }}" alt="{{ $promo->title }}" class="img-fluid rounded-3 mb-3" style="max-height: 190px; object-fit: cover;">
            @else
                <img id="promoImagePreview" src="" alt="Pratinjau Banner" class="img-fluid rounded-3 mb-3 d-none" style="max-height: 190px; object-fit: cover;">
                <div id="promoUploadPlaceholder">
                    <div class="d-inline-flex align-items-center justify-content-center rounded-3 mb-2" style="width: 46px; height: 46px; background-color: #DCFCE7; color: #16A34A;">
                        <i class="bi bi-image fs-4"></i>
                    </div>
                    <div class="fw-bold" style="color: #0F172A;">Tarik &amp; lepas foto banner ke sini atau klik untuk pilih file</div>
                    <div class="small mt-1 mb-3" style="color: #64748B;">Format yang didukung: JPG, PNG, atau WEBP (Maks. 5MB)</div>
                </div>
            @endif

            <span class="btn btn-sm bg-white border rounded-3 px-3 py-2 fw-bold" style="color: #0F172A; border-color: #E2E8F0 !important;">
                <i class="bi bi-upload me-1"></i> Pilih File Foto
            </span>
        </label>

        <input
            id="imageInput"
            type="file"
            name="image"
            accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
            class="form-control mt-2 @error('image') is-invalid @enderror"
        >
        @error('image')
            <div class="invalid-feedback d-block">{{ $message }}</div>
        @enderror
    </div>

    {{-- Nama Tampilan Paket / Judul Promo --}}
    <div class="mb-4">
        <label for="title" class="form-label fw-bold" style="color: #0F172A;">Nama Tampilan Paket / Judul Promo</label>
        <input
            id="title"
            type="text"
            name="title"
            value="{{ old('title', $promo->title ?? '') }}"
            required
            class="form-control border-0 rounded-3 py-3 px-3 @error('title') is-invalid @enderror"
            style="background-color: #F1F5F9; font-weight: 500;"
            placeholder="Contoh: Weekdays & Weekend Pass / Diskon Spesial Rombongan"
        >
        @error('title')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    {{-- Jenis & Sub-judul / Label Singkat --}}
    <div class="row g-3 mb-4">
        <div class="col-md-5">
            <label for="type" class="form-label fw-bold" style="color: #0F172A;">Jenis Item</label>
            <select
                id="type"
                name="type"
                required
                class="form-select border-0 rounded-3 py-3 px-3 @error('type') is-invalid @enderror"
                style="background-color: #F1F5F9; font-weight: 500;"
            >
                <option value="ticket" @selected(old('type', $promo->type ?? 'ticket') === 'ticket')>Tiket</option>
                <option value="promo" @selected(old('type', $promo->type ?? '') === 'promo')>Promo</option>
            </select>
            @error('type')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        <div class="col-md-7">
            <label for="badge_text" class="form-label fw-bold" style="color: #0F172A;">Sub-judul / Label Singkat</label>
            <input
                id="badge_text"
                type="text"
                name="badge_text"
                value="{{ old('badge_text', $promo->badge_text ?? '') }}"
                class="form-control border-0 rounded-3 py-3 px-3 @error('badge_text') is-invalid @enderror"
                style="background-color: #F1F5F9; font-weight: 500;"
                placeholder="Contoh: Pass Masuk Wisatawan / Khusus Rombongan & Komunitas"
            >
            @error('badge_text')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
    </div>

    {{-- Tarif / Harga Normal & Harga Promo --}}
    <div class="row g-3 mb-4">
        <div class="col-md-6">
            <label for="original_price" class="form-label fw-bold" style="color: #0F172A;">Tarif / Harga Normal (Rp)</label>
            <input
                id="original_price"
                type="number"
                step="0.01"
                min="0"
                name="original_price"
                value="{{ old('original_price', $promo->original_price ?? 0) }}"
                required
                class="form-control border-0 rounded-3 py-3 px-3 @error('original_price') is-invalid @enderror"
                style="background-color: #F1F5F9; font-weight: 500;"
                placeholder="Contoh: 15000"
            >
            @error('original_price')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        <div class="col-md-6">
            <label for="promo_price" class="form-label fw-bold" style="color: #0F172A;">Harga Promo (Rp, Opsional)</label>
            <input
                id="promo_price"
                type="number"
                step="0.01"
                min="0"
                name="promo_price"
                value="{{ old('promo_price', $promo->promo_price ?? '') }}"
                class="form-control border-0 rounded-3 py-3 px-3 @error('promo_price') is-invalid @enderror"
                style="background-color: #F1F5F9; font-weight: 500;"
                placeholder="Kosongkan jika pakai harga normal"
            >
            @error('promo_price')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
    </div>

    {{-- Diskon, Kuota, & Batas Berlaku --}}
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <label for="discount_percent" class="form-label fw-bold" style="color: #0F172A;">Diskon (%)</label>
            <input
                id="discount_percent"
                type="number"
                min="0"
                max="100"
                name="discount_percent"
                value="{{ old('discount_percent', $promo->discount_percent ?? '') }}"
                class="form-control border-0 rounded-3 py-3 px-3 @error('discount_percent') is-invalid @enderror"
                style="background-color: #F1F5F9; font-weight: 500;"
                placeholder="Contoh: 25"
            >
            @error('discount_percent')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        <div class="col-md-4">
            <label for="quota" class="form-label fw-bold" style="color: #0F172A;">Kuota</label>
            <input
                id="quota"
                type="number"
                min="0"
                name="quota"
                value="{{ old('quota', $promo->quota ?? '') }}"
                class="form-control border-0 rounded-3 py-3 px-3 @error('quota') is-invalid @enderror"
                style="background-color: #F1F5F9; font-weight: 500;"
                placeholder="Opsional"
            >
            @error('quota')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        <div class="col-md-4">
            <label for="valid_until" class="form-label fw-bold" style="color: #0F172A;">Batas Berlaku Promo (Opsional)</label>
            <input
                id="valid_until"
                type="date"
                name="valid_until"
                value="{{ old('valid_until', isset($promo->valid_until) && $promo->valid_until ? $promo->valid_until->format('Y-m-d') : '') }}"
                class="form-control border-0 rounded-3 py-3 px-3 @error('valid_until') is-invalid @enderror"
                style="background-color: #F1F5F9; font-weight: 500;"
            >
            @error('valid_until')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
    </div>

    {{-- Rincian Fasilitas / Syarat & Ketentuan --}}
    <div class="mb-4">
        <div class="d-flex justify-content-between align-items-baseline mb-1">
            <label for="description" class="form-label fw-bold mb-0" style="color: #0F172A;">Rincian Fasilitas / Syarat &amp; Ketentuan</label>
            <span class="small" style="color: #94A3B8;">Tuliskan satu poin per baris</span>
        </div>
        <textarea
            id="description"
            name="description"
            rows="4"
            class="form-control border-0 rounded-3 py-3 px-3 @error('description') is-invalid @enderror"
            style="background-color: #F1F5F9; font-weight: 500;"
            placeholder="Berenang di 7 kolam mata air alami pegunungan&#10;Akses Waterpark anak dengan seluncuran & ember tumpah&#10;Gratis saung gazebo santai & spot foto taman dinosaurus"
        >{{ old('description', $promo->description ?? '') }}</textarea>
        @error('description')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    {{-- Status Aktif --}}
    <div class="form-check form-switch mb-4">
        <input type="hidden" name="is_active" value="0">
        <input
            class="form-check-input"
            type="checkbox"
            role="switch"
            id="is_active"
            name="is_active"
            value="1"
            @checked((bool) old('is_active', $promo->is_active ?? true))
        >
        <label class="form-check-label fw-bold" for="is_active" style="color: #0F172A;">
            Aktifkan &amp; tampilkan ke halaman publik
        </label>
    </div>

    <hr class="my-4" style="border-color: #E2E8F0;">

    <div class="d-flex justify-content-end gap-2">
        <a href="{{ route('admin.promo.index') }}" class="btn border-0 rounded-3 px-4 py-2 fw-bold" style="background-color: #F1F5F9; color: #334155;">
            Batal
        </a>
        <button type="submit" class="btn rounded-3 px-4 py-2 fw-bold text-white" style="background-color: #143826;">
            <i class="bi bi-cloud-arrow-up me-1"></i> {{ $isEdit ? 'Simpan Perubahan' : 'Simpan Paket' }}
        </button>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const input = document.getElementById('imageInput');
    const preview = document.getElementById('promoImagePreview');
    const placeholder = document.getElementById('promoUploadPlaceholder');

    if (!input || !preview) return;

    input.addEventListener('change', function () {
        const file = this.files && this.files[0];
        if (!file) return;

        const reader = new FileReader();
        reader.onload = function (e) {
            preview.src = e.target.result;
            preview.classList.remove('d-none');
            if (placeholder) placeholder.classList.add('d-none');
        };
        reader.readAsDataURL(file);
    });
});
</script>