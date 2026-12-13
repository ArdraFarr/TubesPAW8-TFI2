@extends('layouts.admin')

@section('title', 'Registrasi Admin Baru — The Forest Island Purwokerto CMS')
@section('breadcrumb', 'Manajemen Admin › Registrasi Admin Baru')

@push('styles')
<style>
    .form-card-clean {
        background-color: #ffffff;
        border: 1px solid #e6ece8;
        border-radius: 1rem;
        padding: 2rem;
        max-width: 720px;
    }
    .form-control-clean,
    .form-select-clean {
        border: 1px solid #d5e0d9;
        border-radius: 10px;
        padding: 0.65rem 0.9rem;
        font-size: 0.9rem;
    }
    .form-control-clean:focus,
    .form-select-clean:focus {
        border-color: #25c26e;
        box-shadow: 0 0 0 0.2rem rgba(37, 194, 110, 0.12);
    }
    .password-wrap {
        position: relative;
    }
    .password-wrap input {
        padding-right: 2.6rem;
    }
    .password-toggle-btn {
        position: absolute;
        right: 0.65rem;
        top: 50%;
        transform: translateY(-50%);
        border: none;
        background: transparent;
        color: #6b7d72;
        padding: 0.25rem;
    }
    .info-banner-soft {
        background-color: #e9f7ef;
        border: 1px solid #ccebd8;
        color: #166534;
        border-radius: 10px;
        padding: 0.9rem 1rem;
        font-size: 0.84rem;
    }
</style>
@endpush

@section('content')
<div class="mx-auto" style="max-width: 720px;">
    <a href="{{ route('admin.users.index') }}" class="text-decoration-none text-muted small d-inline-flex align-items-center gap-1 mb-2">
        <i class="bi bi-arrow-left"></i> Kembali ke Daftar Admin
    </a>

    <h3 class="fw-bold mb-1" style="color: #14422c;">Registrasi Admin Baru</h3>
    <p class="text-muted small mb-4">
        Daftarkan akun admin internal baru untuk mengelola konten CMS The Forest Island.
    </p>

    <div class="form-card-clean shadow-sm">
        <form action="{{ route('admin.users.store') }}" method="POST" novalidate>
            @csrf

            <div class="mb-3">
                <label for="name" class="form-label small fw-bold">
                    Nama Lengkap <span class="text-danger">*</span>
                </label>
                <input type="text"
                       id="name"
                       name="name"
                       value="{{ old('name') }}"
                       class="form-control form-control-clean @error('name') is-invalid @enderror"
                       placeholder="Masukkan nama lengkap admin"
                       required>
                @error('name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="email" class="form-label small fw-bold">
                    Email <span class="text-danger">*</span>
                </label>
                <input type="email"
                       id="email"
                       name="email"
                       value="{{ old('email') }}"
                       class="form-control form-control-clean @error('email') is-invalid @enderror"
                       placeholder="contoh@forestisland.id"
                       required>
                @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="role" class="form-label small fw-bold">
                    Peran / Role <span class="text-danger">*</span>
                </label>
                <select id="role"
                        name="role"
                        class="form-select form-select-clean @error('role') is-invalid @enderror"
                        required>
                    <option value="Admin Konten" {{ old('role', 'Admin Konten') === 'Admin Konten' ? 'selected' : '' }}>
                        Admin Konten
                    </option>
                    <option value="Super Admin" {{ old('role') === 'Super Admin' ? 'selected' : '' }}>
                        Super Admin
                    </option>
                </select>
                @error('role')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="row g-3 mb-4">
                <div class="col-md-6">
                    <label for="password" class="form-label small fw-bold">
                        Kata Sandi <span class="text-danger">*</span>
                    </label>
                    <div class="password-wrap">
                        <input type="password"
                               id="password"
                               name="password"
                               class="form-control form-control-clean @error('password') is-invalid @enderror"
                               placeholder="Minimal 8 karakter"
                               required>
                        <button type="button" class="password-toggle-btn" data-target="password" aria-label="Tampilkan kata sandi">
                            <i class="bi bi-eye"></i>
                        </button>
                    </div>
                    @error('password')
                        <div class="text-danger mt-1" style="font-size: 0.78rem;">{{ $message }}</div>
                    @else
                        <div class="form-text" style="font-size: 0.76rem;">Minimal 8 karakter</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label for="password_confirmation" class="form-label small fw-bold">
                        Konfirmasi Kata Sandi <span class="text-danger">*</span>
                    </label>
                    <div class="password-wrap">
                        <input type="password"
                               id="password_confirmation"
                               name="password_confirmation"
                               class="form-control form-control-clean"
                               placeholder="Ulangi kata sandi"
                               required>
                        <button type="button" class="password-toggle-btn" data-target="password_confirmation" aria-label="Tampilkan konfirmasi kata sandi">
                            <i class="bi bi-eye"></i>
                        </button>
                    </div>
                </div>
            </div>

            <div class="info-banner-soft d-flex align-items-start gap-2 mb-4">
                <i class="bi bi-info-circle mt-1"></i>
                <span>Akun baru hanya dapat didaftarkan oleh admin yang sudah login demi keamanan portal internal.</span>
            </div>

            <hr class="my-4" style="border-color: #e6ece8;">

            <div class="d-flex justify-content-end gap-2">
                <a href="{{ route('admin.users.index') }}" class="btn btn-light border px-4 rounded-3 small fw-semibold">
                    Batal
                </a>
                <button type="submit" class="btn btn-forest-dark px-4">
                    Daftarkan Admin
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.querySelectorAll('.password-toggle-btn').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const target = document.getElementById(this.dataset.target);
            const icon = this.querySelector('i');
            if (target.type === 'password') {
                target.type = 'text';
                icon.classList.replace('bi-eye', 'bi-eye-slash');
            } else {
                target.type = 'password';
                icon.classList.replace('bi-eye-slash', 'bi-eye');
            }
        });
    });
</script>
@endpush