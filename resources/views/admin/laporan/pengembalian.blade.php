
@extends('layouts.app')

@section('content')
<div class="space-y-6">

    {{-- HEADER WEBSITE: DESAIN ASLI --}}
    <div class="relative overflow-hidden rounded-2xl bg-gradient-to-r from-[#091a36] via-[#10264d] to-[#1d477d] p-6 text-white shadow-lg print:hidden">
        <div class="relative z-10 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <p class="text-xs font-semibold uppercase tracking-[0.2em] text-[#e3bd68]">
                    Perpustakaan Digital Universitas Prabumulih
                </p>
                <h1 class="mt-2 text-2xl font-bold sm:text-3xl">
                    Laporan Data Pengembalian
                </h1>
                <p class="mt-2 text-sm text-blue-100">
                    Informasi transaksi pengembalian buku anggota perpustakaan.
                </p>
                <p class="mt-3 text-xs text-blue-200">
                    Dicetak pada: {{ now()->translatedFormat('d F Y, H:i') }} WIB
                </p>
            </div>

            <div class="flex flex-wrap gap-2">
                <a href="{{ route('admin.laporan.index') }}"
                   class="rounded-xl border border-white/30 bg-white/10 px-5 py-3 text-sm font-semibold text-white transition hover:bg-white/20">
                    ← Kembali
                </a>

                <button onclick="window.print()" type="button"
                        class="rounded-xl border border-[#e3bd68]/50 bg-[#e3bd68] px-5 py-3 text-sm font-bold text-[#091a36] shadow-md transition hover:bg-[#f5dfa1]">
                    Cetak Laporan
                </button>
            </div>
        </div>

        <div class="absolute -right-12 -top-20 h-64 w-64 rounded-full border-[30px] border-white/5 print:hidden"></div>
        <div class="absolute -bottom-24 right-40 h-48 w-48 rounded-full bg-blue-400/10 print:hidden"></div>
    </div>

    {{-- STATISTIK WEBSITE: DESAIN ASLI --}}
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-3 print:hidden">

        <div class="rounded-2xl border border-blue-900/20 bg-gradient-to-br from-[#091a36] to-[#1d477d] p-5 text-white shadow-md">
            <p class="text-sm text-blue-100">Total Pengembalian</p>
            <p class="mt-2 text-3xl font-bold text-[#e3bd68]">
                {{ $pengembalian->total() }}
            </p>
            <p class="mt-1 text-xs text-blue-200">Seluruh transaksi pengembalian</p>
        </div>

        <div class="rounded-2xl border border-blue-900/20 bg-gradient-to-br from-[#10264d] to-[#2864ad] p-5 text-white shadow-md">
            <p class="text-sm text-blue-100">Kondisi Buku Baik</p>
            <p class="mt-2 text-3xl font-bold text-[#e3bd68]">
                {{ $pengembalian->getCollection()->where('kondisi_buku', 'Baik')->count() }}
            </p>
            <p class="mt-1 text-xs text-blue-200">Buku dikembalikan dalam kondisi baik</p>
        </div>

        <div class="rounded-2xl border border-blue-900/20 bg-gradient-to-br from-[#183d73] to-[#2864ad] p-5 text-white shadow-md">
            <p class="text-sm text-blue-100">Buku Rusak / Hilang</p>
            <p class="mt-2 text-3xl font-bold text-[#e3bd68]">
                {{ $pengembalian->getCollection()->whereIn('kondisi_buku', ['Rusak', 'Hilang'])->count() }}
            </p>
            <p class="mt-1 text-xs text-blue-200">Buku dengan kondisi khusus</p>
        </div>

    </div>

    {{-- PENCARIAN DAN FILTER: DESAIN ASLI --}}
    <div class="rounded-2xl border border-blue-100 bg-white p-5 shadow-sm print:hidden">
        <div class="mb-4">
            <h2 class="font-bold text-[#10264d]">Pencarian dan Filter Data</h2>
            <p class="mt-1 text-xs text-slate-500">
                Temukan transaksi berdasarkan kata kunci atau kondisi buku.
            </p>
        </div>

        <form action="{{ route('admin.laporan.pengembalian') }}"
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
                <option value="Baik" @selected(request('kondisi_buku') == 'Baik')>Baik</option>
                <option value="Rusak" @selected(request('kondisi_buku') == 'Rusak')>Rusak</option>
                <option value="Hilang" @selected(request('kondisi_buku') == 'Hilang')>Hilang</option>

            </select>

            <div class="flex gap-2">
                <button type="submit"
                        class="flex-1 rounded-xl bg-[#10264d] px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-[#183d73]">
                    Cari
                </button>

                <a href="{{ route('admin.laporan.pengembalian') }}"
                   class="rounded-xl border border-slate-300 px-4 py-2.5 text-sm font-semibold text-slate-600 transition hover:bg-blue-50">
                    Reset
                </a>
            </div>
        </form>
    </div>

    {{-- PENERBITAN QR CODE --}}
    <div class="flex flex-wrap items-center justify-between gap-3 rounded-2xl border border-[#dce5f2] bg-white p-5 shadow-sm print:hidden">
        <div>
            <h2 class="font-bold text-[#10264d]">Verifikasi Laporan</h2>
            <p class="mt-1 text-xs text-slate-500">
                Terbitkan kode verifikasi sebelum mencetak laporan.
            </p>
        </div>

        <form method="POST" action="{{ route('admin.laporan.verifikasi.terbitkan') }}">
            @csrf
            <input type="hidden" name="jenis_laporan" value="Laporan Data Pengembalian">
            <input type="hidden" name="filter_data[cari]" value="{{ request('cari') }}">
            <input type="hidden" name="filter_data[kondisi_buku]" value="{{ request('kondisi_buku') }}">

            <button type="submit"
                    class="rounded-xl bg-[#10264d] px-5 py-3 text-sm font-bold text-white hover:bg-[#1d477d]">
                Siapkan QR & Cetak Laporan
            </button>
        </form>
    </div>

    {{-- DOKUMEN LAPORAN --}}
    <div class="overflow-hidden rounded-2xl border border-blue-100 bg-white shadow-sm print:overflow-visible print:rounded-none print:border-0 print:shadow-none">

        <div class="p-5 sm:p-6 print:p-0">

            {{-- KOP RESMI --}}
            <div class="mb-5 hidden border-b-2 border-black pb-3 text-center print:block">
                <h2 class="text-base font-bold tracking-wide">
                    UNIVERSITAS PRABUMULIH
                </h2>
                <h3 class="text-sm font-bold">
                    PERPUSTAKAAN DIGITAL
                </h3>
                <p class="text-xs">SISTEM INFORMASI PERPUSTAKAAN</p>
                <p class="text-xs font-semibold tracking-[0.25em]">PRABUMULIH</p>
            </div>

            {{-- JUDUL DAN FILTER --}}
            <div class="mb-5 text-center print:mb-4">
                <h1 class="text-lg font-bold text-[#10264d] print:text-black">
                    LAPORAN DATA PENGEMBALIAN
                </h1>
                <p class="mt-1 text-xs text-slate-500 print:text-black">
                    Perpustakaan Digital Universitas Prabumulih
                </p>
                <p class="mt-1 text-xs text-slate-500 print:text-black">
                    Kondisi Buku: {{ request('kondisi_buku') ?: 'Semua Kondisi' }}
                </p>
                <p class="mt-1 text-xs text-slate-500 print:text-black">
                    Tanggal Cetak: {{ now()->translatedFormat('d F Y, H:i') }}
                </p>
            </div>

            {{-- TABEL PENGEMBALIAN --}}
            <div class="overflow-x-auto print:overflow-visible">
                <table class="w-full min-w-[1100px] table-fixed border-collapse text-left text-sm print:min-w-0 print:w-full print:text-[8px]">

                    <colgroup>
                        <col style="width: 4%">
                        <col style="width: 13%">
                        <col style="width: 17%">
                        <col style="width: 15%">
                        <col style="width: 13%">
                        <col style="width: 10%">
                        <col style="width: 12%">
                        <col style="width: 16%">
                    </colgroup>

                    <thead class="bg-[#10264d] text-white print:bg-white print:text-black">
                        <tr>
                            <th class="border border-[#cbd5e1] px-2 py-3 text-center">No.</th>
                            <th class="border border-[#cbd5e1] px-2 py-3">Nomor Peminjaman</th>
                            <th class="border border-[#cbd5e1] px-2 py-3">Anggota</th>
                            <th class="border border-[#cbd5e1] px-2 py-3">Judul Buku</th>
                            <th class="border border-[#cbd5e1] px-2 py-3">Tanggal Pengembalian</th>
                            <th class="border border-[#cbd5e1] px-2 py-3">Terlambat</th>
                            <th class="border border-[#cbd5e1] px-2 py-3">Denda</th>
                            <th class="border border-[#cbd5e1] px-2 py-3 text-center">Kondisi Buku</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($pengembalianCetak as $index => $item)
                            <tr>
                                <td class="border border-[#cbd5e1] px-2 py-2 text-center">
                                    {{ $index + 1 }}
                                </td>

                                <td class="border border-[#cbd5e1] px-2 py-2">
                                    {{ $item->detailPeminjaman->peminjaman->nomor_peminjaman ?? '-' }}
                                </td>

                                <td class="border border-[#cbd5e1] px-2 py-2">
                                    <strong>
                                        {{ $item->detailPeminjaman->peminjaman->anggota->nama_lengkap ?? '-' }}
                                    </strong>
                                    <br>
                                    NIM: {{ $item->detailPeminjaman->peminjaman->anggota->nim ?? '-' }}
                                </td>

                                <td class="border border-[#cbd5e1] px-2 py-2">
                                    {{ $item->detailPeminjaman->buku->judul ?? '-' }}
                                </td>

                                <td class="border border-[#cbd5e1] px-2 py-2">
                                    {{ $item->tanggal_pengembalian
                                        ? \Carbon\Carbon::parse($item->tanggal_pengembalian)->format('d-m-Y')
                                        : '-' }}
                                </td>

                                <td class="border border-[#cbd5e1] px-2 py-2">
                                    {{ ($item->terlambat_hari ?? 0) > 0
                                        ? $item->terlambat_hari . ' hari'
                                        : 'Tepat waktu' }}
                                </td>

                                <td class="border border-[#cbd5e1] px-2 py-2">
                                    Rp{{ number_format($item->denda->jumlah_denda ?? 0, 0, ',', '.') }}
                                </td>

                                <td class="border border-[#cbd5e1] px-2 py-2 text-center">
                                    {{ $item->kondisi_buku ?? '-' }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="border border-[#cbd5e1] px-3 py-8 text-center">
                                    Tidak ada data pengembalian yang sesuai dengan filter.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- JUMLAH DATA --}}
            <div class="mt-3 border-t border-black pt-2 text-right">
                <p class="text-xs font-bold text-black">
                    Jumlah Data Pengembalian:
                    {{ number_format($pengembalianCetak->count(), 0, ',', '.') }} transaksi
                </p>
            </div>

            {{-- TANDA TANGAN DAN QR --}}
            <div class="mt-8 flex justify-end break-inside-avoid">
                <div class="w-56 text-center text-xs text-black">
                    <p>Prabumulih, {{ now()->translatedFormat('d F Y') }}</p>
                    <p class="font-semibold">Admin Perpustakaan</p>

                    @if(session('laporan_verifikasi_token'))
                        @php
                            $urlVerifikasi = route(
                                'laporan.verifikasi',
                                session('laporan_verifikasi_token')
                            );
                        @endphp

                        <div class="my-2 flex justify-center">
                            {!! \SimpleSoftwareIO\QrCode\Facades\QrCode::format('svg')->size(105)->margin(1)->generate($urlVerifikasi) !!}
                        </div>

                        <p class="font-bold">{{ auth()->user()->name }}</p>
                        <p class="mt-1 text-[9px]">
                            Dokumen terdaftar dalam sistem verifikasi.
                        </p>
                    @else
                        <div class="my-3 border border-dashed border-black p-4">
                            QR Code belum diterbitkan.
                        </div>
                        <p class="font-bold">{{ auth()->user()->name }}</p>
                    @endif
                </div>
            </div>

        </div>
    </div>

    {{-- PAGINATION WEBSITE --}}
    <div class="border-t border-blue-100 bg-blue-50/50 px-5 py-4 print:hidden">
        {{ $pengembalian->links() }}
    </div>

</div>

<style>
    @media print {
        @page {
            size: A4 portrait;
            margin: 12mm 10mm;
        }

        html, body {
            width: 100% !important;
            margin: 0 !important;
            padding: 0 !important;
            background: #fff !important;
            color: #000 !important;
            font-size: 9px !important;
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
        }

        aside, nav, header, footer,
        button, form, .print\:hidden {
            display: none !important;
        }

        main, .app-main, .page-container {
            display: block !important;
            width: 100% !important;
            max-width: none !important;
            margin: 0 !important;
            padding: 0 !important;
        }

        .space-y-6 > :not([hidden]) ~ :not([hidden]) {
            margin-top: 0 !important;
        }

        .print\:block {
            display: block !important;
        }

        .overflow-hidden, .overflow-x-auto {
            overflow: visible !important;
        }

        table {
            display: table !important;
            width: 100% !important;
            min-width: 0 !important;
            max-width: 100% !important;
            table-layout: fixed !important;
            border-collapse: collapse !important;
        }

        thead {
            display: table-header-group !important;
        }

        tbody {
            display: table-row-group !important;
        }

        tr {
            page-break-inside: avoid !important;
            break-inside: avoid !important;
        }

        th, td {
            border: 1px solid #000 !important;
            padding: 4px 3px !important;
            color: #000 !important;
            font-size: 7px !important;
            line-height: 1.3 !important;
            overflow-wrap: anywhere !important;
            word-break: break-word !important;
            vertical-align: middle !important;
        }

        th {
            background: #eee !important;
            color: #000 !important;
            font-weight: bold !important;
        }

        .rounded-2xl, .rounded-xl {
            border-radius: 0 !important;
        }

        .shadow-sm, .shadow-lg {
            box-shadow: none !important;
        }

        a {
            text-decoration: none !important;
            color: #000 !important;
        }

        svg {
            max-width: 105px !important;
            max-height: 105px !important;
        }

        .break-inside-avoid {
            break-inside: avoid !important;
            page-break-inside: avoid !important;
        }
    }
</style>
@endsection