
@extends('layouts.app')

@section('content')
<div class="report-page space-y-6">

    {{-- HEADER LAPORAN --}}
    <div class="report-hero relative overflow-hidden rounded-3xl p-6 md:p-8">
        <div class="absolute inset-0 bg-gradient-to-r from-[#091a36]/95 via-[#10264d]/90 to-[#183d73]/80"></div>

        <div class="relative z-10 flex flex-col gap-5 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <p class="text-xs font-semibold uppercase tracking-[0.25em] text-[#e3bd68]">
                    Perpustakaan Digital
                </p>
                <h1 class="mt-2 text-2xl font-bold text-white md:text-3xl">
                    Laporan Data Pengembalian
                </h1>
                <p class="mt-2 max-w-xl text-sm text-blue-100">
                    Informasi transaksi pengembalian buku anggota Perpustakaan Universitas Prabumulih.
                </p>
                <p class="mt-3 text-xs text-blue-200">
                    Dicetak pada: {{ now()->translatedFormat('d F Y, H:i') }} WIB
                </p>
            </div>

            <button type="button" onclick="window.print()"
                class="report-no-print inline-flex items-center justify-center gap-2 rounded-xl border border-[#e3bd68]/50 bg-[#e3bd68] px-5 py-3 text-sm font-bold text-[#10264d] shadow-lg transition hover:bg-[#f5dfa1]">
                <span>▤</span>
                Cetak Laporan
            </button>
        </div>
    </div>

    {{-- STATISTIK --}}
    <div class="report-stat-grid grid grid-cols-1 gap-4 sm:grid-cols-3">
        <div class="report-stat rounded-2xl border border-[#284875] bg-gradient-to-br from-[#10264d] to-[#183d73] p-5 shadow-lg">
            <p class="text-sm font-medium text-blue-100">Total Pengembalian</p>
            <p class="mt-2 text-3xl font-bold text-white">
                {{ $pengembalian->total() }}
            </p>
            <p class="mt-1 text-xs text-[#e3bd68]">Seluruh data pengembalian</p>
        </div>

        <div class="report-stat rounded-2xl border border-[#284875] bg-gradient-to-br from-[#10264d] to-[#183d73] p-5 shadow-lg">
            <p class="text-sm font-medium text-blue-100">Kondisi Buku Baik</p>
            <p class="mt-2 text-3xl font-bold text-white">
                {{ $pengembalian->getCollection()->where('kondisi_buku', 'Baik')->count() }}
            </p>
            <p class="mt-1 text-xs text-[#e3bd68]">Buku kembali dalam kondisi baik</p>
        </div>

        <div class="report-stat rounded-2xl border border-[#284875] bg-gradient-to-br from-[#10264d] to-[#183d73] p-5 shadow-lg">
            <p class="text-sm font-medium text-blue-100">Buku Rusak / Hilang</p>
            <p class="mt-2 text-3xl font-bold text-white">
                {{ $pengembalian->getCollection()->whereIn('kondisi_buku', ['Rusak', 'Hilang'])->count() }}
            </p>
            <p class="mt-1 text-xs text-[#e3bd68]">Perlu tindak lanjut</p>
        </div>
    </div>

    {{-- PENCARIAN DAN FILTER --}}
    <div class="report-no-print overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="border-b border-[#284875] bg-[#10264d] px-5 py-4">
            <h2 class="font-bold text-white">Pencarian dan Filter Data</h2>
            <p class="mt-1 text-xs text-blue-200">
                Temukan data berdasarkan nomor peminjaman, anggota, buku, atau kondisi.
            </p>
        </div>

        <div class="p-5">
            <form action="{{ route('pimpinan.laporan.pengembalian') }}"
                method="GET"
                class="grid grid-cols-1 gap-3 md:grid-cols-3">

                <input type="text"
                    name="cari"
                    value="{{ request('cari') }}"
                    placeholder="Cari nomor peminjaman, nama, NIM, atau buku..."
                    class="report-input rounded-xl border-slate-300 text-sm focus:border-[#183d73] focus:ring-[#183d73]">

                <select name="kondisi_buku"
                    class="report-input rounded-xl border-slate-300 text-sm focus:border-[#183d73] focus:ring-[#183d73]">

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
                        class="flex-1 rounded-xl bg-[#10264d] px-4 py-2.5 text-sm font-bold text-white transition hover:bg-[#183d73]">
                        Cari Data
                    </button>

                    <a href="{{ route('pimpinan.laporan.pengembalian') }}"
                        class="rounded-xl border border-slate-300 px-4 py-2.5 text-sm font-semibold text-slate-600 transition hover:bg-slate-100">
                        Reset
                    </a>
                </div>
            </form>
        </div>
    </div>

    {{-- TABEL LAPORAN --}}
    <div class="report-table-panel overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

        <div class="border-b border-slate-200 px-5 py-4">
            <h2 class="font-bold text-[#10264d]">
                Daftar Transaksi Pengembalian
            </h2>
            <p class="mt-1 text-sm text-slate-500">
                Rincian buku yang telah dikembalikan oleh anggota perpustakaan.
            </p>
        </div>

        <div class="report-table-wrap overflow-x-auto">
            <table class="report-table w-full min-w-[1200px] text-left text-sm">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nomor Peminjaman</th>
                        <th>Anggota</th>
                        <th>Judul Buku</th>
                        <th>Tanggal Pengembalian</th>
                        <th>Terlambat</th>
                        <th>Denda</th>
                        <th>Kondisi Buku</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($pengembalian as $index => $item)
                        <tr>
                            <td class="text-center">
                                {{ $pengembalian->firstItem() + $index }}
                            </td>

                            <td class="font-semibold text-[#10264d]">
                                {{ $item->detailPeminjaman->peminjaman->nomor_peminjaman ?? '-' }}
                            </td>

                            <td>
                                <p class="font-semibold text-slate-800">
                                    {{ $item->detailPeminjaman->peminjaman->anggota->nama_lengkap ?? '-' }}
                                </p>
                                <p class="text-xs text-slate-500">
                                    NIM: {{ $item->detailPeminjaman->peminjaman->anggota->nim ?? '-' }}
                                </p>
                            </td>

                            <td>
                                {{ $item->detailPeminjaman->buku->judul ?? '-' }}
                            </td>

                            <td>
                                {{ $item->tanggal_pengembalian
                                    ? \Carbon\Carbon::parse($item->tanggal_pengembalian)->format('d-m-Y')
                                    : '-' }}
                            </td>

                            <td>
                                @if($item->terlambat_hari > 0)
                                    <span class="font-semibold text-rose-600">
                                        {{ $item->terlambat_hari }} hari
                                    </span>
                                @else
                                    <span class="font-semibold text-emerald-700">
                                        Tepat waktu
                                    </span>
                                @endif
                            </td>

                            <td class="font-semibold text-slate-700">
                                Rp{{ number_format($item->denda->jumlah_denda ?? 0, 0, ',', '.') }}
                            </td>

                            <td>
                                @php
                                    $warnaKondisi = match($item->kondisi_buku) {
                                        'Baik' => 'status-good',
                                        'Rusak' => 'status-damaged',
                                        'Hilang' => 'status-lost',
                                        default => 'status-unknown',
                                    };
                                @endphp

                                <span class="report-status {{ $warnaKondisi }}">
                                    {{ $item->kondisi_buku }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="py-12 text-center text-slate-500">
                                Belum ada data pengembalian yang sesuai.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- PAGINATION --}}
        <div class="report-no-print border-t border-slate-200 px-5 py-4">
            {{ $pengembalian->links() }}
        </div>
    </div>

    {{-- INFORMASI --}}
    <div class="report-no-print rounded-2xl border border-[#284875] bg-gradient-to-r from-[#10264d] to-[#183d73] p-5 text-white">
        <p class="font-bold text-[#e3bd68]">Informasi Laporan</p>
        <p class="mt-2 text-sm leading-relaxed text-blue-100">
            Laporan ini memuat transaksi pengembalian buku, kondisi buku,
            keterlambatan, dan denda. Gunakan pencarian serta filter untuk
            menemukan data tertentu. Untuk menyimpan laporan, pilih Cetak
            Laporan kemudian pilih Save as PDF.
        </p>
    </div>

</div>

<style>
    .report-page {
        color: #24334b;
    }

    .report-hero {
        background-image:
            linear-gradient(110deg, rgba(9, 26, 54, .96), rgba(16, 38, 77, .88)),
            url('https://s3.ap-southeast-1.amazonaws.com/maukuliah/gallery/021041/Gedung%202%20UNPRA-thumbnail.jpg');
        background-size: cover;
        background-position: center;
    }

    .report-table {
        border-collapse: collapse;
        width: 100%;
    }

    .report-table thead {
        background: #10264d;
        color: #fff;
    }

    .report-table th {
        padding: 15px 12px;
        font-size: 11px;
        font-weight: 700;
        white-space: nowrap;
        border: 1px solid #284875;
    }

    .report-table td {
        padding: 14px 12px;
        color: #475569;
        font-size: 12px;
        vertical-align: top;
        border-bottom: 1px solid #e2e8f0;
    }

    .report-table tbody tr:nth-child(even) {
        background: #f7f9fd;
    }

    .report-table tbody tr:hover {
        background: #edf3fc;
    }

    .report-status {
        display: inline-block;
        padding: 5px 9px;
        border-radius: 20px;
        font-size: 10px;
        font-weight: 700;
        white-space: nowrap;
    }

    .status-good {
        background: #d1fae5;
        color: #065f46;
    }

    .status-damaged {
        background: #fef3c7;
        color: #92400e;
    }

    .status-lost {
        background: #ffe4e6;
        color: #9f1239;
    }

    .status-unknown {
        background: #e2e8f0;
        color: #475569;
    }

    @page {
        size: A4 portrait;
        margin: 12mm 10mm;
    }

    @media print {
        html, body {
            background: #fff !important;
            color: #111827 !important;
            width: 100% !important;
            margin: 0 !important;
            padding: 0 !important;
            font-family: Arial, sans-serif !important;
        }

        aside,
        nav,
        header,
        footer,
        button,
        form,
        .report-no-print,
        .pagination,
        [role="navigation"] {
            display: none !important;
        }

        main {
            margin: 0 !important;
            padding: 0 !important;
            width: 100% !important;
            max-width: none !important;
        }

        .app-main,
        .page-container {
            margin: 0 !important;
            padding: 0 !important;
            width: 100% !important;
            max-width: none !important;
        }

        .report-page {
            display: block !important;
            width: 100% !important;
            margin: 0 !important;
            padding: 0 !important;
            color: #111827 !important;
        }

        .report-hero {
            display: block !important;
            padding: 14px !important;
            margin-bottom: 12px !important;
            background: #10264d !important;
            color: white !important;
            border-radius: 0 !important;
            print-color-adjust: exact;
            -webkit-print-color-adjust: exact;
        }

        .report-hero .absolute {
            display: none !important;
        }

        .report-hero .relative {
            position: relative !important;
        }

        .report-hero h1 {
            font-size: 17px !important;
            color: white !important;
        }

        .report-hero p {
            color: white !important;
            font-size: 8px !important;
        }

        .report-stat-grid {
            display: grid !important;
            grid-template-columns: repeat(3, 1fr) !important;
            gap: 8px !important;
            margin-bottom: 12px !important;
        }

        .report-stat {
            padding: 9px !important;
            border-radius: 5px !important;
            background: #10264d !important;
            color: white !important;
            box-shadow: none !important;
            print-color-adjust: exact;
            -webkit-print-color-adjust: exact;
        }

        .report-stat p {
            font-size: 7px !important;
            color: white !important;
        }

        .report-stat p.mt-2 {
            font-size: 17px !important;
            font-weight: bold !important;
        }

        .report-table-panel {
            display: block !important;
            overflow: visible !important;
            border: 1px solid #cbd5e1 !important;
            border-radius: 0 !important;
            box-shadow: none !important;
        }

        .report-table-panel > div:first-child {
            padding: 9px !important;
        }

        .report-table-panel h2 {
            font-size: 10px !important;
            color: #10264d !important;
        }

        .report-table-panel p {
            font-size: 7px !important;
        }

        .report-table-wrap {
            overflow: visible !important;
            width: 100% !important;
        }

        .report-table {
            width: 100% !important;
            min-width: 0 !important;
            table-layout: fixed !important;
            border-collapse: collapse !important;
            font-size: 6.5px !important;
        }

        .report-table thead {
            display: table-header-group !important;
            background: #10264d !important;
            color: white !important;
            print-color-adjust: exact;
            -webkit-print-color-adjust: exact;
        }

        .report-table th {
            padding: 6px 3px !important;
            font-size: 6.5px !important;
            line-height: 1.2 !important;
            white-space: normal !important;
            overflow-wrap: anywhere !important;
            color: white !important;
            background: #10264d !important;
            border: 1px solid #284875 !important;
        }

        .report-table td {
            padding: 6px 3px !important;
            font-size: 6.2px !important;
            line-height: 1.3 !important;
            color: #1e293b !important;
            overflow-wrap: anywhere !important;
            word-break: normal !important;
            border: 1px solid #cbd5e1 !important;
        }

        .report-table th:nth-child(1),
        .report-table td:nth-child(1) { width: 4%; }

        .report-table th:nth-child(2),
        .report-table td:nth-child(2) { width: 13%; }

        .report-table th:nth-child(3),
        .report-table td:nth-child(3) { width: 15%; }

        .report-table th:nth-child(4),
        .report-table td:nth-child(4) { width: 18%; }

        .report-table th:nth-child(5),
        .report-table td:nth-child(5) { width: 14%; }

        .report-table th:nth-child(6),
        .report-table td:nth-child(6) { width: 10%; }

        .report-table th:nth-child(7),
        .report-table td:nth-child(7) { width: 12%; }

        .report-table th:nth-child(8),
        .report-table td:nth-child(8) { width: 14%; }

        .report-table tbody tr {
            page-break-inside: avoid !important;
            break-inside: avoid !important;
        }

        .report-status {
            padding: 2px 3px !important;
            font-size: 5.8px !important;
            white-space: normal !important;
            border: 1px solid #cbd5e1 !important;
            background: #f1f5f9 !important;
            color: #1e293b !important;
        }

        .shadow-sm,
        .shadow-lg {
            box-shadow: none !important;
        }

        .rounded-2xl,
        .rounded-3xl {
            border-radius: 0 !important;
        }

        * {
            print-color-adjust: exact;
            -webkit-print-color-adjust: exact;
        }
    }
</style>
@endsection
