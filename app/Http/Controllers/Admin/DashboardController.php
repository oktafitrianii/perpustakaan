<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Buku;
use App\Models\Anggota;
use App\Models\Peminjaman;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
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

        $bukuTerbaru = Buku::with('kategori')
            ->latest()
            ->take(4)
            ->get();

        // STATISTIK PEMINJAMAN 6 BULAN TERAKHIR
        $awalBulan = now()->startOfMonth()->subMonths(5);
        $akhirBulan = now()->endOfDay();

        $rekapPeminjaman = Peminjaman::whereBetween(
            'tanggal_pengajuan',
            [$awalBulan, $akhirBulan]
        )
            ->selectRaw("
                DATE_FORMAT(tanggal_pengajuan, '%Y-%m') as periode,
                COUNT(*) as total
            ")
            ->groupByRaw("DATE_FORMAT(tanggal_pengajuan, '%Y-%m')")
            ->get()
            ->keyBy('periode');

        $statistikPeminjaman = [];

        for ($i = 0; $i < 6; $i++) {
            $bulan = $awalBulan->copy()->addMonths($i);
            $periode = $bulan->format('Y-m');

            $statistikPeminjaman[] = [
                'bulan' => $bulan->translatedFormat('M Y'),
                'total' => (int) (
                    $rekapPeminjaman->get($periode)->total ?? 0
                ),
            ];
        }

        return view('admin.dashboard', compact(
            'totalBuku',
            'totalAnggota',
            'peminjamanAktif',
            'menungguPersetujuan',
            'bukuTerbaru',
            'statistikPeminjaman'
        ));
    }
}
