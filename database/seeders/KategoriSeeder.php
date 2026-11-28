<?php
namespace Database\Seeders;

use App\Models\Kategori;
use Illuminate\Database\Seeder;

class KategoriSeeder extends Seeder
{
    public function run(): void
    {
        $kategori = [
            [
                'nama_kategori' => 'Pemrograman',
                'deskripsi' => 'Buku tentang bahasa pemrograman, pengembangan aplikasi, dan teknologi perangkat lunak.',
            ],
            [
                'nama_kategori' => 'Sistem Informasi',
                'deskripsi' => 'Buku tentang analisis sistem, perancangan sistem, dan manajemen informasi.',
            ],
            [
                'nama_kategori' => 'Akuntansi',
                'deskripsi' => 'Buku tentang akuntansi keuangan, pemeriksaan akuntansi, dan perpajakan.',
            ],
            [
                'nama_kategori' => 'Manajemen',
                'deskripsi' => 'Buku tentang manajemen organisasi, sumber daya manusia, dan bisnis.',
            ],
            [
                'nama_kategori' => 'Ekonomi',
                'deskripsi' => 'Buku tentang ilmu ekonomi, keuangan, dan kegiatan perekonomian.',
            ],
            [
                'nama_kategori' => 'Jaringan Komputer',
                'deskripsi' => 'Buku tentang jaringan komputer, keamanan jaringan, dan infrastruktur teknologi.',
            ],
            [
                'nama_kategori' => 'Basis Data',
                'deskripsi' => 'Buku tentang pengelolaan, perancangan, dan pengembangan basis data.',
            ],
            [
                'nama_kategori' => 'Kewirausahaan',
                'deskripsi' => 'Buku tentang kewirausahaan, perencanaan usaha, dan pengembangan bisnis.',
            ],
        ];

        foreach ($kategori as $data) {
            Kategori::updateOrCreate(
                ['nama_kategori' => $data['nama_kategori']],
                ['deskripsi' => $data['deskripsi']]
            );
        }
    }
}
