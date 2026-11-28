<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class DetailPeminjaman extends Model
{
    use HasFactory;

    protected $table = 'detail_peminjaman';

    protected $fillable = [
        'peminjaman_id',
        'buku_id',
    ];

    // Relasi ke transaksi peminjaman
    public function peminjaman(): BelongsTo
    {
        return $this->belongsTo(Peminjaman::class);
    }

    // Relasi ke buku yang dipinjam
    public function buku(): BelongsTo
    {
        return $this->belongsTo(Buku::class);
    }

    // Relasi ke data pengembalian buku
    public function pengembalian(): HasOne
    {
        return $this->hasOne(Pengembalian::class);
    }
}