<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Denda extends Model
{
    use HasFactory;

    protected $table = 'denda';

    protected $fillable = [
        'pengembalian_id',
        'jumlah_hari',
        'tarif_per_hari',
        'jumlah_denda',
        'status_pembayaran',
    ];

    protected function casts(): array
    {
        return [
            'jumlah_hari' => 'integer',
            'tarif_per_hari' => 'decimal:2',
            'jumlah_denda' => 'decimal:2',
        ];
    }

    // Relasi ke data pengembalian
    public function pengembalian(): BelongsTo
    {
        return $this->belongsTo(Pengembalian::class);
    }

    // Relasi ke riwayat pembayaran denda
    public function pembayaran(): HasMany
    {
        return $this->hasMany(Pembayaran::class);
    }
}
