@extends('layouts.app')

@section('title', 'Laporan Peminjaman')

@push('styles')
<style>
    .table-buku input[type="checkbox"] {
        accent-color: var(--nesaba-teal);
        cursor: pointer;
    }
</style>
@endpush

@section('content')

{{-- ========================================
     CARD 1: HEADER (judul + cari + baris filter tanggal + tombol cetak)
     Card ini yang "melayang" di atas topbar
========================================= --}}
<div class="page-title-card">

    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
        <h2 class="fw-bold mb-0">Laporan Peminjaman</h2>

        {{-- Fitur cari --}}
        <form method="GET" action="{{ route('laporan.index') }}" class="search-box" id="formFilter">
            <input type="text" name="cari" value="{{ $keyword }}"
                   placeholder="Pencarian" class="search-input">
            <button type="submit" class="search-btn">
                <i class="ti ti-search"></i>
            </button>
        </form>
    </div>

    {{-- ========================================
         BARIS FILTER: Tanggal Pinjam, Tanggal Kembali, Tombol Cetak
         pakai form GET yang sama biar filter ikut ke query string
    ========================================= --}}
    <form method="GET" action="{{ route('laporan.index') }}" class="d-flex justify-content-end align-items-end gap-2 flex-wrap">
        {{-- keyword ikut dikirim ulang biar tidak hilang saat filter tanggal disubmit --}}
        <input type="hidden" name="cari" value="{{ $keyword }}">

        <div>
            <label class="form-label mb-1 small text-muted">Tanggal Pinjam</label>
            <input type="date" name="tanggal_pinjam" class="form-control form-control-sm"
                   value="{{ $tanggalPinjam }}">
        </div>

        <div>
            <label class="form-label mb-1 small text-muted">Tanggal Kembali</label>
            <input type="date" name="tanggal_kembali" class="form-control form-control-sm"
                   value="{{ $tanggalKembali }}">
        </div>

        <button type="submit" class="btn btn-tambah">Terapkan</button>

        {{-- tombol Cetak: buka route cetak PDF di tab baru, filter yang sama ikut terbawa --}}
        <a href="{{ route('laporan.cetak', request()->query()) }}" target="_blank" class="btn"
           style="background:#0295A9; color:#fff;">
            Cetak
        </a>
    </form>

</div>

{{-- Label di luar card, di background abu-abu --}}
<p class="fw-semibold mb-2 mt-2">List Laporan</p>

{{-- ========================================
     CARD 2: ISI DATA (tabel + pagination)
     menampilkan SEMUA peminjaman (dipinjam maupun sudah dikembalikan)
========================================= --}}
<div class="card p-4">

    <div class="table-responsive">
        <table class="table table-buku align-middle">
            <thead>
                <tr>
                    <th style="width:30px"><input type="checkbox" id="checkAll"></th>
                    <th>Peminjam</th>
                    <th>Buku</th>
                    <th>Tanggal Pinjam</th>
                    <th>Tanggal Kembali</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($laporans as $laporan)
                    <tr>
                        <td><input type="checkbox" name="selected[]" value="{{ $laporan->id_peminjaman }}"></td>
                        <td>{{ $laporan->anggota->nama }}</td>
                        <td>{{ $laporan->buku->judul_buku_X }}</td>
                        <td>{{ \Carbon\Carbon::parse($laporan->tanggal_pinjam)->translatedFormat('d F Y') }}</td>
                        <td>{{ \Carbon\Carbon::parse($laporan->tanggal_kembali)->translatedFormat('d F Y') }}</td>
                        <td>
                        <span class="badge-status {{ $laporan->status === 'Dipinjam' ? 'badge-dipinjam' : 'badge-selesai' }}">
                            {{ $laporan->status === 'Dipinjam' ? 'Dipinjam' : 'Selesai' }}
                        </span>
                    </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">
                            Belum ada data peminjaman.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-3">
        {{ $laporans->links() }}
    </div>

</div>

@endsection