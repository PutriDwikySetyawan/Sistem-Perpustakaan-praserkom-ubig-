<?php

namespace App\Http\Controllers;

use App\Models\Anggota;
use App\Models\Buku;
use App\Models\Peminjaman;

class DashboardController extends Controller
{
    public function index()
    {
        $totalAnggota      = Anggota::count();
        $totalBuku         = Buku::count();
        $totalDipinjam     = Peminjaman::where('status', 'Dipinjam')->count();
        $totalDikembalikan = Peminjaman::where('status', 'Dikembalikan')->count();

        return view('dashboard', compact(
            'totalAnggota',
            'totalBuku',
            'totalDipinjam',
            'totalDikembalikan'
        ));
    }
}