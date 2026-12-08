
@extends('layouts.app')

@section('content')
<div class="space-y-6">

    {{-- HEADER --}}
    <div class="relative overflow-hidden rounded-2xl bg-gradient-to-r from-[#091a36] via-[#10264d] to-[#1c477d] p-6 text-white shadow-lg sm:p-8">
        <div class="absolute -right-10 -top-16 h-48 w-48 rounded-full bg-white/5"></div>
        <div class="absolute -bottom-20 right-32 h-48 w-48 rounded-full bg-[#e3bd68]/10"></div>

        <div class="relative z-10">
            <p class="text-xs font-bold uppercase tracking-[2px] text-[#e3bd68]">
                Manajemen Transaksi
            </p>
            <h1 class="mt-2 text-2xl font-bold sm:text-3xl">
                Pengembalian Buku
            </h1>
            <p class="mt-2 max-w-2xl text-sm leading-relaxed text-blue-100">
                Kelola dan pantau seluruh proses pengembalian buku anggota Perpustakaan Digital Universitas Prabumulih.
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
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">

        <div class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-[#10264d] to-[#1c477d] p-5 text-white shadow-md">
            <div class="absolute -right-5 -top-5 h-24 w-24 rounded-full bg-white/5"></div>
            <div class="relative flex items-center justify-between gap-4">
                <div>
                    <p class="text-sm font-medium text-blue-100">Belum Dikembalikan</p>
                    <h2 class="mt-3 text-3xl font-bold">
                        {{ number_format($totalSedangDipinjam) }}
                    </h2>
                    <p class="mt-2 text-xs text-blue-200">
                        Buku masih berada pada anggota
                    </p>
                </div>
                <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-white/10 text-2xl">
                    📚
                </div>
            </div>
        </div>

        <div class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-[#10264d] to-[#2864ad] p-5 text-white shadow-md">
            <div class="absolute -right-5 -top-5 h-24 w-24 rounded-full bg-[#e3bd68]/10"></div>
            <div class="relative flex items-center justify-between gap-4">
                <div>
                    <p class="text-sm font-medium text-blue-100">Sudah Dikembalikan</p>
                    <h2 class="mt-3 text-3xl font-bold">
                        {{ number_format($totalSudahDikembalikan) }}
                    </h2>
                    <p class="mt-2 text-xs text-blue-200">
                        Buku sudah memiliki catatan pengembalian
                    </p>
                </div>
                <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-white/10 text-2xl">
                    ✓
                </div>
            </div>
        </div>

    </div>

    {{-- DAFTAR PENGEMBALIAN --}}
    <div class="overflow-hidden rounded-2xl border border-blue-100 bg-white shadow-sm">

        {{-- HEADER TABEL DAN FILTER --}}
        <div class="border-b border-blue-100 bg-[#eaf2ff] p-5 sm:p-6">
            <div class="flex flex-col justify-between gap-4 xl:flex-row xl:items-center">

                <div>
                    <h2 class="text-lg font-bold text-[#10264d]">
                        Daftar Pengembalian Buku
                    </h2>
                    <p class="mt-1 text-sm text-slate-600">
                        Menampilkan buku yang masih dipinjam maupun sudah dikembalikan.
                    </p>
                </div>

                <form action="{{ route('admin.pengembalian.index') }}"
                      method="GET"
                      class="flex w-full flex-col gap-2 sm:flex-row xl:w-auto">

                    <input
                        type="text"
                        name="cari"
                        value="{{ request('cari') }}"
                        placeholder="Cari nomor, anggota, atau judul buku..."
                        class="w-full rounded-xl border border-blue-200 bg-white px-4 py-2.5 text-sm text-slate-700 outline-none transition placeholder:text-slate-400 focus:border-[#2864ad] focus:ring-2 focus:ring-blue-100 sm:w-64"
                    >

                    <select
                        name="status_pengembalian"
                        class="w-full rounded-xl border border-blue-200 bg-white px-3 py-2.5 text-sm text-slate-700 outline-none transition focus:border-[#2864ad] focus:ring-2 focus:ring-blue-100 sm:w-44"
                    >
                        <option value="">Semua Status</option>
                        <option value="belum" @selected(request('status_pengembalian') === 'belum')>
                            Belum Dikembalikan
                        </option>
                        <option value="sudah" @selected(request('status_pengembalian') === 'sudah')>
                            Sudah Dikembalikan
                        </option>
                    </select>

                    <button
                        type="submit"
                        class="inline-flex items-center justify-center gap-2 rounded-xl bg-[#10264d] px-5 py-2.5 text-sm font-bold text-white shadow-sm transition hover:bg-[#1c477d]"
                    >
                        <svg xmlns="http://www.w3.org/2000/svg"
                             class="h-4 w-4"
                             fill="none"
                             viewBox="0 0 24 24"
                             stroke="currentColor">
                            <path stroke-linecap="round"
                                  stroke-linejoin="round"
                                  stroke-width="2"
                                  d="M21 21l-4.35-4.35m1.85-5.15a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                        Cari
                    </button>

                    @if (request()->hasAny(['cari', 'status_pengembalian']))
                        <a
                            href="{{ route('admin.pengembalian.index') }}"
                            class="inline-flex items-center justify-center rounded-xl border border-blue-200 bg-white px-5 py-2.5 text-sm font-semibold text-[#10264d] transition hover:bg-blue-50"
                        >
                            Reset
                        </a>
                    @endif

                </form>
            </div>
        </div>

        {{-- TABEL --}}
        <div class="w-full overflow-x-auto">
            <table class="w-full min-w-[1500px] text-left text-sm">

                <thead class="bg-[#10264d] text-xs uppercase tracking-wider text-white">
                    <tr>
                        <th class="whitespace-nowrap px-5 py-4 font-semibold">No.</th>
                        <th class="whitespace-nowrap px-5 py-4 font-semibold">Nomor Peminjaman</th>
                        <th class="whitespace-nowrap px-5 py-4 font-semibold">Anggota</th>
                        <th class="whitespace-nowrap px-5 py-4 font-semibold">Buku</th>
                        <th class="whitespace-nowrap px-5 py-4 font-semibold">Jatuh Tempo</th>
                        <th class="whitespace-nowrap px-5 py-4 font-semibold">Pengembalian</th>
                        <th class="whitespace-nowrap px-5 py-4 font-semibold">Status</th>
                        <th class="whitespace-nowrap px-5 py-4 font-semibold">Kondisi</th>
                        <th class="whitespace-nowrap px-5 py-4 font-semibold">Denda</th>
                        <th class="whitespace-nowrap px-5 py-4 text-center font-semibold">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-blue-50">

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

                        <tr class="transition hover:bg-[#f3f7ff]">

                            {{-- NOMOR --}}
                            <td class="whitespace-nowrap px-5 py-4 font-medium text-slate-500">
                                {{ $daftarPengembalian->firstItem() + $index }}
                            </td>

                            {{-- NOMOR PEMINJAMAN --}}
                            <td class="whitespace-nowrap px-5 py-4">
                                <p class="font-bold text-[#10264d]">
                                    {{ $detail->peminjaman->nomor_peminjaman }}
                                </p>
                            </td>

                            {{-- ANGGOTA --}}
                            <td class="px-5 py-4">
                                <p class="whitespace-nowrap font-semibold text-[#10264d]">
                                    {{ $detail->peminjaman->anggota->user->name ?? '-' }}
                                </p>
                                <p class="mt-1 whitespace-nowrap text-xs text-slate-500">
                                    NIM: {{ $detail->peminjaman->anggota->nim ?? '-' }}
                                </p>
                            </td>

                            {{-- BUKU --}}
                            <td class="px-5 py-4">
                                <p class="whitespace-nowrap font-semibold text-[#10264d]">
                                    {{ $detail->buku->judul ?? '-' }}
                                </p>
                                <p class="mt-1 whitespace-nowrap text-xs text-slate-500">
                                    Kode: {{ $detail->buku->kode_buku ?? '-' }}
                                </p>
                            </td>

                            {{-- JATUH TEMPO --}}
                            <td class="whitespace-nowrap px-5 py-4 text-slate-600">
                                {{ $jatuhTempo
                                    ? \Carbon\Carbon::parse($jatuhTempo)->translatedFormat('d F Y')
                                    : '-' }}
                            </td>

                            {{-- TANGGAL PENGEMBALIAN --}}
                            <td class="whitespace-nowrap px-5 py-4 text-slate-600">
                                {{ $pengembalian?->tanggal_pengembalian
                                    ? $pengembalian->tanggal_pengembalian->translatedFormat('d F Y')
                                    : '-' }}
                            </td>

                            {{-- STATUS --}}
                            <td class="whitespace-nowrap px-5 py-4">
                                @if ($pengembalian)
                                    <span class="inline-flex rounded-full bg-emerald-100 px-3 py-1.5 text-xs font-bold text-emerald-700">
                                        Sudah Dikembalikan
                                    </span>
                                @else
                                    <span class="inline-flex rounded-full bg-blue-100 px-3 py-1.5 text-xs font-bold text-blue-800">
                                        Belum Dikembalikan
                                    </span>
                                @endif

                                @if ($hariTerlambat > 0)
                                    <p class="mt-1 text-xs font-semibold text-red-600">
                                        Terlambat {{ $hariTerlambat }} hari
                                    </p>
                                @endif
                            </td>

                            {{-- KONDISI --}}
                            <td class="whitespace-nowrap px-5 py-4">
                                @if ($pengembalian)
                                    @if ($pengembalian->kondisi_buku === 'Baik')
                                        <span class="inline-flex rounded-full bg-emerald-100 px-3 py-1 text-xs font-bold text-emerald-700">
                                            Baik
                                        </span>
                                    @elseif ($pengembalian->kondisi_buku === 'Rusak')
                                        <span class="inline-flex rounded-full bg-amber-100 px-3 py-1 text-xs font-bold text-amber-800">
                                            Rusak
                                        </span>
                                    @else
                                        <span class="inline-flex rounded-full bg-red-100 px-3 py-1 text-xs font-bold text-red-700">
                                            Hilang
                                        </span>
                                    @endif
                                @else
                                    <span class="text-xs text-slate-400">
                                        Belum diperiksa
                                    </span>
                                @endif
                            </td>

                            {{-- DENDA --}}
                            <td class="whitespace-nowrap px-5 py-4">
                                @if ($denda)
                                    <p class="font-bold text-red-600">
                                        Rp{{ number_format($denda->jumlah_denda, 0, ',', '.') }}
                                    </p>
                                    <p class="mt-1 text-xs text-slate-500">
                                        {{ $denda->status_pembayaran }}
                                    </p>
                                @elseif ($pengembalian)
                                    <span class="text-sm font-medium text-emerald-600">
                                        Tidak ada
                                    </span>
                                @else
                                    <span class="text-xs text-slate-500">
                                        {{ $hariTerlambat > 0
                                            ? 'Perkiraan Rp' . number_format($hariTerlambat * 5000, 0, ',', '.')
                                            : '-' }}
                                    </span>
                                @endif
                            </td>

                            {{-- AKSI --}}
                            <td class="whitespace-nowrap px-5 py-4 text-center">
                                @if (!$pengembalian)
                                    <a
                                        href="{{ route('admin.pengembalian.show', $detail->id) }}"
                                        class="inline-flex items-center justify-center gap-2 rounded-lg bg-[#10264d] px-4 py-2.5 text-xs font-bold text-white shadow-sm transition hover:bg-[#1c477d]"
                                    >
                                        <svg xmlns="http://www.w3.org/2000/svg"
                                             class="h-4 w-4"
                                             fill="none"
                                             viewBox="0 0 24 24"
                                             stroke="currentColor">
                                            <path stroke-linecap="round"
                                                  stroke-linejoin="round"
                                                  stroke-width="2"
                                                  d="M12 4v16m8-8H4"/>
                                        </svg>
                                        Proses
                                    </a>
                                @else
                                    <a
                                        href="{{ route('admin.pengembalian.show', $detail->id) }}"
                                        class="inline-flex items-center justify-center gap-2 rounded-lg border border-blue-200 bg-blue-50 px-4 py-2.5 text-xs font-bold text-[#10264d] transition hover:bg-blue-100"
                                    >
                                        <svg xmlns="http://www.w3.org/2000/svg"
                                             class="h-4 w-4"
                                             fill="none"
                                             viewBox="0 0 24 24"
                                             stroke="currentColor">
                                            <path stroke-linecap="round"
                                                  stroke-linejoin="round"
                                                  stroke-width="2"
                                                  d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                            <path stroke-linecap="round"
                                                  stroke-linejoin="round"
                                                  stroke-width="2"
                                                  d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                        </svg>
                                        Lihat Detail
                                    </a>
                                @endif
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="10" class="px-5 py-14 text-center">
                                <div class="mx-auto flex max-w-sm flex-col items-center">
                                    <div class="flex h-16 w-16 items-center justify-center rounded-2xl bg-[#eaf2ff] text-3xl">
                                        📚
                                    </div>
                                    <p class="mt-4 font-bold text-[#10264d]">
                                        Belum Ada Data Pengembalian
                                    </p>
                                    <p class="mt-1 text-sm text-slate-500">
                                        Data buku yang dipinjam dan dikembalikan akan muncul di halaman ini.
                                    </p>
                                </div>
                            </td>
                        </tr>

                    @endforelse

                </tbody>
            </table>
        </div>

        {{-- PETUNJUK SCROLL --}}
        <div class="flex items-center justify-center gap-2 border-t border-blue-100 bg-[#f3f7ff] px-4 py-3 text-xs text-slate-500">
            <span>←</span>
            <span>Geser tabel ke kanan atau kiri untuk melihat seluruh informasi</span>
            <span>→</span>
        </div>

        {{-- PAGINATION --}}
        @if ($daftarPengembalian->hasPages())
            <div class="border-t border-blue-100 bg-[#f3f7ff] p-5">
                {{ $daftarPengembalian->links() }}
            </div>
        @endif

    </div>

</div>
@endsection
