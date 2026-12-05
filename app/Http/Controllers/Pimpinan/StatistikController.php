<?php

namespace App\Http\Controllers\Pimpinan;

use App\Http\Controllers\Controller;
use App\Models\Buku;
use App\Models\Anggota;
use App\Models\Peminjaman;
use App\Models\Pengembalian;
use App\Models\Denda;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class StatistikController extends Controller
{
    public function index(Request $request)
    {
        // Filter periode grafik
        $periode = $request->query('periode', '6');

        if (!in_array($periode, ['6', '12', 'tahun'])) {
            $periode = '6';
        }

        $jumlahBulan = $periode === 'tahun'
            ? (int) Carbon::now()->month
            : (int) $periode;

        // Ringkasan data
        $totalBuku = Buku::count();
        $totalAnggota = Anggota::count();
        $totalPeminjaman = Peminjaman::count();
        $totalPengembalian = Pengembalian::count();
        $totalDenda = Denda::count();

        // Data grafik peminjaman dan pengembalian
        $statistikPeminjaman = collect();
        $statistikPengembalian = collect();

        for ($i = $jumlahBulan - 1; $i >= 0; $i--) {
            $tanggal = Carbon::now()->startOfMonth()->subMonths($i);

            $jumlahPinjam = Peminjaman::whereYear(
                'created_at',
                $tanggal->year
            )->whereMonth(
                'created_at',
                $tanggal->month
            )->count();

            $jumlahKembali = Pengembalian::whereYear(
                'tanggal_pengembalian',
                $tanggal->year
            )->whereMonth(
                'tanggal_pengembalian',
                $tanggal->month
            )->count();

            $statistikPeminjaman->push([
                'bulan' => $tanggal->translatedFormat('M Y'),
                'jumlah' => $jumlahPinjam,
            ]);

            $statistikPengembalian->push([
                'bulan' => $tanggal->translatedFormat('M Y'),
                'jumlah' => $jumlahKembali,
            ]);
        }

        // Komposisi status peminjaman
        $statusPeminjaman = Peminjaman::selectRaw(
            'status, COUNT(*) as jumlah'
        )->groupBy('status')->get();

        // Komposisi status pembayaran denda
        $statusDenda = Denda::selectRaw(
            'status_pembayaran, COUNT(*) as jumlah'
        )->groupBy('status_pembayaran')->get();

        return view('pimpinan.statistik.index', compact(
            'periode',
            'totalBuku',
            'totalAnggota',
            'totalPeminjaman',
            'totalPengembalian',
            'totalDenda',
            'statistikPeminjaman',
            'statistikPengembalian',
            'statusPeminjaman',
            'statusDenda'
        ));
    }
}
