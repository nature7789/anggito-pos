<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Akun awal untuk pengembangan. Password di-hash otomatis oleh cast 'hashed'.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['username' => 'admin'],
            [
                'nama_lengkap' => 'Administrator',
                'password' => 'admin123',
                'role' => 'admin',
            ]
        );

        User::updateOrCreate(
            ['username' => 'kasir1'],
            [
                'nama_lengkap' => 'Kasir 1',
                'password' => 'kasir123',
                'role' => 'kasir',
            ]
        );
    }
}
