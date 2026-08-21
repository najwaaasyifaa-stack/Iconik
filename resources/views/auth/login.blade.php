<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Login - ICONIK</title>

    @vite([
        'resources/css/login.css',
        'resources/js/login.js'
    ])
</head>

<body>

    <div class="login-page">

        <div class="login-container">

            {{-- ================= LOGO ================= --}}
            <div class="login-logo">
                <img
                    src="{{ asset('images/logo-dashboard.png') }}"
                    alt="ICONIK"
                >
            </div>


            {{-- ================= ILLUSTRATION ================= --}}
            <div class="login-illustration">
                {{-- Bisa ditambahkan gambar ilustrasi nanti --}}
            </div>


            {{-- ================= LOGIN CARD ================= --}}
            <div class="login-card">

                {{-- HEADER --}}
                <div class="login-header">

                    <h1>
                        Masuk ke Akun Anda
                    </h1>

                    <p>
                        Masuk ke akun anda untuk mengelola tim dan aktivitas
                        perusahaan dengan ICONIK.
                    </p>

                </div>


                {{-- ERROR --}}
                @if ($errors->any())
                    <div class="login-error">
                        {{ $errors->first() }}
                    </div>
                @endif


                {{-- SUCCESS --}}
                @if (session('success'))
                    <div class="login-success">
                        {{ session('success') }}
                    </div>
                @endif


                {{-- ================= FORM ================= --}}
                <form
                    method="POST"
                    action="{{ route('login') }}"
                    class="login-form"
                >

                    @csrf


                    {{-- EMAIL --}}
                    <div class="form-group">

                        <label for="email">
                            Email
                        </label>

                        <input
                            type="email"
                            id="email"
                            name="email"
                            placeholder="Email"
                            value="{{ old('email') }}"
                            autocomplete="email"
                            required
                            autofocus
                        >

                    </div>


                    {{-- PASSWORD --}}
                    <div class="form-group">

                        <label for="password">
                            Kata Sandi
                        </label>

                        <div class="password-wrapper">

                            <input
                                type="password"
                                id="password"
                                name="password"
                                placeholder="Kata Sandi"
                                autocomplete="current-password"
                                required
                            >

                            <button
                                type="button"
                                id="togglePassword"
                                class="password-toggle"
                                aria-label="Tampilkan password"
                            >
                                 👁
                            </button>

                        </div>

                    </div>


                    {{-- FORGOT PASSWORD --}}
                    <div class="forgot-password">

                        <a href="#">
                            Lupa Kata Sandi?
                        </a>

                    </div>


                    {{-- LOGIN --}}
                    <button
                        type="submit"
                        class="btn-login"
                    >
                        Masuk
                    </button>

                </form>


                {{-- ================= GOOGLE ================= --}}
                <a
                    href="#"
                    class="google-button"
                >

                    <span class="google-icon">
                        G
                    </span>

                    <span>
                        Daftar dengan Google
                    </span>

                </a>


                {{-- ================= REGISTER ================= --}}
                <div class="register-text">

                    Belum punya akun?

                    <a href="#">
                        Daftar Sekarang.
                    </a>

                </div>

            </div>


            {{-- ================= FOOTER ================= --}}
            <div class="login-footer">

                © {{ date('Y') }} ICONIK. All rights reserved.

            </div>

        </div>

    </div>

</body>

</html>