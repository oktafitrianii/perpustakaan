
@extends('layouts.app')

@section('content')
<div class="space-y-7">

    {{-- HEADER --}}
    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
        <div>
            <p class="text-sm font-semibold uppercase tracking-[2px] text-blue-700">
                Manajemen Transaksi
            </p>
            <h1 class="mt-1 text-2xl font-bold text-slate-800">
                Pengembalian Buku
            </h1>
            <p class="mt-2 text-sm text-slate-500">
                Kelola dan pantau seluruh proses pengembalian buku anggota.
            </p>
        </div>
    </div>

    {{-- NOTIFIKASI --}}
    @if (session('success'))
        <div class="rounded-xl border border-emerald-200 bg-emerald-50 px-5 py-4 text-sm font-medium text-emerald-700">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="rounded-xl border border-red-200 bg-red-50 px-5 py-4 text-sm font-medium text-red-700">
            {{ session('error') }}
        </div>
    @endif

    {{-- RINGKASAN --}}
    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">

        <div class="rounded-2xl border border-blue-100 bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-slate-500">Belum Dikembalikan</p>
                    <h2 class="mt-2 text-3xl font-bold text-blue-800">
                        {{ number_format($totalSedangDipinjam) }}
                    </h2>
                    <p class="mt-1 text-xs text-slate-400">
                        Buku masih berada pada anggota
                    </p>
                </div>
                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-blue-50 text-2xl">
                    📚
                </div>
            </div>
        </div>

        <div class="rounded-2xl border border-emerald-100 bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-slate-500">Sudah Dikembalikan</p>
                    <h2 class="mt-2 text-3xl font-bold text-emerald-700">
                        {{ number_format($totalSudahDikembalikan) }}
                    </h2>
                    <p class="mt-1 text-xs text-slate-400">
                        Buku sudah memiliki catatan pengembalian
                    </p>
                </div>
                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-emerald-50 text-2xl">
                    ✓
                </div>
            </div>
        </div>

    </div>

    {{-- DAFTAR PENGEMBALIAN --}}
    <div class="rounded-2xl border border-slate-200 bg-white shadow-sm">

        <div class="border-b border-slate-100 p-5 sm:p-6">
            <div class="flex flex-col justify-between gap-4 lg:flex-row lg:items-center">
                <div>
                    <h2 class="text-lg font-bold text-slate-800">
                        Daftar Pengembalian Buku
                    </h2>
                    <p class="mt-1 text-sm text-slate-500">
                        Menampilkan buku yang masih dipinjam maupun sudah dikembalikan.
                    </p>
                </div>

                <form action="{{ route('admin.pengembalian.index') }}"
                      method="GET"
                      class="flex w-full flex-col gap-2 sm:flex-row lg:w-auto">

                    <input
                        type="text"
                        name="cari"
                        value="{{ request('cari') }}"
                        placeholder="Cari nomor, anggota, atau judul buku..."
                        class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm outline-none focus:border-blue-500 sm:w-64"
                    >

                    <select
                        name="status_pengembalian"
                        class="w-full rounded-xl border border-slate-300 px-3 py-2.5 text-sm outline-none focus:border-blue-500 sm:w-44"
                    >
                        <option value="">Semua Status</option>
                        <option value="belum" @selected(request('status_pengembalian') === 'belum')>
                            Belum Dikembalikan
                        </option>
                        <option value="sudah" @selected(request('status_pengembalian') === 'sudah')>
                            Sudah Dikembalikan
                        </option>
                    </select>

                    <button type="submit"
                        class="rounded-xl bg-[#101d3a] px-5 py-2.5 text-sm font-bold text-white hover:bg-[#19396c]">
                        Cari
                    </button>

                    @if (request()->hasAny(['cari', 'status_pengembalian']))
                        <a href="{{ route('admin.pengembalian.index') }}"
                           class="rounded-xl border border-slate-300 px-5 py-2.5 text-center text-sm font-semibold text-slate-600 hover:bg-slate-50">
                            Reset
                        </a>
                    @endif
                </form>
            </div>
        </div>

        {{-- AREA TABEL: SCROLL HORIZONTAL --}}
        <div
            style="display:block; width:100%; max-width:100%; overflow-x:scroll; overflow-y:hidden; -webkit-overflow-scrolling:touch;"
            class="border-b border-slate-100"
        >
            <table
                class="text-left text-sm"
                style="width:1600px; min-width:1600px; table-layout:auto;"
            >

                <thead class="bg-slate-50 text-xs uppercase tracking-wider text-slate-500">
                    <tr>
                        <th class="whitespace-nowrap px-5 py-4">No.</th>
                        <th class="whitespace-nowrap px-5 py-4">Nomor Peminjaman</th>
                        <th class="whitespace-nowrap px-5 py-4">Anggota</th>
                        <th class="whitespace-nowrap px-5 py-4">Buku</th>
                        <th class="whitespace-nowrap px-5 py-4">Jatuh Tempo</th>
                        <th class="whitespace-nowrap px-5 py-4">Pengembalian</th>
                        <th class="whitespace-nowrap px-5 py-4">Status</th>
                        <th class="whitespace-nowrap px-5 py-4">Kondisi</th>
                        <th class="whitespace-nowrap px-5 py-4">Denda</th>
                        <th class="whitespace-nowrap px-5 py-4 text-center">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100">
                    @forelse ($daftarPengembalian as $index => $detail)

                        @php
                            $pengembalian = $detail->pengembalian;
                            $jatuhTempo = $detail->peminjaman->tanggal_jatuh_tempo;

                            $hariTerlambat = $pengembalian
                                ? (int) $pengembalian->terlambat_hari
                                : ($jatuhTempo
                                    ? max(0, (int) \Carbon\Carbon::parse($jatuhTempo)
                                        ->startOfDay()
                                        ->diffInDays(now()->startOfDay(), false))
                                    : 0);

                            $denda = $pengembalian?->denda;
                        @endphp

                        <tr class="transition hover:bg-slate-50/70">

                            <td class="whitespace-nowrap px-5 py-4 font-medium text-slate-500">
                                {{ $daftarPengembalian->firstItem() + $index }}
                            </td>

                            <td class="whitespace-nowrap px-5 py-4">
                                <span class="font-bold text-blue-800">
                                    {{ $detail->peminjaman->nomor_peminjaman }}
                                </span>
                            </td>

                            <td class="px-5 py-4">
                                <p class="whitespace-nowrap font-semibold text-slate-800">
                                    {{ $detail->peminjaman->anggota->user->name ?? '-' }}
                                </p>
                                <p class="mt-1 whitespace-nowrap text-xs text-slate-500">
                                    NIM: {{ $detail->peminjaman->anggota->nim ?? '-' }}
                                </p>
                            </td>

                            <td class="px-5 py-4">
                                <p class="whitespace-nowrap font-semibold text-slate-800">
                                    {{ $detail->buku->judul ?? '-' }}
                                </p>
                                <p class="mt-1 whitespace-nowrap text-xs text-slate-500">
                                    Kode: {{ $detail->buku->kode_buku ?? '-' }}
                                </p>
                            </td>

                            <td class="whitespace-nowrap px-5 py-4 text-slate-600">
                                {{ $jatuhTempo
                                    ? \Carbon\Carbon::parse($jatuhTempo)->translatedFormat('d F Y')
                                    : '-' }}
                            </td>

                            <td class="whitespace-nowrap px-5 py-4 text-slate-600">
                                {{ $pengembalian?->tanggal_pengembalian
                                    ? $pengembalian->tanggal_pengembalian->translatedFormat('d F Y')
                                    : '-' }}
                            </td>

                            <td class="whitespace-nowrap px-5 py-4">
                                @if ($pengembalian)
                                    <span class="inline-flex rounded-full bg-emerald-100 px-3 py-1 text-xs font-bold text-emerald-700">
                                        Sudah Dikembalikan
                                    </span>
                                @else
                                    <span class="inline-flex rounded-full bg-blue-100 px-3 py-1 text-xs font-bold text-blue-700">
                                        Belum Dikembalikan
                                    </span>
                                @endif

                                @if ($hariTerlambat > 0)
                                    <p class="mt-1 text-xs font-semibold text-red-600">
                                        Terlambat {{ $hariTerlambat }} hari
                                    </p>
                                @endif
                            </td>

                            <td class="whitespace-nowrap px-5 py-4">
                                @if ($pengembalian)
                                    @if ($pengembalian->kondisi_buku === 'Baik')
                                        <span class="rounded-full bg-emerald-100 px-3 py-1 text-xs font-bold text-emerald-700">Baik</span>
                                    @elseif ($pengembalian->kondisi_buku === 'Rusak')
                                        <span class="rounded-full bg-amber-100 px-3 py-1 text-xs font-bold text-amber-700">Rusak</span>
                                    @else
                                        <span class="rounded-full bg-red-100 px-3 py-1 text-xs font-bold text-red-700">Hilang</span>
                                    @endif
                                @else
                                    <span class="text-slate-400">Belum diperiksa</span>
                                @endif
                            </td>

                            <td class="whitespace-nowrap px-5 py-4">
                                @if ($denda)
                                    <p class="font-bold text-red-600">
                                        Rp{{ number_format($denda->jumlah_denda, 0, ',', '.') }}
                                    </p>
                                    <p class="mt-1 text-xs text-slate-500">
                                        {{ $denda->status_pembayaran }}
                                    </p>
                                @elseif ($pengembalian)
                                    <span class="text-sm text-emerald-600">Tidak ada</span>
                                @else
                                    <span class="text-slate-400">
                                        {{ $hariTerlambat > 0
                                            ? 'Perkiraan Rp' . number_format($hariTerlambat * 5000, 0, ',', '.')
                                            : '-' }}
                                    </span>
                                @endif
                            </td>

                            {{-- KOLOM AKSI --}}
                            <td class="whitespace-nowrap px-5 py-4 text-center">

                                @if (!$pengembalian)
                                    <a
                                        href="{{ route('admin.pengembalian.show', $detail->id) }}"
                                        class="inline-flex items-center justify-center rounded-xl px-4 py-2 text-xs font-bold text-white transition hover:opacity-90"
                                        style="background-color:#19396c;"
                                    >
                                        Proses
                                    </a>
                                @else
                                    <a
                                        href="{{ route('admin.pengembalian.show', $detail->id) }}"
                                        class="inline-flex items-center justify-center whitespace-nowrap rounded-xl border border-blue-200 px-4 py-2 text-xs font-bold text-blue-800 transition hover:bg-blue-50"
                                    >
                                        Lihat Detail
                                    </a>
                                @endif

                            </td>

                        </tr>

                    @empty
                        <tr>
                            <td colspan="10" class="px-5 py-14 text-center">
                                <div class="text-4xl">📚</div>
                                <p class="mt-3 font-semibold text-slate-700">
                                    Belum ada data pengembalian buku.
                                </p>
                                <p class="mt-1 text-sm text-slate-400">
                                    Data buku yang dipinjam dan dikembalikan akan muncul di sini.
                                </p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>
        </div>

        {{-- PETUNJUK SCROLL --}}
        <div class="flex items-center justify-center gap-2 border-b border-slate-100 bg-slate-50 px-4 py-3 text-xs text-slate-500">
            <span>←</span>
            <span>Geser scrollbar di bawah tabel ke kanan untuk melihat kolom Aksi</span>
            <span>→</span>
        </div>

        {{-- PAGINATION --}}
        @if ($daftarPengembalian->hasPages())
            <div class="border-t border-slate-100 px-5 py-4">
                {{ $daftarPengembalian->links() }}
            </div>
        @endif

    </div>
</div>
@endsection
