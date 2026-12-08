
@extends('layouts.app')

@section('content')
<div class="mx-auto max-w-6xl space-y-6">

    {{-- HEADER --}}
    <div class="overflow-hidden rounded-2xl shadow-lg"
         style="background: linear-gradient(120deg, #091a36, #183d73);">

        <div class="p-6 sm:p-8">
            <a href="{{ route('admin.kategori.index') }}"
               class="inline-flex items-center gap-2 text-sm font-semibold text-blue-100 transition hover:text-[#e3bd68]">
                ← Kembali ke Kategori Buku
            </a>

            <div class="mt-6 flex flex-col justify-between gap-5 sm:flex-row sm:items-end">
                <div>
                    <p class="text-xs font-extrabold uppercase tracking-[2px]"
                       style="color: #e3bd68;">
                        MANAJEMEN KOLEKSI
                    </p>

                    <h1 class="mt-2 text-2xl font-extrabold text-white sm:text-3xl">
                        Detail Kategori Buku
                    </h1>

                    <p class="mt-2 text-sm leading-6 text-blue-100">
                        Informasi lengkap kategori koleksi perpustakaan.
                    </p>
                </div>

                <a href="{{ route('admin.kategori.edit', $kategori->id) }}"
                   class="inline-flex items-center justify-center gap-2 rounded-xl px-5 py-3 text-sm font-extrabold shadow-lg transition hover:-translate-y-0.5"
                   style="background: #e3bd68; color: #10264d;">
                    ✎ Edit Kategori
                </a>
            </div>
        </div>

        <div class="h-1.5" style="background: #e3bd68;"></div>
    </div>

    {{-- INFORMASI KATEGORI --}}
    <div class="overflow-hidden rounded-2xl border border-blue-100 bg-white shadow-md">

        {{-- IDENTITAS KATEGORI --}}
        <div class="flex flex-col gap-4 border-b border-blue-100 p-5 sm:flex-row sm:items-center sm:justify-between sm:p-7"
             style="background: linear-gradient(110deg, #10264d, #234b80);">

            <div>
                <span class="inline-flex rounded-full px-3 py-1 text-xs font-extrabold"
                      style="background: rgba(227,189,104,.18); color: #f5dfa1;">
                    INFORMASI KATEGORI
                </span>

                <h2 class="mt-3 break-words text-2xl font-extrabold text-white sm:text-3xl">
                    {{ $kategori->nama_kategori }}
                </h2>

                <p class="mt-2 text-sm text-blue-100">
                    ID Kategori: {{ $kategori->id }}
                </p>
            </div>

            <div class="flex h-16 w-16 shrink-0 items-center justify-center rounded-2xl text-3xl"
                 style="background: rgba(227,189,104,.18); color: #f5dfa1;">
                ▤
            </div>
        </div>

        <div class="space-y-7 p-5 sm:p-7">

            {{-- RINGKASAN --}}
            <div>
                <div class="mb-4 flex items-center gap-3">
                    <div class="h-7 w-1.5 rounded-full"
                         style="background: #e3bd68;"></div>

                    <h3 class="font-extrabold" style="color: #10264d;">
                        Ringkasan Kategori
                    </h3>
                </div>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">

                    <div class="rounded-xl border border-blue-100 p-5"
                         style="background: linear-gradient(135deg, #10264d, #315b8d);">

                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-semibold text-blue-100">
                                    Nama Kategori
                                </p>

                                <h3 class="mt-2 break-words text-xl font-extrabold text-white">
                                    {{ $kategori->nama_kategori }}
                                </h3>
                            </div>

                            <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl text-xl"
                                 style="background: rgba(227,189,104,.18); color: #f5dfa1;">
                                ▤
                            </div>
                        </div>

                        <div class="mt-5 h-1 rounded-full bg-white/20">
                            <div class="h-1 w-1/2 rounded-full"
                                 style="background: #e3bd68;"></div>
                        </div>
                    </div>

                    <div class="rounded-xl border border-blue-100 p-5"
                         style="background: linear-gradient(135deg, #10264d, #315b8d);">

                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-semibold text-blue-100">
                                    Jumlah Buku
                                </p>

                                <h3 class="mt-2 text-3xl font-extrabold text-white">
                                    {{ $kategori->buku->count() }}
                                </h3>

                                <p class="mt-1 text-xs text-blue-100">
                                    Buku dalam kategori ini
                                </p>
                            </div>

                            <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl text-xl"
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
            </div>

            {{-- DESKRIPSI --}}
            <div>
                <div class="mb-4 flex items-center gap-3">
                    <div class="h-7 w-1.5 rounded-full"
                         style="background: #e3bd68;"></div>

                    <h3 class="font-extrabold" style="color: #10264d;">
                        Deskripsi Kategori
                    </h3>
                </div>

                <div class="rounded-xl border border-blue-100 p-5"
                     style="background: #f3f7ff;">

                    <p class="whitespace-pre-line text-sm leading-7 text-slate-600">
                        {{ $kategori->deskripsi ?: 'Belum ada deskripsi untuk kategori ini.' }}
                    </p>
                </div>
            </div>

            {{-- DAFTAR BUKU --}}
            <div>

                <div class="mb-4 flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <div class="flex items-center gap-3">
                            <div class="h-7 w-1.5 rounded-full"
                                 style="background: #e3bd68;"></div>

                            <h3 class="font-extrabold" style="color: #10264d;">
                                Daftar Buku dalam Kategori Ini
                            </h3>
                        </div>

                        <p class="mt-2 text-xs text-slate-500">
                            Koleksi buku yang terdaftar pada kategori ini.
                        </p>
                    </div>

                    <span class="w-fit rounded-lg px-3 py-2 text-xs font-extrabold"
                          style="background: #eaf1fc; color: #19396c;">
                        {{ $kategori->buku->count() }} Buku
                    </span>
                </div>

                <div class="table-responsive rounded-xl border border-blue-100">
                    <table class="w-full min-w-[750px] text-left text-sm">

                        <thead style="background: #10264d; color: white;">
                            <tr>
                                <th class="px-5 py-4 font-bold">No.</th>
                                <th class="px-5 py-4 font-bold">Kode Buku</th>
                                <th class="px-5 py-4 font-bold">Judul Buku</th>
                                <th class="px-5 py-4 font-bold">Penulis</th>
                                <th class="px-5 py-4 text-center font-bold">Stok</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-blue-100">

                            @forelse($kategori->buku as $index => $buku)
                                <tr class="transition hover:bg-blue-50/70">

                                    <td class="px-5 py-4 font-semibold text-slate-500">
                                        {{ $index + 1 }}
                                    </td>

                                    <td class="px-5 py-4 font-bold"
                                        style="color: #19396c;">
                                        {{ $buku->kode_buku }}
                                    </td>

                                    <td class="px-5 py-4 font-extrabold"
                                        style="color: #10264d;">
                                        {{ $buku->judul }}
                                    </td>

                                    <td class="px-5 py-4 text-slate-600">
                                        {{ $buku->penulis }}
                                    </td>

                                    <td class="px-5 py-4 text-center">
                                        <span class="inline-flex rounded-full px-3 py-1.5 text-xs font-extrabold"
                                              style="background: #eaf1fc; color: #19396c;">
                                            {{ $buku->stok }} Eksemplar
                                        </span>
                                    </td>

                                </tr>

                            @empty
                                <tr>
                                    <td colspan="5" class="px-5 py-12 text-center">
                                        <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl text-2xl"
                                             style="background: #eaf1fc; color: #19396c;">
                                            ▣
                                        </div>

                                        <p class="mt-4 font-extrabold"
                                           style="color: #10264d;">
                                            Belum Ada Buku
                                        </p>

                                        <p class="mt-1 text-sm text-slate-500">
                                            Belum ada buku yang terdaftar dalam kategori ini.
                                        </p>
                                    </td>
                                </tr>
                            @endforelse

                        </tbody>
                    </table>
                </div>
            </div>

            {{-- TOMBOL KEMBALI --}}
            <div class="border-t border-blue-100 pt-5">
                <a href="{{ route('admin.kategori.index') }}"
                   class="inline-flex items-center justify-center rounded-xl border border-blue-200 bg-white px-6 py-3 text-sm font-bold transition hover:bg-blue-50"
                   style="color: #19396c;">
                    ← Kembali ke Daftar Kategori
                </a>
            </div>

        </div>
    </div>

</div>
@endsection
