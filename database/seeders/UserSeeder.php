<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash; // <-- Tambahkan baris ini

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Buat 1 akun
        User::create([
            'name' => 'Admin Florist',
            'email' => 'admin@myflorist.com',
            'password' => Hash::make('admin123'),
        ]);
    }
}