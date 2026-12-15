
@extends('layouts.app')

@section('content')
<div class="page-container space-y-6">

    {{-- HEADER WEBSITE --}}
    <div class="rounded-2xl bg-gradient-to-r from-[#091a36] via-[#10264d] to-[#1d477d] p-6 text-white shadow-lg sm:p-7 screen-only">
        <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
            <div>
                <p class="mb-2 text-xs font-semibold uppercase tracking-[0.2em] text-[#e3bd68]">
                    Pusat Informasi Perpustakaan
                </p>
                <h1 class="text-2xl font-bold sm:text-3xl">
                    Laporan Data Buku
                </h1>
                <p class="mt-2 text-sm text-blue-100">
                    Daftar koleksi buku Perpustakaan Digital Universitas Prabumulih.
                </p>
            </div>

            <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl border border-[#e3bd68]/40 bg-white/10 text-2xl text-[#f5dfa1]">
                ▤
            </div>
        </div>

        <div class="mt-5 flex flex-wrap gap-2">
            <a href="{{ route('admin.laporan.index') }}"
                class="inline-flex items-center gap-2 rounded-xl border border-white/25 bg-white/10 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-white/20">
                <span>←</span>
                Kembali
            </a>

            <form method="POST" action="{{ route('admin.laporan.verifikasi.terbitkan') }}">
                @csrf

                <input type="hidden" name="jenis_laporan" value="Laporan Data Buku">
                <input type="hidden" name="filter_data[cari]" value="{{ request('cari') }}">
                <input type="hidden" name="filter_data[kategori_id]" value="{{ request('kategori_id') }}">
                <input type="hidden" name="filter_data[status]" value="{{ request('status') }}">

                <button type="submit"
                    class="inline-flex items-center gap-2 rounded-xl bg-[#e3bd68] px-4 py-2.5 text-sm font-bold text-[#10264d] transition hover:bg-[#f5dfa1]">
                    <span>▦</span>
                    Siapkan QR Verifikasi
                </button>
            </form>

            <button onclick="window.print()" type="button"
                class="inline-flex items-center gap-2 rounded-xl border border-white/30 bg-white/10 px-4 py-2.5 text-sm font-bold text-white transition hover:bg-white/20">
                <span>▣</span>
                Cetak Laporan
            </button>
        </div>
    </div>

    {{-- PESAN QR --}}
    @if(session('laporan_verifikasi_token'))
        <div class="screen-only rounded-xl border border-green-200 bg-green-50 p-4 text-sm text-green-800">
            <p class="font-bold">QR Verifikasi Berhasil Diterbitkan.</p>
            <p class="mt-1">
                QR Code sudah tersedia pada dokumen cetak. Silakan klik tombol Cetak Laporan.
            </p>
        </div>
    @endif

    @if($errors->any())
        <div class="screen-only rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
            <p class="font-bold">Laporan gagal diterbitkan.</p>
            <ul class="mt-2 list-inside list-disc">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- FILTER WEBSITE --}}
    <div class="overflow-hidden rounded-2xl border border-[#dce5f2] bg-white shadow-sm screen-only">
        <div class="border-b border-[#dce5f2] bg-gradient-to-r from-[#edf3fc] to-white px-5 py-4">
            <div class="flex items-center gap-3">
                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-[#10264d] text-lg text-[#f5dfa1]">
                    ⚲
                </span>
                <div>
                    <h2 class="font-bold text-[#10264d]">Filter Data Buku</h2>
                    <p class="mt-1 text-xs text-slate-500">
                        Cari dan sesuaikan data buku berdasarkan kategori atau status.
                    </p>
                </div>
            </div>
        </div>

        <form method="GET" action="{{ route('admin.laporan.buku') }}"
            class="grid grid-cols-1 gap-4 p-5 md:grid-cols-4">

            <div class="md:col-span-2">
                <label class="mb-2 block text-sm font-semibold text-[#10264d]">
                    Cari Buku
                </label>
                <input type="text" name="cari"
                    value="{{ request('cari') }}"
                    placeholder="Kode, judul, penulis, penerbit..."
                    class="w-full rounded-xl border border-[#cbd8e9] bg-[#f8faff] px-4 py-3 text-sm text-slate-700 outline-none transition placeholder:text-slate-400 focus:border-[#2864ad] focus:ring-2 focus:ring-[#2864ad]/15">
            </div>

            <div>
                <label class="mb-2 block text-sm font-semibold text-[#10264d]">
                    Kategori
                </label>
                <select name="kategori_id"
                    class="w-full rounded-xl border border-[#cbd8e9] bg-[#f8faff] px-4 py-3 text-sm text-slate-700 outline-none focus:border-[#2864ad] focus:ring-2 focus:ring-[#2864ad]/15">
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
                <label class="mb-2 block text-sm font-semibold text-[#10264d]">
                    Status
                </label>
                <select name="status"
                    class="w-full rounded-xl border border-[#cbd8e9] bg-[#f8faff] px-4 py-3 text-sm text-slate-700 outline-none focus:border-[#2864ad] focus:ring-2 focus:ring-[#2864ad]/15">
                    <option value="">Semua Status</option>
                    <option value="Aktif" @selected(request('status') === 'Aktif')>
                        Aktif
                    </option>
                    <option value="Tidak Aktif" @selected(request('status') === 'Tidak Aktif')>
                        Tidak Aktif
                    </option>
                </select>
            </div>

            <div class="flex flex-wrap gap-2 md:col-span-4">
                <button type="submit"
                    class="inline-flex items-center justify-center gap-2 rounded-xl bg-gradient-to-r from-[#10264d] to-[#1d477d] px-5 py-2.5 text-sm font-bold text-white shadow-sm transition hover:from-[#183d73] hover:to-[#2864ad]">
                    <span>⚲</span>
                    Terapkan Filter
                </button>

                <a href="{{ route('admin.laporan.buku') }}"
                    class="inline-flex items-center justify-center gap-2 rounded-xl border border-[#cbd8e9] bg-[#f2f6fd] px-5 py-2.5 text-sm font-semibold text-[#10264d] transition hover:bg-[#e5edf9]">
                    ↻ Reset
                </a>
            </div>
        </form>
    </div>

    {{-- TABEL WEBSITE --}}
    <div class="overflow-hidden rounded-2xl border border-[#dce5f2] bg-white shadow-sm screen-only">

        <div class="flex flex-col justify-between gap-3 border-b border-[#dce5f2] bg-gradient-to-r from-[#edf3fc] to-white px-5 py-5 sm:flex-row sm:items-center sm:px-6">
            <div>
                <h2 class="font-bold text-[#10264d]">
                    Daftar Koleksi Buku
                </h2>
                <p class="mt-1 text-xs text-slate-500">
                    Jumlah data sesuai filter:
                    <span class="font-bold text-[#10264d]">
                        {{ number_format($buku->total(), 0, ',', '.') }} buku
                    </span>
                </p>
            </div>

            <div class="rounded-xl border border-[#e3bd68]/40 bg-[#fff9e9] px-4 py-2">
                <p class="text-xs text-[#80601e]">
                    Dicetak:
                    <span class="font-bold">
                        {{ now()->format('d/m/Y H:i') }}
                    </span>
                </p>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[1100px] text-left text-sm">
                <thead class="bg-[#10264d] text-white">
                    <tr>
                        <th class="px-4 py-4 text-center font-semibold">No.</th>
                        <th class="px-4 py-4 font-semibold">Kode Buku</th>
                        <th class="px-4 py-4 font-semibold">Judul Buku</th>
                        <th class="px-4 py-4 font-semibold">Kategori</th>
                        <th class="px-4 py-4 font-semibold">Penulis</th>
                        <th class="px-4 py-4 font-semibold">Penerbit</th>
                        <th class="px-4 py-4 text-center font-semibold">Tahun</th>
                        <th class="px-4 py-4 text-center font-semibold">Stok</th>
                        <th class="px-4 py-4 text-center font-semibold">Status</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-[#e5ebf4]">
                    @forelse($buku as $index => $item)
                        <tr class="transition hover:bg-[#edf3fc]">
                            <td class="px-4 py-3 text-center">
                                {{ $buku->firstItem() + $index }}
                            </td>
                            <td class="px-4 py-3 font-semibold text-[#1d477d]">
                                {{ $item->kode_buku }}
                            </td>
                            <td class="px-4 py-3 font-bold text-[#10264d]">
                                {{ $item->judul }}
                            </td>
                            <td class="px-4 py-3 text-slate-600">
                                {{ $item->kategori->nama_kategori ?? '-' }}
                            </td>
                            <td class="px-4 py-3 text-slate-600">
                                {{ $item->penulis }}
                            </td>
                            <td class="px-4 py-3 text-slate-600">
                                {{ $item->penerbit }}
                            </td>
                            <td class="px-4 py-3 text-center text-slate-600">
                                {{ $item->tahun_terbit }}
                            </td>
                            <td class="px-4 py-3 text-center font-bold text-[#10264d]">
                                {{ $item->stok }}
                            </td>
                            <td class="px-4 py-3 text-center">
                                {{ $item->status }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="px-5 py-14 text-center">
                                <p class="font-bold text-[#10264d]">
                                    Data Buku Tidak Ditemukan
                                </p>
                                <p class="mt-1 text-sm text-slate-500">
                                    Belum ada data buku yang sesuai dengan filter pencarian.
                                </p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($buku->hasPages())
            <div class="border-t border-[#dce5f2] bg-[#f2f6fd] px-5 py-4">
                {{ $buku->links() }}
            </div>
        @endif
    </div>

    {{-- DOKUMEN KHUSUS CETAK --}}
    <section class="print-report">

        {{-- KOP LAPORAN --}}
        <div class="report-letterhead">
            <div class="letterhead-text">
                <h2>UNIVERSITAS PRABUMULIH</h2>
                <h3>PERPUSTAKAAN DIGITAL</h3>
                <p>SISTEM INFORMASI PERPUSTAKAAN</p>
                <p>PRABUMULIH</p>
            </div>
        </div>

        <div class="letterhead-rule"></div>

        {{-- JUDUL DAN PERIODE --}}
        <div class="report-heading">
            <h1>LAPORAN DATA BUKU</h1>

            <p>
                Periode:
                @if(request()->filled('cari') || request()->filled('kategori_id') || request()->filled('status'))
                    Berdasarkan Filter yang Dipilih
                @else
                    Semua Data
                @endif
            </p>

            <p>
                Tanggal Cetak: {{ now()->translatedFormat('d F Y') }}
            </p>

            @if(request()->filled('cari'))
                <p>Pencarian: {{ request('cari') }}</p>
            @endif

            @if(request()->filled('kategori_id'))
                <p>
                    Kategori:
                    {{ $kategori->firstWhere('id', request('kategori_id'))?->nama_kategori ?? '-' }}
                </p>
            @endif

            @if(request()->filled('status'))
                <p>Status: {{ request('status') }}</p>
            @endif
        </div>

        {{-- TABEL CETAK SELURUH DATA --}}
        <table class="report-table">
            <thead>
                <tr>
                    <th class="col-no">No.</th>
                    <th class="col-code">Kode Buku</th>
                    <th class="col-title">Judul Buku</th>
                    <th>Kategori</th>
                    <th>Penulis</th>
                    <th>Penerbit</th>
                    <th class="col-year">Tahun</th>
                    <th class="col-stock">Stok</th>
                    <th class="col-status">Status</th>
                </tr>
            </thead>

            <tbody>
                @forelse($bukuCetak as $index => $item)
                    <tr>
                        <td class="text-center">{{ $index + 1 }}</td>
                        <td>{{ $item->kode_buku }}</td>
                        <td>{{ $item->judul }}</td>
                        <td>{{ $item->kategori->nama_kategori ?? '-' }}</td>
                        <td>{{ $item->penulis }}</td>
                        <td>{{ $item->penerbit }}</td>
                        <td class="text-center">{{ $item->tahun_terbit }}</td>
                        <td class="text-center">{{ $item->stok }}</td>
                        <td class="text-center">{{ $item->status }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" class="text-center">
                            Tidak ada data buku yang sesuai dengan filter.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        {{-- JUMLAH DATA --}}
        <p class="report-total">
            Jumlah Data Buku: {{ number_format($bukuCetak->count(), 0, ',', '.') }} buku
        </p>

        {{-- IDENTITAS ADMIN DAN QR VERIFIKASI --}}
        <div class="report-signature">
            <p>Prabumulih, {{ now()->translatedFormat('d F Y') }}</p>
            <p>Admin Perpustakaan Digital</p>

            @if(session('laporan_verifikasi_token'))
                @php
                    $tokenVerifikasi = session('laporan_verifikasi_token');
                    $urlVerifikasi = route('laporan.verifikasi', $tokenVerifikasi);
                @endphp

                <div class="qr-verification">
                    {!! \SimpleSoftwareIO\QrCode\Facades\QrCode::format('svg')->size(115)->margin(1)->generate($urlVerifikasi) !!}
                </div>

                <p class="verification-caption">
                    Pindai QR Code untuk verifikasi laporan
                </p>

                <p class="verification-token">
                    Kode: {{ $tokenVerifikasi }}
                </p>
            @else
                <div class="qr-placeholder">
                    QR verifikasi belum diterbitkan.
                </div>
            @endif

            <p class="admin-name">
                {{ auth()->user()->name ?? 'Admin Perpustakaan' }}
            </p>
            <p>Admin</p>
        </div>

    </section>
</div>

<style>
    .print-report {
        display: none;
    }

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
            font-family: Arial, Helvetica, sans-serif !important;
            font-size: 10px !important;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }

        body * {
            visibility: hidden !important;
        }

        .print-report,
        .print-report * {
            visibility: visible !important;
        }

        .screen-only {
            display: none !important;
        }

        .print-report {
            display: block !important;
            position: absolute !important;
            left: 0 !important;
            top: 0 !important;
            width: 100% !important;
            color: #000 !important;
            background: #fff !important;
        }

        .report-letterhead {
            width: 100%;
            text-align: center;
            padding-bottom: 5px;
        }

        .letterhead-text h2 {
            margin: 0 0 3px;
            font-size: 15px;
            font-weight: 700;
            letter-spacing: 1px;
        }

        .letterhead-text h3 {
            margin: 0 0 3px;
            font-size: 13px;
            font-weight: 700;
            letter-spacing: .5px;
        }

        .letterhead-text p {
            margin: 2px 0;
            font-size: 9px;
            font-weight: 600;
            letter-spacing: .5px;
        }

        .letterhead-rule {
            border-top: 3px solid #000;
            border-bottom: 1px solid #000;
            height: 5px;
            margin-bottom: 15px;
        }

        .report-heading {
            text-align: center;
            margin-bottom: 14px;
            line-height: 1.5;
        }

        .report-heading h1 {
            margin: 0 0 5px;
            font-size: 13px;
            font-weight: 700;
            text-decoration: underline;
        }

        .report-heading p {
            margin: 1px 0;
            font-size: 9px;
        }

        .report-table {
            width: 100% !important;
            border-collapse: collapse !important;
            table-layout: fixed !important;
            font-size: 7px !important;
        }

        .report-table thead {
            display: table-header-group;
        }

        .report-table tr {
            break-inside: avoid;
            page-break-inside: avoid;
        }

        .report-table th,
        .report-table td {
            border: 1px solid #000 !important;
            padding: 5px 3px !important;
            color: #000 !important;
            background: #fff !important;
            text-align: left;
            vertical-align: middle;
            overflow-wrap: anywhere;
            word-break: break-word;
            line-height: 1.3;
        }

        .report-table th {
            font-weight: 700;
            text-align: center;
            background: #eaeaea !important;
        }

        .report-table .text-center {
            text-align: center !important;
        }

        .report-table .col-no {
            width: 4%;
        }

        .report-table .col-code {
            width: 10%;
        }

        .report-table .col-title {
            width: 17%;
        }

        .report-table .col-year {
            width: 7%;
        }

        .report-table .col-stock {
            width: 6%;
        }

        .report-table .col-status {
            width: 9%;
        }

        .report-total {
            margin-top: 9px;
            font-size: 9px;
            font-weight: 700;
        }

        .report-signature {
            width: 220px;
            margin: 20px 0 0 auto;
            text-align: center;
            font-size: 9px;
            line-height: 1.5;
            break-inside: avoid;
            page-break-inside: avoid;
        }

        .report-signature p {
            margin: 2px 0;
        }

        .qr-verification {
            display: flex;
            justify-content: center;
            align-items: center;
            margin: 7px auto 3px;
        }

        .qr-verification svg {
            width: 105px !important;
            height: 105px !important;
        }

        .verification-caption {
            font-size: 8px;
            font-weight: 600;
        }

        .verification-token {
            font-size: 6px;
            overflow-wrap: anywhere;
        }

        .qr-placeholder {
            margin: 15px 0;
            font-size: 8px;
            font-style: italic;
        }

        .admin-name {
            margin-top: 5px !important;
            font-weight: 700;
            text-decoration: underline;
        }
    }
</style>
@endsection