<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Notifications\DatabaseNotification;

class NotifikasiController extends Controller
{
    /**
     * Menampilkan notifikasi milik pengguna yang sedang login.
     */
    public function index()
    {
        $user = auth()->user();

        $daftarNotifikasi = $user->notifications()
            ->latest()
            ->paginate(15);

        $totalNotifikasi = $user->notifications()->count();

        $belumDibaca = $user->unreadNotifications()->count();

        $sudahDibaca = $totalNotifikasi - $belumDibaca;

        return view('notifikasi.index', compact(
            'daftarNotifikasi',
            'totalNotifikasi',
            'belumDibaca',
            'sudahDibaca'
        ));
    }

    /**
     * Menandai satu notifikasi sebagai sudah dibaca.
     */
    public function baca(string $id)
    {
        $notification = auth()->user()
            ->notifications()
            ->where('id', $id)
            ->firstOrFail();

        $notification->markAsRead();

        $url = $notification->data['url'] ?? null;

        // Hanya izinkan tujuan berupa URL internal aplikasi.
        if (is_string($url) && str_starts_with($url, '/')) {
            return redirect($url);
        }

        if (is_string($url) && parse_url($url, PHP_URL_HOST) === request()->getHost()) {
            return redirect($url);
        }

        return redirect()->route($this->routeIndex());
    }

    /**
     * Menandai seluruh notifikasi sebagai sudah dibaca.
     */
    public function bacaSemua()
    {
        auth()->user()
            ->unreadNotifications()
            ->update(['read_at' => now()]);

        return redirect()
            ->route($this->routeIndex())
            ->with('success', 'Semua notifikasi berhasil ditandai sudah dibaca.');
    }

    /**
     * Menentukan halaman notifikasi sesuai role pengguna.
     */
    private function routeIndex(): string
    {
        return auth()->user()->role === 'admin'
            ? 'admin.notifikasi.index'
            : 'anggota.notifikasi.index';
    }
}