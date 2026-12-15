
@extends('layouts.app')

@section('content')
<div class="space-y-6">

    {{-- HEADER WEBSITE --}}
    <div class="relative overflow-hidden rounded-2xl bg-gradient-to-r from-[#091a36] via-[#10264d] to-[#1d477d] p-6 text-white shadow-lg print:hidden">
        <div class="relative z-10 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <p class="text-xs font-semibold uppercase tracking-[0.2em] text-[#e3bd68]">
                    Perpustakaan Digital Universitas Prabumulih
                </p>
                <h1 class="mt-2 text-2xl font-bold sm:text-3xl">
                    Laporan Data Denda
                </h1>
                <p class="mt-2 text-sm text-blue-100">
                    Informasi denda keterlambatan dan pembayaran anggota perpustakaan.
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

                <button onclick="window.print()"
                    class="rounded-xl border border-[#e3bd68]/50 bg-[#e3bd68] px-5 py-3 text-sm font-bold text-[#091a36] shadow-md transition hover:bg-[#f5dfa1]">
                    Cetak Laporan
                </button>
            </div>
        </div>

        <div class="absolute -right-12 -top-20 h-64 w-64 rounded-full border-[30px] border-white/5"></div>
        <div class="absolute -bottom-24 right-40 h-48 w-48 rounded-full bg-blue-400/10"></div>
    </div>

    {{-- STATISTIK --}}
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-3 print:hidden">

        <div class="rounded-2xl border border-blue-900/20 bg-gradient-to-br from-[#091a36] to-[#1d477d] p-5 text-white shadow-md">
            <p class="text-sm text-blue-100">Total Data Denda</p>
            <p class="mt-2 text-3xl font-bold text-[#e3bd68]">
                {{ $denda->total() }}
            </p>
            <p class="mt-1 text-xs text-blue-200">Seluruh data denda</p>
        </div>

        <div class="rounded-2xl border border-blue-900/20 bg-gradient-to-br from-[#10264d] to-[#2864ad] p-5 text-white shadow-md">
            <p class="text-sm text-blue-100">Belum Dibayar</p>
            <p class="mt-2 text-3xl font-bold text-[#e3bd68]">
                {{ $denda->getCollection()->where('status_pembayaran', 'Belum Dibayar')->count() }}
            </p>
            <p class="mt-1 text-xs text-blue-200">Denda yang belum dilunasi</p>
        </div>

        <div class="rounded-2xl border border-blue-900/20 bg-gradient-to-br from-[#183d73] to-[#2864ad] p-5 text-white shadow-md">
            <p class="text-sm text-blue-100">Sudah Dibayar</p>
            <p class="mt-2 text-3xl font-bold text-[#e3bd68]">
                {{ $denda->getCollection()->where('status_pembayaran', 'Sudah Dibayar')->count() }}
            </p>
            <p class="mt-1 text-xs text-blue-200">Denda yang telah dilunasi</p>
        </div>

    </div>

    {{-- VERIFIKASI QR --}}
    <div class="rounded-2xl border border-blue-100 bg-white p-5 shadow-sm print:hidden">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="font-bold text-[#10264d]">Verifikasi Laporan</h2>
                <p class="mt-1 text-xs text-slate-500">
                    Terbitkan QR Code untuk mencatat laporan denda dalam sistem verifikasi.
                </p>
            </div>

            <form method="POST" action="{{ route('admin.laporan.verifikasi.terbitkan') }}">
                @csrf

                <input type="hidden" name="jenis_laporan" value="Laporan Data Denda">
                <input type="hidden" name="filter_data[cari]" value="{{ request('cari') }}">
                <input type="hidden" name="filter_data[status_pembayaran]" value="{{ request('status_pembayaran') }}">

                <button type="submit"
                    class="rounded-xl bg-[#10264d] px-5 py-3 text-sm font-bold text-white transition hover:bg-[#183d73]">
                    Siapkan QR & Cetak Laporan
                </button>
            </form>
        </div>
    </div>

    {{-- FILTER --}}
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

    {{-- TABEL WEBSITE --}}
    <div class="overflow-hidden rounded-2xl border border-blue-100 bg-white shadow-sm print:hidden">

        <div class="border-b border-blue-100 bg-gradient-to-r from-blue-50 to-white px-5 py-4">
            <h2 class="font-bold text-[#10264d]">
                Daftar Denda Anggota
            </h2>
            <p class="mt-1 text-sm text-slate-500">
                Rincian denda berdasarkan transaksi pengembalian buku.
            </p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[1300px] text-left text-sm">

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

                <thead class="bg-[#10264d] text-white">
                    <tr>
                        <th class="px-5 py-4 font-semibold">No.</th>
                        <th class="px-5 py-4 font-semibold">Nomor Peminjaman</th>
                        <th class="px-5 py-4 font-semibold">Anggota</th>
                        <th class="px-5 py-4 font-semibold">Judul Buku</th>
                        <th class="px-5 py-4 font-semibold">Jumlah Hari</th>
                        <th class="px-5 py-4 font-semibold">Tarif / Hari</th>
                        <th class="px-5 py-4 font-semibold">Total Denda</th>
                        <th class="px-5 py-4 font-semibold">Metode Pembayaran</th>
                        <th class="px-5 py-4 font-semibold">Status Pembayaran</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-blue-50">
                    @forelse($denda as $index => $item)
                        <tr class="transition hover:bg-blue-50/70">

                            <td class="px-5 py-4 text-slate-600">
                                {{ $denda->firstItem() + $index }}
                            </td>

                            <td class="px-5 py-4 font-semibold text-[#10264d]">
                                {{ $item->pengembalian->detailPeminjaman->peminjaman->nomor_peminjaman ?? '-' }}
                            </td>

                            <td class="px-5 py-4">
                                <p class="font-semibold text-slate-800">
                                    {{ $item->pengembalian->detailPeminjaman->peminjaman->anggota->nama_lengkap ?? '-' }}
                                </p>
                                <p class="mt-1 text-xs text-slate-500">
                                    NIM: {{ $item->pengembalian->detailPeminjaman->peminjaman->anggota->nim ?? '-' }}
                                </p>
                            </td>

                            <td class="px-5 py-4 text-slate-700">
                                {{ $item->pengembalian->detailPeminjaman->buku->judul ?? '-' }}
                            </td>

                            <td class="px-5 py-4 text-center text-slate-700">
                                {{ $item->jumlah_hari }} hari
                            </td>

                            <td class="px-5 py-4 text-slate-700">
                                Rp{{ number_format($item->tarif_per_hari, 0, ',', '.') }}
                            </td>

                            <td class="px-5 py-4 font-bold text-[#10264d]">
                                Rp{{ number_format($item->jumlah_denda, 0, ',', '.') }}
                            </td>

                            <td class="px-5 py-4 text-slate-600">
                                @php
                                    $metode = $item->pembayaran
                                        ->where('status', 'Berhasil')
                                        ->first()?->metode;
                                @endphp

                                {{ $metode ?? '-' }}
                            </td>

                            <td class="px-5 py-4">
                                @php
                                    $warnaStatus = match($item->status_pembayaran) {
                                        'Belum Dibayar' => 'bg-rose-100 text-rose-700',
                                        'Menunggu Verifikasi' => 'bg-amber-100 text-amber-700',
                                        'Ditolak' => 'bg-orange-100 text-orange-700',
                                        'Sudah Dibayar' => 'bg-emerald-100 text-emerald-700',
                                        default => 'bg-slate-100 text-slate-600',
                                    };
                                @endphp

                                <span class="inline-flex whitespace-nowrap rounded-full px-3 py-1 text-xs font-semibold {{ $warnaStatus }}">
                                    {{ $item->status_pembayaran }}
                                </span>
                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="px-5 py-12 text-center text-slate-500">
                                Belum ada data denda yang sesuai.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="border-t border-blue-100 bg-blue-50/50 px-5 py-4">
            {{ $denda->links() }}
        </div>
    </div>

    {{-- DOKUMEN KHUSUS CETAK --}}
    <div class="print-document">

        {{-- KOP RESMI --}}
        <div class="kop-laporan">
            <h2>UNIVERSITAS PRABUMULIH</h2>
            <h3>PERPUSTAKAAN DIGITAL</h3>
            <p>SISTEM INFORMASI PERPUSTAKAAN</p>
            <p>PRABUMULIH</p>
        </div>

        <div class="garis-kop"></div>

        {{-- JUDUL LAPORAN --}}
        <div class="judul-laporan">
            <h1>LAPORAN DATA DENDA</h1>

            <p>
                Periode Laporan:
                @if(request('cari'))
                    Hasil pencarian: {{ request('cari') }}
                @else
                    Seluruh Data
                @endif

                @if(request('status_pembayaran'))
                    | Status: {{ request('status_pembayaran') }}
                @endif
            </p>

            <p>
                Tanggal Cetak: {{ now()->translatedFormat('d F Y') }}
            </p>
        </div>

        {{-- TABEL CETAK --}}
        <table class="tabel-cetak">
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

            <thead>
                <tr>
                    <th>No.</th>
                    <th>Nomor Peminjaman</th>
                    <th>Anggota</th>
                    <th>Judul Buku</th>
                    <th>Jumlah Hari</th>
                    <th>Tarif / Hari</th>
                    <th>Total Denda</th>
                    <th>Metode Pembayaran</th>
                    <th>Status Pembayaran</th>
                </tr>
            </thead>

            <tbody>
                @forelse($dendaCetak as $index => $item)
                    @php
                        $metode = $item->pembayaran
                            ->where('status', 'Berhasil')
                            ->first()?->metode;
                    @endphp

                    <tr>
                        <td class="text-center">{{ $index + 1 }}</td>

                        <td>
                            {{ $item->pengembalian->detailPeminjaman->peminjaman->nomor_peminjaman ?? '-' }}
                        </td>

                        <td>
                            {{ $item->pengembalian->detailPeminjaman->peminjaman->anggota->nama_lengkap ?? '-' }}
                            <br>
                            NIM: {{ $item->pengembalian->detailPeminjaman->peminjaman->anggota->nim ?? '-' }}
                        </td>

                        <td>
                            {{ $item->pengembalian->detailPeminjaman->buku->judul ?? '-' }}
                        </td>

                        <td class="text-center">{{ $item->jumlah_hari }} hari</td>

                        <td>
                            Rp{{ number_format($item->tarif_per_hari, 0, ',', '.') }}
                        </td>

                        <td>
                            Rp{{ number_format($item->jumlah_denda, 0, ',', '.') }}
                        </td>

                        <td>{{ $metode ?? '-' }}</td>

                        <td>{{ $item->status_pembayaran }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" class="text-center">
                            Belum ada data denda.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <p class="jumlah-data">
            Jumlah Data Denda: {{ $dendaCetak->count() }} data
        </p>

        {{-- TANGGAL, QR, DAN ADMIN --}}
        <div class="blok-ttd">
            <p>Prabumulih, {{ now()->translatedFormat('d F Y') }}</p>
            <p class="jabatan-admin">Admin Perpustakaan</p>

            @if(session('laporan_verifikasi_token'))
                @php
                    $urlVerifikasi = route(
                        'laporan.verifikasi',
                        session('laporan_verifikasi_token')
                    );
                @endphp

                <div class="qr-laporan">
                    {!! \SimpleSoftwareIO\QrCode\Facades\QrCode::format('svg')->size(105)->margin(1)->generate($urlVerifikasi) !!}
                </div>

                <p class="nama-admin">{{ auth()->user()->name }}</p>
                <p class="keterangan-qr">
                    Dokumen terdaftar dalam sistem verifikasi.
                </p>
            @else
                <div class="qr-kosong">
                    QR Code belum diterbitkan.
                </div>
                <p class="nama-admin">{{ auth()->user()->name }}</p>
            @endif
        </div>

    </div>

</div>

<style>
    /* Dokumen cetak tidak tampil di layar website */
    .print-document {
        display: none;
    }

    @page {
        size: A4 portrait;
        margin: 12mm 10mm;
    }

    @media print {

        html,
        body {
            width: 100% !important;
            margin: 0 !important;
            padding: 0 !important;
            background: white !important;
            color: #000 !important;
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

        /* PAKSA DOKUMEN DAN KOP TAMPIL SAAT CETAK */
        .print-document {
            display: block !important;
            visibility: visible !important;
            position: relative !important;
            width: 100% !important;
            color: #000 !important;
            font-family: Arial, sans-serif !important;
            font-size: 9px !important;
        }

        .kop-laporan {
            display: block !important;
            visibility: visible !important;
            text-align: center !important;
            line-height: 1.4 !important;
            color: #000 !important;
        }

        .kop-laporan h2 {
            display: block !important;
            font-size: 14px !important;
            font-weight: bold !important;
            letter-spacing: 1px !important;
            margin: 0 0 3px 0 !important;
        }

        .kop-laporan h3 {
            display: block !important;
            font-size: 13px !important;
            font-weight: bold !important;
            margin: 0 0 3px 0 !important;
        }

        .kop-laporan p {
            display: block !important;
            font-size: 9px !important;
            margin: 2px 0 !important;
        }

        .garis-kop {
            display: block !important;
            width: 100% !important;
            border-top: 2px solid #000 !important;
            border-bottom: 1px solid #000 !important;
            height: 4px !important;
            margin: 8px 0 14px 0 !important;
        }

        .judul-laporan {
            display: block !important;
            text-align: center !important;
            margin-bottom: 14px !important;
            color: #000 !important;
        }

        .judul-laporan h1 {
            font-size: 13px !important;
            font-weight: bold !important;
            margin-bottom: 5px !important;
        }

        .judul-laporan p {
            font-size: 9px !important;
            margin: 3px 0 !important;
        }

        .tabel-cetak {
            display: table !important;
            width: 100% !important;
            border-collapse: collapse !important;
            table-layout: fixed !important;
            font-size: 8px !important;
            color: #000 !important;
        }

        .tabel-cetak thead {
            display: table-header-group !important;
        }

        .tabel-cetak tbody {
            display: table-row-group !important;
        }

        .tabel-cetak tr {
            page-break-inside: avoid !important;
            break-inside: avoid !important;
        }

        .tabel-cetak th,
        .tabel-cetak td {
            display: table-cell !important;
            border: 1px solid #000 !important;
            padding: 5px 3px !important;
            text-align: left !important;
            vertical-align: top !important;
            overflow-wrap: anywhere !important;
            word-break: break-word !important;
            color: #000 !important;
        }

        .tabel-cetak th {
            text-align: center !important;
            font-weight: bold !important;
            background: #e5e5e5 !important;
        }

        .tabel-cetak td.text-center {
            text-align: center !important;
        }

        .jumlah-data {
            display: block !important;
            margin-top: 8px !important;
            font-size: 9px !important;
            font-weight: bold !important;
        }

        .blok-ttd {
            display: block !important;
            width: 175px !important;
            margin: 28px 0 0 auto !important;
            text-align: center !important;
            font-size: 9px !important;
            color: #000 !important;
            page-break-inside: avoid !important;
        }

        .jabatan-admin {
            margin-top: 4px !important;
            font-weight: bold !important;
        }

        .qr-laporan {
            display: flex !important;
            justify-content: center !important;
            margin: 8px auto !important;
        }

        .qr-laporan svg {
            display: block !important;
            width: 105px !important;
            height: 105px !important;
        }

        .qr-kosong {
            margin: 12px 0 !important;
            padding: 15px 5px !important;
            border: 1px dashed #000 !important;
        }

        .nama-admin {
            font-weight: bold !important;
            margin-top: 4px !important;
        }

        .keterangan-qr {
            font-size: 8px !important;
            margin-top: 4px !important;
        }

        .shadow-sm,
        .shadow-md,
        .shadow-lg {
            box-shadow: none !important;
        }

        a {
            color: #000 !important;
            text-decoration: none !important;
        }
    }
</style>
@endsection
