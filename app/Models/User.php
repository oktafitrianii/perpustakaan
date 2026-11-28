<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'is_active',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }

    // Relasi ke tabel anggota
    public function anggota(): HasOne
    {
        return $this->hasOne(Anggota::class);
    }

    // Relasi ke peminjaman yang disetujui Admin
    public function peminjamanDisetujui(): HasMany
    {
        return $this->hasMany(
            Peminjaman::class,
            'disetujui_oleh'
        );
    }

    // Relasi ke pembayaran denda yang dibuat pengguna
    public function pembayaranDibuat(): HasMany
    {
        return $this->hasMany(
            Pembayaran::class,
            'dibuat_oleh'
        );
    }

    // Relasi ke pembayaran denda yang diverifikasi Admin
    public function pembayaranDiverifikasi(): HasMany
    {
        return $this->hasMany(
            Pembayaran::class,
            'diverifikasi_oleh'
        );
    }

    // Relasi ke pembayaran penggantian yang dibuat pengguna
    public function pembayaranPenggantianDibuat(): HasMany
    {
        return $this->hasMany(
            PembayaranPenggantian::class,
            'dibuat_oleh'
        );
    }

    // Relasi ke pembayaran penggantian yang diverifikasi Admin
    public function pembayaranPenggantianDiverifikasi(): HasMany
    {
        return $this->hasMany(
            PembayaranPenggantian::class,
            'diverifikasi_oleh'
        );
    }

    // Relasi ke aktivitas pengguna
    public function aktivitas(): HasMany
    {
        return $this->hasMany(Aktivitas::class);
    }
}
