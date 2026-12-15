
<?php
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\BukuController;
use App\Http\Controllers\Admin\KategoriController;
use App\Http\Controllers\Admin\AnggotaController;
use App\Http\Controllers\Anggota\KeranjangPeminjamanController;
use App\Http\Controllers\Anggota\KatalogBukuController;
use App\Http\Controllers\Anggota\PengajuanPeminjamanController;
use App\Http\Controllers\Admin\PeminjamanController;
use App\Http\Controllers\Admin\PengembalianController;
use App\Http\Controllers\Admin\DendaController;
use App\Http\Controllers\Anggota\DendaController as AnggotaDendaController;
use App\Http\Controllers\Admin\PembayaranController;
use App\Http\Controllers\Anggota\PembayaranDendaController;
use App\Http\Controllers\Anggota\RiwayatPeminjamanController;
use App\Http\Controllers\Anggota\PenggantianBukuController;
use App\Http\Controllers\Anggota\PembayaranPenggantianController;
use App\Http\Controllers\Admin\PenggantianBukuController as AdminPenggantianBukuController;
use App\Http\Controllers\Anggota\PeminjamanSayaController;
use App\Http\Controllers\Admin\LaporanController;
use App\Http\Controllers\Pimpinan\DashboardController as PimpinanDashboardController;
use App\Http\Controllers\Pimpinan\LaporanController as PimpinanLaporanController;
use App\Http\Controllers\NotifikasiController;
use App\Http\Controllers\Pimpinan\StatistikController;
use App\Http\Controllers\LaporanVerifikasiController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('index');
});

Route::middleware('auth')->get('/dashboard', function () {
    $user = request()->user();

    if ($user->role === 'admin') {
        return redirect()->route('admin.dashboard');
    }

    if ($user->role === 'anggota') {
        return redirect()->route('anggota.dashboard');
    }

    if ($user->role === 'pimpinan') {
        return redirect()->route('pimpinan.dashboard');
    }

    abort(403, 'Role akun tidak dikenali.');
})->name('dashboard');

// VERIFIKASI KEASLIAN LAPORAN MELALUI QR CODE
Route::get('/verifikasi-laporan/{token}', [
    LaporanVerifikasiController::class,
    'verifikasi'
])->name('laporan.verifikasi');

Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])
            ->name('dashboard');

        Route::resource('buku', BukuController::class);

        Route::resource('kategori', KategoriController::class);

        Route::resource('anggota', AnggotaController::class)
            ->parameters(['anggota' => 'anggota']);

        /// Peminjaman
Route::get('/peminjaman', [PeminjamanController::class, 'index'])
    ->name('peminjaman.index');

Route::get('/peminjaman/{peminjaman}', [PeminjamanController::class, 'show'])
    ->name('peminjaman.show');

Route::patch('/peminjaman/{peminjaman}/setujui', [PeminjamanController::class, 'setujui'])
    ->name('peminjaman.setujui');

Route::patch('/peminjaman/{peminjaman}/tolak', [PeminjamanController::class, 'tolak'])
    ->name('peminjaman.tolak');

Route::patch('/peminjaman/{peminjaman}/ambil', [PeminjamanController::class, 'ambil'])
    ->name('peminjaman.ambil');

// Pengembalian
Route::get('/pengembalian', [PengembalianController::class, 'index'])
    ->name('pengembalian.index');

Route::get('/pengembalian/{detailPeminjaman}', [PengembalianController::class, 'show'])
    ->name('pengembalian.show');

Route::post('/pengembalian/{detailPeminjaman}', [PengembalianController::class, 'store'])
    ->name('pengembalian.store');

// Denda
Route::get('/denda', [DendaController::class, 'index'])
    ->name('denda.index');

Route::get('/denda/{denda}', [DendaController::class, 'show'])
    ->name('denda.show');
 
// Pembayaran Denda
Route::get('/pembayaran', [PembayaranController::class, 'index'])
    ->name('pembayaran.index');

Route::get('/pembayaran/{pembayaran}', [PembayaranController::class, 'show'])
    ->name('pembayaran.show');

Route::patch('/pembayaran/{pembayaran}/verifikasi', [PembayaranController::class, 'verifikasi'])
    ->name('pembayaran.verifikasi');

Route::patch('/pembayaran/{pembayaran}/tolak', [PembayaranController::class, 'tolak'])
    ->name('pembayaran.tolak');

Route::post('/pembayaran/tunai/{denda}', [PembayaranController::class, 'catatTunai'])
    ->name('pembayaran.tunai');
    
// Penggantian Buku
Route::get('/penggantian-buku', [AdminPenggantianBukuController::class, 'index'])
    ->name('penggantian.index');

Route::get('/penggantian-buku/{penggantian}', [AdminPenggantianBukuController::class, 'show'])
    ->name('penggantian.show');

Route::patch('/penggantian-buku/{penggantian}/terima-buku', [AdminPenggantianBukuController::class, 'terimaBuku'])
    ->name('penggantian.terima-buku');

Route::patch('/pembayaran-penggantian/{pembayaran}/verifikasi', [AdminPenggantianBukuController::class, 'verifikasi'])
    ->name('penggantian.verifikasi');

Route::patch('/pembayaran-penggantian/{pembayaran}/tolak', [AdminPenggantianBukuController::class, 'tolak'])
    ->name('penggantian.tolak');

Route::post('/penggantian-buku/{penggantian}/catat-tunai', [AdminPenggantianBukuController::class, 'catatTunai'])
    ->name('penggantian.catat-tunai');

// Laporan
Route::get('/laporan', [LaporanController::class, 'index'])
    ->name('laporan.index');

Route::get('/laporan/buku', [LaporanController::class, 'buku'])
    ->name('laporan.buku');

Route::get('/laporan/anggota', [LaporanController::class, 'anggota'])
    ->name('laporan.anggota');

Route::get('/laporan/peminjaman', [LaporanController::class, 'peminjaman'])
    ->name('laporan.peminjaman');

Route::get('/laporan/pengembalian', [LaporanController::class, 'pengembalian'])
    ->name('laporan.pengembalian');

Route::get('/laporan/denda', [LaporanController::class, 'denda'])
    ->name('laporan.denda');

Route::get('/aktivitas', [\App\Http\Controllers\Admin\AktivitasController::class, 'index'])
    ->name('aktivitas.index');

Route::get('/notifikasi', [NotifikasiController::class, 'index'])
    ->name('notifikasi.index');

Route::patch('/notifikasi/baca-semua', [NotifikasiController::class, 'bacaSemua'])
    ->name('notifikasi.baca-semua');

Route::patch('/notifikasi/{id}/baca', [NotifikasiController::class, 'baca'])
    ->name('notifikasi.baca');

Route::post('/laporan/verifikasi/terbitkan', [
    LaporanVerifikasiController::class,
    'terbitkan'
])->name('laporan.verifikasi.terbitkan');
    });
    
Route::middleware(['auth', 'role:anggota'])
    ->prefix('anggota')
    ->name('anggota.')
    ->group(function () {

        // Dashboard Anggota
        Route::get('/dashboard', function () {
            return view('anggota.dashboard');
        })->name('dashboard');

        // Keranjang Peminjaman
        Route::get('/keranjang', [KeranjangPeminjamanController::class, 'index'])
            ->name('keranjang.index');

        Route::post('/keranjang', [KeranjangPeminjamanController::class, 'store'])
            ->name('keranjang.store');

        Route::delete('/keranjang/{keranjangPeminjaman}', [KeranjangPeminjamanController::class, 'destroy'])
            ->name('keranjang.destroy');

        // Pengajuan Peminjaman
        Route::post('/peminjaman/ajukan', [PengajuanPeminjamanController::class, 'store'])
            ->name('peminjaman.ajukan');

        // Peminjaman Saya
        Route::get('/peminjaman-saya', [PeminjamanSayaController::class, 'index'])
            ->name('peminjaman.index');

        // Riwayat Peminjaman
        Route::get('/riwayat-peminjaman', [RiwayatPeminjamanController::class, 'index'])
            ->name('riwayat.index');

        Route::patch('/riwayat-peminjaman/{peminjaman}/batalkan', [RiwayatPeminjamanController::class, 'batalkan'])
            ->name('riwayat.batalkan');

        // Katalog Buku
        Route::get('/katalog', [KatalogBukuController::class, 'index'])
            ->name('katalog.index');

        // Denda Anggota
        Route::get('/denda', [AnggotaDendaController::class, 'index'])
            ->name('denda.index');

        Route::get('/denda/{denda}', [AnggotaDendaController::class, 'show'])
            ->name('denda.show');

        // Pembayaran Denda
        Route::post('/denda/{denda}/bayar', [PembayaranDendaController::class, 'store'])
            ->name('denda.bayar');

        // Penggantian Buku
        Route::get('/penggantian-buku', [PenggantianBukuController::class, 'index'])
            ->name('penggantian.index');

        Route::post('/penggantian-buku/{pengembalian}', [PenggantianBukuController::class, 'store'])
            ->name('penggantian.store');

        // Pembayaran Penggantian Buku
        Route::get('/penggantian-buku/{penggantian}/bayar', [PembayaranPenggantianController::class, 'create'])
            ->name('penggantian.bayar');

        Route::post('/penggantian-buku/{penggantian}/bayar', [PembayaranPenggantianController::class, 'store'])
            ->name('penggantian.bayar.store');

        Route::get('/notifikasi', [NotifikasiController::class, 'index'])
    ->name('notifikasi.index');

Route::patch('/notifikasi/baca-semua', [NotifikasiController::class, 'bacaSemua'])
    ->name('notifikasi.baca-semua');

Route::patch('/notifikasi/{id}/baca', [NotifikasiController::class, 'baca'])
    ->name('notifikasi.baca');
    });

Route::middleware(['auth', 'role:pimpinan'])
    ->prefix('pimpinan')
    ->name('pimpinan.')
    ->group(function () {

        Route::get('/dashboard', [PimpinanDashboardController::class, 'index'])
            ->name('dashboard');
        
        // LAPORAN PIMPINAN
Route::get('/laporan', [PimpinanLaporanController::class, 'index'])
    ->name('laporan.index');

Route::get('/laporan/buku', [PimpinanLaporanController::class, 'buku'])
    ->name('laporan.buku');

Route::get('/laporan/anggota', [PimpinanLaporanController::class, 'anggota'])
    ->name('laporan.anggota');

Route::get('/laporan/peminjaman', [PimpinanLaporanController::class, 'peminjaman'])
    ->name('laporan.peminjaman');

Route::get('/laporan/pengembalian', [PimpinanLaporanController::class, 'pengembalian'])
    ->name('laporan.pengembalian');

Route::get('/laporan/denda', [PimpinanLaporanController::class, 'denda'])
    ->name('laporan.denda');

// STATISTIK PIMPINAN
Route::get('/statistik', [StatistikController::class, 'index'])
    ->name('statistik.index');

Route::post('/laporan/verifikasi/terbitkan', [
    LaporanVerifikasiController::class,
    'terbitkan'
])->name('laporan.verifikasi.terbitkan');

    });

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');
});

require __DIR__.'/auth.php';