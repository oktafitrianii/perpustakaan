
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
                    Laporan Data Anggota
                </h1>
                <p class="mt-2 text-sm text-blue-100">
                    Daftar anggota Perpustakaan Digital Universitas Prabumulih.
                </p>
            </div>

            <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl border border-[#e3bd68]/40 bg-white/10 text-2xl text-[#f5dfa1] print:hidden">
                ♙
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
                    <h2 class="font-bold text-[#10264d]">
                        Filter Data Anggota
                    </h2>
                    <p class="mt-1 text-xs text-slate-500">
                        Cari anggota berdasarkan identitas atau jenis kelamin.
                    </p>
                </div>
            </div>
        </div>

        <form method="GET" action="{{ route('admin.laporan.anggota') }}"
            class="grid grid-cols-1 gap-4 p-5 md:grid-cols-3">

            <div>
                <label class="mb-2 block text-sm font-semibold text-[#10264d]">
                    Cari Anggota
                </label>
                <input type="text" name="cari"
                    value="{{ request('cari') }}"
                    placeholder="NIM, nama, nomor anggota, email..."
                    class="w-full rounded-xl border border-[#cbd8e9] bg-[#f8faff] px-4 py-3 text-sm text-slate-700 outline-none transition placeholder:text-slate-400 focus:border-[#2864ad] focus:ring-2 focus:ring-[#2864ad]/15">
            </div>

            <div>
                <label class="mb-2 block text-sm font-semibold text-[#10264d]">
                    Jenis Kelamin
                </label>
                <select name="jenis_kelamin"
                    class="w-full rounded-xl border border-[#cbd8e9] bg-[#f8faff] px-4 py-3 text-sm text-slate-700 outline-none focus:border-[#2864ad] focus:ring-2 focus:ring-[#2864ad]/15">
                    <option value="">Semua Jenis Kelamin</option>
                    <option value="Laki-laki" @selected(request('jenis_kelamin') === 'Laki-laki')>
                        Laki-laki
                    </option>
                    <option value="Perempuan" @selected(request('jenis_kelamin') === 'Perempuan')>
                        Perempuan
                    </option>
                </select>
            </div>

            <div class="flex items-end gap-2">
                <button type="submit"
                    class="inline-flex items-center justify-center gap-2 rounded-xl bg-gradient-to-r from-[#10264d] to-[#1d477d] px-5 py-3 text-sm font-bold text-white shadow-sm transition hover:from-[#183d73] hover:to-[#2864ad]">
                    ⚲ Terapkan
                </button>

                <a href="{{ route('admin.laporan.anggota') }}"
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
                        ♙
                    </span>
                    <div>
                        <h2 class="font-bold text-[#10264d]">
                            Daftar Anggota Perpustakaan
                        </h2>
                        <p class="mt-1 text-xs text-slate-500">
                            Jumlah data sesuai filter:
                            <span class="font-bold text-[#10264d]">
                                {{ number_format($anggota->total(), 0, ',', '.') }} anggota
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

        {{-- Tabel Anggota --}}
        <div class="overflow-x-auto print:overflow-visible">
            <table class="w-full min-w-[1000px] text-left text-sm print:table-fixed print:min-w-0 print:w-full">

                {{-- Pengaturan lebar setiap kolom saat dicetak --}}
                <colgroup>
                    <col style="width: 4%">
                    <col style="width: 11%">
                    <col style="width: 9%">
                    <col style="width: 15%">
                    <col style="width: 9%">
                    <col style="width: 18%">
                    <col style="width: 11%">
                    <col style="width: 23%">
                </colgroup>

                <thead class="bg-[#10264d] text-white">
                    <tr>
                        <th class="px-4 py-4 text-center font-semibold">No.</th>
                        <th class="px-4 py-4 font-semibold">Nomor Anggota</th>
                        <th class="px-4 py-4 font-semibold">NIM</th>
                        <th class="px-4 py-4 font-semibold">Nama Lengkap</th>
                        <th class="px-4 py-4 font-semibold">Jenis Kelamin</th>
                        <th class="px-4 py-4 font-semibold">Email</th>
                        <th class="px-4 py-4 font-semibold">No. Telepon</th>
                        <th class="px-4 py-4 font-semibold">Alamat</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-[#e5ebf4]">
                    @forelse($anggota as $index => $item)
                        <tr class="transition hover:bg-[#edf3fc]">
                            <td class="px-4 py-3 text-center">
                                <span class="inline-flex h-8 w-8 items-center justify-center rounded-lg bg-[#eaf2ff] font-semibold text-[#10264d] print:h-auto print:w-auto print:bg-white">
                                    {{ $anggota->firstItem() + $index }}
                                </span>
                            </td>

                            <td class="px-4 py-3 font-semibold text-[#1d477d]">
                                {{ $item->nomor_anggota }}
                            </td>

                            <td class="px-4 py-3 text-slate-600">
                                {{ $item->nim }}
                            </td>

                            <td class="px-4 py-3 font-bold text-[#10264d]">
                                {{ $item->nama_lengkap }}
                            </td>

                            <td class="px-4 py-3 text-slate-600">
                                {{ $item->jenis_kelamin }}
                            </td>

                            <td class="px-4 py-3 text-slate-600">
                                {{ $item->user->email ?? '-' }}
                            </td>

                            <td class="px-4 py-3 text-slate-600">
                                {{ $item->no_telepon }}
                            </td>

                            <td class="px-4 py-3 text-slate-600">
                                {{ $item->alamat }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-5 py-14 text-center">
                                <p class="font-bold text-[#10264d]">
                                    Data Anggota Tidak Ditemukan
                                </p>
                                <p class="mt-1 text-sm text-slate-500">
                                    Belum ada data anggota yang sesuai dengan filter pencarian.
                                </p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        @if($anggota->hasPages())
            <div class="border-t border-[#dce5f2] bg-[#f2f6fd] px-5 py-4 print:hidden">
                {{ $anggota->links() }}
            </div>
        @endif

        {{-- Footer --}}
        <div class="border-t border-[#dce5f2] bg-[#f2f6fd] px-5 py-3 print:px-2 print:py-2">
            <p class="text-xs text-slate-500">
                <span class="font-semibold text-[#10264d]">Informasi:</span>
                Laporan menampilkan data anggota berdasarkan filter yang diterapkan.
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
            font-size: 6.5px !important;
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
            font-size: 6.5px !important;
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
