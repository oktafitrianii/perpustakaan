
@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-slate-50 p-6">

    {{-- Header --}}
    <div class="mb-6">
        <a href="{{ route('admin.kategori.index') }}"
           class="mb-3 inline-flex items-center gap-2 text-sm font-medium text-blue-800 hover:text-blue-600">
            ← Kembali ke Kategori Buku
        </a>

        <h1 class="text-2xl font-bold text-slate-800">
            Detail Kategori Buku
        </h1>

        <p class="mt-1 text-sm text-slate-500">
            Informasi lengkap kategori koleksi perpustakaan.
        </p>
    </div>

    {{-- Informasi Kategori --}}
    <div class="max-w-4xl rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">

        <div class="mb-6 flex flex-col justify-between gap-4 border-b border-slate-100 pb-5 sm:flex-row sm:items-center">
            <div>
                <span class="rounded-full bg-blue-50 px-3 py-1 text-xs font-semibold text-blue-800">
                    Informasi Kategori
                </span>

                <h2 class="mt-3 text-2xl font-bold text-slate-800">
                    {{ $kategori->nama_kategori }}
                </h2>

                <p class="mt-1 text-sm text-slate-500">
                    ID Kategori: {{ $kategori->id }}
                </p>
            </div>

            <a href="{{ route('admin.kategori.edit', $kategori->id) }}"
               class="rounded-xl bg-amber-500 px-5 py-3 text-center text-sm font-semibold text-white shadow-sm hover:bg-amber-600">
                Edit Kategori
            </a>
        </div>

        {{-- Ringkasan --}}
        <div class="mb-6 grid grid-cols-1 gap-4 sm:grid-cols-2">
            <div class="rounded-xl bg-blue-50 p-5">
                <p class="text-sm text-blue-700">Nama Kategori</p>
                <h3 class="mt-2 text-xl font-bold text-blue-950">
                    {{ $kategori->nama_kategori }}
                </h3>
            </div>

            <div class="rounded-xl bg-amber-50 p-5">
                <p class="text-sm text-amber-700">Jumlah Buku</p>
                <h3 class="mt-2 text-3xl font-bold text-amber-700">
                    {{ $kategori->buku->count() }}
                </h3>
            </div>
        </div>

        {{-- Deskripsi --}}
        <div class="mb-8">
            <h3 class="mb-3 font-bold text-slate-800">
                Deskripsi Kategori
            </h3>

            <div class="rounded-xl border border-slate-200 bg-slate-50 p-5 text-sm leading-relaxed text-slate-600">
                {{ $kategori->deskripsi ?: 'Belum ada deskripsi untuk kategori ini.' }}
            </div>
        </div>

        {{-- Daftar Buku --}}
        <div>
            <h3 class="mb-4 text-lg font-bold text-slate-800">
                Daftar Buku dalam Kategori Ini
            </h3>

            <div class="overflow-x-auto rounded-xl border border-slate-200">
                <table class="w-full text-left text-sm">
                    <thead class="bg-slate-100 text-slate-600">
                        <tr>
                            <th class="px-4 py-3">No.</th>
                            <th class="px-4 py-3">Kode Buku</th>
                            <th class="px-4 py-3">Judul Buku</th>
                            <th class="px-4 py-3">Penulis</th>
                            <th class="px-4 py-3">Stok</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-slate-100">
                        @forelse($kategori->buku as $index => $buku)
                            <tr class="hover:bg-slate-50">
                                <td class="px-4 py-3">{{ $index + 1 }}</td>

                                <td class="px-4 py-3 font-medium text-slate-700">
                                    {{ $buku->kode_buku }}
                                </td>

                                <td class="px-4 py-3 font-semibold text-slate-800">
                                    {{ $buku->judul }}
                                </td>

                                <td class="px-4 py-3 text-slate-600">
                                    {{ $buku->penulis }}
                                </td>

                                <td class="px-4 py-3 text-slate-600">
                                    {{ $buku->stok }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-4 py-8 text-center text-slate-500">
                                    Belum ada buku dalam kategori ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Tombol Kembali --}}
        <div class="mt-6 border-t border-slate-100 pt-5">
            <a href="{{ route('admin.kategori.index') }}"
               class="inline-block rounded-xl border border-slate-300 px-6 py-3 text-sm font-semibold text-slate-600 hover:bg-slate-50">
                Kembali
            </a>
        </div>

    </div>
</div>
@endsection
