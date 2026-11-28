<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PembayaranPenggantian extends Model
{
    use HasFactory;

    protected $table = 'pembayaran_penggantian';

    protected $fillable = [
        'penggantian_buku_id',
        'rekening_bank_id',
        'dibuat_oleh',
        'diverifikasi_oleh',
        'metode_pembayaran',
        'jumlah_bayar',
        'bukti_transfer',
        'status',
        'tanggal_pembayaran',
        'catatan',
    ];

    protected function casts(): array
    {
        return [
            'jumlah_bayar' => 'decimal:2',
            'tanggal_pembayaran' => 'datetime',
        ];
    }

    // Relasi ke data penggantian buku
    public function penggantianBuku(): BelongsTo
    {
        return $this->belongsTo(PenggantianBuku::class);
    }

    // Relasi ke rekening bank
    public function rekeningBank(): BelongsTo
    {
        return $this->belongsTo(RekeningBank::class);
    }

    // Relasi ke pengguna yang membuat pembayaran
    public function pembuat(): BelongsTo
    {
        return $this->belongsTo(User::class, 'dibuat_oleh');
    }

    // Relasi ke Admin yang memverifikasi pembayaran
    public function verifikator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'diverifikasi_oleh');
    }
}
