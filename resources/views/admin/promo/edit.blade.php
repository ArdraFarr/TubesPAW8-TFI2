@extends('layouts.admin')

@section('title', 'Edit Paket Tiket & Promo')
@section('breadcrumb', 'Tiket & Promo › Edit Paket')

@section('content')
    <form action="{{ route('admin.promo.update', $promo) }}" method="POST" enctype="multipart/form-data">
        @include('admin.promo._form', ['isEdit' => true, 'promo' => $promo])
    </form>
@endsection
<style>
    .btn-forest-dark {
        background-color: #143826;
        border-color: #143826;
        color: #FFFFFF;
        font-weight: 700;
    }
    .btn-forest-dark:hover,
    .btn-forest-dark:focus {
        background-color: #0B2419;
        border-color: #0B2419;
        color: #FFFFFF;
    }
    .btn-forest-outline {
        background-color: transparent;
        border-color: #4CAB7B;
        color: #143826;
        font-weight: 700;
    }
    .btn-forest-outline:hover,
    .btn-forest-outline:focus {
        background-color: #E8F8F0;
        border-color: #143826;
        color: #0B2419;
    }
</style>

@section('content')
<div style="font-family: 'Plus Jakarta Sans', sans-serif; color: #1D2024;">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h1 class="h3 fw-extrabold mb-1" style="color: #143826;">Edit Tiket / Promo</h1>
            <p class="mb-0" style="color: #586169; font-weight: 500;">
                Perbarui informasi untuk <strong>{{ $promo->title }}</strong>.
            </p>
        </div>
        <a href="{{ route('admin.promo.index') }}" class="btn btn-forest-outline rounded-3">
            <i class="bi bi-arrow-left me-1"></i> Kembali
        </a>
    </div>

    <div class="card border-0 rounded-4 shadow-sm" style="border: 1px solid #EDF2EF !important;">
        <div class="card-body p-4">
            <form action="{{ route('admin.promo.update', $promo) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                @include('admin.promo._form', ['promo' => $promo])

                <div class="d-flex justify-content-end gap-2 mt-4 pt-3" style="border-top: 1px solid #EDF2EF;">
                    <a href="{{ route('admin.promo.index') }}" class="btn btn-forest-outline px-4 rounded-3">Batal</a>
                    <button type="submit" class="btn btn-forest-dark px-4 rounded-3">
                        <i class="bi bi-save me-1"></i> Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection