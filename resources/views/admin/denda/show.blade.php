
@extends('layouts.app')

@section('content')
<div class="space-y-7">

    {{-- HEADER --}}
    <div class="overflow-hidden rounded-2xl bg-gradient-to-r from-[#091a36] via-[#10264d] to-[#244d80] p-6 text-white shadow-lg sm:p-8">
        <div class="flex flex-col justify-between gap-5 sm:flex-row sm:items-center">
            <div>
                <div class="mb-3 flex items-center gap-2">
                    <span class="rounded-full border border-[#e3bd68]/40 bg-[#e3bd68]/15 px-3 py-1 text-xs font-bold uppercase tracking-wider text-[#f5dfa1]">
                        Manajemen Transaksi
                    </span>
                    <span class="h-1 w-8 rounded-full bg-[#e3bd68]"></span>
                </div>

                <h1 class="text-2xl font-extrabold sm:text-3xl">Detail Denda</h1>
                <p class="mt-2 text-sm text-blue-100">
                    Informasi lengkap denda dan riwayat pembayaran anggota.
                </p>
            </div>

            <a href="{{ route('admin.denda.index') }}"
               class="inline-flex items-center justify-center rounded-xl border border-white/20 bg-white/10 px-5 py-3 text-sm font-bold text-white transition hover:bg-white/20">
                Kembali ke Daftar Denda
            </a>
        </div>

        <div class="mt-7 h-1 w-20 rounded-full bg-[#e3bd68]"></div>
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
            'Sudah Dibayar' => 'bg-emerald-100 text-emerald-800',
            'Menunggu Verifikasi' => 'bg-amber-100 text-amber-800',
            'Ditolak' => 'bg-red-100 text-red-800',
            default => 'bg-slate-100 text-slate-700',
        };
    @endphp

    {{-- RINGKASAN DENDA --}}
    <div class="grid grid-cols-1 gap-4 md:grid-cols-3">

        <div class="rounded-2xl bg-gradient-to-br from-[#091a36] to-[#244d80] p-6 text-white shadow-md">
            <div class="flex items-start justify-between gap-3">
                <div>
                    <p class="text-sm font-medium text-blue-100">Total Denda</p>
                    <h2 class="mt-3 break-words text-2xl font-extrabold">
                        Rp {{ number_format($denda->jumlah_denda, 0, ',', '.') }}
                    </h2>
                    <p class="mt-2 text-xs text-blue-200">
                        Jumlah yang harus dibayar anggota
                    </p>
                </div>
                <span class="rounded-xl border border-[#e3bd68]/30 bg-[#e3bd68]/15 p-3 text-xl">💰</span>
            </div>
            <div class="mt-5 h-1 w-12 rounded-full bg-[#e3bd68]"></div>
        </div>

        <div class="rounded-2xl bg-gradient-to-br from-[#10264d] to-[#315b8d] p-6 text-white shadow-md">
            <div class="flex items-start justify-between gap-3">
                <div>
                    <p class="text-sm font-medium text-blue-100">Lama Keterlambatan</p>
                    <h2 class="mt-3 text-2xl font-extrabold">
                        {{ $denda->jumlah_hari }} Hari
                    </h2>
                    <p class="mt-2 text-xs text-blue-200">
                        Tarif Rp {{ number_format($denda->tarif_per_hari, 0, ',', '.') }} per hari
                    </p>
                </div>
                <span class="rounded-xl border border-[#e3bd68]/30 bg-[#e3bd68]/15 p-3 text-xl">⌛</span>
            </div>
            <div class="mt-5 h-1 w-12 rounded-full bg-[#e3bd68]"></div>
        </div>

        <div class="rounded-2xl bg-gradient-to-br from-[#091a36] to-[#244d80] p-6 text-white shadow-md">
            <div class="flex items-start justify-between gap-3">
                <div>
                    <p class="text-sm font-medium text-blue-100">Status Pembayaran</p>
                    <div class="mt-4">
                        <span class="inline-flex rounded-full px-4 py-2 text-sm font-bold {{ $warnaStatus }}">
                            {{ $status }}
                        </span>
                    </div>
                    <p class="mt-3 text-xs text-blue-200">
                        Status pembayaran denda anggota
                    </p>
                </div>
                <span class="rounded-xl border border-[#e3bd68]/30 bg-[#e3bd68]/15 p-3 text-xl">📋</span>
            </div>
            <div class="mt-5 h-1 w-12 rounded-full bg-[#e3bd68]"></div>
        </div>

    </div>

    {{-- INFORMASI ANGGOTA DAN PEMINJAMAN --}}
    <div class="grid grid-cols-1 gap-5 xl:grid-cols-2">

        {{-- INFORMASI ANGGOTA --}}
        <div class="overflow-hidden rounded-2xl border border-blue-100 bg-white shadow-sm">
            <div class="border-b border-blue-100 bg-gradient-to-r from-[#10264d] to-[#244d80] px-6 py-5">
                <div class="flex items-center gap-3">
                    <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-[#e3bd68]/20 text-xl">👤</span>
                    <div>
                        <h2 class="font-bold text-white">Informasi Anggota</h2>
                        <p class="mt-1 text-xs text-blue-100">Identitas anggota yang dikenakan denda</p>
                    </div>
                </div>
            </div>

            <div class="space-y-3 bg-[#f2f6fd] p-5 sm:p-6">
                <div class="flex flex-col justify-between gap-1 rounded-xl border border-blue-100 bg-white px-4 py-4 sm:flex-row sm:items-center">
                    <span class="text-sm text-slate-500">Nama Anggota</span>
                    <span class="text-sm font-bold text-[#10264d] sm:text-right">
                        {{ $user?->name ?? '-' }}
                    </span>
                </div>

                <div class="flex flex-col justify-between gap-1 rounded-xl border border-blue-100 bg-white px-4 py-4 sm:flex-row sm:items-center">
                    <span class="text-sm text-slate-500">NIM</span>
                    <span class="text-sm font-bold text-[#10264d] sm:text-right">
                        {{ $anggota?->nim ?? '-' }}
                    </span>
                </div>

                <div class="flex flex-col justify-between gap-1 rounded-xl border border-blue-100 bg-white px-4 py-4 sm:flex-row sm:items-center">
                    <span class="text-sm text-slate-500">Email</span>
                    <span class="break-all text-sm font-bold text-[#10264d] sm:text-right">
                        {{ $user?->email ?? '-' }}
                    </span>
                </div>
            </div>
        </div>

        {{-- INFORMASI PEMINJAMAN --}}
        <div class="overflow-hidden rounded-2xl border border-blue-100 bg-white shadow-sm">
            <div class="border-b border-blue-100 bg-gradient-to-r from-[#10264d] to-[#244d80] px-6 py-5">
                <div class="flex items-center gap-3">
                    <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-[#e3bd68]/20 text-xl">📚</span>
                    <div>
                        <h2 class="font-bold text-white">Informasi Peminjaman</h2>
                        <p class="mt-1 text-xs text-blue-100">Detail transaksi dan buku yang dikembalikan</p>
                    </div>
                </div>
            </div>

            <div class="space-y-3 bg-[#f2f6fd] p-5 sm:p-6">
                <div class="flex flex-col justify-between gap-1 rounded-xl border border-blue-100 bg-white px-4 py-4 sm:flex-row sm:items-center">
                    <span class="text-sm text-slate-500">Nomor Peminjaman</span>
                    <span class="text-sm font-bold text-[#10264d] sm:text-right">
                        {{ $peminjaman?->nomor_peminjaman ?? '-' }}
                    </span>
                </div>

                <div class="flex flex-col justify-between gap-1 rounded-xl border border-blue-100 bg-white px-4 py-4 sm:flex-row sm:items-center">
                    <span class="text-sm text-slate-500">Judul Buku</span>
                    <span class="text-sm font-bold text-[#10264d] sm:text-right">
                        {{ $buku?->judul ?? '-' }}
                    </span>
                </div>

                <div class="flex flex-col justify-between gap-1 rounded-xl border border-blue-100 bg-white px-4 py-4 sm:flex-row sm:items-center">
                    <span class="text-sm text-slate-500">Kode Buku</span>
                    <span class="text-sm font-bold text-[#10264d] sm:text-right">
                        {{ $buku?->kode_buku ?? '-' }}
                    </span>
                </div>

                <div class="flex flex-col justify-between gap-1 rounded-xl border border-blue-100 bg-white px-4 py-4 sm:flex-row sm:items-center">
                    <span class="text-sm text-slate-500">Tanggal Pengembalian</span>
                    <span class="text-sm font-bold text-[#10264d] sm:text-right">
                        {{ $pengembalian?->tanggal_pengembalian?->format('d-m-Y H:i') ?? '-' }}
                    </span>
                </div>

                <div class="flex flex-col justify-between gap-1 rounded-xl border border-blue-100 bg-white px-4 py-4 sm:flex-row sm:items-center">
                    <span class="text-sm text-slate-500">Kondisi Buku</span>
                    <span class="text-sm font-bold text-[#10264d] sm:text-right">
                        {{ $pengembalian?->kondisi_buku ?? '-' }}
                    </span>
                </div>
            </div>
        </div>

    </div>

    {{-- PERHITUNGAN DENDA --}}
    <div class="overflow-hidden rounded-2xl border border-blue-100 bg-white shadow-sm">
        <div class="border-b border-blue-100 bg-gradient-to-r from-[#10264d] to-[#244d80] px-6 py-5">
            <div class="flex items-center gap-3">
                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-[#e3bd68]/20 text-xl">🧮</span>
                <div>
                    <h2 class="font-bold text-white">Rincian Perhitungan Denda</h2>
                    <p class="mt-1 text-xs text-blue-100">Rincian nilai denda keterlambatan</p>
                </div>
            </div>
        </div>

        <div class="space-y-4 bg-[#f2f6fd] p-5 sm:p-6">
            <div class="flex flex-col justify-between gap-2 rounded-xl border border-blue-100 bg-white px-4 py-4 sm:flex-row sm:items-center">
                <span class="text-sm text-slate-500">Jumlah Hari Terlambat</span>
                <span class="font-bold text-[#10264d]">
                    {{ $denda->jumlah_hari }} hari
                </span>
            </div>

            <div class="flex flex-col justify-between gap-2 rounded-xl border border-blue-100 bg-white px-4 py-4 sm:flex-row sm:items-center">
                <span class="text-sm text-slate-500">Tarif Denda per Hari</span>
                <span class="font-bold text-[#10264d]">
                    Rp {{ number_format($denda->tarif_per_hari, 0, ',', '.') }}
                </span>
            </div>

            <div class="flex flex-col justify-between gap-2 rounded-xl border border-[#e3bd68]/50 bg-gradient-to-r from-[#10264d] to-[#244d80] px-5 py-5 sm:flex-row sm:items-center">
                <span class="font-bold text-blue-100">Total Denda</span>
                <span class="text-xl font-extrabold text-[#f5dfa1]">
                    Rp {{ number_format($denda->jumlah_denda, 0, ',', '.') }}
                </span>
            </div>
        </div>
    </div>

    {{-- RIWAYAT PEMBAYARAN --}}
    <div class="overflow-hidden rounded-2xl border border-blue-100 bg-white shadow-sm">

        <div class="border-b border-blue-100 bg-[#f2f6fd] px-5 py-5 sm:px-6">
            <div class="flex flex-col justify-between gap-2 sm:flex-row sm:items-center">
                <div>
                    <h2 class="text-lg font-extrabold text-[#10264d]">Riwayat Pembayaran</h2>
                    <p class="mt-1 text-sm text-slate-500">
                        Daftar pembayaran yang tercatat untuk denda ini.
                    </p>
                </div>

                <span class="w-fit rounded-full border border-blue-200 bg-white px-4 py-2 text-xs font-bold text-[#10264d]">
                    {{ $denda->pembayaran->count() }} Riwayat
                </span>
            </div>
        </div>

        <div class="table-responsive">
            <table class="w-full min-w-[850px] text-left text-sm">
                <thead class="bg-gradient-to-r from-[#091a36] to-[#244d80] text-xs uppercase tracking-wider text-white">
                    <tr>
                        <th class="px-5 py-4">No.</th>
                        <th class="px-5 py-4">Tanggal</th>
                        <th class="px-5 py-4">Metode</th>
                        <th class="px-5 py-4">Jumlah Bayar</th>
                        <th class="px-5 py-4">Status</th>
                        <th class="px-5 py-4">Catatan</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-blue-100 text-slate-600">
                    @forelse ($denda->pembayaran as $index => $pembayaran)
                        @php
                            $warnaPembayaran = match ($pembayaran->status) {
                                'Berhasil' => 'bg-emerald-100 text-emerald-800',
                                'Menunggu Verifikasi' => 'bg-amber-100 text-amber-800',
                                'Ditolak' => 'bg-red-100 text-red-800',
                                default => 'bg-slate-100 text-slate-700',
                            };
                        @endphp

                        <tr class="transition hover:bg-blue-50/70">
                            <td class="whitespace-nowrap px-5 py-4 font-semibold text-slate-500">
                                {{ $index + 1 }}
                            </td>

                            <td class="whitespace-nowrap px-5 py-4">
                                {{ $pembayaran->tanggal_pembayaran?->format('d-m-Y H:i') ?? '-' }}
                            </td>

                            <td class="px-5 py-4 font-medium text-slate-700">
                                {{ $pembayaran->metode_pembayaran }}
                            </td>

                            <td class="whitespace-nowrap px-5 py-4 font-bold text-[#10264d]">
                                Rp {{ number_format($pembayaran->jumlah_bayar, 0, ',', '.') }}
                            </td>

                            <td class="whitespace-nowrap px-5 py-4">
                                <span class="inline-flex rounded-full px-3 py-1.5 text-xs font-bold {{ $warnaPembayaran }}">
                                    {{ $pembayaran->status }}
                                </span>
                            </td>

                            <td class="max-w-xs px-5 py-4 text-slate-600">
                                {{ $pembayaran->catatan ?? '-' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-12 text-center">
                                <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-blue-100 text-2xl">
                                    🧾
                                </div>
                                <h3 class="mt-3 font-bold text-[#10264d]">
                                    Belum Ada Riwayat Pembayaran
                                </h3>
                                <p class="mt-1 text-sm text-slate-500">
                                    Riwayat pembayaran akan muncul setelah anggota melakukan pembayaran denda.
                                </p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>

    {{-- TOMBOL KEMBALI --}}
    <div class="flex justify-end">
        <a href="{{ route('admin.denda.index') }}"
           class="rounded-xl bg-gradient-to-r from-[#10264d] to-[#315b8d] px-6 py-3 text-center text-sm font-bold text-white shadow-md transition hover:from-[#091a36] hover:to-[#244d80]">
            Kembali ke Daftar Denda
        </a>
    </div>

</div>
@endsection
