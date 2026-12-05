<?php

namespace App\Http\Controllers\Anggota;

use App\Http\Controllers\Controller;
use App\Models\Buku;
use App\Models\Peminjaman;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class RiwayatPeminjamanController extends Controller
{
    /**
     * Menampilkan seluruh riwayat peminjaman anggota.
     */
    public function index(Request $request)
    {
        $anggota = Auth::user()->anggota;

        abort_unless($anggota, 403, 'Data anggota tidak ditemukan.');

        $query = Peminjaman::with([
            'detailPeminjaman.buku',
            'detailPeminjaman.pengembalian.denda',
            'detailPeminjaman.pengembalian.penggantianBuku',
            'detailPeminjaman.pengembalian.penggantianBuku.pembayaranPenggantian',
        ])
            ->where('anggota_id', $anggota->id)
            ->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('cari')) {
            $cari = $request->cari;

            $query->where(function ($q) use ($cari) {
                $q->where('nomor_peminjaman', 'like', "%{$cari}%")
                    ->orWhereHas('detailPeminjaman.buku', function ($buku) use ($cari) {
                        $buku->where('judul', 'like', "%{$cari}%");
                    });
            });
        }

        $peminjaman = $query->paginate(10)->withQueryString();

        $totalPeminjaman = Peminjaman::where('anggota_id', $anggota->id)->count();

        $menungguPersetujuan = Peminjaman::where('anggota_id', $anggota->id)
            ->where('status', 'Menunggu Persetujuan')
            ->count();

        $sedangDipinjam = Peminjaman::where('anggota_id', $anggota->id)
            ->where('status', 'Sedang Dipinjam')
            ->count();

        $selesai = Peminjaman::where('anggota_id', $anggota->id)
            ->where('status', 'Selesai')
            ->count();

        return view('anggota.riwayat.index', compact(
            'peminjaman',
            'totalPeminjaman',
            'menungguPersetujuan',
            'sedangDipinjam',
            'selesai'
        ));
    }

    /**
     * Membatalkan pengajuan peminjaman yang belum disetujui.
     */
    public function batalkan(Peminjaman $peminjaman)
    {
        $anggota = Auth::user()->anggota;

        abort_unless($anggota, 403, 'Data anggota tidak ditemukan.');

        $hasil = DB::transaction(function () use ($peminjaman, $anggota) {

            $transaksi = Peminjaman::whereKey($peminjaman->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($transaksi->anggota_id !== $anggota->id) {
                abort(403, 'Kamu tidak memiliki akses ke transaksi ini.');
            }

            if ($transaksi->status !== 'Menunggu Persetujuan') {
                return false;
            }

            $detailPeminjaman = $transaksi->detailPeminjaman()
                ->orderBy('id')
                ->get();

            foreach ($detailPeminjaman as $detail) {
                $buku = Buku::whereKey($detail->buku_id)
                    ->lockForUpdate()
                    ->first();

                if ($buku && $buku->stok_direservasi > 0) {
                    $buku->decrement('stok_direservasi');
                }
            }

            $transaksi->update([
                'status' => 'Dibatalkan',
            ]);

            return true;
        });

        if (!$hasil) {
            return back()->with(
                'error',
                'Peminjaman tidak dapat dibatalkan karena sudah diproses oleh Admin.'
            );
        }

        return back()->with(
            'success',
            'Pengajuan peminjaman berhasil dibatalkan.'
        );
    }
}
