@extends('layouts.admin')

@section('title', 'Edit Data Admin — The Forest Island Purwokerto CMS')
@section('breadcrumb', 'Manajemen Admin › Edit Admin')

@push('styles')
<style>
    .form-card-clean {
        background-color: #FFFFFF;
        border: 1px solid #EDF2EF;
        border-radius: 1rem;
        padding: 2rem;
        max-width: 720px;
    }
    .form-control-clean,
    .form-select-clean {
        border: 1px solid #C9D2CD;
        border-radius: 10px;
        padding: 0.65rem 0.9rem;
        font-size: 0.9rem;
    }
    .form-control-clean:focus,
    .form-select-clean:focus {
        border-color: #4CAB7B;
        box-shadow: 0 0 0 0.2rem rgba(76, 171, 123, 0.14);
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
        color: #586169;
        padding: 0.25rem;
    }
</style>
@endpush

@section('content')
<div class="mx-auto" style="max-width: 720px;">
    <a href="{{ route('admin.users.index') }}" class="text-decoration-none text-muted small d-inline-flex align-items-center gap-1 mb-2">
        <i class="bi bi-arrow-left"></i> Kembali ke Daftar Admin
    </a>

    <h3 class="fw-extrabold mb-1" style="color: #143826;">Edit Data Admin</h3>
    <p class="text-muted small mb-4">
        Perbarui informasi profil, peran, atau kata sandi akun administrator.
    </p>

    <div class="form-card-clean shadow-sm">
        <form action="{{ route('admin.users.update', $user) }}" method="POST" novalidate>
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label for="name" class="form-label small fw-bold">Nama Lengkap</label>
                <input type="text"
                       id="name"
                       name="name"
                       value="{{ old('name', $user->name) }}"
                       class="form-control form-control-clean @error('name') is-invalid @enderror"
                       required>
                @error('name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="email" class="form-label small fw-bold">Email</label>
                <input type="email"
                       id="email"
                       name="email"
                       value="{{ old('email', $user->email) }}"
                       class="form-control form-control-clean @error('email') is-invalid @enderror"
                       required>
                @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-4">
                <label for="role" class="form-label small fw-bold">Peran / Role</label>
                <select id="role"
                        name="role"
                        class="form-select form-select-clean @error('role') is-invalid @enderror"
                        required>
                    <option value="Super Admin" {{ old('role', $user->role) === 'Super Admin' ? 'selected' : '' }}>
                        Super Admin
                    </option>
                    <option value="Admin Konten" {{ old('role', $user->role) === 'Admin Konten' ? 'selected' : '' }}>
                        Admin Konten
                    </option>
                </select>
                @error('role')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <hr class="my-4" style="border-color: #EDF2EF;">

            <h6 class="fw-bold mb-1" style="color: #1D2024;">Ubah Kata Sandi (Opsional)</h6>
            <p class="text-muted small mb-3">Kosongkan jika tidak ingin mengubah kata sandi.</p>

            <div class="row g-3 mb-4">
                <div class="col-md-6">
                    <label for="password" class="form-label small fw-bold">Kata Sandi Baru</label>
                    <div class="password-wrap">
                        <input type="password"
                               id="password"
                               name="password"
                               class="form-control form-control-clean @error('password') is-invalid @enderror"
                               placeholder="Masukkan kata sandi baru">
                        <button type="button" class="password-toggle-btn" data-target="password" aria-label="Tampilkan kata sandi baru">
                            <i class="bi bi-eye"></i>
                        </button>
                    </div>
                    @error('password')
                        <div class="text-danger mt-1" style="font-size: 0.78rem;">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label for="password_confirmation" class="form-label small fw-bold">Konfirmasi Kata Sandi Baru</label>
                    <div class="password-wrap">
                        <input type="password"
                               id="password_confirmation"
                               name="password_confirmation"
                               class="form-control form-control-clean"
                               placeholder="Ulangi kata sandi baru">
                        <button type="button" class="password-toggle-btn" data-target="password_confirmation" aria-label="Tampilkan konfirmasi kata sandi baru">
                            <i class="bi bi-eye"></i>
                        </button>
                    </div>
                </div>
            </div>

            <hr class="my-4" style="border-color: #EDF2EF;">

            <div class="d-flex justify-content-end gap-2">
                <a href="{{ route('admin.users.index') }}" class="btn btn-light border px-4 rounded-3 small fw-semibold">
                    Batal
                </a>
                <button type="submit" class="btn btn-forest-dark px-4">
                    Simpan Perubahan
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