<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Iconik')</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body>

<div class="app-layout">

    <!-- SIDEBAR -->
    <aside class="sidebar">

        <div class="logo">
            ICONIK
        </div>

        <div class="menu-title">
            Menu
        </div>

        <ul class="menu">

            <li>
                <a href="/" class="active">
                    🏠 Dashboard
                </a>
            </li>

            <li>
                <a href="/employees">
                    👥 Karyawan
                </a>
            </li>

            <li>
                <a href="#">
                    📊 Laporan
                </a>
            </li>

        </ul>


        <div class="menu-title">
            Pengaturan
        </div>

        <ul class="menu">

            <li>
                <a href="#">
                    ⚙️ Pengaturan
                </a>
            </li>

            <li>
                <a href="#">
                    🚪 Keluar
                </a>
            </li>

        </ul>

    </aside>


    <!-- BAGIAN KANAN -->
    <div class="main-wrapper">

        <!-- TOPBAR -->
        <header class="topbar">

            <div class="search-box">
                <input
                    type="text"
                    placeholder="Cari sesuatu..."
                >
            </div>

            <div class="user-area">

                <span>🔔</span>

                <div class="user-avatar">
                    A
                </div>

                <div>
                    <strong>Admin</strong>
                </div>

            </div>

        </header>


        <!-- CONTENT -->
        <main class="content">

            @yield('content')

        </main>

    </div>

</div>

</body>
</html>