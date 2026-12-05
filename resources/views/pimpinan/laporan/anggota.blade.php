
@extends('layouts.app')

@section('content')
<div class="space-y-6">

    {{-- Header --}}
    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-slate-800">
                Laporan Data Anggota
            </h1>
            <p class="mt-1 text-sm text-slate-500">
                Daftar anggota Perpustakaan Digital Universitas Prabumulih.
            </p>
        </div>

        <div class="flex flex-wrap gap-2">
            <a href="{{ route('pimpinan.laporan.index') }}"
                class="rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-600 hover:bg-slate-50">
                Kembali
            </a>

            <button onclick="window.print()" type="button"
                class="rounded-xl bg-blue-900 px-4 py-2.5 text-sm font-semibold text-white hover:bg-blue-800">
                Cetak Laporan
            </button>
        </div>
    </div>

    {{-- Filter --}}
    <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm print:hidden">
        <form method="GET" action="{{ route('pimpinan.laporan.anggota') }}"
            class="grid grid-cols-1 gap-3 md:grid-cols-3">

            <div>
                <label class="mb-1.5 block text-sm font-semibold text-slate-700">
                    Cari Anggota
                </label>
                <input type="text" name="cari"
                    value="{{ request('cari') }}"
                    placeholder="NIM, nama, nomor anggota, email..."
                    class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm">
            </div>

            <div>
                <label class="mb-1.5 block text-sm font-semibold text-slate-700">
                    Jenis Kelamin
                </label>
                <select name="jenis_kelamin"
                    class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm">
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
                    class="rounded-xl bg-blue-900 px-5 py-2.5 text-sm font-semibold text-white">
                    Terapkan Filter
                </button>

                <a href="{{ route('pimpinan.laporan.anggota') }}"
                    class="rounded-xl border border-slate-300 px-5 py-2.5 text-sm font-semibold text-slate-600">
                    Reset
                </a>
            </div>
        </form>
    </div>

    {{-- Tabel --}}
    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

        <div class="flex flex-col gap-2 border-b border-slate-200 px-5 py-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="font-bold text-slate-800">
                    Daftar Anggota Perpustakaan
                </h2>
                <p class="mt-1 text-xs text-slate-500">
                    Jumlah data sesuai filter: {{ $anggota->total() }} anggota
                </p>
            </div>

            <p class="text-xs text-slate-500">
                Dicetak: {{ now()->format('d/m/Y H:i') }}
            </p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[1000px] text-left text-sm">
                <thead class="bg-slate-50 text-slate-600">
                    <tr>
                        <th class="px-4 py-3">No.</th>
                        <th class="px-4 py-3">Nomor Anggota</th>
                        <th class="px-4 py-3">NIM</th>
                        <th class="px-4 py-3">Nama Lengkap</th>
                        <th class="px-4 py-3">Jenis Kelamin</th>
                        <th class="px-4 py-3">Email</th>
                        <th class="px-4 py-3">No. Telepon</th>
                        <th class="px-4 py-3">Alamat</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100">
                    @forelse($anggota as $index => $item)
                        <tr>
                            <td class="px-4 py-3">
                                {{ $anggota->firstItem() + $index }}
                            </td>

                            <td class="px-4 py-3 font-medium text-slate-700">
                                {{ $item->nomor_anggota }}
                            </td>

                            <td class="px-4 py-3">
                                {{ $item->nim }}
                            </td>

                            <td class="px-4 py-3 font-semibold text-slate-800">
                                {{ $item->nama_lengkap }}
                            </td>

                            <td class="px-4 py-3">
                                {{ $item->jenis_kelamin }}
                            </td>

                            <td class="px-4 py-3">
                                {{ $item->user->email ?? '-' }}
                            </td>

                            <td class="px-4 py-3">
                                {{ $item->no_telepon }}
                            </td>

                            <td class="px-4 py-3">
                                {{ $item->alamat }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-5 py-12 text-center text-slate-500">
                                Tidak ada data anggota yang ditemukan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($anggota->hasPages())
            <div class="border-t border-slate-200 px-5 py-4 print:hidden">
                {{ $anggota->links() }}
            </div>
        @endif

    </div>

</div>

<style>
    @media print {
        body {
            background: white !important;
        }

        aside, nav, header, footer {
            display: none !important;
        }

        main {
            margin: 0 !important;
            padding: 0 !important;
            width: 100% !important;
        }

        .print\:hidden {
            display: none !important;
        }

        table {
            width: 100% !important;
            min-width: 0 !important;
            font-size: 10px !important;
        }

        th, td {
            padding: 6px !important;
        }
    }
</style>
@endsection

