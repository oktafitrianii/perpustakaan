
@extends('layouts.app')

@section('content')
<div class="space-y-6">

    {{-- Header --}}
    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-slate-800">Detail Penggantian Buku</h1>
            <p class="mt-1 text-sm text-slate-500">
                Periksa informasi penggantian buku dan proses penyelesaiannya.
            </p>
        </div>

        <a href="{{ route('admin.penggantian.index') }}"
           class="inline-flex items-center justify-center rounded-lg border border-slate-300 px-4 py-2 text-sm font-semibold text-slate-600 hover:bg-slate-50">
            Kembali
        </a>
    </div>

    {{-- Notifikasi --}}
    @if (session('success'))
        <div class="rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
            {{ session('error') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
            <p class="mb-1 font-semibold">Terjadi kesalahan:</p>
            <ul class="list-inside list-disc">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @php
        $pengembalian = $penggantian->pengembalian;
        $detail = $pengembalian?->detailPeminjaman;
        $peminjaman = $detail?->peminjaman;
        $anggota = $peminjaman?->anggota;
        $userAnggota = $anggota?->user;
        $buku = $detail?->buku;

        $statusClass = match ($penggantian->status) {
            'Selesai' => 'bg-green-100 text-green-700',
            'Diproses' => 'bg-blue-100 text-blue-700',
            'Ditolak' => 'bg-red-100 text-red-700',
            default => 'bg-amber-100 text-amber-700',
        };

        $pembayaranAktif = $penggantian->pembayaranPenggantian
            ->whereIn('status', ['Menunggu Verifikasi', 'Berhasil'])
            ->sortByDesc('id')
            ->first();

        $pembayaranTerakhir = $penggantian->pembayaranPenggantian
            ->sortByDesc('id')
            ->first();

        $menungguTransfer = $pembayaranAktif
            && $pembayaranAktif->metode_pembayaran === 'Transfer Bank'
            && $pembayaranAktif->status === 'Menunggu Verifikasi';

        $sudahDibayar = $pembayaranAktif
            && $pembayaranAktif->status === 'Berhasil';
    @endphp

    {{-- Status Penggantian --}}
    <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <p class="text-sm text-slate-500">Status Penggantian</p>
                <div class="mt-2">
                    <span class="rounded-full px-3 py-1.5 text-sm font-semibold {{ $statusClass }}">
                        {{ $penggantian->status }}
                    </span>
                </div>
            </div>

            <div class="sm:text-right">
                <p class="text-sm text-slate-500">Nilai Penggantian</p>
                <p class="mt-1 text-2xl font-bold text-slate-800">
                    Rp{{ number_format($penggantian->harga_penggantian, 0, ',', '.') }}
                </p>
            </div>
        </div>
    </div>

    {{-- Informasi Anggota dan Buku --}}
    <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">

        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
            <h2 class="mb-4 text-lg font-bold text-slate-800">Informasi Anggota</h2>

            <div class="space-y-3 text-sm">
                <div>
                    <p class="text-slate-500">Nama Anggota</p>
                    <p class="font-semibold text-slate-800">
                        {{ $userAnggota?->name ?? '-' }}
                    </p>
                </div>

                <div>
                    <p class="text-slate-500">NIM</p>
                    <p class="font-semibold text-slate-800">
                        {{ $anggota?->nim ?? '-' }}
                    </p>
                </div>

                <div>
                    <p class="text-slate-500">Email</p>
                    <p class="font-semibold text-slate-800">
                        {{ $userAnggota?->email ?? '-' }}
                    </p>
                </div>

                <div>
                    <p class="text-slate-500">Nomor Peminjaman</p>
                    <p class="font-semibold text-slate-800">
                        {{ $peminjaman?->nomor_peminjaman ?? '-' }}
                    </p>
                </div>
            </div>
        </div>

        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
            <h2 class="mb-4 text-lg font-bold text-slate-800">Informasi Buku</h2>

            <div class="space-y-3 text-sm">
                <div>
                    <p class="text-slate-500">Judul Buku</p>
                    <p class="font-semibold text-slate-800">
                        {{ $buku?->judul ?? '-' }}
                    </p>
                </div>

                <div>
                    <p class="text-slate-500">Kode Buku</p>
                    <p class="font-semibold text-slate-800">
                        {{ $buku?->kode_buku ?? '-' }}
                    </p>
                </div>

                <div>
                    <p class="text-slate-500">Tanggal Pengembalian</p>
                    <p class="font-semibold text-slate-800">
                        {{ $pengembalian?->tanggal_pengembalian
                            ? \Carbon\Carbon::parse($pengembalian->tanggal_pengembalian)->format('d-m-Y H:i')
                            : '-' }}
                    </p>
                </div>

                <div>
                    <p class="text-slate-500">Kondisi Buku</p>
                    <span class="mt-1 inline-flex rounded-full px-3 py-1 text-xs font-semibold
                        {{ $pengembalian?->kondisi_buku === 'Hilang'
                            ? 'bg-red-100 text-red-700'
                            : 'bg-amber-100 text-amber-700' }}">
                        {{ $pengembalian?->kondisi_buku ?? '-' }}
                    </span>
                </div>
            </div>
        </div>
    </div>

    {{-- Pilihan Penggantian --}}
    <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
        <h2 class="mb-4 text-lg font-bold text-slate-800">Pilihan Penggantian Anggota</h2>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
            <div class="rounded-lg bg-slate-50 p-4">
                <p class="text-sm text-slate-500">Metode Penggantian</p>
                <p class="mt-1 font-bold text-slate-800">
                    {{ $penggantian->metode_penggantian }}
                </p>
            </div>

            <div class="rounded-lg bg-slate-50 p-4">
                <p class="text-sm text-slate-500">Harga Penggantian</p>
                <p class="mt-1 font-bold text-slate-800">
                    Rp{{ number_format($penggantian->harga_penggantian, 0, ',', '.') }}
                </p>
            </div>
        </div>

        @if ($penggantian->catatan)
            <div class="mt-4">
                <p class="text-sm text-slate-500">Catatan</p>
                <p class="mt-1 text-sm text-slate-700">{{ $penggantian->catatan }}</p>
            </div>
        @endif
    </div>

    {{-- Riwayat Pembayaran --}}
    @if ($penggantian->metode_penggantian === 'Pembayaran')
        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
            <h2 class="mb-4 text-lg font-bold text-slate-800">Riwayat Pembayaran Penggantian</h2>

            @forelse ($penggantian->pembayaranPenggantian->sortByDesc('id') as $pembayaran)
                <div class="mb-4 rounded-lg border border-slate-200 p-4 last:mb-0">
                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
                        <div>
                            <p class="text-xs text-slate-500">Metode Pembayaran</p>
                            <p class="mt-1 text-sm font-semibold text-slate-800">
                                {{ $pembayaran->metode_pembayaran }}
                            </p>
                        </div>

                        <div>
                            <p class="text-xs text-slate-500">Jumlah Bayar</p>
                            <p class="mt-1 text-sm font-semibold text-slate-800">
                                Rp{{ number_format($pembayaran->jumlah_bayar, 0, ',', '.') }}
                            </p>
                        </div>

                        <div>
                            <p class="text-xs text-slate-500">Status Pembayaran</p>
                            <p class="mt-1 text-sm font-semibold text-slate-800">
                                {{ $pembayaran->status }}
                            </p>
                        </div>

                        <div>
                            <p class="text-xs text-slate-500">Tanggal Pembayaran</p>
                            <p class="mt-1 text-sm text-slate-700">
                                {{ $pembayaran->tanggal_pembayaran
                                    ? \Carbon\Carbon::parse($pembayaran->tanggal_pembayaran)->format('d-m-Y H:i')
                                    : '-' }}
                            </p>
                        </div>

                        <div>
                            <p class="text-xs text-slate-500">Rekening Bank</p>
                            <p class="mt-1 text-sm text-slate-700">
                                {{ $pembayaran->rekeningBank
                                    ? $pembayaran->rekeningBank->nama_bank . ' - ' . $pembayaran->rekeningBank->nomor_rekening
                                    : '-' }}
                            </p>
                        </div>

                        <div>
                            <p class="text-xs text-slate-500">Verifikator</p>
                            <p class="mt-1 text-sm text-slate-700">
                                {{ $pembayaran->verifikator?->name ?? '-' }}
                            </p>
                        </div>
                    </div>

                    @if ($pembayaran->bukti_transfer)
                        <div class="mt-4">
                            <a href="{{ \Illuminate\Support\Facades\Storage::url($pembayaran->bukti_transfer) }}"
                               target="_blank"
                               class="inline-flex items-center rounded-lg bg-blue-50 px-4 py-2 text-sm font-semibold text-blue-700 hover:bg-blue-100">
                                Lihat Bukti Transfer
                            </a>
                        </div>
                    @endif

                    @if ($pembayaran->catatan)
                        <div class="mt-3 rounded-lg bg-slate-50 p-3 text-sm text-slate-600">
                            <span class="font-semibold">Catatan:</span>
                            {{ $pembayaran->catatan }}
                        </div>
                    @endif

                    {{-- Aksi Verifikasi Transfer --}}
                    @if (
                        $pembayaran->metode_pembayaran === 'Transfer Bank'
                        && $pembayaran->status === 'Menunggu Verifikasi'
                        && $penggantian->status !== 'Selesai'
                    )
                        <div class="mt-4 flex flex-col gap-3 border-t border-slate-200 pt-4 sm:flex-row">

                            <form action="{{ route('admin.penggantian.verifikasi', $pembayaran->id) }}"
                                  method="POST"
                                  onsubmit="return confirm('Verifikasi dan terima pembayaran ini?')">
                                @csrf
                                @method('PATCH')

                                <button type="submit"
                                        class="w-full rounded-lg bg-green-600 px-4 py-2 text-sm font-semibold text-white hover:bg-green-700 sm:w-auto">
                                    Verifikasi Pembayaran
                                </button>
                            </form>

                            <form action="{{ route('admin.penggantian.tolak', $pembayaran->id) }}"
                                  method="POST"
                                  class="flex flex-1 flex-col gap-2 sm:flex-row"
                                  onsubmit="return confirm('Tolak pembayaran ini?')">
                                @csrf
                                @method('PATCH')

                                <input type="text"
                                       name="catatan"
                                       required
                                       placeholder="Alasan penolakan pembayaran"
                                       class="min-w-0 flex-1 rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-blue-500 focus:outline-none">

                                <button type="submit"
                                        class="rounded-lg bg-red-600 px-4 py-2 text-sm font-semibold text-white hover:bg-red-700">
                                    Tolak
                                </button>
                            </form>
                        </div>
                    @endif
                </div>
            @empty
                <p class="rounded-lg bg-slate-50 p-4 text-sm text-slate-500">
                    Belum ada riwayat pembayaran.
                </p>
            @endforelse
        </div>
    @endif

    {{-- Tindakan Admin --}}
    @if ($penggantian->status !== 'Selesai')
        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
            <h2 class="mb-2 text-lg font-bold text-slate-800">Tindakan Admin</h2>

            @if ($penggantian->metode_penggantian === 'Buku Pengganti')
                <p class="mb-4 text-sm text-slate-600">
                    Anggota memilih mengganti dengan buku yang sama. Klik tombol berikut setelah buku pengganti
                    benar-benar diterima dan diperiksa oleh Admin.
                </p>

                <form action="{{ route('admin.penggantian.terima-buku', $penggantian->id) }}"
                      method="POST"
                      onsubmit="return confirm('Pastikan buku pengganti sudah diterima dan diperiksa. Selesaikan penggantian ini?')">
                    @csrf
                    @method('PATCH')

                    <button type="submit"
                            class="rounded-lg bg-green-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-green-700">
                        Konfirmasi Buku Pengganti Diterima
                    </button>
                </form>

            @elseif ($penggantian->metode_penggantian === 'Pembayaran')

                @if ($sudahDibayar)
                    <p class="rounded-lg bg-green-50 p-4 text-sm text-green-700">
                        Pembayaran telah berhasil diverifikasi. Penggantian buku sudah dibayar.
                    </p>

                @elseif ($menungguTransfer)
                    <p class="rounded-lg bg-amber-50 p-4 text-sm text-amber-700">
                        Pembayaran transfer sedang menunggu verifikasi. Silakan periksa bukti transfer pada riwayat pembayaran di atas.
                    </p>

                @else
                    <p class="mb-4 text-sm text-slate-600">
                        Belum ada pembayaran yang sedang menunggu verifikasi atau berhasil.
                        Jika anggota membayar secara tunai, Admin dapat mencatat pembayaran di bawah ini.
                    </p>

                    <form action="{{ route('admin.penggantian.catat-tunai', $penggantian->id) }}"
                          method="POST"
                          onsubmit="return confirm('Catat pembayaran tunai sebesar Rp{{ number_format($penggantian->harga_penggantian, 0, ',', '.') }}?')">
                        @csrf

                        <button type="submit"
                                class="rounded-lg bg-blue-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-blue-700">
                            Catat Pembayaran Tunai
                        </button>
                    </form>
                @endif
            @endif
        </div>
    @else
        <div class="rounded-xl border border-green-200 bg-green-50 p-5">
            <p class="font-semibold text-green-800">Penggantian buku telah selesai.</p>
            <p class="mt-1 text-sm text-green-700">
                Tidak ada tindakan lanjutan yang diperlukan.
            </p>
        </div>
    @endif

</div>
@endsection