<?php
namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class AktivitasFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'aktivitas' => fake()->randomElement([
                'Menambahkan data buku',
                'Mengubah data buku',
                'Mengajukan peminjaman buku',
                'Memproses pengembalian buku',
                'Memverifikasi pembayaran denda',
                'Mengelola data anggota',
            ]),
            'jenis_aktivitas' => fake()->randomElement([
                'Tambah',
                'Edit',
                'Peminjaman',
                'Pengembalian',
                'Pembayaran',
            ]),
            'waktu' => now(),
        ];
    }
}
