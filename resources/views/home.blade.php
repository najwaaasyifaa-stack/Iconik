@extends('layouts.app')

@section('title', 'Dashboard')

@push('styles')
    @vite('resources/css/dashboard.css')
@endpush

@section('content')

<div class="dashboard-page">

    {{-- ================= HEADER ================= --}}
    <div class="page-header">

        <div>
            <h1 class="page-title">
                Dashboard
            </h1>

            <p class="page-description">
                Selamat datang kembali di ICONIK 👋
            </p>
        </div>

        <div class="dashboard-date">
            {{ now()->format('d M Y') }}
        </div>

    </div>


    {{-- ================= STATISTICS ================= --}}
    <div class="stats-grid">

        <div class="stat-card">
            <div class="stat-icon">
                👥
            </div>

            <div class="stat-info">
                <span class="stat-label">
                    Total Karyawan
                </span>

                <strong class="stat-value">
                    0
                </strong>
            </div>
        </div>


        <div class="stat-card">
            <div class="stat-icon">
                ✅
            </div>

            <div class="stat-info">
                <span class="stat-label">
                    Karyawan Aktif
                </span>

                <strong class="stat-value">
                    0
                </strong>
            </div>
        </div>


        <div class="stat-card">
            <div class="stat-icon">
                🏢
            </div>

            <div class="stat-info">
                <span class="stat-label">
                    Departemen
                </span>

                <strong class="stat-value">
                    0
                </strong>
            </div>
        </div>


        <div class="stat-card">
            <div class="stat-icon">
                📊
            </div>

            <div class="stat-info">
                <span class="stat-label">
                    Laporan
                </span>

                <strong class="stat-value">
                    0
                </strong>
            </div>
        </div>

    </div>


   

@endsection