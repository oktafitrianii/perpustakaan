
@extends('layouts.app')

@section('content')
<div class="space-y-7">

    {{-- HEADER HALAMAN --}}

    <div>
        <p class="text-sm font-semibold uppercase tracking-[2px] text-[#b08b4a]">
            Layanan Anggota
        </p>

        <h1 class="mt-2 text-3xl font-extrabold text-[#101d3a]">
            Keranjang Peminjaman
        </h1>

        <p class="mt-2 text-sm text-slate-500">
            Periksa kembali buku yang ingin kamu ajukan untuk dipinjam.
        </p>
    </div>

    {{-- NOTIFIKASI --}}
    @if (session('success'))
        <div class="rounded-xl border border-green-200 bg-green-50 px-5 py-4 text-sm font-medium text-green-700">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="rounded-xl border border-red-200 bg-red-50 px-5 py-4 text-sm font-medium text-red-700">
            {{ session('error') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="rounded-xl border border-red-200 bg-red-50 px-5 py-4 text-sm text-red-700">
            <p class="font-bold">Periksa kembali data berikut:</p>
            <ul class="mt-2 list-inside list-disc">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- RINGKASAN KERANJANG --}}
    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">

        <div class="rounded-2xl border border-slate-100 bg-white p-5 shadow-sm">
            <p class="text-sm font-medium text-slate-500">
                Jumlah Judul Buku
            </p>

            <h2 class="mt-2 text-3xl font-extrabold text-[#101d3a]">
                {{ $keranjang->count() }}
            </h2>

            <p class="mt-2 text-xs text-slate-400">
                Buku yang ada di keranjangmu
            </p>
        </div>

        <div class="rounded-2xl border border-slate-100 bg-white p-5 shadow-sm">
            <p class="text-sm font-medium text-slate-500">
                Buku Siap Diajukan
            </p>

            <h2 class="mt-2 text-3xl font-extrabold text-[#101d3a]">
                {{ $keranjang->filter(function ($item) {
                    return $item->buku
                        && $item->buku->status === 'Aktif'
                        && ($item->buku->stok - $item->buku->stok_direservasi) > 0;
                })->count() }}
            </h2>

            <p class="mt-2 text-xs text-slate-400">
                Berdasarkan ketersediaan stok saat ini
            </p>
        </div>

    </div>

    {{-- DAFTAR KERANJANG --}}
    <div class="overflow-hidden rounded-2xl border border-slate-100 bg-white shadow-sm">

        <div class="border-b border-slate-100 px-6 py-5">
            <h2 class="text-lg font-extrabold text-[#101d3a]">
                Daftar Buku Pilihan
            </h2>

            <p class="mt-1 text-sm text-slate-500">
                Pastikan buku yang dipilih masih tersedia.
            </p>
        </div>

        @forelse ($keranjang as $item)
            @php
                $buku = $item->buku;

                $stokTersedia = $buku
                    ? max(0, $buku->stok - $buku->stok_direservasi)
                    : 0;

                $bisaDipinjam = $buku
                    && $buku->status === 'Aktif'
                    && $stokTersedia > 0;
            @endphp

            <div class="flex flex-col gap-5 border-b border-slate-100 p-5 last:border-b-0 sm:flex-row sm:items-center sm:px-6">

                {{-- SAMPUL BUKU --}}
                <div class="h-32 w-24 flex-shrink-0 overflow-hidden rounded-xl border border-slate-200 bg-slate-100">
                    @if ($buku && $buku->gambar_sampul)
                        <img
                            src="{{ asset('storage/' . $buku->gambar_sampul) }}"
                            alt="{{ $buku->judul }}"
                            class="h-full w-full object-cover"
                            onerror="this.onerror=null;this.src='https://placehold.co/120x160/e9eef7/19396c?text=Book';"
                        >
                    @else
                        <div class="flex h-full items-center justify-center text-sm text-slate-400">
                            Sampul tidak tersedia
                        </div>
                    @endif
                </div>

                {{-- INFORMASI BUKU --}}
                <div class="min-w-0 flex-1">

                    @if ($buku)
                        <h3 class="text-lg font-extrabold text-[#101d3a]">
                            {{ $buku->judul }}
                        </h3>

                        <p class="mt-1 text-sm text-slate-500">
                            Penulis: {{ $buku->penulis ?: '-' }}
                        </p>

                        <p class="mt-1 text-sm text-slate-500">
                            Kategori: {{ $buku->kategori->nama_kategori ?? '-' }}
                        </p>

                        <p class="mt-1 text-sm text-slate-500">
                            Kode Buku: {{ $buku->kode_buku }}
                        </p>

                        <div class="mt-3 flex flex-wrap items-center gap-2">
                            <span class="rounded-lg bg-slate-100 px-3 py-1.5 text-xs font-semibold text-slate-600">
                                Stok tersedia: {{ $stokTersedia }}
                            </span>

                            @if ($bisaDipinjam)
                                <span class="rounded-full bg-green-50 px-3 py-1.5 text-xs font-bold text-green-700">
                                    Tersedia
                                </span>
                            @elseif ($buku->status !== 'Aktif')
                                <span class="rounded-full bg-red-50 px-3 py-1.5 text-xs font-bold text-red-700">
                                    Buku Tidak Aktif
                                </span>
                            @else
                                <span class="rounded-full bg-red-50 px-3 py-1.5 text-xs font-bold text-red-700">
                                    Stok Habis
                                </span>
                            @endif
                        </div>

                    @else
                        <h3 class="font-bold text-red-700">
                            Data buku tidak ditemukan
                        </h3>

                        <p class="mt-2 text-sm text-slate-500">
                            Buku ini tidak dapat diajukan. Silakan hapus dari keranjang.
                        </p>
                    @endif

                </div>

                {{-- AKSI --}}
                <div class="flex flex-col gap-2 sm:w-32">

                    <form
                        action="{{ route('anggota.keranjang.destroy', $item->id) }}"
                        method="POST"
                        onsubmit="return confirm('Yakin ingin menghapus buku ini dari keranjang?')"
                    >
                        @csrf
                        @method('DELETE')

                        <button
                            type="submit"
                            class="w-full rounded-xl border border-red-200 bg-red-50 px-4 py-2.5 text-sm font-bold text-red-600 transition hover:bg-red-100"
                        >
                            Hapus Buku
                        </button>
                    </form>

                </div>

            </div>

        @empty

            <div class="px-6 py-16 text-center">

                <div class="text-5xl">🛒</div>

                <h3 class="mt-4 font-bold text-[#101d3a]">
                    Keranjang Masih Kosong
                </h3>

                <p class="mt-2 text-sm text-slate-500">
                    Kamu belum menambahkan buku ke keranjang peminjaman.
                </p>

                @if (Route::has('anggota.katalog.index'))
                    <a
                        href="{{ route('anggota.katalog.index') }}"
                        class="mt-5 inline-flex rounded-xl bg-[#101d3a] px-5 py-3 text-sm font-bold text-white transition hover:bg-[#19396c]"
                    >
                        Jelajahi Katalog Buku
                    </a>
                @endif

            </div>

        @endforelse

        {{-- INFORMASI PENGAJUAN --}}
        @if ($keranjang->isNotEmpty())
            <div class="border-t border-slate-100 bg-slate-50/70 p-5 sm:p-6">

                <div class="rounded-xl border border-amber-200 bg-amber-50 p-4">
                    <p class="text-sm font-bold text-amber-800">
                        Informasi Peminjaman
                    </p>

                    <p class="mt-1 text-sm leading-relaxed text-amber-700">
                        Ketersediaan buku akan diperiksa kembali ketika kamu mengajukan peminjaman.
                        Jika stok sudah habis, buku tersebut harus dihapus dari keranjang sebelum pengajuan dapat dilakukan.
                    </p>
                </div>
<form
    action="{{ route('anggota.peminjaman.ajukan') }}"
    method="POST"
    class="mt-5"
    onsubmit="return confirm('Apakah kamu yakin ingin mengajukan peminjaman buku ini?')"
>
    @csrf

    <button
        type="submit"
        class="w-full rounded-xl bg-[#101d3a] px-5 py-3 text-sm font-bold text-white transition hover:bg-[#19396c] sm:w-auto"
    >
        Ajukan Peminjaman
    </button>
</form>

<p class="mt-2 text-xs text-slate-400">
    Pastikan semua buku yang kamu pilih sudah sesuai sebelum mengajukan peminjaman.
</p>

            </div>
        @endif

    </div>

    <div class="pb-3 text-center text-xs text-slate-400">
        Perpustakaan Universitas Prabumulih · Keranjang Peminjaman
    </div>

</div>
@endsection
