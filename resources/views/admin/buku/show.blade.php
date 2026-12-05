
@extends('layouts.app')

@section('content')
<div class="mx-auto max-w-5xl space-y-6">

    {{-- HEADER --}}
    <div>
        <a href="{{ route('admin.buku.index') }}"
           class="text-sm font-semibold text-[#19396c] hover:text-[#b08b4a]">
            ← Kembali ke Data Buku
        </a>

        <div class="mt-5 flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
            <div>
                <p class="text-sm font-bold uppercase tracking-[2px] text-[#b08b4a]">
                    Manajemen Koleksi
                </p>
                <h1 class="mt-2 text-3xl font-extrabold text-[#101d3a]">
                    Detail Buku
                </h1>
                <p class="mt-2 text-sm text-slate-500">
                    Informasi lengkap koleksi buku perpustakaan.
                </p>
            </div>

            <a href="{{ route('admin.buku.edit', $buku->id) }}"
               class="inline-flex items-center justify-center gap-2 rounded-xl bg-[#101d3a] px-5 py-3 text-sm font-bold text-white shadow-md transition hover:bg-[#19396c]">
                ✎ Edit Buku
            </a>
        </div>
    </div>

    {{-- DETAIL BUKU --}}
    <div class="overflow-hidden rounded-2xl border border-slate-100 bg-white shadow-sm">

        <div class="border-b border-slate-100 bg-[#101d3a] px-6 py-5">
            <h2 class="text-lg font-bold text-white">
                Informasi Koleksi Buku
            </h2>
            <p class="mt-1 text-sm text-blue-200">
                Kode Buku: {{ $buku->kode_buku }}
            </p>
        </div>

        <div class="grid gap-8 p-6 md:grid-cols-[220px_1fr] md:p-8">

            {{-- FOTO SAMPUL --}}
            <div>
                <div class="mx-auto aspect-[3/4] w-full max-w-[220px] overflow-hidden rounded-xl border border-slate-200 bg-slate-50 shadow-md">
                    <img
                        src="{{ $buku->gambar_sampul ? asset('storage/'.$buku->gambar_sampul) : 'https://placehold.co/300x400/e9eef7/19396c?text=Cover+Buku' }}"
                        alt="{{ $buku->judul }}"
                        onerror="this.onerror=null;this.src='https://placehold.co/300x400/e9eef7/19396c?text=Cover+Buku';"
                        class="h-full w-full object-cover"
                    >
                </div>

                <div class="mt-4 text-center">
                    @if ($buku->status === 'Aktif')
                        <span class="inline-block rounded-full bg-green-50 px-4 py-2 text-xs font-bold text-green-700">
                            ● Aktif
                        </span>
                    @else
                        <span class="inline-block rounded-full bg-red-50 px-4 py-2 text-xs font-bold text-red-700">
                            ● Tidak Aktif
                        </span>
                    @endif
                </div>
            </div>

            {{-- INFORMASI BUKU --}}
            <div>
                <p class="text-sm font-semibold uppercase tracking-wider text-[#b08b4a]">
                    {{ $buku->kategori->nama_kategori ?? 'Tanpa Kategori' }}
                </p>

                <h2 class="mt-2 text-2xl font-extrabold leading-tight text-[#101d3a]">
                    {{ $buku->judul }}
                </h2>

                <p class="mt-2 text-sm text-slate-500">
                    Ditulis oleh {{ $buku->penulis }}
                </p>

                <div class="mt-6 grid grid-cols-1 gap-4 sm:grid-cols-2">

                    <div class="rounded-xl bg-slate-50 p-4">
                        <p class="text-xs text-slate-500">Kode Buku</p>
                        <p class="mt-1 font-bold text-[#101d3a]">
                            {{ $buku->kode_buku }}
                        </p>
                    </div>

                    <div class="rounded-xl bg-slate-50 p-4">
                        <p class="text-xs text-slate-500">Penerbit</p>
                        <p class="mt-1 font-bold text-[#101d3a]">
                            {{ $buku->penerbit }}
                        </p>
                    </div>

                    <div class="rounded-xl bg-slate-50 p-4">
                        <p class="text-xs text-slate-500">Tahun Terbit</p>
                        <p class="mt-1 font-bold text-[#101d3a]">
                            {{ $buku->tahun_terbit }}
                        </p>
                    </div>

                    <div class="rounded-xl bg-slate-50 p-4">
                        <p class="text-xs text-slate-500">Harga Buku</p>
                        <p class="mt-1 font-bold text-[#101d3a]">
                            Rp {{ number_format($buku->harga_buku, 0, ',', '.') }}
                        </p>
                    </div>

                    <div class="rounded-xl bg-slate-50 p-4">
                        <p class="text-xs text-slate-500">Lokasi Rak</p>
                        <p class="mt-1 font-bold text-[#101d3a]">
                            {{ $buku->lokasi_rak }}
                        </p>
                    </div>

                    <div class="rounded-xl bg-slate-50 p-4">
                        <p class="text-xs text-slate-500">Jumlah Stok</p>
                        <p class="mt-1 font-bold text-[#101d3a]">
                            {{ $buku->stok }} Eksemplar
                        </p>
                    </div>

                    <div class="rounded-xl bg-slate-50 p-4">
                        <p class="text-xs text-slate-500">Stok Direservasi</p>
                        <p class="mt-1 font-bold text-[#101d3a]">
                            {{ $buku->stok_direservasi }} Eksemplar
                        </p>
                    </div>

                    <div class="rounded-xl bg-blue-50 p-4">
                        <p class="text-xs text-blue-600">Stok Tersedia</p>
                        <p class="mt-1 font-bold text-[#19396c]">
                            {{ max(0, $buku->stok - $buku->stok_direservasi) }} Eksemplar
                        </p>
                    </div>

                </div>
            </div>
        </div>

        {{-- DESKRIPSI --}}
        <div class="border-t border-slate-100 p-6 md:p-8">
            <h3 class="text-lg font-bold text-[#101d3a]">
                Deskripsi Buku
            </h3>

            <p class="mt-3 whitespace-pre-line text-sm leading-7 text-slate-600">
                {{ $buku->deskripsi ?: 'Belum ada deskripsi untuk buku ini.' }}
            </p>
        </div>

        {{-- INFORMASI WAKTU --}}
        <div class="flex flex-col gap-2 border-t border-slate-100 bg-slate-50 px-6 py-4 text-xs text-slate-500 sm:flex-row sm:justify-between">
            <span>
                Ditambahkan: {{ $buku->created_at?->format('d-m-Y H:i') ?? '-' }}
            </span>
            <span>
                Terakhir diperbarui: {{ $buku->updated_at?->format('d-m-Y H:i') ?? '-' }}
            </span>
        </div>

    </div>

    {{-- TOMBOL KEMBALI --}}
    <div class="flex justify-end">
        <a href="{{ route('admin.buku.index') }}"
           class="rounded-xl border border-slate-200 bg-white px-6 py-3 text-sm font-bold text-slate-600 transition hover:bg-slate-50">
            Kembali ke Daftar Buku
        </a>
    </div>

</div>
@endsection
