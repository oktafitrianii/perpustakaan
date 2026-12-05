<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PenggantianBuku;
use App\Models\PembayaranPenggantian;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PenggantianBukuController extends Controller
{
    /**
     * Menampilkan daftar penggantian buku.
     */
    public function index(Request $request)
    {
        $query = PenggantianBuku::with([
            'pengembalian.detailPeminjaman.peminjaman.anggota.user',
            'pengembalian.detailPeminjaman.buku',
            'pembayaranPenggantian',
        ])->latest();

        if ($request->filled('cari')) {
    $cari = $request->cari;

    $query->where(function ($q) use ($cari) {
        $q->whereHas(
            'pengembalian.detailPeminjaman.peminjaman.anggota.user',
            function ($subQuery) use ($cari) {
                $subQuery->where('name', 'like', "%{$cari}%");
            }
        )->orWhereHas(
            'pengembalian.detailPeminjaman.buku',
            function ($subQuery) use ($cari) {
                $subQuery->where('judul', 'like', "%{$cari}%")
                    ->orWhere('kode_buku', 'like', "%{$cari}%");
            }
        );
    });
}
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('metode')) {
            $query->where('metode_penggantian', $request->metode);
        }

        $penggantian = $query->paginate(10)->withQueryString();

        $totalPenggantian = PenggantianBuku::count();
        $menunggu = PenggantianBuku::where('status', 'Menunggu')->count();
        $diproses = PenggantianBuku::where('status', 'Diproses')->count();
        $selesai = PenggantianBuku::where('status', 'Selesai')->count();

        return view('admin.penggantian-buku.index', compact(
            'penggantian',
            'totalPenggantian',
            'menunggu',
            'diproses',
            'selesai'
        ));
    }

    /**
     * Menampilkan detail penggantian buku.
     */
    public function show(PenggantianBuku $penggantian)
    {
        $penggantian->load([
            'pengembalian.detailPeminjaman.peminjaman.anggota.user',
            'pengembalian.detailPeminjaman.buku',
            'pengembalian.adminPemroses',
            'adminKonfirmasi',
            'pembayaranPenggantian.rekeningBank',
            'pembayaranPenggantian.pembuat',
            'pembayaranPenggantian.verifikator',
        ]);

        return view('admin.penggantian-buku.show', compact('penggantian'));
    }

    /**
     * Mengonfirmasi bahwa anggota sudah menyerahkan buku pengganti.
     */
   
/**
 * Mengonfirmasi bahwa anggota sudah menyerahkan buku pengganti.
 */
public function terimaBuku(PenggantianBuku $penggantian)
{
    if ($penggantian->metode_penggantian !== 'Buku Pengganti') {
        return back()->with('error', 'Metode penggantian ini bukan penyerahan buku.');
    }

    $hasil = DB::transaction(function () use ($penggantian) {
        $data = PenggantianBuku::whereKey($penggantian->id)
            ->lockForUpdate()
            ->firstOrFail();

        if (!in_array($data->status, ['Menunggu', 'Diproses'])) {
            return false;
        }

        $data->update([
            'status' => 'Selesai',
            'dikonfirmasi_oleh' => Auth::id(),
            'tanggal_penyelesaian' => now(),
            'catatan' => 'Buku pengganti yang sama telah diterima dan diperiksa oleh Admin.',
        ]);

        return true;
    });

    if (!$hasil) {
        return back()->with(
            'error',
            'Penggantian buku tidak dapat diproses lagi karena statusnya sudah berubah.'
        );
    }

    return redirect()
        ->route('admin.penggantian.show', $penggantian->id)
        ->with('success', 'Penyerahan buku pengganti berhasil dikonfirmasi.');
}
    
/**
 * Memverifikasi pembayaran transfer penggantian buku.
 */
public function verifikasi(PembayaranPenggantian $pembayaran)
{
    $hasil = DB::transaction(function () use ($pembayaran) {
        $dataPembayaran = PembayaranPenggantian::whereKey($pembayaran->id)
            ->lockForUpdate()
            ->firstOrFail();

        $penggantian = PenggantianBuku::whereKey($dataPembayaran->penggantian_buku_id)
            ->lockForUpdate()
            ->firstOrFail();

        if ($penggantian->metode_penggantian !== 'Pembayaran') {
            return 'metode';
        }

        if ($penggantian->status === 'Selesai') {
            return 'selesai';
        }

        if (
            $dataPembayaran->metode_pembayaran !== 'Transfer Bank' ||
            $dataPembayaran->status !== 'Menunggu Verifikasi'
        ) {
            return 'status';
        }

        if (
            round((float) $dataPembayaran->jumlah_bayar, 2) !==
            round((float) $penggantian->harga_penggantian, 2)
        ) {
            return 'jumlah';
        }

        $dataPembayaran->update([
            'status' => 'Berhasil',
            'diverifikasi_oleh' => Auth::id(),
            'catatan' => 'Pembayaran transfer berhasil diverifikasi oleh Admin.',
        ]);

        $penggantian->update([
            'status' => 'Selesai',
            'dikonfirmasi_oleh' => Auth::id(),
            'tanggal_penyelesaian' => now(),
            'catatan' => 'Pembayaran penggantian buku berhasil diverifikasi.',
        ]);

        return 'berhasil';
    });

    if ($hasil === 'metode') {
        return back()->with('error', 'Penggantian ini tidak menggunakan metode pembayaran.');
    }

    if ($hasil === 'selesai') {
        return back()->with('error', 'Penggantian buku ini sudah selesai.');
    }

    if ($hasil === 'status') {
        return back()->with('error', 'Pembayaran tidak berada dalam status menunggu verifikasi.');
    }

    if ($hasil === 'jumlah') {
        return back()->with('error', 'Jumlah pembayaran tidak sesuai dengan harga penggantian buku.');
    }

    return back()->with('success', 'Pembayaran penggantian buku berhasil diverifikasi.');
}
    
/**
 * Menolak pembayaran transfer penggantian buku.
 */
public function tolak(Request $request, PembayaranPenggantian $pembayaran)
{
    $data = $request->validate([
        'catatan' => ['required', 'string', 'max:1000'],
    ]);

    $hasil = DB::transaction(function () use ($pembayaran, $data) {
        $dataPembayaran = PembayaranPenggantian::whereKey($pembayaran->id)
            ->lockForUpdate()
            ->firstOrFail();

        $penggantian = PenggantianBuku::whereKey($dataPembayaran->penggantian_buku_id)
            ->lockForUpdate()
            ->firstOrFail();

        if ($penggantian->status === 'Selesai') {
            return 'selesai';
        }

        if (
            $dataPembayaran->metode_pembayaran !== 'Transfer Bank' ||
            $dataPembayaran->status !== 'Menunggu Verifikasi'
        ) {
            return 'status';
        }

        $dataPembayaran->update([
            'status' => 'Ditolak',
            'diverifikasi_oleh' => Auth::id(),
            'catatan' => $data['catatan'],
        ]);

        return 'berhasil';
    });

    if ($hasil === 'selesai') {
        return back()->with('error', 'Penggantian buku sudah selesai dan tidak dapat ditolak.');
    }

    if ($hasil === 'status') {
        return back()->with('error', 'Pembayaran ini tidak dapat ditolak karena statusnya sudah berubah.');
    }

    return back()->with(
        'success',
        'Pembayaran ditolak. Anggota dapat mengirim ulang bukti pembayaran.'
    );
}

    /**
     * Mencatat pembayaran tunai yang diterima langsung oleh Admin.
     */
    
/**
 * Mencatat pembayaran tunai yang diterima langsung oleh Admin.
 */
public function catatTunai(PenggantianBuku $penggantian)
{
    $hasil = DB::transaction(function () use ($penggantian) {
        $data = PenggantianBuku::whereKey($penggantian->id)
            ->lockForUpdate()
            ->firstOrFail();

        if ($data->metode_penggantian !== 'Pembayaran') {
            return 'metode';
        }

        if ($data->status === 'Selesai') {
            return 'selesai';
        }

        $pembayaranAktif = PembayaranPenggantian::where(
            'penggantian_buku_id',
            $data->id
        )
            ->whereIn('status', ['Menunggu Verifikasi', 'Berhasil'])
            ->exists();

        if ($pembayaranAktif) {
            return 'aktif';
        }

        PembayaranPenggantian::create([
            'penggantian_buku_id' => $data->id,
            'rekening_bank_id' => null,
            'dibuat_oleh' => Auth::id(),
            'diverifikasi_oleh' => Auth::id(),
            'metode_pembayaran' => 'Tunai',
            'jumlah_bayar' => $data->harga_penggantian,
            'bukti_transfer' => null,
            'status' => 'Berhasil',
            'tanggal_pembayaran' => now(),
            'catatan' => 'Pembayaran tunai diterima dan dicatat langsung oleh Admin.',
        ]);

        $data->update([
            'status' => 'Selesai',
            'dikonfirmasi_oleh' => Auth::id(),
            'tanggal_penyelesaian' => now(),
            'catatan' => 'Pembayaran tunai penggantian buku telah diterima oleh Admin.',
        ]);

        return 'berhasil';
    });

    if ($hasil === 'metode') {
        return back()->with('error', 'Penggantian ini tidak menggunakan metode pembayaran.');
    }

    if ($hasil === 'selesai') {
        return back()->with('error', 'Penggantian buku ini sudah selesai.');
    }

    if ($hasil === 'aktif') {
        return back()->with('error', 'Sudah ada pembayaran yang menunggu verifikasi atau berhasil.');
    }

        return back()->with('success', 'Pembayaran tunai penggantian buku berhasil dicatat.');
    }
}