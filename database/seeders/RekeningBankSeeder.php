<?php
namespace Database\Seeders;

use App\Models\RekeningBank;
use Illuminate\Database\Seeder;

class RekeningBankSeeder extends Seeder
{
    public function run(): void
    {
        $rekening = [
            [
                'nama_bank' => 'Bank BRI',
                'nomor_rekening' => '000000000001',
                'atas_nama' => 'Perpustakaan Universitas Prabumulih',
                'is_active' => true,
            ],
            [
                'nama_bank' => 'Bank BNI',
                'nomor_rekening' => '000000000002',
                'atas_nama' => 'Perpustakaan Universitas Prabumulih',
                'is_active' => true,
            ],
            [
                'nama_bank' => 'Bank Mandiri',
                'nomor_rekening' => '000000000003',
                'atas_nama' => 'Perpustakaan Universitas Prabumulih',
                'is_active' => true,
            ],
        ];

        foreach ($rekening as $data) {
            RekeningBank::updateOrCreate(
                [
                    'nama_bank' => $data['nama_bank'],
                    'nomor_rekening' => $data['nomor_rekening'],
                ],
                [
                    'atas_nama' => $data['atas_nama'],
                    'is_active' => $data['is_active'],
                ]
            );
        }
    }
}
