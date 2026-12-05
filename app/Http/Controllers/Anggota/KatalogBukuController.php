<?php

namespace App\Http\Controllers\Anggota;

use App\Http\Controllers\Controller;
use App\Models\Buku;
use App\Models\Kategori;
use Illuminate\Http\Request;

class KatalogBukuController extends Controller
{
    /**
     * Menampilkan katalog buku yang aktif.
     */
    public function index(Request $request)
    {
        $query = Buku::with('kategori')
            ->where('status', 'Aktif');

        // Pencarian buku
        if ($request->filled('cari')) {
            $cari = $request->cari;

            $query->where(function ($q) use ($cari) {
                $q->where('judul', 'like', "%{$cari}%")
                    ->orWhere('kode_buku', 'like', "%{$cari}%")
                    ->orWhere('penulis', 'like', "%{$cari}%")
                    ->orWhere('penerbit', 'like', "%{$cari}%");
            });
        }

        // Filter kategori
        if ($request->filled('kategori_id')) {
            $query->where('kategori_id', $request->kategori_id);
        }

        // Filter ketersediaan stok
        if ($request->filled('ketersediaan')) {
            if ($request->ketersediaan === 'tersedia') {
                $query->whereRaw('(stok - stok_direservasi) > 0');
            } elseif ($request->ketersediaan === 'habis') {
                $query->whereRaw('(stok - stok_direservasi) <= 0');
            }
        }

        $buku = $query
            ->orderBy('judul', 'asc')
            ->paginate(12)
            ->withQueryString();

        $kategori = Kategori::orderBy('nama_kategori', 'asc')->get();

        $totalBuku = Buku::where('status', 'Aktif')->count();

        return view('anggota.katalog.index', compact(
            'buku',
            'kategori',
            'totalBuku'
        ));
    }
}
