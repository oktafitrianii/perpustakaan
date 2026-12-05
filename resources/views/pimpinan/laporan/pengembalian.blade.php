
@extends('layouts.app')

@section('content')
<div class="space-y-6">

    {{-- Header --}}
    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-slate-800">
                Laporan Data Pengembalian
            </h1>
            <p class="mt-1 text-sm text-slate-500">
                Informasi transaksi pengembalian buku anggota perpustakaan.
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
            <p class="text-sm text-slate-500">Total Pengembalian</p>
            <p class="mt-2 text-3xl font-bold text-slate-800">
                {{ $pengembalian->total() }}
            </p>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-sm text-slate-500">Kondisi Buku Baik</p>
            <p class="mt-2 text-3xl font-bold text-emerald-600">
                {{ $pengembalian->getCollection()->where('kondisi_buku', 'Baik')->count() }}
            </p>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-sm text-slate-500">Buku Rusak / Hilang</p>
            <p class="mt-2 text-3xl font-bold text-rose-600">
                {{ $pengembalian->getCollection()->whereIn('kondisi_buku', ['Rusak', 'Hilang'])->count() }}
            </p>
        </div>

    </div>

    {{-- Pencarian dan Filter --}}
    <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">

        <form action="{{ route('pimpinan.laporan.pengembalian') }}"
            method="GET"
            class="grid grid-cols-1 gap-3 md:grid-cols-3">

            <input type="text"
                name="cari"
                value="{{ request('cari') }}"
                placeholder="Cari nomor peminjaman, nama, NIM, atau buku..."
                class="rounded-xl border-slate-300 text-sm focus:border-blue-800 focus:ring-blue-800">

            <select name="kondisi_buku"
                class="rounded-xl border-slate-300 text-sm focus:border-blue-800 focus:ring-blue-800">

                <option value="">Semua Kondisi Buku</option>

                <option value="Baik" @selected(request('kondisi_buku') == 'Baik')>
                    Baik
                </option>

                <option value="Rusak" @selected(request('kondisi_buku') == 'Rusak')>
                    Rusak
                </option>

                <option value="Hilang" @selected(request('kondisi_buku') == 'Hilang')>
                    Hilang
                </option>

            </select>

            <div class="flex gap-2">
                <button type="submit"
                    class="flex-1 rounded-xl bg-blue-900 px-4 py-2.5 text-sm font-semibold text-white hover:bg-blue-800">
                    Cari
                </button>

                <a href="{{ route('pimpinan.laporan.pengembalian') }}"
                    class="rounded-xl border border-slate-300 px-4 py-2.5 text-sm font-semibold text-slate-600 hover:bg-slate-50">
                    Reset
                </a>
            </div>

        </form>
    </div>

    {{-- Tabel Pengembalian --}}
    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

        <div class="border-b border-slate-200 px-5 py-4">
            <h2 class="font-bold text-slate-800">
                Daftar Transaksi Pengembalian
            </h2>
            <p class="mt-1 text-sm text-slate-500">
                Rincian buku yang telah dikembalikan oleh anggota.
            </p>
        </div>

        <div class="overflow-x-auto">

            <table class="w-full min-w-[1200px] text-left text-sm">

                <thead class="bg-slate-50 text-slate-600">
                    <tr>
                        <th class="px-5 py-4">No.</th>
                        <th class="px-5 py-4">Nomor Peminjaman</th>
                        <th class="px-5 py-4">Anggota</th>
                        <th class="px-5 py-4">Judul Buku</th>
                        <th class="px-5 py-4">Tanggal Pengembalian</th>
                        <th class="px-5 py-4">Terlambat</th>
                        <th class="px-5 py-4">Denda</th>
                        <th class="px-5 py-4">Kondisi Buku</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100">

                    @forelse($pengembalian as $index => $item)

                        <tr class="hover:bg-slate-50">

                            <td class="px-5 py-4">
                                {{ $pengembalian->firstItem() + $index }}
                            </td>

                            <td class="px-5 py-4 font-semibold text-slate-800">
                                {{ $item->detailPeminjaman->peminjaman->nomor_peminjaman ?? '-' }}
                            </td>

                            <td class="px-5 py-4">
                                <p class="font-semibold text-slate-800">
                                    {{ $item->detailPeminjaman->peminjaman->anggota->nama_lengkap ?? '-' }}
                                </p>
                                <p class="text-xs text-slate-500">
                                    NIM:
                                    {{ $item->detailPeminjaman->peminjaman->anggota->nim ?? '-' }}
                                </p>
                            </td>

                            <td class="px-5 py-4 text-slate-700">
                                {{ $item->detailPeminjaman->buku->judul ?? '-' }}
                            </td>

                            <td class="px-5 py-4 text-slate-600">
                                {{ $item->tanggal_pengembalian
                                    ? \Carbon\Carbon::parse($item->tanggal_pengembalian)->format('d-m-Y')
                                    : '-' }}
                            </td>

                            <td class="px-5 py-4">
                                @if($item->terlambat_hari > 0)
                                    <span class="font-semibold text-rose-600">
                                        {{ $item->terlambat_hari }} hari
                                    </span>
                                @else
                                    <span class="text-emerald-600">
                                        Tepat waktu
                                    </span>
                                @endif
                            </td>

                            <td class="px-5 py-4 font-semibold text-slate-700">
                                Rp{{ number_format($item->denda->jumlah_denda ?? 0, 0, ',', '.') }}
                            </td>

                            <td class="px-5 py-4">
                                @php
                                    $warnaKondisi = match($item->kondisi_buku) {
                                        'Baik' => 'bg-emerald-100 text-emerald-700',
                                        'Rusak' => 'bg-amber-100 text-amber-700',
                                        'Hilang' => 'bg-rose-100 text-rose-700',
                                        default => 'bg-slate-100 text-slate-600',
                                    };
                                @endphp

                                <span class="inline-flex rounded-full px-3 py-1 text-xs font-semibold {{ $warnaKondisi }}">
                                    {{ $item->kondisi_buku }}
                                </span>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="8" class="px-5 py-12 text-center text-slate-500">
                                Belum ada data pengembalian yang sesuai.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        <div class="border-t border-slate-200 px-5 py-4">
            {{ $pengembalian->links() }}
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
            font-size: 10px !important;
        }
    }
</style>
@endsection

