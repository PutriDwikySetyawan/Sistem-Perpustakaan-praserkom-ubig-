<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{

// ========================================
// LOGIN
// ========================================

    // Menampilkan halaman login
    public function showLogin()
    {
        return view('auth.login');
    }

    // Proses login
    public function login(Request $request)
    {
        // Validasi
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        // Cek login
        if (Auth::attempt($credentials)) {

            // Buat session baru
            $request->session()->regenerate();

            // Peminjam tidak punya dashboard, langsung ke halaman Pinjam Buku
            if (Auth::user()->role->nama_role === 'Peminjam') {
                return redirect()->route('peminjaman.create');
            }

            // Admin & Petugas ke dashboard
            return redirect()->route('dashboard');
        }

        // Login gagal
        return back()
            ->withErrors([
                'email' => 'Email atau password salah',
            ])
            ->onlyInput('email');
    }

// ========================================
// REGISTER
// ========================================

    // Menampilkan halaman register
    public function showRegister()
    {
        return view('auth.register');
    }

   // Proses register
public function register(Request $request)
{
    // Validasi data
    $data = $request->validate([
        'nama' => ['required', 'string', 'max:100'],
        'email' => ['required', 'email', 'unique:anggota,email'],
        'no_hp' => ['required', 'digits_between:10,15'],
        'password' => ['required', 'min:8', 'confirmed'],
    ]);

    // Ambil role Peminjam
    $role = \App\Models\Role::where('nama_role', 'Peminjam')->first();

    // Simpan anggota
    \App\Models\Anggota::create([
        'nama' => $data['nama'],
        'email' => $data['email'],
        'no_hp' => $data['no_hp'],
        'password' => Hash::make($data['password']),
        'tanggal_bergabung' => now()->toDateString(),
        'id_role' => $role->id_role,
    ]);

    // Tidak auto-login, arahkan ke halaman login dulu
    return redirect()->route('login')->with('success', 'Registrasi berhasil, silakan login.');
}

// ========================================
// LOGOUT
// ========================================

    public function logout(Request $request)
    {
        // Logout user
        Auth::logout();

        // Hapus session
        $request->session()->invalidate();

        // Buat token session baru
        $request->session()->regenerateToken();

        // Kembali ke halaman login
        return redirect()->route('login');
    }
}