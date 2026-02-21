<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AdminSeeder extends Seeder
{
    /**
     * Jalankan seeder untuk membuat admin default.
     */
    public function run(): void
    {
        // Cek apakah admin sudah ada
        if (!User::where('email', 'admindimsum@gmail.com')->exists()) {
            User::create([
                'name' => 'Administrator',
                'email' => 'admindimsum@gmail.com',
                'password' => Hash::make('dimsummantul'),
                'role' => 'admin',
            ]);

            $this->command->info('✅ Admin default berhasil dibuat!');
        } else {
            $this->command->warn('⚠️ Admin default sudah ada, tidak dibuat ulang.');
        }
    }
}
