@extends('layouts.app')

@section('title', 'Pinjam Buku')

@section('content')

{{-- ========================================
     CARD SAPAAN (terpisah, cuma judul + search)
========================================= --}}
<div class="page-title-card mb-4">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
        <h2 class="fw-bold mb-0">Mau baca buku apa hari ini?</h2>

        <form method="GET" action="{{ route('peminjaman.create') }}" class="search-box">
            <input type="text" name="cari" value="{{ $keyword }}"
                   placeholder="Pencarian" class="search-input">
            <button type="submit" class="search-btn">
                <i class="ti ti-search"></i>
            </button>
        </form>
    </div>
</div>

@if (session('success'))
    <div class="alert-sukses-pinjam mb-3">
        <span class="alert-sukses-icon">
            <i class="bi bi-check-lg"></i>
        </span>
        <span>{{ session('success') }}</span>
    </div>
@endif

{{-- ========================================
     GRID CARD BUKU (langsung di atas background, tanpa pembungkus card besar)
     klik card (selain tombol Pinjam) -> buka modal Detail Buku
     buku yang sedang dipinjam: card abu-abu, tombol Pinjam disabled
========================================= --}}
<div class="row">
    @forelse ($bukus as $buku)
        @php $sedangDipinjam = $buku->sedang_dipinjam > 0; @endphp
        <div class="col-md-4 mb-3">
            <div class="card h-100 shadow-sm {{ $sedangDipinjam ? 'card-buku-disabled' : '' }}"
                 style="cursor:pointer;"
                 onclick="showDetailBuku({{ $buku->id_buku }}, @js($buku->judul_buku_X), @js($buku->penulis), @js($buku->penerbit), {{ $buku->tahun_terbit }}, {{ $sedangDipinjam ? 'true' : 'false' }})">
                <div class="card-body">
                    <h6 class="fw-bold mb-1">{{ $buku->judul_buku_X }}</h6>

                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <span class="text-muted">{{ $buku->penulis }}</span>
                        <span class="text-tahun-terbit">{{ $buku->tahun_terbit }}</span>
                    </div>

                    @if ($sedangDipinjam)
                        <button type="button" class="btn btn-tambah w-100" disabled
                                onclick="event.stopPropagation();">
                            Sedang Dipinjam
                        </button>
                    @else
                        <button type="button" class="btn btn-tambah w-100"
                                onclick="event.stopPropagation(); confirmPinjam({{ $buku->id_buku }}, @js($buku->judul_buku_X))">
                            Pinjam
                        </button>
                    @endif
                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <p class="text-center text-muted py-4">Tidak ada buku yang tersedia untuk dipinjam saat ini.</p>
        </div>
    @endforelse
</div>

{{-- ========================================
     MODAL DETAIL BUKU (dipakai bareng semua card, isinya diisi lewat JS)
========================================= --}}
<div class="modal fade" id="modalDetailBuku" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border-radius:12px; border:none;">
            <div class="modal-header border-0">
                <h5 class="modal-title fw-bold">Detail Buku</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p class="mb-1"><strong>Judul</strong> : <span id="detailJudul"></span></p>
                <p class="mb-1"><strong>Penulis</strong> : <span id="detailPenulis"></span></p>
                <p class="mb-1"><strong>Penerbit</strong> : <span id="detailPenerbit"></span></p>
                <p class="mb-3"><strong>Tahun Terbit</strong> : <span id="detailTahun"></span></p>
                <button type="button" class="btn btn-tambah w-100" id="btnPinjamDariDetail">Pinjam</button>
            </div>
        </div>
    </div>
</div>

{{-- ========================================
     MODAL KONFIRMASI PINJAM
========================================= --}}
<div class="modal fade" id="modalKonfirmasiPinjam" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog" style="max-width: 380px; margin: 24px auto;">
        <div class="modal-content" style="border-radius: 12px; border: none; box-shadow: 0 8px 24px rgba(0,0,0,0.2);">
            <div class="modal-body py-3 px-4">
                <p class="mb-3 fw-semibold text-start" style="font-size: 0.95rem;" id="teksKonfirmasiPinjam"></p>
                <div class="d-flex justify-content-end gap-2">
                    <button type="button" id="btnYaPinjam"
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

{{-- form tersembunyi, disubmit setelah user klik "Ya" --}}
<form id="formPinjam" action="{{ route('peminjaman.store') }}" method="POST" class="d-none">
    @csrf
    <input type="hidden" name="id_buku" id="inputIdBuku">
</form>

@endsection

@push('scripts')
<script>
    let selectedBukuId = null;

    function confirmPinjam(idBuku, judul) {
        selectedBukuId = idBuku;
        document.getElementById('teksKonfirmasiPinjam').innerText =
            `Apakah Anda yakin ingin meminjam buku ${judul}?`;

        const modal = new bootstrap.Modal(document.getElementById('modalKonfirmasiPinjam'));
        modal.show();
    }

    function showDetailBuku(id, judul, penulis, penerbit, tahun, sedangDipinjam) {
        document.getElementById('detailJudul').innerText = judul;
        document.getElementById('detailPenulis').innerText = penulis;
        document.getElementById('detailPenerbit').innerText = penerbit;
        document.getElementById('detailTahun').innerText = tahun;

        const btnPinjamDetail = document.getElementById('btnPinjamDariDetail');

        if (sedangDipinjam) {
            btnPinjamDetail.disabled = true;
            btnPinjamDetail.innerText = 'Sedang Dipinjam';
            btnPinjamDetail.onclick = null;
        } else {
            btnPinjamDetail.disabled = false;
            btnPinjamDetail.innerText = 'Pinjam';
            btnPinjamDetail.onclick = function () {
                bootstrap.Modal.getInstance(document.getElementById('modalDetailBuku')).hide();
                confirmPinjam(id, judul);
            };
        }

        const modal = new bootstrap.Modal(document.getElementById('modalDetailBuku'));
        modal.show();
    }

    document.getElementById('btnYaPinjam')?.addEventListener('click', function () {
        document.getElementById('inputIdBuku').value = selectedBukuId;
        document.getElementById('formPinjam').submit();
    });
</script>
@endpush