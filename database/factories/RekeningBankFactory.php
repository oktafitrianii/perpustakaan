<?php
namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class RekeningBankFactory extends Factory
{
    public function definition(): array
    {
        return [
            'nama_bank' => fake()->randomElement([
                'Bank BRI',
                'Bank BNI',
                'Bank Mandiri',
                'Bank BCA',
            ]),
            'nomor_rekening' => fake()->unique()->numerify('############'),
            'atas_nama' => fake()->name(),
            'is_active' => true,
        ];
    }
}
