
@extends('layouts.app')

@section('content')
<div class="page-container space-y-6">

    {{-- Header Halaman --}}
    <div class="rounded-2xl bg-gradient-to-r from-[#091a36] via-[#10264d] to-[#1d477d] p-6 text-white shadow-lg sm:p-7">
        <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
            <div>
                <p class="mb-2 text-xs font-semibold uppercase tracking-[0.2em] text-[#e3bd68]">
                    Pusat Informasi Perpustakaan
                </p>
                <h1 class="text-2xl font-bold sm:text-3xl">
                    Laporan Perpustakaan
                </h1>
                <p class="mt-2 max-w-2xl text-sm leading-relaxed text-blue-100">
                    Ringkasan dan informasi data Perpustakaan Digital Universitas Prabumulih.
                </p>
            </div>

            <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl border border-[#e3bd68]/40 bg-white/10 text-2xl text-[#f5dfa1]">
                ▤
            </div>
        </div>
    </div>

    {{-- Statistik --}}
    @php
        $statistik = [
            ['judul' => 'Total Buku', 'jumlah' => $totalBuku, 'icon' => '▤'],
            ['judul' => 'Total Anggota', 'jumlah' => $totalAnggota, 'icon' => '♙'],
            ['judul' => 'Peminjaman', 'jumlah' => $totalPeminjaman, 'icon' => '⇄'],
            ['judul' => 'Pengembalian', 'jumlah' => $totalPengembalian, 'icon' => '↩'],
            ['judul' => 'Data Denda', 'jumlah' => $totalDenda, 'icon' => '◎'],
        ];
    @endphp

    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-5">
        @foreach($statistik as $stat)
            <div class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-[#10264d] to-[#1d477d] p-5 text-white shadow-md transition duration-200 hover:-translate-y-1 hover:shadow-lg">
                <div class="absolute -right-5 -top-5 h-24 w-24 rounded-full bg-white/5"></div>

                <div class="relative flex items-start justify-between gap-3">
                    <div>
                        <p class="text-sm font-medium text-blue-100">
                            {{ $stat['judul'] }}
                        </p>
                        <p class="mt-3 text-3xl font-bold text-[#f5dfa1]">
                            {{ number_format($stat['jumlah'], 0, ',', '.') }}
                        </p>
                        <p class="mt-2 text-xs text-blue-200">
                            Data tercatat
                        </p>
                    </div>

                    <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl border border-[#e3bd68]/30 bg-white/10 text-xl text-[#f5dfa1]">
                        {{ $stat['icon'] }}
                    </div>
                </div>

                <div class="mt-4 h-1 w-full overflow-hidden rounded-full bg-white/15">
                    <div class="h-full w-2/3 rounded-full bg-gradient-to-r from-[#d8bd83] to-[#f5dfa1]"></div>
                </div>
            </div>
        @endforeach
    </div>

    {{-- Daftar Laporan --}}
    <div class="overflow-hidden rounded-2xl border border-[#dce5f2] bg-white shadow-sm">

        {{-- Judul Tabel --}}
        <div class="flex flex-col justify-between gap-3 border-b border-[#dce5f2] bg-gradient-to-r from-[#edf3fc] to-white px-5 py-5 sm:flex-row sm:items-center sm:px-6">
            <div>
                <div class="flex items-center gap-2">
                    <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-[#10264d] text-lg text-[#f5dfa1]">
                        ▤
                    </span>
                    <h2 class="text-lg font-bold text-[#10264d]">
                        Daftar Laporan
                    </h2>
                </div>
                <p class="mt-2 text-sm text-slate-500">
                    Pilih jenis laporan yang ingin dilihat.
                </p>
            </div>

            <span class="inline-flex w-fit items-center rounded-full border border-[#e3bd68]/50 bg-[#fff9e9] px-3 py-1.5 text-xs font-semibold text-[#80601e]">
                5 Jenis Laporan
            </span>
        </div>

        @php
            $daftarLaporan = [
                [
                    'nama' => 'Laporan Data Buku',
                    'keterangan' => 'Informasi seluruh koleksi buku perpustakaan.',
                    'jumlah' => $totalBuku,
                    'route' => route('admin.laporan.buku'),
                    'icon' => '▤',
                ],
                [
                    'nama' => 'Laporan Data Anggota',
                    'keterangan' => 'Informasi seluruh anggota perpustakaan.',
                    'jumlah' => $totalAnggota,
                    'route' => route('admin.laporan.anggota'),
                    'icon' => '♙',
                ],
                [
                    'nama' => 'Laporan Peminjaman',
                    'keterangan' => 'Informasi seluruh transaksi peminjaman.',
                    'jumlah' => $totalPeminjaman,
                    'route' => route('admin.laporan.peminjaman'),
                    'icon' => '⇄',
                ],
                [
                    'nama' => 'Laporan Pengembalian',
                    'keterangan' => 'Informasi seluruh transaksi pengembalian.',
                    'jumlah' => $totalPengembalian,
                    'route' => route('admin.laporan.pengembalian'),
                    'icon' => '↩',
                ],
                [
                    'nama' => 'Laporan Denda',
                    'keterangan' => 'Informasi denda dan pembayaran anggota.',
                    'jumlah' => $totalDenda,
                    'route' => route('admin.laporan.denda'),
                    'icon' => '◎',
                ],
            ];
        @endphp

        <div class="overflow-x-auto">
            <table class="w-full min-w-[760px] text-left text-sm">
                <thead class="bg-[#10264d] text-white">
                    <tr>
                        <th class="px-5 py-4 text-center font-semibold">No.</th>
                        <th class="px-5 py-4 font-semibold">Jenis Laporan</th>
                        <th class="px-5 py-4 font-semibold">Keterangan</th>
                        <th class="px-5 py-4 text-center font-semibold">Total Data</th>
                        <th class="px-5 py-4 text-center font-semibold">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-[#e5ebf4]">
                    @foreach($daftarLaporan as $index => $laporan)
                        <tr class="transition hover:bg-[#edf3fc]">
                            <td class="px-5 py-4 text-center">
                                <span class="inline-flex h-8 w-8 items-center justify-center rounded-lg bg-[#eaf2ff] font-semibold text-[#10264d]">
                                    {{ $index + 1 }}
                                </span>
                            </td>

                            <td class="px-5 py-4">
                                <div class="flex items-center gap-3">
                                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl border border-[#e3bd68]/40 bg-gradient-to-br from-[#10264d] to-[#1d477d] text-lg text-[#f5dfa1]">
                                        {{ $laporan['icon'] }}
                                    </span>
                                    <span class="font-bold text-[#10264d]">
                                        {{ $laporan['nama'] }}
                                    </span>
                                </div>
                            </td>

                            <td class="px-5 py-4 leading-relaxed text-slate-500">
                                {{ $laporan['keterangan'] }}
                            </td>

                            <td class="px-5 py-4 text-center">
                                <span class="inline-flex min-w-12 items-center justify-center rounded-lg border border-[#dce5f2] bg-[#edf3fc] px-3 py-2 font-bold text-[#10264d]">
                                    {{ number_format($laporan['jumlah'], 0, ',', '.') }}
                                </span>
                            </td>

                            <td class="px-5 py-4 text-center">
                                <a href="{{ $laporan['route'] }}"
                                   class="inline-flex items-center justify-center gap-2 whitespace-nowrap rounded-lg bg-gradient-to-r from-[#10264d] to-[#1d477d] px-4 py-2.5 text-xs font-bold text-white shadow-sm transition hover:from-[#183d73] hover:to-[#2864ad] hover:shadow-md">
                                    <span>Lihat Laporan</span>
                                    <span class="text-[#f5dfa1]">→</span>
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{-- Footer Tabel --}}
        <div class="border-t border-[#dce5f2] bg-[#f2f6fd] px-5 py-3">
            <p class="text-xs text-slate-500">
                <span class="font-semibold text-[#10264d]">Informasi:</span>
                Pilih tombol Lihat Laporan untuk membuka rincian data sesuai kategori laporan.
            </p>
        </div>
    </div>

</div>
@endsection
