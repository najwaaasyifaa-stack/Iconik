<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <meta name="description"
          content="ICONIK - Sistem Informasi Manajemen Karyawan">

    <title>ICONIK - Manajemen Tim Modern</title>

    @vite([
        'resources/css/landing.css',
        'resources/js/landing.js'
    ])
</head>

<body>

    {{-- =====================================================
         NAVBAR
    ====================================================== --}}

    <header class="navbar">

        <div class="container navbar-inner">

            {{-- LOGO --}}
            <a href="/" class="brand">

                <div class="brand-logo-wrapper">
                    <img
                        src="{{ asset('images/logo-iconik.png') }}"
                        alt="Logo ICONIK"
                        class="brand-logo"
                        onerror="this.style.display='none'; this.parentElement.classList.add('logo-fallback');"
                    >

                    <span class="logo-fallback-text">
                        ICONIK
                    </span>
                </div>

                <div class="brand-text">
                    <span class="brand-name">ICONIK</span>
                    <span class="brand-tagline">
                        Intelligent Management System
                    </span>
                </div>

            </a>


            {{-- NAVIGATION --}}
            <nav class="nav-menu">

                <a href="#features" class="nav-link">
                    Fitur
                </a>

                <a href="#solutions" class="nav-link">
                    Solusi
                </a>

                <a href="#about" class="nav-link">
                    Tentang
                </a>

                <a href="#contact" class="nav-link">
                    Kontak
                </a>

                <a href="/login" class="nav-login">
                    <span class="login-icon">→</span>
                    Login
                </a>

                <a href="/register" class="nav-register">
                    Sign Up
                </a>

            </nav>


            {{-- MOBILE MENU --}}
            <button
                type="button"
                class="mobile-menu-button"
                id="mobileMenuButton"
                aria-label="Buka menu">

                <span></span>
                <span></span>
                <span></span>

            </button>

        </div>

    </header>


    {{-- =====================================================
         MOBILE NAVIGATION
    ====================================================== --}}

    <div class="mobile-menu" id="mobileMenu">

        <a href="#features">
            Fitur
        </a>

        <a href="#solutions">
            Solusi
        </a>

        <a href="#about">
            Tentang
        </a>

        <a href="#contact">
            Kontak
        </a>

        <a href="/login">
            Login
        </a>

        <a href="/register">
            Sign Up
        </a>

    </div>


    {{-- =====================================================
         HERO
    ====================================================== --}}

    <main>

        <section class="hero">

            <div class="container hero-inner">

                {{-- HERO LEFT --}}
                <div class="hero-content">

                    <div class="welcome-badge">
                        <span>👋</span>
                        Selamat datang di era baru manajemen tim
                    </div>


                    <h1 class="hero-title">

                        Revolusikan
                        <span>Manajemen Tim</span>
                        Anda dengan
                        <strong>ICONIK.</strong>

                    </h1>


                    <p class="hero-description">

                        Dari tim kecil hingga perusahaan besar,
                        berdayakan orang-orang Anda dan sederhanakan
                        tugas manajemen dengan sistem yang modern,
                        terintegrasi, dan mudah digunakan.

                    </p>


                    <div class="hero-actions">

                        <a href="#features"
                           class="btn btn-primary">

                            Pelajari ICONIK

                            <span>→</span>

                        </a>

                        <a href="/login"
                           class="btn btn-secondary">

                            Masuk ke Sistem

                        </a>

                    </div>


                    {{-- SEARCH --}}
                    <div class="search-box">

                        <span class="search-icon">
                            ⌕
                        </span>

                        <input
                            type="text"
                            placeholder="Cari fitur, solusi, atau bantuan..."
                            id="landingSearch"
                        >

                        <button type="button">
                            Cari
                        </button>

                    </div>

                </div>


                {{-- HERO RIGHT --}}
                <div class="hero-visual">

                    <div class="hero-circle circle-one"></div>
                    <div class="hero-circle circle-two"></div>


                    <div class="hero-image-wrapper">

                        <img
                            src="{{ asset('images/hero-iconik.png') }}"
                            alt="Tim ICONIK"
                            class="hero-image"
                            onerror="this.style.display='none'; this.parentElement.classList.add('hero-placeholder');"
                        >


                        {{-- FALLBACK --}}
                        <div class="hero-placeholder-content">

                            
                                <img
                        src="{{ asset('images/karyawan.png') }}"
                        alt="Logo ICONIK"
                        class="brand-logo"
                        onerror="this.style.display='none'; this.parentElement.classList.add('logo-fallback');"
                    >
                            

                            
                        </div>

                    </div>

                </div>

            </div>

        </section>


        {{-- =====================================================
             TRUST / STATISTICS
        ====================================================== --}}

        <section class="stats-section">

            <div class="container stats-grid">

                <div class="stat-item">

                    <strong>500+</strong>

                    <span>
                        Perusahaan
                    </span>

                </div>


                <div class="stat-item">

                    <strong>10K+</strong>

                    <span>
                        Karyawan
                    </span>

                </div>


                <div class="stat-item">

                    <strong>99%</strong>

                    <span>
                        Kepuasan Pengguna
                    </span>

                </div>


                <div class="stat-item">

                    <strong>24/7</strong>

                    <span>
                        Sistem Terintegrasi
                    </span>

                </div>

            </div>

        </section>


        {{-- =====================================================
             FEATURES
        ====================================================== --}}

        <section
            class="features-section"
            id="features">

            <div class="container">

                <div class="section-heading">

                    <span class="section-label">
                        FITUR UNGGULAN
                    </span>

                    <h2>
                        Semua yang Anda Butuhkan
                        untuk Mengelola Tim
                    </h2>

                    <p>
                        ICONIK menyediakan solusi lengkap untuk
                        membantu perusahaan mengelola karyawan,
                        pekerjaan, dan perkembangan organisasi
                        secara lebih efektif.
                    </p>

                </div>


                <div class="features-grid">


                    {{-- FEATURE 1 --}}
                    <article class="feature-card">

                        <div class="feature-icon green">
                            👥
                        </div>

                        <h3>
                            Kelola Karyawan
                            Secara Terpadu
                        </h3>

                        <p>
                            Profil lengkap, onboarding,
                            data personal, dan informasi
                            karyawan dalam satu sistem.
                        </p>

                        <a href="#solutions">
                            Pelajari lebih lanjut →
                        </a>

                    </article>


                    {{-- FEATURE 2 --}}
                    <article class="feature-card">

                        <div class="feature-icon blue">
                            ✓
                        </div>

                        <h3>
                            Lacak Keterlibatan
                            Secara Aktif
                        </h3>

                        <p>
                            Monitor kinerja dan keterlibatan
                            tim secara real-time untuk
                            meningkatkan produktivitas.
                        </p>

                        <a href="#solutions">
                            Pelajari lebih lanjut →
                        </a>

                    </article>


                    {{-- FEATURE 3 --}}
                    <article class="feature-card">

                        <div class="feature-icon purple">
                            ▦
                        </div>

                        <h3>
                            Struktur Organisasi
                            Lebih Jelas
                        </h3>

                        <p>
                            Visualisasikan struktur perusahaan,
                            departemen, posisi, dan hubungan
                            antar anggota tim.
                        </p>

                        <a href="#solutions">
                            Pelajari lebih lanjut →
                        </a>

                    </article>


                    {{-- FEATURE 4 --}}
                    <article class="feature-card">

                        <div class="feature-icon orange">
                            ▤
                        </div>

                        <h3>
                            Laporan
                            Mendalam
                        </h3>

                        <p>
                            Hasilkan laporan HR secara otomatis
                            dengan data yang akurat dan
                            mudah dipahami.
                        </p>

                        <a href="#solutions">
                            Pelajari lebih lanjut →
                        </a>

                    </article>


                    {{-- FEATURE 5 --}}
                    <article class="feature-card">

                        <div class="feature-icon pink">
                            ↗
                        </div>

                        <h3>
                            Dashboard
                            Analytics
                        </h3>

                        <p>
                            Pantau statistik dan perkembangan
                            organisasi melalui dashboard
                            informatif dan real-time.
                        </p>

                        <a href="#solutions">
                            Pelajari lebih lanjut →
                        </a>

                    </article>


                    {{-- FEATURE 6 --}}
                    <article class="feature-card">

                        <div class="feature-icon cyan">
                            ⌕
                        </div>

                        <h3>
                            Pencarian
                            Cepat
                        </h3>

                        <p>
                            Temukan data yang dibutuhkan
                            dengan sistem pencarian yang
                            cepat dan user-friendly.
                        </p>

                        <a href="#solutions">
                            Pelajari lebih lanjut →
                        </a>

                    </article>


                </div>

            </div>

        </section>


        {{-- =====================================================
             SOLUTIONS
        ====================================================== --}}

        <section
            class="solutions-section"
            id="solutions">

            <div class="container solutions-inner">

                <div class="solutions-content">

                    <span class="section-label">
                        SOLUSI UNTUK BISNIS
                    </span>

                    <h2>
                        Satu Platform.
                        Banyak Solusi.
                    </h2>

                    <p>
                        ICONIK dirancang untuk membantu berbagai
                        kebutuhan manajemen perusahaan dalam satu
                        platform yang sederhana namun powerful.
                    </p>


                    <div class="solution-list">

                        <div class="solution-item">

                            <span>✓</span>

                            <div>
                                <strong>
                                    Manajemen Karyawan
                                </strong>

                                <p>
                                    Kelola seluruh data karyawan
                                    secara terpusat.
                                </p>
                            </div>

                        </div>


                        <div class="solution-item">

                            <span>✓</span>

                            <div>
                                <strong>
                                    Monitoring Kinerja
                                </strong>

                                <p>
                                    Pantau perkembangan dan
                                    produktivitas tim.
                                </p>
                            </div>

                        </div>


                        <div class="solution-item">

                            <span>✓</span>

                            <div>
                                <strong>
                                    Data Terintegrasi
                                </strong>

                                <p>
                                    Semua informasi tersedia
                                    dalam satu platform.
                                </p>
                            </div>

                        </div>

                    </div>

                </div>


                <div class="solutions-card">

                    <div class="dashboard-preview">

                        <div class="preview-header">

                            <span></span>
                            <span></span>
                            <span></span>

                        </div>


                        <div class="preview-content">

                            <div class="preview-title">
                                Dashboard ICONIK
                            </div>


                            <div class="preview-stats">

                                <div>
                                    <small>Karyawan</small>
                                    <strong>1,248</strong>
                                </div>

                                <div>
                                    <small>Produktivitas</small>
                                    <strong>94%</strong>
                                </div>

                            </div>


                            <div class="chart">

                                <span style="height:35%"></span>
                                <span style="height:55%"></span>
                                <span style="height:45%"></span>
                                <span style="height:70%"></span>
                                <span style="height:62%"></span>
                                <span style="height:88%"></span>
                                <span style="height:76%"></span>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </section>


        {{-- =====================================================
             ABOUT
        ====================================================== --}}

        <section
            class="about-section"
            id="about">

            <div class="container about-inner">

                <div class="about-badge">
                    ✦
                </div>

                <div>

                    <span class="section-label">
                        TENTANG ICONIK
                    </span>

                    <h2>
                        Teknologi yang Membuat
                        Manajemen Lebih Sederhana
                    </h2>

                    <p>
                        ICONIK hadir untuk membantu perusahaan
                        beradaptasi dengan cara kerja modern.
                        Kami menggabungkan teknologi, data,
                        dan pengalaman pengguna untuk menciptakan
                        sistem manajemen yang efisien.
                    </p>

                </div>

            </div>

        </section>


        {{-- =====================================================
             TESTIMONIAL
        ====================================================== --}}

        <section class="testimonial-section">

            <div class="container">

                <div class="section-heading">

                    <span class="section-label">
                        APA KATA PENGGUNA
                    </span>

                    <h2>
                        Dipercaya oleh Tim Modern
                    </h2>

                </div>


                <div class="testimonial-grid">


                    <article class="testimonial-card">

                        <div class="quote">
                            “
                        </div>

                        <p>
                            ICONIK membantu kami mengurangi
                            pekerjaan administratif dan membuat
                            pengelolaan data karyawan jauh lebih
                            mudah.
                        </p>

                        <div class="testimonial-user">

                            <div class="avatar">
                                A
                            </div>

                            <div>
                                <strong>
                                    Andi Pratama
                                </strong>

                                <span>
                                    HR Manager
                                </span>
                            </div>

                        </div>

                    </article>


                    <article class="testimonial-card">

                        <div class="quote">
                            “
                        </div>

                        <p>
                            Dashboard-nya sederhana dan mudah
                            dipahami. Kami bisa melihat kondisi
                            tim tanpa harus membuka banyak file.
                        </p>

                        <div class="testimonial-user">

                            <div class="avatar">
                                S
                            </div>

                            <div>
                                <strong>
                                    Sarah Wijaya
                                </strong>

                                <span>
                                    Operations Manager
                                </span>
                            </div>

                        </div>

                    </article>


                    <article class="testimonial-card">

                        <div class="quote">
                            “
                        </div>

                        <p>
                            Data perusahaan menjadi lebih rapi,
                            terstruktur, dan mudah ditemukan
                            ketika dibutuhkan.
                        </p>

                        <div class="testimonial-user">

                            <div class="avatar">
                                R
                            </div>

                            <div>
                                <strong>
                                    Rizky Maulana
                                </strong>

                                <span>
                                    Team Leader
                                </span>

                            </div>

                        </div>

                    </article>

                </div>

            </div>

        </section>


        {{-- =====================================================
             CTA
        ====================================================== --}}

        <section class="cta-section">

            <div class="container">

                <div class="cta-box">

                    <div>

                        <span class="section-label">
                            MULAI SEKARANG
                        </span>

                        <h2>
                            Siap Membuat Manajemen
                            Lebih ICONIK?
                        </h2>

                        <p>
                            Bergabung dan rasakan pengalaman
                            manajemen tim yang lebih modern.
                        </p>

                    </div>


                    <div class="cta-actions">

                        <a href="/register"
                           class="btn btn-white">

                            Buat Akun

                            <span>→</span>

                        </a>

                        <a href="/login"
                           class="btn btn-outline-white">

                            Login

                        </a>

                    </div>

                </div>

            </div>

        </section>

    </main>


    {{-- =====================================================
         FOOTER
    ====================================================== --}}

    <footer
        class="footer"
        id="contact">

        <div class="container footer-grid">


            <div class="footer-brand">

                <div class="footer-logo">

                    <div class="footer-logo-icon">
                        I
                    </div>

                    <strong>
                        ICONIK
                    </strong>

                </div>

                <p>
                    Intelligent Management System
                    untuk membantu perusahaan
                    mengelola tim secara lebih modern.
                </p>

            </div>


            <div class="footer-column">

                <h4>
                    Produk
                </h4>

                <a href="#features">
                    Fitur
                </a>

                <a href="#solutions">
                    Solusi
                </a>

                <a href="/login">
                    Login
                </a>

                <a href="/register">
                    Sign Up
                </a>

            </div>


            <div class="footer-column">

                <h4>
                    Perusahaan
                </h4>

                <a href="#about">
                    Tentang Kami
                </a>

                <a href="#contact">
                    Kontak
                </a>

                <a href="#">
                    Karier
                </a>

            </div>


            <div class="footer-column">

                <h4>
                    Bantuan
                </h4>

                <a href="#">
                    Pusat Bantuan
                </a>

                <a href="#">
                    FAQ
                </a>

                <a href="#">
                    Kebijakan Privasi
                </a>

                <a href="#">
                    Terms of Service
                </a>

            </div>

        </div>


        <div class="container footer-bottom">

            <span>
                © {{ date('Y') }} ICONIK. All rights reserved.
            </span>

            <div class="social-links">

                <a href="#">
                    f
                </a>

                <a href="#">
                    in
                </a>

                <a href="#">
                    ◎
                </a>

            </div>

        </div>

    </footer>


</body>

</html>