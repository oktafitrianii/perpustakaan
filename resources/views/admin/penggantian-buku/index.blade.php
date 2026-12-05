
@extends('layouts.app')

@section('content')
<div class="space-y-6">

    {{-- Header --}}
    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-slate-800">
                Penggantian Buku
            </h1>
            <p class="mt-1 text-sm text-slate-500">
                Kelola penggantian buku rusak atau hilang dari transaksi peminjaman anggota.
            </p>
        </div>
    </div>

    {{-- Notifikasi --}}
    @if(session('success'))
        <div class="rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
            <ul class="list-inside list-disc">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Statistik --}}
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">

        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-sm text-slate-500">Total Penggantian</p>
            <p class="mt-2 text-3xl font-bold text-[#19396c]">
                {{ $totalPenggantian }}
            </p>
        </div>

        <div class="rounded-2xl border border-amber-200 bg-amber-50 p-5 shadow-sm">
            <p class="text-sm text-amber-700">Menunggu</p>
            <p class="mt-2 text-3xl font-bold text-amber-700">
                {{ $menunggu }}
            </p>
        </div>

        <div class="rounded-2xl border border-blue-200 bg-blue-50 p-5 shadow-sm">
            <p class="text-sm text-blue-700">Diproses</p>
            <p class="mt-2 text-3xl font-bold text-blue-700">
                {{ $diproses }}
            </p>
        </div>

        <div class="rounded-2xl border border-green-200 bg-green-50 p-5 shadow-sm">
            <p class="text-sm text-green-700">Selesai</p>
            <p class="mt-2 text-3xl font-bold text-green-700">
                {{ $selesai }}
            </p>
        </div>

    </div>

    {{-- Pencarian dan Filter --}}
    <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">

        <form action="{{ route('admin.penggantian.index') }}"
            method="GET"
            class="grid grid-cols-1 gap-4 md:grid-cols-4">

            <div class="md:col-span-2">
                <label class="mb-2 block text-sm font-medium text-slate-700">
                    Cari Penggantian
                </label>

                <input type="text"
                    name="cari"
                    value="{{ request('cari') }}"
                    placeholder="Nama anggota, judul, atau kode buku..."
                    class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm focus:border-[#19396c] focus:outline-none focus:ring-2 focus:ring-blue-100">
            </div>

            <div>
                <label class="mb-2 block text-sm font-medium text-slate-700">
                    Status
                </label>

                <select name="status"
                    class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm focus:border-[#19396c] focus:outline-none focus:ring-2 focus:ring-blue-100">

                    <option value="">Semua Status</option>

                    @foreach(['Menunggu', 'Diproses', 'Selesai', 'Ditolak'] as $status)
                        <option value="{{ $status }}"
                            @selected(request('status') === $status)>
                            {{ $status }}
                        </option>
                    @endforeach

                </select>
            </div>

            <div>
                <label class="mb-2 block text-sm font-medium text-slate-700">
                    Metode Penggantian
                </label>

                <select name="metode"
                    class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm focus:border-[#19396c] focus:outline-none focus:ring-2 focus:ring-blue-100">

                    <option value="">Semua Metode</option>

                    <option value="Buku Pengganti"
                        @selected(request('metode') === 'Buku Pengganti')>
                        Buku Pengganti
                    </option>

                    <option value="Pembayaran"
                        @selected(request('metode') === 'Pembayaran')>
                        Pembayaran
                    </option>

                </select>
            </div>

            <div class="flex flex-wrap gap-2 md:col-span-4">
                <button type="submit"
                    class="rounded-xl bg-[#19396c] px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-[#101d3a]">
                    Cari
                </button>

                <a href="{{ route('admin.penggantian.index') }}"
                    class="rounded-xl border border-slate-300 px-5 py-2.5 text-sm font-semibold text-slate-600 transition hover:bg-slate-50">
                    Reset
                </a>
            </div>

        </form>
    </div>

    {{-- Tabel Penggantian --}}
    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

        <div class="border-b border-slate-200 px-5 py-4">
            <h2 class="font-bold text-slate-800">
                Daftar Penggantian Buku
            </h2>
            <p class="mt-1 text-sm text-slate-500">
                Daftar buku rusak atau hilang yang membutuhkan penyelesaian.
            </p>
        </div>

        <div class="overflow-x-auto">

            <table class="w-full min-w-[1100px] text-left text-sm">

                <thead class="bg-slate-50 text-xs uppercase tracking-wider text-slate-500">
                    <tr>
                        <th class="px-5 py-4">No.</th>
                        <th class="px-5 py-4">Anggota</th>
                        <th class="px-5 py-4">Informasi Buku</th>
                        <th class="px-5 py-4">Kondisi</th>
                        <th class="px-5 py-4">Metode</th>
                        <th class="px-5 py-4">Nilai Penggantian</th>
                        <th class="px-5 py-4">Status</th>
                        <th class="px-5 py-4 text-center">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100">

                    @forelse($penggantian as $index => $item)

                        @php
                            $pengembalian = $item->pengembalian;
                            $detail = $pengembalian?->detailPeminjaman;
                            $peminjaman = $detail?->peminjaman;
                            $anggota = $peminjaman?->anggota;
                            $buku = $detail?->buku;

                            $warnaStatus = match ($item->status) {
                                'Menunggu' => 'bg-amber-100 text-amber-700',
                                'Diproses' => 'bg-blue-100 text-blue-700',
                                'Selesai' => 'bg-green-100 text-green-700',
                                'Ditolak' => 'bg-red-100 text-red-700',
                                default => 'bg-slate-100 text-slate-600',
                            };

                            $pembayaranTerakhir = $item->pembayaranPenggantian
                                ->sortByDesc('id')
                                ->first();
                        @endphp

                        <tr class="transition hover:bg-slate-50">

                            <td class="px-5 py-4 text-slate-500">
                                {{ $penggantian->firstItem() + $index }}
                            </td>

                            <td class="px-5 py-4">
                                <p class="font-semibold text-slate-800">
                                    {{ $anggota?->user?->name ?? 'Anggota tidak tersedia' }}
                                </p>

                                <p class="mt-1 text-xs text-slate-500">
                                    {{ $peminjaman?->nomor_peminjaman ?? '-' }}
                                </p>
                            </td>

                            <td class="px-5 py-4">
                                <p class="font-semibold text-slate-800">
                                    {{ $buku?->judul ?? 'Buku tidak tersedia' }}
                                </p>

                                <p class="mt-1 text-xs text-slate-500">
                                    Kode: {{ $buku?->kode_buku ?? '-' }}
                                </p>
                            </td>

                            <td class="px-5 py-4">
                                @if($pengembalian)
                                    <span class="inline-flex rounded-full px-3 py-1 text-xs font-semibold
                                        {{ $pengembalian->kondisi_buku === 'Baik'
                                            ? 'bg-green-100 text-green-700'
                                            : 'bg-red-100 text-red-700' }}">
                                        {{ $pengembalian->kondisi_buku }}
                                    </span>
                                @else
                                    -
                                @endif
                            </td>

                            <td class="px-5 py-4">
                                <p class="font-medium text-slate-700">
                                    {{ $item->metode_penggantian }}
                                </p>

                                @if($pembayaranTerakhir)
                                    <p class="mt-1 text-xs text-slate-500">
                                        Pembayaran: {{ $pembayaranTerakhir->status }}
                                    </p>
                                @endif
                            </td>

                            <td class="px-5 py-4 font-semibold text-slate-700">
                                Rp{{ number_format((float) $item->harga_penggantian, 0, ',', '.') }}
                            </td>

                            <td class="px-5 py-4">
                                <span class="inline-flex rounded-full px-3 py-1 text-xs font-semibold {{ $warnaStatus }}">
                                    {{ $item->status }}
                                </span>
                            </td>

                            <td class="px-5 py-4 text-center">
                                <a href="{{ route('admin.penggantian.show', $item->id) }}"
                                    class="inline-flex items-center justify-center rounded-lg bg-[#19396c] px-4 py-2 text-xs font-semibold text-white transition hover:bg-[#101d3a]">
                                    Lihat Detail
                                </a>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="8" class="px-5 py-14 text-center">
                                <div class="text-4xl">📚</div>

                                <h3 class="mt-3 font-bold text-slate-700">
                                    Belum Ada Data Penggantian Buku
                                </h3>

                                <p class="mt-1 text-sm text-slate-500">
                                    Data penggantian buku dari anggota akan tampil di halaman ini.
                                </p>
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        {{-- Pagination --}}
        @if($penggantian->hasPages())
            <div class="border-t border-slate-200 px-5 py-4">
                {{ $penggantian->links() }}
            </div>
        @endif

    </div>

</div>
@endsection