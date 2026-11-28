<?php
namespace Database\Factories;

use App\Models\Buku;
use App\Models\Peminjaman;
use Illuminate\Database\Eloquent\Factories\Factory;

class DetailPeminjamanFactory extends Factory
{
    public function definition(): array
    {
        return [
            'peminjaman_id' => Peminjaman::factory(),
            'buku_id' => Buku::factory(),
        ];
    }
}
