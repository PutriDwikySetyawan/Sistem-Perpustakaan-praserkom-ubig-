<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\Peminjaman;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PeminjamanController extends Controller
{
    // ========================================
    // LIST PEMINJAMAN
    // Admin & Petugas: lihat SEMUA peminjaman
    // Peminjam: cuma lihat riwayat peminjaman MILIK SENDIRI
    // ========================================
    public function index(Request $request)
    {
        $keyword = $request->query('cari');
        $role = Auth::user()->role->nama_role;

        if ($role === 'Peminjam') {
            // riwayat peminjaman sendiri, tidak perlu fitur cari
            $peminjamans = Peminjaman::with('buku')
                ->where('id_anggota', Auth::user()->id_anggota)
                ->orderByDesc('tanggal_pinjam')
                ->paginate(10);
        } else {
            // Admin & Petugas: semua data, bisa dicari berdasarkan nama peminjam / judul buku
            $peminjamans = Peminjaman::with(['buku', 'anggota'])
                ->when($keyword, function ($query) use ($keyword) {
                    $query->whereHas('anggota', fn ($q) => $q->where('nama', 'like', "%{$keyword}%"))
                          ->orWhereHas('buku', fn ($q) => $q->where('judul_buku_X', 'like', "%{$keyword}%"));
                })
                ->orderByDesc('tanggal_pinjam')
                ->paginate(10)
                ->withQueryString();
        }

        return view('peminjaman.index', compact('peminjamans', 'keyword'));
    }

    // ========================================
    // HALAMAN "PINJAM BUKU" (khusus role Peminjam)
    // Tampilkan buku yang saat ini TIDAK sedang dipinjam orang lain
    // ========================================
    public function create(Request $request)
{
    $keyword = $request->query('cari');

    $bukus = Buku::withCount(['peminjaman as sedang_dipinjam' => function ($query) {
            $query->where('status', 'Dipinjam');
        }])
        ->when($keyword, fn ($query) => $query->where('judul_buku_X', 'like', "%{$keyword}%"))
        ->orderBy('judul_buku_X')
        ->get();

    return view('peminjaman.create', compact('bukus', 'keyword'));
}
    // ========================================
    // PROSES PINJAM BUKU (khusus role Peminjam)
    // ========================================
   public function store(Request $request)
{
    $validated = $request->validate([
        'id_buku' => 'required|exists:buku,id_buku',
    ]);

    $buku = Buku::findOrFail($validated['id_buku']);

    Peminjaman::create([
        'id_anggota'      => Auth::user()->id_anggota,
        'id_buku'         => $buku->id_buku,
        'tanggal_pinjam'  => now()->toDateString(),
        'tanggal_kembali' => now()->addWeek()->toDateString(),
        'status'          => 'Dipinjam',
    ]);

    return redirect()
        ->route('peminjaman.create')
        ->with('success', "Selamat, Anda telah berhasil meminjam buku {$buku->judul_buku_X}. Durasi Peminjaman Buku Hanya Selama 1 Minggu.");
}

    // ========================================
    // HALAMAN EDIT PEMINJAMAN (khusus Admin)
    // Petugas tidak bisa akses ini (icon edit disembunyikan di index)
    // ========================================
    public function show(Peminjaman $peminjaman)
    {
        $peminjaman->load(['buku', 'anggota']);

        return view('peminjaman.show', compact('peminjaman'));
    }

    // ========================================
    // UPDATE PEMINJAMAN
    // Cuma tanggal_kembali & status yang boleh diubah
    // (Peminjam, Buku, Tanggal Pinjam TIDAK BOLEH diubah, sesuai soal)
    // ========================================
   public function update(Request $request, Peminjaman $peminjaman)
{
    $validated = $request->validate([
        'tanggal_kembali' => 'required|date',
        'status'          => 'required|in:Dipinjam,Dikembalikan',
    ]);

    $peminjaman->update($validated);

    return redirect()
        ->route('peminjaman.index')
        ->with('success', 'Data peminjaman berhasil diperbarui.');
}
    // ========================================
    // HAPUS PEMINJAMAN (khusus Admin)
    // ========================================
    public function destroy(Peminjaman $peminjaman)
    {
        // catatan: Petugas TIDAK BOLEH hapus (icon-nya sudah disembunyikan di view,
        // tapi kalau mau lebih aman bisa tambahkan pengecekan role di sini juga)

        $peminjaman->delete();

        return redirect()
            ->route('peminjaman.index')
            ->with('success', 'Data peminjaman berhasil dihapus.');
    }
}