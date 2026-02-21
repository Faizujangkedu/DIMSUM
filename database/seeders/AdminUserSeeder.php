<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AdminUserSeeder extends Seeder
{
    /**
     * Jalankan seeder untuk membuat akun admin permanen
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@dimsum.com'], // cek kalau sudah ada
            [
                'name' => 'Super Admin',
                'password' => Hash::make('admin123'), // password login
                'role' => 'admin',
            ]
        );
    }
}
