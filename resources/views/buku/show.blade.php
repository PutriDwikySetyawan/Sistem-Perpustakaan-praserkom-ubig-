@extends('layouts.app')

@section('title', 'Detail Buku')

@section('content')

{{-- ========================================
     CARD 1: HEADER (judul halaman saja)
     Card ini yang "melayang" di atas topbar
========================================= --}}
<div class="page-title-card">
    <h2 class="fw-bold mb-0">Detail Buku</h2>
</div>

{{-- Breadcrumb kecil, di luar card, di background abu-abu --}}
<div class="d-flex align-items-center gap-2 mb-2 mt-2">
    <div style="width:24px;height:4px;background:#FDD037;border-radius:2px;"></div>
    <span class="fw-semibold">Buku</span>
</div>

{{-- ========================================
     CARD 2: ISI (daftar informasi buku)
========================================= --}}
<div class="card p-4">

    {{-- ========================================
         DAFTAR INFORMASI BUKU
         pakai list sederhana, bukan form karena cuma buat lihat (read-only)
    ========================================= --}}
    <div class="mb-4">
        <div class="row mb-2">
            <div class="col-4 col-md-3 text-muted fw-semibold">Judul Buku</div>
            <div class="col-8 col-md-9">: {{ $buku->judul_buku_X }}</div>
        </div>

        <div class="row mb-2">
            <div class="col-4 col-md-3 text-muted fw-semibold">Penulis</div>
            <div class="col-8 col-md-9">: {{ $buku->penulis }}</div>
        </div>

        <div class="row mb-2">
            <div class="col-4 col-md-3 text-muted fw-semibold">Penerbit</div>
            <div class="col-8 col-md-9">: {{ $buku->penerbit }}</div>
        </div>

        <div class="row mb-2">
            <div class="col-4 col-md-3 text-muted fw-semibold">Tahun Terbit</div>
            <div class="col-8 col-md-9">: {{ $buku->tahun_terbit }}</div>
        </div>

        {{-- Kategori Buku: bisa lebih dari satu (relasi many-to-many),
             ditampilkan sebagai badge biar rapi --}}
        <div class="row mb-2">
            <div class="col-4 col-md-3 text-muted fw-semibold">Kategori Buku</div>
            <div class="col-8 col-md-9">
                @forelse ($buku->kategori as $kategori)
                    <span class="badge bg-info text-dark me-1">{{ $kategori->nama_kategori }}</span>
                @empty
                    <span class="text-muted">Belum ada kategori</span>
                @endforelse
            </div>
        </div>
    </div>

    {{-- Tombol aksi: kembali ke list, atau langsung ke edit --}}
    <div class="d-flex gap-2">
        <a href="{{ route('buku.edit', $buku->id_buku) }}" class="btn btn-tambah" style="padding:8px 20px;border-radius:6px;font-size:13px;font-weight:600;line-height:1.2;">Edit</a>
        <a href="{{ route('buku.index') }}" class="btn btn-outline-secondary" style="padding:8px 20px;border-radius:6px;font-size:13px;font-weight:600;line-height:1.2;">Kembali</a>
    </div>

</div>

@endsection