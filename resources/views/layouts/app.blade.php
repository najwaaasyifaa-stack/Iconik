<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0"
    >

    <title> @yield('title', 'Iconik')
    </title>

    {{-- CSS GLOBAL --}}
    @vite([
        'resources/css/app.css',
        'resources/js/app.js'
    ])

    {{-- CSS HALAMAN --}}
    @stack('styles')
</head>

<body>

<div class="app-layout">

    {{-- ================= SIDEBAR ================= --}}
    <aside class="sidebar">

        <img
            src="{{ asset('images/logo-dashboar.png') }}"
            alt="Logo ICONIK"
            class="brand-logo"
            onerror="this.style.display='none'; this.parentElement.classList.add('logo-fallback');"
            >


        <div class="menu-title">
            Menu
        </div>

        <ul class="menu">

            <li>
                <a href="{{ route('dashboard') }}">
                    🏠
                    <span>Dashboard</span>
                </a>
            </li>

            <li>
                <a href="{{ route('employees.index') }}">
                    👥
                    <span>Karyawan</span>
                </a>
            </li>

            <li>
                <a href="{{ route('reports.index') }}">
                    📊
                    <span>Laporan</span>
                </a>
            </li>

        </ul>


        <div class="menu-title">
            Pengaturan
        </div>

        <ul class="menu">

            <li>
                <a href="#">
                    ⚙️
                    <span>Pengaturan</span>
                </a>
            </li>

            <li>
                <a href="#">
                    🚪
                    <span>Keluar</span>
                </a>
            </li>

        </ul>

    </aside>


    {{-- ================= MAIN ================= --}}
    <div class="main-wrapper">


        {{-- ================= TOPBAR ================= --}}
        <header class="topbar">

            <div class="search-box">

                <input
                    type="text"
                    placeholder="Cari sesuatu..."
                >

            </div>


            <div class="user-area">

                <span class="notification">
                    🔔
                </span>

                <div class="user-avatar">
                    A
                </div>

                <strong>
                    Admin
                </strong>

            </div>

        </header>


        {{-- ================= CONTENT ================= --}}
        <main class="content">

            @yield('content')

        </main>

    </div>

</div>


{{-- JS HALAMAN --}}
@stack('scripts')

</body>

</html>