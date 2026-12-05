
@extends('layouts.app')

@section('content')
<div class="space-y-6">

    {{-- HEADER --}}
    <div class="flex flex-col justify-between gap-3 sm:flex-row sm:items-center">
        <div>
            <p class="text-sm font-semibold uppercase tracking-widest text-amber-600">
                Perpustakaan Universitas Prabumulih
            </p>
            <h1 class="mt-1 text-2xl font-bold text-slate-800">
                Katalog Buku
            </h1>
            <p class="mt-1 text-sm text-slate-500">
                Temukan buku yang ingin kamu baca dan pinjam.
            </p>
        </div>

        <a href="{{ route('anggota.keranjang.index') }}"
           class="inline-flex items-center justify-center rounded-xl bg-[#101d3a] px-5 py-3 text-sm font-semibold text-white hover:bg-[#19396c]">
            Keranjang Peminjaman
        </a>
    </div>

    {{-- NOTIFIKASI --}}
    @if (session('success'))
        <div class="rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
            {{ session('error') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    {{-- INFORMASI --}}
    <div class="rounded-2xl bg-gradient-to-r from-[#101d3a] to-[#254b7c] p-6 text-white shadow-sm">
        <p class="text-sm text-blue-100">Koleksi buku tersedia di katalog</p>
        <div class="mt-2 flex items-end gap-2">
            <span class="text-4xl font-bold">{{ $totalBuku }}</span>
            <span class="pb-1 text-sm text-blue-100">judul buku aktif</span>
        </div>
        <p class="mt-3 max-w-xl text-sm leading-relaxed text-blue-100">
            Jelajahi berbagai koleksi buku perpustakaan. Pastikan stok tersedia sebelum menambahkan buku ke keranjang.
        </p>
    </div>

    {{-- PENCARIAN DAN FILTER --}}
    <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
        <form action="{{ route('anggota.katalog.index') }}" method="GET"
              class="grid grid-cols-1 gap-4 md:grid-cols-4">

            <div class="md:col-span-2">
                <label class="mb-2 block text-sm font-semibold text-slate-700">
                    Cari Buku
                </label>
                <input type="text"
                       name="cari"
                       value="{{ request('cari') }}"
                       placeholder="Cari judul, kode, penulis, atau penerbit..."
                       class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100">
            </div>

            <div>
                <label class="mb-2 block text-sm font-semibold text-slate-700">
                    Kategori
                </label>
                <select name="kategori_id"
                        class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm focus:border-blue-500 focus:outline-none">
                    <option value="">Semua Kategori</option>
                    @foreach ($kategori as $item)
                        <option value="{{ $item->id }}"
                            {{ request('kategori_id') == $item->id ? 'selected' : '' }}>
                            {{ $item->nama_kategori }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="mb-2 block text-sm font-semibold text-slate-700">
                    Ketersediaan
                </label>
                <select name="ketersediaan"
                        class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm focus:border-blue-500 focus:outline-none">
                    <option value="">Semua Stok</option>
                    <option value="tersedia" {{ request('ketersediaan') === 'tersedia' ? 'selected' : '' }}>
                        Tersedia
                    </option>
                    <option value="habis" {{ request('ketersediaan') === 'habis' ? 'selected' : '' }}>
                        Stok Habis
                    </option>
                </select>
            </div>

            <div class="flex flex-wrap gap-2 md:col-span-4">
                <button type="submit"
                        class="rounded-xl bg-[#101d3a] px-5 py-2.5 text-sm font-semibold text-white hover:bg-[#19396c]">
                    Cari Buku
                </button>

                <a href="{{ route('anggota.katalog.index') }}"
                   class="rounded-xl border border-slate-300 px-5 py-2.5 text-sm font-semibold text-slate-600 hover:bg-slate-50">
                    Reset
                </a>
            </div>
        </form>
    </div>

    {{-- DAFTAR BUKU --}}
    <div>
        <div class="mb-4 flex flex-col justify-between gap-2 sm:flex-row sm:items-center">
            <div>
                <h2 class="text-lg font-bold text-slate-800">Koleksi Buku</h2>
                <p class="text-sm text-slate-500">
                    Menampilkan {{ $buku->count() }} dari {{ $buku->total() }} buku
                </p>
            </div>
        </div>

        @if ($buku->count())
            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
                @foreach ($buku as $item)
                    @php
                        $stokTersedia = $item->stok - $item->stok_direservasi;
                    @endphp

                    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm transition hover:-translate-y-1 hover:shadow-md">

                        {{-- SAMPUL --}}
                        <div class="flex h-56 items-center justify-center overflow-hidden bg-slate-100">
                            @if ($item->gambar_sampul)
                                <img src="{{ asset('storage/' . $item->gambar_sampul) }}"
                                     alt="{{ $item->judul }}"
                                     class="h-full w-full object-cover">
                            @else
                                <div class="text-center text-slate-400">
                                    <span class="text-5xl">📚</span>
                                    <p class="mt-2 text-xs">Sampul belum tersedia</p>
                                </div>
                            @endif
                        </div>

                        {{-- INFORMASI BUKU --}}
                        <div class="space-y-3 p-4">
                            <div>
                                <span class="rounded-full bg-blue-50 px-3 py-1 text-xs font-semibold text-blue-700">
                                    {{ $item->kategori->nama_kategori ?? 'Tanpa Kategori' }}
                                </span>

                                <h3 class="mt-3 line-clamp-2 min-h-12 font-bold text-slate-800">
                                    {{ $item->judul }}
                                </h3>

                                <p class="mt-1 text-sm text-slate-500">
                                    {{ $item->penulis }}
                                </p>
                            </div>

                            <div class="space-y-1 border-t border-slate-100 pt-3 text-xs text-slate-500">
                                <p>Kode Buku: <span class="font-semibold text-slate-700">{{ $item->kode_buku }}</span></p>
                                <p>Penerbit: <span class="font-semibold text-slate-700">{{ $item->penerbit ?: '-' }}</span></p>
                                <p>Tahun Terbit: <span class="font-semibold text-slate-700">{{ $item->tahun_terbit ?: '-' }}</span></p>
                            </div>

                            <div class="flex items-center justify-between">
                                <span class="text-sm text-slate-500">Stok tersedia</span>

                                @if ($stokTersedia > 0)
                                    <span class="rounded-full bg-green-50 px-3 py-1 text-xs font-bold text-green-700">
                                        {{ $stokTersedia }} eksemplar
                                    </span>
                                @else
                                    <span class="rounded-full bg-red-50 px-3 py-1 text-xs font-bold text-red-700">
                                        Stok Habis
                                    </span>
                                @endif
                            </div>

                            {{-- TOMBOL KERANJANG --}}
                            @if ($stokTersedia > 0)
                                <form action="{{ route('anggota.keranjang.store') }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="buku_id" value="{{ $item->id }}">

                                    <button type="submit"
                                            class="w-full rounded-xl bg-[#101d3a] px-4 py-3 text-sm font-semibold text-white hover:bg-[#19396c]">
                                        + Tambahkan ke Keranjang
                                    </button>
                                </form>
                            @else
                                <button type="button" disabled
                                        class="w-full cursor-not-allowed rounded-xl bg-slate-200 px-4 py-3 text-sm font-semibold text-slate-500">
                                    Stok Tidak Tersedia
                                </button>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- PAGINATION --}}
            <div class="mt-6">
                {{ $buku->links() }}
            </div>
        @else
            <div class="rounded-2xl border border-dashed border-slate-300 bg-white px-6 py-14 text-center">
                <div class="text-5xl">📚</div>
                <h3 class="mt-4 font-bold text-slate-800">Buku Tidak Ditemukan</h3>
                <p class="mt-2 text-sm text-slate-500">
                    Coba gunakan kata kunci atau filter yang berbeda.
                </p>
                <a href="{{ route('anggota.katalog.index') }}"
                   class="mt-4 inline-block rounded-xl bg-[#101d3a] px-5 py-2.5 text-sm font-semibold text-white">
                    Lihat Semua Buku
                </a>
            </div>
        @endif
    </div>

</div>
@endsection
