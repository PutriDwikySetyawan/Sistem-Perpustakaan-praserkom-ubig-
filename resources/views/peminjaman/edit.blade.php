@extends('layouts.app')

@section('title', 'Edit Peminjaman')

@section('content')

{{-- ========================================
     CARD 1: HEADER (judul halaman saja)
     Card ini yang "melayang" di atas topbar
========================================= --}}
<div class="page-title-card">
    <h2 class="fw-bold mb-0">Edit Peminjaman</h2>
</div>

{{-- Breadcrumb kecil, di luar card, di background abu-abu --}}
<div class="d-flex align-items-center gap-2 mb-2 mt-2">
    <div style="width:24px;height:4px;background:#FDD037;border-radius:2px;"></div>
    <span class="fw-semibold">Peminjaman</span>
</div>

{{-- ========================================
     CARD 2: ISI (form edit peminjaman)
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

    <form action="{{ route('peminjaman.update', $peminjaman->id_peminjaman) }}" method="POST">
        @csrf
        @method('PUT')

        {{-- field readonly: Peminjam, Buku, Tanggal Pinjam (tidak boleh diubah sesuai soal) --}}
        <div class="mb-3">
            <label class="form-label fw-semibold">Peminjam</label>
            <input type="text" class="form-control" value="{{ $peminjaman->anggota->nama }}" disabled>
        </div>

        <div class="mb-3">
            <label class="form-label fw-semibold">Buku</label>
            <input type="text" class="form-control" value="{{ $peminjaman->buku->judul_buku_X }}" disabled>
        </div>

        <div class="mb-3">
            <label class="form-label fw-semibold">Tanggal Pinjam</label>
            <input type="text" class="form-control"
                   value="{{ \Carbon\Carbon::parse($peminjaman->tanggal_pinjam)->translatedFormat('d F Y') }}" disabled>
        </div>

        {{-- field yang BOLEH diubah --}}
        <div class="mb-3">
            <label for="tanggal_kembali" class="form-label fw-semibold">Tanggal Kembali</label>
            <input type="date" name="tanggal_kembali" id="tanggal_kembali"
                   class="form-control @error('tanggal_kembali') is-invalid @enderror"
                   value="{{ old('tanggal_kembali', $peminjaman->tanggal_kembali) }}">
        </div>

        <div class="mb-4">
            <label for="status" class="form-label fw-semibold">Status</label>
            <select name="status" id="status"
                    class="form-select @error('status') is-invalid @enderror">
                <option value="Dipinjam" {{ old('status', $peminjaman->status) === 'Dipinjam' ? 'selected' : '' }}>
                    Dipinjam
                </option>
                <option value="Dikembalikan" {{ old('status', $peminjaman->status) === 'Dikembalikan' ? 'selected' : '' }}>
                    Dikembalikan
                </option>
            </select>
        </div>

        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-tambah">Simpan</button>
            <a href="{{ route('peminjaman.index') }}" class="btn btn-outline-secondary">Batal</a>
        </div>

    </form>

</div>

@endsection