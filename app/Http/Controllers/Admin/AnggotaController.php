<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Anggota;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class AnggotaController extends Controller
{
    /**
     * Menampilkan daftar anggota.
     */
    public function index(Request $request)
    {
        $query = Anggota::with('user');

        // Pencarian anggota
        if ($request->filled('cari')) {
            $cari = $request->cari;

            $query->where(function ($q) use ($cari) {
                $q->where('nama_lengkap', 'like', "%{$cari}%")
                    ->orWhere('nim', 'like', "%{$cari}%")
                    ->orWhere('nomor_anggota', 'like', "%{$cari}%")
                    ->orWhereHas('user', function ($user) use ($cari) {
                        $user->where('email', 'like', "%{$cari}%");
                    });
            });
        }

        // Filter status akun
        if ($request->filled('status')) {
            $query->whereHas('user', function ($q) use ($request) {
                $q->where('is_active', $request->status);
            });
        }

        $anggota = $query
            ->orderBy('nama_lengkap', 'asc')
            ->paginate(10)
            ->withQueryString();

        $totalAnggota = Anggota::count();

        $anggotaAktif = Anggota::whereHas('user', function ($q) {
            $q->where('is_active', true);
        })->count();

        $anggotaNonaktif = $totalAnggota - $anggotaAktif;

        return view('admin.anggota.index', compact(
            'anggota',
            'totalAnggota',
            'anggotaAktif',
            'anggotaNonaktif'
        ));
    }

    /**
     * Menampilkan form tambah anggota.
     */
    public function create()
    {
        return view('admin.anggota.create');
    }

    /**
     * Menyimpan akun pengguna dan data anggota.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nomor_anggota' => [
                'required',
                'string',
                'max:255',
                'unique:anggota,nomor_anggota',
            ],
            'nim' => [
                'required',
                'string',
                'max:255',
                'unique:anggota,nim',
            ],
            'nama_lengkap' => [
                'required',
                'string',
                'max:255',
            ],
            'jenis_kelamin' => [
                'required',
                Rule::in(['Laki-laki', 'Perempuan']),
            ],
            'alamat' => [
                'required',
                'string',
            ],
            'no_telepon' => [
                'required',
                'string',
                'max:20',
            ],
            'email' => [
                'required',
                'email',
                'max:255',
                'unique:users,email',
            ],
            'password' => [
                'required',
                'string',
                'min:8',
            ],
        ], [
            'nomor_anggota.required' => 'Nomor anggota wajib diisi.',
            'nomor_anggota.unique' => 'Nomor anggota sudah digunakan.',
            'nim.required' => 'NIM wajib diisi.',
            'nim.unique' => 'NIM sudah terdaftar.',
            'nama_lengkap.required' => 'Nama lengkap wajib diisi.',
            'jenis_kelamin.required' => 'Jenis kelamin wajib dipilih.',
            'alamat.required' => 'Alamat wajib diisi.',
            'no_telepon.required' => 'Nomor telepon wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah digunakan.',
            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password minimal 8 karakter.',
        ]);

        DB::transaction(function () use ($validated) {
            $user = User::create([
                'name' => $validated['nama_lengkap'],
                'email' => $validated['email'],
                'password' => $validated['password'],
                'role' => 'anggota',
                'is_active' => true,
            ]);

            Anggota::create([
                'user_id' => $user->id,
                'nomor_anggota' => $validated['nomor_anggota'],
                'nim' => $validated['nim'],
                'nama_lengkap' => $validated['nama_lengkap'],
                'jenis_kelamin' => $validated['jenis_kelamin'],
                'alamat' => $validated['alamat'],
                'no_telepon' => $validated['no_telepon'],
            ]);
        });

        return redirect()
            ->route('admin.anggota.index')
            ->with('success', 'Data anggota berhasil ditambahkan.');
    }

    /**
     * Menampilkan detail anggota.
     */
    public function show(Anggota $anggota)
    {
        $anggota->load('user')->loadCount([
            'peminjaman',
            'keranjangPeminjaman',
        ]);

        return view('admin.anggota.show', compact('anggota'));
    }

    /**
     * Menampilkan form edit anggota.
     */
    public function edit(Anggota $anggota)
    {
        $anggota->load('user');

        return view('admin.anggota.edit', compact('anggota'));
    }

    /**
     * Memperbarui data anggota dan akun pengguna.
     */
    public function update(Request $request, Anggota $anggota)
    {
        $validated = $request->validate([
            'nomor_anggota' => [
                'required',
                'string',
                'max:255',
                Rule::unique('anggota', 'nomor_anggota')
                    ->ignore($anggota->id),
            ],
            'nim' => [
                'required',
                'string',
                'max:255',
                Rule::unique('anggota', 'nim')
                    ->ignore($anggota->id),
            ],
            'nama_lengkap' => [
                'required',
                'string',
                'max:255',
            ],
            'jenis_kelamin' => [
                'required',
                Rule::in(['Laki-laki', 'Perempuan']),
            ],
            'alamat' => [
                'required',
                'string',
            ],
            'no_telepon' => [
                'required',
                'string',
                'max:20',
            ],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')
                    ->ignore($anggota->user_id),
            ],
            'password' => [
                'nullable',
                'string',
                'min:8',
            ],
            'is_active' => [
                'required',
                'boolean',
            ],
        ]);

        DB::transaction(function () use ($validated, $anggota) {
            $anggota->update([
                'nomor_anggota' => $validated['nomor_anggota'],
                'nim' => $validated['nim'],
                'nama_lengkap' => $validated['nama_lengkap'],
                'jenis_kelamin' => $validated['jenis_kelamin'],
                'alamat' => $validated['alamat'],
                'no_telepon' => $validated['no_telepon'],
            ]);

            $dataUser = [
                'name' => $validated['nama_lengkap'],
                'email' => $validated['email'],
                'is_active' => $validated['is_active'],
            ];

            if (!empty($validated['password'])) {
                $dataUser['password'] = $validated['password'];
            }

            $anggota->user->update($dataUser);
        });

        return redirect()
            ->route('admin.anggota.index')
            ->with('success', 'Data anggota berhasil diperbarui.');
    }

    /**
     * Menghapus data anggota beserta akun pengguna.
     */
    public function destroy(Anggota $anggota)
    {
        // Lindungi anggota yang sudah memiliki transaksi
        if (
            $anggota->peminjaman()->exists() ||
            $anggota->keranjangPeminjaman()->exists()
        ) {
            return redirect()
                ->route('admin.anggota.index')
                ->with(
                    'error',
                    'Anggota tidak dapat dihapus karena masih memiliki riwayat peminjaman atau keranjang.'
                );
        }

        DB::transaction(function () use ($anggota) {
            // Penghapusan user otomatis menghapus data anggota
            // karena foreign key menggunakan cascadeOnDelete.
            $anggota->user()->delete();
        });

        return redirect()
            ->route('admin.anggota.index')
            ->with('success', 'Data anggota berhasil dihapus.');
    }
}
