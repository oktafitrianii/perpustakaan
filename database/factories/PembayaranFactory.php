<?php
namespace Database\Factories;

use App\Models\Denda;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class PembayaranFactory extends Factory
{
    public function definition(): array
    {
        return [
            'denda_id' => Denda::factory(),
            'rekening_bank_id' => null,
            'dibuat_oleh' => User::factory()->admin(),
            'diverifikasi_oleh' => null,
            'metode_pembayaran' => 'Tunai',
            'jumlah_bayar' => 25000,
            'bukti_transfer' => null,
            'status' => 'Berhasil',
            'tanggal_pembayaran' => now(),
            'catatan' => null,
        ];
    }

    public function transfer(): static
    {
        return $this->state(fn (array $attributes) => [
            'rekening_bank_id' => \App\Models\RekeningBank::factory(),
            'metode_pembayaran' => 'Transfer Bank',
            'bukti_transfer' => 'bukti-transfer/dummy.jpg',
            'status' => 'Menunggu Verifikasi',
            'diverifikasi_oleh' => null,
        ]);
    }
}
