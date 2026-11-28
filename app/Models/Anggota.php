<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Anggota extends Model
{
    use HasFactory;

    protected $table = 'anggota';

    protected $fillable = [
        'user_id',
        'nomor_anggota',
        'nim',
        'nama_lengkap',
        'jenis_kelamin',
        'alamat',
        'no_telepon',
    ];

    // Relasi ke akun pengguna
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Relasi ke transaksi peminjaman
    public function peminjaman(): HasMany
    {
        return $this->hasMany(Peminjaman::class);
    }

    // Relasi ke keranjang peminjaman
    public function keranjangPeminjaman(): HasMany
    {
        return $this->hasMany(KeranjangPeminjaman::class);
    }
}
