@extends('layouts.admin')

@section('title', 'Dashboard — The Forest Island Purwokerto CMS')
@section('page-title', 'Dashboard Admin')
@section('breadcrumb', 'The Forest Island Purwokerto')

@push('styles')
<style>
    .dashboard-hero-banner {
        background: linear-gradient(125deg, #0B2419 0%, #143826 55%, #0B2419 100%);
        border-radius: 1.15rem;
        padding: 3.25rem 2.75rem;
        color: #FFFFFF;
        box-shadow: 0 14px 32px rgba(11, 36, 25, 0.16);
    }
    .dashboard-date-pill {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        background-color: rgba(255, 255, 255, 0.1);
        border: 1px solid rgba(255, 255, 255, 0.12);
        color: #E8F8F0;
        font-size: 0.78rem;
        padding: 0.38rem 0.9rem;
        border-radius: 999px;
    }
</style>
@endpush

@section('content')
@php
    $hari = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
    $bulan = [1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];$tanggalSekarang = $hari[now()->dayOfWeek] . ', ' . now()->day . ' ' . $bulan[now()->month] . ' ' . now()->year;
@endphp

<div class="dashboard-hero-banner">
    <div class="dashboard-date-pill mb-4">
        <i class="bi bi-calendar3"></i>
        <span>{{ $tanggalSekarang }}</span>
        <span class="opacity-50">&bull;</span>
        <span class="d-inline-flex align-items-center gap-1 fw-semibold" style="color: #60D59B;">
            <span class="rounded-circle" style="width: 7px; height: 7px; background-color: #60D59B;"></span>
            Sistem Aktif
        </span>
    </div>

    <h1 class="fw-extrabold text-white mb-3" style="font-size: 2.15rem; max-width: 560px; line-height: 1.2;">
        Selamat Datang di Panel Kelola The Forest Island
    </h1>
    <p class="mb-0" style="color: #C9D2CD; max-width: 580px; font-size: 0.96rem; line-height: 1.65;">
        Kelola seluruh konten website wisata alam, paket tiket rekreasi, serta galeri suasana alam terbuka dengan teratur, cepat, dan efisien.
    </p>
</div>
@endsection