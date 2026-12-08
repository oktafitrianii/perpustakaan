<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Aktivitas;
use Illuminate\Http\Request;

class AktivitasController extends Controller
{
    public function index(Request $request)
    {
        $query = Aktivitas::with('user');

        if ($request->filled('cari')) {
            $cari = $request->cari;

            $query->where(function ($q) use ($cari) {
                $q->where('aktivitas', 'like', "%{$cari}%")
                    ->orWhere('jenis_aktivitas', 'like', "%{$cari}%")
                    ->orWhereHas('user', function ($user) use ($cari) {
                        $user->where('name', 'like', "%{$cari}%");
                    });
            });
        }

        if ($request->filled('jenis_aktivitas')) {
            $query->where('jenis_aktivitas', $request->jenis_aktivitas);
        }

        if ($request->filled('tanggal')) {
            $query->whereDate('waktu', $request->tanggal);
        }

        $daftarAktivitas = $query
            ->orderByDesc('waktu')
            ->paginate(15)
            ->withQueryString();

        $totalAktivitas = Aktivitas::count();

        $aktivitasHariIni = Aktivitas::whereDate('waktu', today())->count();

        $aktivitasBulanIni = Aktivitas::whereMonth('waktu', now()->month)
            ->whereYear('waktu', now()->year)
            ->count();

        $jenisAktivitas = Aktivitas::whereNotNull('jenis_aktivitas')
            ->distinct()
            ->orderBy('jenis_aktivitas')
            ->pluck('jenis_aktivitas');

        return view('admin.aktivitas.index', compact(
            'daftarAktivitas',
            'totalAktivitas',
            'aktivitasHariIni',
            'aktivitasBulanIni',
            'jenisAktivitas'
        ));
    }
}