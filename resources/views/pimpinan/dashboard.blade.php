
@extends('layouts.app')

@section('content')
@php
    $dataGrafik = collect($statistikPeminjaman ?? []);
    $nilaiMaksimum = max(1, (int) $dataGrafik->max('total'));
@endphp

<style>
    .leader-dashboard {
        display: flex;
        flex-direction: column;
        gap: 24px;
        color: #10264d;
    }

    .leader-hero {
        position: relative;
        overflow: hidden;
        min-height: 220px;
        padding: 35px;
        border-radius: 22px;
        display: flex;
        align-items: center;
        background:
            linear-gradient(90deg, rgba(7, 24, 53, .96), rgba(16, 38, 77, .76)),
            url('https://s3.ap-southeast-1.amazonaws.com/maukuliah/gallery/021041/Gedung%202%20UNPRA-thumbnail.jpg')
            center/cover;
        color: white;
    }

    .leader-hero h1 {
        margin: 0 0 10px;
        font-size: clamp(24px, 3vw, 34px);
        font-weight: 800;
    }

    .leader-hero p {
        margin: 0;
        color: #e4eaf5;
    }

    .leader-date {
        display: inline-block;
        margin-top: 18px;
        padding: 9px 15px;
        border: 1px solid rgba(227,189,104,.55);
        border-radius: 30px;
        color: #f5dfa1;
        font-size: 13px;
    }

    .leader-section-title {
        margin: 0 0 16px;
        color: #10264d;
        font-size: 19px;
        font-weight: 800;
    }

    .leader-stats {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 16px;
    }

    .leader-stat {
        position: relative;
        overflow: hidden;
        min-height: 125px;
        padding: 20px;
        border-radius: 17px;
        color: white;
        background: linear-gradient(135deg, #10264d, #214d83);
        box-shadow: 0 7px 18px rgba(16,38,77,.13);
    }

    .leader-stat::after {
        content: "";
        position: absolute;
        width: 100px;
        height: 100px;
        right: -30px;
        bottom: -45px;
        border-radius: 50%;
        background: rgba(255,255,255,.07);
    }

    .leader-stat-label {
        color: #dbe6f5;
        font-size: 13px;
        font-weight: 600;
    }

    .leader-stat-value {
        margin-top: 12px;
        font-size: 29px;
        font-weight: 800;
        color: #fff;
    }

    .leader-stat-icon {
        float: right;
        font-size: 24px;
        color: #f5dfa1;
    }

    .leader-secondary-stats {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 16px;
    }

    .leader-panel {
        min-width: 0;
        padding: 22px;
        border: 1px solid #e1e9f5;
        border-radius: 19px;
        background: #fff;
        box-shadow: 0 5px 18px rgba(16,38,77,.055);
    }

    .leader-panel-heading {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        margin-bottom: 18px;
    }

    .leader-panel-heading h2 {
        margin: 0;
        color: #10264d;
        font-size: 18px;
        font-weight: 800;
    }

    .leader-panel-heading p {
        margin: 5px 0 0;
        color: #718096;
        font-size: 12px;
    }

    /* AREA DIAGRAM BATANG */
    .leader-chart {
        min-height: 300px;
        padding: 22px 18px 15px;
        border-radius: 16px;
        background: linear-gradient(145deg, #0b1d3b, #173d70);
        overflow: hidden;
    }

    .leader-chart-inner {
        display: flex;
        align-items: stretch;
        gap: 12px;
        height: 260px;
    }

    .leader-y-axis {
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        padding: 0 0 27px;
        color: #d6e1f1;
        font-size: 10px;
        text-align: right;
        min-width: 22px;
    }

    .leader-chart-columns {
        display: flex;
        align-items: stretch;
        justify-content: space-around;
        gap: 10px;
        flex: 1;
        min-width: 0;
        border-bottom: 1px solid rgba(255,255,255,.35);
        background-image: linear-gradient(
            to bottom,
            rgba(255,255,255,.12) 1px,
            transparent 1px
        );
        background-size: 100% 25%;
    }

    .leader-chart-column {
        display: flex;
        flex: 1;
        flex-direction: column;
        align-items: center;
        justify-content: flex-end;
        min-width: 0;
        height: 100%;
    }

    .leader-chart-number {
        margin-bottom: 7px;
        color: #fff;
        font-size: 11px;
        font-weight: 800;
    }

    .leader-chart-bar {
        width: min(45px, 75%);
        min-height: 3px;
        border-radius: 8px 8px 2px 2px;
        background: linear-gradient(
            180deg,
            #91c5ff 0%,
            #4387d4 45%,
            #24518b 100%
        );
        box-shadow: 0 0 12px rgba(104,169,238,.18);
        transition: height .3s ease;
    }

    .leader-chart-month {
        height: 27px;
        padding-top: 8px;
        color: #e5edf8;
        font-size: 10px;
        font-weight: 600;
        white-space: nowrap;
    }

    .leader-chart-empty {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 100%;
        color: #dbe6f5;
        font-size: 13px;
    }

    /* BUKU TERBARU */
    .leader-book-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 14px;
    }

    .leader-book-card {
        overflow: hidden;
        padding: 12px;
        border: 1px solid rgba(255,255,255,.08);
        border-radius: 14px;
        color: #fff;
        background: linear-gradient(145deg, #10264d, #214b7e);
    }

    .leader-book-cover {
        width: 100%;
        height: 155px;
        overflow: hidden;
        border-radius: 9px;
        background: #eaf0f8;
    }

    .leader-book-cover img,
    .leader-book-cover svg {
        display: block;
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .leader-book-title {
        margin-top: 12px;
        color: #fff;
        font-size: 13px;
        font-weight: 800;
        line-height: 1.5;
    }

    .leader-book-author {
        margin-top: 5px;
        color: #d3e0f1;
        font-size: 11px;
    }

    .leader-book-category {
        margin-top: 9px;
        color: #f5dfa1;
        font-size: 11px;
    }

    .leader-book-stock {
        margin-top: 10px;
        padding-top: 9px;
        border-top: 1px solid rgba(255,255,255,.15);
        color: #e4edf8;
        font-size: 11px;
    }

    /* TABEL PEMINJAMAN */
    .leader-table-wrap {
        width: 100%;
        overflow-x: auto;
    }

    .leader-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 620px;
    }

    .leader-table th {
        padding: 13px 12px;
        background: #10264d;
        color: #fff;
        font-size: 12px;
        text-align: left;
        white-space: nowrap;
    }

    .leader-table th:first-child {
        border-radius: 9px 0 0 0;
    }

    .leader-table th:last-child {
        border-radius: 0 9px 0 0;
    }

    .leader-table td {
        padding: 13px 12px;
        border-bottom: 1px solid #e8edf5;
        color: #34445e;
        font-size: 12px;
        vertical-align: middle;
    }

    .leader-status {
        display: inline-block;
        padding: 5px 10px;
        border-radius: 20px;
        background: #eaf2ff;
        color: #214d83;
        font-size: 10px;
        font-weight: 700;
    }

    .leader-empty {
        padding: 25px;
        color: #718096;
        text-align: center;
        font-size: 13px;
    }

    .leader-info {
        padding: 20px 23px;
        border-radius: 17px;
        background: linear-gradient(120deg, #0b1d3b, #1b477b);
        color: #fff;
        border-left: 5px solid #e3bd68;
    }

    .leader-info h3 {
        margin: 0 0 7px;
        color: #f5dfa1;
        font-size: 15px;
        font-weight: 800;
    }

    .leader-info p {
        margin: 0;
        color: #e0e9f5;
        font-size: 12px;
        line-height: 1.7;
    }

    @media (max-width: 1100px) {
        .leader-stats {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .leader-book-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 650px) {
        .leader-dashboard {
            gap: 17px;
        }

        .leader-hero {
            min-height: 190px;
            padding: 23px;
            border-radius: 16px;
        }

        .leader-stats {
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 10px;
        }

        .leader-stat {
            min-height: 105px;
            padding: 14px;
        }

        .leader-stat-value {
            font-size: 24px;
        }

        .leader-secondary-stats {
            grid-template-columns: 1fr;
            gap: 10px;
        }

        .leader-panel {
            padding: 15px;
        }

        .leader-book-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 10px;
        }

        .leader-book-cover {
            height: 135px;
        }

        .leader-chart {
            padding: 17px 10px 12px;
        }

        .leader-chart-inner {
            gap: 6px;
        }

        .leader-chart-columns {
            gap: 5px;
        }

        .leader-chart-month {
            font-size: 9px;
        }
    }
</style>

<div class="leader-dashboard">

    {{-- HERO --}}
    <section class="leader-hero">
        <div>
            <h1>Dashboard Pimpinan</h1>
            <p>Perpustakaan Digital Universitas Prabumulih</p>
            <span class="leader-date">
                {{ now()->translatedFormat('l, d F Y') }}
            </span>
        </div>
    </section>

    {{-- STATISTIK UTAMA --}}
    <section>
        <h2 class="leader-section-title">Ringkasan Perpustakaan</h2>

        <div class="leader-stats">
            <div class="leader-stat">
                <span class="leader-stat-icon">▤</span>
                <div class="leader-stat-label">Total Buku</div>
                <div class="leader-stat-value">{{ number_format($totalBuku ?? 0) }}</div>
            </div>

            <div class="leader-stat">
                <span class="leader-stat-icon">♙</span>
                <div class="leader-stat-label">Total Anggota</div>
                <div class="leader-stat-value">{{ number_format($totalAnggota ?? 0) }}</div>
            </div>

            <div class="leader-stat">
                <span class="leader-stat-icon">⇄</span>
                <div class="leader-stat-label">Peminjaman Aktif</div>
                <div class="leader-stat-value">{{ number_format($peminjamanAktif ?? 0) }}</div>
            </div>

            <div class="leader-stat">
                <span class="leader-stat-icon">▥</span>
                <div class="leader-stat-label">Peminjaman Bulan Ini</div>
                <div class="leader-stat-value">{{ number_format($peminjamanBulanIni ?? 0) }}</div>
            </div>
        </div>
    </section>

    {{-- STATISTIK TAMBAHAN --}}
    <section>
        <div class="leader-secondary-stats">
            <div class="leader-stat">
                <span class="leader-stat-icon">↩</span>
                <div class="leader-stat-label">Total Pengembalian</div>
                <div class="leader-stat-value">{{ number_format($totalPengembalian ?? 0) }}</div>
            </div>

            <div class="leader-stat">
                <span class="leader-stat-icon">◎</span>
                <div class="leader-stat-label">Total Denda</div>
                <div class="leader-stat-value">
                    Rp{{ number_format($totalDenda ?? 0, 0, ',', '.') }}
                </div>
            </div>

            <div class="leader-stat">
                <span class="leader-stat-icon">◷</span>
                <div class="leader-stat-label">Denda Belum Dibayar</div>
                <div class="leader-stat-value">
                    Rp{{ number_format($dendaBelumDibayar ?? 0, 0, ',', '.') }}
                </div>
            </div>
        </div>
    </section>

    {{-- GRAFIK PEMINJAMAN --}}
    <section class="leader-panel">
        <div class="leader-panel-heading">
            <div>
                <h2>Grafik Peminjaman Buku</h2>
                <p>Statistik jumlah peminjaman dalam 6 bulan terakhir</p>
            </div>
        </div>

        <div class="leader-chart">
            <div class="leader-chart-inner">

                <div class="leader-y-axis">
                    <span>{{ $nilaiMaksimum }}</span>
                    <span>{{ (int) ceil($nilaiMaksimum * .75) }}</span>
                    <span>{{ (int) ceil($nilaiMaksimum * .50) }}</span>
                    <span>{{ (int) ceil($nilaiMaksimum * .25) }}</span>
                    <span>0</span>
                </div>

                <div class="leader-chart-columns">
                    @forelse($dataGrafik as $statistik)
                        @php
                            $totalGrafik = (int) ($statistik['total'] ?? 0);
                            $tinggiBatang = $totalGrafik > 0
                                ? max(4, ($totalGrafik / $nilaiMaksimum) * 100)
                                : 0;
                        @endphp

                        <div class="leader-chart-column">
                            <span class="leader-chart-number">
                                {{ $totalGrafik }}
                            </span>

                            <div
                                class="leader-chart-bar"
                                style="height: {{ $tinggiBatang }}%;"
                                title="{{ $statistik['bulan'] ?? '' }}: {{ $totalGrafik }} peminjaman">
                            </div>

                            <span class="leader-chart-month">
                                {{ $statistik['bulan'] ?? '' }}
                            </span>
                        </div>
                    @empty
                        <div class="leader-chart-empty">
                            Belum ada data statistik peminjaman.
                        </div>
                    @endforelse
                </div>

            </div>
        </div>
    </section>

    {{-- BUKU TERBARU --}}
    <section class="leader-panel">
        <div class="leader-panel-heading">
            <div>
                <h2>Buku Terbaru</h2>
                <p>Koleksi buku terbaru di perpustakaan</p>
            </div>
        </div>

        @if(($bukuTerbaru ?? collect())->count())
            <div class="leader-book-grid">
                @foreach($bukuTerbaru as $buku)
                    @php
                        $stokTersedia = max(
                            0,
                            (int) $buku->stok - (int) $buku->stok_direservasi
                        );
                    @endphp

                    <div class="leader-book-card">
                        <div class="leader-book-cover">
                            @include('admin.buku.partials.sampul', [
                                'bukuSampul' => $buku,
                                'kelasSampul' => 'h-full w-full'
                            ])
                        </div>

                        <div class="leader-book-title">
                            {{ $buku->judul }}
                        </div>

                        <div class="leader-book-author">
                            {{ $buku->penulis ?? '-' }}
                        </div>

                        <div class="leader-book-category">
                            {{ $buku->kategori->nama_kategori ?? 'Tanpa Kategori' }}
                        </div>

                        <div class="leader-book-stock">
                            Stok tersedia: {{ $stokTersedia }}
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="leader-empty">
                Belum ada data buku terbaru.
            </div>
        @endif
    </section>

    {{-- PEMINJAMAN TERBARU --}}
    <section class="leader-panel">
        <div class="leader-panel-heading">
            <div>
                <h2>Peminjaman Terbaru</h2>
                <p>Daftar transaksi peminjaman terbaru anggota</p>
            </div>
        </div>

        <div class="leader-table-wrap">
            <table class="leader-table">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nomor Peminjaman</th>
                        <th>Nama Anggota</th>
                        <th>NIM</th>
                        <th>Tanggal Pengajuan</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($peminjamanTerbaru as $index => $peminjaman)
                        <tr>
                            <td>{{ $index + 1 }}</td>

                            <td>
                                {{ $peminjaman->nomor_peminjaman }}
                            </td>

                            <td>
                                {{ $peminjaman->anggota->nama_lengkap
                                    ?? $peminjaman->anggota->user->name
                                    ?? '-' }}
                            </td>

                            <td>
                                {{ $peminjaman->anggota->nim ?? '-' }}
                            </td>

                            <td>
                                {{ $peminjaman->created_at
                                    ? $peminjaman->created_at->format('d-m-Y')
                                    : '-' }}
                            </td>

                            <td>
                                <span class="leader-status">
                                    {{ $peminjaman->status }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="leader-empty">
                                Belum ada data peminjaman.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    {{-- INFORMASI --}}
    <section class="leader-info">
        <h3>Perpustakaan Digital Universitas Prabumulih</h3>
        <p>
            Dashboard ini menyajikan ringkasan data koleksi buku,
            anggota, peminjaman, pengembalian, dan denda sebagai
            bahan pemantauan serta evaluasi pengelolaan perpustakaan.
        </p>
    </section>

</div>
@endsection
