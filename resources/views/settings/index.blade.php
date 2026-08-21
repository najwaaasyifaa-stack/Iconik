@extends('layouts.app')

@section('title', 'Pengaturan')

@push('styles')
    @vite('resources/css/settings.css')
@endpush

@section('content')

<div class="settings-page">

    {{-- HEADER --}}
    <div class="page-header">

        <div>
            <h1 class="page-title">
                Pengaturan
            </h1>

            <p class="page-description">
                Kelola pengaturan sistem informasi ICONIK
            </p>
        </div>

    </div>


    {{-- PENGATURAN UMUM --}}
    <div class="settings-card">

        <div class="settings-card-header">

            <div>
                <h2>Pengaturan Umum</h2>

                <p>
                    Atur informasi dasar sistem.
                </p>
            </div>

        </div>


        <div class="settings-form">

            <div class="form-group">

                <label for="companyName">
                    Nama Perusahaan
                </label>

                <input
                    type="text"
                    id="companyName"
                    value="ICONIK"
                    placeholder="Masukkan nama perusahaan"
                >

            </div>


            <div class="form-group">

                <label for="companyEmail">
                    Email Perusahaan
                </label>

                <input
                    type="email"
                    id="companyEmail"
                    value="admin@iconik.com"
                    placeholder="Masukkan email perusahaan"
                >

            </div>


            <div class="form-group">

                <label for="companyPhone">
                    Nomor Telepon
                </label>

                <input
                    type="text"
                    id="companyPhone"
                    value="021-12345678"
                    placeholder="Masukkan nomor telepon"
                >

            </div>


            <div class="form-group">

                <label for="companyAddress">
                    Alamat
                </label>

                <textarea
                    id="companyAddress"
                    rows="4"
                    placeholder="Masukkan alamat perusahaan"
                >Jakarta, Indonesia</textarea>

            </div>


            <div class="settings-actions">

                <button
                    type="button"
                    class="btn-secondary"
                    id="resetSettings"
                >
                    Reset
                </button>

                <button
                    type="button"
                    class="btn-primary"
                    id="saveSettings"
                >
                    Simpan Perubahan
                </button>

            </div>

        </div>

    </div>


    {{-- PREFERENSI --}}
    <div class="settings-card">

        <div class="settings-card-header">

            <div>
                <h2>Preferensi Sistem</h2>

                <p>
                    Atur preferensi tampilan dan notifikasi.
                </p>
            </div>

        </div>


        <div class="preference-list">

            <div class="preference-item">

                <div>
                    <h3>Notifikasi</h3>

                    <p>
                        Aktifkan notifikasi aktivitas sistem.
                    </p>
                </div>

                <label class="switch">

                    <input
                        type="checkbox"
                        id="notificationToggle"
                        checked
                    >

                    <span class="slider"></span>

                </label>

            </div>


            <div class="preference-item">

                <div>
                    <h3>Konfirmasi Penghapusan</h3>

                    <p>
                        Tampilkan konfirmasi sebelum data dihapus.
                    </p>
                </div>

                <label class="switch">

                    <input
                        type="checkbox"
                        id="deleteConfirmToggle"
                        checked
                    >

                    <span class="slider"></span>

                </label>

            </div>

        </div>

    </div>

</div>

@endsection

@push('scripts')
    @vite('resources/js/settings.js')
@endpush