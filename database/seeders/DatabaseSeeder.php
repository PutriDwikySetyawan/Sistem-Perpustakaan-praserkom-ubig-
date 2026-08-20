<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Seeder role
        $this->call(RoleSeeder::class);

        // Seeder admin dan petugas
        $this->call(AdminSeeder::class);
    }
}