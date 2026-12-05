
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
            Tambah Kategori Buku
        </h1>

        <p class="mt-1 text-sm text-slate-500">
            Tambahkan kategori baru untuk mengelompokkan koleksi buku perpustakaan.
        </p>
    </div>

    {{-- Form --}}
    <div class="max-w-3xl rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">

        <div class="mb-6 border-b border-slate-100 pb-4">
            <h2 class="text-lg font-bold text-slate-800">
                Informasi Kategori
            </h2>
            <p class="mt-1 text-sm text-slate-500">
                Lengkapi informasi kategori di bawah ini.
            </p>
        </div>

        @if($errors->any())
            <div class="mb-5 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
                <p class="mb-2 font-semibold">Periksa kembali data yang kamu masukkan:</p>
                <ul class="list-inside list-disc">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.kategori.store') }}" method="POST">
            @csrf

            {{-- Nama Kategori --}}
            <div class="mb-5">
                <label for="nama_kategori"
                       class="mb-2 block text-sm font-semibold text-slate-700">
                    Nama Kategori <span class="text-red-500">*</span>
                </label>

                <input type="text"
                       id="nama_kategori"
                       name="nama_kategori"
                       value="{{ old('nama_kategori') }}"
                       placeholder="Contoh: Teknologi, Pendidikan, Sejarah"
                       maxlength="100"
                       required
                       class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm text-slate-700 outline-none transition focus:border-blue-700 focus:ring-2 focus:ring-blue-100">

                <p class="mt-2 text-xs text-slate-400">
                    Nama kategori maksimal 100 karakter.
                </p>
            </div>

            {{-- Deskripsi --}}
            <div class="mb-6">
                <label for="deskripsi"
                       class="mb-2 block text-sm font-semibold text-slate-700">
                    Deskripsi Kategori
                </label>

                <textarea id="deskripsi"
                          name="deskripsi"
                          rows="5"
                          placeholder="Tuliskan penjelasan singkat mengenai kategori buku ini..."
                          class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm text-slate-700 outline-none transition focus:border-blue-700 focus:ring-2 focus:ring-blue-100">{{ old('deskripsi') }}</textarea>

                <p class="mt-2 text-xs text-slate-400">
                    Deskripsi bersifat opsional.
                </p>
            </div>

            {{-- Tombol --}}
            <div class="flex flex-col-reverse gap-3 border-t border-slate-100 pt-5 sm:flex-row sm:justify-end">

                <a href="{{ route('admin.kategori.index') }}"
                   class="rounded-xl border border-slate-300 px-6 py-3 text-center text-sm font-semibold text-slate-600 hover:bg-slate-50">
                    Batal
                </a>

                <button type="submit"
                        class="rounded-xl bg-blue-900 px-6 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-800">
                    Simpan Kategori
                </button>

            </div>
        </form>
    </div>
</div>
@endsection
