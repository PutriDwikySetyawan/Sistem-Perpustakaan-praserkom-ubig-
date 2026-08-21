<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class LaporanController extends Controller
{
    // ========================================
    // TAMPILKAN HALAMAN LAPORAN (khusus Admin)
    // bisa difilter berdasarkan range tanggal pinjam & kembali, dan kata kunci
    // ========================================
    public function index(Request $request)
    {
        $keyword         = $request->query('cari');
        $tanggalPinjam   = $request->query('tanggal_pinjam');
        $tanggalKembali  = $request->query('tanggal_kembali');

        $laporans = $this->getFilteredQuery($keyword, $tanggalPinjam, $tanggalKembali)
            ->orderByDesc('tanggal_pinjam')
            ->paginate(10)
            ->withQueryString();

        return view('laporan.index', compact('laporans', 'keyword', 'tanggalPinjam', 'tanggalKembali'));
    }

    // ========================================
    // EXPORT LAPORAN KE PDF
    // filter yang sama dipakai lagi, tapi tanpa pagination (biar semua data ikut ke PDF)
    // ========================================
    public function cetak(Request $request)
    {
        $keyword         = $request->query('cari');
        $tanggalPinjam   = $request->query('tanggal_pinjam');
        $tanggalKembali  = $request->query('tanggal_kembali');

        $laporans = $this->getFilteredQuery($keyword, $tanggalPinjam, $tanggalKembali)
            ->orderByDesc('tanggal_pinjam')
            ->get();

        $pdf = Pdf::loadView('laporan.pdf', compact('laporans'))
            ->setPaper('a4', 'landscape');

        return $pdf->download('laporan-peminjaman-' . now()->format('Y-m-d') . '.pdf');
    }

    // ========================================
    // QUERY BERSAMA (dipakai index & cetak, biar tidak duplikat kode)
    // ========================================
    private function getFilteredQuery($keyword, $tanggalPinjam, $tanggalKembali)
    {
        return Peminjaman::with(['buku', 'anggota'])
            ->when($keyword, function ($query) use ($keyword) {
                $query->whereHas('anggota', fn ($q) => $q->where('nama', 'like', "%{$keyword}%"))
                      ->orWhereHas('buku', fn ($q) => $q->where('judul_buku_X', 'like', "%{$keyword}%"));
            })
            // filter range tanggal pinjam, kalau diisi
            ->when($tanggalPinjam, fn ($query) => $query->whereDate('tanggal_pinjam', '>=', $tanggalPinjam))
            // filter range tanggal kembali, kalau diisi
            ->when($tanggalKembali, fn ($query) => $query->whereDate('tanggal_kembali', '<=', $tanggalKembali));
    }
}