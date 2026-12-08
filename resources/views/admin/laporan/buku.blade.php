
@extends('layouts.app')

@section('content')
<div class="page-container space-y-6">

    {{-- Header --}}
    <div class="rounded-2xl bg-gradient-to-r from-[#091a36] via-[#10264d] to-[#1d477d] p-6 text-white shadow-lg sm:p-7 print:rounded-none print:shadow-none">
        <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
            <div>
                <p class="mb-2 text-xs font-semibold uppercase tracking-[0.2em] text-[#e3bd68]">
                    Pusat Informasi Perpustakaan
                </p>
                <h1 class="text-2xl font-bold sm:text-3xl">
                    Laporan Data Buku
                </h1>
                <p class="mt-2 text-sm text-blue-100">
                    Daftar koleksi buku Perpustakaan Digital Universitas Prabumulih.
                </p>
            </div>

            <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl border border-[#e3bd68]/40 bg-white/10 text-2xl text-[#f5dfa1] print:hidden">
                ▤
            </div>
        </div>

        <div class="mt-5 flex flex-wrap gap-2 print:hidden">
            <a href="{{ route('admin.laporan.index') }}"
               class="inline-flex items-center gap-2 rounded-xl border border-white/25 bg-white/10 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-white/20">
                <span>←</span>
                Kembali
            </a>

            <button onclick="window.print()" type="button"
                class="inline-flex items-center gap-2 rounded-xl bg-[#e3bd68] px-4 py-2.5 text-sm font-bold text-[#10264d] transition hover:bg-[#f5dfa1]">
                <span>▣</span>
                Cetak Laporan
            </button>
        </div>
    </div>

    {{-- Filter --}}
    <div class="overflow-hidden rounded-2xl border border-[#dce5f2] bg-white shadow-sm print:hidden">
        <div class="border-b border-[#dce5f2] bg-gradient-to-r from-[#edf3fc] to-white px-5 py-4">
            <div class="flex items-center gap-3">
                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-[#10264d] text-lg text-[#f5dfa1]">
                    ⚲
                </span>
                <div>
                    <h2 class="font-bold text-[#10264d]">Filter Data Buku</h2>
                    <p class="mt-1 text-xs text-slate-500">
                        Cari dan sesuaikan data buku berdasarkan kategori atau status.
                    </p>
                </div>
            </div>
        </div>

        <form method="GET" action="{{ route('admin.laporan.buku') }}"
            class="grid grid-cols-1 gap-4 p-5 md:grid-cols-4">

            <div class="md:col-span-2">
                <label class="mb-2 block text-sm font-semibold text-[#10264d]">
                    Cari Buku
                </label>
                <input type="text" name="cari"
                    value="{{ request('cari') }}"
                    placeholder="Kode, judul, penulis, penerbit..."
                    class="w-full rounded-xl border border-[#cbd8e9] bg-[#f8faff] px-4 py-3 text-sm text-slate-700 outline-none transition placeholder:text-slate-400 focus:border-[#2864ad] focus:ring-2 focus:ring-[#2864ad]/15">
            </div>

            <div>
                <label class="mb-2 block text-sm font-semibold text-[#10264d]">
                    Kategori
                </label>
                <select name="kategori_id"
                    class="w-full rounded-xl border border-[#cbd8e9] bg-[#f8faff] px-4 py-3 text-sm text-slate-700 outline-none focus:border-[#2864ad] focus:ring-2 focus:ring-[#2864ad]/15">
                    <option value="">Semua Kategori</option>
                    @foreach($kategori as $item)
                        <option value="{{ $item->id }}"
                            @selected(request('kategori_id') == $item->id)>
                            {{ $item->nama_kategori }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="mb-2 block text-sm font-semibold text-[#10264d]">
                    Status
                </label>
                <select name="status"
                    class="w-full rounded-xl border border-[#cbd8e9] bg-[#f8faff] px-4 py-3 text-sm text-slate-700 outline-none focus:border-[#2864ad] focus:ring-2 focus:ring-[#2864ad]/15">
                    <option value="">Semua Status</option>
                    <option value="Aktif" @selected(request('status') === 'Aktif')>
                        Aktif
                    </option>
                    <option value="Tidak Aktif" @selected(request('status') === 'Tidak Aktif')>
                        Tidak Aktif
                    </option>
                </select>
            </div>

            <div class="flex flex-wrap gap-2 md:col-span-4">
                <button type="submit"
                    class="inline-flex items-center justify-center gap-2 rounded-xl bg-gradient-to-r from-[#10264d] to-[#1d477d] px-5 py-2.5 text-sm font-bold text-white shadow-sm transition hover:from-[#183d73] hover:to-[#2864ad]">
                    <span>⚲</span>
                    Terapkan Filter
                </button>

                <a href="{{ route('admin.laporan.buku') }}"
                    class="inline-flex items-center justify-center gap-2 rounded-xl border border-[#cbd8e9] bg-[#f2f6fd] px-5 py-2.5 text-sm font-semibold text-[#10264d] transition hover:bg-[#e5edf9]">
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
                        ▤
                    </span>
                    <div>
                        <h2 class="font-bold text-[#10264d]">
                            Daftar Koleksi Buku
                        </h2>
                        <p class="mt-1 text-xs text-slate-500">
                            Jumlah data sesuai filter:
                            <span class="font-bold text-[#10264d]">
                                {{ number_format($buku->total(), 0, ',', '.') }} buku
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
                    <col style="width: 5%">
                    <col style="width: 9%">
                    <col style="width: 19%">
                    <col style="width: 12%">
                    <col style="width: 12%">
                    <col style="width: 12%">
                    <col style="width: 8%">
                    <col style="width: 7%">
                    <col style="width: 10%">
                </colgroup>

                <thead class="bg-[#10264d] text-white">
                    <tr>
                        <th class="px-4 py-4 text-center font-semibold">No.</th>
                        <th class="px-4 py-4 font-semibold">Kode Buku</th>
                        <th class="px-4 py-4 font-semibold">Judul Buku</th>
                        <th class="px-4 py-4 font-semibold">Kategori</th>
                        <th class="px-4 py-4 font-semibold">Penulis</th>
                        <th class="px-4 py-4 font-semibold">Penerbit</th>
                        <th class="px-4 py-4 text-center font-semibold">Tahun</th>
                        <th class="px-4 py-4 text-center font-semibold">Stok</th>
                        <th class="px-4 py-4 text-center font-semibold">Status</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-[#e5ebf4]">
                    @forelse($buku as $index => $item)
                        <tr class="transition hover:bg-[#edf3fc]">
                            <td class="px-4 py-3 text-center">
                                <span class="inline-flex h-8 w-8 items-center justify-center rounded-lg bg-[#eaf2ff] font-semibold text-[#10264d] print:h-auto print:w-auto print:bg-white">
                                    {{ $buku->firstItem() + $index }}
                                </span>
                            </td>

                            <td class="px-4 py-3 font-semibold text-[#1d477d]">
                                {{ $item->kode_buku }}
                            </td>

                            <td class="px-4 py-3 font-bold text-[#10264d]">
                                {{ $item->judul }}
                            </td>

                            <td class="px-4 py-3 text-slate-600">
                                {{ $item->kategori->nama_kategori ?? '-' }}
                            </td>

                            <td class="px-4 py-3 text-slate-600">
                                {{ $item->penulis }}
                            </td>

                            <td class="px-4 py-3 text-slate-600">
                                {{ $item->penerbit }}
                            </td>

                            <td class="px-4 py-3 text-center text-slate-600">
                                {{ $item->tahun_terbit }}
                            </td>

                            <td class="px-4 py-3 text-center">
                                <span class="inline-flex min-w-9 items-center justify-center rounded-lg bg-[#eaf2ff] px-3 py-1.5 font-bold text-[#10264d] print:bg-white print:px-0">
                                    {{ $item->stok }}
                                </span>
                            </td>

                            <td class="px-4 py-3 text-center">
                                @if($item->status === 'Aktif')
                                    <span class="inline-flex items-center rounded-full border border-emerald-200 bg-emerald-50 px-3 py-1.5 text-xs font-semibold text-emerald-700 print:border-0 print:bg-white">
                                        Aktif
                                    </span>
                                @else
                                    <span class="inline-flex items-center rounded-full border border-rose-200 bg-rose-50 px-3 py-1.5 text-xs font-semibold text-rose-700 print:border-0 print:bg-white">
                                        {{ $item->status }}
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="px-5 py-14 text-center">
                                <p class="font-bold text-[#10264d]">
                                    Data Buku Tidak Ditemukan
                                </p>
                                <p class="mt-1 text-sm text-slate-500">
                                    Belum ada data buku yang sesuai dengan filter pencarian.
                                </p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        @if($buku->hasPages())
            <div class="border-t border-[#dce5f2] bg-[#f2f6fd] px-5 py-4 print:hidden">
                {{ $buku->links() }}
            </div>
        @endif

        {{-- Footer --}}
        <div class="border-t border-[#dce5f2] bg-[#f2f6fd] px-5 py-3 print:px-2 print:py-2">
            <p class="text-xs text-slate-500">
                <span class="font-semibold text-[#10264d]">Informasi:</span>
                Laporan menampilkan data koleksi buku berdasarkan filter yang diterapkan.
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

        .page-container {
            gap: 8px !important;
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
            padding: 4px 2px !important;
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

        a {
            text-decoration: none !important;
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
