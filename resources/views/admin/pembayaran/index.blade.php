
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

                <h1 class="text-2xl font-extrabold sm:text-3xl">Data Pembayaran</h1>
                <p class="mt-2 max-w-2xl text-sm leading-relaxed text-blue-100">
                    Kelola pembayaran denda anggota melalui transfer bank maupun tunai.
                </p>
            </div>

            <div class="flex h-16 w-16 items-center justify-center self-start rounded-2xl border border-[#e3bd68]/30 bg-white/10 text-3xl sm:self-center">
                💳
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

        <div class="rounded-2xl bg-gradient-to-br from-[#091a36] to-[#244d80] p-5 text-white shadow-md">
            <div class="flex items-start justify-between gap-3">
                <div>
                    <p class="text-sm font-medium text-blue-100">Total Transaksi</p>
                    <h2 class="mt-3 text-3xl font-extrabold">{{ $totalPembayaran }}</h2>
                    <p class="mt-2 text-xs text-blue-200">Seluruh transaksi pembayaran</p>
                </div>
                <span class="rounded-xl border border-[#e3bd68]/30 bg-[#e3bd68]/15 p-3 text-xl">🧾</span>
            </div>
            <div class="mt-5 h-1 w-12 rounded-full bg-[#e3bd68]"></div>
        </div>

        <div class="rounded-2xl bg-gradient-to-br from-[#10264d] to-[#315b8d] p-5 text-white shadow-md">
            <div class="flex items-start justify-between gap-3">
                <div>
                    <p class="text-sm font-medium text-blue-100">Menunggu Verifikasi</p>
                    <h2 class="mt-3 text-3xl font-extrabold">{{ $totalMenungguVerifikasi }}</h2>
                    <p class="mt-2 text-xs text-blue-200">Perlu diperiksa Admin</p>
                </div>
                <span class="rounded-xl border border-[#e3bd68]/30 bg-[#e3bd68]/15 p-3 text-xl">⌛</span>
            </div>
            <div class="mt-5 h-1 w-12 rounded-full bg-[#e3bd68]"></div>
        </div>

        <div class="rounded-2xl bg-gradient-to-br from-[#091a36] to-[#315b8d] p-5 text-white shadow-md">
            <div class="flex items-start justify-between gap-3">
                <div>
                    <p class="text-sm font-medium text-blue-100">Pembayaran Berhasil</p>
                    <h2 class="mt-3 text-3xl font-extrabold">{{ $totalBerhasil }}</h2>
                    <p class="mt-2 text-xs text-blue-200">Transaksi telah diselesaikan</p>
                </div>
                <span class="rounded-xl border border-[#e3bd68]/30 bg-[#e3bd68]/15 p-3 text-xl">✓</span>
            </div>
            <div class="mt-5 h-1 w-12 rounded-full bg-[#e3bd68]"></div>
        </div>

        <div class="rounded-2xl bg-gradient-to-br from-[#10264d] to-[#244d80] p-5 text-white shadow-md">
            <div class="flex items-start justify-between gap-3">
                <div>
                    <p class="text-sm font-medium text-blue-100">Total Uang Diterima</p>
                    <h2 class="mt-3 break-words text-xl font-extrabold">
                        Rp {{ number_format($totalNominalBerhasil, 0, ',', '.') }}
                    </h2>
                    <p class="mt-2 text-xs text-blue-200">Akumulasi pembayaran berhasil</p>
                </div>
                <span class="rounded-xl border border-[#e3bd68]/30 bg-[#e3bd68]/15 p-3 text-xl">💰</span>
            </div>
            <div class="mt-5 h-1 w-12 rounded-full bg-[#e3bd68]"></div>
        </div>

    </div>

    {{-- RINGKASAN PENOLAKAN --}}
    <div class="overflow-hidden rounded-2xl border border-red-200 bg-white shadow-sm">
        <div class="flex items-center justify-between gap-4 bg-gradient-to-r from-red-50 to-white p-5">
            <div class="flex items-center gap-4">
                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-red-100 text-xl">
                    !
                </div>
                <div>
                    <p class="font-bold text-red-800">Pembayaran Ditolak</p>
                    <p class="mt-1 text-xs text-red-600">
                        Anggota dapat mengajukan pembayaran ulang.
                    </p>
                </div>
            </div>

            <span class="text-3xl font-extrabold text-red-700">
                {{ $totalDitolak }}
            </span>
        </div>
    </div>

    {{-- PENCARIAN DAN FILTER --}}
    <div class="overflow-hidden rounded-2xl border border-blue-100 bg-white shadow-sm">
        <div class="border-b border-blue-100 bg-gradient-to-r from-[#10264d] to-[#244d80] px-5 py-4">
            <h2 class="font-bold text-white">Pencarian dan Filter Pembayaran</h2>
            <p class="mt-1 text-xs text-blue-100">
                Cari transaksi berdasarkan anggota, status, dan metode pembayaran.
            </p>
        </div>

        <div class="bg-[#f2f6fd] p-5">
            <form action="{{ route('admin.pembayaran.index') }}" method="GET"
                  class="grid grid-cols-1 gap-4 md:grid-cols-3">

                <div>
                    <label class="mb-2 block text-sm font-bold text-[#10264d]">
                        Cari Pembayaran
                    </label>
                    <input
                        type="text"
                        name="cari"
                        value="{{ request('cari') }}"
                        placeholder="Nomor peminjaman, nama anggota, atau buku..."
                        class="w-full rounded-xl border border-blue-200 bg-white px-4 py-3 text-sm text-slate-700 outline-none transition placeholder:text-slate-400 focus:border-[#315b8d] focus:ring-2 focus:ring-blue-100"
                    >
                </div>

                <div>
                    <label class="mb-2 block text-sm font-bold text-[#10264d]">
                        Status Pembayaran
                    </label>
                    <select
                        name="status"
                        class="w-full rounded-xl border border-blue-200 bg-white px-4 py-3 text-sm text-slate-700 outline-none transition focus:border-[#315b8d] focus:ring-2 focus:ring-blue-100"
                    >
                        <option value="">Semua Status</option>
                        <option value="Menunggu Verifikasi" @selected(request('status') == 'Menunggu Verifikasi')>
                            Menunggu Verifikasi
                        </option>
                        <option value="Berhasil" @selected(request('status') == 'Berhasil')>
                            Berhasil
                        </option>
                        <option value="Ditolak" @selected(request('status') == 'Ditolak')>
                            Ditolak
                        </option>
                    </select>
                </div>

                <div>
                    <label class="mb-2 block text-sm font-bold text-[#10264d]">
                        Metode Pembayaran
                    </label>
                    <select
                        name="metode_pembayaran"
                        class="w-full rounded-xl border border-blue-200 bg-white px-4 py-3 text-sm text-slate-700 outline-none transition focus:border-[#315b8d] focus:ring-2 focus:ring-blue-100"
                    >
                        <option value="">Semua Metode</option>
                        <option value="Transfer Bank" @selected(request('metode_pembayaran') == 'Transfer Bank')>
                            Transfer Bank
                        </option>
                        <option value="Tunai" @selected(request('metode_pembayaran') == 'Tunai')>
                            Tunai
                        </option>
                    </select>
                </div>

                <div class="flex flex-wrap gap-2 md:col-span-3">
                    <button type="submit"
                        class="rounded-xl bg-gradient-to-r from-[#10264d] to-[#315b8d] px-5 py-3 text-sm font-bold text-white shadow-sm transition hover:from-[#091a36] hover:to-[#244d80]">
                        Cari Data
                    </button>

                    <a href="{{ route('admin.pembayaran.index') }}"
                        class="rounded-xl border border-blue-200 bg-white px-5 py-3 text-sm font-bold text-[#10264d] transition hover:bg-blue-50">
                        Reset
                    </a>
                </div>
            </form>
        </div>
    </div>

    {{-- TABEL PEMBAYARAN --}}
    <div class="overflow-hidden rounded-2xl border border-blue-100 bg-white shadow-sm">

        <div class="border-b border-blue-100 bg-[#f2f6fd] px-5 py-5">
            <div class="flex flex-col justify-between gap-2 sm:flex-row sm:items-center">
                <div>
                    <h2 class="text-lg font-extrabold text-[#10264d]">
                        Daftar Transaksi Pembayaran
                    </h2>
                    <p class="mt-1 text-sm text-slate-500">
                        Informasi pembayaran denda yang dilakukan oleh anggota.
                    </p>
                </div>

                <span class="w-fit rounded-full border border-blue-200 bg-white px-4 py-2 text-xs font-bold text-[#10264d]">
                    {{ $daftarPembayaran->total() }} Transaksi
                </span>
            </div>
        </div>

        <div class="table-responsive">
            <table class="w-full min-w-[1200px] text-left text-sm">
                <thead class="bg-gradient-to-r from-[#091a36] to-[#244d80] text-xs uppercase tracking-wider text-white">
                    <tr>
                        <th class="px-5 py-4">No.</th>
                        <th class="px-5 py-4">Anggota</th>
                        <th class="px-5 py-4">Nomor Peminjaman</th>
                        <th class="px-5 py-4">Metode</th>
                        <th class="px-5 py-4">Jumlah Bayar</th>
                        <th class="px-5 py-4">Tanggal</th>
                        <th class="px-5 py-4">Status</th>
                        <th class="px-5 py-4 text-center">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-blue-100 text-slate-600">

                    @forelse ($daftarPembayaran as $index => $pembayaran)
                        @php
                            $denda = $pembayaran->denda;
                            $detail = $denda?->pengembalian?->detailPeminjaman;
                            $peminjaman = $detail?->peminjaman;
                            $anggota = $peminjaman?->anggota;
                            $user = $anggota?->user;

                            $status = $pembayaran->status;

                            $warnaStatus = match ($status) {
                                'Berhasil' => 'bg-emerald-100 text-emerald-800',
                                'Menunggu Verifikasi' => 'bg-amber-100 text-amber-800',
                                'Ditolak' => 'bg-red-100 text-red-800',
                                default => 'bg-slate-100 text-slate-700',
                            };
                        @endphp

                        <tr class="transition hover:bg-blue-50/70">

                            <td class="whitespace-nowrap px-5 py-4 font-semibold text-slate-500">
                                {{ $daftarPembayaran->firstItem() + $index }}
                            </td>

                            <td class="px-5 py-4">
                                <p class="font-bold text-[#10264d]">
                                    {{ $user?->name ?? '-' }}
                                </p>
                                <p class="mt-1 text-xs text-slate-400">
                                    NIM: {{ $anggota?->nim ?? '-' }}
                                </p>
                            </td>

                            <td class="whitespace-nowrap px-5 py-4 font-bold text-[#10264d]">
                                {{ $peminjaman?->nomor_peminjaman ?? '-' }}
                            </td>

                            <td class="whitespace-nowrap px-5 py-4">
                                <span class="inline-flex rounded-lg border border-blue-100 bg-blue-50 px-3 py-1.5 text-xs font-bold text-[#244d80]">
                                    {{ $pembayaran->metode_pembayaran }}
                                </span>
                            </td>

                            <td class="whitespace-nowrap px-5 py-4 font-extrabold text-[#10264d]">
                                Rp {{ number_format($pembayaran->jumlah_bayar, 0, ',', '.') }}
                            </td>

                            <td class="whitespace-nowrap px-5 py-4">
                                {{ $pembayaran->tanggal_pembayaran?->format('d/m/Y H:i') ?? '-' }}
                            </td>

                            <td class="whitespace-nowrap px-5 py-4">
                                <span class="inline-flex rounded-full px-3 py-1.5 text-xs font-bold {{ $warnaStatus }}">
                                    {{ $status }}
                                </span>
                            </td>

                            <td class="whitespace-nowrap px-5 py-4 text-center">
                                <a href="{{ route('admin.pembayaran.show', $pembayaran->id) }}"
                                   class="inline-flex items-center justify-center rounded-lg bg-gradient-to-r from-[#10264d] to-[#315b8d] px-4 py-2.5 text-xs font-bold text-white shadow-sm transition hover:from-[#091a36] hover:to-[#244d80]">
                                    Lihat Detail
                                </a>
                            </td>

                        </tr>

                    @empty
                        <tr>
                            <td colspan="8" class="px-5 py-14 text-center">
                                <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl bg-blue-100 text-3xl">
                                    💳
                                </div>
                                <h3 class="mt-4 font-bold text-[#10264d]">
                                    Belum Ada Transaksi Pembayaran
                                </h3>
                                <p class="mx-auto mt-2 max-w-lg text-sm leading-relaxed text-slate-500">
                                    Transaksi akan muncul setelah anggota mengajukan pembayaran denda atau Admin mencatat pembayaran tunai.
                                </p>
                            </td>
                        </tr>
                    @endforelse

                </tbody>
            </table>
        </div>

        {{-- PAGINATION --}}
        @if ($daftarPembayaran->hasPages())
            <div class="border-t border-blue-100 bg-[#f2f6fd] px-5 py-4">
                {{ $daftarPembayaran->links() }}
            </div>
        @endif

    </div>

</div>
@endsection
