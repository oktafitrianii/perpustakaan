<?php
namespace Database\Factories;

use App\Models\Pengembalian;
use Illuminate\Database\Eloquent\Factories\Factory;

class DendaFactory extends Factory
{
    public function definition(): array
    {
        $jumlahHari = fake()->numberBetween(1, 10);
        $tarifPerHari = 5000;

        return [
            'pengembalian_id' => Pengembalian::factory(),
            'jumlah_hari' => $jumlahHari,
            'tarif_per_hari' => $tarifPerHari,
            'jumlah_denda' => $jumlahHari * $tarifPerHari,
            'status_pembayaran' => 'Belum Dibayar',
        ];
    }
}
