<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class KeranjangPeminjaman extends Model
{
    use HasFactory;

    protected $table = 'keranjang_peminjaman';

    protected $fillable = [
        'anggota_id',
        'buku_id',
    ];

    // Relasi ke anggota pemilik keranjang
    public function anggota(): BelongsTo
    {
        return $this->belongsTo(Anggota::class);
    }

    // Relasi ke buku yang dimasukkan ke keranjang
    public function buku(): BelongsTo
    {
        return $this->belongsTo(Buku::class);
    }
}
