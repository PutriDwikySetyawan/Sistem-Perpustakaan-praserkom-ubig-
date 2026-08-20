<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="stylesheet" href="https://unpkg.com/@tabler/icons-webfont@latest/dist/tabler-icons.min.css">

    <title>
        @yield('title', 'Dashboard') | Nesaba Perpustakaan
    </title>

    @vite([
        'resources/css/app.css',
        'resources/js/app.js'
    ])

</head>

<body>

<div class="d-flex min-vh-100">

     {{-- ========================================
            SIDEBAR
    ========================================= --}}

<aside class="sidebar">

    {{-- User Header (avatar inisial, nama, role) --}}
    <div class="sidebar-header">

        @auth
            <div class="sidebar-logo">
                {{ strtoupper(substr(Auth::user()->nama, 0, 1)) }}
            </div>

            <div>
                <h5 class="mb-0 fw-bold">{{ Auth::user()->nama }}</h5>
                <small>{{ Auth::user()->role->nama_role }}</small>
            </div>
        @endauth

    </div>


{{-- ========================================
     MENU SIDEBAR
========================================= --}}
<div class="sidebar-menu">

    @if (Auth::user()->role->nama_role !== 'Peminjam')
    <p class="sidebar-label">Dashboard</p>

    <a href="{{ route('dashboard') }}"
       class="sidebar-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
        <span class="sidebar-icon"><i class="bi bi-grid-1x2"></i></span>
        <span>Dashboard</span>
    </a>
@endif

    @if (Auth::user()->role->nama_role !== 'Peminjam')

        <p class="sidebar-label mt-3">Master</p>

        {{-- Buku: icon buku terbuka --}}
        <a
            href="{{ route('buku.index') }}"
            class="sidebar-link {{ request()->routeIs('buku.*') ? 'active' : '' }}"
        >
            <span class="sidebar-icon">
                <i class="bi bi-book"></i>
            </span>
            <span>
                Buku
            </span>
        </a>

        {{-- Kategori: icon tag/label, dibedakan dari Buku --}}
        <a
            href="{{ route('kategori.index') }}"
            class="sidebar-link {{ request()->routeIs('kategori.*') ? 'active' : '' }}"
        >
            <span class="sidebar-icon">
                <i class="bi bi-tag"></i>
            </span>
            <span>
                Kategori
            </span>
        </a>

    @endif

   @if (Auth::user()->role->nama_role === 'Peminjam')

    <p class="sidebar-label mt-3">Peminjaman</p>

    <a
        href="{{ route('peminjaman.create') }}"
        class="sidebar-link {{ request()->routeIs('peminjaman.create') ? 'active' : '' }}"
    >
        <span class="sidebar-icon">
            <i class="bi bi-journal-bookmark"></i>
        </span>
        <span>
            Pinjam Buku
        </span>
    </a>
    @endif

    {{-- Peminjaman: muncul untuk semua role, isinya nanti difilter beda-beda di controller --}}
   
    <a href="{{ route('peminjaman.index') }}"
    class="sidebar-link {{ request()->routeIs('peminjaman.index') || request()->routeIs('peminjaman.show') ? 'active' : '' }}"
>
        <span class="sidebar-icon">
            <i class="bi bi-clipboard2-plus"></i>
        </span>
        <span>
            Peminjaman
        </span>
    </a>

    {{-- Laporan: icon bar chart, khusus Admin --}}
    @if (Auth::user()->role->nama_role === 'Admin')
    <a href="{{ route('laporan.index') }}" class="sidebar-link">
        <span class="sidebar-icon"><i class="bi bi-bar-chart"></i></span>
        <span>Laporan</span>
    </a>
    @endif

</div>

    {{-- ========================================
         BAGIAN BAWAH SIDEBAR (cuma tombol Keluar)
    ========================================= --}}
    <div class="sidebar-bottom">

        <form action="{{ route('logout') }}" method="POST">
            @csrf

            <button type="submit" class="sidebar-link sidebar-logout w-100 border-0">
                <span class="sidebar-icon">
                    <i class="bi bi-box-arrow-left"></i>
                </span>
                <span>Keluar</span>
            </button>
        </form>

    </div>

</aside>


    {{-- ========================================
         CONTENT AREA
    ========================================= --}}
    <div class="main-content flex-grow-1">


        {{-- ========================================
             TOPBAR
        ========================================= --}}
    <header class="topbar">

            <div class="topbar-left">
                <button class="topbar-toggle" type="button">
                    <i class="bi bi-list"></i>
                </button>
                <span class="topbar-date">
                    {{ now()->translatedFormat('d F Y') }}
                </span>
            </div>

            @auth
                <div class="topbar-greeting">
                    Hi, {{ Auth::user()->nama }}
                </div>
            @endauth

</header>


        {{-- ========================================
             ISI HALAMAN
        ========================================= --}}
        <main class="content">

            @yield('content')

        </main>


    </div>

</div>

{{-- WAJIB: render semua script yang di-push dari child view (misal konfirmasi hapus) --}}
@stack('scripts')

</body>

</html>