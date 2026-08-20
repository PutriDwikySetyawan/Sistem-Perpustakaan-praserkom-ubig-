<?php

namespace App\Http\Controllers;

use App\Models\KategoriBuku;
use Illuminate\Http\Request;

class KategoriBukuController extends Controller
{
    // ========================================
    // TAMPILKAN LIST KATEGORI (dengan fitur cari)
    // ========================================
    public function index(Request $request)
    {
        $keyword = $request->query('cari');

        $kategoris = KategoriBuku::when($keyword, function ($query) use ($keyword) {
                $query->where('nama_kategori', 'like', "%{$keyword}%");
            })
            ->orderBy('nama_kategori')
            ->paginate(10)
            ->withQueryString();

        return view('kategori.index', compact('kategoris', 'keyword'));
    }

    // ========================================
    // TAMPILKAN FORM TAMBAH KATEGORI
    // ========================================
    public function create()
    {
        return view('kategori.create');
    }

    // ========================================
    // SIMPAN KATEGORI BARU
    // ========================================
    public function store(Request $request)
    {
        $validated = $request->validate([
            // unik biar tidak ada nama kategori dobel
            'nama_kategori' => 'required|string|max:100|unique:kategori_buku,nama_kategori',
        ]);

        KategoriBuku::create($validated);

        return redirect()
            ->route('kategori.index')
            ->with('success', 'Kategori berhasil ditambahkan.');
    }

    // ========================================
    // TAMPILKAN FORM EDIT KATEGORI
    // ========================================
    public function edit(KategoriBuku $kategori)
    {
        return view('kategori.edit', compact('kategori'));
    }

    // ========================================
    // UPDATE KATEGORI
    // ========================================
    public function update(Request $request, KategoriBuku $kategori)
    {
        $validated = $request->validate([
            // abaikan nama kategori milik dirinya sendiri saat cek unique
            'nama_kategori' => 'required|string|max:100|unique:kategori_buku,nama_kategori,' . $kategori->id_kategori . ',id_kategori',
        ]);

        $kategori->update($validated);

        return redirect()
            ->route('kategori.index')
            ->with('success', 'Kategori berhasil diperbarui.');
    }

    // ========================================
    // HAPUS KATEGORI
    // ========================================
    public function destroy(KategoriBuku $kategori)
    {
        // catatan: role Petugas TIDAK BOLEH hapus kategori (sesuai spesifikasi)
        // tambahkan pengecekan role di sini kalau belum ada middleware/gate

        $kategori->delete();

        return redirect()
            ->route('kategori.index')
            ->with('success', 'Kategori berhasil dihapus.');
    }
}