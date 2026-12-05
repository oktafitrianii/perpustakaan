
@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-slate-50 p-6">

    <div class="mb-6">
        <a href="{{ route('admin.kategori.index') }}"
           class="mb-3 inline-flex items-center gap-2 text-sm font-medium text-blue-800 hover:text-blue-600">
            ← Kembali ke Kategori Buku
        </a>

        <h1 class="text-2xl font-bold text-slate-800">
            Edit Kategori Buku
        </h1>

        <p class="mt-1 text-sm text-slate-500">
            Perbarui informasi kategori buku perpustakaan.
        </p>
    </div>

    <div class="max-w-3xl rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">

        <div class="mb-6 border-b border-slate-100 pb-4">
            <h2 class="text-lg font-bold text-slate-800">
                Informasi Kategori
            </h2>
            <p class="mt-1 text-sm text-slate-500">
                Ubah informasi kategori sesuai kebutuhan.
            </p>
        </div>

        @if($errors->any())
            <div class="mb-5 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
                <ul class="list-inside list-disc">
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

            <div class="mb-5">
                <label for="nama_kategori"
                       class="mb-2 block text-sm font-semibold text-slate-700">
                    Nama Kategori <span class="text-red-500">*</span>
                </label>

                <input type="text"
                       id="nama_kategori"
                       name="nama_kategori"
                       value="{{ old('nama_kategori', $kategori->nama_kategori) }}"
                       maxlength="100"
                       required
                       class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm text-slate-700 outline-none focus:border-blue-700 focus:ring-2 focus:ring-blue-100">
            </div>

            <div class="mb-6">
                <label for="deskripsi"
                       class="mb-2 block text-sm font-semibold text-slate-700">
                    Deskripsi Kategori
                </label>

                <textarea id="deskripsi"
                          name="deskripsi"
                          rows="5"
                          placeholder="Tuliskan deskripsi kategori..."
                          class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm text-slate-700 outline-none focus:border-blue-700 focus:ring-2 focus:ring-blue-100">{{ old('deskripsi', $kategori->deskripsi) }}</textarea>
            </div>

            <div class="flex flex-col-reverse gap-3 border-t border-slate-100 pt-5 sm:flex-row sm:justify-end">

                <a href="{{ route('admin.kategori.index') }}"
                   class="rounded-xl border border-slate-300 px-6 py-3 text-center text-sm font-semibold text-slate-600 hover:bg-slate-50">
                    Batal
                </a>

                <button type="submit"
                        class="rounded-xl bg-blue-900 px-6 py-3 text-sm font-semibold text-white shadow-sm hover:bg-blue-800">
                    Simpan Perubahan
                </button>

            </div>
        </form>
    </div>
</div>
@endsection