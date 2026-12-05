
@extends('layouts.app')

@section('content')
<div class="space-y-6">

    {{-- Header --}}
    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-slate-800">
                Laporan Data Denda
            </h1>
            <p class="mt-1 text-sm text-slate-500">
                Informasi denda keterlambatan dan pembayaran anggota perpustakaan.
            </p>
        </div>

        <button onclick="window.print()"
            class="rounded-xl bg-blue-900 px-4 py-2.5 text-sm font-semibold text-white hover:bg-blue-800">
            Cetak Laporan
        </button>
    </div>

    {{-- Statistik --}}
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">

        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-sm text-slate-500">Total Data Denda</p>
            <p class="mt-2 text-3xl font-bold text-slate-800">
                {{ $denda->total() }}
            </p>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-sm text-slate-500">Belum Dibayar</p>
            <p class="mt-2 text-3xl font-bold text-rose-600">
                {{ $denda->getCollection()->where('status_pembayaran', 'Belum Dibayar')->count() }}
            </p>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-sm text-slate-500">Sudah Dibayar</p>
            <p class="mt-2 text-3xl font-bold text-emerald-600">
                {{ $denda->getCollection()->where('status_pembayaran', 'Sudah Dibayar')->count() }}
            </p>
        </div>

    </div>

    {{-- Pencarian dan Filter --}}
    <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">

        <form action="{{ route('pimpinan.laporan.denda') }}"
            method="GET"
            class="grid grid-cols-1 gap-3 md:grid-cols-3">

            <input type="text"
                name="cari"
                value="{{ request('cari') }}"
                placeholder="Cari nomor peminjaman, nama, NIM, atau buku..."
                class="rounded-xl border-slate-300 text-sm focus:border-blue-800 focus:ring-blue-800">

            <select name="status_pembayaran"
                class="rounded-xl border-slate-300 text-sm focus:border-blue-800 focus:ring-blue-800">

                <option value="">Semua Status Pembayaran</option>

                <option value="Belum Dibayar" @selected(request('status_pembayaran') == 'Belum Dibayar')>
                    Belum Dibayar
                </option>

                <option value="Menunggu Verifikasi" @selected(request('status_pembayaran') == 'Menunggu Verifikasi')>
                    Menunggu Verifikasi
                </option>

                <option value="Ditolak" @selected(request('status_pembayaran') == 'Ditolak')>
                    Ditolak
                </option>

                <option value="Sudah Dibayar" @selected(request('status_pembayaran') == 'Sudah Dibayar')>
                    Sudah Dibayar
                </option>

            </select>

            <div class="flex gap-2">
                <button type="submit"
                    class="flex-1 rounded-xl bg-blue-900 px-4 py-2.5 text-sm font-semibold text-white hover:bg-blue-800">
                    Cari
                </button>

                <a href="{{ route('pimpinan.laporan.denda') }}"
                    class="rounded-xl border border-slate-300 px-4 py-2.5 text-sm font-semibold text-slate-600 hover:bg-slate-50">
                    Reset
                </a>
            </div>

        </form>
    </div>

    {{-- Tabel Denda --}}
    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

        <div class="border-b border-slate-200 px-5 py-4">
            <h2 class="font-bold text-slate-800">
                Daftar Denda Anggota
            </h2>
            <p class="mt-1 text-sm text-slate-500">
                Rincian denda berdasarkan transaksi pengembalian buku.
            </p>
        </div>

        <div class="overflow-x-auto">

            <table class="w-full min-w-[1300px] text-left text-sm">

                <thead class="bg-slate-50 text-slate-600">
                    <tr>
                        <th class="px-5 py-4">No.</th>
                        <th class="px-5 py-4">Nomor Peminjaman</th>
                        <th class="px-5 py-4">Anggota</th>
                        <th class="px-5 py-4">Judul Buku</th>
                        <th class="px-5 py-4">Jumlah Hari</th>
                        <th class="px-5 py-4">Tarif / Hari</th>
                        <th class="px-5 py-4">Total Denda</th>
                        <th class="px-5 py-4">Metode Pembayaran</th>
                        <th class="px-5 py-4">Status Pembayaran</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100">

                    @forelse($denda as $index => $item)

                        <tr class="hover:bg-slate-50">

                            <td class="px-5 py-4">
                                {{ $denda->firstItem() + $index }}
                            </td>

                            <td class="px-5 py-4 font-semibold text-slate-800">
                                {{ $item->pengembalian->detailPeminjaman->peminjaman->nomor_peminjaman ?? '-' }}
                            </td>

                            <td class="px-5 py-4">
                                <p class="font-semibold text-slate-800">
                                    {{ $item->pengembalian->detailPeminjaman->peminjaman->anggota->nama_lengkap ?? '-' }}
                                </p>
                                <p class="text-xs text-slate-500">
                                    NIM:
                                    {{ $item->pengembalian->detailPeminjaman->peminjaman->anggota->nim ?? '-' }}
                                </p>
                            </td>

                            <td class="px-5 py-4 text-slate-700">
                                {{ $item->pengembalian->detailPeminjaman->buku->judul ?? '-' }}
                            </td>

                            <td class="px-5 py-4 text-center text-slate-700">
                                {{ $item->jumlah_hari }} hari
                            </td>

                            <td class="px-5 py-4 text-slate-700">
                                Rp{{ number_format($item->tarif_per_hari, 0, ',', '.') }}
                            </td>

                            <td class="px-5 py-4 font-bold text-slate-800">
                                Rp{{ number_format($item->jumlah_denda, 0, ',', '.') }}
                            </td>

                            <td class="px-5 py-4 text-slate-600">
                                @php
                                    $metode = $item->pembayaran
                                        ->where('status', 'Berhasil')
                                        ->first()?->metode;
                                @endphp

                                {{ $metode ?? '-' }}
                            </td>

                            <td class="px-5 py-4">
                                @php
                                    $warnaStatus = match($item->status_pembayaran) {
                                        'Belum Dibayar' => 'bg-rose-100 text-rose-700',
                                        'Menunggu Verifikasi' => 'bg-amber-100 text-amber-700',
                                        'Ditolak' => 'bg-orange-100 text-orange-700',
                                        'Sudah Dibayar' => 'bg-emerald-100 text-emerald-700',
                                        default => 'bg-slate-100 text-slate-600',
                                    };
                                @endphp

                                <span class="inline-flex whitespace-nowrap rounded-full px-3 py-1 text-xs font-semibold {{ $warnaStatus }}">
                                    {{ $item->status_pembayaran }}
                                </span>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="9" class="px-5 py-12 text-center text-slate-500">
                                Belum ada data denda yang sesuai.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        <div class="border-t border-slate-200 px-5 py-4">
            {{ $denda->links() }}
        </div>

    </div>

</div>

<style>
    @media print {
        aside,
        nav,
        header,
        footer,
        button,
        form {
            display: none !important;
        }

        body {
            background: white !important;
        }

        main {
            margin: 0 !important;
            padding: 0 !important;
        }

        .shadow-sm {
            box-shadow: none !important;
        }

        .overflow-x-auto {
            overflow: visible !important;
        }

        table {
            min-width: 100% !important;
            font-size: 9px !important;
        }
    }
</style>
@endsection

