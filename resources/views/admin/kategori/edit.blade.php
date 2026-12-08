
@extends('layouts.app')

@section('content')
<div class="mx-auto max-w-5xl space-y-6">

    {{-- HEADER --}}
    <div class="overflow-hidden rounded-2xl shadow-lg"
         style="background: linear-gradient(120deg, #091a36, #183d73);">

        <div class="p-6 sm:p-8">
            <a href="{{ route('admin.kategori.index') }}"
               class="inline-flex items-center gap-2 text-sm font-semibold text-blue-100 transition hover:text-[#e3bd68]">
                ← Kembali ke Kategori Buku
            </a>

            <div class="mt-6">
                <p class="text-xs font-extrabold uppercase tracking-[2px]"
                   style="color: #e3bd68;">
                    MANAJEMEN KOLEKSI
                </p>

                <h1 class="mt-2 text-2xl font-extrabold text-white sm:text-3xl">
                    Edit Kategori Buku
                </h1>

                <p class="mt-2 text-sm leading-6 text-blue-100">
                    Perbarui informasi kategori buku perpustakaan.
                </p>
            </div>
        </div>

        <div class="h-1.5" style="background: #e3bd68;"></div>
    </div>

    {{-- FORM EDIT --}}
    <div class="overflow-hidden rounded-2xl border border-blue-100 bg-white shadow-md">

        {{-- JUDUL FORM --}}
        <div class="flex items-center gap-4 px-5 py-5 sm:px-7"
             style="background: linear-gradient(110deg, #10264d, #234b80);">

            <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl text-xl font-extrabold"
                 style="background: rgba(227,189,104,.18); color: #f5dfa1;">
                ✎
            </div>

            <div>
                <h2 class="font-extrabold text-white sm:text-lg">
                    Informasi Kategori
                </h2>
                <p class="mt-1 text-xs text-blue-100">
                    Ubah informasi kategori sesuai kebutuhan.
                </p>
            </div>
        </div>

        <div class="p-5 sm:p-7">

            {{-- ERROR VALIDASI --}}
            @if($errors->any())
                <div class="mb-6 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
                    <p class="mb-2 font-bold">
                        Periksa kembali data yang kamu masukkan:
                    </p>

                    <ul class="list-inside list-disc space-y-1">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('admin.kategori.update', $kategori->id) }}"
                  method="POST">

                @csrf
                @method('PUT')

                {{-- DATA KATEGORI --}}
                <div class="rounded-xl border border-blue-100 p-5 sm:p-6"
                     style="background: #f3f7ff;">

                    <div class="mb-5 flex items-center gap-3 border-b border-blue-100 pb-4">
                        <div class="h-7 w-1.5 rounded-full"
                             style="background: #e3bd68;"></div>

                        <div>
                            <h3 class="font-extrabold" style="color: #10264d;">
                                Data Kategori
                            </h3>
                            <p class="mt-1 text-xs text-slate-500">
                                Perbarui nama dan deskripsi kategori buku.
                            </p>
                        </div>
                    </div>

                    {{-- NAMA KATEGORI --}}
                    <div class="mb-6">
                        <label for="nama_kategori"
                               class="mb-2 block text-sm font-bold"
                               style="color: #19396c;">
                            Nama Kategori
                            <span class="text-red-500">*</span>
                        </label>

                        <input
                            type="text"
                            id="nama_kategori"
                            name="nama_kategori"
                            value="{{ old('nama_kategori', $kategori->nama_kategori) }}"
                            placeholder="Masukkan nama kategori..."
                            maxlength="100"
                            required
                            class="w-full rounded-xl border border-blue-200 bg-white px-4 py-3 text-sm text-slate-700 outline-none transition placeholder:text-slate-400 focus:border-blue-500 focus:ring-2 focus:ring-blue-100"
                        >

                        <p class="mt-2 text-xs text-slate-500">
                            Nama kategori maksimal 100 karakter.
                        </p>

                        @error('nama_kategori')
                            <p class="mt-2 text-xs font-semibold text-red-600">
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    {{-- DESKRIPSI --}}
                    <div>
                        <label for="deskripsi"
                               class="mb-2 block text-sm font-bold"
                               style="color: #19396c;">
                            Deskripsi Kategori
                        </label>

                        <textarea
                            id="deskripsi"
                            name="deskripsi"
                            rows="5"
                            placeholder="Tuliskan deskripsi kategori..."
                            class="w-full rounded-xl border border-blue-200 bg-white px-4 py-3 text-sm text-slate-700 outline-none transition placeholder:text-slate-400 focus:border-blue-500 focus:ring-2 focus:ring-blue-100"
                        >{{ old('deskripsi', $kategori->deskripsi) }}</textarea>

                        <p class="mt-2 text-xs text-slate-500">
                            Deskripsi bersifat opsional.
                        </p>

                        @error('deskripsi')
                            <p class="mt-2 text-xs font-semibold text-red-600">
                                {{ $message }}
                            </p>
                        @enderror
                    </div>
                </div>

                {{-- TOMBOL --}}
                <div class="mt-6 flex flex-col-reverse gap-3 border-t border-blue-100 pt-5 sm:flex-row sm:justify-end">

                    <a href="{{ route('admin.kategori.index') }}"
                       class="inline-flex items-center justify-center rounded-xl border border-blue-200 bg-white px-6 py-3 text-sm font-bold transition hover:bg-blue-50"
                       style="color: #19396c;">
                        Batal
                    </a>

                    <button type="submit"
                            class="inline-flex items-center justify-center gap-2 rounded-xl px-6 py-3 text-sm font-extrabold text-white shadow-md transition hover:opacity-90"
                            style="background: #10264d;">
                        ✓ Simpan Perubahan
                    </button>

                </div>
            </form>
        </div>
    </div>

</div>
@endsection
