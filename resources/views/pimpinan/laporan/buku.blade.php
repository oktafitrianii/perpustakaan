
@extends('layouts.app')

@section('content')
<div class="space-y-6">

    {{-- Header --}}
    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-slate-800">
                Laporan Data Buku
            </h1>
            <p class="mt-1 text-sm text-slate-500">
                Daftar koleksi buku Perpustakaan Digital Universitas Prabumulih.
            </p>
        </div>

        <div class="flex flex-wrap gap-2">
            <a href="{{ route('pimpinan.laporan.index') }}"
                class="rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-600 hover:bg-slate-50">
                Kembali
            </a>

            <button onclick="window.print()" type="button"
                class="rounded-xl bg-blue-900 px-4 py-2.5 text-sm font-semibold text-white hover:bg-blue-800">
                Cetak Laporan
            </button>
        </div>
    </div>

    {{-- Filter --}}
    <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm print:hidden">
        <form method="GET" action="{{ route('pimpinan.laporan.buku') }}"
            class="grid grid-cols-1 gap-3 md:grid-cols-4">

            <div class="md:col-span-2">
                <label class="mb-1.5 block text-sm font-semibold text-slate-700">
                    Cari Buku
                </label>
                <input type="text" name="cari"
                    value="{{ request('cari') }}"
                    placeholder="Kode, judul, penulis, penerbit..."
                    class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm">
            </div>

            <div>
                <label class="mb-1.5 block text-sm font-semibold text-slate-700">
                    Kategori
                </label>
                <select name="kategori_id"
                    class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm">
                    <option value="">Semua Kategori</option>
                    @foreach($kategori as $item)
                        <option value="{{ $item->id }}"
                            @selected(request('kategori_id') == $item->id)>
                            {{ $item->nama_kategori }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="mb-1.5 block text-sm font-semibold text-slate-700">
                    Status
                </label>
                <select name="status"
                    class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm">
                    <option value="">Semua Status</option>
                    <option value="Aktif" @selected(request('status') === 'Aktif')>
                        Aktif
                    </option>
                    <option value="Tidak Aktif" @selected(request('status') === 'Tidak Aktif')>
                        Tidak Aktif
                    </option>
                </select>
            </div>

            <div class="flex gap-2 md:col-span-4">
                <button type="submit"
                    class="rounded-xl bg-blue-900 px-5 py-2.5 text-sm font-semibold text-white">
                    Terapkan Filter
                </button>

                <a href="{{ route('pimpinan.laporan.buku') }}"
                    class="rounded-xl border border-slate-300 px-5 py-2.5 text-sm font-semibold text-slate-600">
                    Reset
                </a>
            </div>
        </form>
    </div>

    {{-- Tabel Laporan --}}
    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

        <div class="flex flex-col gap-2 border-b border-slate-200 px-5 py-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="font-bold text-slate-800">
                    Daftar Koleksi Buku
                </h2>
                <p class="mt-1 text-xs text-slate-500">
                    Jumlah data sesuai filter: {{ $buku->total() }} buku
                </p>
            </div>

            <p class="text-xs text-slate-500">
                Dicetak: {{ now()->format('d/m/Y H:i') }}
            </p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[1100px] text-left text-sm">
                <thead class="bg-slate-50 text-slate-600">
                    <tr>
                        <th class="px-4 py-3">No.</th>
                        <th class="px-4 py-3">Kode Buku</th>
                        <th class="px-4 py-3">Judul Buku</th>
                        <th class="px-4 py-3">Kategori</th>
                        <th class="px-4 py-3">Penulis</th>
                        <th class="px-4 py-3">Penerbit</th>
                        <th class="px-4 py-3">Tahun</th>
                        <th class="px-4 py-3 text-center">Stok</th>
                        <th class="px-4 py-3 text-center">Status</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100">
                    @forelse($buku as $index => $item)
                        <tr>
                            <td class="px-4 py-3">
                                {{ $buku->firstItem() + $index }}
                            </td>
                            <td class="px-4 py-3 font-medium text-slate-700">
                                {{ $item->kode_buku }}
                            </td>
                            <td class="px-4 py-3 font-semibold text-slate-800">
                                {{ $item->judul }}
                            </td>
                            <td class="px-4 py-3">
                                {{ $item->kategori->nama_kategori ?? '-' }}
                            </td>
                            <td class="px-4 py-3">
                                {{ $item->penulis }}
                            </td>
                            <td class="px-4 py-3">
                                {{ $item->penerbit }}
                            </td>
                            <td class="px-4 py-3">
                                {{ $item->tahun_terbit }}
                            </td>
                            <td class="px-4 py-3 text-center">
                                {{ $item->stok }}
                            </td>
                            <td class="px-4 py-3 text-center">
                                {{ $item->status }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="px-5 py-12 text-center text-slate-500">
                                Tidak ada data buku yang ditemukan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($buku->hasPages())
            <div class="border-t border-slate-200 px-5 py-4 print:hidden">
                {{ $buku->links() }}
            </div>
        @endif
    </div>

</div>

<style>
    @media print {
        body {
            background: white !important;
        }

        aside, nav, header, footer {
            display: none !important;
        }

        main {
            margin: 0 !important;
            padding: 0 !important;
            width: 100% !important;
        }

        .print\:hidden {
            display: none !important;
        }

        table {
            width: 100% !important;
            min-width: 0 !important;
            font-size: 10px !important;
        }

        th, td {
            padding: 6px !important;
        }
    }
</style>
@endsection
e
