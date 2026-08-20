<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login | Nesaba Perpus</title>

    @vite([
        'resources/css/app.css',
        'resources/js/app.js'
    ])

</head>

<body class="login-page">

<div class="login-container">

    {{-- ========================================
         CARD LOGIN
    ========================================= --}}
    <div class="login-card">


        {{-- ========================================
             LOGO
             Ganti path jika lokasi logo berbeda
        ========================================= --}}
        <div class="login-logo">

            <img
                src="{{ asset('images/logo.png') }}"
                alt="Logo Nesaba Perpustakaan"
            >

        </div>


        {{-- ========================================
             JUDUL
        ========================================= --}}
        <div class="login-header">

            <h2>
                NESABA PERPUSTAKAAN
            </h2>

            <p>
                Masuk ke Akun Anda
            </p>

        </div>


        {{-- ========================================
             PESAN ERROR
        ========================================= --}}
        @if ($errors->any())

            <div class="login-alert">

                @foreach ($errors->all() as $error)

                    <div>
                        {{ $error }}
                    </div>

                @endforeach

            </div>

        @endif

            
{{-- ========================================
             PESAN SUKSES (misal setelah register)
        ========================================= --}}
        @if (session('success'))

            <div class="login-alert">
                {{ session('success') }}
            </div>

        @endif
        {{-- ========================================
             FORM LOGIN
        ========================================= --}}
        <form
            action="{{ route('login.process') }}"
            method="POST"
        >

            @csrf


            {{-- Email --}}
            <div class="login-form-group">

                <input
                    type="email"
                    name="email"
                    class="login-input"
                    placeholder="Email"
                    value="{{ old('email') }}"
                    required
                >

            </div>


            {{-- Password --}}
            <div class="login-form-group">

                <input
                    type="password"
                    name="password"
                    class="login-input"
                    placeholder="Password"
                    required
                >

            </div>


            {{-- ========================================
                 TOMBOL LOGIN
            ========================================= --}}
            <button
                type="submit"
                class="login-button"
            >
                Login
            </button>

        </form>


        {{-- ========================================
             REGISTER
        ========================================= --}}
        <div class="login-register">

            <span>
                Belum punya akun?
            </span>

            <a href="{{ route('register') }}">
                Daftar di sini
            </a>

        </div>


    </div>

</div>

</body>

</html>