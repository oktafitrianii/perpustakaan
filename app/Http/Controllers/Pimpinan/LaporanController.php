<?php

namespace App\Http\Controllers\Pimpinan;

use App\Http\Controllers\Controller;
use App\Models\Buku;
use App\Models\Anggota;
use App\Models\Peminjaman;
use App\Models\Pengembalian;
use App\Models\Denda;
use App\Models\Kategori;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    // HALAMAN UTAMA LAPORAN
    public function index()
    {
        $totalBuku = Buku::count();
        $totalAnggota = Anggota::count();
        $totalPeminjaman = Peminjaman::count();
        $totalPengembalian = Pengembalian::count();
        $totalDenda = Denda::count();

        return view('pimpinan.laporan.index', compact(
            'totalBuku',
            'totalAnggota',
            'totalPeminjaman',
            'totalPengembalian',
            'totalDenda'
        ));
    }

    // LAPORAN DATA BUKU
    public function buku(Request $request)
    {
        $query = Buku::with('kategori');

        if ($request->filled('cari')) {
            $cari = $request->cari;

            $query->where(function ($q) use ($cari) {
                $q->where('kode_buku', 'like', "%{$cari}%")
                    ->orWhere('judul', 'like', "%{$cari}%")
                    ->orWhere('penulis', 'like', "%{$cari}%")
                    ->orWhere('penerbit', 'like', "%{$cari}%");
            });
        }

        if ($request->filled('kategori_id')) {
            $query->where('kategori_id', $request->kategori_id);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Seluruh data untuk laporan cetak
        $bukuCetak = (clone $query)->latest()->get();

        // Data untuk tampilan halaman
        $buku = (clone $query)->latest()
            ->paginate(15)
            ->withQueryString();

        $kategori = Kategori::orderBy('nama_kategori')->get();

        return view('pimpinan.laporan.buku', compact(
            'buku',
            'bukuCetak',
            'kategori'
        ));
    }

    // LAPORAN DATA ANGGOTA
    public function anggota(Request $request)
    {
        $query = Anggota::with('user');

        if ($request->filled('cari')) {
            $cari = $request->cari;

            $query->where(function ($q) use ($cari) {
                $q->where('nomor_anggota', 'like', "%{$cari}%")
                    ->orWhere('nim', 'like', "%{$cari}%")
                    ->orWhere('nama_lengkap', 'like', "%{$cari}%")
                    ->orWhere('nomor_telepon', 'like', "%{$cari}%")
                    ->orWhereHas('user', function ($user) use ($cari) {
                        $user->where('email', 'like', "%{$cari}%");
                    });
            });
        }

        if ($request->filled('jenis_kelamin')) {
            $query->where('jenis_kelamin', $request->jenis_kelamin);
        }

        $anggotaCetak = (clone $query)->latest()->get();

        $anggota = (clone $query)->latest()
            ->paginate(15)
            ->withQueryString();

        return view('pimpinan.laporan.anggota', compact(
            'anggota',
            'anggotaCetak'
        ));
    }

    // LAPORAN PEMINJAMAN
    public function peminjaman(Request $request)
    {
        $query = Peminjaman::with([
            'anggota.user',
            'detailPeminjaman.buku',
        ]);

        if ($request->filled('cari')) {
            $cari = $request->cari;

            $query->where(function ($q) use ($cari) {
                $q->where('nomor_peminjaman', 'like', "%{$cari}%")
                    ->orWhereHas('anggota', function ($anggota) use ($cari) {
                        $anggota->where('nama_lengkap', 'like', "%{$cari}%")
                            ->orWhere('nim', 'like', "%{$cari}%");
                    })
                    ->orWhereHas('detailPeminjaman.buku', function ($buku) use ($cari) {
                        $buku->where('judul', 'like', "%{$cari}%")
                            ->orWhere('kode_buku', 'like', "%{$cari}%");
                    });
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $peminjamanCetak = (clone $query)->latest()->get();

        $peminjaman = (clone $query)->latest()
            ->paginate(15)
            ->withQueryString();

        return view('pimpinan.laporan.peminjaman', compact(
            'peminjaman',
            'peminjamanCetak'
        ));
    }

    // LAPORAN PENGEMBALIAN
    public function pengembalian(Request $request)
    {
        $query = Pengembalian::with([
            'detailPeminjaman.peminjaman.anggota',
            'detailPeminjaman.buku',
            'denda',
        ]);

        if ($request->filled('cari')) {
            $cari = $request->cari;

            $query->where(function ($q) use ($cari) {
                $q->whereHas('detailPeminjaman.peminjaman', function ($peminjaman) use ($cari) {
                    $peminjaman->where('nomor_peminjaman', 'like', "%{$cari}%")
                        ->orWhereHas('anggota', function ($anggota) use ($cari) {
                            $anggota->where('nama_lengkap', 'like', "%{$cari}%")
                                ->orWhere('nim', 'like', "%{$cari}%");
                        });
                })
                ->orWhereHas('detailPeminjaman.buku', function ($buku) use ($cari) {
                    $buku->where('judul', 'like', "%{$cari}%")
                        ->orWhere('kode_buku', 'like', "%{$cari}%");
                });
            });
        }

        if ($request->filled('kondisi_buku')) {
            $query->where('kondisi_buku', $request->kondisi_buku);
        }

        $pengembalianCetak = (clone $query)->latest()->get();

        $pengembalian = (clone $query)->latest()
            ->paginate(15)
            ->withQueryString();

        return view('pimpinan.laporan.pengembalian', compact(
            'pengembalian',
            'pengembalianCetak'
        ));
    }

    // LAPORAN DENDA
    public function denda(Request $request)
    {
        $query = Denda::with([
            'pengembalian.detailPeminjaman.peminjaman.anggota',
            'pengembalian.detailPeminjaman.buku',
            'pembayaran.rekeningBank',
        ]);

        if ($request->filled('cari')) {
            $cari = $request->cari;

            $query->where(function ($q) use ($cari) {
                $q->whereHas('pengembalian.detailPeminjaman.peminjaman', function ($peminjaman) use ($cari) {
                    $peminjaman->where('nomor_peminjaman', 'like', "%{$cari}%");
                })
                ->orWhereHas('pengembalian.detailPeminjaman.peminjaman.anggota', function ($anggota) use ($cari) {
                    $anggota->where('nama_lengkap', 'like', "%{$cari}%")
                        ->orWhere('nim', 'like', "%{$cari}%");
                })
                ->orWhereHas('pengembalian.detailPeminjaman.buku', function ($buku) use ($cari) {
                    $buku->where('judul', 'like', "%{$cari}%")
                        ->orWhere('kode_buku', 'like', "%{$cari}%");
                });
            });
        }

        if ($request->filled('status_pembayaran')) {
            $query->where('status_pembayaran', $request->status_pembayaran);
        }

        $dendaCetak = (clone $query)->latest()->get();

        $denda = (clone $query)->latest()
            ->paginate(15)
            ->withQueryString();

        return view('pimpinan.laporan.denda', compact(
            'denda',
            'dendaCetak'
        ));
    }
}
