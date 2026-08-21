<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\KategoriBuku;
use Illuminate\Http\Request;

class BukuController extends Controller
{
    // ========================================
    // TAMPILKAN LIST BUKU (dengan fitur cari)
    // ========================================
    public function index(Request $request)
    {
        $keyword = $request->query('cari');

        $bukus = Buku::when($keyword, function ($query) use ($keyword) {
                $query->where('judul_buku_X', 'like', "%{$keyword}%")
                      ->orWhere('penulis', 'like', "%{$keyword}%")
                      ->orWhere('penerbit', 'like', "%{$keyword}%");
            })
            ->orderBy('judul_buku_X')
            ->paginate(10)
            ->withQueryString();

        return view('buku.index', compact('bukus', 'keyword'));
    }

    // ========================================
    // TAMPILKAN FORM TAMBAH BUKU
    // ========================================
    public function create()
    {
        $kategoris = KategoriBuku::orderBy('nama_kategori')->get();

        return view('buku.create', compact('kategoris'));
    }

    // ========================================
    // SIMPAN BUKU BARU KE DATABASE
    // ========================================
    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul_buku_X'   => 'required|string|max:255',
            'penulis'      => 'required|string|max:100',
            'penerbit'     => 'required|string|max:100',
            'tahun_terbit' => 'required|digits:4|integer|min:1900|max:' . date('Y'),
            'kategori'     => 'required|array|min:1',
            'kategori.*'   => 'exists:kategori_buku,id_kategori',
        ]);

        // buat data buku (fillable-nya cuma 4 kolom ini, kategori dipisah)
        $buku = Buku::create([
            'judul_buku_X'   => $validated['judul_buku_X'],
            'penulis'      => $validated['penulis'],
            'penerbit'     => $validated['penerbit'],
            'tahun_terbit' => $validated['tahun_terbit'],
        ]);

        // simpan relasi kategori ke tabel pivot buku_kategori
        // pakai nama relasi "kategori" sesuai model Buku
        $buku->kategori()->sync($validated['kategori']);

        return redirect()
            ->route('buku.index')
            ->with('success', 'Buku berhasil ditambahkan.');
    }

    // ========================================
    // TAMPILKAN FORM EDIT BUKU
    // ========================================
    public function edit(Buku $buku)
    {
        $kategoris = KategoriBuku::orderBy('nama_kategori')->get();

        // ambil id kategori yang sudah terpasang ke buku ini, buat pre-select di form
        $selectedKategori = $buku->kategori->pluck('id_kategori')->toArray();

        return view('buku.edit', compact('buku', 'kategoris', 'selectedKategori'));
    }

    // ========================================
    // UPDATE DATA BUKU
    // ========================================
    public function update(Request $request, Buku $buku)
    {
        $validated = $request->validate([
            'judul_buku_X'   => 'required|string|max:255',
            'penulis'      => 'required|string|max:100',
            'penerbit'     => 'required|string|max:100',
            'tahun_terbit' => 'required|digits:4|integer|min:1900|max:' . date('Y'),
            'kategori'     => 'required|array|min:1',
            'kategori.*'   => 'exists:kategori_buku,id_kategori',
        ]);

        $buku->update([
            'judul_buku_X'   => $validated['judul_buku_X'],
            'penulis'      => $validated['penulis'],
            'penerbit'     => $validated['penerbit'],
            'tahun_terbit' => $validated['tahun_terbit'],
        ]);

        $buku->kategori()->sync($validated['kategori']);

        return redirect()
            ->route('buku.index')
            ->with('success', 'Buku berhasil diperbarui.');
    }

    // ========================================
    // HAPUS BUKU
    // ========================================
    public function destroy(Buku $buku)
    {
        // catatan: role Petugas TIDAK BOLEH hapus buku (sesuai tabel privilege soal)
        // tambahkan pengecekan role di sini kalau belum ada middleware/gate

        $buku->delete();

        return redirect()
            ->route('buku.index')
            ->with('success', 'Buku berhasil dihapus.');
    }

    // ========================================
    // TAMPILKAN DETAIL SATU BUKU
    // ========================================
    public function show(Buku $buku)
    {
        return view('buku.show', compact('buku'));
    }
}