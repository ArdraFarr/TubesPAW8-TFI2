@extends('layouts.admin')

@section('title', 'Dashboard — The Forest Island Purwokerto CMS')
@section('page-title', 'Dashboard Admin')
@section('breadcrumb', 'The Forest Island Purwokerto')

@push('styles')
<style>
    .dashboard-hero-banner {
        background: linear-gradient(125deg, #103725 0%, #164931 55%, #0f3322 100%);
        border-radius: 1.15rem;
        padding: 3rem 2.75rem;
        color: #ffffff;
        box-shadow: 0 14px 32px rgba(16, 55, 37, 0.16);
    }
    .dashboard-date-pill {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        background-color: rgba(255, 255, 255, 0.1);
        border: 1px solid rgba(255, 255, 255, 0.12);
        color: #e6f4ec;
        font-size: 0.78rem;
        padding: 0.38rem 0.9rem;
        border-radius: 999px;
    }
    .stat-card-clean {
        background-color: #ffffff;
        border: 1px solid #e6ece8;
        border-radius: 1rem;
        padding: 1.25rem;
    }
</style>
@endpush

@section('content')
@php
    $hari = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
    $bulan = [1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
    $tanggalSekarang = $hari[now()->dayOfWeek] . ', ' . now()->day . ' ' . $bulan[now()->month] . ' ' . now()->year;
@endphp

<div class="dashboard-hero-banner mb-4">
    <div class="dashboard-date-pill mb-4">
        <i class="bi bi-calendar3"></i>
        <span>{{ $tanggalSekarang }}</span>
        <span class="opacity-50">&bull;</span>
        <span class="d-inline-flex align-items-center gap-1 fw-semibold" style="color: #4ade80;">
            <span class="rounded-circle" style="width: 7px; height: 7px; background-color: #4ade80;"></span>
            Sistem Aktif
        </span>
    </div>

    <h1 class="fw-bold mb-3" style="font-size: 2.15rem; max-width: 560px; line-height: 1.2;">
        Selamat Datang di Panel Kelola The Forest Island
    </h1>
    <p class="mb-0" style="color: #b7d7c5; max-width: 580px; font-size: 0.96rem; line-height: 1.65;">
        Kelola seluruh konten website wisata alam, paket tiket rekreasi, serta galeri suasana alam terbuka dengan teratur, cepat, dan efisien.
    </p>
</div>

<div class="row g-3">
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card-clean d-flex align-items-center justify-content-between">
            <div>
                <div class="text-muted small">Tiket &amp; Promo</div>
                <h4 class="fw-bold mb-0 mt-1">{{ $stats['promos'] ?? 0 }}</h4>
            </div>
            <div class="rounded-3 bg-success bg-opacity-10 text-success p-2 px-3">
                <i class="bi bi-ticket-perforated fs-5"></i>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="stat-card-clean d-flex align-items-center justify-content-between">
            <div>
                <div class="text-muted small">Galeri Foto</div>
                <h4 class="fw-bold mb-0 mt-1">{{ $stats['galleries'] ?? 0 }}</h4>
            </div>
            <div class="rounded-3 bg-primary bg-opacity-10 text-primary p-2 px-3">
                <i class="bi bi-images fs-5"></i>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="stat-card-clean d-flex align-items-center justify-content-between">
            <div>
                <div class="text-muted small">Wahana &amp; Fasilitas</div>
                <h4 class="fw-bold mb-0 mt-1">{{ $stats['wahanas'] ?? 0 }}</h4>
            </div>
            <div class="rounded-3 bg-warning bg-opacity-10 text-warning p-2 px-3">
                <i class="bi bi-water fs-5"></i>
            </div>
        </div>
    </div>

    @if (auth()->user()->role === 'Super Admin')
        <div class="col-sm-6 col-xl-3">
            <div class="stat-card-clean d-flex align-items-center justify-content-between">
                <div>
                    <div class="text-muted small">Total Akun Admin</div>
                    <h4 class="fw-bold mb-0 mt-1">{{ $stats['users'] ?? 0 }}</h4>
                </div>
                <div class="rounded-3 bg-dark bg-opacity-10 text-dark p-2 px-3">
                    <i class="bi bi-people fs-5"></i>
                </div>
            </div>
        </div>
    @endif
</div>
@endsection