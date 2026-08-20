@extends('layouts.app')

@section('title', 'Peminjaman')

@section('content')

{{-- ========================================
     CARD 1: HEADER (judul + pencarian)
     Card ini yang "melayang" di atas topbar
========================================= --}}
<div class="page-title-card">

    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
        <h2 class="fw-bold mb-0">Peminjaman</h2>

        {{-- Fitur cari cuma untuk Admin & Petugas --}}
        @if (Auth::user()->role->nama_role !== 'Peminjam')
            <form method="GET" action="{{ route('peminjaman.index') }}" class="search-box">
                <input type="text" name="cari" value="{{ $keyword }}"
                       placeholder="Pencarian" class="search-input">
                <button type="submit" class="search-btn">
                    <i class="ti ti-search"></i>
                </button>
            </form>
        @endif
    </div>

</div>

@if (session('success'))
    <div class="alert alert-success py-2">{{ session('success') }}</div>
@endif

{{-- Label di luar card, di background abu-abu --}}
<p class="fw-semibold mb-2 mt-2">List Peminjaman</p>

{{-- ========================================
     CARD 2: ISI DATA (tabel + pagination)
     Tampilan beda sesuai role (Admin/Petugas vs Peminjam)
========================================= --}}
<div class="card p-4">

    <div class="table-responsive">
        <table class="table table-buku align-middle">
            <thead>
                <tr>
                    {{-- kolom Peminjam cuma tampil buat Admin/Petugas --}}
                    @if (Auth::user()->role->nama_role !== 'Peminjam')
                        <th>Peminjam</th>
                    @endif
                    <th>Buku</th>
                    <th>Tanggal Pinjam</th>
                    <th>Tanggal Kembali</th>
                    <th>Status</th>
                    {{-- kolom Action cuma buat Admin (Petugas & Peminjam tidak bisa apa-apa) --}}
                    @if (Auth::user()->role->nama_role === 'Admin')
                        <th class="text-center">Action</th>
                    @endif
                </tr>
            </thead>
            <tbody>
                @forelse ($peminjamans as $peminjaman)
                    <tr>
                        @if (Auth::user()->role->nama_role !== 'Peminjam')
                            <td>{{ $peminjaman->anggota->nama }}</td>
                        @endif

                        <td>{{ $peminjaman->buku->judul_buku }}</td>
                        <td>{{ \Carbon\Carbon::parse($peminjaman->tanggal_pinjam)->translatedFormat('d F Y') }}</td>
                        <td>{{ \Carbon\Carbon::parse($peminjaman->tanggal_kembali)->translatedFormat('d F Y') }}</td>
                       <td>
                    {{-- badge outline, label "Selesai" walau value DB tetap "Dikembalikan" --}}
                    <span class="badge-status {{ $peminjaman->status === 'Dipinjam' ? 'badge-dipinjam' : 'badge-selesai' }}">
                        {{ $peminjaman->status === 'Dipinjam' ? 'Dipinjam' : 'Selesai' }}
                    </span>
                </td>

                        {{-- Action cuma untuk Admin, Petugas & Peminjam tidak dapat kolom ini --}}
                        @if (Auth::user()->role->nama_role === 'Admin')
                            <td class="text-center">

                                {{-- Hapus: buka modal konfirmasi dulu (form tidak langsung submit) --}}
                                <form id="form-hapus-peminjaman-{{ $peminjaman->id_peminjaman }}"
                                      action="{{ route('peminjaman.destroy', $peminjaman->id_peminjaman) }}"
                                      method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                </form>
                                <button type="button" class="btn-icon btn-hapus" title="Hapus"
                                        data-bs-toggle="modal" data-bs-target="#modalHapusPeminjaman"
                                        data-form-id="form-hapus-peminjaman-{{ $peminjaman->id_peminjaman }}">
                                    <i class="ti ti-trash"></i>
                                </button>

                                {{-- Edit: arahkan ke halaman show (dipakai sebagai form edit) --}}
                                <a href="{{ route('peminjaman.show', $peminjaman->id_peminjaman) }}"
                                   class="btn-icon btn-edit" title="Edit">
                                    <i class="ti ti-edit"></i>
                                </a>
                            </td>
                        @endif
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
        {{ $peminjamans->links() }}
    </div>

</div>

{{-- modal hapus, cuma dirender kalau Admin (biar tidak sia-sia di HTML Peminjam/Petugas) --}}
@if (Auth::user()->role->nama_role === 'Admin')
<div class="modal fade" id="modalHapusPeminjaman" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog" style="max-width: 380px; margin: 24px auto;">
        <div class="modal-content" style="border-radius: 12px; border: none; box-shadow: 0 8px 24px rgba(0,0,0,0.2);">
            <div class="modal-body py-3 px-4">
                <p class="mb-3 fw-semibold text-start" style="font-size: 0.95rem;">
                    Yakin ingin menghapus data peminjaman ini?
                </p>
                <div class="d-flex justify-content-end gap-2">
                    <button type="button" id="btnKonfirmasiHapusPeminjaman"
                            class="btn" style="background:#0295A9; color:#fff; border-radius:8px; padding:6px 20px; font-size:0.9rem;">
                        Ya
                    </button>
                    <button type="button" class="btn"
                            style="background:#E9ECEF; color:#212529; border-radius:8px; padding:6px 20px; font-size:0.9rem;"
                            data-bs-dismiss="modal">
                        Tidak
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
@endif

@endsection

@push('scripts')
<script>
    // konfirmasi hapus peminjaman, pola sama seperti Buku & Kategori
    let formTargetPeminjaman = null;

    document.querySelectorAll('.btn-hapus[data-bs-target="#modalHapusPeminjaman"]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            formTargetPeminjaman = this.getAttribute('data-form-id');
        });
    });

    document.getElementById('btnKonfirmasiHapusPeminjaman')?.addEventListener('click', function () {
        if (formTargetPeminjaman) {
            document.getElementById(formTargetPeminjaman).submit();
        }
    });
</script>
@endpush