<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Register | Nesaba Perpus</title>

    @vite([
        'resources/css/app.css',
        'resources/js/app.js'
    ])

</head>

<body class="login-page">

<div class="login-container">

    {{-- ========================================
         CARD REGISTER
    ========================================= --}}
    <div class="login-card register-card">


        {{-- ========================================
             LOGO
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
                Buat Akun Peminjam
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
             FORM REGISTER
        ========================================= --}}
        <form
            action="{{ route('register.process') }}"
            method="POST"
        >

            @csrf


            {{-- Nama Lengkap --}}
            <div class="login-form-group">

                <input
                    type="text"
                    name="nama"
                    class="login-input"
                    value="{{ old('nama') }}"
                    placeholder="Nama Lengkap"
                    required
                >

            </div>


            {{-- Email --}}
            <div class="login-form-group">

                <input
                    type="email"
                    name="email"
                    class="login-input"
                    value="{{ old('email') }}"
                    placeholder="Email"
                    required
                >

            </div>


            {{-- Nomor Telepon --}}
            <div class="login-form-group">

                <input
                    type="text"
                    name="no_hp"
                    class="login-input"
                    value="{{ old('no_hp') }}"
                    placeholder="Nomor Telepon"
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


            {{-- Konfirmasi Password --}}
            <div class="login-form-group">

                <input
                    type="password"
                    name="password_confirmation"
                    class="login-input"
                    placeholder="Konfirmasi Password"
                    required
                >

            </div>


            {{-- ========================================
                 TOMBOL REGISTER
            ========================================= --}}
            <button
                type="submit"
                class="login-button"
            >
                Daftar
            </button>

        </form>


        {{-- ========================================
             LINK LOGIN
        ========================================= --}}
        <div class="login-register">

            <span>
                Sudah punya akun?
            </span>

            <a href="{{ route('login') }}">
                Login
            </a>

        </div>


    </div>

</div>

</body>

</html>