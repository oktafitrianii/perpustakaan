<?php

namespace App\Http\Controllers\Anggota;

use App\Http\Controllers\Controller;
use App\Models\Denda;
use App\Models\RekeningBank;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DendaController extends Controller
{
    private function anggotaId()
    {
        $anggota = Auth::user()->anggota;

        abort_unless($anggota, 403, 'Data anggota tidak ditemukan.');

        return $anggota->id;
    }

    public function index(Request $request)
    {
        $anggotaId = $this->anggotaId();

        $query = Denda::with([
            'pengembalian.detailPeminjaman.peminjaman',
            'pengembalian.detailPeminjaman.buku',
            'pembayaran',
        ])->whereHas(
            'pengembalian.detailPeminjaman.peminjaman',
            function ($q) use ($anggotaId) {
                $q->where('anggota_id', $anggotaId);
            }
        );

        if ($request->filled('status_pembayaran')) {
            $query->where(
                'status_pembayaran',
                $request->status_pembayaran
            );
        }

        $daftarDenda = $query->latest('id')
            ->paginate(10)
            ->withQueryString();

        $dendaAnggota = Denda::whereHas(
            'pengembalian.detailPeminjaman.peminjaman',
            fn ($q) => $q->where('anggota_id', $anggotaId)
        );

        $totalDenda = (clone $dendaAnggota)->sum('jumlah_denda');

        $totalBelumDibayar = (clone $dendaAnggota)
            ->where('status_pembayaran', 'Belum Dibayar')->count();

        $totalMenungguVerifikasi = (clone $dendaAnggota)
            ->where('status_pembayaran', 'Menunggu Verifikasi')->count();

        $totalSudahDibayar = (clone $dendaAnggota)
            ->where('status_pembayaran', 'Sudah Dibayar')->count();

        return view('anggota.denda.index', compact(
            'daftarDenda',
            'totalDenda',
            'totalBelumDibayar',
            'totalMenungguVerifikasi',
            'totalSudahDibayar'
        ));
    }

    public function show(Denda $denda)
    {
        $anggotaId = $this->anggotaId();

        $denda->load([
            'pengembalian.detailPeminjaman.peminjaman',
            'pengembalian.detailPeminjaman.buku',
            'pembayaran',
        ]);

        abort_unless(
            $denda->pengembalian?->detailPeminjaman?->peminjaman?->anggota_id == $anggotaId,
            404
        );

        // Ambil rekening bank yang masih aktif.
        $rekeningBank = RekeningBank::where('is_active', true)
            ->orderBy('nama_bank')
            ->get();

        return view('anggota.denda.show', compact(
            'denda',
            'rekeningBank'
        ));
    }
}
