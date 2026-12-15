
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

    .report-button-back {
        border: 1px solid #d6dfeb;
        color: #10264d;
        background: white;
    }

    .report-button-print {
        border: 1px solid #d8bd83;
        color: #10264d;
        background: linear-gradient(135deg, #f5dfa1, #d8bd83);
    }

    .report-button-qr {
        border: 1px solid #10264d;
        color: white;
        background: #10264d;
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
        grid-template-columns: 1.4fr 1fr auto;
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
        min-width: 950px;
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

    .report-number,
    .report-member-name {
        color: #10264d !important;
        font-weight: 800;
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

    .verification-card {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 18px;
        padding: 20px;
        border: 1px solid #dce5f1;
        border-radius: 16px;
        background: white;
        box-shadow: 0 5px 16px rgba(16,38,77,.05);
    }

    .verification-card h3 {
        margin: 0 0 6px;
        color: #10264d;
        font-size: 14px;
        font-weight: 800;
    }

    .verification-card p {
        margin: 0;
        color: #64748b;
        font-size: 11px;
    }

    .verification-qr {
        padding: 12px;
        border: 1px solid #dce5f1;
        border-radius: 12px;
        background: white;
        text-align: center;
    }

    .verification-qr svg {
        display: block;
        width: 115px;
        height: 115px;
        margin: auto;
    }

    .verification-qr p {
        margin-top: 7px;
        color: #10264d;
        font-size: 10px;
        font-weight: 700;
    }

    .print-document {
        display: none;
    }

    @media (max-width: 850px) {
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
    }

    /* FORMAT CETAK RESMI */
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
            background: white !important;
            color: black !important;
            font-family: Arial, Helvetica, sans-serif !important;
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
        }

        nav,
        aside,
        header,
        footer,
        .report-no-print,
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
            box-shadow: none !important;
            transform: none !important;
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
            color: #000 !important;
            font-size: 10pt !important;
        }

        .kop-laporan {
            width: 100%;
            padding-bottom: 10px;
            margin-bottom: 15px;
            text-align: center;
            border-bottom: 3px double #000;
        }

        .kop-laporan h2 {
            margin: 0 0 3px;
            font-size: 15pt;
            font-weight: 800;
        }

        .kop-laporan h3 {
            margin: 0 0 3px;
            font-size: 13pt;
            font-weight: 800;
        }

        .kop-laporan p {
            margin: 0;
            font-size: 9pt;
        }

        .judul-laporan {
            margin: 15px 0 5px;
            text-align: center;
            font-size: 12pt;
            font-weight: bold;
            text-transform: uppercase;
        }

        .periode-laporan {
            margin: 0 0 13px;
            text-align: center;
            font-size: 9pt;
        }

        .print-info {
            margin-bottom: 9px;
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
            border: 1px solid #000;
            text-align: left;
            vertical-align: top;
            overflow-wrap: anywhere;
        }

        .print-table th {
            text-align: center;
            font-weight: bold;
            background: #e9e9e9 !important;
            color: #000 !important;
        }

        .print-table tr {
            page-break-inside: avoid;
            break-inside: avoid;
        }

        .print-table td.center {
            text-align: center;
        }

        .print-total {
            margin-top: 10px;
            font-size: 9pt;
            font-weight: bold;
        }

        .print-signature {
            display: flex;
            justify-content: flex-end;
            margin-top: 25px;
            page-break-inside: avoid;
            break-inside: avoid;
        }

        .signature-content {
            width: 210px;
            text-align: center;
            font-size: 9pt;
        }

        .signature-content p {
            margin: 3px 0;
        }

        .signature-qr {
            margin: 8px auto;
        }

        .signature-qr svg {
            display: block;
            width: 95px;
            height: 95px;
            margin: auto;
        }

        .signature-name {
            margin-top: 8px !important;
            font-weight: bold;
            text-decoration: underline;
        }
    }
</style>

<div class="report-page">

    {{-- TAMPILAN WEBSITE --}}
    <div class="report-no-print">

        <section class="report-hero">
            <h1>Laporan Data Anggota</h1>
            <p>
                Daftar anggota Perpustakaan Digital Universitas Prabumulih.
            </p>
            <span class="report-label">
                LAPORAN RESMI PERPUSTAKAAN
            </span>
        </section>

        <div class="report-actions">
            <a href="{{ route('pimpinan.laporan.index') }}"
               class="report-button report-button-back">
                ← Kembali
            </a>
        </div>

        {{-- FILTER --}}
        <section class="report-filter">
            <h2 class="report-filter-title">Filter Data Anggota</h2>

            <form method="GET"
                  action="{{ route('pimpinan.laporan.anggota') }}"
                  class="report-filter-grid">

                <div class="report-field">
                    <label for="cari">Cari Anggota</label>
                    <input type="text"
                           id="cari"
                           name="cari"
                           value="{{ request('cari') }}"
                           placeholder="NIM, nama, nomor anggota, email...">
                </div>

                <div class="report-field">
                    <label for="jenis_kelamin">Jenis Kelamin</label>
                    <select name="jenis_kelamin" id="jenis_kelamin">
                        <option value="">Semua Jenis Kelamin</option>

                        <option value="Laki-laki"
                            @selected(request('jenis_kelamin') === 'Laki-laki')>
                            Laki-laki
                        </option>

                        <option value="Perempuan"
                            @selected(request('jenis_kelamin') === 'Perempuan')>
                            Perempuan
                        </option>
                    </select>
                </div>

                <div class="report-filter-actions">
                    <button type="submit" class="report-filter-submit">
                        Terapkan Filter
                    </button>

                    <a href="{{ route('pimpinan.laporan.anggota') }}"
                       class="report-filter-reset">
                        Reset
                    </a>
                </div>
            </form>
        </section>

        {{-- TABEL WEBSITE --}}
        <section class="report-table-panel">

            <div class="report-table-heading">
                <div>
                    <h2>Daftar Anggota Perpustakaan</h2>
                    <p>
                        Jumlah data sesuai filter:
                        {{ $anggota->total() }} anggota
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
                            <th>Nomor Anggota</th>
                            <th>NIM</th>
                            <th>Nama Lengkap</th>
                            <th>Jenis Kelamin</th>
                            <th>Email</th>
                            <th>No. Telepon</th>
                            <th>Alamat</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($anggota as $index => $item)
                            <tr>
                                <td class="report-number">
                                    {{ $anggota->firstItem() + $index }}
                                </td>

                                <td>{{ $item->nomor_anggota }}</td>
                                <td>{{ $item->nim }}</td>

                                <td class="report-member-name">
                                    {{ $item->nama_lengkap }}
                                </td>

                                <td>{{ $item->jenis_kelamin }}</td>
                                <td>{{ $item->user->email ?? '-' }}</td>

                                <td>
                                    {{ $item->nomor_telepon ?? $item->no_telepon ?? '-' }}
                                </td>

                                <td>{{ $item->alamat ?? '-' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="report-empty">
                                    Tidak ada data anggota yang ditemukan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($anggota->hasPages())
                <div class="report-pagination">
                    {{ $anggota->links() }}
                </div>
            @endif

        </section>

        {{-- QR VERIFIKASI --}}
        <section class="verification-card">
            <div>
                <h3>Verifikasi Keaslian Laporan</h3>
                <p>
                    Terbitkan QR Code terlebih dahulu sebelum mencetak laporan.
                    QR Code digunakan untuk memeriksa catatan penerbitan laporan.
                </p>

                <form method="POST"
                      action="{{ route('pimpinan.laporan.verifikasi.terbitkan') }}"
                      style="margin-top: 13px;">
                    @csrf

                    <input type="hidden"
                           name="jenis_laporan"
                           value="Laporan Data Anggota">

                    <input type="hidden"
                           name="filter_data[cari]"
                           value="{{ request('cari') }}">

                    <input type="hidden"
                           name="filter_data[jenis_kelamin]"
                           value="{{ request('jenis_kelamin') }}">

                    <button type="submit"
                            class="report-button report-button-qr">
                        Siapkan QR & Cetak Laporan
                    </button>
                </form>
            </div>

            @if(session('laporan_verifikasi_token'))
                @php
                    $tokenVerifikasi = session('laporan_verifikasi_token');
                    $urlVerifikasi = route('laporan.verifikasi', $tokenVerifikasi);
                @endphp

                <div class="verification-qr">
                    {!! \SimpleSoftwareIO\QrCode\Facades\QrCode::format('svg')->size(115)->margin(1)->generate($urlVerifikasi) !!}
                    <p>QR Verifikasi Laporan</p>

                    <button type="button"
                            onclick="window.print()"
                            class="report-button report-button-print"
                            style="margin-top: 8px;">
                        Cetak Sekarang
                    </button>
                </div>
            @endif
        </section>

    </div>

    {{-- DOKUMEN KHUSUS CETAK --}}
    <div class="print-document">

        <div class="kop-laporan">
            <h2>UNIVERSITAS PRABUMULIH</h2>
            <h3>PERPUSTAKAAN DIGITAL</h3>
            <p>SISTEM INFORMASI PERPUSTAKAAN</p>
            <p>PRABUMULIH</p>
        </div>

        <h2 class="judul-laporan">LAPORAN DATA ANGGOTA</h2>

        <p class="periode-laporan">
            Periode / Filter:
            @if(request('cari') || request('jenis_kelamin'))
                @if(request('cari'))
                    Pencarian: {{ request('cari') }}.
                @endif

                @if(request('jenis_kelamin'))
                    Jenis Kelamin: {{ request('jenis_kelamin') }}.
                @endif
            @else
                Seluruh Data Anggota
            @endif
        </p>

        <div class="print-info">
            Tanggal Cetak: {{ now()->translatedFormat('d F Y, H:i') }} WIB
        </div>

        <table class="print-table">
            <thead>
                <tr>
                    <th style="width: 4%;">No.</th>
                    <th style="width: 13%;">Nomor Anggota</th>
                    <th style="width: 10%;">NIM</th>
                    <th style="width: 15%;">Nama Lengkap</th>
                    <th style="width: 9%;">Jenis Kelamin</th>
                    <th style="width: 17%;">Email</th>
                    <th style="width: 10%;">No. Telepon</th>
                    <th style="width: 22%;">Alamat</th>
                </tr>
            </thead>

            <tbody>
                @forelse($anggotaCetak as $index => $item)
                    <tr>
                        <td class="center">{{ $index + 1 }}</td>
                        <td>{{ $item->nomor_anggota }}</td>
                        <td>{{ $item->nim }}</td>
                        <td>{{ $item->nama_lengkap }}</td>
                        <td>{{ $item->jenis_kelamin }}</td>
                        <td>{{ $item->user->email ?? '-' }}</td>
                        <td>{{ $item->nomor_telepon ?? $item->no_telepon ?? '-' }}</td>
                        <td>{{ $item->alamat ?? '-' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="center">
                            Tidak ada data anggota.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <p class="print-total">
            Jumlah seluruh data anggota: {{ $anggotaCetak->count() }} anggota
        </p>

        {{-- TANDA TANGAN DAN QR --}}
        <div class="print-signature">
            <div class="signature-content">
                <p>Prabumulih, {{ now()->translatedFormat('d F Y') }}</p>
                <p>Pimpinan Perpustakaan,</p>

                @if(session('laporan_verifikasi_token'))
                    @php
                        $tokenVerifikasi = session('laporan_verifikasi_token');
                        $urlVerifikasi = route('laporan.verifikasi', $tokenVerifikasi);
                    @endphp

                    <div class="signature-qr">
                        {!! \SimpleSoftwareIO\QrCode\Facades\QrCode::format('svg')->size(95)->margin(1)->generate($urlVerifikasi) !!}
                    </div>
                @else
                    <div style="height: 110px;"></div>
                @endif

                <p class="signature-name">
                    {{ auth()->user()->name ?? 'Pimpinan' }}
                </p>
                <p>Pimpinan</p>
            </div>
        </div>

    </div>

</div>

@endsection
