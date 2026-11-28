<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Buku extends Model
{
    use HasFactory;

    protected $table = 'buku';

    protected $fillable = [
        'kategori_id',
        'kode_buku',
        'judul',
        'penulis',
        'penerbit',
        'tahun_terbit',
        'harga_buku',
        'stok',
        'stok_direservasi',
        'lokasi_rak',
        'gambar_sampul',
        'deskripsi',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'tahun_terbit' => 'integer',
            'harga_buku' => 'decimal:2',
            'stok' => 'integer',
            'stok_direservasi' => 'integer',
        ];
    }

    // Relasi ke kategori
    public function kategori(): BelongsTo
    {
        return $this->belongsTo(Kategori::class);
    }

    // Relasi ke detail peminjaman
    public function detailPeminjaman(): HasMany
    {
        return $this->hasMany(DetailPeminjaman::class);
    }

    // Relasi ke keranjang peminjaman
    public function keranjangPeminjaman(): HasMany
    {
        return $this->hasMany(KeranjangPeminjaman::class);
    }
}
