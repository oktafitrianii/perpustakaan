<?php

namespace App\Http\Controllers\Pimpinan;

use App\Http\Controllers\Controller;
use App\Models\Buku;
use App\Models\Anggota;
use App\Models\Peminjaman;
use App\Models\Pengembalian;
use App\Models\Denda;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $totalBuku = Buku::count();

        $totalAnggota = Anggota::count();

        $peminjamanAktif = Peminjaman::where(
            'status',
            'Sedang Dipinjam'
        )->count();

        $menungguPersetujuan = Peminjaman::where(
            'status',
            'Menunggu Persetujuan'
        )->count();

        $peminjamanBulanIni = Peminjaman::whereMonth(
            'created_at',
            now()->month
        )->whereYear(
            'created_at',
            now()->year
        )->count();

        $totalPengembalian = Pengembalian::count();

        $totalDenda = Denda::sum('jumlah_denda');

        $dendaBelumDibayar = Denda::whereIn(
            'status_pembayaran',
            ['Belum Dibayar', 'Menunggu Verifikasi', 'Ditolak']
        )->sum('jumlah_denda');

        $bukuTerbaru = Buku::with('kategori')
            ->latest()
            ->take(5)
            ->get();

        $peminjamanTerbaru = Peminjaman::with([
            'anggota.user',
            'detailPeminjaman.buku',
        ])
            ->latest()
            ->take(5)
            ->get();

        $statistikPeminjaman = collect(range(5, 0))->map(function ($i) {
    $tanggal = now()->startOfMonth()->subMonths($i);

    return [
        'bulan' => $tanggal->translatedFormat('M'),
        'total' => Peminjaman::whereYear('created_at', $tanggal->year)
            ->whereMonth('created_at', $tanggal->month)
            ->count(),
    ];
});

        return view('pimpinan.dashboard', compact(
            'totalBuku',
            'totalAnggota',
            'peminjamanAktif',
            'menungguPersetujuan',
            'peminjamanBulanIni',
            'totalPengembalian',
            'totalDenda',
            'dendaBelumDibayar',
            'bukuTerbaru',
            'statistikPeminjaman',
            'peminjamanTerbaru'
            
        ));
    }
}
