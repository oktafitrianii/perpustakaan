
@extends('layouts.app')

@section('content')
<div class="space-y-7">

    {{-- HEADER HALAMAN --}}
    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
        <div>
            <p class="text-sm font-semibold uppercase tracking-[2px] text-[#b08b4a]">
                Manajemen Koleksi
            </p>
            <h1 class="mt-2 text-3xl font-extrabold text-[#101d3a]">
                Data Buku
            </h1>
            <p class="mt-2 text-sm text-slate-500">
                Kelola koleksi buku Perpustakaan Universitas Prabumulih.
            </p>
        </div>

        <a href="{{ route('admin.buku.create') }}"
           class="inline-flex items-center justify-center gap-2 rounded-xl bg-[#101d3a] px-5 py-3 text-sm font-bold text-white shadow-lg transition hover:bg-[#19396c]">
            <span class="text-xl">＋</span>
            Tambah Buku
        </a>
    </div>

    {{-- NOTIFIKASI --}}
    @if (session('success'))
        <div class="rounded-xl border border-green-200 bg-green-50 px-5 py-4 text-sm font-medium text-green-700">
            ✓ {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="rounded-xl border border-red-200 bg-red-50 px-5 py-4 text-sm font-medium text-red-700">
            {{ session('error') }}
        </div>
    @endif

    {{-- KARTU STATISTIK --}}
    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 xl:grid-cols-4">

        <div class="rounded-2xl border border-slate-100 bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-slate-500">Total Judul Buku</p>
                    <h2 class="mt-2 text-3xl font-extrabold text-[#101d3a]">
                        {{ number_format($totalBuku, 0, ',', '.') }}
                    </h2>
                </div>
                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-blue-50 text-2xl">
                    📚
                </div>
            </div>
            <p class="mt-4 text-xs text-slate-400">Seluruh koleksi terdaftar</p>
        </div>

        <div class="rounded-2xl border border-slate-100 bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-slate-500">Total Stok Buku</p>
                    <h2 class="mt-2 text-3xl font-extrabold text-[#101d3a]">
                        {{ number_format($totalStok, 0, ',', '.') }}
                    </h2>
                </div>
                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-amber-50 text-2xl">
                    📖
                </div>
            </div>
            <p class="mt-4 text-xs text-slate-400">Jumlah eksemplar buku</p>
        </div>

        <div class="rounded-2xl border border-slate-100 bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-slate-500">Kategori Buku</p>
                    <h2 class="mt-2 text-3xl font-extrabold text-[#101d3a]">
                        {{ number_format($totalKategori, 0, ',', '.') }}
                    </h2>
                </div>
                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-indigo-50 text-2xl">
                    🗂️
                </div>
            </div>
            <p class="mt-4 text-xs text-slate-400">Kategori koleksi tersedia</p>
        </div>

        <div class="rounded-2xl border border-slate-100 bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-slate-500">Buku Tidak Aktif</p>
                    <h2 class="mt-2 text-3xl font-extrabold text-[#101d3a]">
                        {{ number_format($bukuTidakAktif, 0, ',', '.') }}
                    </h2>
                </div>
                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-red-50 text-2xl">
                    📕
                </div>
            </div>
            <p class="mt-4 text-xs text-slate-400">Koleksi berstatus tidak aktif</p>
        </div>

    </div>

    {{-- TABEL DATA BUKU --}}
    <div class="overflow-hidden rounded-2xl border border-slate-100 bg-white shadow-sm">

        <div class="border-b border-slate-100 px-6 py-5">
            <h2 class="text-lg font-extrabold text-[#101d3a]">
                Daftar Koleksi Buku
            </h2>
            <p class="mt-1 text-sm text-slate-500">
                Informasi dan pengelolaan seluruh data buku perpustakaan.
            </p>
        </div>

        {{-- PENCARIAN DAN FILTER --}}
        <form action="{{ route('admin.buku.index') }}"
              method="GET"
              class="flex flex-col gap-3 border-b border-slate-100 bg-slate-50/70 p-5 lg:flex-row">

            <input type="text"
                   name="cari"
                   value="{{ request('cari') }}"
                   placeholder="Cari judul, kode, atau penulis buku..."
                   class="min-w-0 flex-1 rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm outline-none transition focus:border-[#19396c] focus:ring-2 focus:ring-blue-100">

            <select name="kategori_id"
                    class="rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm outline-none focus:border-[#19396c]">
                <option value="">Semua Kategori</option>
                @foreach ($kategori as $item)
                    <option value="{{ $item->id }}"
                        {{ request('kategori_id') == $item->id ? 'selected' : '' }}>
                        {{ $item->nama_kategori }}
                    </option>
                @endforeach
            </select>

            <select name="status"
                    class="rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm outline-none focus:border-[#19396c]">
                <option value="">Semua Status</option>
                <option value="Aktif" {{ request('status') == 'Aktif' ? 'selected' : '' }}>
                    Aktif
                </option>
                <option value="Tidak Aktif" {{ request('status') == 'Tidak Aktif' ? 'selected' : '' }}>
                    Tidak Aktif
                </option>
            </select>

            <button type="submit"
                    class="rounded-xl bg-[#19396c] px-5 py-3 text-sm font-bold text-white transition hover:bg-[#101d3a]">
                Cari
            </button>

            <a href="{{ route('admin.buku.index') }}"
               class="rounded-xl border border-slate-200 bg-white px-5 py-3 text-center text-sm font-semibold text-slate-600 transition hover:bg-slate-100">
                Reset
            </a>
        </form>

        {{-- INFORMASI JUMLAH DATA --}}
        <div class="flex flex-col justify-between gap-2 px-6 py-4 sm:flex-row sm:items-center">
            <p class="text-sm text-slate-500">
                Menampilkan
                <span class="font-bold text-[#101d3a]">{{ $buku->firstItem() ?? 0 }}</span>
                -
                <span class="font-bold text-[#101d3a]">{{ $buku->lastItem() ?? 0 }}</span>
                dari
                <span class="font-bold text-[#101d3a]">{{ $buku->total() }}</span>
                buku
            </p>
        </div>

        {{-- TABEL --}}
        <div class="overflow-x-auto">
            <table class="w-full min-w-[1050px] text-left">
                <thead class="bg-[#101d3a] text-xs uppercase tracking-wider text-white">
                    <tr>
                        <th class="px-6 py-4 font-semibold">Buku</th>
                        <th class="px-5 py-4 font-semibold">Kode</th>
                        <th class="px-5 py-4 font-semibold">Kategori</th>
                        <th class="px-5 py-4 text-center font-semibold">Stok</th>
                        <th class="px-5 py-4 font-semibold">Lokasi Rak</th>
                        <th class="px-5 py-4 text-center font-semibold">Status</th>
                        <th class="px-5 py-4 text-center font-semibold">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100">
                    @forelse ($buku as $item)
                        <tr class="transition hover:bg-blue-50/40">

                            {{-- FOTO DAN IDENTITAS BUKU --}}
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-4">
                                    <div class="h-[76px] w-[58px] flex-shrink-0 overflow-hidden rounded-lg border border-slate-200 bg-slate-100 shadow-sm">
                                        @if ($item->gambar_sampul)
                                            <img
                                                src="{{ asset('storage/' . $item->gambar_sampul) }}"
                                                alt="{{ $item->judul }}"
                                                class="h-full w-full object-cover"
                                                onerror="this.onerror=null;this.src='https://placehold.co/120x160/e9eef7/19396c?text=Book';"
                                            >
                                        @else
                                            <div class="flex h-full items-center justify-center text-2xl text-slate-400">
                                                📖
                                            </div>
                                        @endif
                                    </div>

                                    <div class="max-w-[250px]">
                                        <p class="font-bold text-[#101d3a]">
                                            {{ $item->judul }}
                                        </p>
                                        <p class="mt-1 text-xs text-slate-500">
                                            {{ $item->penulis }}
                                        </p>
                                        <p class="mt-1 text-xs text-slate-400">
                                            {{ $item->penerbit }} · {{ $item->tahun_terbit }}
                                        </p>
                                    </div>
                                </div>
                            </td>

                            <td class="px-5 py-4">
                                <span class="rounded-lg bg-slate-100 px-3 py-2 text-xs font-bold text-slate-600">
                                    {{ $item->kode_buku }}
                                </span>
                            </td>

                            <td class="px-5 py-4 text-sm text-slate-600">
                                {{ $item->kategori->nama_kategori ?? '-' }}
                            </td>

                            <td class="px-5 py-4 text-center">
                                <span class="font-bold text-[#101d3a]">
                                    {{ $item->stok }}
                                </span>
                                <p class="mt-1 text-[10px] text-slate-400">
                                    Tersedia:
                                    {{ max(0, $item->stok - $item->stok_direservasi) }}
                                </p>
                            </td>

                            <td class="px-5 py-4 text-sm text-slate-600">
                                {{ $item->lokasi_rak }}
                            </td>

                            <td class="px-5 py-4 text-center">
                                @if ($item->status === 'Aktif')
                                    <span class="rounded-full bg-green-50 px-3 py-1.5 text-xs font-bold text-green-700">
                                        Aktif
                                    </span>
                                @else
                                    <span class="rounded-full bg-red-50 px-3 py-1.5 text-xs font-bold text-red-700">
                                        Tidak Aktif
                                    </span>
                                @endif
                            </td>

                            {{-- TOMBOL AKSI --}}
                            <td class="px-5 py-4">
                                <div class="flex items-center justify-center gap-2">
                                    <a href="{{ route('admin.buku.show', $item->id) }}"
                                       title="Detail"
                                       class="flex h-9 w-9 items-center justify-center rounded-lg bg-blue-50 text-blue-700 transition hover:bg-blue-100">
                                        <span>⌕</span>
                                    </a>

                                    <a href="{{ route('admin.buku.edit', $item->id) }}"
                                       title="Edit"
                                       class="flex h-9 w-9 items-center justify-center rounded-lg bg-amber-50 text-amber-700 transition hover:bg-amber-100">
                                        <span>✎</span>
                                    </a>

                                    <form action="{{ route('admin.buku.destroy', $item->id) }}"
                                          method="POST"
                                          onsubmit="return confirm('Apakah kamu yakin ingin menghapus buku ini?')">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                title="Hapus"
                                                class="flex h-9 w-9 items-center justify-center rounded-lg bg-red-50 text-red-600 transition hover:bg-red-100">
                                            <span>×</span>
                                        </button>
                                    </form>
                                </div>
                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-16 text-center">
                                <div class="text-5xl">📚</div>
                                <h3 class="mt-4 font-bold text-[#101d3a]">
                                    Data Buku Belum Ditemukan
                                </h3>
                                <p class="mt-2 text-sm text-slate-500">
                                    Belum ada buku yang sesuai dengan pencarian atau filter.
                                </p>
                                <a href="{{ route('admin.buku.create') }}"
                                   class="mt-5 inline-flex rounded-xl bg-[#101d3a] px-5 py-3 text-sm font-bold text-white hover:bg-[#19396c]">
                                    + Tambah Buku
                                </a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- PAGINATION --}}
        @if ($buku->hasPages())
            <div class="border-t border-slate-100 px-6 py-5">
                {{ $buku->links() }}
            </div>
        @endif

    </div>

    <div class="pb-3 text-center text-xs text-slate-400">
        Perpustakaan Universitas Prabumulih · Manajemen Data Buku
    </div>

</div>
@endsection
