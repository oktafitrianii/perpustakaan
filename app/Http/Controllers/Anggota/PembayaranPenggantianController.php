<?php

namespace App\Http\Controllers\Anggota;

use App\Http\Controllers\Controller;
use App\Models\PembayaranPenggantian;
use App\Models\PenggantianBuku;
use App\Models\RekeningBank;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class PembayaranPenggantianController extends Controller
{
    /**
     * Memastikan penggantian buku milik anggota yang login.
     */
    private function periksaKepemilikan(PenggantianBuku $penggantian)
    {
        $penggantian->load(
            'pengembalian.detailPeminjaman.peminjaman',
            'pengembalian.detailPeminjaman.buku',
            'pembayaranPenggantian.rekeningBank'
        );

        $anggota = Auth::user()->anggota;

        abort_unless($anggota, 403, 'Data anggota tidak ditemukan.');

        $peminjaman = $penggantian->pengembalian
            ?->detailPeminjaman
            ?->peminjaman;

        abort_unless(
            $peminjaman &&
            (int) $peminjaman->anggota_id === (int) $anggota->id,
            403,
            'Kamu tidak memiliki akses ke pembayaran ini.'
        );

        return $penggantian;
    }

    /**
     * Menampilkan halaman pembayaran penggantian buku.
     */
    public function create(PenggantianBuku $penggantian)
    {
        $penggantian = $this->periksaKepemilikan($penggantian);

        abort_unless(
            $penggantian->metode_penggantian === 'Pembayaran',
            403,
            'Metode penggantian ini bukan pembayaran.'
        );

        abort_if(
            $penggantian->status === 'Selesai',
            403,
            'Penggantian buku ini sudah diselesaikan.'
        );

        $pembayaranAktif = $penggantian->pembayaranPenggantian()
            ->whereIn('status', ['Menunggu Verifikasi', 'Berhasil'])
            ->exists();

        if ($pembayaranAktif) {
    return redirect()
        ->route('anggota.riwayat.index')
        ->with('error', 'Pembayaran sedang menunggu verifikasi atau sudah berhasil.');
}

        $rekeningBank = RekeningBank::where('is_active', true)
            ->orderBy('nama_bank')
            ->get();

        return view('anggota.penggantian-buku.bayar', compact(
            'penggantian',
            'rekeningBank'
        ));
    }

    /**
     * Menyimpan pembayaran transfer penggantian buku.
     */
    public function store(Request $request, PenggantianBuku $penggantian)
    {
        $penggantian = $this->periksaKepemilikan($penggantian);

        abort_unless(
            $penggantian->metode_penggantian === 'Pembayaran',
            403,
            'Metode penggantian ini bukan pembayaran.'
        );

        abort_if(
            $penggantian->status === 'Selesai',
            403,
            'Penggantian buku ini sudah diselesaikan.'
        );

        $data = $request->validate([
            'rekening_bank_id' => [
                'required',
                'exists:rekening_bank,id',
            ],
            'bukti_transfer' => [
                'required',
                'file',
                'mimes:jpg,jpeg,png,pdf',
                'max:2048',
            ],
        ], [
            'rekening_bank_id.required' => 'Silakan pilih rekening tujuan transfer.',
            'rekening_bank_id.exists' => 'Rekening bank tidak valid.',
            'bukti_transfer.required' => 'Bukti transfer wajib diunggah.',
            'bukti_transfer.mimes' => 'Bukti transfer harus berupa JPG, JPEG, PNG, atau PDF.',
            'bukti_transfer.max' => 'Ukuran bukti transfer maksimal 2 MB.',
        ]);

        $rekeningBank = RekeningBank::where('id', $data['rekening_bank_id'])
            ->where('is_active', true)
            ->first();

        if (!$rekeningBank) {
            return back()
                ->withInput()
                ->with('error', 'Rekening bank tidak tersedia atau sudah tidak aktif.');
        }

        $pembayaranAktif = $penggantian->pembayaranPenggantian()
            ->whereIn('status', ['Menunggu Verifikasi', 'Berhasil'])
            ->exists();

        if ($pembayaranAktif) {
            return back()->with(
                'error',
                'Pembayaran sedang menunggu verifikasi atau sudah berhasil.'
            );
        }

        $pathBukti = $request->file('bukti_transfer')
            ->store('bukti-transfer-penggantian', 'public');

        try {
            DB::transaction(function () use (
                $penggantian,
                $rekeningBank,
                $pathBukti
            ) {
                $dataPenggantian = PenggantianBuku::whereKey($penggantian->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                $pembayaranAktif = $dataPenggantian->pembayaranPenggantian()
                    ->whereIn('status', ['Menunggu Verifikasi', 'Berhasil'])
                    ->exists();

                if ($pembayaranAktif) {
                    throw new \RuntimeException(
                        'Pembayaran sedang menunggu verifikasi atau sudah berhasil.'
                    );
                }

                if ($dataPenggantian->status === 'Selesai') {
                    throw new \RuntimeException(
                        'Penggantian buku ini sudah diselesaikan.'
                    );
                }

                PembayaranPenggantian::create([
                    'penggantian_buku_id' => $dataPenggantian->id,
                    'rekening_bank_id' => $rekeningBank->id,
                    'dibuat_oleh' => Auth::id(),
                    'metode_pembayaran' => 'Transfer Bank',
                    'jumlah_bayar' => $dataPenggantian->harga_penggantian,
                    'bukti_transfer' => $pathBukti,
                    'status' => 'Menunggu Verifikasi',
                    'tanggal_pembayaran' => now(),
                ]);
            });
        } catch (\Throwable $e) {
            Storage::disk('public')->delete($pathBukti);

            if ($e instanceof \RuntimeException) {
                return back()->with('error', $e->getMessage());
            }

            throw $e;
        }

        return redirect()
            ->route('anggota.riwayat.index')
            ->with(
                'success',
                'Bukti pembayaran penggantian buku berhasil dikirim. Silakan menunggu verifikasi Admin.'
            );
    }
}
