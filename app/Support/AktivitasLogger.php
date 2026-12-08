<?php

namespace App\Support;

use App\Models\Aktivitas;
use Illuminate\Support\Facades\Auth;

class AktivitasLogger
{
    public static function catat(
        string $aktivitas,
        string $jenisAktivitas = 'Umum'
    ): void {
        $user = Auth::user();

        if (!$user) {
            return;
        }

        Aktivitas::create([
            'user_id' => $user->id,
            'aktivitas' => $aktivitas,
            'jenis_aktivitas' => $jenisAktivitas,
            'waktu' => now(),
        ]);
    }
}