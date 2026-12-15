<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LaporanVerifikasi extends Model
{
    protected $table = 'laporan_verifikasi';

    protected $fillable = [
        'token',
        'jenis_laporan',
        'role_penerbit',
        'nama_penerbit',
        'user_id',
        'filter_data',
        'diterbitkan_pada',
    ];

    protected function casts(): array
    {
        return [
            'filter_data' => 'array',
            'diterbitkan_pada' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
