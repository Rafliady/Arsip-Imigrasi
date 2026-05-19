<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        \App\Models\User::create([
        'name' => 'Admin Utama',
        'email' => 'admin@kanim.com',
        'password' => bcrypt('password123'),
        'role' => 'admin',
    ]);

    \App\Models\User::create([
        'name' => 'Petugas Loket',
        'email' => 'petugas@kanim.com',
        'password' => bcrypt('password123'),
        'role' => 'petugas',
    ]);
    }
}
