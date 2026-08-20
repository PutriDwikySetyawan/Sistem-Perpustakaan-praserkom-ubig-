@extends('layouts.app')

@section('title', 'Edit Kategori')

@section('content')

{{-- ========================================
     CARD 1: HEADER (judul halaman saja)
     Card ini yang "melayang" di atas topbar
========================================= --}}
<div class="page-title-card">
    <h2 class="fw-bold mb-0">Edit Kategori Buku</h2>
</div>

{{-- Breadcrumb kecil, di luar card, di background abu-abu --}}
<div class="d-flex align-items-center gap-2 mb-2 mt-2">
    <div style="width:24px;height:4px;background:#FDD037;border-radius:2px;"></div>
    <span class="fw-semibold">Kategori Buku</span>
</div>

{{-- ========================================
     CARD 2: ISI (form edit kategori)
========================================= --}}
<div class="card p-4">

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0 ps-3">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('kategori.update', $kategori->id_kategori) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-4">
            <label for="nama_kategori" class="form-label fw-semibold">Kategori Buku</label>
            <input type="text" name="nama_kategori" id="nama_kategori"
                   class="form-control @error('nama_kategori') is-invalid @enderror"
                   value="{{ old('nama_kategori', $kategori->nama_kategori) }}">
        </div>

        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-tambah">Simpan</button>
            <a href="{{ route('kategori.index') }}" class="btn btn-outline-secondary">Batal</a>
        </div>

    </form>

</div>

@endsection