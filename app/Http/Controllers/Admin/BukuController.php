<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Buku;
use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class BukuController extends Controller
{
    public function index(Request $request)
    {
        $query = Buku::with('kategori');

        if ($request->filled('cari')) {
            $cari = $request->cari;

            $query->where(function ($q) use ($cari) {
                $q->where('judul', 'like', "%{$cari}%")
                  ->orWhere('kode_buku', 'like', "%{$cari}%")
                  ->orWhere('penulis', 'like', "%{$cari}%");
            });
        }

        if ($request->filled('kategori_id')) {
            $query->where('kategori_id', $request->kategori_id);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $buku = $query->latest()->paginate(10)->withQueryString();
        $kategori = Kategori::orderBy('nama_kategori')->get();

        $totalBuku = Buku::count();
        $totalStok = Buku::sum('stok');
        $totalKategori = Kategori::count();
        $bukuTidakAktif = Buku::where('status', 'Tidak Aktif')->count();

        return view('admin.buku.index', compact(
            'buku',
            'kategori',
            'totalBuku',
            'totalStok',
            'totalKategori',
            'bukuTidakAktif'
        ));
    }

    public function create()
    {
        $kategori = Kategori::orderBy('nama_kategori')->get();

        return view('admin.buku.create', compact('kategori'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kategori_id' => ['required', 'exists:kategori,id'],
            'kode_buku' => ['required', 'string', 'max:255', 'unique:buku,kode_buku'],
            'judul' => ['required', 'string', 'max:255'],
            'penulis' => ['required', 'string', 'max:255'],
            'penerbit' => ['required', 'string', 'max:255'],
            'tahun_terbit' => ['required', 'integer', 'min:1000', 'max:' . date('Y')],
            'harga_buku' => ['required', 'numeric', 'min:0'],
            'stok' => ['required', 'integer', 'min:0'],
            'stok_direservasi' => ['nullable', 'integer', 'min:0'],
            'lokasi_rak' => ['required', 'string', 'max:255'],
            'gambar_sampul' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'deskripsi' => ['nullable', 'string'],
            'status' => ['required', Rule::in(['Aktif', 'Tidak Aktif'])],
        ]);

        $validated['stok_direservasi'] = $validated['stok_direservasi'] ?? 0;
        $validated['gambar_sampul'] = 'images/buku/default-book.jpg';

        if ($request->hasFile('gambar_sampul')) {
            $validated['gambar_sampul'] = $request->file('gambar_sampul')
                ->store('images/buku', 'public');
        }

        Buku::create($validated);

        return redirect()->route('admin.buku.index')
            ->with('success', 'Data buku berhasil ditambahkan.');
    }

    public function show(Buku $buku)
    {
        $buku->load('kategori');

        return view('admin.buku.show', compact('buku'));
    }

    public function edit(Buku $buku)
    {
        $kategori = Kategori::orderBy('nama_kategori')->get();

        return view('admin.buku.edit', compact('buku', 'kategori'));
    }

    public function update(Request $request, Buku $buku)
    {
        $validated = $request->validate([
            'kategori_id' => ['required', 'exists:kategori,id'],
            'kode_buku' => [
                'required', 'string', 'max:255',
                Rule::unique('buku', 'kode_buku')->ignore($buku->id),
            ],
            'judul' => ['required', 'string', 'max:255'],
            'penulis' => ['required', 'string', 'max:255'],
            'penerbit' => ['required', 'string', 'max:255'],
            'tahun_terbit' => ['required', 'integer', 'min:1000', 'max:' . date('Y')],
            'harga_buku' => ['required', 'numeric', 'min:0'],
            'stok' => ['required', 'integer', 'min:0'],
            'stok_direservasi' => ['nullable', 'integer', 'min:0'],
            'lokasi_rak' => ['required', 'string', 'max:255'],
            'gambar_sampul' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'deskripsi' => ['nullable', 'string'],
            'status' => ['required', Rule::in(['Aktif', 'Tidak Aktif'])],
        ]);

        $validated['stok_direservasi'] = $validated['stok_direservasi'] ?? 0;

        if ($request->hasFile('gambar_sampul')) {
            if (
                $buku->gambar_sampul &&
                $buku->gambar_sampul !== 'images/buku/default-book.jpg'
            ) {
                Storage::disk('public')->delete($buku->gambar_sampul);
            }

            $validated['gambar_sampul'] = $request->file('gambar_sampul')
                ->store('images/buku', 'public');
        } else {
            unset($validated['gambar_sampul']);
        }

        $buku->update($validated);

        return redirect()->route('admin.buku.index')
            ->with('success', 'Data buku berhasil diperbarui.');
    }

    public function destroy(Buku $buku)
    {
        if ($buku->detailPeminjaman()->exists() || $buku->keranjangPeminjaman()->exists()) {
            return redirect()->route('admin.buku.index')
                ->with('error', 'Buku tidak dapat dihapus karena sudah memiliki riwayat atau data peminjaman.');
        }

        if (
            $buku->gambar_sampul &&
            $buku->gambar_sampul !== 'images/buku/default-book.jpg'
        ) {
            Storage::disk('public')->delete($buku->gambar_sampul);
        }

        $buku->delete();

        return redirect()->route('admin.buku.index')
            ->with('success', 'Data buku berhasil dihapus.');
    }
}