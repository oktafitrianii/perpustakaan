
@extends('layouts.app')

@section('content')
<div class="page-container space-y-6">

    {{-- Header --}}
    <div class="rounded-2xl bg-gradient-to-r from-[#091a36] via-[#10264d] to-[#1d477d] p-6 text-white shadow-lg print:rounded-none print:shadow-none sm:p-7">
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

            <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl border border-[#e3bd68]/40 bg-white/10 text-2xl text-[#f5dfa1] print:hidden">
                ⇄
            </div>
        </div>

        <div class="mt-5 flex flex-wrap gap-2 print:hidden">
            <a href="{{ route('admin.laporan.index') }}"
               class="inline-flex items-center gap-2 rounded-xl border border-white/25 bg-white/10 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-white/20">
                ← Kembali
            </a>

            <button onclick="window.print()" type="button"
                class="inline-flex items-center gap-2 rounded-xl bg-[#e3bd68] px-4 py-2.5 text-sm font-bold text-[#10264d] transition hover:bg-[#f5dfa1]">
                ▣ Cetak Laporan
            </button>
        </div>
    </div>

    {{-- Statistik --}}
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-3 print:hidden">

        <div class="rounded-2xl bg-gradient-to-br from-[#091a36] to-[#1d477d] p-5 text-white shadow-md">
            <p class="text-sm font-medium text-blue-100">Total Transaksi</p>
            <p class="mt-3 text-3xl font-bold text-[#f5dfa1]">
                {{ number_format($peminjaman->total(), 0, ',', '.') }}
            </p>
            <p class="mt-1 text-xs text-blue-100">Seluruh data transaksi</p>
        </div>

        <div class="rounded-2xl bg-gradient-to-br from-[#10264d] to-[#2864ad] p-5 text-white shadow-md">
            <p class="text-sm font-medium text-blue-100">Menunggu Persetujuan</p>
            <p class="mt-3 text-3xl font-bold text-[#f5dfa1]">
                {{ number_format($peminjaman->getCollection()->where('status', 'Menunggu Persetujuan')->count(), 0, ',', '.') }}
            </p>
            <p class="mt-1 text-xs text-blue-100">Transaksi pada halaman ini</p>
        </div>

        <div class="rounded-2xl bg-gradient-to-br from-[#091a36] to-[#183d73] p-5 text-white shadow-md">
            <p class="text-sm font-medium text-blue-100">Sedang Dipinjam</p>
            <p class="mt-3 text-3xl font-bold text-[#f5dfa1]">
                {{ number_format($peminjaman->getCollection()->where('status', 'Sedang Dipinjam')->count(), 0, ',', '.') }}
            </p>
            <p class="mt-1 text-xs text-blue-100">Transaksi pada halaman ini</p>
        </div>

    </div>

    {{-- Pencarian dan Filter --}}
    <div class="overflow-hidden rounded-2xl border border-[#dce5f2] bg-white shadow-sm print:hidden">
        <div class="border-b border-[#dce5f2] bg-gradient-to-r from-[#edf3fc] to-white px-5 py-4">
            <div class="flex items-center gap-3">
                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-[#10264d] text-lg text-[#f5dfa1]">
                    ⚲
                </span>
                <div>
                    <h2 class="font-bold text-[#10264d]">Filter Data Peminjaman</h2>
                    <p class="mt-1 text-xs text-slate-500">
                        Cari transaksi berdasarkan nomor, anggota, NIM, atau judul buku.
                    </p>
                </div>
            </div>
        </div>

        <form action="{{ route('admin.laporan.peminjaman') }}" method="GET"
            class="grid grid-cols-1 gap-4 p-5 md:grid-cols-3">

            <div>
                <label class="mb-2 block text-sm font-semibold text-[#10264d]">
                    Cari Transaksi
                </label>
                <input type="text"
                    name="cari"
                    value="{{ request('cari') }}"
                    placeholder="Nomor, nama, NIM, atau judul buku..."
                    class="w-full rounded-xl border border-[#cbd8e9] bg-[#f8faff] px-4 py-3 text-sm text-slate-700 outline-none transition placeholder:text-slate-400 focus:border-[#2864ad] focus:ring-2 focus:ring-[#2864ad]/15">
            </div>

            <div>
                <label class="mb-2 block text-sm font-semibold text-[#10264d]">
                    Status Peminjaman
                </label>
                <select name="status"
                    class="w-full rounded-xl border border-[#cbd8e9] bg-[#f8faff] px-4 py-3 text-sm text-slate-700 outline-none focus:border-[#2864ad] focus:ring-2 focus:ring-[#2864ad]/15">
                    <option value="">Semua Status</option>
                    <option value="Menunggu Persetujuan" @selected(request('status') == 'Menunggu Persetujuan')>
                        Menunggu Persetujuan
                    </option>
                    <option value="Disetujui" @selected(request('status') == 'Disetujui')>
                        Disetujui
                    </option>
                    <option value="Sedang Dipinjam" @selected(request('status') == 'Sedang Dipinjam')>
                        Sedang Dipinjam
                    </option>
                    <option value="Ditolak" @selected(request('status') == 'Ditolak')>
                        Ditolak
                    </option>
                    <option value="Dibatalkan" @selected(request('status') == 'Dibatalkan')>
                        Dibatalkan
                    </option>
                    <option value="Selesai" @selected(request('status') == 'Selesai')>
                        Selesai
                    </option>
                </select>
            </div>

            <div class="flex items-end gap-2">
                <button type="submit"
                    class="inline-flex flex-1 items-center justify-center gap-2 rounded-xl bg-gradient-to-r from-[#10264d] to-[#1d477d] px-5 py-3 text-sm font-bold text-white shadow-sm transition hover:from-[#183d73] hover:to-[#2864ad]">
                    ⚲ Cari
                </button>

                <a href="{{ route('admin.laporan.peminjaman') }}"
                    class="inline-flex items-center justify-center gap-2 rounded-xl border border-[#cbd8e9] bg-[#f2f6fd] px-5 py-3 text-sm font-semibold text-[#10264d] transition hover:bg-[#e5edf9]">
                    ↻ Reset
                </a>
            </div>
        </form>
    </div>

    {{-- Tabel Laporan --}}
    <div class="overflow-hidden rounded-2xl border border-[#dce5f2] bg-white shadow-sm print:overflow-visible print:rounded-none print:shadow-none">

        {{-- Informasi Tabel --}}
        <div class="flex flex-col justify-between gap-3 border-b border-[#dce5f2] bg-gradient-to-r from-[#edf3fc] to-white px-5 py-5 sm:flex-row sm:items-center sm:px-6 print:flex-row print:px-2 print:py-3">
            <div>
                <div class="flex items-center gap-3">
                    <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-[#10264d] text-lg text-[#f5dfa1] print:hidden">
                        ⇄
                    </span>
                    <div>
                        <h2 class="font-bold text-[#10264d]">
                            Daftar Transaksi Peminjaman
                        </h2>
                        <p class="mt-1 text-xs text-slate-500">
                            Jumlah data sesuai filter:
                            <span class="font-bold text-[#10264d]">
                                {{ number_format($peminjaman->total(), 0, ',', '.') }} transaksi
                            </span>
                        </p>
                    </div>
                </div>
            </div>

            <div class="rounded-xl border border-[#e3bd68]/40 bg-[#fff9e9] px-4 py-2 print:border-0 print:bg-white print:px-0">
                <p class="text-xs text-[#80601e]">
                    Dicetak:
                    <span class="font-bold">
                        {{ now()->format('d/m/Y H:i') }}
                    </span>
                </p>
            </div>
        </div>

        {{-- Tabel --}}
        <div class="overflow-x-auto print:overflow-visible">
            <table class="w-full min-w-[1100px] text-left text-sm print:table-fixed print:min-w-0 print:w-full">

                <colgroup>
                    <col style="width: 4%">
                    <col style="width: 12%">
                    <col style="width: 13%">
                    <col style="width: 16%">
                    <col style="width: 11%">
                    <col style="width: 11%">
                    <col style="width: 12%">
                    <col style="width: 11%">
                </colgroup>

                <thead class="bg-[#10264d] text-white">
                    <tr>
                        <th class="px-4 py-4 text-center font-semibold">No.</th>
                        <th class="px-4 py-4 font-semibold">Nomor Peminjaman</th>
                        <th class="px-4 py-4 font-semibold">Anggota</th>
                        <th class="px-4 py-4 font-semibold">Daftar Buku</th>
                        <th class="px-4 py-4 font-semibold">Tgl. Pengajuan</th>
                        <th class="px-4 py-4 font-semibold">Tgl. Pinjam</th>
                        <th class="px-4 py-4 font-semibold">Batas Kembali</th>
                        <th class="px-4 py-4 text-center font-semibold">Status</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-[#e5ebf4]">
                    @forelse($peminjaman as $index => $item)
                        <tr class="transition hover:bg-[#edf3fc]">

                            <td class="px-4 py-3 text-center">
                                <span class="inline-flex h-8 w-8 items-center justify-center rounded-lg bg-[#eaf2ff] font-semibold text-[#10264d] print:h-auto print:w-auto print:bg-white">
                                    {{ $peminjaman->firstItem() + $index }}
                                </span>
                            </td>

                            <td class="px-4 py-3 font-semibold text-[#1d477d]">
                                {{ $item->nomor_peminjaman }}
                            </td>

                            <td class="px-4 py-3">
                                <p class="font-bold text-[#10264d]">
                                    {{ $item->anggota->nama_lengkap ?? '-' }}
                                </p>
                                <p class="text-xs text-slate-500">
                                    NIM: {{ $item->anggota->nim ?? '-' }}
                                </p>
                            </td>

                            <td class="px-4 py-3 text-slate-600">
                                @forelse($item->detailPeminjaman as $detail)
                                    <p class="mb-1">
                                        {{ $detail->buku->judul ?? 'Buku tidak ditemukan' }}
                                    </p>
                                @empty
                                    -
                                @endforelse
                            </td>

                            <td class="px-4 py-3 text-slate-600">
                                {{ $item->created_at?->format('d-m-Y') ?? '-' }}
                            </td>

                            <td class="px-4 py-3 text-slate-600">
                                {{ $item->tanggal_pinjam ? \Carbon\Carbon::parse($item->tanggal_pinjam)->format('d-m-Y') : '-' }}
                            </td>

                            <td class="px-4 py-3 text-slate-600">
                                {{ $item->tanggal_jatuh_tempo ? \Carbon\Carbon::parse($item->tanggal_jatuh_tempo)->format('d-m-Y') : '-' }}
                            </td>

                            <td class="px-4 py-3 text-center">
                                @php
                                    $warnaStatus = match($item->status) {
                                        'Menunggu Persetujuan' => 'bg-amber-100 text-amber-700',
                                        'Disetujui' => 'bg-blue-100 text-blue-700',
                                        'Sedang Dipinjam' => 'bg-indigo-100 text-indigo-700',
                                        'Selesai' => 'bg-emerald-100 text-emerald-700',
                                        'Ditolak' => 'bg-rose-100 text-rose-700',
                                        'Dibatalkan' => 'bg-slate-100 text-slate-600',
                                        default => 'bg-slate-100 text-slate-600',
                                    };
                                @endphp

                                <span class="inline-flex whitespace-nowrap rounded-full px-3 py-1 text-xs font-semibold {{ $warnaStatus }}">
                                    {{ $item->status }}
                                </span>
                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-5 py-14 text-center">
                                <p class="font-bold text-[#10264d]">
                                    Data Peminjaman Tidak Ditemukan
                                </p>
                                <p class="mt-1 text-sm text-slate-500">
                                    Belum ada transaksi yang sesuai dengan filter pencarian.
                                </p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        @if($peminjaman->hasPages())
            <div class="border-t border-[#dce5f2] bg-[#f2f6fd] px-5 py-4 print:hidden">
                {{ $peminjaman->links() }}
            </div>
        @endif

        {{-- Footer --}}
        <div class="border-t border-[#dce5f2] bg-[#f2f6fd] px-5 py-3 print:px-2 print:py-2">
            <p class="text-xs text-slate-500">
                <span class="font-semibold text-[#10264d]">Informasi:</span>
                Laporan menampilkan transaksi peminjaman berdasarkan filter yang diterapkan.
            </p>
        </div>
    </div>

</div>

{{-- Pengaturan Cetak A4 Portrait --}}
<style>
    @media print {

        @page {
            size: A4 portrait;
            margin: 8mm;
        }

        html,
        body {
            width: 100% !important;
            margin: 0 !important;
            padding: 0 !important;
            background: #ffffff !important;
            color: #111827 !important;
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
        }

        body {
            font-size: 9px !important;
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
            display: block !important;
            width: 100% !important;
            max-width: none !important;
            margin: 0 !important;
            padding: 0 !important;
        }

        .overflow-hidden,
        .overflow-x-auto {
            overflow: visible !important;
        }

        table {
            display: table !important;
            width: 100% !important;
            min-width: 0 !important;
            max-width: 100% !important;
            table-layout: fixed !important;
            border-collapse: collapse !important;
            font-size: 7px !important;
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

        th,
        td {
            padding: 4px 3px !important;
            border: 1px solid #cbd5e1 !important;
            font-size: 7px !important;
            line-height: 1.3 !important;
            overflow-wrap: anywhere !important;
            word-break: break-word !important;
            vertical-align: middle !important;
        }

        th {
            background: #10264d !important;
            color: #ffffff !important;
        }

        .rounded-2xl {
            border-radius: 0 !important;
        }

        .shadow-sm,
        .shadow-lg {
            box-shadow: none !important;
        }

        .bg-gradient-to-r {
            background: #10264d !important;
            color: #ffffff !important;
        }

        .text-blue-100 {
            color: #ffffff !important;
        }

        .text-\[\#e3bd68\] {
            color: #f5dfa1 !important;
        }

        .bg-\[\#10264d\] {
            background-color: #10264d !important;
        }

        .text-white {
            color: #ffffff !important;
        }
    }
</style>
@endsection
