
@extends('layouts.app')

@section('content')
@php
    $cards = [
        ['label' => 'Total Buku', 'value' => $totalBuku, 'icon' => '📚'],
        ['label' => 'Total Anggota', 'value' => $totalAnggota, 'icon' => '👥'],
        ['label' => 'Peminjaman', 'value' => $totalPeminjaman, 'icon' => '📖'],
        ['label' => 'Pengembalian', 'value' => $totalPengembalian, 'icon' => '↩️'],
        ['label' => 'Total Denda', 'value' => $totalDenda, 'icon' => '💰'],
    ];

    $warnaStatus = [
        '#19396c',
        '#d8bd83',
        '#3b82f6',
        '#10b981',
        '#f59e0b',
        '#8b5cf6',
        '#ef4444',
    ];

    $totalStatus = $statusPeminjaman->sum('jumlah');
    $keliling = 471.24;
    $offset = 0;
@endphp

<style>
    .statistik-page {
        display: flex;
        flex-direction: column;
        gap: 23px;
        color: #10264d;
    }

    .statistik-hero {
        position: relative;
        overflow: hidden;
        padding: 30px;
        min-height: 175px;
        border-radius: 20px;
        color: #fff;
        background:
            linear-gradient(100deg, rgba(7,24,53,.97), rgba(16,38,77,.78)),
            url('https://s3.ap-southeast-1.amazonaws.com/maukuliah/gallery/021041/Gedung%202%20UNPRA-thumbnail.jpg')
            center/cover;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 20px;
    }

    .statistik-hero h1 {
        margin: 0;
        color: #fff;
        font-size: clamp(23px, 3vw, 31px);
        font-weight: 800;
    }

    .statistik-hero p {
        margin: 8px 0 0;
        color: #dce7f6;
        font-size: 13px;
    }

    .statistik-hero-label {
        display: inline-block;
        margin-top: 15px;
        padding: 7px 13px;
        border: 1px solid rgba(227,189,104,.6);
        border-radius: 30px;
        color: #f5dfa1;
        font-size: 11px;
        font-weight: 700;
    }

    .statistik-filter {
        min-width: 190px;
    }

    .statistik-filter label {
        display: block;
        margin-bottom: 7px;
        color: #f5dfa1;
        font-size: 11px;
        font-weight: 700;
    }

    .statistik-filter select {
        width: 100%;
        padding: 11px 13px;
        border: 1px solid rgba(255,255,255,.3);
        border-radius: 10px;
        outline: none;
        color: #10264d;
        background: #fff;
        font-size: 12px;
        font-weight: 700;
    }

    .statistik-section-title {
        margin: 0 0 15px;
        color: #10264d;
        font-size: 18px;
        font-weight: 800;
    }

    .statistik-summary {
        display: grid;
        grid-template-columns: repeat(5, minmax(0, 1fr));
        gap: 13px;
    }

    .statistik-card {
        position: relative;
        overflow: hidden;
        min-width: 0;
        padding: 19px;
        border: 1px solid rgba(255,255,255,.08);
        border-radius: 16px;
        color: #fff;
        background: linear-gradient(140deg, #10264d, #214b7e);
        box-shadow: 0 6px 16px rgba(16,38,77,.12);
    }

    .statistik-card::after {
        content: "";
        position: absolute;
        right: -25px;
        bottom: -42px;
        width: 95px;
        height: 95px;
        border-radius: 50%;
        background: rgba(255,255,255,.07);
    }

    .statistik-card-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
    }

    .statistik-card-label {
        color: #dbe6f5;
        font-size: 12px;
        font-weight: 600;
    }

    .statistik-card-icon {
        font-size: 23px;
    }

    .statistik-card-value {
        margin-top: 15px;
        color: #fff;
        font-size: clamp(21px, 2vw, 28px);
        font-weight: 800;
        overflow-wrap: anywhere;
    }

    .statistik-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 20px;
    }

    .statistik-panel {
        min-width: 0;
        padding: 22px;
        border: 1px solid #e1e9f5;
        border-radius: 18px;
        background: #fff;
        box-shadow: 0 5px 18px rgba(16,38,77,.055);
    }

    .statistik-panel h2 {
        margin: 0;
        color: #10264d;
        font-size: 17px;
        font-weight: 800;
    }

    .statistik-panel-desc {
        margin: 5px 0 19px;
        color: #718096;
        font-size: 12px;
        line-height: 1.6;
    }

    .statistik-chart-box {
        position: relative;
        width: 100%;
        height: 290px;
        padding: 13px;
        border-radius: 14px;
        background: linear-gradient(145deg, #0b1d3b, #193e70);
    }

    .statistik-chart-box canvas {
        width: 100% !important;
        height: 100% !important;
    }

    .statistik-donut-layout {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 18px;
    }

    .statistik-donut {
        display: block;
        width: 150px !important;
        height: 150px !important;
        min-width: 150px;
        max-width: 150px;
        flex-shrink: 0;
    }

    .statistik-legend {
        width: 100%;
        display: flex;
        flex-direction: column;
        gap: 11px;
    }

    .statistik-legend-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
    }

    .statistik-legend-name {
        display: flex;
        align-items: center;
        gap: 9px;
        min-width: 0;
        color: #52627a;
        font-size: 12px;
    }

    .statistik-legend-dot {
        width: 11px;
        height: 11px;
        flex-shrink: 0;
        border-radius: 50%;
    }

    .statistik-legend-value {
        color: #10264d;
        font-size: 12px;
        font-weight: 800;
        white-space: nowrap;
    }

    .statistik-status-list {
        display: flex;
        flex-direction: column;
    }

    .statistik-status-item {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding: 14px 0;
        border-bottom: 1px solid #e8edf5;
    }

    .statistik-status-item:last-child {
        border-bottom: 0;
    }

    .statistik-status-name {
        color: #52627a;
        font-size: 12px;
    }

    .statistik-status-count {
        padding: 6px 11px;
        border: 1px solid #e5d5ad;
        border-radius: 9px;
        color: #10264d;
        background: #f8f2e5;
        font-size: 12px;
        font-weight: 800;
    }

    .statistik-detail-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 12px;
    }

    .statistik-detail-card {
        padding: 13px;
        border: 1px solid #e4eaf3;
        border-radius: 12px;
        background: #f4f7fc;
    }

    .statistik-detail-name {
        display: flex;
        align-items: center;
        gap: 8px;
        color: #52627a;
        font-size: 11px;
    }

    .statistik-detail-value {
        margin-top: 9px;
        color: #10264d;
        font-size: 21px;
        font-weight: 800;
    }

    .statistik-detail-percent {
        margin-top: 3px;
        color: #7b8ba2;
        font-size: 10px;
    }

    .statistik-empty {
        padding: 35px 15px;
        color: #8290a4;
        text-align: center;
        font-size: 12px;
    }

    .statistik-info {
        padding: 22px 24px;
        border-left: 5px solid #e3bd68;
        border-radius: 16px;
        color: #fff;
        background: linear-gradient(120deg, #0b1d3b, #193e70);
    }

    .statistik-info h2 {
        margin: 0;
        color: #f5dfa1;
        font-size: 16px;
        font-weight: 800;
    }

    .statistik-info p {
        margin: 8px 0 0;
        color: #e0e9f5;
        font-size: 12px;
        line-height: 1.8;
    }

    @media (max-width: 1150px) {
        .statistik-summary {
            grid-template-columns: repeat(3, minmax(0, 1fr));
        }
    }

    @media (max-width: 850px) {
        .statistik-grid {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 600px) {
        .statistik-page {
            gap: 16px;
        }

        .statistik-hero {
            flex-direction: column;
            align-items: stretch;
            padding: 22px;
            border-radius: 16px;
        }

        .statistik-filter {
            width: 100%;
        }

        .statistik-summary {
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 10px;
        }

        .statistik-card {
            padding: 14px;
        }

        .statistik-card-value {
            font-size: 21px;
        }

        .statistik-panel {
            padding: 16px;
        }

        .statistik-chart-box {
            height: 255px;
            padding: 9px;
        }

        .statistik-detail-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }
</style>

<div class="statistik-page">

    {{-- HEADER DAN FILTER PERIODE --}}
    <section class="statistik-hero">
        <div>
            <h1>Statistik Perpustakaan</h1>
            <p>
                Analisis perkembangan dan aktivitas
                Perpustakaan Digital Universitas Prabumulih.
            </p>
            <span class="statistik-hero-label">
                PANEL ANALISIS PIMPINAN
            </span>
        </div>

        <form action="{{ route('pimpinan.statistik.index') }}"
              method="GET"
              class="statistik-filter">

            <label for="periode">Pilih Periode Statistik</label>

            <select name="periode"
                    id="periode"
                    onchange="this.form.submit()">
                <option value="6" {{ $periode == '6' ? 'selected' : '' }}>
                    6 Bulan Terakhir
                </option>
                <option value="12" {{ $periode == '12' ? 'selected' : '' }}>
                    12 Bulan Terakhir
                </option>
                <option value="tahun" {{ $periode == 'tahun' ? 'selected' : '' }}>
                    Tahun Ini
                </option>
            </select>
        </form>
    </section>

    {{-- KARTU RINGKASAN --}}
    <section>
        <h2 class="statistik-section-title">Ringkasan Statistik</h2>

        <div class="statistik-summary">
            @foreach ($cards as $card)
                <div class="statistik-card">
                    <div class="statistik-card-top">
                        <span class="statistik-card-label">
                            {{ $card['label'] }}
                        </span>
                        <span class="statistik-card-icon">
                            {{ $card['icon'] }}
                        </span>
                    </div>

                    <div class="statistik-card-value">
                        {{ number_format($card['value']) }}
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    {{-- GRAFIK TREN --}}
    <section>
        <h2 class="statistik-section-title">Grafik Perkembangan</h2>

        <div class="statistik-grid">

            {{-- GRAFIK PEMINJAMAN --}}
            <div class="statistik-panel">
                <h2>Tren Peminjaman Buku</h2>
                <p class="statistik-panel-desc">
                    Perkembangan jumlah transaksi peminjaman berdasarkan periode.
                </p>

                <div class="statistik-chart-box">
                    <canvas id="grafikPeminjaman"></canvas>
                </div>
            </div>

            {{-- GRAFIK PENGEMBALIAN --}}
            <div class="statistik-panel">
                <h2>Tren Pengembalian Buku</h2>
                <p class="statistik-panel-desc">
                    Perkembangan jumlah buku yang dikembalikan berdasarkan periode.
                </p>

                <div class="statistik-chart-box">
                    <canvas id="grafikPengembalian"></canvas>
                </div>
            </div>

        </div>
    </section>

    {{-- KOMPOSISI STATUS --}}
    <section>
        <h2 class="statistik-section-title">Komposisi Data</h2>

        <div class="statistik-grid">

            {{-- KOMPOSISI STATUS PEMINJAMAN --}}
            <div class="statistik-panel">
                <h2>Komposisi Status Peminjaman</h2>
                <p class="statistik-panel-desc">
                    Perbandingan status seluruh transaksi peminjaman.
                </p>

                @if ($totalStatus > 0)
                    <div class="statistik-donut-layout">

                        <svg viewBox="0 0 220 220"
                             class="statistik-donut"
                             xmlns="http://www.w3.org/2000/svg">

                            @foreach ($statusPeminjaman as $index => $item)
                                @php
                                    $panjang = ($item->jumlah / $totalStatus) * $keliling;
                                    $warna = $warnaStatus[$index % count($warnaStatus)];
                                @endphp

                                <circle
                                    cx="110"
                                    cy="110"
                                    r="75"
                                    fill="none"
                                    stroke="{{ $warna }}"
                                    stroke-width="24"
                                    stroke-dasharray="{{ $panjang }} {{ $keliling - $panjang }}"
                                    stroke-dashoffset="{{ -$offset }}"
                                    transform="rotate(-90 110 110)"
                                />

                                @php $offset += $panjang; @endphp
                            @endforeach

                            <circle cx="110" cy="110" r="48" fill="#ffffff"/>

                            <text x="110" y="103"
                                  text-anchor="middle"
                                  font-size="13"
                                  fill="#64748b">
                                Total
                            </text>

                            <text x="110" y="128"
                                  text-anchor="middle"
                                  font-size="25"
                                  font-weight="bold"
                                  fill="#19396c">
                                {{ $totalStatus }}
                            </text>
                        </svg>

                        <div class="statistik-legend">
                            @foreach ($statusPeminjaman as $index => $item)
                                @php
                                    $warna = $warnaStatus[$index % count($warnaStatus)];
                                    $persentase = ($item->jumlah / $totalStatus) * 100;
                                @endphp

                                <div class="statistik-legend-row">
                                    <div class="statistik-legend-name">
                                        <span class="statistik-legend-dot"
                                              style="background-color: {{ $warna }};"></span>
                                        <span>{{ $item->status }}</span>
                                    </div>

                                    <span class="statistik-legend-value">
                                        {{ number_format($item->jumlah) }}
                                        ({{ number_format($persentase, 1) }}%)
                                    </span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @else
                    <div class="statistik-empty">
                        Belum ada data peminjaman.
                    </div>
                @endif
            </div>

            {{-- KOMPOSISI PEMBAYARAN DENDA --}}
            <div class="statistik-panel">
                <h2>Komposisi Pembayaran Denda</h2>
                <p class="statistik-panel-desc">
                    Perbandingan status pembayaran denda anggota.
                </p>

                <div class="statistik-status-list">
                    @forelse ($statusDenda as $item)
                        <div class="statistik-status-item">
                            <span class="statistik-status-name">
                                {{ $item->status_pembayaran }}
                            </span>

                            <span class="statistik-status-count">
                                {{ number_format($item->jumlah) }}
                            </span>
                        </div>
                    @empty
                        <div class="statistik-empty">
                            Belum ada data denda.
                        </div>
                    @endforelse
                </div>
            </div>

        </div>
    </section>

    {{-- RINCIAN STATUS --}}
    <section>
        <h2 class="statistik-section-title">Rincian Status</h2>

        <div class="statistik-grid">

            {{-- RINCIAN STATUS PEMINJAMAN --}}
            <div class="statistik-panel">
                <h2>Rincian Status Peminjaman</h2>
                <p class="statistik-panel-desc">
                    Jumlah dan persentase setiap status transaksi peminjaman.
                </p>

                @if ($totalStatus > 0)
                    <div class="statistik-detail-grid">
                        @foreach ($statusPeminjaman as $index => $item)
                            @php
                                $warna = $warnaStatus[$index % count($warnaStatus)];
                                $persentase = ($item->jumlah / $totalStatus) * 100;
                            @endphp

                            <div class="statistik-detail-card">
                                <div class="statistik-detail-name">
                                    <span class="statistik-legend-dot"
                                          style="background-color: {{ $warna }};"></span>
                                    <span>{{ $item->status }}</span>
                                </div>

                                <div class="statistik-detail-value">
                                    {{ number_format($item->jumlah) }}
                                </div>

                                <div class="statistik-detail-percent">
                                    {{ number_format($persentase, 1) }}% dari seluruh transaksi
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="statistik-empty">
                        Belum ada data peminjaman.
                    </div>
                @endif
            </div>

            {{-- RINCIAN STATUS DENDA --}}
            <div class="statistik-panel">
                <h2>Rincian Status Pembayaran Denda</h2>
                <p class="statistik-panel-desc">
                    Jumlah denda berdasarkan status pembayarannya.
                </p>

                <div class="statistik-status-list">
                    @forelse ($statusDenda as $item)
                        <div class="statistik-status-item">
                            <span class="statistik-status-name">
                                {{ $item->status_pembayaran }}
                            </span>

                            <span class="statistik-status-count">
                                {{ number_format($item->jumlah) }}
                            </span>
                        </div>
                    @empty
                        <div class="statistik-empty">
                            Belum ada data denda.
                        </div>
                    @endforelse
                </div>
            </div>

        </div>
    </section>

    {{-- INFORMASI --}}
    <section class="statistik-info">
        <h2>Analisis Perkembangan Perpustakaan</h2>
        <p>
            Statistik ini membantu Pimpinan memantau perkembangan koleksi,
            keanggotaan, aktivitas peminjaman dan pengembalian, serta pembayaran
            denda sebagai bahan evaluasi pengelolaan Perpustakaan Digital
            Universitas Prabumulih.
        </p>
    </section>

</div>

{{-- CHART.JS --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>

<script>
(function () {
    const labelBulan = @json($statistikPeminjaman->pluck('bulan')->values());
    const dataPeminjaman = @json($statistikPeminjaman->pluck('jumlah')->values());
    const dataPengembalian = @json($statistikPengembalian->pluck('jumlah')->values());

    if (typeof Chart === 'undefined') {
        return;
    }

    function buatGrafikBatang(canvasId, labelDataset, data) {
        const canvas = document.getElementById(canvasId);

        if (!canvas) {
            return;
        }

        const context = canvas.getContext('2d');

        const gradasiNavy = context.createLinearGradient(0, 0, 0, 280);
        gradasiNavy.addColorStop(0, '#8fc2fa');
        gradasiNavy.addColorStop(0.45, '#4387d4');
        gradasiNavy.addColorStop(1, '#19396c');

        new Chart(canvas, {
            type: 'bar',

            data: {
                labels: labelBulan,
                datasets: [{
                    label: labelDataset,
                    data: data,
                    backgroundColor: gradasiNavy,
                    borderColor: '#91c5ff',
                    borderWidth: 1,
                    borderRadius: 7,
                    borderSkipped: false,
                    maxBarThickness: 42,
                    categoryPercentage: 0.72,
                    barPercentage: 0.82
                }]
            },

            options: {
                responsive: true,
                maintainAspectRatio: false,

                plugins: {
                    legend: {
                        labels: {
                            color: '#ffffff',
                            font: {
                                family: 'DM Sans',
                                size: 11
                            }
                        }
                    },

                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                return ' ' + labelDataset + ': ' + context.parsed.y;
                            }
                        }
                    }
                },

                scales: {
                    x: {
                        grid: {
                            color: 'rgba(255,255,255,0.10)'
                        },
                        ticks: {
                            color: '#e1eaf7',
                            font: {
                                size: 10
                            }
                        },
                        border: {
                            color: 'rgba(255,255,255,0.3)'
                        }
                    },

                    y: {
                        beginAtZero: true,
                        ticks: {
                            precision: 0,
                            color: '#e1eaf7',
                            font: {
                                size: 10
                            }
                        },
                        grid: {
                            color: 'rgba(255,255,255,0.13)'
                        },
                        border: {
                            display: false
                        }
                    }
                }
            }
        });
    }

    // Kedua grafik menggunakan diagram batang vertikal.
    buatGrafikBatang(
        'grafikPeminjaman',
        'Jumlah Peminjaman',
        dataPeminjaman
    );

    buatGrafikBatang(
        'grafikPengembalian',
        'Jumlah Pengembalian',
        dataPengembalian
    );
})();
</script>
@endsection
