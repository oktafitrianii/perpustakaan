
@extends('layouts.app')

@section('content')
<div class="space-y-6">

    {{-- HEADER --}}
    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
        <div>
            <p class="text-sm font-semibold uppercase tracking-[2px] text-amber-600">
                Manajemen Transaksi
            </p>
            <h1 class="mt-2 text-2xl font-bold text-slate-800">
                Data Peminjaman
            </h1>
            <p class="mt-1 text-sm text-slate-500">
                Kelola dan pantau seluruh pengajuan peminjaman buku anggota.
            </p>
        </div>
    </div>

    {{-- STATISTIK --}}
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">

        <div class="rounded-2xl border border-slate-100 bg-white p-5 shadow-sm">
            <p class="text-sm text-slate-500">Total Pengajuan</p>
            <h2 class="mt-2 text-3xl font-bold text-slate-800">
                {{ $totalPengajuan }}
            </h2>
            <p class="mt-1 text-xs text-slate-400">Seluruh transaksi</p>
        </div>

        <div class="rounded-2xl border border-amber-100 bg-amber-50 p-5 shadow-sm">
            <p class="text-sm text-amber-700">Menunggu Persetujuan</p>
            <h2 class="mt-2 text-3xl font-bold text-amber-700">
                {{ $menungguPersetujuan }}
            </h2>
            <p class="mt-1 text-xs text-amber-600">Perlu diperiksa Admin</p>
        </div>

        <div class="rounded-2xl border border-blue-100 bg-blue-50 p-5 shadow-sm">
            <p class="text-sm text-blue-700">Sedang Dipinjam</p>
            <h2 class="mt-2 text-3xl font-bold text-blue-700">
                {{ $sedangDipinjam }}
            </h2>
            <p class="mt-1 text-xs text-blue-600">Transaksi berlangsung</p>
        </div>

        <div class="rounded-2xl border border-emerald-100 bg-emerald-50 p-5 shadow-sm">
            <p class="text-sm text-emerald-700">Selesai</p>
            <h2 class="mt-2 text-3xl font-bold text-emerald-700">
                {{ $selesai }}
            </h2>
            <p class="mt-1 text-xs text-emerald-600">Peminjaman selesai</p>
        </div>

    </div>

    {{-- NOTIFIKASI --}}
    @if (session('success'))
        <div class="rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
            {{ session('error') }}
        </div>
    @endif

    {{-- TABEL PEMINJAMAN --}}
    <div class="overflow-hidden rounded-2xl border border-slate-100 bg-white shadow-sm">

        <div class="flex flex-col justify-between gap-2 border-b border-slate-100 p-5 sm:flex-row sm:items-center">
            <div>
                <h2 class="font-bold text-slate-800">Daftar Pengajuan Peminjaman</h2>
                <p class="mt-1 text-xs text-slate-500">
                    Informasi transaksi peminjaman anggota.
                </p>
            </div>

            <span class="rounded-lg bg-blue-50 px-3 py-2 text-xs font-semibold text-blue-700">
                {{ $peminjaman->total() }} Transaksi
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[900px] text-left text-sm">

                <thead class="bg-slate-50 text-xs uppercase tracking-wider text-slate-500">
                    <tr>
                        <th class="px-5 py-4">No.</th>
                        <th class="px-5 py-4">Nomor Peminjaman</th>
                        <th class="px-5 py-4">Anggota</th>
                        <th class="px-5 py-4">Jumlah Buku</th>
                        <th class="px-5 py-4">Tanggal Pengajuan</th>
                        <th class="px-5 py-4">Status</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100">

                    @forelse ($peminjaman as $index => $item)

                        @php
                            $warnaStatus = match ($item->status) {
                                'Menunggu Persetujuan' => 'bg-amber-100 text-amber-700',
                                'Disetujui' => 'bg-blue-100 text-blue-700',
                                'Sedang Dipinjam' => 'bg-indigo-100 text-indigo-700',
                                'Ditolak' => 'bg-red-100 text-red-700',
                                'Dibatalkan' => 'bg-slate-100 text-slate-600',
                                'Selesai' => 'bg-emerald-100 text-emerald-700',
                                default => 'bg-slate-100 text-slate-600',
                            };
                        @endphp

                        <tr class="transition hover:bg-slate-50">

                            <td class="px-5 py-4 text-slate-500">
                                {{ $peminjaman->firstItem() + $index }}
                            </td>

                            <td class="px-5 py-4">
    <a href="{{ route('admin.peminjaman.show', $item->id) }}"
       class="font-semibold text-blue-700 transition hover:text-amber-600 hover:underline">
        {{ $item->nomor_peminjaman }}
    </a>
    <p class="mt-1 text-xs text-slate-400">
        Klik untuk melihat detail
    </p>
</td>

                            <td class="px-5 py-4">
                                <p class="font-semibold text-slate-800">
                                    {{ $item->anggota->nama_lengkap ?? '-' }}
                                </p>
                                <p class="mt-1 text-xs text-slate-500">
                                    NIM: {{ $item->anggota->nim ?? '-' }}
                                </p>
                            </td>

                            <td class="px-5 py-4 text-slate-600">
                                {{ $item->detailPeminjaman->count() }} buku
                            </td>

                            <td class="px-5 py-4 text-slate-600">
                                {{ \Carbon\Carbon::parse($item->tanggal_pengajuan)->format('d/m/Y') }}
                            </td>

                            <td class="px-5 py-4">
                                <span class="inline-flex rounded-full px-3 py-1.5 text-xs font-semibold {{ $warnaStatus }}">
                                    {{ $item->status }}
                                </span>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="6" class="px-5 py-12 text-center">
                                <div class="mx-auto flex max-w-sm flex-col items-center">
                                    <div class="flex h-14 w-14 items-center justify-center rounded-full bg-slate-100 text-slate-400">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 011.414 0L19 8.586A2 2 0 0119 10v9a2 2 0 01-2 2z" />
                                        </svg>
                                    </div>

                                    <p class="mt-4 font-semibold text-slate-700">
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
            <div class="border-t border-slate-100 p-5">
                {{ $peminjaman->links() }}
            </div>
        @endif

    </div>

</div>
@endsection
