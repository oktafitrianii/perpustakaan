<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Buku;
use App\Models\DetailPeminjaman;
use App\Models\Denda;
use App\Models\Pengembalian;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class PengembalianController extends Controller
{
    public function index(Request $request)
    {
        $query = DetailPeminjaman::with([
            'peminjaman.anggota.user',
            'buku',
            'pengembalian.denda',
        ])->whereHas('peminjaman', function ($q) {
            $q->whereIn('status', ['Sedang Dipinjam', 'Selesai']);
        });

        if ($request->filled('cari')) {
            $cari = $request->cari;

            $query->where(function ($q) use ($cari) {
                $q->whereHas('peminjaman', function ($sub) use ($cari) {
                    $sub->where('nomor_peminjaman', 'like', "%{$cari}%")
                        ->orWhereHas('anggota.user', function ($user) use ($cari) {
                            $user->where('name', 'like', "%{$cari}%");
                        });
                })
                ->orWhereHas('buku', function ($buku) use ($cari) {
                    $buku->where('judul', 'like', "%{$cari}%")
                        ->orWhere('kode_buku', 'like', "%{$cari}%");
                });
            });
        }

        if ($request->status_pengembalian === 'belum') {
            $query->whereDoesntHave('pengembalian');
        } elseif ($request->status_pengembalian === 'sudah') {
            $query->whereHas('pengembalian');
        }

        $daftarPengembalian = $query
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        $totalSedangDipinjam = DetailPeminjaman::whereHas(
            'peminjaman',
            fn ($q) => $q->where('status', 'Sedang Dipinjam')
        )->whereDoesntHave('pengembalian')->count();

        $totalSudahDikembalikan = DetailPeminjaman::whereHas(
            'pengembalian'
        )->count();

        return view('admin.pengembalian.index', compact(
            'daftarPengembalian',
            'totalSedangDipinjam',
            'totalSudahDikembalikan'
        ));
    }

    public function show(DetailPeminjaman $detailPeminjaman)
    {
        $detailPeminjaman->load([
            'peminjaman.anggota.user',
            'peminjaman.adminPenyetuju',
            'buku.kategori',
            'pengembalian.denda',
            'pengembalian.adminPemroses',
            'pengembalian.penggantianBuku',
        ]);

        abort_unless(
            in_array($detailPeminjaman->peminjaman->status, ['Sedang Dipinjam', 'Selesai']),
            404,
            'Data peminjaman tidak ditemukan.'
        );

        $pengembalian = $detailPeminjaman->pengembalian;

        $jatuhTempo = $detailPeminjaman->peminjaman->tanggal_jatuh_tempo;

        $hariTerlambat = $pengembalian
            ? (int) $pengembalian->terlambat_hari
            : 0;

        if (!$pengembalian && $jatuhTempo) {
            $tanggalJatuhTempo = Carbon::parse($jatuhTempo)->startOfDay();
            $tanggalHariIni = now()->startOfDay();

            if ($tanggalHariIni->gt($tanggalJatuhTempo)) {
                $hariTerlambat = (int) $tanggalJatuhTempo->diffInDays($tanggalHariIni);
            }
        }

        $perkiraanDenda = $hariTerlambat * 5000;

        return view('admin.pengembalian.show', compact(
            'detailPeminjaman',
            'pengembalian',
            'hariTerlambat',
            'perkiraanDenda'
        ));
    }

    public function store(Request $request, DetailPeminjaman $detailPeminjaman)
    {
        $validated = $request->validate([
            'kondisi_buku' => ['required', 'in:Baik,Rusak,Hilang'],
            'catatan' => ['nullable', 'string', 'max:1000'],
        ], [
            'kondisi_buku.required' => 'Kondisi buku wajib dipilih.',
            'kondisi_buku.in' => 'Pilihan kondisi buku tidak valid.',
            'catatan.max' => 'Catatan maksimal 1000 karakter.',
        ]);

        $hasil = DB::transaction(function () use ($detailPeminjaman, $validated) {
            $detail = DetailPeminjaman::whereKey($detailPeminjaman->id)
                ->lockForUpdate()
                ->firstOrFail();

            $peminjaman = $detail->peminjaman()
                ->lockForUpdate()
                ->firstOrFail();

            if ($peminjaman->status !== 'Sedang Dipinjam') {
                return 'status_tidak_valid';
            }

            if (Pengembalian::where('detail_peminjaman_id', $detail->id)->exists()) {
                return 'sudah_dikembalikan';
            }

            $tanggalPengembalian = now();
            $hariTerlambat = 0;

            if ($peminjaman->tanggal_jatuh_tempo) {
                $jatuhTempo = Carbon::parse(
                    $peminjaman->tanggal_jatuh_tempo
                )->startOfDay();

                $tanggalKembali = $tanggalPengembalian->copy()->startOfDay();

                if ($tanggalKembali->gt($jatuhTempo)) {
                    $hariTerlambat = (int) $jatuhTempo->diffInDays($tanggalKembali);
                }
            }

            $pengembalian = Pengembalian::create([
                'detail_peminjaman_id' => $detail->id,
                'diproses_oleh' => Auth::id(),
                'tanggal_pengembalian' => $tanggalPengembalian,
                'terlambat_hari' => $hariTerlambat,
                'kondisi_buku' => $validated['kondisi_buku'],
                'catatan' => $validated['catatan'] ?? null,
            ]);

            if ($hariTerlambat > 0) {
                Denda::create([
                    'pengembalian_id' => $pengembalian->id,
                    'jumlah_hari' => $hariTerlambat,
                    'tarif_per_hari' => 5000,
                    'jumlah_denda' => $hariTerlambat * 5000,
                    'status_pembayaran' => 'Belum Dibayar',
                ]);
            }

            if ($validated['kondisi_buku'] === 'Baik') {
                Buku::whereKey($detail->buku_id)->increment('stok');
            }

            $seluruhnyaDikembalikan = DetailPeminjaman::where(
                'peminjaman_id',
                $peminjaman->id
            )->whereDoesntHave('pengembalian')->doesntExist();

            if ($seluruhnyaDikembalikan) {
                $peminjaman->update([
                    'status' => 'Selesai',
                ]);
            }

            return 'berhasil';
        });

        if ($hasil === 'status_tidak_valid') {
            return back()->with('error', 'Peminjaman ini tidak sedang berlangsung.');
        }

        if ($hasil === 'sudah_dikembalikan') {
            return back()->with('error', 'Buku ini sudah tercatat dikembalikan.');
        }

        return redirect()
            ->route('admin.pengembalian.index')
            ->with('success', 'Pengembalian buku berhasil diproses.');
    }
}