
@extends('layouts.app')

@section('content')
<div class="page-container space-y-6">

    {{-- HEADER WEBSITE --}}
    <div class="rounded-2xl bg-gradient-to-r from-[#091a36] via-[#10264d] to-[#1d477d] p-6 text-white shadow-lg print:hidden">
        <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
            <div>
                <p class="mb-2 text-xs font-semibold uppercase tracking-[0.2em] text-[#e3bd68]">
                    Pusat Informasi Perpustakaan
                </p>
                <h1 class="text-2xl font-bold sm:text-3xl">
                    Laporan Data Peminjaman
                </h1>
                <p class="mt-2 text-sm text-blue-100">
                    Informasi seluruh transaksi peminjaman buku perpustakaan.
                </p>
            </div>
            <div class="flex h-14 w-14 items-center justify-center rounded-2xl border border-[#e3bd68]/40 bg-white/10 text-2xl text-[#f5dfa1]">
                ⇄
            </div>
        </div>

        <div class="mt-5 flex flex-wrap gap-2">
            <a href="{{ route('admin.laporan.index') }}"
               class="rounded-xl border border-white/25 bg-white/10 px-4 py-2.5 text-sm font-semibold text-white">
                ← Kembali
            </a>
            <button onclick="window.print()" type="button"
                class="rounded-xl bg-[#e3bd68] px-4 py-2.5 text-sm font-bold text-[#10264d]">
                Cetak Laporan
            </button>
        </div>
    </div>

    {{-- STATISTIK WEBSITE --}}
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-3 print:hidden">

        <div class="rounded-2xl bg-gradient-to-br from-[#091a36] to-[#1d477d] p-5 text-white shadow-md">
            <p class="text-sm text-blue-100">Total Transaksi</p>
            <p class="mt-3 text-3xl font-bold text-[#f5dfa1]">
                {{ number_format($peminjaman->total(), 0, ',', '.') }}
            </p>
            <p class="mt-1 text-xs text-blue-100">Seluruh data sesuai filter</p>
        </div>

        <div class="rounded-2xl bg-gradient-to-br from-[#10264d] to-[#2864ad] p-5 text-white shadow-md">
            <p class="text-sm text-blue-100">Menunggu Persetujuan</p>
            <p class="mt-3 text-3xl font-bold text-[#f5dfa1]">
                {{ number_format($peminjaman->getCollection()->where('status', 'Menunggu Persetujuan')->count(), 0, ',', '.') }}
            </p>
            <p class="mt-1 text-xs text-blue-100">Transaksi pada halaman ini</p>
        </div>

        <div class="rounded-2xl bg-gradient-to-br from-[#091a36] to-[#183d73] p-5 text-white shadow-md">
            <p class="text-sm text-blue-100">Sedang Dipinjam</p>
            <p class="mt-3 text-3xl font-bold text-[#f5dfa1]">
                {{ number_format($peminjaman->getCollection()->where('status', 'Sedang Dipinjam')->count(), 0, ',', '.') }}
            </p>
            <p class="mt-1 text-xs text-blue-100">Transaksi pada halaman ini</p>
        </div>

    </div>

    {{-- FILTER --}}
    <div class="overflow-hidden rounded-2xl border border-[#dce5f2] bg-white shadow-sm print:hidden">
        <div class="border-b border-[#dce5f2] bg-gradient-to-r from-[#edf3fc] to-white px-5 py-4">
            <h2 class="font-bold text-[#10264d]">Filter Data Peminjaman</h2>
            <p class="mt-1 text-xs text-slate-500">
                Cari transaksi berdasarkan nomor, anggota, NIM, atau judul buku.
            </p>
        </div>

        <form action="{{ route('admin.laporan.peminjaman') }}" method="GET"
              class="grid grid-cols-1 gap-4 p-5 md:grid-cols-3">

            <div>
                <label class="mb-2 block text-sm font-semibold text-[#10264d]">
                    Cari Transaksi
                </label>
                <input type="text" name="cari"
                       value="{{ request('cari') }}"
                       placeholder="Nomor, nama, NIM, atau judul buku..."
                       class="w-full rounded-xl border border-[#cbd8e9] bg-[#f8faff] px-4 py-3 text-sm text-slate-700">
            </div>

            <div>
                <label class="mb-2 block text-sm font-semibold text-[#10264d]">
                    Status Peminjaman
                </label>
                <select name="status"
                        class="w-full rounded-xl border border-[#cbd8e9] bg-[#f8faff] px-4 py-3 text-sm text-slate-700">
                    <option value="">Semua Status</option>
                    @foreach([
                        'Menunggu Persetujuan',
                        'Disetujui',
                        'Sedang Dipinjam',
                        'Ditolak',
                        'Dibatalkan',
                        'Selesai'
                    ] as $status)
                        <option value="{{ $status }}" @selected(request('status') === $status)>
                            {{ $status }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="flex items-end gap-2">
                <button type="submit"
                    class="flex-1 rounded-xl bg-gradient-to-r from-[#10264d] to-[#1d477d] px-5 py-3 text-sm font-bold text-white">
                    ⚲ Cari
                </button>
                <a href="{{ route('admin.laporan.peminjaman') }}"
                   class="rounded-xl border border-[#cbd8e9] bg-[#f2f6fd] px-5 py-3 text-sm font-semibold text-[#10264d]">
                    ↻ Reset
                </a>
            </div>
        </form>
    </div>

    {{-- PENERBITAN QR CODE --}}
    <div class="flex flex-wrap items-center justify-between gap-3 rounded-2xl border border-[#dce5f2] bg-white p-5 shadow-sm print:hidden">
        <div>
            <h2 class="font-bold text-[#10264d]">Verifikasi Laporan</h2>
            <p class="mt-1 text-xs text-slate-500">
                Terbitkan kode verifikasi sebelum mencetak laporan.
            </p>
        </div>

        <form method="POST" action="{{ route('admin.laporan.verifikasi.terbitkan') }}">
            @csrf
            <input type="hidden" name="jenis_laporan" value="Laporan Data Peminjaman">
            <input type="hidden" name="filter_data[cari]" value="{{ request('cari') }}">
            <input type="hidden" name="filter_data[status]" value="{{ request('status') }}">

            <button type="submit"
                class="rounded-xl bg-[#10264d] px-5 py-3 text-sm font-bold text-white hover:bg-[#1d477d]">
                Siapkan QR & Cetak Laporan
            </button>
        </form>
    </div>

    {{-- DOKUMEN LAPORAN --}}
    <div class="overflow-hidden rounded-2xl border border-[#dce5f2] bg-white shadow-sm print:overflow-visible print:rounded-none print:border-0 print:shadow-none">

        <div class="p-5 sm:p-6 print:p-0">

            {{-- KOP RESMI --}}
            <div class="mb-5 hidden border-b-2 border-black pb-3 text-center print:block">
                <h2 class="text-base font-bold tracking-wide">
                    UNIVERSITAS PRABUMULIH
                </h2>
                <h3 class="text-sm font-bold">
                    PERPUSTAKAAN DIGITAL
                </h3>
                <p class="text-xs">
                    SISTEM INFORMASI PERPUSTAKAAN
                </p>
                <p class="text-xs font-semibold tracking-[0.25em]">
                    PRABUMULIH
                </p>
            </div>

            {{-- JUDUL DAN PERIODE --}}
            <div class="mb-5 text-center print:mb-4">
                <h1 class="text-lg font-bold text-[#10264d] print:text-black">
                    LAPORAN DATA PEMINJAMAN
                </h1>
                <p class="mt-1 text-xs text-slate-500 print:text-black">
                    Perpustakaan Digital Universitas Prabumulih
                </p>
                <p class="mt-1 text-xs text-slate-500 print:text-black">
                    Status:
                    {{ request('status') ?: 'Semua Status' }}
                </p>
                <p class="mt-1 text-xs text-slate-500 print:text-black">
                    Tanggal Cetak: {{ now()->translatedFormat('d F Y, H:i') }}
                </p>
            </div>

            {{-- TABEL PEMINJAMAN --}}
            <div class="overflow-x-auto print:overflow-visible">
                <table class="w-full min-w-[1100px] table-fixed border-collapse text-left text-sm print:min-w-0 print:w-full print:text-[8px]">

                    <colgroup>
                        <col style="width: 4%">
                        <col style="width: 13%">
                        <col style="width: 15%">
                        <col style="width: 19%">
                        <col style="width: 11%">
                        <col style="width: 11%">
                        <col style="width: 12%">
                        <col style="width: 15%">
                    </colgroup>

                    <thead class="bg-[#10264d] text-white print:bg-white print:text-black">
                        <tr>
                            <th class="border border-[#cbd5e1] px-2 py-3 text-center">No.</th>
                            <th class="border border-[#cbd5e1] px-2 py-3">Nomor Peminjaman</th>
                            <th class="border border-[#cbd5e1] px-2 py-3">Anggota</th>
                            <th class="border border-[#cbd5e1] px-2 py-3">Daftar Buku</th>
                            <th class="border border-[#cbd5e1] px-2 py-3">Tgl. Pengajuan</th>
                            <th class="border border-[#cbd5e1] px-2 py-3">Tgl. Pinjam</th>
                            <th class="border border-[#cbd5e1] px-2 py-3">Batas Kembali</th>
                            <th class="border border-[#cbd5e1] px-2 py-3 text-center">Status</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($peminjamanCetak as $index => $item)
                            <tr>
                                <td class="border border-[#cbd5e1] px-2 py-2 text-center">
                                    {{ $index + 1 }}
                                </td>

                                <td class="border border-[#cbd5e1] px-2 py-2">
                                    {{ $item->nomor_peminjaman ?? '-' }}
                                </td>

                                <td class="border border-[#cbd5e1] px-2 py-2">
                                    <strong>{{ $item->anggota->nama_lengkap ?? '-' }}</strong>
                                    <br>
                                    NIM: {{ $item->anggota->nim ?? '-' }}
                                </td>

                                <td class="border border-[#cbd5e1] px-2 py-2">
                                    @forelse($item->detailPeminjaman as $detail)
                                        <p class="mb-1">
                                            {{ $detail->buku->judul ?? 'Buku tidak ditemukan' }}
                                        </p>
                                    @empty
                                        -
                                    @endforelse
                                </td>

                                <td class="border border-[#cbd5e1] px-2 py-2">
                                    {{ $item->created_at?->format('d-m-Y') ?? '-' }}
                                </td>

                                <td class="border border-[#cbd5e1] px-2 py-2">
                                    {{ $item->tanggal_pinjam ? \Carbon\Carbon::parse($item->tanggal_pinjam)->format('d-m-Y') : '-' }}
                                </td>

                                <td class="border border-[#cbd5e1] px-2 py-2">
                                    {{ $item->tanggal_jatuh_tempo ? \Carbon\Carbon::parse($item->tanggal_jatuh_tempo)->format('d-m-Y') : '-' }}
                                </td>

                                <td class="border border-[#cbd5e1] px-2 py-2 text-center">
                                    {{ $item->status ?? '-' }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="border border-[#cbd5e1] px-3 py-8 text-center">
                                    Tidak ada data peminjaman yang sesuai dengan filter.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- JUMLAH DATA --}}
            <div class="mt-3 border-t border-black pt-2 text-right">
                <p class="text-xs font-bold text-black">
                    Jumlah Transaksi Peminjaman:
                    {{ number_format($peminjamanCetak->count(), 0, ',', '.') }} transaksi
                </p>
            </div>

            {{-- TANDA VERIFIKASI --}}
            <div class="mt-8 flex justify-end break-inside-avoid">
                <div class="w-56 text-center text-xs text-black">
                    <p>Prabumulih, {{ now()->translatedFormat('d F Y') }}</p>
                    <p class="font-semibold">Admin Perpustakaan</p>

                    @if(session('laporan_verifikasi_token'))
                        @php
                            $urlVerifikasi = route(
                                'laporan.verifikasi',
                                session('laporan_verifikasi_token')
                            );
                        @endphp

                        <div class="my-2 flex justify-center">
                            {!! \SimpleSoftwareIO\QrCode\Facades\QrCode::format('svg')->size(105)->margin(1)->generate($urlVerifikasi) !!}
                        </div>

                        <p class="font-bold">{{ auth()->user()->name }}</p>
                        <p class="mt-1 text-[9px]">
                            Dokumen terdaftar dalam sistem verifikasi.
                        </p>
                    @else
                        <div class="my-3 border border-dashed border-black p-4">
                            QR Code belum diterbitkan.
                        </div>
                        <p class="font-bold">{{ auth()->user()->name }}</p>
                    @endif
                </div>
            </div>

        </div>
    </div>

    {{-- PAGINATION WEBSITE --}}
    <div class="rounded-xl border border-[#dce5f2] bg-[#f2f6fd] px-5 py-4 print:hidden">
        {{ $peminjaman->links() }}
    </div>

</div>

<style>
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
            font-size: 9px !important;
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
        }

        aside, nav, header, footer,
        button, form, .print\:hidden {
            display: none !important;
        }

        main, .app-main, .page-container {
            display: block !important;
            width: 100% !important;
            max-width: none !important;
            margin: 0 !important;
            padding: 0 !important;
        }

        .page-container {
            gap: 0 !important;
        }

        .print\:block {
            display: block !important;
        }

        .overflow-hidden, .overflow-x-auto {
            overflow: visible !important;
        }

        table {
            display: table !important;
            width: 100% !important;
            min-width: 0 !important;
            max-width: 100% !important;
            table-layout: fixed !important;
            border-collapse: collapse !important;
        }

        thead {
            display: table-header-group !important;
        }

        tbody {
            display: table-row-group !important;
        }

        tr {
            page-break-inside: avoid !important;
            break-inside: avoid !important;
        }

        th, td {
            border: 1px solid #000 !important;
            padding: 4px 3px !important;
            color: #000 !important;
            font-size: 7px !important;
            line-height: 1.3 !important;
            overflow-wrap: anywhere !important;
            word-break: break-word !important;
            vertical-align: middle !important;
        }

        th {
            background: #eee !important;
            color: #000 !important;
            font-weight: bold !important;
        }

        .rounded-2xl, .rounded-xl {
            border-radius: 0 !important;
        }

        .shadow-sm, .shadow-lg {
            box-shadow: none !important;
        }

        a {
            text-decoration: none !important;
            color: #000 !important;
        }

        svg {
            max-width: 105px !important;
            max-height: 105px !important;
        }

        .break-inside-avoid {
            break-inside: avoid !important;
            page-break-inside: avoid !important;
        }
    }
</style>
@endsection