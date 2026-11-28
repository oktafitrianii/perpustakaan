<?php
namespace Database\Factories;

use App\Models\Kategori;
use Illuminate\Database\Eloquent\Factories\Factory;

class BukuFactory extends Factory
{
    public function definition(): array
    {
        return [
            'kategori_id' => Kategori::factory(),
            'kode_buku' => 'BK' . fake()->unique()->numerify('######'),
            'judul' => fake()->sentence(4),
            'penulis' => fake()->name(),
            'penerbit' => fake()->company(),
            'tahun_terbit' => fake()->numberBetween(2015, (int) date('Y')),
            'harga_buku' => fake()->numberBetween(50000, 250000),
            'stok' => fake()->numberBetween(1, 20),
            'stok_direservasi' => 0,
            'lokasi_rak' => fake()->randomElement([
                'A-01',
                'A-02',
                'B-01',
                'B-02',
                'C-01',
                'C-02',
            ]),
            'gambar_sampul' => 'images/buku/default-book.jpg',
            'deskripsi' => fake()->paragraph(),
            'status' => 'Aktif',
        ];
    }
}
