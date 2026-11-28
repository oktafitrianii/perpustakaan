<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class RekeningBank extends Model
{
    use HasFactory;

    protected $table = 'rekening_bank';

    protected $fillable = [
        'nama_bank',
        'nomor_rekening',
        'atas_nama',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    // Relasi ke pembayaran denda
    public function pembayaran(): HasMany
    {
        return $this->hasMany(Pembayaran::class);
    }

    // Relasi ke pembayaran penggantian buku
    public function pembayaranPenggantian(): HasMany
    {
        return $this->hasMany(PembayaranPenggantian::class);
    }
}
