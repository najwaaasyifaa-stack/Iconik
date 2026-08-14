@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')

<h1 class="page-title">Dashboard</h1>
<p class="page-description">
    Selamat datang kembali, Admin 👋
</p>

<div class="stats-grid">

    <div class="stat-card">
        <div class="stat-icon">👥</div>
        <div>
            <h3>128</h3>
            <p>Total Karyawan</p>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon">✅</div>
        <div>
            <h3>120</h3>
            <p>Karyawan Aktif</p>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon">🏢</div>
        <div>
            <h3>8</h3>
            <p>Jumlah Divisi</p>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon">📄</div>
        <div>
            <h3>24</h3>
            <p>Laporan Bulan Ini</p>
        </div>
    </div>

</div>

<div class="activity-card">

    <h3>Aktivitas Terbaru</h3>

    <ul class="activity-list">
        <li>Rina ditambahkan sebagai Staff Marketing</li>
        <li>Laporan Juli berhasil dibuat</li>
        <li>3 karyawan mengajukan cuti</li>
    </ul>

</div>

@endsection