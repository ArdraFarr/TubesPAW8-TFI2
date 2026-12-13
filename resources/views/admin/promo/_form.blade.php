@if($errors->any())
    <div class="alert alert-danger rounded-3 mb-4" role="alert">
        <div class="fw-bold mb-1"><i class="bi bi-exclamation-triangle-fill me-1"></i> Periksa kembali input Anda:</div>
        <ul class="mb-0 small">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="row g-3">
    <div class="col-md-8">
        <label for="title" class="form-label fw-bold" style="color: #143826;">Judul Tiket / Promo <span class="text-danger">*</span></label>
        <input
            type="text"
            id="title"
            name="title"
            value="{{ old('title', $promo->title ?? '') }}"
            class="form-control @error('title') is-invalid @enderror"
            style="border-color: #EDF2EF;"
            placeholder="Contoh: Tiket Masuk Weekday atau Promo Keluarga Hemat"
            required
        >
        @error('title')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-4">
        <label for="type" class="form-label fw-bold" style="color: #143826;">Jenis <span class="text-danger">*</span></label>
        <select
            id="type"
            name="type"
            class="form-select @error('type') is-invalid @enderror"
            style="border-color: #EDF2EF;"
            required
        >
            @php $selectedType = old('type', $promo->type ?? 'promo'); @endphp
            <option value="promo" @selected($selectedType === 'promo')>Promo</option>
            <option value="ticket" @selected($selectedType === 'ticket')>Tiket</option>
        </select>
        @error('type')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-12">
        <label for="description" class="form-label fw-bold" style="color: #143826;">Deskripsi &amp; Syarat Ketentuan</label>
        <textarea
            id="description"
            name="description"
            rows="4"
            class="form-control @error('description') is-invalid @enderror"
            style="border-color: #EDF2EF;"
            placeholder="Tuliskan detail fasilitas tiket atau syarat & ketentuan promo..."
        >{{ old('description', $promo->description ?? '') }}</textarea>
        @error('description')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-4">
        <label for="original_price" class="form-label fw-bold" style="color: #143826;">Harga Normal (Rp) <span class="text-danger">*</span></label>
        <input
            type="number"
            step="0.01"
            min="0"
            id="original_price"
            name="original_price"
            value="{{ old('original_price', $promo->original_price ?? 0) }}"
            class="form-control @error('original_price') is-invalid @enderror"
            style="border-color: #EDF2EF;"
            required
        >
        @error('original_price')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-4">
        <label for="promo_price" class="form-label fw-bold" style="color: #143826;">Harga Promo (Rp)</label>
        <input
            type="number"
            step="0.01"
            min="0"
            id="promo_price"
            name="promo_price"
            value="{{ old('promo_price', $promo->promo_price ?? '') }}"
            class="form-control @error('promo_price') is-invalid @enderror"
            style="border-color: #EDF2EF;"
            placeholder="Kosongkan jika harga normal"
        >
        @error('promo_price')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-4">
        <label for="discount_percent" class="form-label fw-bold" style="color: #143826;">Diskon (%)</label>
        <input
            type="number"
            min="0"
            max="100"
            id="discount_percent"
            name="discount_percent"
            value="{{ old('discount_percent', $promo->discount_percent ?? '') }}"
            class="form-control @error('discount_percent') is-invalid @enderror"
            style="border-color: #EDF2EF;"
            placeholder="0 - 100"
        >
        @error('discount_percent')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-4">
        <label for="badge_text" class="form-label fw-bold" style="color: #143826;">Label Badge</label>
        <input
            type="text"
            id="badge_text"
            name="badge_text"
            value="{{ old('badge_text', $promo->badge_text ?? '') }}"
            class="form-control @error('badge_text') is-invalid @enderror"
            style="border-color: #EDF2EF;"
            placeholder="Contoh: Terlaris, Weekday, Hemat"
        >
        @error('badge_text')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-4">
        <label for="quota" class="form-label fw-bold" style="color: #143826;">Kuota</label>
        <input
            type="number"
            min="0"
            id="quota"
            name="quota"
            value="{{ old('quota', $promo->quota ?? '') }}"
            class="form-control @error('quota') is-invalid @enderror"
            style="border-color: #EDF2EF;"
            placeholder="Kosongkan jika tidak terbatas"
        >
        @error('quota')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-4">
        <label for="image" class="form-label fw-bold" style="color: #143826;">Gambar (JPG, PNG, WEBP, maks 2MB)</label>
        <input
            type="file"
            id="image"
            name="image"
            accept=".jpg,.jpeg,.png,.webp"
            class="form-control @error('image') is-invalid @enderror"
            style="border-color: #EDF2EF;"
        >
        @error('image')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror

        @if(!empty($promo) && $promo->image_url)
            <div class="mt-2 d-flex align-items-center gap-2">
                <img src="{{ $promo->image_url }}" alt="{{ $promo->title }}" style="width: 64px; height: 48px; object-fit: cover; border-radius: 8px; border: 1px solid #EDF2EF;">
                <span class="small" style="color: #586169;">Gambar saat ini</span>
            </div>
        @endif
    </div>

    <div class="col-md-6">
        <label for="valid_from" class="form-label fw-bold" style="color: #143826;">Berlaku Mulai</label>
        <input
            type="date"
            id="valid_from"
            name="valid_from"
            value="{{ old('valid_from', isset($promo) && $promo->valid_from ? $promo->valid_from->format('Y-m-d') : '') }}"
            class="form-control @error('valid_from') is-invalid @enderror"
            style="border-color: #EDF2EF;"
        >
        @error('valid_from')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label for="valid_until" class="form-label fw-bold" style="color: #143826;">Berlaku Sampai</label>
        <input
            type="date"
            id="valid_until"
            name="valid_until"
            value="{{ old('valid_until', isset($promo) && $promo->valid_until ? $promo->valid_until->format('Y-m-d') : '') }}"
            class="form-control @error('valid_until') is-invalid @enderror"
            style="border-color: #EDF2EF;"
        >
        @error('valid_until')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-12 pt-2">
        <div class="form-check form-switch">
            <input
                class="form-check-input"
                type="checkbox"
                role="switch"
                id="is_active"
                name="is_active"
                value="1"
                @checked(old('is_active', $promo->is_active ?? true))
            >
            <label class="form-check-label fw-bold" for="is_active" style="color: #143826;">
                Aktifkan &amp; tampilkan di halaman publik
            </label>
        </div>
    </div>
</div>