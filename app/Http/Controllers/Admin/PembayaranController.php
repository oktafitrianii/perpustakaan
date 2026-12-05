<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Denda;
use App\Models\Pembayaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PembayaranController extends Controller
{
    /**
     * Menampilkan seluruh data pembayaran denda.
     */
    public function index(Request $request)
    {
        $query = Pembayaran::with([
            'denda.pengembalian.detailPeminjaman.peminjaman.anggota.user',
            'denda.pengembalian.detailPeminjaman.buku',
            'rekeningBank',
            'pembuat',
            'verifikator',
        ]);

        // Pencarian pembayaran
        if ($request->filled('cari')) {
            $cari = $request->cari;

            $query->where(function ($q) use ($cari) {
                $q->whereHas(
                    'denda.pengembalian.detailPeminjaman',
                    function ($detail) use ($cari) {
                        $detail->whereHas(
                            'peminjaman',
                            function ($peminjaman) use ($cari) {
                                $peminjaman
                                    ->where('nomor_peminjaman', 'like', "%{$cari}%")
                                    ->orWhereHas(
                                        'anggota.user',
                                        fn ($user) => $user->where(
                                            'name',
                                            'like',
                                            "%{$cari}%"
                                        )
                                    );
                            }
                        )->orWhereHas(
                            'buku',
                            fn ($buku) => $buku
                                ->where('judul', 'like', "%{$cari}%")
                                ->orWhere('kode_buku', 'like', "%{$cari}%")
                        );
                    }
                );
            });
        }

        // Filter status pembayaran
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter metode pembayaran
        if ($request->filled('metode_pembayaran')) {
            $query->where(
                'metode_pembayaran',
                $request->metode_pembayaran
            );
        }

        $daftarPembayaran = $query
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        // Statistik pembayaran
        $totalPembayaran = Pembayaran::count();

        $totalMenungguVerifikasi = Pembayaran::where(
            'status',
            'Menunggu Verifikasi'
        )->count();

        $totalBerhasil = Pembayaran::where(
            'status',
            'Berhasil'
        )->count();

        $totalDitolak = Pembayaran::where(
            'status',
            'Ditolak'
        )->count();

        $totalNominalBerhasil = Pembayaran::where(
            'status',
            'Berhasil'
        )->sum('jumlah_bayar');

        return view('admin.pembayaran.index', compact(
            'daftarPembayaran',
            'totalPembayaran',
            'totalMenungguVerifikasi',
            'totalBerhasil',
            'totalDitolak',
            'totalNominalBerhasil'
        ));
    }

    /**
     * Menampilkan detail pembayaran.
     */
    public function show(Pembayaran $pembayaran)
    {
        $pembayaran->load([
            'denda.pengembalian.detailPeminjaman.peminjaman.anggota.user',
            'denda.pengembalian.detailPeminjaman.buku',
            'rekeningBank',
            'pembuat',
            'verifikator',
        ]);

        return view('admin.pembayaran.show', compact('pembayaran'));
    }

    /**
     * Menyetujui pembayaran transfer.
     */
    public function verifikasi(Pembayaran $pembayaran)
    {
        DB::transaction(function () use ($pembayaran) {
            $pembayaranTerkunci = Pembayaran::whereKey($pembayaran->id)
                ->lockForUpdate()
                ->firstOrFail();

            if (
                $pembayaranTerkunci->metode_pembayaran !== 'Transfer Bank' ||
                $pembayaranTerkunci->status !== 'Menunggu Verifikasi'
            ) {
                abort(422, 'Pembayaran ini tidak dapat diverifikasi.');
            }

            $denda = Denda::whereKey($pembayaranTerkunci->denda_id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($denda->status_pembayaran !== 'Menunggu Verifikasi') {
                abort(422, 'Status denda tidak sesuai dengan pembayaran.');
            }

            // Pastikan nominal pembayaran sesuai dengan jumlah denda
            if (
                (float) $pembayaranTerkunci->jumlah_bayar !==
                (float) $denda->jumlah_denda
            ) {
                abort(422, 'Nominal pembayaran tidak sesuai dengan jumlah denda.');
            }

            $pembayaranTerkunci->update([
                'status' => 'Berhasil',
                'diverifikasi_oleh' => Auth::id(),
                'catatan' => 'Pembayaran transfer telah diverifikasi oleh Admin.',
            ]);

            $denda->update([
                'status_pembayaran' => 'Sudah Dibayar',
            ]);
        });

        return redirect()
            ->route('admin.pembayaran.show', $pembayaran->id)
            ->with('success', 'Pembayaran berhasil diverifikasi.');
    }

    /**
     * Menolak pembayaran transfer.
     */
    public function tolak(Request $request, Pembayaran $pembayaran)
    {
        $validated = $request->validate([
            'catatan' => ['required', 'string', 'max:1000'],
        ], [
            'catatan.required' => 'Alasan penolakan wajib diisi.',
        ]);

        DB::transaction(function () use ($pembayaran, $validated) {
            $pembayaranTerkunci = Pembayaran::whereKey($pembayaran->id)
                ->lockForUpdate()
                ->firstOrFail();

            if (
                $pembayaranTerkunci->metode_pembayaran !== 'Transfer Bank' ||
                $pembayaranTerkunci->status !== 'Menunggu Verifikasi'
            ) {
                abort(422, 'Pembayaran ini tidak dapat ditolak.');
            }

            $denda = Denda::whereKey($pembayaranTerkunci->denda_id)
                ->lockForUpdate()
                ->firstOrFail();

            $pembayaranTerkunci->update([
                'status' => 'Ditolak',
                'diverifikasi_oleh' => Auth::id(),
                'catatan' => $validated['catatan'],
            ]);

            $denda->update([
                'status_pembayaran' => 'Ditolak',
            ]);
        });

        return redirect()
            ->route('admin.pembayaran.show', $pembayaran->id)
            ->with('success', 'Pembayaran telah ditolak. Anggota dapat mengajukan pembayaran ulang.');
    }

    /**
     * Mencatat pembayaran tunai yang diterima Admin.
     */
    public function catatTunai(Denda $denda)
    {
        DB::transaction(function () use ($denda) {
            $dendaTerkunci = Denda::whereKey($denda->id)
                ->lockForUpdate()
                ->firstOrFail();

            if (! in_array($dendaTerkunci->status_pembayaran, [
                'Belum Dibayar',
                'Ditolak',
            ])) {
                abort(422, 'Denda ini tidak dapat dicatat sebagai pembayaran tunai.');
            }

            // Pastikan tidak ada pembayaran yang masih diproses
            $pembayaranAktif = Pembayaran::where(
                'denda_id',
                $dendaTerkunci->id
            )->whereIn('status', [
                'Menunggu Verifikasi',
                'Berhasil',
            ])->exists();

            if ($pembayaranAktif) {
                abort(422, 'Masih ada pembayaran yang sedang diproses atau sudah berhasil.');
            }

            Pembayaran::create([
                'denda_id' => $dendaTerkunci->id,
                'rekening_bank_id' => null,
                'dibuat_oleh' => Auth::id(),
                'diverifikasi_oleh' => Auth::id(),
                'metode_pembayaran' => 'Tunai',
                'jumlah_bayar' => $dendaTerkunci->jumlah_denda,
                'bukti_transfer' => null,
                'status' => 'Berhasil',
                'tanggal_pembayaran' => now(),
                'catatan' => 'Pembayaran tunai diterima dan dicatat oleh Admin.',
            ]);

            $dendaTerkunci->update([
                'status_pembayaran' => 'Sudah Dibayar',
            ]);
        });

        return redirect()
            ->route('admin.denda.show', $denda->id)
            ->with('success', 'Pembayaran tunai berhasil dicatat.');
    }
}
