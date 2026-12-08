
@extends('layouts.app')

@section('content')
<div class="mx-auto max-w-[1500px] space-y-7">

    {{-- HEADER --}}
    <section class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-[#091a36] via-[#10264d] to-[#244d82] px-6 py-8 text-white shadow-xl sm:px-9 sm:py-10">
        <div class="absolute -right-10 -top-16 h-64 w-64 rounded-full border-[35px] border-white/[0.04]"></div>

        <div class="relative z-10 flex flex-col justify-between gap-5 lg:flex-row lg:items-center">
            <div>
                <p class="text-xs font-bold uppercase tracking-[0.18em] text-[#f5dfa1]">
                    PERPUSTAKAAN UNIVERSITAS PRABUMULIH
                </p>

                <h1 class="mt-2 text-2xl font-extrabold sm:text-3xl">
                    Katalog Buku
                </h1>

                <p class="mt-2 max-w-xl text-sm leading-6 text-blue-100">
                    Temukan berbagai koleksi buku dan pilih bacaan yang
                    ingin kamu pinjam melalui perpustakaan digital.
                </p>
            </div>

            <a href="{{ route('anggota.keranjang.index') }}"
               class="inline-flex items-center gap-2 px-3 py-2 text-xs font-semibold ..."
                <span class="text-lg">▣</span>
                Keranjang Peminjaman
                <span>→</span>
            </a>
        </div>
    </section>

    {{-- NOTIFIKASI --}}
    @if (session('success'))
        <div class="flex items-start gap-3 rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">
            <span class="font-bold">✓</span>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    @if (session('error'))
        <div class="flex items-start gap-3 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
            <span class="font-bold">!</span>
            <span>{{ session('error') }}</span>
        </div>
    @endif

    @if ($errors->any())
        <div class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    {{-- INFORMASI JUMLAH BUKU --}}
    <section class="grid grid-cols-1 gap-4 sm:grid-cols-3">

        <div class="rounded-2xl border border-[#34527d] bg-gradient-to-br from-[#10264d] to-[#244d82] p-5 text-white shadow-lg sm:col-span-2 sm:p-6">
            <p class="text-sm font-medium text-blue-100">
                Total Koleksi Buku Aktif
            </p>

            <div class="mt-2 flex items-end gap-2">
                <span class="text-4xl font-extrabold text-[#f5dfa1]">
                    {{ $totalBuku }}
                </span>
                <span class="pb-1 text-sm text-blue-100">
                    judul buku
                </span>
            </div>

            <p class="mt-3 max-w-xl text-xs leading-6 text-blue-100 sm:text-sm">
                Jelajahi berbagai koleksi buku perpustakaan. Pastikan
                stok tersedia sebelum menambahkan buku ke keranjang.
            </p>
        </div>

        <div class="flex flex-col justify-center rounded-2xl border border-[#dce5f2] bg-[#eaf2ff] p-5 shadow-sm sm:p-6">
            <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-[#10264d] text-xl text-[#f5dfa1]">
                ▤
            </div>

            <p class="mt-4 text-sm font-bold text-[#10264d]">
                Pilihan Bacaan
            </p>

            <p class="mt-1 text-xs leading-5 text-slate-600">
                Cari berdasarkan judul, penulis, penerbit, atau kategori.
            </p>
        </div>

    </section>

    {{-- PENCARIAN DAN FILTER --}}
    <section class="overflow-hidden rounded-2xl border border-[#dce5f2] bg-white shadow-sm">

        <div class="border-b-[3px] border-[#e3bd68] bg-[#10264d] px-5 py-4 text-white sm:px-6">
            <h2 class="font-bold">Pencarian dan Filter Buku</h2>
            <p class="mt-1 text-xs text-blue-100">
                Gunakan filter untuk menemukan buku yang kamu butuhkan.
            </p>
        </div>

        <div class="p-5 sm:p-6">
            <form action="{{ route('anggota.katalog.index') }}" method="GET"
                  class="grid grid-cols-1 gap-4 md:grid-cols-4">

                <div class="md:col-span-2">
                    <label class="mb-2 block text-sm font-bold text-[#183d73]" for="cari">
                        Cari Buku
                    </label>

                    <input
                        id="cari"
                        type="text"
                        name="cari"
                        value="{{ request('cari') }}"
                        placeholder="Judul, kode, penulis, atau penerbit..."
                        class="w-full rounded-xl border border-[#cbd8eb] bg-[#f7f9fd] px-4 py-3 text-sm text-[#10264d] outline-none transition placeholder:text-slate-400 focus:border-[#2864ad] focus:bg-white focus:ring-2 focus:ring-blue-100"
                    >
                </div>

                <div>
                    <label class="mb-2 block text-sm font-bold text-[#183d73]" for="kategori_id">
                        Kategori
                    </label>

                    <select
                        id="kategori_id"
                        name="kategori_id"
                        class="w-full rounded-xl border border-[#cbd8eb] bg-[#f7f9fd] px-4 py-3 text-sm text-[#10264d] outline-none focus:border-[#2864ad] focus:ring-2 focus:ring-blue-100"
                    >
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
                    <label class="mb-2 block text-sm font-bold text-[#183d73]" for="ketersediaan">
                        Ketersediaan
                    </label>

                    <select
                        id="ketersediaan"
                        name="ketersediaan"
                        class="w-full rounded-xl border border-[#cbd8eb] bg-[#f7f9fd] px-4 py-3 text-sm text-[#10264d] outline-none focus:border-[#2864ad] focus:ring-2 focus:ring-blue-100"
                    >
                        <option value="">Semua Stok</option>
                        <option value="tersedia" {{ request('ketersediaan') === 'tersedia' ? 'selected' : '' }}>
                            Tersedia
                        </option>
                        <option value="habis" {{ request('ketersediaan') === 'habis' ? 'selected' : '' }}>
                            Stok Habis
                        </option>
                    </select>
                </div>

                <div class="flex flex-col gap-2 sm:flex-row md:col-span-4">
                    <button type="submit"
                            class="inline-flex items-center justify-center gap-2 rounded-xl bg-[#10264d] px-5 py-3 text-sm font-bold text-white transition hover:bg-[#2864ad]">
                        <span>⌕</span>
                        Cari Buku
                    </button>

                    <a href="{{ route('anggota.katalog.index') }}"
                       class="inline-flex items-center justify-center rounded-xl border border-[#cbd8eb] bg-[#f7f9fd] px-5 py-3 text-sm font-bold text-[#183d73] transition hover:bg-[#eaf2ff]">
                        Reset Filter
                    </a>
                </div>

            </form>
        </div>
    </section>

    {{-- DAFTAR BUKU --}}
    <section>
        <div class="mb-5 flex flex-col justify-between gap-2 sm:flex-row sm:items-end">
            <div>
                <p class="text-xs font-bold uppercase tracking-[0.16em] text-[#bd9140]">
                    KOLEKSI PERPUSTAKAAN
                </p>

                <h2 class="mt-1 text-xl font-bold text-[#10264d] sm:text-2xl">
                    Koleksi Buku
                </h2>

                <p class="mt-1 text-sm text-slate-500">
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

                    <article class="group flex h-full flex-col overflow-hidden rounded-2xl border border-[#dce5f2] bg-white shadow-sm transition duration-300 hover:-translate-y-1 hover:border-[#9aafd0] hover:shadow-xl">

                        {{-- SAMPUL BUKU --}}
                        <div class="relative overflow-hidden bg-[#eaf2ff] p-3">
                            <div class="mx-auto aspect-[3/4] max-h-[280px] w-full overflow-hidden rounded-xl shadow-md transition duration-300 group-hover:shadow-lg">
                                @include('admin.buku.partials.sampul', [
                                    'bukuSampul' => $item,
                                    'kelasSampul' => 'h-full w-full'
                                ])
                            </div>

                            <div class="absolute left-5 top-5">
                                <span class="rounded-full border border-white/30 bg-[#10264d]/90 px-3 py-1.5 text-[10px] font-bold text-[#f5dfa1] shadow">
                                    {{ $item->kategori->nama_kategori ?? 'Tanpa Kategori' }}
                                </span>
                            </div>
                        </div>

                        {{-- INFORMASI BUKU --}}
                        <div class="flex flex-1 flex-col p-4 sm:p-5">

                            <div class="flex-1">
                                <h3 class="line-clamp-2 min-h-[48px] text-base font-bold leading-6 text-[#10264d]">
                                    {{ $item->judul }}
                                </h3>

                                <p class="mt-1 text-sm text-slate-500">
                                    {{ $item->penulis }}
                                </p>

                                <div class="mt-4 space-y-2 border-t border-[#e5ebf5] pt-3 text-xs">
                                    <div class="flex justify-between gap-3">
                                        <span class="text-slate-500">Kode Buku</span>
                                        <span class="text-right font-semibold text-[#183d73]">
                                            {{ $item->kode_buku }}
                                        </span>
                                    </div>

                                    <div class="flex justify-between gap-3">
                                        <span class="text-slate-500">Penerbit</span>
                                        <span class="max-w-[60%] text-right font-semibold text-[#183d73]">
                                            {{ $item->penerbit ?: '-' }}
                                        </span>
                                    </div>

                                    <div class="flex justify-between gap-3">
                                        <span class="text-slate-500">Tahun Terbit</span>
                                        <span class="font-semibold text-[#183d73]">
                                            {{ $item->tahun_terbit ?: '-' }}
                                        </span>
                                    </div>
                                </div>
                            </div>

                            {{-- STOK --}}
                            <div class="mt-4 flex items-center justify-between gap-2 rounded-xl bg-[#f2f6fd] px-3 py-3">
                                <span class="text-xs font-semibold text-[#183d73]">
                                    Stok Tersedia
                                </span>

                                @if ($stokTersedia > 0)
                                    <span class="rounded-full border border-green-200 bg-green-50 px-3 py-1 text-[11px] font-bold text-green-700">
                                        {{ $stokTersedia }} eksemplar
                                    </span>
                                @else
                                    <span class="rounded-full border border-red-200 bg-red-50 px-3 py-1 text-[11px] font-bold text-red-700">
                                        Stok Habis
                                    </span>
                                @endif
                            </div>

                            {{-- TOMBOL KERANJANG --}}
                            <div class="mt-4">
                                @if ($stokTersedia > 0)
                                    <form action="{{ route('anggota.keranjang.store') }}" method="POST">
                                        @csrf

                                        <input type="hidden" name="buku_id" value="{{ $item->id }}">

                                        <button type="submit"
                                                class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-[#10264d] px-4 py-3 text-xs font-bold text-white transition hover:bg-[#2864ad]">
                                            <span class="text-base text-[#f5dfa1]">+</span>
                                            Tambahkan ke Keranjang
                                        </button>
                                    </form>
                                @else
                                    <button type="button" disabled
                                            class="w-full cursor-not-allowed rounded-xl bg-slate-200 px-4 py-3 text-xs font-bold text-slate-500">
                                        Stok Tidak Tersedia
                                    </button>
                                @endif
                            </div>

                        </div>
                    </article>
                @endforeach

            </div>

            {{-- PAGINATION --}}
            <div class="mt-6 overflow-hidden rounded-xl border border-[#dce5f2] bg-white p-4 shadow-sm">
                {{ $buku->links() }}
            </div>

        @else
            {{-- DATA KOSONG --}}
            <div class="overflow-hidden rounded-2xl border border-[#dce5f2] bg-white shadow-sm">
                <div class="bg-gradient-to-r from-[#10264d] to-[#244d82] px-6 py-5 text-center text-white">
                    <div class="text-4xl text-[#f5dfa1]">📚</div>

                    <h3 class="mt-3 text-lg font-bold">
                        Buku Tidak Ditemukan
                    </h3>

                    <p class="mt-1 text-sm text-blue-100">
                        Coba gunakan kata kunci atau filter yang berbeda.
                    </p>
                </div>

                <div class="p-5 text-center">
                    <a href="{{ route('anggota.katalog.index') }}"
                       class="inline-flex items-center justify-center rounded-xl bg-[#e3bd68] px-5 py-3 text-sm font-bold text-[#10264d] transition hover:bg-[#f5dfa1]">
                        Lihat Semua Buku
                    </a>
                </div>
            </div>
        @endif
    </section>

    {{-- FOOTER --}}
    <footer class="border-t border-[#dce5f2] pt-5 text-center">
        <p class="text-xs text-slate-400">
            © {{ date('Y') }} Sistem Informasi Perpustakaan
            Universitas Prabumulih.
        </p>
    </footer>

</div>
@endsection
