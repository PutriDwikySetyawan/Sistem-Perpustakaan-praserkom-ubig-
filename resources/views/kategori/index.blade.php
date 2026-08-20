@extends('layouts.app')

@section('title', 'Kategori Buku')

@push('styles')
<style>
    /* Checkbox belum diatur di app.css, disamakan dengan warna teal tema */
    .table-buku input[type="checkbox"] {
        accent-color: var(--nesaba-teal);
        cursor: pointer;
    }

    /* Jarak antara card judul dan card isi data kategori */
    .content > .page-title-card:first-child {
        margin-bottom: 18px;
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

        <div class="d-flex align-items-center gap-2">
            <h2 class="fw-bold mb-0">Kategori Buku</h2>

            <a href="{{ route('kategori.create') }}" class="btn btn-tambah">
                Tambah
            </a>
        </div>

        {{-- Form pencarian --}}
        <form method="GET" action="{{ route('kategori.index') }}" class="search-box">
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
<p class="fw-semibold mb-2 mt-2">List Kategori</p>

{{-- ========================================
     CARD 2: ISI DATA (tabel + pagination)
========================================= --}}
<div class="card p-4">

    {{-- ========================================
         TABEL KATEGORI
         cuma 1 kolom data (nama_kategori) + action
    ========================================= --}}
    <div class="table-responsive">
        <table class="table table-buku align-middle">
            <thead>
                <tr>
                    <th style="width:30px"><input type="checkbox" id="checkAll"></th>
                    <th>Nama Kategori</th>
                    <th class="text-center">Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($kategoris as $kategori)
                    <tr>
                        <td><input type="checkbox" name="selected[]" value="{{ $kategori->id_kategori }}"></td>
                        <td>{{ $kategori->nama_kategori }}</td>
                        <td class="text-center">

                            {{-- Hapus: cuma tampil kalau BUKAN role Petugas
                                 Form ini TIDAK langsung submit, tapi disimpan dulu
                                 dan disubmit lewat modal konfirmasi di bawah --}}
                            @if (Auth::user()->role->nama_role !== 'Petugas')
                                <form id="form-hapus-kategori-{{ $kategori->id_kategori }}"
                                      action="{{ route('kategori.destroy', $kategori->id_kategori) }}"
                                      method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                </form>

                                {{-- type="button" (BUKAN submit) supaya buka modal dulu,
                                     bukan langsung hapus. data-form-id nunjuk ke form di atas --}}
                                <button type="button" class="btn-icon btn-hapus" title="Hapus"
                                        data-bs-toggle="modal" data-bs-target="#modalHapusKategori"
                                        data-form-id="form-hapus-kategori-{{ $kategori->id_kategori }}">
                                    <i class="ti ti-trash"></i>
                                </button>
                            @endif

                            <a href="{{ route('kategori.edit', $kategori->id_kategori) }}"
                               class="btn-icon btn-edit" title="Edit">
                                <i class="ti ti-edit"></i>
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="text-center text-muted py-4">
                            Belum ada data kategori.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-3">
        {{ $kategoris->links() }}
    </div>

</div>

{{-- ========================================
     MODAL KONFIRMASI HAPUS (dipakai bareng oleh semua baris)
     teks rata kiri, tombol Ya/Tidak rata kanan, tetap 2 baris atas-bawah
========================================= --}}
<div class="modal fade" id="modalHapusKategori" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog" style="max-width: 380px; margin: 24px auto;">
        <div class="modal-content" style="border-radius: 12px; border: none; box-shadow: 0 8px 24px rgba(0,0,0,0.2);">
            <div class="modal-body py-3 px-4">

                {{-- Baris atas: teks pertanyaan, rata kiri --}}
                <p class="mb-3 fw-semibold text-start" style="font-size: 0.95rem;">
                    Yakin ingin menghapus kategori ini?
                </p>

                {{-- Baris bawah: tombol Ya & Tidak, rata kanan --}}
                <div class="d-flex justify-content-end gap-2">
                    <button type="button" id="btnKonfirmasiHapusKategori"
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
    let formTargetKategori = null; // nampung id form yang akan disubmit

    document.querySelectorAll('.btn-hapus[data-bs-target="#modalHapusKategori"]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            formTargetKategori = this.getAttribute('data-form-id');
        });
    });

    // saat tombol "Ya" di modal diklik, submit form yang sudah disimpan
    document.getElementById('btnKonfirmasiHapusKategori')?.addEventListener('click', function () {
        if (formTargetKategori) {
            document.getElementById(formTargetKategori).submit();
        }
    });

    // Checkbox "pilih semua"
    document.getElementById('checkAll')?.addEventListener('change', function () {
        document.querySelectorAll('input[name="selected[]"]')
            .forEach(cb => cb.checked = this.checked);
    });
</script>
@endpush