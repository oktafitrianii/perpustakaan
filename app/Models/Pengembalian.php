<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Pengembalian extends Model
{
    use HasFactory;

    protected $table = 'pengembalian';

    protected $fillable = [
        'detail_peminjaman_id',
        'diproses_oleh',
        'tanggal_pengembalian',
        'terlambat_hari',
        'kondisi_buku',
        'catatan',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_pengembalian' => 'datetime',
            'terlambat_hari' => 'integer',
        ];
    }

    // Relasi ke detail peminjaman
    public function detailPeminjaman(): BelongsTo
    {
        return $this->belongsTo(DetailPeminjaman::class);
    }

    // Relasi ke Admin yang memproses pengembalian
    public function adminPemroses(): BelongsTo
    {
        return $this->belongsTo(User::class, 'diproses_oleh');
    }

    // Relasi ke data denda
    public function denda(): HasOne
    {
        return $this->hasOne(Denda::class);
    }

    // Relasi ke data penggantian buku
    public function penggantianBuku(): HasOne
    {
        return $this->hasOne(PenggantianBuku::class);
    }
}
