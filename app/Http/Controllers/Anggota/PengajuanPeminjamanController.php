<?php

namespace App\Http\Controllers\Anggota;

use App\Http\Controllers\Controller;
use App\Models\Buku;
use App\Models\DetailPeminjaman;
use App\Models\KeranjangPeminjaman;
use App\Models\Peminjaman;
use App\Models\User;
use App\Notifications\NotifikasiSistem;
use App\Support\AktivitasLogger;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PengajuanPeminjamanController extends Controller
{
    /**
     * Memproses pengajuan peminjaman dari keranjang anggota.
     */
    public function store()
    {
        $anggota = Auth::user()->anggota;

        abort_unless($anggota, 403, 'Data anggota tidak ditemukan.');

        $hasil = DB::transaction(function () use ($anggota) {

            $keranjang = KeranjangPeminjaman::where('anggota_id', $anggota->id)
                ->orderBy('id')
                ->lockForUpdate()
                ->get();

            if ($keranjang->isEmpty()) {
                return [
                    'status' => 'keranjang_kosong',
                ];
            }

            $daftarBuku = [];

            foreach ($keranjang as $item) {
                $buku = Buku::whereKey($item->buku_id)
                    ->lockForUpdate()
                    ->first();

                if (!$buku || $buku->status !== 'Aktif') {
                    return [
                        'status' => 'buku_tidak_aktif',
                        'judul' => $buku->judul ?? 'Buku tidak ditemukan',
                    ];
                }

                $stokTersedia = $buku->stok - $buku->stok_direservasi;

                if ($stokTersedia <= 0) {
                    return [
                        'status' => 'stok_habis',
                        'judul' => $buku->judul,
                    ];
                }

                $daftarBuku[] = $buku;
            }

            $nomorPeminjaman = 'PJM-' . now()->format('YmdHis')
                . '-' . Str::upper(Str::random(6));

            $peminjaman = Peminjaman::create([
                'anggota_id' => $anggota->id,
                'nomor_peminjaman' => $nomorPeminjaman,
                'tanggal_pengajuan' => now()->toDateString(),
                'status' => 'Menunggu Persetujuan',
            ]);

            foreach ($daftarBuku as $buku) {
                DetailPeminjaman::create([
                    'peminjaman_id' => $peminjaman->id,
                    'buku_id' => $buku->id,
                ]);

                $buku->increment('stok_direservasi');
            }

            KeranjangPeminjaman::where('anggota_id', $anggota->id)
                ->delete();

            return [
                'status' => 'berhasil',
                'nomor' => $nomorPeminjaman,
            ];
        });

        if ($hasil['status'] === 'keranjang_kosong') {
            return back()->with('error', 'Keranjang kamu masih kosong.');
        }

        if ($hasil['status'] === 'buku_tidak_aktif') {
            return back()->with(
                'error',
                'Buku "' . $hasil['judul'] . '" sudah tidak aktif. Silakan hapus dari keranjang.'
            );
        }

        if ($hasil['status'] === 'stok_habis') {
            return back()->with(
                'error',
                'Stok buku "' . $hasil['judul'] . '" sudah habis. Silakan hapus buku tersebut dari keranjang.'
            );
        }

        // KIRIM NOTIFIKASI KEPADA SEMUA ADMIN
        $namaAnggota = Auth::user()->name;

        $daftarAdmin = User::where('role', 'admin')->get();

        foreach ($daftarAdmin as $admin) {
            $admin->notify(new NotifikasiSistem(
                'Pengajuan Peminjaman Baru',
                'Anggota ' . $namaAnggota .
                ' mengajukan peminjaman dengan nomor ' .
                $hasil['nomor'] .
                '. Silakan periksa dan berikan persetujuan.',
                route('admin.peminjaman.index'),
                'peminjaman'
            ));
        }

        // CATAT AKTIVITAS PENGAJUAN PEMINJAMAN
        AktivitasLogger::catat(
            'Anggota ' . $namaAnggota .
            ' mengajukan peminjaman dengan nomor ' .
            $hasil['nomor'],
            'Peminjaman'
        );

        return redirect()
            ->route('anggota.keranjang.index')
            ->with(
                'success',
                'Pengajuan peminjaman berhasil dikirim. Nomor peminjaman: ' .
                $hasil['nomor'] .
                '. Menunggu persetujuan Admin.'
            );
    }
}
