
@extends('layouts.app')

@section('content')
<div class="space-y-6">

    {{-- Header --}}
    <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-slate-800">
                Peminjaman Saya
            </h1>
            <p class="mt-1 text-sm text-slate-500">
                Pantau buku yang telah disetujui dan sedang kamu pinjam.
            </p>
        </div>

        <a href="{{ route('anggota.riwayat.index') }}"
            class="inline-flex items-center justify-center rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 shadow-sm hover:bg-slate-50">
            Lihat Riwayat Peminjaman
        </a>
    </div>

    {{-- Statistik --}}
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">

        <div class="rounded-2xl border border-blue-100 bg-white p-5 shadow-sm">
            <p class="text-sm font-medium text-slate-500">
                Total Peminjaman Aktif
            </p>
            <p class="mt-2 text-3xl font-bold text-blue-700">
                {{ $totalPeminjaman }}
            </p>
        </div>

        <div class="rounded-2xl border border-amber-100 bg-white p-5 shadow-sm">
            <p class="text-sm font-medium text-slate-500">
                Menunggu Diambil
            </p>
            <p class="mt-2 text-3xl font-bold text-amber-600">
                {{ $menungguDiambil }}
            </p>
        </div>

        <div class="rounded-2xl border border-emerald-100 bg-white p-5 shadow-sm">
            <p class="text-sm font-medium text-slate-500">
                Sedang Dipinjam
            </p>
            <p class="mt-2 text-3xl font-bold text-emerald-600">
                {{ $sedangDipinjam }}
            </p>
        </div>

    </div>

    {{-- Pencarian dan Filter --}}
    <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
        <form method="GET" action="{{ route('anggota.peminjaman.index') }}"
            class="grid grid-cols-1 gap-3 md:grid-cols-3">

            <div class="md:col-span-2">
                <label class="mb-1.5 block text-sm font-semibold text-slate-700">
                    Cari Peminjaman
                </label>
                <input
                    type="text"
                    name="cari"
                    value="{{ request('cari') }}"
                    placeholder="Nomor peminjaman, judul, atau kode buku..."
                    class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-blue-500 focus:ring-blue-500">
            </div>

            <div>
                <label class="mb-1.5 block text-sm font-semibold text-slate-700">
                    Status
                </label>
                <select
                    name="status"
                    class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-blue-500 focus:ring-blue-500">
                    <option value="">Semua Status</option>
                    <option value="Disetujui" @selected(request('status') === 'Disetujui')>
                        Disetujui - Menunggu Diambil
                    </option>
                    <option value="Sedang Dipinjam" @selected(request('status') === 'Sedang Dipinjam')>
                        Sedang Dipinjam
                    </option>
                </select>
            </div>

            <div class="flex flex-wrap gap-2 md:col-span-3">
                <button type="submit"
                    class="rounded-xl bg-blue-900 px-5 py-2.5 text-sm font-semibold text-white hover:bg-blue-800">
                    Cari Data
                </button>

                <a href="{{ route('anggota.peminjaman.index') }}"
                    class="rounded-xl border border-slate-300 bg-white px-5 py-2.5 text-sm font-semibold text-slate-600 hover:bg-slate-50">
                    Reset
                </a>
            </div>
        </form>
    </div>

    {{-- Daftar Peminjaman --}}
    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

        <div class="border-b border-slate-200 px-5 py-4">
            <h2 class="font-bold text-slate-800">
                Daftar Peminjaman Aktif
            </h2>
            <p class="mt-1 text-sm text-slate-500">
                Daftar transaksi yang sudah disetujui Admin.
            </p>
        </div>

        <div class="space-y-4 p-5">

            @forelse($peminjaman as $item)

                <div class="rounded-xl border border-slate-200 p-4 transition hover:border-blue-200">

                    <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">

                        <div>
                            <p class="text-xs font-medium uppercase tracking-wide text-slate-400">
                                Nomor Peminjaman
                            </p>
                            <p class="mt-1 font-bold text-slate-800">
                                {{ $item->nomor_peminjaman }}
                            </p>
                            <p class="mt-1 text-xs text-slate-500">
                                Diajukan {{ $item->created_at->format('d/m/Y H:i') }}
                            </p>
                        </div>

                        @if($item->status === 'Disetujui')
                            <span class="inline-flex w-fit rounded-full bg-amber-100 px-3 py-1.5 text-xs font-semibold text-amber-700">
                                Menunggu Diambil
                            </span>
                        @elseif($item->status === 'Sedang Dipinjam')
                            <span class="inline-flex w-fit rounded-full bg-emerald-100 px-3 py-1.5 text-xs font-semibold text-emerald-700">
                                Sedang Dipinjam
                            </span>
                        @endif

                    </div>

                    <div class="mt-4 border-t border-slate-100 pt-4">
                        <p class="mb-3 text-sm font-semibold text-slate-700">
                            Buku dalam transaksi
                        </p>

                        <div class="space-y-3">
                            @foreach($item->detailPeminjaman as $detail)
                                <div class="flex items-start gap-3 rounded-lg bg-slate-50 p-3">

                                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-blue-100 text-lg text-blue-800">
                                        ▤
                                    </div>

                                    <div class="min-w-0">
                                        <p class="font-semibold text-slate-800">
                                            {{ $detail->buku->judul ?? 'Buku tidak ditemukan' }}
                                        </p>
                                        <p class="mt-1 text-xs text-slate-500">
                                            Kode Buku:
                                            {{ $detail->buku->kode_buku ?? '-' }}
                                        </p>
                                    </div>

                                </div>
                            @endforeach
                        </div>
                    </div>

                </div>

            @empty

                <div class="py-12 text-center">
                    <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-slate-100 text-3xl text-slate-400">
                        ▤
                    </div>

                    <h3 class="mt-4 font-bold text-slate-700">
                        Belum Ada Peminjaman Aktif
                    </h3>

                    <p class="mx-auto mt-2 max-w-md text-sm text-slate-500">
                        Peminjaman yang sudah disetujui Admin atau sedang kamu pinjam akan muncul di halaman ini.
                    </p>

                    <a href="{{ route('anggota.katalog.index') }}"
                        class="mt-5 inline-flex rounded-xl bg-blue-900 px-5 py-2.5 text-sm font-semibold text-white hover:bg-blue-800">
                        Lihat Katalog Buku
                    </a>
                </div>

            @endforelse

        </div>

        @if($peminjaman->hasPages())
            <div class="border-t border-slate-200 px-5 py-4">
                {{ $peminjaman->links() }}
            </div>
        @endif

    </div>

</div>
@endsection
