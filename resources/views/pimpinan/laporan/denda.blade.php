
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
    }

    /* PENGATURAN CETAK PDF */
    @page {
        size: A4 portrait;
        margin: 10mm;
    }

    @media print {
        html,
        body {
            width: 100% !important;
            min-width: 0 !important;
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
            min-width: 0 !important;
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
            gap: 0 !important;
        }

        .report-hero {
            display: block !important;
            margin: 0 0 5mm !important;
            padding: 12px 15px !important;
            border-radius: 0 !important;
            background: #10264d !important;
            color: #ffffff !important;
            break-inside: avoid !important;
        }

        .report-hero h1 {
            color: #ffffff !important;
            font-size: 16pt !important;
        }

        .report-hero p {
            margin-top: 5px !important;
            color: #e5edf8 !important;
            font-size: 8pt !important;
        }

        .report-label {
            margin-top: 7px !important;
            padding: 4px 8px !important;
            color: #f5dfa1 !important;
            font-size: 7pt !important;
        }

        .report-stat-grid {
            display: grid !important;
            grid-template-columns: repeat(3, 1fr) !important;
            gap: 7px !important;
            margin-bottom: 5mm !important;
            break-inside: avoid !important;
        }

        .report-stat {
            padding: 9px !important;
            border: 1px solid #254777 !important;
            border-radius: 0 !important;
            background: #10264d !important;
            box-shadow: none !important;
        }

        .report-stat-label {
            color: #e5edf8 !important;
            font-size: 7pt !important;
        }

        .report-stat-value {
            margin-top: 4px !important;
            color: #ffffff !important;
            font-size: 16pt !important;
        }

        .report-table-panel {
            display: block !important;
            width: 100% !important;
            overflow: visible !important;
            margin: 0 !important;
            border: 1px solid #aab5c4 !important;
            border-radius: 0 !important;
            box-shadow: none !important;
        }

        .report-table-heading {
            display: flex !important;
            justify-content: space-between !important;
            align-items: center !important;
            padding: 8px 9px !important;
            border-bottom: 2px solid #d8bd83 !important;
            background: #10264d !important;
            break-inside: avoid !important;
        }

        .report-table-heading h2 {
            color: #ffffff !important;
            font-size: 9pt !important;
        }

        .report-table-heading p {
            color: #e5edf8 !important;
            font-size: 7pt !important;
        }

        .report-print-date {
            color: #f5dfa1 !important;
            font-size: 7pt !important;
        }

        .report-table-wrap {
            display: block !important;
            width: 100% !important;
            overflow: visible !important;
        }

        .report-table {
            display: table !important;
            width: 100% !important;
            min-width: 0 !important;
            table-layout: fixed !important;
            border-collapse: collapse !important;
            border-spacing: 0 !important;
        }

        .report-table thead {
            display: table-header-group !important;
            background: #19396c !important;
        }

        .report-table tbody {
            display: table-row-group !important;
        }

        .report-table tr {
            break-inside: avoid !important;
            page-break-inside: avoid !important;
        }

        .report-table th {
            padding: 5px 2px !important;
            border: 1px solid #d1d9e5 !important;
            color: #ffffff !important;
            background: #19396c !important;
            font-size: 5.8pt !important;
            line-height: 1.2 !important;
            white-space: normal !important;
            overflow-wrap: anywhere !important;
        }

        .report-table td {
            padding: 5px 2px !important;
            border: 1px solid #d7dee8 !important;
            color: #24344d !important;
            font-size: 5.8pt !important;
            line-height: 1.3 !important;
            vertical-align: top !important;
            overflow-wrap: anywhere !important;
            word-break: normal !important;
        }

        .report-table tbody tr:nth-child(even) {
            background: #edf2f9 !important;
        }

        .report-number,
        .report-primary {
            color: #10264d !important;
            font-weight: bold !important;
        }

        .report-secondary {
            margin-top: 2px !important;
            color: #52627a !important;
            font-size: 5.3pt !important;
        }

        .report-status {
            padding: 2px 3px !important;
            border: 1px solid #b8c3d1 !important;
            border-radius: 2px !important;
            color: #24344d !important;
            background: #edf2f9 !important;
            font-size: 5.5pt !important;
            white-space: normal !important;
        }

        /* Lebar sembilan kolom total 100% */
        .report-table th:nth-child(1),
        .report-table td:nth-child(1) {
            width: 4% !important;
            text-align: center !important;
        }

        .report-table th:nth-child(2),
        .report-table td:nth-child(2) {
            width: 12% !important;
        }

        .report-table th:nth-child(3),
        .report-table td:nth-child(3) {
            width: 14% !important;
        }

        .report-table th:nth-child(4),
        .report-table td:nth-child(4) {
            width: 13% !important;
        }

        .report-table th:nth-child(5),
        .report-table td:nth-child(5) {
            width: 7% !important;
            text-align: center !important;
        }

        .report-table th:nth-child(6),
        .report-table td:nth-child(6) {
            width: 9% !important;
        }

        .report-table th:nth-child(7),
        .report-table td:nth-child(7) {
            width: 10% !important;
        }

        .report-table th:nth-child(8),
        .report-table td:nth-child(8) {
            width: 12% !important;
        }

        .report-table th:nth-child(9),
        .report-table td:nth-child(9) {
            width: 19% !important;
        }

        .report-empty {
            padding: 15px !important;
            text-align: center !important;
        }

        a {
            color: inherit !important;
            text-decoration: none !important;
        }
    }
</style>

<div class="report-page">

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

    {{-- TOMBOL CETAK --}}
    <div class="report-actions report-no-print">
        <button onclick="window.print()"
                type="button"
                class="report-button report-button-print">
            ▤ Cetak Laporan
        </button>
    </div>

    {{-- STATISTIK --}}
    <div class="report-stat-grid">

        <div class="report-stat">
            <p class="report-stat-label">Total Data Denda</p>
            <p class="report-stat-value">
                {{ $denda->total() }}
            </p>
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
    <section class="report-filter report-no-print">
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

                    <option value="Belum Dibayar"
                        @selected(request('status_pembayaran') == 'Belum Dibayar')>
                        Belum Dibayar
                    </option>

                    <option value="Menunggu Verifikasi"
                        @selected(request('status_pembayaran') == 'Menunggu Verifikasi')>
                        Menunggu Verifikasi
                    </option>

                    <option value="Ditolak"
                        @selected(request('status_pembayaran') == 'Ditolak')>
                        Ditolak
                    </option>

                    <option value="Sudah Dibayar"
                        @selected(request('status_pembayaran') == 'Sudah Dibayar')>
                        Sudah Dibayar
                    </option>
                </select>
            </div>

            <div class="report-filter-actions">
                <button type="submit" class="report-filter-submit">
                    Cari
                </button>

                <a href="{{ route('pimpinan.laporan.denda') }}"
                   class="report-filter-reset">
                    Reset
                </a>
            </div>

        </form>
    </section>

    {{-- TABEL DENDA --}}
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
                                    NIM:
                                    {{ $item->pengembalian->detailPeminjaman->peminjaman->anggota->nim ?? '-' }}
                                </div>
                            </td>

                            <td>
                                {{ $item->pengembalian->detailPeminjaman->buku->judul ?? '-' }}
                            </td>

                            <td>
                                {{ $item->jumlah_hari }} hari
                            </td>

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

        {{-- PAGINATION --}}
        @if($denda->hasPages())
            <div class="report-pagination report-no-print">
                {{ $denda->links() }}
            </div>
        @endif

    </section>

</div>

@endsection
