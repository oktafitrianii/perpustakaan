
@extends('layouts.app')

@section('content')
<div class="space-y-6">

    {{-- HEADER --}}
    <div class="flex flex-col justify-between gap-4 md:flex-row md:items-center">
        <div>
            <h1 class="text-2xl font-bold text-slate-800">
                Statistik Perpustakaan
            </h1>
            <p class="mt-1 text-sm text-slate-500">
                Analisis perkembangan dan aktivitas Perpustakaan Digital Universitas Prabumulih.
            </p>
        </div>

        <form action="{{ route('pimpinan.statistik.index') }}" method="GET">
            <select name="periode"
                onchange="this.form.submit()"
                class="rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm font-semibold text-slate-700 shadow-sm">
                <option value="6" {{ $periode == '6' ? 'selected' : '' }}>6 Bulan Terakhir</option>
                <option value="12" {{ $periode == '12' ? 'selected' : '' }}>12 Bulan Terakhir</option>
                <option value="tahun" {{ $periode == 'tahun' ? 'selected' : '' }}>Tahun Ini</option>
            </select>
        </form>
    </div>

    {{-- KARTU RINGKASAN --}}
    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 xl:grid-cols-5">
        @php
            $cards = [
                ['label' => 'Total Buku', 'value' => $totalBuku, 'icon' => '📚'],
                ['label' => 'Total Anggota', 'value' => $totalAnggota, 'icon' => '👥'],
                ['label' => 'Peminjaman', 'value' => $totalPeminjaman, 'icon' => '📖'],
                ['label' => 'Pengembalian', 'value' => $totalPengembalian, 'icon' => '↩️'],
                ['label' => 'Total Denda', 'value' => $totalDenda, 'icon' => '💰'],
            ];
        @endphp

        @foreach ($cards as $card)
            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-slate-500">{{ $card['label'] }}</p>
                        <h2 class="mt-2 text-3xl font-bold text-slate-800">
                            {{ number_format($card['value']) }}
                        </h2>
                    </div>
                    <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-slate-100 text-2xl">
                        {{ $card['icon'] }}
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    {{-- GRAFIK TREN --}}
    <div class="grid grid-cols-1 gap-6 xl:grid-cols-2">

        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <h2 class="text-lg font-bold text-slate-800">Tren Peminjaman Buku</h2>
            <p class="mb-5 text-sm text-slate-500">Perkembangan jumlah transaksi peminjaman.</p>
            <div class="relative h-72">
                <canvas id="grafikPeminjaman"></canvas>
            </div>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <h2 class="text-lg font-bold text-slate-800">Tren Pengembalian Buku</h2>
            <p class="mb-5 text-sm text-slate-500">Perkembangan jumlah buku yang dikembalikan.</p>
            <div class="relative h-72">
                <canvas id="grafikPengembalian"></canvas>
            </div>
        </div>

    </div>

    {{-- GRAFIK KOMPOSISI --}}
    <div class="grid grid-cols-1 gap-6 xl:grid-cols-2">

        {{-- KOMPOSISI STATUS PEMINJAMAN --}}
        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <h2 class="text-lg font-bold text-slate-800">
                Komposisi Status Peminjaman
            </h2>
            <p class="mb-5 text-sm text-slate-500">
                Perbandingan status seluruh transaksi peminjaman.
            </p>

            @php
                $totalStatus = $statusPeminjaman->sum('jumlah');

                $warnaStatus = [
                    '#19396c',
                    '#d8bd83',
                    '#3b82f6',
                    '#10b981',
                    '#f59e0b',
                    '#8b5cf6',
                    '#ef4444',
                ];

                $keliling = 471.24;
                $offset = 0;
            @endphp

            @if ($totalStatus > 0)
                <div class="flex flex-col items-center gap-4">

                    <svg viewBox="0 0 220 220"
                        width="120"
                        height="120"
                        style="width:120px !important; height:120px !important; min-width:120px !important; max-width:120px !important; min-height:120px !important; max-height:120px !important; display:block; flex-shrink:0;"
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

                        <circle cx="110" cy="110" r="48" fill="white"/>

                        <text x="110" y="103" text-anchor="middle"
                            font-size="13" fill="#64748b">Total</text>

                        <text x="110" y="128" text-anchor="middle"
                            font-size="25" font-weight="bold" fill="#19396c">
                            {{ $totalStatus }}
                        </text>
                    </svg>

                    <div class="w-full space-y-2">
                        @foreach ($statusPeminjaman as $index => $item)
                            @php
                                $warna = $warnaStatus[$index % count($warnaStatus)];
                                $persentase = ($item->jumlah / $totalStatus) * 100;
                            @endphp

                            <div class="flex items-center justify-between gap-3">
                                <div class="flex items-center gap-2">
                                    <span class="h-3 w-3 rounded-full"
                                        style="background-color: {{ $warna }};"></span>
                                    <span class="text-sm text-slate-600">
                                        {{ $item->status }}
                                    </span>
                                </div>

                                <span class="text-sm font-bold text-slate-800">
                                    {{ $item->jumlah }}
                                    ({{ number_format($persentase, 1) }}%)
                                </span>
                            </div>
                        @endforeach
                    </div>
                </div>
            @else
                <p class="py-10 text-center text-sm text-slate-500">
                    Belum ada data peminjaman.
                </p>
            @endif
        </div>

        {{-- KOMPOSISI DENDA --}}
        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <h2 class="text-lg font-bold text-slate-800">
                Komposisi Pembayaran Denda
            </h2>
            <p class="mb-4 text-sm text-slate-500">
                Perbandingan status pembayaran denda.
            </p>

            @forelse ($statusDenda as $item)
                <div class="flex items-center justify-between border-b border-slate-100 py-3 last:border-0">
                    <span class="text-sm text-slate-600">
                        {{ $item->status_pembayaran }}
                    </span>
                    <span class="rounded-lg bg-amber-50 px-3 py-1 text-sm font-bold text-amber-800">
                        {{ number_format($item->jumlah) }}
                    </span>
                </div>
            @empty
                <div class="flex h-48 items-center justify-center text-center text-sm text-slate-400">
                    Belum ada data denda.
                </div>
            @endforelse
        </div>

    </div>

    {{-- RINCIAN STATUS --}}
    <div class="grid grid-cols-1 gap-6 xl:grid-cols-2">

        {{-- RINCIAN STATUS PEMINJAMAN + DIAGRAM --}}
        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <h2 class="mb-5 text-lg font-bold text-slate-800">
                Rincian Status Peminjaman
            </h2>

            @if ($totalStatus > 0)
                <div class="grid grid-cols-1 items-center gap-5 md:grid-cols-2">

                    {{-- DIAGRAM LINGKARAN RINCIAN --}}
                    @php $offsetRincian = 0; @endphp

                    <div class="flex justify-center">
                        <svg viewBox="0 0 220 220"
                            width="120"
                            height="120"
                            style="width:120px !important; height:120px !important; min-width:120px !important; max-width:120px !important; min-height:120px !important; max-height:120px !important; display:block; flex-shrink:0;"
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
                                    stroke-dashoffset="{{ -$offsetRincian }}"
                                    transform="rotate(-90 110 110)"
                                />

                                @php $offsetRincian += $panjang; @endphp
                            @endforeach

                            <circle cx="110" cy="110" r="48" fill="white"/>

                            <text x="110" y="103" text-anchor="middle"
                                font-size="13" fill="#64748b">Total</text>

                            <text x="110" y="128" text-anchor="middle"
                                font-size="25" font-weight="bold" fill="#19396c">
                                {{ $totalStatus }}
                            </text>
                        </svg>
                    </div>

                    {{-- DAFTAR RINCIAN --}}
                    <div class="space-y-3">
                        @foreach ($statusPeminjaman as $index => $item)
                            @php
                                $warna = $warnaStatus[$index % count($warnaStatus)];
                                $persentase = ($item->jumlah / $totalStatus) * 100;
                            @endphp

                            <div class="rounded-xl bg-slate-50 p-3">
                                <div class="flex items-center gap-2">
                                    <span class="h-3 w-3 shrink-0 rounded-full"
                                        style="background-color: {{ $warna }};"></span>

                                    <span class="text-sm text-slate-600">
                                        {{ $item->status }}
                                    </span>
                                </div>

                                <div class="mt-2 flex items-center justify-between">
                                    <span class="text-xl font-bold text-slate-800">
                                        {{ number_format($item->jumlah) }}
                                    </span>
                                    <span class="text-xs font-semibold text-slate-500">
                                        {{ number_format($persentase, 1) }}%
                                    </span>
                                </div>
                            </div>
                        @endforeach
                    </div>

                </div>
            @else
                <p class="py-10 text-center text-sm text-slate-500">
                    Belum ada data peminjaman.
                </p>
            @endif
        </div>

        {{-- RINCIAN STATUS DENDA --}}
        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <h2 class="mb-5 text-lg font-bold text-slate-800">
                Rincian Status Pembayaran Denda
            </h2>

            @forelse ($statusDenda as $item)
                <div class="flex items-center justify-between border-b border-slate-100 py-3 last:border-0">
                    <span class="text-sm text-slate-600">
                        {{ $item->status_pembayaran }}
                    </span>
                    <span class="rounded-lg bg-amber-50 px-3 py-1 text-sm font-bold text-amber-800">
                        {{ number_format($item->jumlah) }}
                    </span>
                </div>
            @empty
                <p class="py-10 text-center text-sm text-slate-500">
                    Belum ada data denda.
                </p>
            @endforelse
        </div>

    </div>

    {{-- INFORMASI --}}
    <div class="rounded-2xl bg-gradient-to-r from-[#101d3a] to-[#19396c] p-6 text-white shadow-lg">
        <h2 class="text-lg font-bold">
            Analisis Perkembangan Perpustakaan
        </h2>
        <p class="mt-2 text-sm leading-relaxed text-blue-100">
            Statistik ini membantu Pimpinan memantau perkembangan koleksi,
            keanggotaan, aktivitas peminjaman dan pengembalian, serta pembayaran
            denda sebagai bahan evaluasi pengelolaan perpustakaan.
        </p>
    </div>

</div>

{{-- CHART.JS UNTUK GRAFIK TREN --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>

<script>
(function () {
    const labelBulan = @json($statistikPeminjaman->pluck('bulan')->values());
    const dataPeminjaman = @json($statistikPeminjaman->pluck('jumlah')->values());
    const dataPengembalian = @json($statistikPengembalian->pluck('jumlah')->values());

    if (typeof Chart === 'undefined') {
        return;
    }

    // GRAFIK GARIS PEMINJAMAN
    const canvasPinjam = document.getElementById('grafikPeminjaman');

    if (canvasPinjam) {
        new Chart(canvasPinjam, {
            type: 'line',
            data: {
                labels: labelBulan,
                datasets: [{
                    label: 'Jumlah Peminjaman',
                    data: dataPeminjaman,
                    borderColor: '#19396c',
                    backgroundColor: 'rgba(25, 57, 108, 0.12)',
                    fill: true,
                    tension: 0.4,
                    borderWidth: 3,
                    pointRadius: 4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: { precision: 0 }
                    }
                }
            }
        });
    }

    // GRAFIK BATANG PENGEMBALIAN
    const canvasKembali = document.getElementById('grafikPengembalian');

    if (canvasKembali) {
        new Chart(canvasKembali, {
            type: 'bar',
            data: {
                labels: labelBulan,
                datasets: [{
                    label: 'Jumlah Pengembalian',
                    data: dataPengembalian,
                    backgroundColor: '#19396c',
                    borderRadius: 7,
                    maxBarThickness: 42
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: { precision: 0 }
                    }
                }
            }
        });
    }
})();
</script>
@endsection
