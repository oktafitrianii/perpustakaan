<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Peminjaman extends Model
{
    use HasFactory;

    protected $table = 'peminjaman';

    protected $fillable = [
        'anggota_id',
        'disetujui_oleh',
        'nomor_peminjaman',
        'tanggal_pengajuan',
        'tanggal_disetujui',
        'tanggal_pengambilan',
        'tanggal_jatuh_tempo',
        'status',
        'catatan_admin',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_pengajuan' => 'date',
            'tanggal_disetujui' => 'datetime',
            'tanggal_pengambilan' => 'datetime',
            'tanggal_jatuh_tempo' => 'date',
        ];
    }

    // Relasi ke anggota yang mengajukan peminjaman
    public function anggota(): BelongsTo
    {
        return $this->belongsTo(Anggota::class);
    }

    // Relasi ke Admin yang menyetujui peminjaman
    public function adminPenyetuju(): BelongsTo
    {
        return $this->belongsTo(User::class, 'disetujui_oleh');
    }

    // Relasi ke detail buku yang dipinjam
    public function detailPeminjaman(): HasMany
    {
        return $this->hasMany(DetailPeminjaman::class);
    }
}
