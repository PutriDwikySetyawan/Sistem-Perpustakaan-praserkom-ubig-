<?php

namespace Database\Seeders;

use App\Models\Anggota;
use App\Models\Role;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        // Ambil role
        $admin = Role::where('nama_role', 'Admin')->first();
        $petugas = Role::where('nama_role', 'Petugas')->first();

        // Buat admin
        Anggota::create([
            'nama' => 'Administrator',
            'email' => 'admin@perpustakaan.com',
            'password' => Hash::make('password123'),
            'alamat' => 'Perpustakaan',
            'no_hp' => '081234567890',
            'tanggal_bergabung' => now()->toDateString(),
            'id_role' => $admin->id_role,
        ]);

        // Buat petugas
        Anggota::create([
            'nama' => 'Petugas Perpustakaan',
            'email' => 'petugas@perpustakaan.com',
            'password' => Hash::make('password123'),
            'alamat' => 'Perpustakaan',
            'no_hp' => '081234567891',
            'tanggal_bergabung' => now()->toDateString(),
            'id_role' => $petugas->id_role,
        ]);
    }
}