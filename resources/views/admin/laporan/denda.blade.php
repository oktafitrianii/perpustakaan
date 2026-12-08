
@extends('layouts.app')

@section('content')
<div class="space-y-6">

    {{-- Header Laporan --}}
    <div class="relative overflow-hidden rounded-2xl bg-gradient-to-r from-[#091a36] via-[#10264d] to-[#1d477d] p-6 text-white shadow-lg print:rounded-none print:bg-white print:p-0 print:text-black print:shadow-none">
        <div class="relative z-10 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <p class="text-xs font-semibold uppercase tracking-[0.2em] text-[#e3bd68] print:text-gray-600">
                    Perpustakaan Digital Universitas Prabumulih
                </p>
                <h1 class="mt-2 text-2xl font-bold sm:text-3xl print:text-xl">
                    Laporan Data Denda
                </h1>
                <p class="mt-2 text-sm text-blue-100 print:text-gray-600">
                    Informasi denda keterlambatan dan pembayaran anggota perpustakaan.
                </p>
                <p class="mt-3 text-xs text-blue-200 print:text-gray-500">
                    Dicetak pada: {{ now()->translatedFormat('d F Y, H:i') }} WIB
                </p>
            </div>

            <div class="flex flex-wrap gap-2 print:hidden">
                <a href="{{ route('admin.laporan.index') }}"
                    class="rounded-xl border border-white/30 bg-white/10 px-5 py-3 text-sm font-semibold text-white transition hover:bg-white/20">
                    ← Kembali
                </a>

                <button onclick="window.print()"
                    class="rounded-xl border border-[#e3bd68]/50 bg-[#e3bd68] px-5 py-3 text-sm font-bold text-[#091a36] shadow-md transition hover:bg-[#f5dfa1]">
                    Cetak Laporan
                </button>
            </div>
        </div>

        <div class="absolute -right-12 -top-20 h-64 w-64 rounded-full border-[30px] border-white/5 print:hidden"></div>
        <div class="absolute -bottom-24 right-40 h-48 w-48 rounded-full bg-blue-400/10 print:hidden"></div>
    </div>

    {{-- Statistik --}}
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-3 print:grid-cols-3 print:gap-2">

        <div class="rounded-2xl border border-blue-900/20 bg-gradient-to-br from-[#091a36] to-[#1d477d] p-5 text-white shadow-md print:rounded-lg print:border print:border-gray-400 print:bg-white print:p-3 print:text-black print:shadow-none">
            <p class="text-sm text-blue-100 print:text-xs print:text-gray-600">Total Data Denda</p>
            <p class="mt-2 text-3xl font-bold text-[#e3bd68] print:text-xl print:text-black">
                {{ $denda->total() }}
            </p>
            <p class="mt-1 text-xs text-blue-200 print:hidden">Seluruh data denda</p>
        </div>

        <div class="rounded-2xl border border-blue-900/20 bg-gradient-to-br from-[#10264d] to-[#2864ad] p-5 text-white shadow-md print:rounded-lg print:border print:border-gray-400 print:bg-white print:p-3 print:text-black print:shadow-none">
            <p class="text-sm text-blue-100 print:text-xs print:text-gray-600">Belum Dibayar</p>
            <p class="mt-2 text-3xl font-bold text-[#e3bd68] print:text-xl print:text-black">
                {{ $denda->getCollection()->where('status_pembayaran', 'Belum Dibayar')->count() }}
            </p>
            <p class="mt-1 text-xs text-blue-200 print:hidden">Denda yang belum dilunasi</p>
        </div>

        <div class="rounded-2xl border border-blue-900/20 bg-gradient-to-br from-[#183d73] to-[#2864ad] p-5 text-white shadow-md print:rounded-lg print:border print:border-gray-400 print:bg-white print:p-3 print:text-black print:shadow-none">
            <p class="text-sm text-blue-100 print:text-xs print:text-gray-600">Sudah Dibayar</p>
            <p class="mt-2 text-3xl font-bold text-[#e3bd68] print:text-xl print:text-black">
                {{ $denda->getCollection()->where('status_pembayaran', 'Sudah Dibayar')->count() }}
            </p>
            <p class="mt-1 text-xs text-blue-200 print:hidden">Denda yang telah dilunasi</p>
        </div>

    </div>

    {{-- Pencarian dan Filter --}}
    <div class="rounded-2xl border border-blue-100 bg-white p-5 shadow-sm print:hidden">
        <div class="mb-4">
            <h2 class="font-bold text-[#10264d]">Pencarian dan Filter Data</h2>
            <p class="mt-1 text-xs text-slate-500">
                Cari data berdasarkan anggota, buku, nomor peminjaman, atau status pembayaran.
            </p>
        </div>

        <form action="{{ route('admin.laporan.denda') }}"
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
                    class="flex-1 rounded-xl bg-[#10264d] px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-[#183d73]">
                    Cari
                </button>

                <a href="{{ route('admin.laporan.denda') }}"
                    class="rounded-xl border border-slate-300 px-4 py-2.5 text-sm font-semibold text-slate-600 transition hover:bg-blue-50">
                    Reset
                </a>
            </div>

        </form>
    </div>

    {{-- Tabel Denda --}}
    <div class="overflow-hidden rounded-2xl border border-blue-100 bg-white shadow-sm print:overflow-visible print:rounded-none print:border-0 print:shadow-none">

        <div class="border-b border-blue-100 bg-gradient-to-r from-blue-50 to-white px-5 py-4 print:border-b-2 print:border-gray-700 print:bg-white print:px-0 print:py-3">
            <h2 class="font-bold text-[#10264d] print:text-black">
                Daftar Denda Anggota
            </h2>
            <p class="mt-1 text-sm text-slate-500 print:text-xs print:text-gray-600">
                Rincian denda berdasarkan transaksi pengembalian buku.
            </p>
        </div>

        <div class="overflow-x-auto print:overflow-visible">

            <table class="w-full min-w-[1300px] text-left text-sm print:min-w-0 print:table-fixed print:text-[7px]">

                <colgroup>
                    <col style="width: 4%">
                    <col style="width: 12%">
                    <col style="width: 15%">
                    <col style="width: 15%">
                    <col style="width: 8%">
                    <col style="width: 10%">
                    <col style="width: 11%">
                    <col style="width: 11%">
                    <col style="width: 14%">
                </colgroup>

                <thead class="bg-[#10264d] text-white print:bg-gray-200 print:text-black">
                    <tr>
                        <th class="px-5 py-4 font-semibold print:px-1 print:py-2">No.</th>
                        <th class="px-5 py-4 font-semibold print:px-1 print:py-2">Nomor Peminjaman</th>
                        <th class="px-5 py-4 font-semibold print:px-1 print:py-2">Anggota</th>
                        <th class="px-5 py-4 font-semibold print:px-1 print:py-2">Judul Buku</th>
                        <th class="px-5 py-4 font-semibold print:px-1 print:py-2">Jumlah Hari</th>
                        <th class="px-5 py-4 font-semibold print:px-1 print:py-2">Tarif / Hari</th>
                        <th class="px-5 py-4 font-semibold print:px-1 print:py-2">Total Denda</th>
                        <th class="px-5 py-4 font-semibold print:px-1 print:py-2">Metode Pembayaran</th>
                        <th class="px-5 py-4 font-semibold print:px-1 print:py-2">Status Pembayaran</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-blue-50 print:divide-gray-300">

                    @forelse($denda as $index => $item)

                        <tr class="transition hover:bg-blue-50/70 print:hover:bg-white">

                            <td class="px-5 py-4 text-slate-600 print:px-1 print:py-2 print:align-top">
                                {{ $denda->firstItem() + $index }}
                            </td>

                            <td class="px-5 py-4 font-semibold text-[#10264d] print:px-1 print:py-2 print:break-words print:align-top print:text-black">
                                {{ $item->pengembalian->detailPeminjaman->peminjaman->nomor_peminjaman ?? '-' }}
                            </td>

                            <td class="px-5 py-4 print:px-1 print:py-2 print:break-words print:align-top">
                                <p class="font-semibold text-slate-800 print:text-black">
                                    {{ $item->pengembalian->detailPeminjaman->peminjaman->anggota->nama_lengkap ?? '-' }}
                                </p>
                                <p class="mt-1 text-xs text-slate-500 print:text-[6px] print:text-gray-600">
                                    NIM: {{ $item->pengembalian->detailPeminjaman->peminjaman->anggota->nim ?? '-' }}
                                </p>
                            </td>

                            <td class="px-5 py-4 text-slate-700 print:px-1 print:py-2 print:break-words print:align-top print:text-black">
                                {{ $item->pengembalian->detailPeminjaman->buku->judul ?? '-' }}
                            </td>

                            <td class="px-5 py-4 text-center text-slate-700 print:px-1 print:py-2 print:break-words print:align-top print:text-black">
                                {{ $item->jumlah_hari }} hari
                            </td>

                            <td class="px-5 py-4 text-slate-700 print:px-1 print:py-2 print:break-words print:align-top print:text-black">
                                Rp{{ number_format($item->tarif_per_hari, 0, ',', '.') }}
                            </td>

                            <td class="px-5 py-4 font-bold text-[#10264d] print:px-1 print:py-2 print:break-words print:align-top print:text-black">
                                Rp{{ number_format($item->jumlah_denda, 0, ',', '.') }}
                            </td>

                            <td class="px-5 py-4 text-slate-600 print:px-1 print:py-2 print:break-words print:align-top print:text-black">
                                @php
                                    $metode = $item->pembayaran
                                        ->where('status', 'Berhasil')
                                        ->first()?->metode;
                                @endphp

                                {{ $metode ?? '-' }}
                            </td>

                            <td class="px-5 py-4 print:px-1 print:py-2 print:break-words print:align-top">
                                @php
                                    $warnaStatus = match($item->status_pembayaran) {
                                        'Belum Dibayar' => 'bg-rose-100 text-rose-700',
                                        'Menunggu Verifikasi' => 'bg-amber-100 text-amber-700',
                                        'Ditolak' => 'bg-orange-100 text-orange-700',
                                        'Sudah Dibayar' => 'bg-emerald-100 text-emerald-700',
                                        default => 'bg-slate-100 text-slate-600',
                                    };
                                @endphp

                                <span class="inline-flex whitespace-nowrap rounded-full px-3 py-1 text-xs font-semibold {{ $warnaStatus }} print:rounded-none print:bg-white print:px-0 print:py-0 print:text-[7px] print:text-black">
                                    {{ $item->status_pembayaran }}
                                </span>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="9" class="px-5 py-12 text-center text-slate-500 print:px-1 print:py-6 print:text-black">
                                Belum ada data denda yang sesuai.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        <div class="border-t border-blue-100 bg-blue-50/50 px-5 py-4 print:hidden">
            {{ $denda->links() }}
        </div>

    </div>

    {{-- Footer Cetak --}}
    <div class="hidden print:block print:mt-6">
        <p class="text-right text-[9px] text-gray-600">
            Perpustakaan Digital Universitas Prabumulih
        </p>
    </div>

</div>

<style>
    @page {
        size: A4 portrait;
        margin: 8mm;
    }

    @media print {
        html, body {
            width: 100% !important;
            margin: 0 !important;
            padding: 0 !important;
            background: white !important;
            color: #111827 !important;
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
        }

        aside,
        nav,
        header,
        footer,
        button,
        form,
        .print\:hidden {
            display: none !important;
        }

        main,
        .app-main,
        .page-container {
            width: 100% !important;
            max-width: 100% !important;
            margin: 0 !important;
            padding: 0 !important;
        }

        .space-y-6 > :not([hidden]) ~ :not([hidden]) {
            margin-top: 10px !important;
        }

        .shadow-sm,
        .shadow-md,
        .shadow-lg {
            box-shadow: none !important;
        }

        .overflow-hidden,
        .overflow-x-auto {
            overflow: visible !important;
        }

        table {
            width: 100% !important;
            min-width: 0 !important;
            table-layout: fixed !important;
            border-collapse: collapse !important;
        }

        th, td {
            border: 1px solid #9ca3af !important;
            overflow-wrap: anywhere !important;
            word-break: break-word !important;
            vertical-align: top !important;
        }

        thead {
            display: table-header-group;
        }

        tr {
            page-break-inside: avoid;
            break-inside: avoid;
        }

        .rounded-2xl {
            border-radius: 0 !important;
        }

        a {
            color: black !important;
            text-decoration: none !important;
        }
    }
</style>
@endsection
