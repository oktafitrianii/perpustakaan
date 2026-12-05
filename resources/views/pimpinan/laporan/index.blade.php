
@extends('layouts.app')

@section('content')
<div class="space-y-6">

    {{-- Header --}}
    <div>
        <h1 class="text-2xl font-bold text-slate-800">
            Laporan Perpustakaan
        </h1>
        <p class="mt-1 text-sm text-slate-500">
            Ringkasan dan informasi data Perpustakaan Digital Universitas Prabumulih.
        </p>
    </div>

    {{-- Statistik --}}
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-5">

        @php
            $statistik = [
                ['judul' => 'Total Buku', 'jumlah' => $totalBuku],
                ['judul' => 'Total Anggota', 'jumlah' => $totalAnggota],
                ['judul' => 'Peminjaman', 'jumlah' => $totalPeminjaman],
                ['judul' => 'Pengembalian', 'jumlah' => $totalPengembalian],
                ['judul' => 'Data Denda', 'jumlah' => $totalDenda],
            ];
        @endphp

        @foreach($statistik as $stat)
            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <p class="text-sm font-medium text-slate-500">
                    {{ $stat['judul'] }}
                </p>
                <p class="mt-3 text-3xl font-bold text-slate-800">
                    {{ number_format($stat['jumlah'], 0, ',', '.') }}
                </p>
                <p class="mt-1 text-xs text-slate-400">
                    Data tercatat
                </p>
            </div>
        @endforeach

    </div>

    {{-- Daftar Laporan --}}
    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

        <div class="border-b border-slate-200 px-5 py-4">
            <h2 class="font-bold text-slate-800">
                Daftar Laporan
            </h2>
            <p class="mt-1 text-sm text-slate-500">
                Pilih jenis laporan yang ingin dilihat.
            </p>
        </div>

        @php
            $daftarLaporan = [
                [
                    'nama' => 'Laporan Data Buku',
                    'keterangan' => 'Informasi seluruh koleksi buku perpustakaan.',
                    'jumlah' => $totalBuku,
                    'route' => route('pimpinan.laporan.buku'),
                ],
                [
                    'nama' => 'Laporan Data Anggota',
                    'keterangan' => 'Informasi seluruh anggota perpustakaan.',
                    'jumlah' => $totalAnggota,
                    'route' => route('pimpinan.laporan.anggota'),
                ],
                [
                    'nama' => 'Laporan Peminjaman',
    'keterangan' => 'Informasi seluruh transaksi peminjaman.',
    'jumlah' => $totalPeminjaman,
    'route' => route('pimpinan.laporan.peminjaman'),
                ],
                [
    'nama' => 'Laporan Pengembalian',
    'keterangan' => 'Informasi seluruh transaksi pengembalian.',
    'jumlah' => $totalPengembalian,
    'route' => route('pimpinan.laporan.pengembalian'),
],
                [
    'nama' => 'Laporan Denda',
    'keterangan' => 'Informasi denda dan pembayaran anggota.',
    'jumlah' => $totalDenda,
    'route' => route('pimpinan.laporan.denda'),
],
            ];
        @endphp

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">

                <thead class="bg-slate-50 text-slate-600">
                    <tr>
                        <th class="px-5 py-4">No.</th>
                        <th class="px-5 py-4">Jenis Laporan</th>
                        <th class="px-5 py-4">Keterangan</th>
                        <th class="px-5 py-4 text-center">Total Data</th>
                        <th class="px-5 py-4 text-center">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100">

                    @foreach($daftarLaporan as $index => $laporan)
                        <tr class="hover:bg-slate-50">

                            <td class="px-5 py-4">
                                {{ $index + 1 }}
                            </td>

                            <td class="px-5 py-4 font-semibold text-slate-800">
                                {{ $laporan['nama'] }}
                            </td>

                            <td class="px-5 py-4 text-slate-500">
                                {{ $laporan['keterangan'] }}
                            </td>

                            <td class="px-5 py-4 text-center font-semibold text-slate-700">
                                {{ number_format($laporan['jumlah'], 0, ',', '.') }}
                            </td>

                            <td class="px-5 py-4 text-center">
                                @if(isset($laporan['route']))
                                    <a href="{{ $laporan['route'] }}"
                                        class="inline-flex whitespace-nowrap rounded-lg bg-blue-900 px-3 py-2 text-xs font-semibold text-white hover:bg-blue-800">
                                        Lihat Laporan
                                    </a>
                                @else
                                    <span class="inline-flex whitespace-nowrap rounded-lg bg-slate-100 px-3 py-2 text-xs font-semibold text-slate-500">
                                        Segera Tersedia
                                    </span>
                                @endif
                            </td>

                        </tr>
                    @endforeach

                </tbody>
            </table>
        </div>

    </div>

</div>
@endsection

