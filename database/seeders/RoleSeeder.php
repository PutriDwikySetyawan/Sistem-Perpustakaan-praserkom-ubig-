<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        // Data role awal
        Role::insert([
            [
                'nama_role' => 'Admin',
            ],
            [
                'nama_role' => 'Petugas',
            ],
            [
                'nama_role' => 'Peminjam',
            ],
        ]);
    }
}