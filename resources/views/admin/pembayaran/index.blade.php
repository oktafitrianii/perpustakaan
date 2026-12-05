
@extends('layouts.app')

@section('content')
<div class="space-y-7">

    {{-- HEADER --}}
    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
        <div>
            <p class="text-sm font-semibold uppercase tracking-[2px] text-blue-600">
                Manajemen Transaksi
            </p>
            <h1 class="mt-1 text-2xl font-bold text-slate-800">
                Data Pembayaran
            </h1>
            <p class="mt-2 text-sm text-slate-500">
                Kelola pembayaran denda anggota melalui transfer bank maupun tunai.
            </p>
        </div>
    </div>

    {{-- NOTIFIKASI --}}
    @if (session('success'))
        <div class="rounded-xl border border-green-200 bg-green-50 px-5 py-3 text-sm text-green-700">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="rounded-xl border border-red-200 bg-red-50 px-5 py-3 text-sm text-red-700">
            {{ session('error') }}
        </div>
    @endif

    {{-- RINGKASAN --}}
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">

        <div class="rounded-2xl border border-slate-100 bg-white p-5 shadow-sm">
            <p class="text-sm text-slate-500">Total Transaksi</p>
            <h2 class="mt-2 text-2xl font-bold text-slate-800">
                {{ $totalPembayaran }}
            </h2>
            <p class="mt-1 text-xs text-slate-400">Seluruh transaksi pembayaran</p>
        </div>

        <div class="rounded-2xl border border-slate-100 bg-white p-5 shadow-sm">
            <p class="text-sm text-slate-500">Menunggu Verifikasi</p>
            <h2 class="mt-2 text-2xl font-bold text-amber-600">
                {{ $totalMenungguVerifikasi }}
            </h2>
            <p class="mt-1 text-xs text-slate-400">Perlu diperiksa Admin</p>
        </div>

        <div class="rounded-2xl border border-slate-100 bg-white p-5 shadow-sm">
            <p class="text-sm text-slate-500">Pembayaran Berhasil</p>
            <h2 class="mt-2 text-2xl font-bold text-green-600">
                {{ $totalBerhasil }}
            </h2>
            <p class="mt-1 text-xs text-slate-400">Transaksi telah diselesaikan</p>
        </div>

        <div class="rounded-2xl border border-slate-100 bg-white p-5 shadow-sm">
            <p class="text-sm text-slate-500">Total Uang Diterima</p>
            <h2 class="mt-2 text-xl font-bold text-slate-800">
                Rp {{ number_format($totalNominalBerhasil, 0, ',', '.') }}
            </h2>
            <p class="mt-1 text-xs text-slate-400">Akumulasi pembayaran berhasil</p>
        </div>

    </div>

    {{-- RINGKASAN PENOLAKAN --}}
    <div class="rounded-2xl border border-red-100 bg-red-50 p-5">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-semibold text-red-700">Pembayaran Ditolak</p>
                <p class="mt-1 text-xs text-red-500">
                    Anggota dapat mengajukan pembayaran ulang.
                </p>
            </div>
            <span class="text-2xl font-bold text-red-600">
                {{ $totalDitolak }}
            </span>
        </div>
    </div>

    {{-- PENCARIAN DAN FILTER --}}
    <div class="rounded-2xl border border-slate-100 bg-white p-5 shadow-sm">
        <form action="{{ route('admin.pembayaran.index') }}" method="GET"
              class="grid grid-cols-1 gap-4 md:grid-cols-3">

            <div>
                <label class="mb-2 block text-sm font-semibold text-slate-700">
                    Cari Pembayaran
                </label>
                <input
                    type="text"
                    name="cari"
                    value="{{ request('cari') }}"
                    placeholder="Nomor peminjaman, nama anggota, atau buku..."
                    class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-100"
                >
            </div>

            <div>
                <label class="mb-2 block text-sm font-semibold text-slate-700">
                    Status Pembayaran
                </label>
                <select
                    name="status"
                    class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm outline-none focus:border-blue-500"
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
                <label class="mb-2 block text-sm font-semibold text-slate-700">
                    Metode Pembayaran
                </label>
                <select
                    name="metode_pembayaran"
                    class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm outline-none focus:border-blue-500"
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
                    class="rounded-xl bg-[#101d3a] px-5 py-3 text-sm font-semibold text-white transition hover:bg-[#19396c]">
                    Cari Data
                </button>

                <a href="{{ route('admin.pembayaran.index') }}"
                    class="rounded-xl border border-slate-200 px-5 py-3 text-sm font-semibold text-slate-600 transition hover:bg-slate-50">
                    Reset
                </a>
            </div>
        </form>
    </div>

    {{-- TABEL PEMBAYARAN --}}
    <div class="overflow-hidden rounded-2xl border border-slate-100 bg-white shadow-sm">

        <div class="border-b border-slate-100 px-5 py-5">
            <h2 class="text-lg font-bold text-slate-800">
                Daftar Transaksi Pembayaran
            </h2>
            <p class="mt-1 text-sm text-slate-500">
                Informasi pembayaran denda yang dilakukan oleh anggota.
            </p>
        </div>

        <div class="w-full overflow-x-auto">
            <table class="w-full min-w-[1200px] text-left text-sm">
                <thead class="bg-slate-50 text-xs uppercase tracking-wider text-slate-500">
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

                <tbody class="divide-y divide-slate-100 text-slate-600">

                    @forelse ($daftarPembayaran as $index => $pembayaran)
                        @php
                            $denda = $pembayaran->denda;
                            $detail = $denda?->pengembalian?->detailPeminjaman;
                            $peminjaman = $detail?->peminjaman;
                            $anggota = $peminjaman?->anggota;
                            $user = $anggota?->user;

                            $status = $pembayaran->status;

                            $warnaStatus = match ($status) {
                                'Berhasil' => 'bg-green-100 text-green-700',
                                'Menunggu Verifikasi' => 'bg-amber-100 text-amber-700',
                                'Ditolak' => 'bg-red-100 text-red-700',
                                default => 'bg-slate-100 text-slate-600',
                            };
                        @endphp

                        <tr class="transition hover:bg-slate-50">

                            <td class="whitespace-nowrap px-5 py-4">
                                {{ $daftarPembayaran->firstItem() + $index }}
                            </td>

                            <td class="px-5 py-4">
                                <p class="font-semibold text-slate-700">
                                    {{ $user?->name ?? '-' }}
                                </p>
                                <p class="mt-1 text-xs text-slate-400">
                                    {{ $anggota?->nim ?? '-' }}
                                </p>
                            </td>

                            <td class="whitespace-nowrap px-5 py-4 font-semibold text-slate-700">
                                {{ $peminjaman?->nomor_peminjaman ?? '-' }}
                            </td>

                            <td class="whitespace-nowrap px-5 py-4">
                                <span class="rounded-lg bg-blue-50 px-3 py-1.5 text-xs font-semibold text-blue-700">
                                    {{ $pembayaran->metode_pembayaran }}
                                </span>
                            </td>

                            <td class="whitespace-nowrap px-5 py-4 font-bold text-slate-800">
                                Rp {{ number_format($pembayaran->jumlah_bayar, 0, ',', '.') }}
                            </td>

                            <td class="whitespace-nowrap px-5 py-4">
                                {{ $pembayaran->tanggal_pembayaran?->format('d/m/Y H:i') ?? '-' }}
                            </td>

                            <td class="whitespace-nowrap px-5 py-4">
                                <span class="rounded-full px-3 py-1.5 text-xs font-semibold {{ $warnaStatus }}">
                                    {{ $status }}
                                </span>
                            </td>

                            <td class="whitespace-nowrap px-5 py-4 text-center">
                                <a href="{{ route('admin.pembayaran.show', $pembayaran->id) }}"
                                   class="inline-flex items-center rounded-lg bg-[#101d3a] px-4 py-2 text-xs font-semibold text-white transition hover:bg-[#19396c]">
                                    Lihat Detail
                                </a>
                            </td>

                        </tr>

                    @empty
                        <tr>
                            <td colspan="8" class="px-5 py-12 text-center">
                                <div class="font-semibold text-slate-600">
                                    Belum ada transaksi pembayaran
                                </div>
                                <p class="mt-1 text-sm text-slate-400">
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
            <div class="border-t border-slate-100 px-5 py-4">
                {{ $daftarPembayaran->links() }}
            </div>
        @endif

    </div>

</div>
@endsection
