@extends('layouts.app')

@section('title', 'Buku')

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
     CARD 1: HEADER (judul + tombol tambah + pencarian)
     Card ini yang "melayang" di atas topbar
========================================= --}}
<div class="page-title-card">

    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">

        <div class="d-flex align-items-center gap-3">
            <h2 class="fw-bold mb-0">Buku</h2>

            <a href="{{ route('buku.create') }}" class="btn btn-tambah">
                Tambah
            </a>

             <a href="{{('') }}" class="btn btn-refresh">
                Refresh Halaman
            </a>
        </div>

        <form method="GET" action="{{ route('buku.index') }}" class="search-box">
            <input type="text" name="cari" value="{{ $keyword }}"
                   placeholder="Pencarian" class="search-input">
            <button type="submit" class="search-btn">
                <i class="ti ti-search"></i>
            </button>
        </form>
    </div>

</div>

@if (session('success'))
    <div class="alert alert-success py-2">{{ session('success') }}</div>
@endif

{{-- Label di luar card, di background abu-abu --}}
<p class="fw-semibold mb-2 mt-2">List Buku</p>

{{-- ========================================
     CARD 2: ISI DATA (tabel + pagination)
========================================= --}}
<div class="card p-4">

    {{-- ========================================
         TABEL BUKU
    ========================================= --}}
    <div class="table-responsive">
        <table class="table table-buku align-middle">
            <thead>
                <tr>
                    <th style="width:30px"><input type="checkbox" id="checkAll"></th>
                    <th>Judul Buku</th>
                    <th>Penulis</th>
                    <th>Penerbit</th>
                    <th>Tahun Terbit</th>
                    <th class="text-center">Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($bukus as $buku)
                    <tr>
                        <td><input type="checkbox" name="selected[]" value="{{ $buku->id_buku }}"></td>
                        <td>{{ $buku->judul_buku_X }}</td>
                        <td>{{ $buku->penulis }}</td>
                        <td>{{ $buku->penerbit }}</td>
                        <td>{{ $buku->tahun_terbit }}</td>

                        <td class="text-center">

                            {{-- Hapus: cuma tampil kalau BUKAN role Petugas
                                 Form ini TIDAK langsung submit, tapi cuma "disimpan" dulu
                                 dan disubmit lewat modal konfirmasi di bawah --}}
                            @if (Auth::user()->role->nama_role !== 'Petugas')
                                <form id="form-hapus-{{ $buku->id_buku }}"
                                      action="{{ route('buku.destroy', $buku->id_buku) }}"
                                      method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                </form>

                                {{-- type="button" (BUKAN submit) supaya tidak langsung hapus,
                                     tapi buka modal dulu. data-form-id nunjuk ke form di atas --}}
                                <button type="button" class="btn-icon btn-hapus" title="Hapus"
                                        data-bs-toggle="modal" data-bs-target="#modalHapusBuku"
                                        data-form-id="form-hapus-{{ $buku->id_buku }}">
                                    <i class="ti ti-trash"></i>
                                </button>
                            @endif

                            <a href="{{ route('buku.edit', $buku->id_buku) }}"
                               class="btn-icon btn-edit" title="Edit">
                                <i class="ti ti-edit"></i>
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">
                            Belum ada data buku.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-3">
        {{ $bukus->links() }}
    </div>

</div>

{{-- ========================================
     MODAL KONFIRMASI HAPUS
     tetap 2 baris (atas-bawah), tapi teks rata kiri & tombol rata kanan
========================================= --}}
<div class="modal fade" id="modalHapusBuku" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog" style="max-width: 380px; margin: 24px auto;">
        <div class="modal-content" style="border-radius: 12px; border: none; box-shadow: 0 8px 24px rgba(0,0,0,0.2);">
            <div class="modal-body py-3 px-4">

                {{-- Baris atas: teks pertanyaan, rata kiri --}}
                <p class="mb-3 fw-semibold text-start" style="font-size: 0.95rem;">
                    Yakin ingin menghapus data ini?
                </p>

                {{-- Baris bawah: tombol Ya & Tidak, rata kanan --}}
                <div class="d-flex justify-content-end gap-2">
                    <button type="button" id="btnKonfirmasiHapus"
                            class="btn"
                            style="background:#0295A9; color:#fff; border-radius:8px; padding:6px 20px; font-size:0.9rem;">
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
@endsection

@push('scripts')
<script>
    // ========================================
    // MODAL HAPUS: simpan form mana yang mau disubmit
    // ========================================
    let formTarget = null; // nampung id form yang akan disubmit

    // saat tombol hapus (icon trash) diklik, simpan form-id nya
    document.querySelectorAll('.btn-hapus').forEach(function (btn) {
        btn.addEventListener('click', function () {
            formTarget = this.getAttribute('data-form-id');
        });
    });

    // saat tombol "Ya" di modal diklik, submit form yang sudah disimpan
    document.getElementById('btnKonfirmasiHapus')?.addEventListener('click', function () {
        if (formTarget) {
            document.getElementById(formTarget).submit();
        }
    });

    // Checkbox "pilih semua"
    document.getElementById('checkAll')?.addEventListener('change', function () {
        document.querySelectorAll('input[name="selected[]"]')
            .forEach(cb => cb.checked = this.checked);
    });
</script>
@endpush