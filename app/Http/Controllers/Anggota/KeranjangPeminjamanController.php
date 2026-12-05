<?php

namespace App\Http\Controllers\Anggota;

use App\Http\Controllers\Controller;
use App\Models\Buku;
use App\Models\KeranjangPeminjaman;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class KeranjangPeminjamanController extends Controller
{
    /**
     * Menampilkan keranjang milik anggota yang sedang login.
     */
    public function index()
    {
        $anggota = Auth::user()->anggota;

        abort_unless($anggota, 403, 'Data anggota tidak ditemukan.');

        $keranjang = KeranjangPeminjaman::with('buku.kategori')
            ->where('anggota_id', $anggota->id)
            ->latest()
            ->get();

        return view('anggota.keranjang.index', compact('keranjang'));
    }

    /**
     * Menambahkan buku ke keranjang.
     */
    public function store(Request $request)
    {
        $request->validate([
            'buku_id' => ['required', 'integer', 'exists:buku,id'],
        ], [
            'buku_id.required' => 'Buku belum dipilih.',
            'buku_id.exists' => 'Buku tidak ditemukan.',
        ]);

        $anggota = Auth::user()->anggota;

        abort_unless($anggota, 403, 'Data anggota tidak ditemukan.');

        $hasil = DB::transaction(function () use ($request, $anggota) {
            $buku = Buku::whereKey($request->buku_id)
                ->lockForUpdate()
                ->first();

            if (!$buku || $buku->status !== 'Aktif') {
                return 'tidak_aktif';
            }

            $stokTersedia = $buku->stok - $buku->stok_direservasi;

            if ($stokTersedia <= 0) {
                return 'stok_habis';
            }

            $sudahAda = KeranjangPeminjaman::where('anggota_id', $anggota->id)
                ->where('buku_id', $buku->id)
                ->exists();

            if ($sudahAda) {
                return 'duplikat';
            }

            KeranjangPeminjaman::create([
                'anggota_id' => $anggota->id,
                'buku_id' => $buku->id,
            ]);

            return 'berhasil';
        });

        if ($hasil === 'tidak_aktif') {
            return back()->with('error', 'Buku sedang tidak aktif dan tidak dapat dipinjam.');
        }

        if ($hasil === 'stok_habis') {
            return back()->with('error', 'Stok buku sedang habis.');
        }

        if ($hasil === 'duplikat') {
            return back()->with('error', 'Buku tersebut sudah ada di keranjang.');
        }

        return back()->with('success', 'Buku berhasil ditambahkan ke keranjang.');
    }

    /**
     * Menghapus buku dari keranjang.
     */
    public function destroy(KeranjangPeminjaman $keranjangPeminjaman)
    {
        $anggota = Auth::user()->anggota;

        abort_unless($anggota, 403, 'Data anggota tidak ditemukan.');

        abort_unless(
            $keranjangPeminjaman->anggota_id === $anggota->id,
            403,
            'Kamu tidak memiliki akses ke keranjang ini.'
        );

        $keranjangPeminjaman->delete();

        return back()->with('success', 'Buku berhasil dihapus dari keranjang.');
    }
}
