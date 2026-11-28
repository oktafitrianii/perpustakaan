<?php
namespace Database\Seeders;

use App\Models\Buku;
use App\Models\Kategori;
use Illuminate\Database\Seeder;

class BukuSeeder extends Seeder
{
    public function run(): void
    {
        $buku = [
            [
                'kategori' => 'Pemrograman',
                'kode_buku' => 'BK001',
                'judul' => 'Dasar-Dasar Pemrograman Web',
                'penulis' => 'Abdul Kadir',
                'penerbit' => 'Andi Publisher',
                'tahun_terbit' => 2022,
                'harga_buku' => 95000,
                'stok' => 10,
                'lokasi_rak' => 'A-01',
                'deskripsi' => 'Buku pengantar pemrograman web yang membahas dasar HTML, CSS, PHP, dan pengembangan aplikasi web.',
            ],
            [
                'kategori' => 'Pemrograman',
                'kode_buku' => 'BK002',
                'judul' => 'Belajar PHP dan MySQL',
                'penulis' => 'Budi Raharjo',
                'penerbit' => 'Informatika',
                'tahun_terbit' => 2021,
                'harga_buku' => 110000,
                'stok' => 8,
                'lokasi_rak' => 'A-02',
                'deskripsi' => 'Buku yang membahas pemrograman PHP dan pengelolaan database MySQL untuk membangun aplikasi web.',
            ],
            [
                'kategori' => 'Sistem Informasi',
                'kode_buku' => 'BK003',
                'judul' => 'Analisis dan Perancangan Sistem Informasi',
                'penulis' => 'Yakub',
                'penerbit' => 'Graha Ilmu',
                'tahun_terbit' => 2020,
                'harga_buku' => 85000,
                'stok' => 7,
                'lokasi_rak' => 'B-01',
                'deskripsi' => 'Buku mengenai tahapan analisis kebutuhan dan perancangan sistem informasi.',
            ],
            [
                'kategori' => 'Akuntansi',
                'kode_buku' => 'BK004',
                'judul' => 'Pengantar Akuntansi',
                'penulis' => 'Hery',
                'penerbit' => 'Grasindo',
                'tahun_terbit' => 2022,
                'harga_buku' => 90000,
                'stok' => 12,
                'lokasi_rak' => 'C-01',
                'deskripsi' => 'Buku yang membahas konsep dasar akuntansi, pencatatan transaksi, dan penyusunan laporan keuangan.',
            ],
            [
                'kategori' => 'Akuntansi',
                'kode_buku' => 'BK005',
                'judul' => 'Pemeriksaan Akuntansi',
                'penulis' => 'Sukrisno Agoes',
                'penerbit' => 'Salemba Empat',
                'tahun_terbit' => 2021,
                'harga_buku' => 125000,
                'stok' => 6,
                'lokasi_rak' => 'C-02',
                'deskripsi' => 'Buku yang membahas konsep, prosedur, dan pelaksanaan pemeriksaan akuntansi atau auditing.',
            ],
            [
                'kategori' => 'Manajemen',
                'kode_buku' => 'BK006',
                'judul' => 'Pengantar Manajemen',
                'penulis' => 'T. Hani Handoko',
                'penerbit' => 'BPFE',
                'tahun_terbit' => 2020,
                'harga_buku' => 80000,
                'stok' => 9,
                'lokasi_rak' => 'D-01',
                'deskripsi' => 'Buku tentang fungsi manajemen, perencanaan, pengorganisasian, pengarahan, dan pengawasan.',
            ],
            [
                'kategori' => 'Basis Data',
                'kode_buku' => 'BK007',
                'judul' => 'Sistem Basis Data',
                'penulis' => 'Fathansyah',
                'penerbit' => 'Informatika',
                'tahun_terbit' => 2021,
                'harga_buku' => 100000,
                'stok' => 8,
                'lokasi_rak' => 'E-01',
                'deskripsi' => 'Buku tentang konsep basis data, model data, relasi tabel, dan pengelolaan database.',
            ],
            [
                'kategori' => 'Kewirausahaan',
                'kode_buku' => 'BK008',
                'judul' => 'Kewirausahaan',
                'penulis' => 'Suryana',
                'penerbit' => 'Salemba Empat',
                'tahun_terbit' => 2020,
                'harga_buku' => 75000,
                'stok' => 5,
                'lokasi_rak' => 'F-01',
                'deskripsi' => 'Buku tentang konsep kewirausahaan, peluang usaha, kreativitas, dan pengembangan bisnis.',
            ],
        ];

        foreach ($buku as $data) {
            $kategori = Kategori::where(
                'nama_kategori',
                $data['kategori']
            )->firstOrFail();

            Buku::updateOrCreate(
                ['kode_buku' => $data['kode_buku']],
                [
                    'kategori_id' => $kategori->id,
                    'kode_buku' => $data['kode_buku'],
                    'judul' => $data['judul'],
                    'penulis' => $data['penulis'],
                    'penerbit' => $data['penerbit'],
                    'tahun_terbit' => $data['tahun_terbit'],
                    'harga_buku' => $data['harga_buku'],
                    'stok' => $data['stok'],
                    'stok_direservasi' => 0,
                    'lokasi_rak' => $data['lokasi_rak'],
                   'gambar_sampul' => 'images/buku/default-book.jpg',
                    'deskripsi' => $data['deskripsi'],
                    'status' => 'Aktif',
                ]
            );
        }
    }
}
