<?php
namespace Database\Factories;

use App\Models\Anggota;
use Illuminate\Database\Eloquent\Factories\Factory;

class PeminjamanFactory extends Factory
{
    public function definition(): array
    {
        return [
            'anggota_id' => Anggota::factory(),
            'disetujui_oleh' => null,
            'nomor_peminjaman' => 'PJM' . fake()->unique()->numerify('########'),
            'tanggal_pengajuan' => fake()->date(),
            'tanggal_disetujui' => null,
            'tanggal_pengambilan' => null,
            'tanggal_jatuh_tempo' => null,
            'status' => 'Menunggu Persetujuan',
            'catatan_admin' => null,
        ];
    }
}
