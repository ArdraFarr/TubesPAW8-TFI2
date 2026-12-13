@extends('layouts.app')

@section('title', 'Login Admin — The Forest Island Purwokerto')

@push('styles')
<style>
    .login-section {
        background-color: #f6f9f6;
        min-height: calc(100vh - 160px);
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 3.5rem 1rem;
    }
    .login-card-mockup {
        width: 100%;
        max-width: 430px;
        background-color: #ffffff;
        border: 1px solid #e9f0eb;
        border-radius: 1.25rem;
        box-shadow: 0 18px 40px rgba(20, 66, 44, 0.08);
        padding: 2.25rem 2rem;
    }
    .portal-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
        background-color: #dcfce7;
        color: #166534;
        font-size: 0.68rem;
        font-weight: 700;
        letter-spacing: 0.06em;
        padding: 0.35rem 0.75rem;
        border-radius: 999px;
        text-transform: uppercase;
    }
    .input-mockup-group {
        background-color: #f1f4f2;
        border: 1px solid transparent;
        border-radius: 10px;
        padding: 0.2rem 0.75rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
        transition: border-color 0.2s ease, background-color 0.2s ease;
    }
    .input-mockup-group:focus-within {
        background-color: #ffffff;
        border-color: #25c26e;
    }
    .input-mockup-group input {
        background: transparent;
        border: none;
        box-shadow: none !important;
        padding: 0.55rem 0.25rem;
        font-size: 0.9rem;
    }
    .btn-login-submit {
        background-color: #14422c;
        color: #ffffff;
        border: none;
        border-radius: 999px;
        padding: 0.78rem 1.25rem;
        font-weight: 600;
        font-size: 0.92rem;
    }
    .btn-login-submit:hover {
        background-color: #0e3120;
        color: #ffffff;
    }
</style>
@endpush

@section('content')
<section class="login-section">
    <div class="login-card-mockup">
        <span class="portal-badge mb-3">
            <span class="rounded-circle" style="width: 6px; height: 6px; background-color: #22c55e;"></span>
            Portal Internal Admin
        </span>

        <h3 class="fw-bold mb-1" style="color: #14422c;">Login</h3>
        <p class="text-muted small mb-4">
            Masuk ke dasbor pengelolaan The Forest Island Purwokerto.
        </p>

        @if (session('success'))
            <div class="alert alert-success small py-2 border-0">{{ session('success') }}</div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger small py-2 border-0">
                <ul class="mb-0 ps-3">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('login.post') }}" method="POST" novalidate>
            @csrf

            <div class="mb-3">
                <label for="email" class="form-label small fw-bold text-dark">Email</label>
                <div class="input-mockup-group @error('email') border-danger @enderror">
                    <i class="bi bi-person text-muted"></i>
                    <input type="email"
                           class="form-control"
                           id="email"
                           name="email"
                           value="{{ old('email') }}"
                           placeholder="Masukkan email admin"
                           required autofocus>
                </div>
                @error('email')
                    <div class="text-danger mt-1" style="font-size: 0.78rem;">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="password" class="form-label small fw-bold text-dark">Kata Sandi</label>
                <div class="input-mockup-group @error('password') border-danger @enderror">
                    <i class="bi bi-lock text-muted"></i>
                    <input type="password"
                           class="form-control"
                           id="password"
                           name="password"
                           placeholder="Masukkan kata sandi"
                           required>
                    <button type="button" class="btn btn-link text-muted p-0 border-0" id="toggleLoginPassword" aria-label="Tampilkan kata sandi">
                        <i class="bi bi-eye"></i>
                    </button>
                </div>
                @error('password')
                    <div class="text-danger mt-1" style="font-size: 0.78rem;">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-check mb-4">
                <input class="form-check-input" type="checkbox" name="remember" id="remember">
                <label class="form-check-label small text-muted" for="remember">
                    Ingat saya di perangkat ini
                </label>
            </div>

            <button type="submit" class="btn btn-login-submit w-100">
                Masuk ke Sistem
            </button>
        </form>
    </div>
</section>
@endsection

@push('scripts')
<script>
    document.getElementById('toggleLoginPassword')?.addEventListener('click', function () {
        const input = document.getElementById('password');
        const icon = this.querySelector('i');
        if (input.type === 'password') {
            input.type = 'text';
            icon.classList.replace('bi-eye', 'bi-eye-slash');
        } else {
            input.type = 'password';
            icon.classList.replace('bi-eye-slash', 'bi-eye');
        }
    });
</script>
@endpush