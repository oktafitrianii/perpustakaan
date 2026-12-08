<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Buku;
use App\Models\Peminjaman;
use App\Notifications\NotifikasiSistem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PeminjamanController extends Controller
{
    // DAFTAR PEMINJAMAN
    public function index()
    {
        $peminjaman = Peminjaman::with([
            'anggota.user',
            'detailPeminjaman.buku',
        ])
            ->latest('tanggal_pengajuan')
            ->latest('id')
            ->paginate(10);

        $totalPengajuan = Peminjaman::count();

        $menungguPersetujuan = Peminjaman::where(
            'status',
            'Menunggu Persetujuan'
        )->count();

        $sedangDipinjam = Peminjaman::where(
            'status',
            'Sedang Dipinjam'
        )->count();

        $selesai = Peminjaman::where(
            'status',
            'Selesai'
        )->count();

        return view('admin.peminjaman.index', compact(
            'peminjaman',
            'totalPengajuan',
            'menungguPersetujuan',
            'sedangDipinjam',
            'selesai'
        ));
    }

    // DETAIL PEMINJAMAN
    public function show(Peminjaman $peminjaman)
    {
        $peminjaman->load([
            'anggota.user',
            'detailPeminjaman.buku.kategori',
        ]);

        return view('admin.peminjaman.show', compact('peminjaman'));
    }

    // MENYETUJUI PENGAJUAN
    public function setujui(Peminjaman $peminjaman)
    {
        $hasil = DB::transaction(function () use ($peminjaman) {

            $transaksi = Peminjaman::whereKey($peminjaman->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($transaksi->status !== 'Menunggu Persetujuan') {
                return false;
            }

            $transaksi->update([
                'status' => 'Disetujui',
                'disetujui_oleh' => Auth::id(),
                'tanggal_disetujui' => now(),
                'catatan_admin' => null,
            ]);

            return true;
        });

        if (!$hasil) {
            return back()->with(
                'error',
                'Pengajuan ini sudah diproses sebelumnya.'
            );
        }

        // KIRIM NOTIFIKASI PERSETUJUAN KEPADA ANGGOTA
        $peminjaman->load('anggota.user');

        $userAnggota = $peminjaman->anggota?->user;

        if ($userAnggota) {
            $userAnggota->notify(new NotifikasiSistem(
                'Peminjaman Disetujui',
                'Selamat! Pengajuan peminjaman dengan nomor ' .
                $peminjaman->nomor_peminjaman .
                ' telah disetujui oleh Admin. Silakan datang ke perpustakaan untuk mengambil buku.',
                route('anggota.peminjaman.index'),
                'peminjaman'
            ));
        }

        return back()->with(
            'success',
            'Pengajuan peminjaman berhasil disetujui.'
        );
    }

    // MENOLAK PENGAJUAN
    public function tolak(Request $request, Peminjaman $peminjaman)
    {
        $validated = $request->validate([
            'catatan_admin' => ['required', 'string', 'max:1000'],
        ], [
            'catatan_admin.required' => 'Alasan penolakan wajib diisi.',
            'catatan_admin.max' => 'Alasan penolakan maksimal 1000 karakter.',
        ]);

        $hasil = DB::transaction(function () use ($peminjaman, $validated) {

            $transaksi = Peminjaman::whereKey($peminjaman->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($transaksi->status !== 'Menunggu Persetujuan') {
                return false;
            }

            $detailPeminjaman = $transaksi->detailPeminjaman()->get();

            foreach ($detailPeminjaman as $detail) {
                $buku = Buku::whereKey($detail->buku_id)
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($buku->stok_direservasi < 1) {
                    throw new \RuntimeException(
                        'Jumlah stok yang direservasi tidak sesuai.'
                    );
                }

                $buku->decrement('stok_direservasi');
            }

            $transaksi->update([
                'status' => 'Ditolak',
                'catatan_admin' => $validated['catatan_admin'],
            ]);

            return true;
        });

        if (!$hasil) {
            return back()->with(
                'error',
                'Pengajuan ini sudah diproses sebelumnya.'
            );
        }

        // KIRIM NOTIFIKASI PENOLAKAN KEPADA ANGGOTA
        $peminjaman->load('anggota.user');

        $userAnggota = $peminjaman->anggota?->user;

        if ($userAnggota) {
            $userAnggota->notify(new NotifikasiSistem(
                'Peminjaman Ditolak',
                'Mohon maaf, pengajuan peminjaman dengan nomor ' .
                $peminjaman->nomor_peminjaman .
                ' ditolak oleh Admin. Alasan: ' .
                $validated['catatan_admin'],
                route('anggota.peminjaman.index'),
                'peminjaman'
            ));
        }

        return redirect()
            ->route('admin.peminjaman.show', $peminjaman->id)
            ->with(
                'success',
                'Pengajuan peminjaman berhasil ditolak dan stok reservasi telah dikembalikan.'
            );
    }

    // MEMPROSES PENGAMBILAN BUKU
    public function ambil(Peminjaman $peminjaman)
    {
        $hasil = DB::transaction(function () use ($peminjaman) {

            $transaksi = Peminjaman::whereKey($peminjaman->id)
                ->lockForUpdate()
                ->firstOrFail();

            // Pastikan status masih Disetujui
            if ($transaksi->status !== 'Disetujui') {
                return 'status_tidak_valid';
            }

            $detailPeminjaman = $transaksi->detailPeminjaman()
                ->orderBy('id')
                ->get();

            if ($detailPeminjaman->isEmpty()) {
                return 'detail_kosong';
            }

            // Periksa seluruh stok sebelum melakukan perubahan
            $daftarBuku = [];

            foreach ($detailPeminjaman as $detail) {
                $buku = Buku::whereKey($detail->buku_id)
                    ->lockForUpdate()
                    ->firstOrFail();

                if (
                    $buku->stok < 1 ||
                    $buku->stok_direservasi < 1
                ) {
                    return 'stok_tidak_sesuai';
                }

                $daftarBuku[] = $buku;
            }

            // Kurangi stok dan stok reservasi setiap buku
            foreach ($daftarBuku as $buku) {
                $buku->decrement('stok');
                $buku->decrement('stok_direservasi');
            }

            // Catat tanggal pengambilan dan jatuh tempo
            $tanggalPengambilan = now();

            $transaksi->update([
                'status' => 'Sedang Dipinjam',
                'tanggal_pengambilan' => $tanggalPengambilan,
                'tanggal_jatuh_tempo' => $tanggalPengambilan
                    ->copy()
                    ->addDays(3)
                    ->toDateString(),
            ]);

            return 'berhasil';
        });

        if ($hasil === 'status_tidak_valid') {
            return back()->with(
                'error',
                'Pengambilan hanya dapat diproses untuk peminjaman yang sudah disetujui.'
            );
        }

        if ($hasil === 'detail_kosong') {
            return back()->with(
                'error',
                'Pengambilan tidak dapat diproses karena detail buku tidak ditemukan.'
            );
        }

        if ($hasil === 'stok_tidak_sesuai') {
            return back()->with(
                'error',
                'Stok buku atau stok reservasi tidak sesuai. Pengambilan tidak diproses.'
            );
        }

        return redirect()
            ->route('admin.peminjaman.show', $peminjaman->id)
            ->with(
                'success',
                'Pengambilan buku berhasil diproses. Status berubah menjadi Sedang Dipinjam.'
            );
    }
}
