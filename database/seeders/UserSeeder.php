<?php
namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Membuat akun Admin
        User::updateOrCreate(
            ['email' => 'admin@perpustakaan.ac.id'],
            [
                'name' => 'Administrator',
                'password' => 'Admin12345',
                'role' => 'admin',
                'is_active' => true,
            ]
        );

        // Membuat akun Pimpinan
        User::updateOrCreate(
            ['email' => 'pimpinan@perpustakaan.ac.id'],
            [
                'name' => 'Pimpinan Perpustakaan',
                'password' => 'Pimpinan12345',
                'role' => 'pimpinan',
                'is_active' => true,
            ]
        );
    }
}
