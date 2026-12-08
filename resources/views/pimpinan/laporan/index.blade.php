
@extends('layouts.app')

@section('content')

<style>
    .report-index {
        display: flex;
        flex-direction: column;
        gap: 22px;
        color: #10264d;
    }

    .report-hero {
        position: relative;
        overflow: hidden;
        padding: 28px 30px;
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
        margin-top: 7px;
        color: #dce7f6;
        font-size: 12px;
        line-height: 1.7;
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

    .report-section-title {
        margin: 0;
        color: #10264d;
        font-size: 16px;
        font-weight: 800;
    }

    .report-section-description {
        margin-top: 5px;
        color: #718096;
        font-size: 11px;
        line-height: 1.6;
    }

    .report-stat-grid {
        display: grid;
        grid-template-columns: repeat(5, minmax(0, 1fr));
        gap: 13px;
    }

    .report-stat {
        position: relative;
        overflow: hidden;
        min-width: 0;
        padding: 19px;
        border: 1px solid #254777;
        border-radius: 15px;
        color: white;
        background: linear-gradient(135deg, #10264d, #193e70);
        box-shadow: 0 5px 15px rgba(16,38,77,.09);
    }

    .report-stat::after {
        position: absolute;
        right: -18px;
        bottom: -28px;
        width: 90px;
        height: 90px;
        border: 1px solid rgba(245,223,161,.17);
        border-radius: 50%;
        content: "";
    }

    .report-stat-label {
        position: relative;
        z-index: 1;
        min-height: 34px;
        color: #dce7f6;
        font-size: 11px;
        font-weight: 600;
        line-height: 1.5;
    }

    .report-stat-value {
        position: relative;
        z-index: 1;
        margin-top: 10px;
        color: #ffffff;
        font-size: 27px;
        font-weight: 800;
        overflow-wrap: anywhere;
    }

    .report-stat-note {
        position: relative;
        z-index: 1;
        margin-top: 5px;
        color: #f5dfa1;
        font-size: 10px;
    }

    .report-table-panel {
        overflow: hidden;
        border: 1px solid #dce5f1;
        border-radius: 17px;
        background: white;
        box-shadow: 0 5px 18px rgba(16,38,77,.055);
    }

    .report-table-heading {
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
        margin-top: 5px;
        color: #dce7f6;
        font-size: 11px;
    }

    .report-table-wrap {
        width: 100%;
        overflow-x: auto;
    }

    .report-table {
        width: 100%;
        min-width: 700px;
        border-collapse: collapse;
        text-align: left;
    }

    .report-table thead {
        color: white;
        background: #19396c;
    }

    .report-table th {
        padding: 14px 16px;
        border-right: 1px solid rgba(255,255,255,.1);
        font-size: 10px;
        font-weight: 800;
        white-space: nowrap;
    }

    .report-table td {
        padding: 15px 16px;
        border-bottom: 1px solid #e7edf5;
        color: #43536b;
        font-size: 11px;
        vertical-align: middle;
    }

    .report-table tbody tr:nth-child(even) {
        background: #f3f6fb;
    }

    .report-table tbody tr:hover {
        background: #eaf1fb;
    }

    .report-number {
        color: #10264d !important;
        font-weight: 800;
        text-align: center;
    }

    .report-name {
        color: #10264d !important;
        font-weight: 800;
    }

    .report-description {
        color: #64748b !important;
        line-height: 1.6;
    }

    .report-total {
        color: #10264d !important;
        font-size: 13px !important;
        font-weight: 800;
        text-align: center;
    }

    .report-action {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        padding: 9px 13px;
        border: 1px solid #10264d;
        border-radius: 9px;
        color: white;
        background: linear-gradient(135deg, #10264d, #214b7e);
        font-size: 10px;
        font-weight: 700;
        text-decoration: none;
        white-space: nowrap;
        transition: .2s;
    }

    .report-action:hover {
        border-color: #d8bd83;
        color: #f5dfa1;
        background: #091a36;
        transform: translateY(-1px);
    }

    .report-action-disabled {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 9px 13px;
        border: 1px solid #dce5f1;
        border-radius: 9px;
        color: #8290a4;
        background: #edf1f7;
        font-size: 10px;
        font-weight: 700;
        white-space: nowrap;
    }

    .report-bottom-note {
        padding: 17px 20px;
        border: 1px solid #254777;
        border-radius: 15px;
        color: white;
        background: linear-gradient(110deg, #10264d, #193e70);
    }

    .report-bottom-note strong {
        display: block;
        color: #f5dfa1;
        font-size: 12px;
    }

    .report-bottom-note p {
        margin-top: 5px;
        color: #dce7f6;
        font-size: 11px;
        line-height: 1.7;
    }

    @media (max-width: 1100px) {
        .report-stat-grid {
            grid-template-columns: repeat(3, minmax(0, 1fr));
        }
    }

    @media (max-width: 700px) {
        .report-stat-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .report-hero {
            padding: 23px;
        }

        .report-hero h1 {
            font-size: 22px;
        }
    }

    @media (max-width: 420px) {
        .report-stat-grid {
            grid-template-columns: 1fr;
        }

        .report-stat {
            padding: 17px;
        }

        .report-stat-label {
            min-height: 0;
        }

        .report-stat-value {
            font-size: 25px;
        }
    }
</style>

<div class="report-index">

    {{-- HEADER --}}
    <section class="report-hero">
        <h1>Laporan Perpustakaan</h1>

        <p>
            Ringkasan dan informasi data Perpustakaan Digital
            Universitas Prabumulih.
        </p>

        <span class="report-label">
            PUSAT INFORMASI DAN LAPORAN PERPUSTAKAAN
        </span>
    </section>

    {{-- STATISTIK --}}
    @php
        $statistik = [
            ['judul' => 'Total Buku', 'jumlah' => $totalBuku],
            ['judul' => 'Total Anggota', 'jumlah' => $totalAnggota],
            ['judul' => 'Peminjaman', 'jumlah' => $totalPeminjaman],
            ['judul' => 'Pengembalian', 'jumlah' => $totalPengembalian],
            ['judul' => 'Data Denda', 'jumlah' => $totalDenda],
        ];
    @endphp

    <section>
        <div style="margin-bottom: 14px;">
            <h2 class="report-section-title">Ringkasan Data Perpustakaan</h2>
            <p class="report-section-description">
                Jumlah keseluruhan data yang tercatat dalam sistem perpustakaan.
            </p>
        </div>

        <div class="report-stat-grid">
            @foreach($statistik as $stat)
                <div class="report-stat">
                    <p class="report-stat-label">
                        {{ $stat['judul'] }}
                    </p>

                    <p class="report-stat-value">
                        {{ number_format($stat['jumlah'], 0, ',', '.') }}
                    </p>

                    <p class="report-stat-note">
                        Data tercatat
                    </p>
                </div>
            @endforeach
        </div>
    </section>

    {{-- DAFTAR LAPORAN --}}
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

    <section class="report-table-panel">

        <div class="report-table-heading">
            <h2>Daftar Laporan</h2>
            <p>
                Pilih jenis laporan yang ingin dilihat dan dicetak.
            </p>
        </div>

        <div class="report-table-wrap">
            <table class="report-table">

                <thead>
                    <tr>
                        <th style="width: 6%;">No.</th>
                        <th style="width: 25%;">Jenis Laporan</th>
                        <th style="width: 39%;">Keterangan</th>
                        <th style="width: 13%; text-align: center;">Total Data</th>
                        <th style="width: 17%; text-align: center;">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($daftarLaporan as $index => $laporan)
                        <tr>
                            <td class="report-number">
                                {{ $index + 1 }}
                            </td>

                            <td class="report-name">
                                {{ $laporan['nama'] }}
                            </td>

                            <td class="report-description">
                                {{ $laporan['keterangan'] }}
                            </td>

                            <td class="report-total">
                                {{ number_format($laporan['jumlah'], 0, ',', '.') }}
                            </td>

                            <td style="text-align: center;">
                                @if(isset($laporan['route']))
                                    <a href="{{ $laporan['route'] }}"
                                       class="report-action">
                                        Lihat Laporan
                                        <span aria-hidden="true">→</span>
                                    </a>
                                @else
                                    <span class="report-action-disabled">
                                        Segera Tersedia
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>

            </table>
        </div>

    </section>

    {{-- INFORMASI --}}
    <section class="report-bottom-note">
        <strong>Informasi Laporan Perpustakaan</strong>
        <p>
            Gunakan daftar laporan di atas untuk melihat rincian data buku,
            anggota, peminjaman, pengembalian, dan denda. Setiap halaman
            laporan menyediakan fitur filter dan cetak dokumen PDF.
        </p>
    </section>

</div>

@endsection
