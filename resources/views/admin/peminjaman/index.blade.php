
@extends('layouts.app')

@section('content')
<div class="space-y-6">

    {{-- HEADER --}}
    <div class="relative overflow-hidden rounded-2xl bg-gradient-to-r from-[#091a36] via-[#10264d] to-[#1c477d] p-6 text-white shadow-lg sm:p-8">
        <div class="absolute -right-10 -top-16 h-48 w-48 rounded-full bg-white/5"></div>
        <div class="absolute -bottom-20 right-32 h-48 w-48 rounded-full bg-[#e3bd68]/10"></div>

        <div class="relative z-10">
            <p class="text-xs font-bold uppercase tracking-[2px] text-[#e3bd68]">
                Manajemen Transaksi
            </p>
            <h1 class="mt-2 text-2xl font-bold sm:text-3xl">
                Data Peminjaman
            </h1>
            <p class="mt-2 max-w-2xl text-sm leading-relaxed text-blue-100">
                Kelola dan pantau seluruh pengajuan peminjaman buku anggota Perpustakaan Digital Universitas Prabumulih.
            </p>
        </div>
    </div>

    {{-- NOTIFIKASI --}}
    @if (session('success'))
        <div class="rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm font-medium text-green-700">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm font-medium text-red-700">
            {{ session('error') }}
        </div>
    @endif

    {{-- STATISTIK --}}
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">

        <div class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-[#10264d] to-[#1c477d] p-5 text-white shadow-md">
            <div class="absolute -right-5 -top-5 h-24 w-24 rounded-full bg-white/5"></div>
            <div class="relative">
                <p class="text-sm font-medium text-blue-100">Total Pengajuan</p>
                <h2 class="mt-3 text-3xl font-bold">{{ $totalPengajuan }}</h2>
                <p class="mt-2 text-xs text-blue-200">Seluruh transaksi peminjaman</p>
            </div>
        </div>

        <div class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-[#10264d] to-[#24518a] p-5 text-white shadow-md">
            <div class="absolute -right-5 -top-5 h-24 w-24 rounded-full bg-[#e3bd68]/10"></div>
            <div class="relative">
                <p class="text-sm font-medium text-blue-100">Menunggu Persetujuan</p>
                <h2 class="mt-3 text-3xl font-bold">{{ $menungguPersetujuan }}</h2>
                <p class="mt-2 text-xs text-blue-200">Perlu diperiksa Admin</p>
            </div>
        </div>

        <div class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-[#10264d] to-[#2864ad] p-5 text-white shadow-md">
            <div class="absolute -right-5 -top-5 h-24 w-24 rounded-full bg-white/5"></div>
            <div class="relative">
                <p class="text-sm font-medium text-blue-100">Sedang Dipinjam</p>
                <h2 class="mt-3 text-3xl font-bold">{{ $sedangDipinjam }}</h2>
                <p class="mt-2 text-xs text-blue-200">Transaksi berlangsung</p>
            </div>
        </div>

        <div class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-[#10264d] to-[#19396c] p-5 text-white shadow-md">
            <div class="absolute -right-5 -top-5 h-24 w-24 rounded-full bg-[#e3bd68]/10"></div>
            <div class="relative">
                <p class="text-sm font-medium text-blue-100">Selesai</p>
                <h2 class="mt-3 text-3xl font-bold">{{ $selesai }}</h2>
                <p class="mt-2 text-xs text-blue-200">Peminjaman telah selesai</p>
            </div>
        </div>

    </div>

    {{-- TABEL PEMINJAMAN --}}
    <div class="overflow-hidden rounded-2xl border border-blue-100 bg-white shadow-sm">

        <div class="flex flex-col justify-between gap-3 border-b border-blue-100 bg-[#eaf2ff] p-5 sm:flex-row sm:items-center">
            <div>
                <h2 class="font-bold text-[#10264d]">Daftar Pengajuan Peminjaman</h2>
                <p class="mt-1 text-xs text-slate-600">
                    Informasi transaksi peminjaman seluruh anggota.
                </p>
            </div>

            <span class="inline-flex w-fit items-center rounded-lg bg-[#10264d] px-4 py-2 text-xs font-semibold text-white">
                {{ $peminjaman->total() }} Transaksi
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[1000px] text-left text-sm">

                <thead class="bg-[#10264d] text-xs uppercase tracking-wider text-white">
                    <tr>
                        <th class="px-5 py-4 font-semibold">No.</th>
                        <th class="px-5 py-4 font-semibold">Nomor Peminjaman</th>
                        <th class="px-5 py-4 font-semibold">Anggota</th>
                        <th class="px-5 py-4 font-semibold">Jumlah Buku</th>
                        <th class="px-5 py-4 font-semibold">Tanggal Pengajuan</th>
                        <th class="px-5 py-4 font-semibold">Status</th>
                        <th class="px-5 py-4 text-center font-semibold">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-blue-50">

                    @forelse ($peminjaman as $index => $item)

                        @php
                            $warnaStatus = match ($item->status) {
                                'Menunggu Persetujuan' => 'bg-amber-100 text-amber-800',
                                'Disetujui' => 'bg-blue-100 text-blue-800',
                                'Sedang Dipinjam' => 'bg-indigo-100 text-indigo-800',
                                'Ditolak' => 'bg-red-100 text-red-800',
                                'Dibatalkan' => 'bg-slate-100 text-slate-600',
                                'Selesai' => 'bg-green-100 text-green-800',
                                default => 'bg-slate-100 text-slate-600',
                            };
                        @endphp

                        <tr class="transition hover:bg-[#f3f7ff]">

                            <td class="whitespace-nowrap px-5 py-4 text-slate-500">
                                {{ $peminjaman->firstItem() + $index }}
                            </td>

                            {{-- NOMOR PEMINJAMAN --}}
                            <td class="whitespace-nowrap px-5 py-4">
                                <p class="font-bold text-[#10264d]">
                                    {{ $item->nomor_peminjaman }}
                                </p>
                            </td>

                            {{-- ANGGOTA --}}
                            <td class="px-5 py-4">
                                <p class="font-semibold text-[#10264d]">
                                    {{ $item->anggota->nama_lengkap ?? '-' }}
                                </p>
                                <p class="mt-1 text-xs text-slate-500">
                                    NIM: {{ $item->anggota->nim ?? '-' }}
                                </p>
                            </td>

                            {{-- JUMLAH BUKU --}}
                            <td class="whitespace-nowrap px-5 py-4 text-slate-600">
                                {{ $item->detailPeminjaman->count() }} buku
                            </td>

                            {{-- TANGGAL PENGAJUAN --}}
                            <td class="whitespace-nowrap px-5 py-4 text-slate-600">
                                {{ $item->tanggal_pengajuan
                                    ? \Carbon\Carbon::parse($item->tanggal_pengajuan)->format('d/m/Y')
                                    : '-' }}
                            </td>

                            {{-- STATUS --}}
                            <td class="whitespace-nowrap px-5 py-4">
                                <span class="inline-flex rounded-full px-3 py-1.5 text-xs font-semibold {{ $warnaStatus }}">
                                    {{ $item->status }}
                                </span>
                            </td>

                            {{-- AKSI --}}
                            <td class="whitespace-nowrap px-5 py-4 text-center">
                                <a href="{{ route('admin.peminjaman.show', $item->id) }}"
                                   class="inline-flex items-center justify-center gap-2 rounded-lg bg-[#10264d] px-4 py-2.5 text-xs font-bold text-white shadow-sm transition hover:bg-[#1c477d]">
                                    <svg xmlns="http://www.w3.org/2000/svg"
                                         class="h-4 w-4"
                                         fill="none"
                                         viewBox="0 0 24 24"
                                         stroke="currentColor">
                                        <path stroke-linecap="round"
                                              stroke-linejoin="round"
                                              stroke-width="1.8"
                                              d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                        <path stroke-linecap="round"
                                              stroke-linejoin="round"
                                              stroke-width="1.8"
                                              d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                    </svg>
                                    Lihat Detail
                                </a>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="7" class="px-5 py-14 text-center">
                                <div class="mx-auto flex max-w-sm flex-col items-center">
                                    <div class="flex h-16 w-16 items-center justify-center rounded-2xl bg-[#eaf2ff] text-[#1c477d]">
                                        <svg xmlns="http://www.w3.org/2000/svg"
                                             class="h-8 w-8"
                                             fill="none"
                                             viewBox="0 0 24 24"
                                             stroke="currentColor">
                                            <path stroke-linecap="round"
                                                  stroke-linejoin="round"
                                                  stroke-width="1.5"
                                                  d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 011.414 0L19 8.586A2 2 0 0119 10v9a2 2 0 01-2 2z"/>
                                        </svg>
                                    </div>

                                    <p class="mt-4 font-bold text-[#10264d]">
                                        Belum Ada Data Peminjaman
                                    </p>

                                    <p class="mt-1 text-sm text-slate-500">
                                        Pengajuan peminjaman dari anggota akan muncul di halaman ini.
                                    </p>
                                </div>
                            </td>
                        </tr>

                    @endforelse

                </tbody>
            </table>
        </div>

        {{-- PAGINATION --}}
        @if ($peminjaman->hasPages())
            <div class="border-t border-blue-100 bg-[#f3f7ff] p-5">
                {{ $peminjaman->links() }}
            </div>
        @endif

    </div>

</div>
@endsection
