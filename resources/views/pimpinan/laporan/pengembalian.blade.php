
@extends('layouts.app')

@section('content')

{{-- TAMPILAN WEBSITE --}}
<div class="report-no-print">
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
                    class="inline-flex items-center justify-center gap-2 rounded-xl border border-[#e3bd68]/50 bg-[#e3bd68] px-5 py-3 text-sm font-bold text-[#10264d] shadow-lg transition hover:bg-[#f5dfa1]">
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
        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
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

        {{-- QR VERIFIKASI LAPORAN --}}
        <div class="overflow-hidden rounded-2xl border border-[#284875] bg-white shadow-sm">
            <div class="border-b border-[#284875] bg-[#10264d] px-5 py-4">
                <h2 class="font-bold text-white">Verifikasi Keaslian Laporan</h2>
                <p class="mt-1 text-xs text-blue-200">
                    Terbitkan QR Code untuk memverifikasi laporan pengembalian.
                </p>
            </div>

            <div class="flex flex-col gap-4 p-5 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <p class="text-sm font-semibold text-[#10264d]">
                        Laporan Data Pengembalian
                    </p>
                    <p class="mt-1 text-xs text-slate-500">
                        QR Code berisi tautan verifikasi resmi dari sistem perpustakaan.
                    </p>
                </div>

                <form method="POST" action="{{ route('pimpinan.laporan.verifikasi.terbitkan') }}">
                    @csrf

                    <input type="hidden" name="jenis_laporan" value="Laporan Data Pengembalian">
                    <input type="hidden" name="filter_data[cari]" value="{{ request('cari') }}">
                    <input type="hidden" name="filter_data[kondisi_buku]" value="{{ request('kondisi_buku') }}">

                    <button type="submit"
                        class="rounded-xl bg-[#e3bd68] px-5 py-3 text-sm font-bold text-[#10264d] shadow transition hover:bg-[#f5dfa1]">
                        Siapkan QR & Cetak Laporan
                    </button>
                </form>
            </div>

            @if(session('laporan_verifikasi_token'))
                @php
                    $urlVerifikasi = route(
                        'laporan.verifikasi',
                        session('laporan_verifikasi_token')
                    );
                @endphp

                <div class="border-t border-slate-200 bg-blue-50 p-5">
                    <div class="flex flex-col items-center gap-3 text-center">
                        <p class="font-bold text-[#10264d]">
                            QR Code Verifikasi Berhasil Dibuat
                        </p>

                        <div class="rounded-xl border border-slate-200 bg-white p-3">
                            {!! \SimpleSoftwareIO\QrCode\Facades\QrCode::format('svg')->size(140)->margin(1)->generate($urlVerifikasi) !!}
                        </div>

                        <p class="max-w-lg text-xs text-slate-600">
                            Pindai QR Code untuk membuka halaman verifikasi laporan.
                        </p>

                        <button type="button" onclick="window.print()"
                            class="rounded-xl bg-[#10264d] px-5 py-3 text-sm font-bold text-white transition hover:bg-[#183d73]">
                            Cetak Sekarang
                        </button>
                    </div>
                </div>
            @endif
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
            <div class="border-t border-slate-200 px-5 py-4">
                {{ $pengembalian->links() }}
            </div>
        </div>

        {{-- INFORMASI --}}
        <div class="rounded-2xl border border-[#284875] bg-gradient-to-r from-[#10264d] to-[#183d73] p-5 text-white">
            <p class="font-bold text-[#e3bd68]">Informasi Laporan</p>
            <p class="mt-2 text-sm leading-relaxed text-blue-100">
                Laporan ini memuat transaksi pengembalian buku, kondisi buku,
                keterlambatan, dan denda. Gunakan pencarian serta filter untuk
                menemukan data tertentu. Untuk menyimpan laporan, pilih Cetak
                Laporan kemudian pilih Save as PDF.
            </p>
        </div>

    </div>
</div>

{{-- DOKUMEN KHUSUS CETAK --}}
<div class="print-document">

    <div class="kop-laporan">
        <h2>UNIVERSITAS PRABUMULIH</h2>
        <h3>PERPUSTAKAAN DIGITAL</h3>
        <h4>SISTEM INFORMASI PERPUSTAKAAN</h4>
        <p>PRABUMULIH</p>
    </div>

    <div class="kop-garis"></div>

    <div class="judul-laporan">
        <h2>LAPORAN DATA PENGEMBALIAN</h2>

        <p>
            Periode laporan:
            {{ request('cari') ? 'Berdasarkan pencarian: ' . request('cari') : 'Seluruh Data' }}

            @if(request('kondisi_buku'))
                | Kondisi Buku: {{ request('kondisi_buku') }}
            @endif
        </p>

        <p>
            Tanggal cetak: {{ now()->translatedFormat('d F Y') }}
        </p>
    </div>

    <table class="tabel-cetak">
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
            @forelse($pengembalianCetak as $index => $item)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>

                    <td>
                        {{ $item->detailPeminjaman->peminjaman->nomor_peminjaman ?? '-' }}
                    </td>

                    <td>
                        {{ $item->detailPeminjaman->peminjaman->anggota->nama_lengkap ?? '-' }}
                        <br>
                        NIM: {{ $item->detailPeminjaman->peminjaman->anggota->nim ?? '-' }}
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
                        {{ ($item->terlambat_hari ?? 0) > 0
                            ? $item->terlambat_hari . ' hari'
                            : 'Tepat waktu' }}
                    </td>

                    <td>
                        Rp{{ number_format($item->denda->jumlah_denda ?? 0, 0, ',', '.') }}
                    </td>

                    <td>{{ $item->kondisi_buku ?? '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="text-center">
                        Tidak ada data pengembalian.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <p class="jumlah-data">
        Jumlah seluruh transaksi pengembalian:
        <strong>{{ $pengembalianCetak->count() }} transaksi</strong>
    </p>

    <div class="ttd-laporan">
        <p>Prabumulih, {{ now()->translatedFormat('d F Y') }}</p>
        <p>Pimpinan Perpustakaan,</p>

        @if(session('laporan_verifikasi_token'))
            @php
                $urlVerifikasiCetak = route(
                    'laporan.verifikasi',
                    session('laporan_verifikasi_token')
                );
            @endphp

            <div class="qr-cetak">
                {!! \SimpleSoftwareIO\QrCode\Facades\QrCode::format('svg')->size(100)->margin(1)->generate($urlVerifikasiCetak) !!}
            </div>
        @endif

        <p class="nama-penandatangan">
            {{ auth()->user()->name }}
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

    /* DOKUMEN CETAK */
    .print-document {
        display: none;
    }

    @page {
        size: A4 portrait;
        margin: 15mm 12mm;
    }

    @media print {
        html,
        body {
            background: #fff !important;
            color: #111827 !important;
            width: 100% !important;
            margin: 0 !important;
            padding: 0 !important;
            font-family: Arial, sans-serif !important;
        }

        .report-no-print {
            display: none !important;
        }

        .print-document {
            display: block !important;
            width: 100% !important;
            margin: 0 !important;
            padding: 0 !important;
            color: #111 !important;
            font-family: Arial, sans-serif !important;
        }

        .kop-laporan {
            text-align: center;
            line-height: 1.35;
        }

        .kop-laporan h2 {
            font-size: 16px;
            font-weight: bold;
            margin: 0;
        }

        .kop-laporan h3 {
            font-size: 15px;
            font-weight: bold;
            margin: 2px 0;
        }

        .kop-laporan h4 {
            font-size: 11px;
            font-weight: bold;
            margin: 2px 0;
        }

        .kop-laporan p {
            font-size: 10px;
            margin: 2px 0;
        }

        .kop-garis {
            border-top: 3px solid #111;
            border-bottom: 1px solid #111;
            height: 5px;
            margin: 9px 0 18px;
        }

        .judul-laporan {
            text-align: center;
            margin-bottom: 15px;
        }

        .judul-laporan h2 {
            font-size: 13px;
            font-weight: bold;
            text-decoration: underline;
            margin-bottom: 6px;
        }

        .judul-laporan p {
            font-size: 9px;
            margin: 3px 0;
        }

        .tabel-cetak {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
            font-size: 7px;
        }

        .tabel-cetak th,
        .tabel-cetak td {
            border: 1px solid #333;
            padding: 5px 4px;
            vertical-align: top;
            overflow-wrap: anywhere;
        }

        .tabel-cetak th {
            text-align: center;
            font-weight: bold;
            background: #e5e7eb !important;
            color: #111 !important;
        }

        .tabel-cetak thead {
            display: table-header-group;
        }

        .tabel-cetak tr {
            page-break-inside: avoid;
            break-inside: avoid;
        }

        .tabel-cetak th:nth-child(1),
        .tabel-cetak td:nth-child(1) {
            width: 4%;
        }

        .tabel-cetak th:nth-child(2),
        .tabel-cetak td:nth-child(2) {
            width: 13%;
        }

        .tabel-cetak th:nth-child(3),
        .tabel-cetak td:nth-child(3) {
            width: 15%;
        }

        .tabel-cetak th:nth-child(4),
        .tabel-cetak td:nth-child(4) {
            width: 18%;
        }

        .tabel-cetak th:nth-child(5),
        .tabel-cetak td:nth-child(5) {
            width: 14%;
        }

        .tabel-cetak th:nth-child(6),
        .tabel-cetak td:nth-child(6) {
            width: 10%;
        }

        .tabel-cetak th:nth-child(7),
        .tabel-cetak td:nth-child(7) {
            width: 12%;
        }

        .tabel-cetak th:nth-child(8),
        .tabel-cetak td:nth-child(8) {
            width: 14%;
        }

        .jumlah-data {
            font-size: 9px;
            margin-top: 10px;
        }

        .ttd-laporan {
            width: 220px;
            margin: 30px 0 0 auto;
            text-align: center;
            font-size: 10px;
        }

        .qr-cetak {
            margin: 8px auto;
            width: fit-content;
        }

        .nama-penandatangan {
            margin-top: 8px;
            font-weight: bold;
            text-decoration: underline;
        }

        * {
            print-color-adjust: exact;
            -webkit-print-color-adjust: exact;
        }
    }
</style>

@endsection
