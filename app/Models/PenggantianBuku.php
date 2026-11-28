<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PenggantianBuku extends Model
{
    use HasFactory;

    protected $table = 'penggantian_buku';

    protected $fillable = [
        'pengembalian_id',
        'dikonfirmasi_oleh',
        'metode_penggantian',
        'harga_penggantian',
        'status',
        'tanggal_penyelesaian',
        'catatan',
    ];

    protected function casts(): array
    {
        return [
            'harga_penggantian' => 'decimal:2',
            'tanggal_penyelesaian' => 'datetime',
        ];
    }

    // Relasi ke data pengembalian
    public function pengembalian(): BelongsTo
    {
        return $this->belongsTo(Pengembalian::class);
    }

    // Relasi ke Admin yang mengonfirmasi penggantian
    public function adminKonfirmasi(): BelongsTo
    {
        return $this->belongsTo(User::class, 'dikonfirmasi_oleh');
    }

    // Relasi ke pembayaran penggantian buku
    public function pembayaranPenggantian(): HasMany
    {
        return $this->hasMany(PembayaranPenggantian::class);
    }
}
