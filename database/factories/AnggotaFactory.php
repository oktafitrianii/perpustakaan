<?php
namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class AnggotaFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'nomor_anggota' => 'AGT' . fake()->unique()->numerify('######'),
            'nim' => fake()->unique()->numerify('##########'),
            'nama_lengkap' => fake()->name(),
            'jenis_kelamin' => fake()->randomElement([
                'Laki-laki',
                'Perempuan',
            ]),
            'alamat' => fake()->address(),
            'no_telepon' => fake()->numerify('08##########'),
        ];
    }
}
