
@extends('layouts.app')

@section('content')
<div class="space-y-7">

    {{-- HEADER HALAMAN --}}
    <section class="relative overflow-hidden rounded-2xl bg-gradient-to-r from-[#091a36] via-[#10264d] to-[#1d467d] p-6 text-white shadow-lg sm:p-8">
        <div class="absolute -right-10 -top-16 h-48 w-48 rounded-full border-[28px] border-white/5"></div>

        <div class="relative z-10 flex flex-col justify-between gap-5 sm:flex-row sm:items-center">
            <div>
                <p class="text-xs font-extrabold uppercase tracking-[0.2em] text-[#f5dfa1]">
                    Manajemen Koleksi
                </p>
                <h1 class="mt-2 text-2xl font-extrabold sm:text-3xl">
                    Data Buku
                </h1>
                <p class="mt-2 max-w-xl text-sm leading-6 text-blue-100">
                    Kelola dan pantau seluruh koleksi buku Perpustakaan Universitas Prabumulih.
                </p>
            </div>

            <a href="{{ route('admin.buku.create') }}"
               class="inline-flex shrink-0 items-center justify-center gap-2 rounded-xl border border-[#f5dfa1]/30 bg-[#e3bd68] px-5 py-3 text-sm font-extrabold text-[#10264d] shadow-md transition hover:bg-[#f5dfa1]">
                <span class="text-xl">＋</span>
                Tambah Buku
            </a>
        </div>
    </section>

    {{-- NOTIFIKASI --}}
    @if (session('success'))
        <div class="flex items-start gap-3 rounded-xl border border-green-200 bg-green-50 px-5 py-4 text-sm font-semibold text-green-800">
            <span class="text-lg">✓</span>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    @if (session('error'))
        <div class="flex items-start gap-3 rounded-xl border border-red-200 bg-red-50 px-5 py-4 text-sm font-semibold text-red-800">
            <span class="text-lg">!</span>
            <span>{{ session('error') }}</span>
        </div>
    @endif

    {{-- KARTU STATISTIK --}}
    <section>
        <div class="mb-4">
            <p class="text-xs font-extrabold uppercase tracking-[0.18em] text-[#bd9140]">
                Ikhtisar Koleksi
            </p>
            <h2 class="mt-1 text-xl font-extrabold text-[#10264d]">
                Statistik Buku
            </h2>
        </div>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">

            {{-- TOTAL JUDUL --}}
            <article class="relative overflow-hidden rounded-2xl border border-[#31517e] bg-gradient-to-br from-[#10264d] to-[#1d467d] p-5 text-white shadow-md transition hover:-translate-y-1 hover:shadow-lg">
                <div class="absolute -right-5 -top-7 h-24 w-24 rounded-full bg-white/5"></div>
                <div class="relative flex items-center justify-between gap-3">
                    <div>
                        <p class="text-sm font-medium text-blue-100">Total Judul Buku</p>
                        <h3 class="mt-3 text-3xl font-extrabold">
                            {{ number_format($totalBuku, 0, ',', '.') }}
                        </h3>
                    </div>
                    <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl border border-[#e3bd68]/40 bg-[#e3bd68]/15 text-2xl text-[#f5dfa1]">
                        📚
                    </div>
                </div>
                <p class="relative mt-5 border-t border-white/15 pt-3 text-xs text-blue-100">
                    Seluruh koleksi terdaftar
                </p>
                <div class="absolute bottom-0 left-0 h-1 w-full bg-gradient-to-r from-[#bd9140] to-[#f5dfa1]"></div>
            </article>

            {{-- TOTAL STOK --}}
            <article class="relative overflow-hidden rounded-2xl border border-[#31517e] bg-gradient-to-br from-[#10264d] to-[#1d467d] p-5 text-white shadow-md transition hover:-translate-y-1 hover:shadow-lg">
                <div class="absolute -right-5 -top-7 h-24 w-24 rounded-full bg-white/5"></div>
                <div class="relative flex items-center justify-between gap-3">
                    <div>
                        <p class="text-sm font-medium text-blue-100">Total Stok Buku</p>
                        <h3 class="mt-3 text-3xl font-extrabold">
                            {{ number_format($totalStok, 0, ',', '.') }}
                        </h3>
                    </div>
                    <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl border border-[#e3bd68]/40 bg-[#e3bd68]/15 text-2xl text-[#f5dfa1]">
                        📖
                    </div>
                </div>
                <p class="relative mt-5 border-t border-white/15 pt-3 text-xs text-blue-100">
                    Jumlah eksemplar buku
                </p>
                <div class="absolute bottom-0 left-0 h-1 w-full bg-gradient-to-r from-[#bd9140] to-[#f5dfa1]"></div>
            </article>

            {{-- TOTAL KATEGORI --}}
            <article class="relative overflow-hidden rounded-2xl border border-[#31517e] bg-gradient-to-br from-[#10264d] to-[#1d467d] p-5 text-white shadow-md transition hover:-translate-y-1 hover:shadow-lg">
                <div class="absolute -right-5 -top-7 h-24 w-24 rounded-full bg-white/5"></div>
                <div class="relative flex items-center justify-between gap-3">
                    <div>
                        <p class="text-sm font-medium text-blue-100">Kategori Buku</p>
                        <h3 class="mt-3 text-3xl font-extrabold">
                            {{ number_format($totalKategori, 0, ',', '.') }}
                        </h3>
                    </div>
                    <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl border border-[#e3bd68]/40 bg-[#e3bd68]/15 text-2xl text-[#f5dfa1]">
                        🗂️
                    </div>
                </div>
                <p class="relative mt-5 border-t border-white/15 pt-3 text-xs text-blue-100">
                    Kategori koleksi tersedia
                </p>
                <div class="absolute bottom-0 left-0 h-1 w-full bg-gradient-to-r from-[#bd9140] to-[#f5dfa1]"></div>
            </article>

            {{-- BUKU TIDAK AKTIF --}}
            <article class="relative overflow-hidden rounded-2xl border border-[#31517e] bg-gradient-to-br from-[#10264d] to-[#1d467d] p-5 text-white shadow-md transition hover:-translate-y-1 hover:shadow-lg">
                <div class="absolute -right-5 -top-7 h-24 w-24 rounded-full bg-white/5"></div>
                <div class="relative flex items-center justify-between gap-3">
                    <div>
                        <p class="text-sm font-medium text-blue-100">Buku Tidak Aktif</p>
                        <h3 class="mt-3 text-3xl font-extrabold">
                            {{ number_format($bukuTidakAktif, 0, ',', '.') }}
                        </h3>
                    </div>
                    <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl border border-[#e3bd68]/40 bg-[#e3bd68]/15 text-2xl text-[#f5dfa1]">
                        📕
                    </div>
                </div>
                <p class="relative mt-5 border-t border-white/15 pt-3 text-xs text-blue-100">
                    Koleksi berstatus tidak aktif
                </p>
                <div class="absolute bottom-0 left-0 h-1 w-full bg-gradient-to-r from-[#bd9140] to-[#f5dfa1]"></div>
            </article>

        </div>
    </section>

    {{-- DAFTAR BUKU --}}
    <section class="overflow-hidden rounded-2xl border border-[#dce5f2] bg-white shadow-md">

        {{-- JUDUL BAGIAN --}}
        <div class="border-b border-[#dce5f2] bg-gradient-to-r from-[#edf3fc] to-white px-5 py-5 sm:px-7">
            <div class="flex items-center gap-3">
                <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-[#10264d] text-xl text-[#f5dfa1]">
                    ▤
                </div>
                <div>
                    <h2 class="text-lg font-extrabold text-[#10264d]">
                        Daftar Koleksi Buku
                    </h2>
                    <p class="mt-1 text-xs text-slate-500 sm:text-sm">
                        Informasi dan pengelolaan seluruh data buku perpustakaan.
                    </p>
                </div>
            </div>
        </div>

        {{-- PENCARIAN DAN FILTER --}}
        <form action="{{ route('admin.buku.index') }}"
              method="GET"
              class="grid grid-cols-1 gap-3 border-b border-[#dce5f2] bg-[#f3f7fd] p-4 sm:p-5 lg:grid-cols-12">

            <div class="lg:col-span-5">
                <label class="mb-2 block text-xs font-bold text-[#405575]">
                    Cari Buku
                </label>
                <input type="text"
                       name="cari"
                       value="{{ request('cari') }}"
                       placeholder="Judul, kode, atau penulis buku..."
                       class="w-full rounded-xl border border-[#cfdaea] bg-white px-4 py-3 text-sm text-[#10264d] outline-none transition placeholder:text-slate-400 focus:border-[#315b8d] focus:ring-2 focus:ring-[#315b8d]/15">
            </div>

            <div class="lg:col-span-3">
                <label class="mb-2 block text-xs font-bold text-[#405575]">
                    Kategori
                </label>
                <select name="kategori_id"
                        class="w-full rounded-xl border border-[#cfdaea] bg-white px-4 py-3 text-sm text-[#10264d] outline-none focus:border-[#315b8d] focus:ring-2 focus:ring-[#315b8d]/15">
                    <option value="">Semua Kategori</option>
                    @foreach ($kategori as $item)
                        <option value="{{ $item->id }}"
                            {{ request('kategori_id') == $item->id ? 'selected' : '' }}>
                            {{ $item->nama_kategori }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="lg:col-span-2">
                <label class="mb-2 block text-xs font-bold text-[#405575]">
                    Status
                </label>
                <select name="status"
                        class="w-full rounded-xl border border-[#cfdaea] bg-white px-4 py-3 text-sm text-[#10264d] outline-none focus:border-[#315b8d] focus:ring-2 focus:ring-[#315b8d]/15">
                    <option value="">Semua Status</option>
                    <option value="Aktif" {{ request('status') == 'Aktif' ? 'selected' : '' }}>
                        Aktif
                    </option>
                    <option value="Tidak Aktif" {{ request('status') == 'Tidak Aktif' ? 'selected' : '' }}>
                        Tidak Aktif
                    </option>
                </select>
            </div>

            <div class="flex items-end gap-2 lg:col-span-2">
                <button type="submit"
                        class="flex-1 rounded-xl bg-[#10264d] px-4 py-3 text-sm font-extrabold text-white transition hover:bg-[#1d467d]">
                    Cari
                </button>

                <a href="{{ route('admin.buku.index') }}"
                   class="rounded-xl border border-[#cfdaea] bg-white px-4 py-3 text-sm font-bold text-[#405575] transition hover:bg-[#e8eff9]">
                    Reset
                </a>
            </div>
        </form>

        {{-- INFORMASI JUMLAH DATA --}}
        <div class="flex flex-col justify-between gap-2 px-5 py-4 sm:flex-row sm:items-center sm:px-7">
            <p class="text-sm text-slate-500">
                Menampilkan
                <span class="font-extrabold text-[#10264d]">{{ $buku->firstItem() ?? 0 }}</span>
                -
                <span class="font-extrabold text-[#10264d]">{{ $buku->lastItem() ?? 0 }}</span>
                dari
                <span class="font-extrabold text-[#10264d]">{{ $buku->total() }}</span>
                buku
            </p>
            <span class="text-xs font-semibold text-slate-400">
                Data koleksi perpustakaan
            </span>
        </div>

        {{-- TABEL --}}
        <div class="table-responsive rounded-none">
            <table class="w-full min-w-[1050px] border-collapse text-left">
                <thead class="bg-[#10264d] text-xs uppercase tracking-wider text-white">
                    <tr>
                        <th class="px-6 py-4 font-bold">Buku</th>
                        <th class="px-5 py-4 font-bold">Kode</th>
                        <th class="px-5 py-4 font-bold">Kategori</th>
                        <th class="px-5 py-4 text-center font-bold">Stok</th>
                        <th class="px-5 py-4 font-bold">Lokasi Rak</th>
                        <th class="px-5 py-4 text-center font-bold">Status</th>
                        <th class="px-5 py-4 text-center font-bold">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-[#e8edf5]">
                    @forelse ($buku as $item)
                        <tr class="transition hover:bg-[#f3f7fd]">

                            {{-- IDENTITAS BUKU --}}
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-4">

                                    <div class="h-[76px] w-[58px] shrink-0 overflow-hidden rounded-lg border border-[#dce5f2] bg-[#e8eff9] shadow-sm">
                                        @include('admin.buku.partials.sampul', [
                                            'bukuSampul' => $item,
                                            'kelasSampul' => 'h-full w-full'
                                        ])
                                    </div>

                                    <div class="max-w-[250px]">
                                        <p class="font-extrabold text-[#10264d]">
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
                                <span class="inline-flex rounded-lg border border-[#dce5f2] bg-[#edf3fc] px-3 py-2 text-xs font-extrabold text-[#193d70]">
                                    {{ $item->kode_buku }}
                                </span>
                            </td>

                            <td class="px-5 py-4 text-sm font-medium text-slate-600">
                                {{ $item->kategori->nama_kategori ?? '-' }}
                            </td>

                            <td class="px-5 py-4 text-center">
                                <span class="font-extrabold text-[#10264d]">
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
                                    <span class="inline-flex whitespace-nowrap rounded-full border border-emerald-200 bg-emerald-50 px-3 py-1.5 text-xs font-bold text-emerald-700">
                                        Aktif
                                    </span>
                                @else
                                    <span class="inline-flex whitespace-nowrap rounded-full border border-red-200 bg-red-50 px-3 py-1.5 text-xs font-bold text-red-700">
                                        Tidak Aktif
                                    </span>
                                @endif
                            </td>

                            {{-- AKSI --}}
                            <td class="px-5 py-4">
                                <div class="flex items-center justify-center gap-2">
                                    <a href="{{ route('admin.buku.show', $item->id) }}"
                                       title="Detail"
                                       class="flex h-9 w-9 items-center justify-center rounded-lg border border-[#cbd9eb] bg-[#edf3fc] text-base font-bold text-[#193d70] transition hover:bg-[#dce8f8]">
                                        ⌕
                                    </a>

                                    <a href="{{ route('admin.buku.edit', $item->id) }}"
                                       title="Edit"
                                       class="flex h-9 w-9 items-center justify-center rounded-lg border border-[#ead7a9] bg-[#fbf5e8] text-base font-bold text-[#9b7028] transition hover:bg-[#f5e8c8]">
                                        ✎
                                    </a>

                                    <form action="{{ route('admin.buku.destroy', $item->id) }}"
                                          method="POST"
                                          onsubmit="return confirm('Apakah kamu yakin ingin menghapus buku ini?')">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                title="Hapus"
                                                class="flex h-9 w-9 items-center justify-center rounded-lg border border-red-200 bg-red-50 text-lg font-bold text-red-600 transition hover:bg-red-100">
                                            ×
                                        </button>
                                    </form>
                                </div>
                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-16 text-center">
                                <div class="text-5xl text-[#8da3c1]">📚</div>
                                <h3 class="mt-4 font-extrabold text-[#10264d]">
                                    Data Buku Belum Ditemukan
                                </h3>
                                <p class="mt-2 text-sm text-slate-500">
                                    Belum ada buku yang sesuai dengan pencarian atau filter.
                                </p>
                                <a href="{{ route('admin.buku.create') }}"
                                   class="mt-5 inline-flex rounded-xl bg-[#10264d] px-5 py-3 text-sm font-extrabold text-white transition hover:bg-[#1d467d]">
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
            <div class="border-t border-[#dce5f2] bg-[#f8faff] px-5 py-5 sm:px-7">
                {{ $buku->links() }}
            </div>
        @endif

    </section>

    <footer class="border-t border-[#dce5f2] pt-5 text-center">
        <p class="text-xs text-slate-400">
            © {{ date('Y') }} Perpustakaan Universitas Prabumulih · Manajemen Data Buku
        </p>
    </footer>

</div>
@endsection
