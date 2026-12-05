
@extends('layouts.app')

@section('content')
<div class="space-y-6">

    {{-- Header --}}
    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-slate-800">
                Laporan Data Peminjaman
            </h1>
            <p class="mt-1 text-sm text-slate-500">
                Informasi seluruh transaksi peminjaman buku perpustakaan.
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
            <p class="text-sm text-slate-500">Total Transaksi</p>
            <p class="mt-2 text-3xl font-bold text-slate-800">
                {{ $peminjaman->total() }}
            </p>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-sm text-slate-500">Menunggu Persetujuan</p>
            <p class="mt-2 text-3xl font-bold text-amber-600">
                {{ $peminjaman->getCollection()->where('status', 'Menunggu Persetujuan')->count() }}
            </p>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-sm text-slate-500">Sedang Dipinjam</p>
            <p class="mt-2 text-3xl font-bold text-blue-700">
                {{ $peminjaman->getCollection()->where('status', 'Sedang Dipinjam')->count() }}
            </p>
        </div>
    </div>

    {{-- Pencarian dan Filter --}}
    <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
        <form action="{{ route('pimpinan.laporan.peminjaman') }}" method="GET"
            class="grid grid-cols-1 gap-3 md:grid-cols-3">

            <input type="text"
                name="cari"
                value="{{ request('cari') }}"
                placeholder="Cari nomor, nama, NIM, atau judul buku..."
                class="rounded-xl border-slate-300 text-sm focus:border-blue-800 focus:ring-blue-800">

            <select name="status"
                class="rounded-xl border-slate-300 text-sm focus:border-blue-800 focus:ring-blue-800">
                <option value="">Semua Status</option>
                <option value="Menunggu Persetujuan" @selected(request('status') == 'Menunggu Persetujuan')>Menunggu Persetujuan</option>
                <option value="Disetujui" @selected(request('status') == 'Disetujui')>Disetujui</option>
                <option value="Sedang Dipinjam" @selected(request('status') == 'Sedang Dipinjam')>Sedang Dipinjam</option>
                <option value="Ditolak" @selected(request('status') == 'Ditolak')>Ditolak</option>
                <option value="Dibatalkan" @selected(request('status') == 'Dibatalkan')>Dibatalkan</option>
                <option value="Selesai" @selected(request('status') == 'Selesai')>Selesai</option>
            </select>

            <div class="flex gap-2">
                <button type="submit"
                    class="flex-1 rounded-xl bg-blue-900 px-4 py-2.5 text-sm font-semibold text-white hover:bg-blue-800">
                    Cari
                </button>

                <a href="{{ route('pimpinan.laporan.peminjaman') }}"
                    class="rounded-xl border border-slate-300 px-4 py-2.5 text-sm font-semibold text-slate-600 hover:bg-slate-50">
                    Reset
                </a>
            </div>
        </form>
    </div>

    {{-- Tabel Peminjaman --}}
    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

        <div class="border-b border-slate-200 px-5 py-4">
            <h2 class="font-bold text-slate-800">Daftar Transaksi Peminjaman</h2>
            <p class="mt-1 text-sm text-slate-500">
                Data transaksi peminjaman anggota perpustakaan.
            </p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[1100px] text-left text-sm">

                <thead class="bg-slate-50 text-slate-600">
                    <tr>
                        <th class="px-5 py-4">No.</th>
                        <th class="px-5 py-4">Nomor Peminjaman</th>
                        <th class="px-5 py-4">Anggota</th>
                        <th class="px-5 py-4">Daftar Buku</th>
                        <th class="px-5 py-4">Tanggal Pengajuan</th>
                        <th class="px-5 py-4">Tanggal Pinjam</th>
                        <th class="px-5 py-4">Batas Pengembalian</th>
                        <th class="px-5 py-4">Status</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100">

                    @forelse($peminjaman as $index => $item)
                        <tr class="hover:bg-slate-50">

                            <td class="px-5 py-4">
                                {{ $peminjaman->firstItem() + $index }}
                            </td>

                            <td class="px-5 py-4 font-semibold text-slate-800">
                                {{ $item->nomor_peminjaman }}
                            </td>

                            <td class="px-5 py-4">
                                <p class="font-semibold text-slate-800">
                                    {{ $item->anggota->nama_lengkap ?? '-' }}
                                </p>
                                <p class="text-xs text-slate-500">
                                    NIM: {{ $item->anggota->nim ?? '-' }}
                                </p>
                            </td>

                            <td class="px-5 py-4">
                                @foreach($item->detailPeminjaman as $detail)
                                    <p class="mb-1 text-slate-700">
                                        {{ $detail->buku->judul ?? 'Buku tidak ditemukan' }}
                                    </p>
                                @endforeach
                            </td>

                            <td class="px-5 py-4 text-slate-600">
                                {{ $item->created_at?->format('d-m-Y') ?? '-' }}
                            </td>

                            <td class="px-5 py-4 text-slate-600">
                                {{ $item->tanggal_pinjam ? \Carbon\Carbon::parse($item->tanggal_pinjam)->format('d-m-Y') : '-' }}
                            </td>

                            <td class="px-5 py-4 text-slate-600">
                                {{ $item->tanggal_jatuh_tempo ? \Carbon\Carbon::parse($item->tanggal_jatuh_tempo)->format('d-m-Y') : '-' }}
                            </td>

                            <td class="px-5 py-4">
                                @php
                                    $warnaStatus = match($item->status) {
                                        'Menunggu Persetujuan' => 'bg-amber-100 text-amber-700',
                                        'Disetujui' => 'bg-blue-100 text-blue-700',
                                        'Sedang Dipinjam' => 'bg-indigo-100 text-indigo-700',
                                        'Selesai' => 'bg-emerald-100 text-emerald-700',
                                        'Ditolak' => 'bg-rose-100 text-rose-700',
                                        'Dibatalkan' => 'bg-slate-100 text-slate-600',
                                        default => 'bg-slate-100 text-slate-600',
                                    };
                                @endphp

                                <span class="inline-flex whitespace-nowrap rounded-full px-3 py-1 text-xs font-semibold {{ $warnaStatus }}">
                                    {{ $item->status }}
                                </span>
                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-5 py-12 text-center text-slate-500">
                                Belum ada data peminjaman yang sesuai.
                            </td>
                        </tr>
                    @endforelse

                </tbody>
            </table>
        </div>

        <div class="border-t border-slate-200 px-5 py-4">
            {{ $peminjaman->links() }}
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
        form,
        .pagination {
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

