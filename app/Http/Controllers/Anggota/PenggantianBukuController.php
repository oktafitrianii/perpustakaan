<?php

namespace App\Http\Controllers\Anggota;

use App\Http\Controllers\Controller;
use App\Models\PenggantianBuku;
use App\Models\Pengembalian;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PenggantianBukuController extends Controller
{
    /**
     * Menampilkan daftar penggantian buku milik anggota.
     */
    public function index()
    {
        $anggota = Auth::user()->anggota;

        abort_unless($anggota, 403, 'Data anggota tidak ditemukan.');

        $daftarPenggantian = PenggantianBuku::with([
            'pengembalian.detailPeminjaman.peminjaman',
            'pengembalian.detailPeminjaman.buku',
            'pembayaranPenggantian',
            'adminKonfirmasi',
        ])
            ->whereHas(
                'pengembalian.detailPeminjaman.peminjaman',
                function ($query) use ($anggota) {
                    $query->where('anggota_id', $anggota->id);
                }
            )
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view(
            'anggota.penggantian-buku.index',
            compact('daftarPenggantian')
        );
    }

    /**
     * Mengajukan pilihan penggantian buku.
     */
    public function store(Request $request, Pengembalian $pengembalian)
    {
        $anggota = Auth::user()->anggota;

        abort_unless($anggota, 403, 'Data anggota tidak ditemukan.');

        $data = $request->validate([
            'metode_penggantian' => [
                'required',
                'in:Buku Pengganti,Pembayaran',
            ],
        ]);

        $hasil = DB::transaction(function () use (
            $pengembalian,
            $anggota,
            $data
        ) {
            $pengembalian = Pengembalian::with(
                'detailPeminjaman.peminjaman',
                'detailPeminjaman.buku'
            )
                ->whereKey($pengembalian->id)
                ->lockForUpdate()
                ->firstOrFail();

            $detail = $pengembalian->detailPeminjaman;
            $peminjaman = $detail?->peminjaman;
            $buku = $detail?->buku;

            // Pastikan pengembalian milik anggota yang sedang login.
            if (
                !$peminjaman ||
                (int) $peminjaman->anggota_id !== (int) $anggota->id
            ) {
                abort(403, 'Kamu tidak memiliki akses ke data ini.');
            }

            // Penggantian hanya berlaku untuk buku rusak atau hilang.
            if (!in_array($pengembalian->kondisi_buku, ['Rusak', 'Hilang'])) {
                return 'kondisi';
            }

            // Cegah anggota memilih metode lebih dari satu kali.
            if ($pengembalian->penggantianBuku()->exists()) {
                return 'sudah';
            }

            if (!$buku) {
                return 'buku';
            }

            PenggantianBuku::create([
                'pengembalian_id' => $pengembalian->id,
                'metode_penggantian' => $data['metode_penggantian'],
                'harga_penggantian' => $buku->harga_buku,
                'status' => 'Menunggu',
            ]);

            return 'berhasil';
        });

        if ($hasil === 'kondisi') {
            return back()->with(
                'error',
                'Penggantian hanya berlaku untuk buku dengan kondisi rusak atau hilang.'
            );
        }

        if ($hasil === 'sudah') {
            return back()->with(
                'error',
                'Pilihan penggantian untuk buku ini sudah pernah dikirim.'
            );
        }

        if ($hasil === 'buku') {
            return back()->with(
                'error',
                'Data buku tidak ditemukan.'
            );
        }

        return back()->with(
            'success',
            'Pilihan penggantian buku berhasil dikirim. Menunggu tindak lanjut Admin.'
        );
    }
}
