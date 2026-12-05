
@extends('layouts.app')

@section('content')
<div class="space-y-7">

    {{-- HEADER --}}
    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
        <div>
            <p class="text-sm font-semibold uppercase tracking-[2px] text-blue-600">
                Manajemen Transaksi
            </p>
            <h1 class="mt-1 text-2xl font-bold text-slate-800">
                Detail Denda
            </h1>
            <p class="mt-2 text-sm text-slate-500">
                Informasi lengkap denda dan riwayat pembayaran anggota.
            </p>
        </div>

        <a href="{{ route('admin.denda.index') }}"
           class="inline-flex items-center justify-center rounded-xl border border-slate-200 bg-white px-5 py-3 text-sm font-semibold text-slate-600 transition hover:bg-slate-50">
            Kembali ke Daftar Denda
        </a>
    </div>

    @php
        $pengembalian = $denda->pengembalian;
        $detail = $pengembalian?->detailPeminjaman;
        $peminjaman = $detail?->peminjaman;
        $anggota = $peminjaman?->anggota;
        $user = $anggota?->user;
        $buku = $detail?->buku;

        $status = $denda->status_pembayaran;

        $warnaStatus = match ($status) {
            'Sudah Dibayar' => 'bg-green-100 text-green-700',
            'Menunggu Verifikasi' => 'bg-amber-100 text-amber-700',
            'Ditolak' => 'bg-red-100 text-red-700',
            default => 'bg-slate-100 text-slate-600',
        };
    @endphp

    {{-- RINGKASAN DENDA --}}
    <div class="grid grid-cols-1 gap-5 md:grid-cols-3">

        <div class="rounded-2xl border border-slate-100 bg-white p-6 shadow-sm">
            <p class="text-sm text-slate-500">Total Denda</p>
            <h2 class="mt-3 text-2xl font-bold text-slate-800">
                Rp {{ number_format($denda->jumlah_denda, 0, ',', '.') }}
            </h2>
            <p class="mt-2 text-xs text-slate-400">
                Jumlah yang harus dibayar anggota
            </p>
        </div>

        <div class="rounded-2xl border border-slate-100 bg-white p-6 shadow-sm">
            <p class="text-sm text-slate-500">Lama Keterlambatan</p>
            <h2 class="mt-3 text-2xl font-bold text-amber-600">
                {{ $denda->jumlah_hari }} Hari
            </h2>
            <p class="mt-2 text-xs text-slate-400">
                Tarif Rp {{ number_format($denda->tarif_per_hari, 0, ',', '.') }} per hari
            </p>
        </div>

        <div class="rounded-2xl border border-slate-100 bg-white p-6 shadow-sm">
            <p class="text-sm text-slate-500">Status Pembayaran</p>
            <div class="mt-4">
                <span class="rounded-full px-4 py-2 text-sm font-semibold {{ $warnaStatus }}">
                    {{ $status }}
                </span>
            </div>
            <p class="mt-3 text-xs text-slate-400">
                Status pembayaran denda anggota
            </p>
        </div>

    </div>

    {{-- INFORMASI ANGGOTA DAN PEMINJAMAN --}}
    <div class="grid grid-cols-1 gap-5 xl:grid-cols-2">

        <div class="rounded-2xl border border-slate-100 bg-white p-6 shadow-sm">
            <h2 class="border-b border-slate-100 pb-4 text-lg font-bold text-slate-800">
                Informasi Anggota
            </h2>

            <div class="mt-5 space-y-4 text-sm">
                <div class="flex justify-between gap-4">
                    <span class="text-slate-500">Nama Anggota</span>
                    <span class="text-right font-semibold text-slate-700">
                        {{ $user?->name ?? '-' }}
                    </span>
                </div>

                <div class="flex justify-between gap-4">
                    <span class="text-slate-500">NIM</span>
                    <span class="text-right font-semibold text-slate-700">
                        {{ $anggota?->nim ?? '-' }}
                    </span>
                </div>

                <div class="flex justify-between gap-4">
                    <span class="text-slate-500">Email</span>
                    <span class="break-all text-right font-semibold text-slate-700">
                        {{ $user?->email ?? '-' }}
                    </span>
                </div>
            </div>
        </div>

        <div class="rounded-2xl border border-slate-100 bg-white p-6 shadow-sm">
            <h2 class="border-b border-slate-100 pb-4 text-lg font-bold text-slate-800">
                Informasi Peminjaman
            </h2>

            <div class="mt-5 space-y-4 text-sm">
                <div class="flex justify-between gap-4">
                    <span class="text-slate-500">Nomor Peminjaman</span>
                    <span class="text-right font-semibold text-slate-700">
                        {{ $peminjaman?->nomor_peminjaman ?? '-' }}
                    </span>
                </div>

                <div class="flex justify-between gap-4">
                    <span class="text-slate-500">Judul Buku</span>
                    <span class="text-right font-semibold text-slate-700">
                        {{ $buku?->judul ?? '-' }}
                    </span>
                </div>

                <div class="flex justify-between gap-4">
                    <span class="text-slate-500">Kode Buku</span>
                    <span class="text-right font-semibold text-slate-700">
                        {{ $buku?->kode_buku ?? '-' }}
                    </span>
                </div>

                <div class="flex justify-between gap-4">
                    <span class="text-slate-500">Tanggal Pengembalian</span>
                    <span class="text-right font-semibold text-slate-700">
                        {{ $pengembalian?->tanggal_pengembalian?->format('d-m-Y H:i') ?? '-' }}
                    </span>
                </div>

                <div class="flex justify-between gap-4">
                    <span class="text-slate-500">Kondisi Buku</span>
                    <span class="text-right font-semibold text-slate-700">
                        {{ $pengembalian?->kondisi_buku ?? '-' }}
                    </span>
                </div>
            </div>
        </div>

    </div>

    {{-- PERHITUNGAN DENDA --}}
    <div class="rounded-2xl border border-slate-100 bg-white p-6 shadow-sm">
        <h2 class="border-b border-slate-100 pb-4 text-lg font-bold text-slate-800">
            Rincian Perhitungan Denda
        </h2>

        <div class="mt-5 space-y-4 text-sm">
            <div class="flex justify-between gap-4">
                <span class="text-slate-500">Jumlah Hari Terlambat</span>
                <span class="font-semibold text-slate-700">
                    {{ $denda->jumlah_hari }} hari
                </span>
            </div>

            <div class="flex justify-between gap-4">
                <span class="text-slate-500">Tarif Denda per Hari</span>
                <span class="font-semibold text-slate-700">
                    Rp {{ number_format($denda->tarif_per_hari, 0, ',', '.') }}
                </span>
            </div>

            <div class="flex justify-between gap-4 border-t border-slate-100 pt-4">
                <span class="font-bold text-slate-800">Total Denda</span>
                <span class="text-lg font-bold text-blue-700">
                    Rp {{ number_format($denda->jumlah_denda, 0, ',', '.') }}
                </span>
            </div>
        </div>
    </div>

    {{-- RIWAYAT PEMBAYARAN --}}
    <div class="overflow-hidden rounded-2xl border border-slate-100 bg-white shadow-sm">

        <div class="border-b border-slate-100 px-6 py-5">
            <h2 class="text-lg font-bold text-slate-800">
                Riwayat Pembayaran
            </h2>
            <p class="mt-1 text-sm text-slate-500">
                Daftar pembayaran yang tercatat untuk denda ini.
            </p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[850px] text-left text-sm">
                <thead class="bg-slate-50 text-xs uppercase tracking-wider text-slate-500">
                    <tr>
                        <th class="px-5 py-4">No.</th>
                        <th class="px-5 py-4">Tanggal</th>
                        <th class="px-5 py-4">Metode</th>
                        <th class="px-5 py-4">Jumlah Bayar</th>
                        <th class="px-5 py-4">Status</th>
                        <th class="px-5 py-4">Catatan</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100 text-slate-600">
                    @forelse ($denda->pembayaran as $index => $pembayaran)
                        @php
                            $warnaPembayaran = match ($pembayaran->status) {
                                'Berhasil' => 'bg-green-100 text-green-700',
                                'Menunggu Verifikasi' => 'bg-amber-100 text-amber-700',
                                'Ditolak' => 'bg-red-100 text-red-700',
                                default => 'bg-slate-100 text-slate-600',
                            };
                        @endphp

                        <tr>
                            <td class="px-5 py-4">{{ $index + 1 }}</td>

                            <td class="whitespace-nowrap px-5 py-4">
                                {{ $pembayaran->tanggal_pembayaran?->format('d-m-Y H:i') ?? '-' }}
                            </td>

                            <td class="px-5 py-4">
                                {{ $pembayaran->metode_pembayaran }}
                            </td>

                            <td class="whitespace-nowrap px-5 py-4 font-semibold text-slate-700">
                                Rp {{ number_format($pembayaran->jumlah_bayar, 0, ',', '.') }}
                            </td>

                            <td class="px-5 py-4">
                                <span class="rounded-full px-3 py-1.5 text-xs font-semibold {{ $warnaPembayaran }}">
                                    {{ $pembayaran->status }}
                                </span>
                            </td>

                            <td class="px-5 py-4">
                                {{ $pembayaran->catatan ?? '-' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-10 text-center text-slate-400">
                                Belum ada riwayat pembayaran.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>

</div>
@endsection
