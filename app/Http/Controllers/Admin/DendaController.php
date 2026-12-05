<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Denda;
use Illuminate\Http\Request;

class DendaController extends Controller
{
    /**
     * Menampilkan daftar denda.
     */
    public function index(Request $request)
    {
        $query = Denda::with([
            'pengembalian.detailPeminjaman.peminjaman.anggota.user',
            'pengembalian.detailPeminjaman.buku',
            'pengembalian.adminPemroses',
            'pembayaran',
        ]);

        // Pencarian
        if ($request->filled('cari')) {
            $cari = $request->cari;

            $query->whereHas('pengembalian.detailPeminjaman', function ($q) use ($cari) {
                $q->whereHas('peminjaman', function ($p) use ($cari) {
                    $p->where('nomor_peminjaman', 'like', "%{$cari}%")
                        ->orWhereHas('anggota.user', function ($u) use ($cari) {
                            $u->where('name', 'like', "%{$cari}%");
                        });
                })->orWhereHas('buku', function ($b) use ($cari) {
                    $b->where('judul', 'like', "%{$cari}%")
                        ->orWhere('kode_buku', 'like', "%{$cari}%");
                });
            });
        }

        // Filter status pembayaran
        if ($request->filled('status_pembayaran')) {
            $query->where(
                'status_pembayaran',
                $request->status_pembayaran
            );
        }

        $daftarDenda = $query
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        // Ringkasan denda
        $totalDenda = Denda::sum('jumlah_denda');

        $totalBelumDibayar = Denda::where(
            'status_pembayaran',
            'Belum Dibayar'
        )->count();

        $totalMenungguVerifikasi = Denda::where(
            'status_pembayaran',
            'Menunggu Verifikasi'
        )->count();

        $totalSudahDibayar = Denda::where(
            'status_pembayaran',
            'Sudah Dibayar'
        )->count();

        $totalDitolak = Denda::where(
            'status_pembayaran',
            'Ditolak'
        )->count();

        return view('admin.denda.index', compact(
            'daftarDenda',
            'totalDenda',
            'totalBelumDibayar',
            'totalMenungguVerifikasi',
            'totalSudahDibayar',
            'totalDitolak'
        ));
    }

    /**
     * Menampilkan detail denda.
     */
    public function show(Denda $denda)
    {
        $denda->load([
            'pengembalian.detailPeminjaman.peminjaman.anggota.user',
            'pengembalian.detailPeminjaman.buku',
            'pengembalian.adminPemroses',
            'pembayaran.rekeningBank',
            'pembayaran.pembuat',
            'pembayaran.verifikator',
        ]);

        return view('admin.denda.show', compact('denda'));
    }
}
