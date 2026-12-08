
@extends('layouts.app')

@section('content')
<div class="mx-auto max-w-6xl space-y-6">

    {{-- HEADER --}}
    <div class="overflow-hidden rounded-2xl shadow-lg"
         style="background: linear-gradient(120deg, #091a36, #183d73);">

        <div class="p-6 sm:p-8">
            <a href="{{ route('admin.buku.index') }}"
               class="inline-flex items-center gap-2 text-sm font-semibold text-blue-100 transition hover:text-[#e3bd68]">
                ← Kembali ke Data Buku
            </a>

            <div class="mt-6 flex flex-col justify-between gap-5 sm:flex-row sm:items-end">
                <div>
                    <p class="text-xs font-extrabold uppercase tracking-[2px]"
                       style="color: #e3bd68;">
                        MANAJEMEN KOLEKSI
                    </p>

                    <h1 class="mt-2 text-2xl font-extrabold text-white sm:text-3xl">
                        Detail Buku
                    </h1>

                    <p class="mt-2 text-sm leading-6 text-blue-100">
                        Informasi lengkap koleksi buku Perpustakaan Digital Universitas Prabumulih.
                    </p>
                </div>

                <a href="{{ route('admin.buku.edit', $buku->id) }}"
                   class="inline-flex items-center justify-center gap-2 rounded-xl px-5 py-3 text-sm font-extrabold shadow-lg transition hover:-translate-y-0.5"
                   style="background: #e3bd68; color: #10264d;">
                    ✎ Edit Buku
                </a>
            </div>
        </div>

        <div class="h-1.5" style="background: #e3bd68;"></div>
    </div>

    {{-- DETAIL BUKU --}}
    <div class="overflow-hidden rounded-2xl border border-blue-100 bg-white shadow-md">

        {{-- JUDUL PANEL --}}
        <div class="flex flex-col gap-2 px-5 py-5 sm:flex-row sm:items-center sm:justify-between sm:px-7"
             style="background: linear-gradient(110deg, #10264d, #234b80);">

            <div>
                <h2 class="text-base font-extrabold text-white sm:text-lg">
                    Informasi Koleksi Buku
                </h2>
                <p class="mt-1 text-sm text-blue-100">
                    Kode Buku: {{ $buku->kode_buku }}
                </p>
            </div>

            <div class="text-xs font-semibold text-blue-100">
                Data Koleksi Perpustakaan
            </div>
        </div>

        <div class="grid gap-7 p-5 sm:p-7 md:grid-cols-[230px_1fr]">

            {{-- FOTO SAMPUL --}}
            <div class="mx-auto w-full max-w-[150px] md:mx-0">

                <div class="overflow-hidden rounded-2xl border-4 border-blue-100 bg-blue-50 shadow-lg">
                    @include('admin.buku.partials.sampul', [
                        'bukuSampul' => $buku,
                        'kelasSampul' => 'aspect-[3/4] w-full'
                    ])
                </div>

                <div class="mt-5 text-center">
                    @if ($buku->status === 'Aktif')
                        <span class="inline-flex items-center gap-2 rounded-full px-5 py-2 text-xs font-extrabold"
                              style="background: #e2f6eb; color: #167344;">
                            <span>●</span> Aktif
                        </span>
                    @else
                        <span class="inline-flex items-center gap-2 rounded-full px-5 py-2 text-xs font-extrabold"
                              style="background: #feecec; color: #b42323;">
                            <span>●</span> Tidak Aktif
                        </span>
                    @endif
                </div>

                <div class="mt-5 rounded-xl p-4 text-center"
                     style="background: linear-gradient(145deg, #10264d, #234b80);">
                    <p class="text-xs font-semibold text-blue-100">
                        Stok Tersedia
                    </p>
                    <p class="mt-1 text-3xl font-extrabold text-white">
                        {{ max(0, $buku->stok - $buku->stok_direservasi) }}
                    </p>
                    <p class="mt-1 text-xs text-blue-100">
                        Eksemplar
                    </p>
                </div>
            </div>

            {{-- INFORMASI BUKU --}}
            <div class="min-w-0">

                <div class="rounded-xl border border-blue-100 p-5"
                     style="background: linear-gradient(120deg, #edf4ff, #f8faff);">

                    <p class="text-xs font-extrabold uppercase tracking-[1.5px]"
                       style="color: #bd9140;">
                        {{ $buku->kategori->nama_kategori ?? 'Tanpa Kategori' }}
                    </p>

                    <h2 class="mt-2 break-words text-2xl font-extrabold leading-tight sm:text-3xl"
                        style="color: #10264d;">
                        {{ $buku->judul }}
                    </h2>

                    <p class="mt-3 text-sm text-slate-600">
                        Ditulis oleh
                        <span class="font-bold" style="color: #19396c;">
                            {{ $buku->penulis }}
                        </span>
                    </p>
                </div>

                {{-- RINCIAN INFORMASI --}}
                <div class="mt-5">
                    <div class="mb-4 flex items-center gap-3">
                        <div class="h-7 w-1.5 rounded-full"
                             style="background: #e3bd68;"></div>
                        <h3 class="font-extrabold" style="color: #10264d;">
                            Rincian Informasi Buku
                        </h3>
                    </div>

                    <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">

                        @php
                            $informasiBuku = [
                                ['label' => 'Kode Buku', 'value' => $buku->kode_buku, 'icon' => '▣'],
                                ['label' => 'Penerbit', 'value' => $buku->penerbit, 'icon' => '▤'],
                                ['label' => 'Tahun Terbit', 'value' => $buku->tahun_terbit, 'icon' => '▦'],
                                ['label' => 'Harga Buku', 'value' => 'Rp ' . number_format($buku->harga_buku, 0, ',', '.'), 'icon' => 'Rp'],
                                ['label' => 'Lokasi Rak', 'value' => $buku->lokasi_rak, 'icon' => '⌖'],
                                ['label' => 'Jumlah Stok', 'value' => $buku->stok . ' Eksemplar', 'icon' => '▤'],
                                ['label' => 'Stok Direservasi', 'value' => $buku->stok_direservasi . ' Eksemplar', 'icon' => '◷'],
                            ];
                        @endphp

                        @foreach ($informasiBuku as $info)
                            <div class="flex min-w-0 items-start gap-3 rounded-xl border border-blue-100 p-4"
                                 style="background: #f3f7ff;">

                                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg text-sm font-extrabold"
                                     style="background: #10264d; color: #e3bd68;">
                                    {{ $info['icon'] }}
                                </div>

                                <div class="min-w-0">
                                    <p class="text-xs font-medium text-slate-500">
                                        {{ $info['label'] }}
                                    </p>
                                    <p class="mt-1 break-words text-sm font-extrabold"
                                       style="color: #10264d;">
                                        {{ $info['value'] ?: '-' }}
                                    </p>
                                </div>
                            </div>
                        @endforeach

                        {{-- STOK TERSEDIA --}}
                        <div class="flex min-w-0 items-start gap-3 rounded-xl border p-4"
                             style="background: #e8f0ff; border-color: #c7d9f5;">

                            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg text-sm font-extrabold"
                                 style="background: #19396c; color: #e3bd68;">
                                ✓
                            </div>

                            <div class="min-w-0">
                                <p class="text-xs font-semibold" style="color: #315b8d;">
                                    Stok Tersedia
                                </p>
                                <p class="mt-1 text-sm font-extrabold"
                                   style="color: #10264d;">
                                    {{ max(0, $buku->stok - $buku->stok_direservasi) }} Eksemplar
                                </p>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>

        {{-- DESKRIPSI --}}
        <div class="border-t border-blue-100 p-5 sm:p-7"
             style="background: #f4f7fd;">

            <div class="flex items-center gap-3">
                <div class="flex h-10 w-10 items-center justify-center rounded-xl text-lg"
                     style="background: #10264d; color: #e3bd68;">
                    ≡
                </div>

                <div>
                    <h3 class="font-extrabold" style="color: #10264d;">
                        Deskripsi Buku
                    </h3>
                    <p class="text-xs text-slate-500">
                        Keterangan dan gambaran umum koleksi buku
                    </p>
                </div>
            </div>

            <div class="mt-4 rounded-xl border border-blue-100 bg-white p-5">
                <p class="whitespace-pre-line text-sm leading-7 text-slate-600">
                    {{ $buku->deskripsi ?: 'Belum ada deskripsi untuk buku ini.' }}
                </p>
            </div>
        </div>

        {{-- INFORMASI WAKTU --}}
        <div class="flex flex-col gap-3 border-t border-blue-100 px-5 py-5 sm:flex-row sm:justify-between sm:px-7"
             style="background: #eaf1fc;">

            <div>
                <p class="text-xs font-semibold text-slate-500">
                    Ditambahkan
                </p>
                <p class="mt-1 text-sm font-bold" style="color: #10264d;">
                    {{ $buku->created_at?->format('d-m-Y H:i') ?? '-' }}
                </p>
            </div>

            <div>
                <p class="text-xs font-semibold text-slate-500">
                    Terakhir diperbarui
                </p>
                <p class="mt-1 text-sm font-bold" style="color: #10264d;">
                    {{ $buku->updated_at?->format('d-m-Y H:i') ?? '-' }}
                </p>
            </div>
        </div>
    </div>

    {{-- TOMBOL BAWAH --}}
    <div class="flex flex-col-reverse gap-3 sm:flex-row sm:justify-between">
        <a href="{{ route('admin.buku.index') }}"
           class="inline-flex items-center justify-center rounded-xl border border-blue-200 px-6 py-3 text-sm font-bold transition hover:bg-blue-50"
           style="color: #19396c;">
            ← Kembali ke Daftar Buku
        </a>

        <a href="{{ route('admin.buku.edit', $buku->id) }}"
           class="inline-flex items-center justify-center rounded-xl px-6 py-3 text-sm font-extrabold shadow-md transition hover:opacity-90"
           style="background: #10264d; color: white;">
            ✎ Edit Data Buku
        </a>
    </div>

</div>
@endsection