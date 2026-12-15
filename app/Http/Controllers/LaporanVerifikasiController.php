<?php

namespace App\Http\Controllers;

use App\Models\LaporanVerifikasi;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class LaporanVerifikasiController extends Controller
{
    /**
     * Menerbitkan token verifikasi laporan.
     */
    public function terbitkan(Request $request)
    {
        $validated = $request->validate([
            'jenis_laporan' => ['required', 'string', 'max:100'],
            'filter_data' => ['nullable', 'array'],
        ]);

        $user = $request->user();

        abort_unless(
            in_array($user->role, ['admin', 'pimpinan']),
            403
        );

        $verifikasi = LaporanVerifikasi::create([
            'token' => Str::random(48),
            'jenis_laporan' => $validated['jenis_laporan'],
            'role_penerbit' => $user->role,
            'nama_penerbit' => $user->name,
            'user_id' => $user->id,
            'filter_data' => $validated['filter_data'] ?? [],
            'diterbitkan_pada' => now(),
        ]);

        return redirect()->back()->with(
            'laporan_verifikasi_token',
            $verifikasi->token
        );
    }

    /**
     * Memeriksa token QR Code.
     */
    public function verifikasi(string $token)
    {
        $laporan = LaporanVerifikasi::where('token', $token)->first();

        if (!$laporan) {
            return response()->view(
                'verifikasi-laporan.tidak-valid',
                [],
                404
            );
        }

        return view('verifikasi-laporan.show', compact('laporan'));
    }
}