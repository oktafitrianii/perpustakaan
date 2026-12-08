
@extends('layouts.app')

@section('content')
<div class="space-y-7">

    {{-- HEADER --}}
    <div class="overflow-hidden rounded-2xl bg-gradient-to-r from-[#091a36] via-[#10264d] to-[#244d80] p-6 text-white shadow-lg sm:p-8">
        <div class="flex flex-col justify-between gap-5 sm:flex-row sm:items-center">
            <div>
                <div class="mb-3 flex items-center gap-2">
                    <span class="rounded-full border border-[#e3bd68]/40 bg-[#e3bd68]/15 px-3 py-1 text-xs font-bold uppercase tracking-wider text-[#f5dfa1]">
                        Manajemen Transaksi
                    </span>
                    <span class="h-1 w-8 rounded-full bg-[#e3bd68]"></span>
                </div>

                <h1 class="text-2xl font-extrabold sm:text-3xl">Data Denda</h1>
                <p class="mt-2 max-w-2xl text-sm leading-relaxed text-blue-100">
                    Kelola denda keterlambatan pengembalian buku anggota dan pantau status pembayarannya.
                </p>
            </div>

            <div class="flex h-16 w-16 items-center justify-center self-start rounded-2xl border border-[#e3bd68]/30 bg-white/10 text-3xl sm:self-center">
                💰
            </div>
        </div>

        <div class="mt-7 h-1 w-20 rounded-full bg-[#e3bd68]"></div>
    </div>

    {{-- NOTIFIKASI --}}
    @if (session('success'))
        <div class="rounded-xl border border-emerald-200 bg-emerald-50 px-5 py-3 text-sm font-semibold text-emerald-800">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="rounded-xl border border-red-200 bg-red-50 px-5 py-3 text-sm font-semibold text-red-800">
            {{ session('error') }}
        </div>
    @endif

    {{-- RINGKASAN --}}
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">

        <div class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-[#091a36] to-[#244d80] p-5 text-white shadow-md">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-sm font-medium text-blue-100">Total Nilai Denda</p>
                    <h2 class="mt-3 break-words text-2xl font-extrabold">
                        Rp {{ number_format($totalDenda, 0, ',', '.') }}
                    </h2>
                    <p class="mt-2 text-xs text-blue-200">Akumulasi seluruh denda</p>
                </div>
                <span class="rounded-xl border border-[#e3bd68]/30 bg-[#e3bd68]/15 p-3 text-xl">💰</span>
            </div>
            <div class="mt-5 h-1 w-12 rounded-full bg-[#e3bd68]"></div>
        </div>

        <div class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-[#10264d] to-[#315b8d] p-5 text-white shadow-md">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-sm font-medium text-blue-100">Belum Dibayar</p>
                    <h2 class="mt-3 text-3xl font-extrabold">{{ $totalBelumDibayar }}</h2>
                    <p class="mt-2 text-xs text-blue-200">Menunggu pembayaran anggota</p>
                </div>
                <span class="rounded-xl border border-[#e3bd68]/30 bg-[#e3bd68]/15 p-3 text-xl">⌛</span>
            </div>
            <div class="mt-5 h-1 w-12 rounded-full bg-[#e3bd68]"></div>
        </div>

        <div class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-[#091a36] to-[#315b8d] p-5 text-white shadow-md">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-sm font-medium text-blue-100">Menunggu Verifikasi</p>
                    <h2 class="mt-3 text-3xl font-extrabold">{{ $totalMenungguVerifikasi }}</h2>
                    <p class="mt-2 text-xs text-blue-200">Pembayaran perlu diperiksa</p>
                </div>
                <span class="rounded-xl border border-[#e3bd68]/30 bg-[#e3bd68]/15 p-3 text-xl">🔎</span>
            </div>
            <div class="mt-5 h-1 w-12 rounded-full bg-[#e3bd68]"></div>
        </div>

        <div class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-[#10264d] to-[#244d80] p-5 text-white shadow-md">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-sm font-medium text-blue-100">Sudah Dibayar</p>
                    <h2 class="mt-3 text-3xl font-extrabold">{{ $totalSudahDibayar }}</h2>
                    <p class="mt-2 text-xs text-blue-200">Pembayaran telah diselesaikan</p>
                </div>
                <span class="rounded-xl border border-[#e3bd68]/30 bg-[#e3bd68]/15 p-3 text-xl">✓</span>
            </div>
            <div class="mt-5 h-1 w-12 rounded-full bg-[#e3bd68]"></div>
        </div>

    </div>

    {{-- PENCARIAN DAN FILTER --}}
    <div class="overflow-hidden rounded-2xl border border-blue-100 bg-white shadow-sm">
        <div class="border-b border-blue-100 bg-gradient-to-r from-[#10264d] to-[#244d80] px-5 py-4">
            <h2 class="font-bold text-white">Pencarian dan Filter Denda</h2>
            <p class="mt-1 text-xs text-blue-100">Temukan data berdasarkan informasi transaksi dan status pembayaran.</p>
        </div>

        <div class="bg-[#f2f6fd] p-5">
            <form action="{{ route('admin.denda.index') }}" method="GET"
                  class="grid grid-cols-1 gap-4 md:grid-cols-3">

                <div class="md:col-span-2">
                    <label class="mb-2 block text-sm font-bold text-[#10264d]">
                        Cari Denda
                    </label>
                    <input
                        type="text"
                        name="cari"
                        value="{{ request('cari') }}"
                        placeholder="Nomor peminjaman, nama anggota, atau judul buku..."
                        class="w-full rounded-xl border border-blue-200 bg-white px-4 py-3 text-sm text-slate-700 outline-none transition placeholder:text-slate-400 focus:border-[#315b8d] focus:ring-2 focus:ring-blue-100"
                    >
                </div>

                <div>
                    <label class="mb-2 block text-sm font-bold text-[#10264d]">
                        Status Pembayaran
                    </label>
                    <select
                        name="status_pembayaran"
                        class="w-full rounded-xl border border-blue-200 bg-white px-4 py-3 text-sm text-slate-700 outline-none transition focus:border-[#315b8d] focus:ring-2 focus:ring-blue-100"
                    >
                        <option value="">Semua Status</option>
                        <option value="Belum Dibayar" @selected(request('status_pembayaran') == 'Belum Dibayar')>
                            Belum Dibayar
                        </option>
                        <option value="Menunggu Verifikasi" @selected(request('status_pembayaran') == 'Menunggu Verifikasi')>
                            Menunggu Verifikasi
                        </option>
                        <option value="Ditolak" @selected(request('status_pembayaran') == 'Ditolak')>
                            Ditolak
                        </option>
                        <option value="Sudah Dibayar" @selected(request('status_pembayaran') == 'Sudah Dibayar')>
                            Sudah Dibayar
                        </option>
                    </select>
                </div>

                <div class="flex flex-wrap gap-2 md:col-span-3">
                    <button type="submit"
                        class="rounded-xl bg-gradient-to-r from-[#10264d] to-[#315b8d] px-5 py-3 text-sm font-bold text-white shadow-sm transition hover:from-[#091a36] hover:to-[#244d80]">
                        Cari Data
                    </button>

                    <a href="{{ route('admin.denda.index') }}"
                        class="rounded-xl border border-blue-200 bg-white px-5 py-3 text-sm font-bold text-[#10264d] transition hover:bg-blue-50">
                        Reset
                    </a>
                </div>
            </form>
        </div>
    </div>

    {{-- TABEL DENDA --}}
    <div class="overflow-hidden rounded-2xl border border-blue-100 bg-white shadow-sm">

        <div class="border-b border-blue-100 bg-[#f2f6fd] px-5 py-5">
            <div class="flex flex-col justify-between gap-2 sm:flex-row sm:items-center">
                <div>
                    <h2 class="text-lg font-extrabold text-[#10264d]">Daftar Denda Anggota</h2>
                    <p class="mt-1 text-sm text-slate-500">
                        Data denda berdasarkan keterlambatan pengembalian buku.
                    </p>
                </div>

                <span class="w-fit rounded-full border border-blue-200 bg-white px-4 py-2 text-xs font-bold text-[#10264d]">
                    {{ $daftarDenda->total() }} Data Denda
                </span>
            </div>
        </div>

        <div class="table-responsive">
            <table class="w-full min-w-[1100px] text-left text-sm">
                <thead class="bg-gradient-to-r from-[#091a36] to-[#244d80] text-xs uppercase tracking-wider text-white">
                    <tr>
                        <th class="px-5 py-4">No.</th>
                        <th class="px-5 py-4">Nomor Peminjaman</th>
                        <th class="px-5 py-4">Anggota</th>
                        <th class="px-5 py-4">Buku</th>
                        <th class="px-5 py-4">Terlambat</th>
                        <th class="px-5 py-4">Jumlah Denda</th>
                        <th class="px-5 py-4">Status Pembayaran</th>
                        <th class="px-5 py-4 text-center">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-blue-100 text-slate-600">

                    @forelse ($daftarDenda as $index => $denda)
                        @php
                            $detail = $denda->pengembalian?->detailPeminjaman;
                            $peminjaman = $detail?->peminjaman;
                            $anggota = $peminjaman?->anggota;
                            $user = $anggota?->user;
                            $buku = $detail?->buku;

                            $status = $denda->status_pembayaran;

                            $warnaStatus = match ($status) {
                                'Sudah Dibayar' => 'bg-emerald-100 text-emerald-800',
                                'Menunggu Verifikasi' => 'bg-amber-100 text-amber-800',
                                'Ditolak' => 'bg-red-100 text-red-800',
                                default => 'bg-slate-100 text-slate-700',
                            };
                        @endphp

                        <tr class="transition hover:bg-blue-50/70">
                            <td class="whitespace-nowrap px-5 py-4 font-semibold text-slate-500">
                                {{ $daftarDenda->firstItem() + $index }}
                            </td>

                            <td class="whitespace-nowrap px-5 py-4 font-bold text-[#10264d]">
                                {{ $peminjaman?->nomor_peminjaman ?? '-' }}
                            </td>

                            <td class="px-5 py-4">
                                <p class="font-bold text-[#10264d]">
                                    {{ $user?->name ?? '-' }}
                                </p>
                                <p class="mt-1 text-xs text-slate-400">
                                    NIM: {{ $anggota?->nim ?? '-' }}
                                </p>
                            </td>

                            <td class="px-5 py-4">
                                <p class="font-semibold text-slate-700">
                                    {{ $buku?->judul ?? '-' }}
                                </p>
                                <p class="mt-1 text-xs text-slate-400">
                                    Kode: {{ $buku?->kode_buku ?? '-' }}
                                </p>
                            </td>

                            <td class="whitespace-nowrap px-5 py-4">
                                <span class="rounded-lg bg-blue-50 px-3 py-2 text-xs font-bold text-[#10264d]">
                                    {{ $denda->jumlah_hari }} hari
                                </span>
                            </td>

                            <td class="whitespace-nowrap px-5 py-4 font-extrabold text-[#10264d]">
                                Rp {{ number_format($denda->jumlah_denda, 0, ',', '.') }}
                            </td>

                            <td class="whitespace-nowrap px-5 py-4">
                                <span class="inline-flex rounded-full px-3 py-1.5 text-xs font-bold {{ $warnaStatus }}">
                                    {{ $status }}
                                </span>
                            </td>

                            <td class="whitespace-nowrap px-5 py-4 text-center">
                                <a href="{{ route('admin.denda.show', $denda->id) }}"
                                   class="inline-flex items-center justify-center rounded-lg bg-gradient-to-r from-[#10264d] to-[#315b8d] px-4 py-2.5 text-xs font-bold text-white shadow-sm transition hover:from-[#091a36] hover:to-[#244d80]">
                                    Lihat Detail
                                </a>
                            </td>
                        </tr>

                    @empty
                        <tr>
                            <td colspan="8" class="px-5 py-14 text-center">
                                <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl bg-blue-100 text-3xl">
                                    📚
                                </div>
                                <h3 class="mt-4 font-bold text-[#10264d]">
                                    Belum Ada Data Denda
                                </h3>
                                <p class="mx-auto mt-2 max-w-md text-sm leading-relaxed text-slate-500">
                                    Denda akan muncul apabila anggota terlambat mengembalikan buku.
                                </p>
                            </td>
                        </tr>
                    @endforelse

                </tbody>
            </table>
        </div>

        {{-- PAGINATION --}}
        @if ($daftarDenda->hasPages())
            <div class="border-t border-blue-100 bg-[#f2f6fd] px-5 py-4">
                {{ $daftarDenda->links() }}
            </div>
        @endif

    </div>

</div>
@endsection
