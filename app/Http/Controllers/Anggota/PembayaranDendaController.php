<?php

namespace App\Http\Controllers\Anggota;

use App\Http\Controllers\Controller;
use App\Models\Denda;
use App\Models\Pembayaran;
use App\Models\RekeningBank;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Throwable;

class PembayaranDendaController extends Controller
{
    public function store(Request $request, Denda $denda)
    {
        // Memastikan akun memiliki data anggota
        $anggotaId = Auth::user()->anggota?->id;

        abort_unless($anggotaId, 403, 'Data anggota tidak ditemukan.');

        // Memastikan denda benar-benar milik anggota yang login
        $milikAnggota = Denda::whereKey($denda->id)
            ->whereHas(
                'pengembalian.detailPeminjaman.peminjaman',
                fn ($query) => $query->where('anggota_id', $anggotaId)
            )
            ->exists();

        abort_unless($milikAnggota, 404);

        // Validasi rekening dan bukti transfer
        $validated = $request->validate([
            'rekening_bank_id' => [
                'required',
                Rule::exists('rekening_bank', 'id')
                    ->where('is_active', true),
            ],
            'bukti_transfer' => [
                'required',
                'file',
                'mimes:jpg,jpeg,png,pdf',
                'max:2048',
            ],
        ], [
            'rekening_bank_id.required' => 'Silakan pilih rekening tujuan.',
            'rekening_bank_id.exists' => 'Rekening bank tidak tersedia atau tidak aktif.',
            'bukti_transfer.required' => 'Bukti transfer wajib diunggah.',
            'bukti_transfer.mimes' => 'Bukti transfer harus berupa JPG, JPEG, PNG, atau PDF.',
            'bukti_transfer.max' => 'Ukuran bukti transfer maksimal 2 MB.',
        ]);

        // Simpan bukti transfer
        $path = $request->file('bukti_transfer')
            ->store('bukti-transfer-denda', 'public');

        try {
            DB::transaction(function () use ($denda, $validated, $path) {

                // Mengunci data denda agar tidak dibayar bersamaan
                $dendaTerkunci = Denda::whereKey($denda->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                // Pastikan belum ada pembayaran yang menunggu atau berhasil
                $pembayaranAktif = Pembayaran::where('denda_id', $dendaTerkunci->id)
                    ->whereIn('status', [
                        'Menunggu Verifikasi',
                        'Berhasil',
                    ])
                    ->exists();

                if ($pembayaranAktif) {
                    abort(422, 'Pembayaran sedang diproses atau sudah berhasil.');
                }

                // Hanya denda yang belum dibayar atau pernah ditolak
                // yang boleh diajukan kembali
                if (! in_array($dendaTerkunci->status_pembayaran, [
                    'Belum Dibayar',
                    'Ditolak',
                ])) {
                    abort(422, 'Denda ini tidak dapat dibayar saat ini.');
                }

                // Membuat catatan pembayaran transfer
                Pembayaran::create([
                    'denda_id' => $dendaTerkunci->id,
                    'rekening_bank_id' => $validated['rekening_bank_id'],
                    'dibuat_oleh' => Auth::id(),
                    'diverifikasi_oleh' => null,
                    'metode_pembayaran' => 'Transfer Bank',
                    'jumlah_bayar' => $dendaTerkunci->jumlah_denda,
                    'bukti_transfer' => $path,
                    'status' => 'Menunggu Verifikasi',
                    'tanggal_pembayaran' => now(),
                    'catatan' => null,
                ]);

                // Mengubah status denda
                $dendaTerkunci->update([
                    'status_pembayaran' => 'Menunggu Verifikasi',
                ]);
            });
        } catch (Throwable $e) {
            // Hapus bukti jika penyimpanan pembayaran gagal
            Storage::disk('public')->delete($path);

            throw $e;
        }

        return redirect()
            ->route('anggota.denda.show', $denda->id)
            ->with('success', 'Bukti pembayaran berhasil dikirim. Silakan tunggu verifikasi Admin.');
    }
}
