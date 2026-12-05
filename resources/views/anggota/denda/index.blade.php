
@extends('layouts.app')

@section('content')
<div class="space-y-7">

    {{-- HEADER --}}
    <div>
        <p class="text-sm font-semibold uppercase tracking-[2px] text-blue-600">
            Layanan Anggota
        </p>
        <h1 class="mt-1 text-2xl font-bold text-slate-800">
            Denda Saya
        </h1>
        <p class="mt-2 text-sm text-slate-500">
            Informasi denda dan status pembayaran keterlambatan pengembalian buku.
        </p>
    </div>

    {{-- RINGKASAN --}}
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">

        <div class="rounded-2xl border border-slate-100 bg-white p-5 shadow-sm">
            <p class="text-sm text-slate-500">Total Denda</p>
            <h2 class="mt-2 text-2xl font-bold text-slate-800">
                Rp {{ number_format($totalDenda, 0, ',', '.') }}
            </h2>
            <p class="mt-1 text-xs text-slate-400">Akumulasi seluruh denda</p>
        </div>

        <div class="rounded-2xl border border-slate-100 bg-white p-5 shadow-sm">
            <p class="text-sm text-slate-500">Belum Dibayar</p>
            <h2 class="mt-2 text-2xl font-bold text-red-600">
                {{ $totalBelumDibayar }}
            </h2>
            <p class="mt-1 text-xs text-slate-400">Menunggu pembayaran</p>
        </div>

        <div class="rounded-2xl border border-slate-100 bg-white p-5 shadow-sm">
            <p class="text-sm text-slate-500">Menunggu Verifikasi</p>
            <h2 class="mt-2 text-2xl font-bold text-amber-600">
                {{ $totalMenungguVerifikasi }}
            </h2>
            <p class="mt-1 text-xs text-slate-400">Pembayaran sedang diperiksa</p>
        </div>

        <div class="rounded-2xl border border-slate-100 bg-white p-5 shadow-sm">
            <p class="text-sm text-slate-500">Sudah Dibayar</p>
            <h2 class="mt-2 text-2xl font-bold text-green-600">
                {{ $totalSudahDibayar }}
            </h2>
            <p class="mt-1 text-xs text-slate-400">Pembayaran berhasil</p>
        </div>

    </div>

    {{-- FILTER --}}
    <div class="rounded-2xl border border-slate-100 bg-white p-5 shadow-sm">
        <form action="{{ route('anggota.denda.index') }}" method="GET"
              class="flex flex-col gap-3 sm:flex-row sm:items-end">

            <div class="w-full sm:max-w-xs">
                <label class="mb-2 block text-sm font-semibold text-slate-700">
                    Status Pembayaran
                </label>

                <select name="status_pembayaran"
                    class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm outline-none focus:border-blue-500">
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

            <div class="flex gap-2">
                <button type="submit"
                    class="rounded-xl bg-[#101d3a] px-5 py-3 text-sm font-semibold text-white hover:bg-[#19396c]">
                    Terapkan
                </button>

                <a href="{{ route('anggota.denda.index') }}"
                    class="rounded-xl border border-slate-200 px-5 py-3 text-sm font-semibold text-slate-600 hover:bg-slate-50">
                    Reset
                </a>
            </div>
        </form>
    </div>

    {{-- DAFTAR DENDA --}}
    <div class="overflow-hidden rounded-2xl border border-slate-100 bg-white shadow-sm">

        <div class="border-b border-slate-100 px-5 py-5">
            <h2 class="text-lg font-bold text-slate-800">Riwayat Denda</h2>
            <p class="mt-1 text-sm text-slate-500">
                Daftar denda yang tercatat atas peminjaman buku kamu.
            </p>
        </div>

        <div class="w-full overflow-x-auto">
            <table class="w-full min-w-[850px] text-left text-sm">
                <thead class="bg-slate-50 text-xs uppercase tracking-wider text-slate-500">
                    <tr>
                        <th class="px-5 py-4">No.</th>
                        <th class="px-5 py-4">Nomor Peminjaman</th>
                        <th class="px-5 py-4">Judul Buku</th>
                        <th class="px-5 py-4">Terlambat</th>
                        <th class="px-5 py-4">Jumlah Denda</th>
                        <th class="px-5 py-4">Status</th>
                        <th class="px-5 py-4 text-center">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100 text-slate-600">

                    @forelse ($daftarDenda as $index => $denda)
                        @php
                            $detail = $denda->pengembalian?->detailPeminjaman;
                            $peminjaman = $detail?->peminjaman;
                            $buku = $detail?->buku;

                            $warnaStatus = match ($denda->status_pembayaran) {
                                'Sudah Dibayar' => 'bg-green-100 text-green-700',
                                'Menunggu Verifikasi' => 'bg-amber-100 text-amber-700',
                                'Ditolak' => 'bg-red-100 text-red-700',
                                default => 'bg-slate-100 text-slate-600',
                            };
                        @endphp

                        <tr class="hover:bg-slate-50">
                            <td class="whitespace-nowrap px-5 py-4">
                                {{ $daftarDenda->firstItem() + $index }}
                            </td>

                            <td class="whitespace-nowrap px-5 py-4 font-semibold text-slate-700">
                                {{ $peminjaman?->nomor_peminjaman ?? '-' }}
                            </td>

                            <td class="px-5 py-4">
                                <p class="font-medium text-slate-700">
                                    {{ $buku?->judul ?? '-' }}
                                </p>
                                <p class="mt-1 text-xs text-slate-400">
                                    {{ $buku?->kode_buku ?? '-' }}
                                </p>
                            </td>

                            <td class="whitespace-nowrap px-5 py-4">
                                {{ $denda->jumlah_hari }} hari
                            </td>

                            <td class="whitespace-nowrap px-5 py-4 font-bold text-slate-800">
                                Rp {{ number_format($denda->jumlah_denda, 0, ',', '.') }}
                            </td>

                            <td class="whitespace-nowrap px-5 py-4">
                                <span class="rounded-full px-3 py-1.5 text-xs font-semibold {{ $warnaStatus }}">
                                    {{ $denda->status_pembayaran }}
                                </span>
                            </td>

                            <td class="whitespace-nowrap px-5 py-4 text-center">
                                <a href="{{ route('anggota.denda.show', $denda->id) }}"
                                    class="inline-flex rounded-lg bg-[#101d3a] px-4 py-2 text-xs font-semibold text-white transition hover:bg-[#19396c]">
                                    Detail
                                </a>
                            </td>
                        </tr>

                    @empty
                        <tr>
                            <td colspan="7" class="px-5 py-14 text-center">
                                <div class="mx-auto mb-3 flex h-14 w-14 items-center justify-center rounded-full bg-blue-50 text-blue-600">
                                    <span class="text-2xl">✓</span>
                                </div>

                                <p class="font-semibold text-slate-700">
                                    Belum Ada Denda
                                </p>

                                <p class="mt-1 text-sm text-slate-400">
                                    Saat ini kamu tidak memiliki catatan denda keterlambatan pengembalian buku.
                                </p>
                            </td>
                        </tr>
                    @endforelse

                </tbody>
            </table>
        </div>

        @if ($daftarDenda->hasPages())
            <div class="border-t border-slate-100 px-5 py-4">
                {{ $daftarDenda->links() }}
            </div>
        @endif

    </div>

</div>
@endsection
