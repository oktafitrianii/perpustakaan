<?php
namespace Database\Factories;

use App\Models\Pengembalian;
use Illuminate\Database\Eloquent\Factories\Factory;

class PenggantianBukuFactory extends Factory
{
    public function definition(): array
    {
        return [
            'pengembalian_id' => Pengembalian::factory(),
            'dikonfirmasi_oleh' => null,
            'metode_penggantian' => fake()->randomElement([
                'Buku Pengganti',
                'Pembayaran',
            ]),
            'harga_penggantian' => fake()->numberBetween(50000, 250000),
            'status' => 'Menunggu',
            'tanggal_penyelesaian' => null,
            'catatan' => null,
        ];
    }
}
