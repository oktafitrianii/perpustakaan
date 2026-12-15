
@extends('layouts.app')

@section('content')

<style>
    .report-page {
        display: flex;
        flex-direction: column;
        gap: 22px;
        color: #10264d;
    }

    .report-hero {
        padding: 27px 30px;
        border-radius: 19px;
        color: white;
        background:
            linear-gradient(105deg, rgba(7,24,53,.97), rgba(16,38,77,.82)),
            url('https://s3.ap-southeast-1.amazonaws.com/maukuliah/gallery/021041/Gedung%202%20UNPRA-thumbnail.jpg')
            center/cover;
    }

    .report-hero h1 {
        margin: 0;
        color: white;
        font-size: 25px;
        font-weight: 800;
    }

    .report-hero p {
        margin: 7px 0 0;
        color: #dce7f6;
        font-size: 12px;
    }

    .report-label {
        display: inline-block;
        margin-top: 13px;
        padding: 6px 12px;
        border: 1px solid rgba(227,189,104,.55);
        border-radius: 20px;
        color: #f5dfa1;
        font-size: 10px;
        font-weight: 700;
        letter-spacing: .5px;
    }

    .report-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 9px;
    }

    .report-button {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        padding: 10px 17px;
        border-radius: 10px;
        font-size: 12px;
        font-weight: 700;
        text-decoration: none;
        cursor: pointer;
    }

    .report-button-print {
        border: 1px solid #d8bd83;
        color: #10264d;
        background: linear-gradient(135deg, #f5dfa1, #d8bd83);
    }

    .report-stat-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 14px;
    }

    .report-stat {
        padding: 20px;
        border: 1px solid #254777;
        border-radius: 15px;
        color: white;
        background: linear-gradient(135deg, #10264d, #193e70);
        box-shadow: 0 5px 15px rgba(16,38,77,.09);
    }

    .report-stat-label {
        color: #dce7f6;
        font-size: 12px;
        font-weight: 600;
    }

    .report-stat-value {
        margin-top: 9px;
        color: #ffffff;
        font-size: 28px;
        font-weight: 800;
    }

    .report-filter {
        padding: 21px;
        border: 1px solid #dce5f1;
        border-radius: 17px;
        background: white;
        box-shadow: 0 5px 16px rgba(16,38,77,.05);
    }

    .report-filter-title {
        margin: 0 0 16px;
        color: #10264d;
        font-size: 15px;
        font-weight: 800;
    }

    .report-filter-grid {
        display: grid;
        grid-template-columns: 1.5fr 1fr auto;
        align-items: end;
        gap: 13px;
    }

    .report-field label {
        display: block;
        margin-bottom: 7px;
        color: #34445e;
        font-size: 11px;
        font-weight: 700;
    }

    .report-field input,
    .report-field select {
        width: 100%;
        min-height: 42px;
        padding: 10px 12px;
        border: 1px solid #d5dfed;
        border-radius: 9px;
        outline: none;
        color: #34445e;
        background: #f9fbfe;
        font-size: 12px;
    }

    .report-filter-actions {
        display: flex;
        gap: 8px;
    }

    .report-filter-submit,
    .report-filter-reset {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-height: 42px;
        padding: 0 15px;
        border-radius: 9px;
        font-size: 11px;
        font-weight: 700;
        white-space: nowrap;
        text-decoration: none;
    }

    .report-filter-submit {
        border: 1px solid #10264d;
        color: white;
        background: #10264d;
        cursor: pointer;
    }

    .report-filter-reset {
        border: 1px solid #d5dfed;
        color: #34445e;
        background: white;
    }

    .report-table-panel {
        overflow: hidden;
        border: 1px solid #dce5f1;
        border-radius: 17px;
        background: white;
        box-shadow: 0 5px 18px rgba(16,38,77,.055);
    }

    .report-table-heading {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
        padding: 19px 21px;
        border-bottom: 3px solid #d8bd83;
        background: linear-gradient(100deg, #10264d, #193e70);
    }

    .report-table-heading h2 {
        margin: 0;
        color: white;
        font-size: 15px;
        font-weight: 800;
    }

    .report-table-heading p {
        margin: 5px 0 0;
        color: #dce7f6;
        font-size: 11px;
    }

    .report-print-date {
        color: #f5dfa1;
        font-size: 11px;
        white-space: nowrap;
    }

    .report-table-wrap {
        width: 100%;
        overflow-x: auto;
    }

    .report-table {
        width: 100%;
        min-width: 1300px;
        border-collapse: collapse;
        text-align: left;
    }

    .report-table thead {
        color: white;
        background: #19396c;
    }

    .report-table th {
        padding: 13px 12px;
        border-right: 1px solid rgba(255,255,255,.1);
        font-size: 10px;
        font-weight: 800;
        white-space: nowrap;
    }

    .report-table td {
        padding: 12px;
        border-bottom: 1px solid #e7edf5;
        color: #43536b;
        font-size: 11px;
        vertical-align: top;
    }

    .report-table tbody tr:nth-child(even) {
        background: #f3f6fb;
    }

    .report-number {
        color: #10264d !important;
        font-weight: 800;
        text-align: center;
    }

    .report-primary {
        color: #10264d !important;
        font-weight: 800;
    }

    .report-secondary {
        margin-top: 4px;
        color: #64748b;
        font-size: 10px;
    }

    .report-status {
        display: inline-block;
        padding: 5px 9px;
        border-radius: 20px;
        font-size: 10px;
        font-weight: 700;
        white-space: nowrap;
    }

    .status-unpaid {
        color: #be123c;
        background: #ffe4e6;
    }

    .status-pending {
        color: #a16207;
        background: #fef3c7;
    }

    .status-rejected {
        color: #c2410c;
        background: #ffedd5;
    }

    .status-paid {
        color: #047857;
        background: #d1fae5;
    }

    .status-default {
        color: #475569;
        background: #e2e8f0;
    }

    .report-empty {
        padding: 35px 15px !important;
        color: #8290a4 !important;
        text-align: center;
    }

    .report-pagination {
        padding: 17px 20px;
        border-top: 1px solid #e5ebf3;
    }

    /* KARTU QR VERIFIKASI */
    .verification-card {
        padding: 20px;
        border: 1px solid #dce5f1;
        border-radius: 15px;
        background: white;
        box-shadow: 0 5px 16px rgba(16,38,77,.05);
    }

    .verification-card h3 {
        margin: 0 0 7px;
        color: #10264d;
        font-size: 15px;
        font-weight: 800;
    }

    .verification-card p {
        margin: 0 0 13px;
        color: #64748b;
        font-size: 11px;
    }

    .verification-button {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 10px 17px;
        border: 0;
        border-radius: 9px;
        color: white;
        background: #10264d;
        font-size: 12px;
        font-weight: 700;
        cursor: pointer;
    }

    .verification-qr {
        display: flex;
        align-items: center;
        gap: 18px;
        margin-top: 15px;
        padding: 14px;
        border: 1px solid #dce5f1;
        border-radius: 10px;
    }

    .verification-qr svg {
        width: 105px;
        height: 105px;
    }

    .verification-qr p {
        margin: 0;
        color: #34445e;
        line-height: 1.6;
    }

    @media (max-width: 850px) {
        .report-stat-grid {
            grid-template-columns: 1fr 1fr;
        }

        .report-filter-grid {
            grid-template-columns: 1fr 1fr;
        }

        .report-filter-actions {
            grid-column: 1 / -1;
        }
    }

    @media (max-width: 550px) {
        .report-hero {
            padding: 22px;
        }

        .report-hero h1 {
            font-size: 21px;
        }

        .report-stat-grid,
        .report-filter-grid {
            grid-template-columns: 1fr;
        }

        .report-filter-actions {
            grid-column: auto;
        }

        .report-table-heading {
            align-items: flex-start;
            flex-direction: column;
        }

        .verification-qr {
            align-items: flex-start;
            flex-direction: column;
        }
    }

    /* DOKUMEN CETAK RESMI */
    .print-document {
        display: none;
    }

    @page {
        size: A4 portrait;
        margin: 12mm;
    }

    @media print {
        html,
        body {
            width: 100% !important;
            margin: 0 !important;
            padding: 0 !important;
            background: #ffffff !important;
            color: #000000 !important;
            font-family: Arial, Helvetica, sans-serif !important;
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
        }

        nav,
        aside,
        header,
        footer,
        button,
        form,
        .report-no-print,
        .report-pagination,
        .mobile-topbar,
        .sidebar-overlay {
            display: none !important;
        }

        .app-main,
        main,
        .page-container {
            width: 100% !important;
            max-width: none !important;
            margin: 0 !important;
            padding: 0 !important;
            transform: none !important;
            box-shadow: none !important;
        }

        .report-page {
            display: block !important;
            width: 100% !important;
            margin: 0 !important;
            padding: 0 !important;
        }

        .print-document {
            display: block !important;
            width: 100% !important;
            color: #000000 !important;
            font-family: Arial, Helvetica, sans-serif !important;
        }

        .kop-laporan {
            margin-bottom: 5mm;
            padding-bottom: 9px;
            border-bottom: 3px double #000000;
            text-align: center;
        }

        .kop-laporan h1 {
            margin: 0 0 3px;
            font-size: 15pt;
            font-weight: bold;
            letter-spacing: .5px;
        }

        .kop-laporan h2 {
            margin: 0 0 3px;
            font-size: 13pt;
            font-weight: bold;
        }

        .kop-laporan p {
            margin: 2px 0;
            font-size: 9pt;
            font-weight: bold;
        }

        .print-title {
            margin: 5mm 0 2mm;
            text-align: center;
            font-size: 12pt;
            font-weight: bold;
            text-transform: uppercase;
            text-decoration: underline;
        }

        .print-period {
            margin: 0 0 4mm;
            text-align: center;
            font-size: 9pt;
        }

        .print-information {
            display: flex;
            justify-content: space-between;
            gap: 10px;
            margin-bottom: 3mm;
            font-size: 8pt;
        }

        .print-table {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
            font-size: 7pt;
        }

        .print-table thead {
            display: table-header-group;
        }

        .print-table th,
        .print-table td {
            padding: 5px 4px;
            border: 1px solid #000000;
            color: #000000;
            vertical-align: top;
            overflow-wrap: anywhere;
        }

        .print-table th {
            background: #eeeeee !important;
            text-align: center;
            font-weight: bold;
        }

        .print-table tbody tr {
            break-inside: avoid;
            page-break-inside: avoid;
        }

        .print-table td.center {
            text-align: center;
        }

        .print-total {
            margin-top: 4mm;
            text-align: right;
            font-size: 9pt;
            font-weight: bold;
        }

        .print-signature {
            display: flex;
            justify-content: flex-end;
            margin-top: 10mm;
            break-inside: avoid;
            page-break-inside: avoid;
        }

        .print-signature-content {
            width: 55mm;
            text-align: center;
            font-size: 9pt;
        }

        .print-signature-content p {
            margin: 0 0 3px;
        }

        .print-qr {
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 27mm;
            margin: 2mm 0;
        }

        .print-qr svg {
            width: 25mm;
            height: 25mm;
        }

        .print-signature-name {
            margin-top: 2mm !important;
            font-weight: bold;
            text-decoration: underline;
        }

        .print-signature-role {
            font-size: 8pt;
        }

        .print-note {
            margin-top: 2mm;
            font-size: 6.5pt;
            line-height: 1.4;
        }
    }
</style>

<div class="report-page">

    <div class="report-no-print">

        {{-- HEADER LAPORAN --}}
        <section class="report-hero">
            <h1>Laporan Data Denda</h1>
            <p>
                Informasi denda keterlambatan dan pembayaran anggota perpustakaan.
            </p>
            <span class="report-label">
                LAPORAN RESMI PERPUSTAKAAN
            </span>
        </section>

        {{-- STATISTIK --}}
        <div class="report-stat-grid">

            <div class="report-stat">
                <p class="report-stat-label">Total Data Denda</p>
                <p class="report-stat-value">{{ $denda->total() }}</p>
            </div>

            <div class="report-stat">
                <p class="report-stat-label">Belum Dibayar</p>
                <p class="report-stat-value">
                    {{ $denda->getCollection()->where('status_pembayaran', 'Belum Dibayar')->count() }}
                </p>
            </div>

            <div class="report-stat">
                <p class="report-stat-label">Sudah Dibayar</p>
                <p class="report-stat-value">
                    {{ $denda->getCollection()->where('status_pembayaran', 'Sudah Dibayar')->count() }}
                </p>
            </div>

        </div>

        {{-- FILTER --}}
        <section class="report-filter">
            <h2 class="report-filter-title">Pencarian dan Filter Denda</h2>

            <form action="{{ route('pimpinan.laporan.denda') }}"
                  method="GET"
                  class="report-filter-grid">

                <div class="report-field">
                    <label for="cari">Cari Data Denda</label>
                    <input type="text"
                           id="cari"
                           name="cari"
                           value="{{ request('cari') }}"
                           placeholder="Nomor peminjaman, nama, NIM, atau buku...">
                </div>

                <div class="report-field">
                    <label for="status_pembayaran">Status Pembayaran</label>
                    <select name="status_pembayaran" id="status_pembayaran">
                        <option value="">Semua Status Pembayaran</option>

                        @foreach(['Belum Dibayar', 'Menunggu Verifikasi', 'Ditolak', 'Sudah Dibayar'] as $status)
                            <option value="{{ $status }}"
                                @selected(request('status_pembayaran') == $status)>
                                {{ $status }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="report-filter-actions">
                    <button type="submit" class="report-filter-submit">Cari</button>

                    <a href="{{ route('pimpinan.laporan.denda') }}"
                       class="report-filter-reset">
                        Reset
                    </a>
                </div>

            </form>
        </section>

        {{-- VERIFIKASI QR --}}
        <section class="verification-card">
            <h3>Verifikasi Keaslian Laporan</h3>
            <p>
                Terbitkan kode QR verifikasi sebelum mencetak laporan denda.
            </p>

            <form method="POST"
                  action="{{ route('pimpinan.laporan.verifikasi.terbitkan') }}">
                @csrf

                <input type="hidden"
                       name="jenis_laporan"
                       value="Laporan Data Denda">

                <input type="hidden"
                       name="filter_data[cari]"
                       value="{{ request('cari') }}">

                <input type="hidden"
                       name="filter_data[status_pembayaran]"
                       value="{{ request('status_pembayaran') }}">

                <button type="submit" class="verification-button">
                    Siapkan QR & Cetak Laporan
                </button>
            </form>

            @if(session('laporan_verifikasi_token'))
                @php
                    $urlVerifikasi = route(
                        'laporan.verifikasi',
                        session('laporan_verifikasi_token')
                    );
                @endphp

                <div class="verification-qr">
                    <div>
                        {!! \SimpleSoftwareIO\QrCode\Facades\QrCode::format('svg')->size(105)->margin(1)->generate($urlVerifikasi) !!}
                    </div>

                    <div>
                        <p><strong>QR verifikasi berhasil diterbitkan.</strong></p>
                        <p>Silakan cetak laporan menggunakan tombol di bawah.</p>

                        <button type="button"
                                onclick="window.print()"
                                class="verification-button">
                            Cetak Sekarang
                        </button>
                    </div>
                </div>
            @endif
        </section>

        {{-- TABEL WEBSITE --}}
        <section class="report-table-panel">

            <div class="report-table-heading">
                <div>
                    <h2>Daftar Denda Anggota</h2>
                    <p>
                        Rincian denda berdasarkan transaksi pengembalian buku.
                        Jumlah data: {{ $denda->total() }} denda
                    </p>
                </div>

                <div class="report-print-date">
                    Dicetak: {{ now()->format('d/m/Y H:i') }}
                </div>
            </div>

            <div class="report-table-wrap">
                <table class="report-table">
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
                        @forelse($denda as $index => $item)
                            <tr>
                                <td class="report-number">
                                    {{ $denda->firstItem() + $index }}
                                </td>

                                <td class="report-primary">
                                    {{ $item->pengembalian->detailPeminjaman->peminjaman->nomor_peminjaman ?? '-' }}
                                </td>

                                <td>
                                    <div class="report-primary">
                                        {{ $item->pengembalian->detailPeminjaman->peminjaman->anggota->nama_lengkap ?? '-' }}
                                    </div>
                                    <div class="report-secondary">
                                        NIM: {{ $item->pengembalian->detailPeminjaman->peminjaman->anggota->nim ?? '-' }}
                                    </div>
                                </td>

                                <td>
                                    {{ $item->pengembalian->detailPeminjaman->buku->judul ?? '-' }}
                                </td>

                                <td>{{ $item->jumlah_hari }} hari</td>

                                <td>
                                    Rp{{ number_format($item->tarif_per_hari, 0, ',', '.') }}
                                </td>

                                <td class="report-primary">
                                    Rp{{ number_format($item->jumlah_denda, 0, ',', '.') }}
                                </td>

                                <td>
                                    @php
                                        $metode = $item->pembayaran
                                            ->where('status', 'Berhasil')
                                            ->first()?->metode;
                                    @endphp
                                    {{ $metode ?? '-' }}
                                </td>

                                <td>
                                    @php
                                        $warnaStatus = match($item->status_pembayaran) {
                                            'Belum Dibayar' => 'status-unpaid',
                                            'Menunggu Verifikasi' => 'status-pending',
                                            'Ditolak' => 'status-rejected',
                                            'Sudah Dibayar' => 'status-paid',
                                            default => 'status-default',
                                        };
                                    @endphp

                                    <span class="report-status {{ $warnaStatus }}">
                                        {{ $item->status_pembayaran }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="report-empty">
                                    Belum ada data denda yang sesuai.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($denda->hasPages())
                <div class="report-pagination">
                    {{ $denda->links() }}
                </div>
            @endif

        </section>
    </div>

    {{-- DOKUMEN KHUSUS CETAK --}}
    <div class="print-document">

        {{-- KOP RESMI --}}
        <div class="kop-laporan">
            <h1>UNIVERSITAS PRABUMULIH</h1>
            <h2>PERPUSTAKAAN DIGITAL</h2>
            <p>SISTEM INFORMASI PERPUSTAKAAN</p>
            <p>PRABUMULIH</p>
        </div>

        <h2 class="print-title">Laporan Data Denda</h2>

        <p class="print-period">
            Periode laporan:
            {{ request('status_pembayaran') ?: 'Semua Status Pembayaran' }}
        </p>

        <div class="print-information">
            <span>
                Kata kunci:
                {{ request('cari') ?: 'Semua Data' }}
            </span>
            <span>
                Tanggal cetak: {{ now()->format('d/m/Y H:i') }}
            </span>
        </div>

        <table class="print-table">
            <thead>
                <tr>
                    <th style="width:4%">No.</th>
                    <th style="width:12%">Nomor Peminjaman</th>
                    <th style="width:14%">Anggota</th>
                    <th style="width:13%">Judul Buku</th>
                    <th style="width:7%">Jumlah Hari</th>
                    <th style="width:9%">Tarif / Hari</th>
                    <th style="width:10%">Total Denda</th>
                    <th style="width:12%">Metode Pembayaran</th>
                    <th style="width:19%">Status Pembayaran</th>
                </tr>
            </thead>

            <tbody>
                @forelse($dendaCetak as $index => $item)
                    <tr>
                        <td class="center">{{ $index + 1 }}</td>

                        <td>
                            {{ $item->pengembalian->detailPeminjaman->peminjaman->nomor_peminjaman ?? '-' }}
                        </td>

                        <td>
                            {{ $item->pengembalian->detailPeminjaman->peminjaman->anggota->nama_lengkap ?? '-' }}
                            <br>
                            NIM:
                            {{ $item->pengembalian->detailPeminjaman->peminjaman->anggota->nim ?? '-' }}
                        </td>

                        <td>
                            {{ $item->pengembalian->detailPeminjaman->buku->judul ?? '-' }}
                        </td>

                        <td class="center">
                            {{ $item->jumlah_hari }} hari
                        </td>

                        <td>
                            Rp{{ number_format($item->tarif_per_hari, 0, ',', '.') }}
                        </td>

                        <td>
                            Rp{{ number_format($item->jumlah_denda, 0, ',', '.') }}
                        </td>

                        <td>
                            @php
                                $metodeCetak = $item->pembayaran
                                    ->where('status', 'Berhasil')
                                    ->first()?->metode;
                            @endphp
                            {{ $metodeCetak ?? '-' }}
                        </td>

                        <td>{{ $item->status_pembayaran }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" class="center">
                            Belum ada data denda.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div class="print-total">
            Total Data Denda: {{ $dendaCetak->count() }} data
        </div>

        {{-- TANDA TANGAN DAN QR --}}
        <div class="print-signature">
            <div class="print-signature-content">
                <p>Prabumulih, {{ now()->translatedFormat('d F Y') }}</p>
                <p>Pimpinan Perpustakaan Digital,</p>

                <div class="print-qr">
                    @if(session('laporan_verifikasi_token'))
                        {!! \SimpleSoftwareIO\QrCode\Facades\QrCode::format('svg')->size(105)->margin(1)->generate(route('laporan.verifikasi', session('laporan_verifikasi_token'))) !!}
                    @else
                        <span>QR belum diterbitkan</span>
                    @endif
                </div>

                <p class="print-signature-name">
                    {{ auth()->user()->name }}
                </p>
                <p class="print-signature-role">Pimpinan</p>

                <p class="print-note">
                    Pindai QR Code untuk memeriksa status penerbitan laporan
                    pada sistem informasi perpustakaan.
                </p>
            </div>
        </div>

    </div>
</div>

@endsection
