
@extends('layouts.app')

@section('content')
<div class="mx-auto max-w-7xl space-y-6">

    {{-- HEADER --}}
    <div class="overflow-hidden rounded-2xl shadow-lg"
         style="background: linear-gradient(120deg, #091a36, #183d73);">

        <div class="flex flex-col justify-between gap-5 p-6 sm:flex-row sm:items-center sm:p-8">
            <div>
                <p class="text-xs font-extrabold uppercase tracking-[2px]"
                   style="color: #e3bd68;">
                    MANAJEMEN KOLEKSI
                </p>

                <h1 class="mt-2 text-2xl font-extrabold text-white sm:text-3xl">
                    Kategori Buku
                </h1>

                <p class="mt-2 text-sm leading-6 text-blue-100">
                    Kelola dan atur kategori koleksi buku perpustakaan.
                </p>
            </div>

            <a href="{{ route('admin.kategori.create') }}"
               class="inline-flex items-center justify-center gap-2 rounded-xl px-5 py-3 text-sm font-extrabold shadow-lg transition hover:-translate-y-0.5"
               style="background: #e3bd68; color: #10264d;">
                + Tambah Kategori
            </a>
        </div>

        <div class="h-1.5" style="background: #e3bd68;"></div>
    </div>

    {{-- ALERT --}}
    @if(session('success'))
        <div class="rounded-xl border border-green-200 bg-green-50 p-4 text-sm font-medium text-green-700">
            ✓ {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="rounded-xl border border-red-200 bg-red-50 p-4 text-sm font-medium text-red-700">
            ⚠ {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
            <p class="mb-2 font-bold">Terdapat kesalahan:</p>
            <ul class="list-inside list-disc space-y-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- STATISTIK --}}
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">

        <div class="relative overflow-hidden rounded-2xl p-5 shadow-md"
             style="background: linear-gradient(135deg, #10264d, #315b8d);">

            <div class="absolute -right-5 -top-8 h-28 w-28 rounded-full opacity-10"
                 style="background: white;"></div>

            <div class="relative flex items-center justify-between">
                <div>
                    <p class="text-sm font-semibold text-blue-100">
                        Total Kategori
                    </p>
                    <h2 class="mt-2 text-3xl font-extrabold text-white">
                        {{ $totalKategori }}
                    </h2>
                    <p class="mt-1 text-xs text-blue-100">
                        Kategori koleksi buku
                    </p>
                </div>

                <div class="flex h-12 w-12 items-center justify-center rounded-xl text-xl font-extrabold"
                     style="background: rgba(227,189,104,.18); color: #f5dfa1;">
                    ▤
                </div>
            </div>

            <div class="mt-5 h-1 rounded-full bg-white/20">
                <div class="h-1 w-1/2 rounded-full"
                     style="background: #e3bd68;"></div>
            </div>
        </div>

        <div class="relative overflow-hidden rounded-2xl p-5 shadow-md"
             style="background: linear-gradient(135deg, #10264d, #315b8d);">

            <div class="absolute -right-5 -top-8 h-28 w-28 rounded-full opacity-10"
                 style="background: white;"></div>

            <div class="relative flex items-center justify-between">
                <div>
                    <p class="text-sm font-semibold text-blue-100">
                        Total Buku
                    </p>
                    <h2 class="mt-2 text-3xl font-extrabold text-white">
                        {{ $totalBuku }}
                    </h2>
                    <p class="mt-1 text-xs text-blue-100">
                        Seluruh koleksi buku
                    </p>
                </div>

                <div class="flex h-12 w-12 items-center justify-center rounded-xl text-xl font-extrabold"
                     style="background: rgba(227,189,104,.18); color: #f5dfa1;">
                    ▣
                </div>
            </div>

            <div class="mt-5 h-1 rounded-full bg-white/20">
                <div class="h-1 w-1/2 rounded-full"
                     style="background: #e3bd68;"></div>
            </div>
        </div>
    </div>

    {{-- TABEL KATEGORI --}}
    <div class="overflow-hidden rounded-2xl border border-blue-100 bg-white shadow-md">

        {{-- HEADER TABEL --}}
        <div class="flex flex-col gap-2 border-b border-blue-100 px-5 py-5 sm:flex-row sm:items-center sm:justify-between sm:px-6"
             style="background: linear-gradient(110deg, #10264d, #234b80);">

            <div>
                <h2 class="text-base font-extrabold text-white sm:text-lg">
                    Daftar Kategori Buku
                </h2>
                <p class="mt-1 text-xs text-blue-100">
                    Data kategori koleksi perpustakaan
                </p>
            </div>

            <span class="w-fit rounded-lg px-3 py-2 text-xs font-bold"
                  style="background: rgba(227,189,104,.18); color: #f5dfa1;">
                DATA KATEGORI
            </span>
        </div>

        <div class="p-5 sm:p-6">

            {{-- PENCARIAN --}}
            <form action="{{ route('admin.kategori.index') }}"
                  method="GET"
                  class="mb-6 rounded-xl border border-blue-100 p-4"
                  style="background: #f1f6ff;">

                <label class="mb-2 block text-xs font-extrabold uppercase tracking-wide"
                       style="color: #19396c;">
                    Cari Kategori
                </label>

                <div class="flex flex-col gap-3 sm:flex-row">
                    <input
                        type="text"
                        name="cari"
                        value="{{ request('cari') }}"
                        placeholder="Masukkan nama kategori..."
                        class="w-full rounded-xl border border-blue-200 bg-white px-4 py-3 text-sm outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-100 sm:max-w-md"
                    >

                    <div class="flex flex-wrap gap-2">
                        <button type="submit"
                                class="rounded-xl px-6 py-3 text-sm font-bold text-white transition hover:opacity-90"
                                style="background: #10264d;">
                            Cari
                        </button>

                        <a href="{{ route('admin.kategori.index') }}"
                           class="rounded-xl border border-blue-200 bg-white px-6 py-3 text-center text-sm font-bold transition hover:bg-blue-50"
                           style="color: #19396c;">
                            Reset
                        </a>
                    </div>
                </div>
            </form>

            {{-- INFORMASI JUMLAH DATA --}}
            <div class="mb-4 flex flex-col gap-1 sm:flex-row sm:items-center sm:justify-between">
                <p class="text-sm font-bold" style="color: #10264d;">
                    Data Kategori
                </p>

                <p class="text-xs text-slate-500">
                    Menampilkan
                    {{ $kategori->firstItem() ?? 0 }}–{{ $kategori->lastItem() ?? 0 }}
                    dari {{ $kategori->total() }} kategori
                </p>
            </div>

            {{-- TABEL --}}
            <div class="table-responsive rounded-xl border border-blue-100">
                <table class="w-full min-w-[850px] text-left text-sm">

                    <thead style="background: #10264d; color: white;">
                        <tr>
                            <th class="px-5 py-4 font-bold">No.</th>
                            <th class="px-5 py-4 font-bold">Nama Kategori</th>
                            <th class="px-5 py-4 font-bold">Deskripsi</th>
                            <th class="px-5 py-4 text-center font-bold">Jumlah Buku</th>
                            <th class="px-5 py-4 text-center font-bold">Aksi</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-blue-100">

                        @forelse($kategori as $index => $item)
                            <tr class="transition hover:bg-blue-50/70">

                                <td class="px-5 py-4 font-semibold text-slate-500">
                                    {{ $kategori->firstItem() + $index }}
                                </td>

                                <td class="px-5 py-4">
                                    <div class="flex items-center gap-3">
                                        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg text-base font-extrabold"
                                             style="background: #eaf1fc; color: #19396c;">
                                            ▤
                                        </div>

                                        <span class="font-extrabold" style="color: #10264d;">
                                            {{ $item->nama_kategori }}
                                        </span>
                                    </div>
                                </td>

                                <td class="max-w-sm px-5 py-4 leading-6 text-slate-500">
                                    {{ $item->deskripsi ?: '-' }}
                                </td>

                                <td class="px-5 py-4 text-center">
                                    <span class="inline-flex rounded-full px-3 py-2 text-xs font-extrabold"
                                          style="background: #eaf1fc; color: #19396c;">
                                        {{ $item->buku_count }} buku
                                    </span>
                                </td>

                                <td class="px-5 py-4">
                                    <div class="flex justify-center gap-2">

                                        <a href="{{ route('admin.kategori.show', $item->id) }}"
                                           class="rounded-lg px-3 py-2 text-xs font-bold transition hover:opacity-80"
                                           style="background: #eaf1fc; color: #19396c;">
                                            Detail
                                        </a>

                                        <a href="{{ route('admin.kategori.edit', $item->id) }}"
                                           class="rounded-lg px-3 py-2 text-xs font-bold transition hover:opacity-80"
                                           style="background: #fff5dc; color: #956b20;">
                                            Edit
                                        </a>

                                        <form action="{{ route('admin.kategori.destroy', $item->id) }}"
                                              method="POST"
                                              onsubmit="return confirm('Yakin ingin menghapus kategori ini?')">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="rounded-lg bg-red-50 px-3 py-2 text-xs font-bold text-red-700 transition hover:bg-red-100">
                                                Hapus
                                            </button>
                                        </form>

                                    </div>
                                </td>
                            </tr>

                        @empty
                            <tr>
                                <td colspan="5" class="px-5 py-12 text-center">
                                    <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl text-2xl"
                                         style="background: #eaf1fc; color: #19396c;">
                                        ▤
                                    </div>

                                    <p class="mt-4 font-extrabold" style="color: #10264d;">
                                        Belum Ada Data Kategori
                                    </p>

                                    <p class="mt-1 text-sm text-slate-500">
                                        Silakan tambahkan kategori buku terlebih dahulu.
                                    </p>

                                    <a href="{{ route('admin.kategori.create') }}"
                                       class="mt-4 inline-flex rounded-xl px-5 py-3 text-sm font-bold text-white"
                                       style="background: #10264d;">
                                        + Tambah Kategori
                                    </a>
                                </td>
                            </tr>
                        @endforelse

                    </tbody>
                </table>
            </div>

            {{-- PAGINATION --}}
            @if($kategori->hasPages())
                <div class="mt-6 border-t border-blue-100 pt-5">
                    {{ $kategori->links() }}
                </div>
            @endif

        </div>
    </div>

</div>
@endsection
