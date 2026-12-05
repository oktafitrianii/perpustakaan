
@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-slate-50 p-6">

    <div class="mb-6 flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
        <div>
            <h1 class="text-2xl font-bold text-slate-800">Kategori Buku</h1>
            <p class="mt-1 text-sm text-slate-500">
                Kelola kategori koleksi buku perpustakaan.
            </p>
        </div>

        <a href="{{ route('admin.kategori.create') }}"
           class="rounded-xl bg-blue-900 px-5 py-3 text-center text-sm font-semibold text-white shadow hover:bg-blue-800">
            + Tambah Kategori
        </a>
    </div>

    @if(session('success'))
        <div class="mb-4 rounded-xl border border-green-200 bg-green-50 p-4 text-sm text-green-700">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="mb-4 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="mb-4 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
            <ul class="list-inside list-disc">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="mb-6 grid grid-cols-1 gap-4 sm:grid-cols-2">
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-sm text-slate-500">Total Kategori</p>
            <h2 class="mt-2 text-3xl font-bold text-blue-900">
                {{ $totalKategori }}
            </h2>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-sm text-slate-500">Total Buku</p>
            <h2 class="mt-2 text-3xl font-bold text-amber-600">
                {{ $totalBuku }}
            </h2>
        </div>
    </div>

    <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">

        <form action="{{ route('admin.kategori.index') }}" method="GET"
              class="mb-5 flex flex-col gap-3 sm:flex-row">
            <input type="text"
                   name="cari"
                   value="{{ request('cari') }}"
                   placeholder="Cari nama kategori..."
                   class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm focus:border-blue-500 focus:outline-none sm:max-w-md">

            <button type="submit"
                    class="rounded-xl bg-blue-900 px-6 py-3 text-sm font-semibold text-white hover:bg-blue-800">
                Cari
            </button>

            <a href="{{ route('admin.kategori.index') }}"
               class="rounded-xl border border-slate-300 px-6 py-3 text-center text-sm font-semibold text-slate-600 hover:bg-slate-50">
                Reset
            </a>
        </form>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-100 text-slate-600">
                    <tr>
                        <th class="px-4 py-4">No.</th>
                        <th class="px-4 py-4">Nama Kategori</th>
                        <th class="px-4 py-4">Deskripsi</th>
                        <th class="px-4 py-4 text-center">Jumlah Buku</th>
                        <th class="px-4 py-4 text-center">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100">
                    @forelse($kategori as $index => $item)
                        <tr class="hover:bg-slate-50">
                            <td class="px-4 py-4">
                                {{ $kategori->firstItem() + $index }}
                            </td>

                            <td class="px-4 py-4 font-semibold text-slate-800">
                                {{ $item->nama_kategori }}
                            </td>

                            <td class="px-4 py-4 text-slate-500">
                                {{ $item->deskripsi ?: '-' }}
                            </td>

                            <td class="px-4 py-4 text-center">
                                <span class="rounded-full bg-blue-50 px-3 py-1 font-semibold text-blue-800">
                                    {{ $item->buku_count }} buku
                                </span>
                            </td>

                            <td class="px-4 py-4">
                                <div class="flex justify-center gap-2">
                                    <a href="{{ route('admin.kategori.show', $item->id) }}"
                                       class="rounded-lg bg-blue-50 px-3 py-2 font-medium text-blue-700 hover:bg-blue-100">
                                        Detail
                                    </a>

                                    <a href="{{ route('admin.kategori.edit', $item->id) }}"
                                       class="rounded-lg bg-amber-50 px-3 py-2 font-medium text-amber-700 hover:bg-amber-100">
                                        Edit
                                    </a>

                                    <form action="{{ route('admin.kategori.destroy', $item->id) }}"
                                          method="POST"
                                          onsubmit="return confirm('Yakin ingin menghapus kategori ini?')">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="rounded-lg bg-red-50 px-3 py-2 font-medium text-red-700 hover:bg-red-100">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-10 text-center text-slate-500">
                                Belum ada data kategori buku.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-5">
            {{ $kategori->links() }}
        </div>

    </div>
</div>
@endsection
