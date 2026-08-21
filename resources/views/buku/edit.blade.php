@extends('layouts.app')

@section('title', 'Edit Buku')

@push('styles')
<style>
    /* Samakan ukuran tombol Simpan & Batal — jaga-jaga sampai override
       .page-title-card .btn.btn-tambah dihapus dari app.css */
    .btn-tambah,
    .btn-outline-secondary {
        padding: 8px 20px;
        border-radius: 6px;
        font-size: 13px;
        font-weight: 600;
        line-height: 1.2;
    }
</style>
@endpush

@section('content')

{{-- ========================================
     CARD 1: HEADER (judul halaman saja)
     Card ini yang "melayang" di atas topbar
========================================= --}}
<div class="page-title-card">
    <h2 class="fw-bold mb-0">Edit Buku</h2>
</div>

{{-- Breadcrumb kecil, di luar card, di background abu-abu --}}
<div class="d-flex align-items-center gap-2 mb-2 mt-2">
    <div style="width:24px;height:4px;background:#FDD037;border-radius:2px;"></div>
    <span class="fw-semibold">Buku</span>
</div>

{{-- ========================================
     CARD 2: ISI (form edit buku)
========================================= --}}
<div class="card p-4">

    {{-- Notifikasi kalau ada error validasi --}}
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0 ps-3">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- ========================================
         FORM EDIT BUKU
         method PUT/PATCH ke route buku.update
         wajib pakai @method('PUT') karena HTML form cuma support GET/POST
    ========================================= --}}
    <form action="{{ route('buku.update', $buku->id_buku) }}" method="POST">
        @csrf
        @method('PUT')

        {{-- Input: Nama Buku
             old() diprioritaskan (kalau validasi gagal), fallback ke data $buku --}}
        <div class="mb-3">
            <label for="judul_buku_X" class="form-label fw-semibold">Nama Buku</label>
            <input type="text" name="judul_buku_X" id="judul_buku_X"
                   class="form-control @error('judul_buku_X') is-invalid @enderror"
                   value="{{ old('judul_buku_X', $buku->judul_buku_X) }}">
        </div>

        {{-- Input: Penulis --}}
        <div class="mb-3">
            <label for="penulis" class="form-label fw-semibold">Penulis</label>
            <input type="text" name="penulis" id="penulis"
                   class="form-control @error('penulis') is-invalid @enderror"
                   value="{{ old('penulis', $buku->penulis) }}">
        </div>

        {{-- Input: Penerbit --}}
        <div class="mb-3">
            <label for="penerbit" class="form-label fw-semibold">Penerbit</label>
            <input type="text" name="penerbit" id="penerbit"
                   class="form-control @error('penerbit') is-invalid @enderror"
                   value="{{ old('penerbit', $buku->penerbit) }}">
        </div>

        {{-- Input: Tahun Terbit --}}
        <div class="mb-3">
            <label for="tahun_terbit" class="form-label fw-semibold">Tahun Terbit</label>
            <input type="number" name="tahun_terbit" id="tahun_terbit"
                   class="form-control @error('tahun_terbit') is-invalid @enderror"
                   value="{{ old('tahun_terbit', $buku->tahun_terbit) }}"
                   min="1900" max="{{ date('Y') }}">
        </div>

        {{-- Input: Kategori Buku (select multi)
             $selectedKategori dikirim dari controller -> array id kategori yang sudah terpasang --}}
        <div class="mb-4">
            <label for="kategori" class="form-label fw-semibold">Kategori Buku</label>
            <select name="kategori[]" id="kategori" multiple
                    class="form-select @error('kategori') is-invalid @enderror">
                @foreach ($kategoris as $kategori)
                    @php
                        // ambil pilihan lama kalau validasi gagal, kalau tidak pakai $selectedKategori
                        $terpilih = collect(old('kategori', $selectedKategori))->contains($kategori->id_kategori);
                    @endphp
                    <option value="{{ $kategori->id_kategori }}" {{ $terpilih ? 'selected' : '' }}>
                        {{ $kategori->nama_kategori }}
                    </option>
                @endforeach
            </select>
            <small class="text-muted">Tahan Ctrl (Windows) / Cmd (Mac) untuk pilih lebih dari satu.</small>
        </div>

        {{-- Tombol simpan + batal --}}
        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-tambah">Simpan</button>
            <a href="{{ route('buku.index') }}" class="btn btn-outline-secondary">Batal</a>
        </div>

    </form>

</div>

@endsection