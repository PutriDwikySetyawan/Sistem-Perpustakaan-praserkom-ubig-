@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')

<div class="page-title-card">
    <h2 class="fw-bold mb-0">Dashboard</h2>
</div>

<div class="row g-4">

    <div class="col-md-6 col-xl-6">
        <div class="stat-card stat-card-danger d-flex align-items-center gap-3">
            <div class="stat-icon-box"><i class="ti ti-user"></i></div>
            <div>
                <p class="stat-label mb-1">Anggota</p>
                <h3 class="stat-value">{{ $totalAnggota }}</h3>
            </div>
        </div>
    </div>

    <div class="col-md-6 col-xl-6">
        <div class="stat-card d-flex align-items-center gap-3">
            <div class="stat-icon-box"><i class="ti ti-user"></i></div>
            <div>
                <p class="stat-label mb-1">Buku</p>
                <h3 class="stat-value">{{ $totalBuku }}</h3>
            </div>
        </div>
    </div>

    <div class="col-md-6 col-xl-6">
        <div class="stat-card d-flex align-items-center gap-3">
            <div class="stat-icon-box"><i class="ti ti-clipboard-plus"></i></div>
            <div>
                <p class="stat-label mb-1">Dipinjam</p>
                <h3 class="stat-value">{{ $totalDipinjam }}</h3>
            </div>
        </div>
    </div>

    <div class="col-md-6 col-xl-6">
        <div class="stat-card d-flex align-items-center gap-3">
            <div class="stat-icon-box"><i class="ti ti-clipboard-check"></i></div>
            <div>
                <p class="stat-label mb-1">Dikembalikan</p>
                <h3 class="stat-value">{{ $totalDikembalikan }}</h3>
            </div>
        </div>
    </div>

</div>

@endsection