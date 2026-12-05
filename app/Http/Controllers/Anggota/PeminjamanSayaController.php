<?php

namespace App\Http\Controllers\Anggota;

use App\Http\Controllers\Controller;
use App\Models\Peminjaman;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PeminjamanSayaController extends Controller
{
    /**
     * Menampilkan daftar peminjaman yang sudah disetujui
     * dan sedang dipinjam oleh anggota.
     */
    public function index(Request $request)
    {
        $anggota = Auth::user()->anggota;

        abort_unless($anggota, 403, 'Data anggota tidak ditemukan.');

        $query = Peminjaman::with([
            'detailPeminjaman.buku',
        ])
            ->where('anggota_id', $anggota->id)
            ->whereIn('status', [
                'Disetujui',
                'Sedang Dipinjam',
            ])
            ->latest();

        if ($request->filled('cari')) {
            $cari = $request->cari;

            $query->where(function ($q) use ($cari) {
                $q->where('nomor_peminjaman', 'like', "%{$cari}%")
                    ->orWhereHas('detailPeminjaman.buku', function ($buku) use ($cari) {
                        $buku->where('judul', 'like', "%{$cari}%")
                            ->orWhere('kode_buku', 'like', "%{$cari}%");
                    });
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $peminjaman = $query->paginate(10)->withQueryString();

        $totalPeminjaman = Peminjaman::where('anggota_id', $anggota->id)
            ->whereIn('status', ['Disetujui', 'Sedang Dipinjam'])
            ->count();

        $menungguDiambil = Peminjaman::where('anggota_id', $anggota->id)
            ->where('status', 'Disetujui')
            ->count();

        $sedangDipinjam = Peminjaman::where('anggota_id', $anggota->id)
            ->where('status', 'Sedang Dipinjam')
            ->count();

        return view('anggota.peminjaman.index', compact(
            'peminjaman',
            'totalPeminjaman',
            'menungguDiambil',
            'sedangDipinjam'
        ));
    }
}
