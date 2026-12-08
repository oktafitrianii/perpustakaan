
@extends('layouts.app')

@section('content')
<div class="mx-auto max-w-7xl space-y-6">

    {{-- HEADER --}}
    <div class="overflow-hidden rounded-2xl shadow-lg"
         style="background: linear-gradient(120deg, #091a36, #183d73);">

        <div class="flex flex-col justify-between gap-5 p-6 sm:flex-row sm:items-end sm:p-8">
            <div>
                <p class="text-xs font-extrabold uppercase tracking-[2px]"
                   style="color: #e3bd68;">
                    MANAJEMEN KEANGGOTAAN
                </p>

                <h1 class="mt-2 text-2xl font-extrabold text-white sm:text-3xl">
                    Data Anggota
                </h1>

                <p class="mt-2 text-sm text-blue-100">
                    Kelola dan pantau data anggota perpustakaan.
                </p>
            </div>

            <a href="{{ route('admin.anggota.create') }}"
               class="inline-flex items-center justify-center gap-2 rounded-xl px-5 py-3 text-sm font-extrabold shadow-lg transition hover:-translate-y-0.5"
               style="background: #e3bd68; color: #10264d;">
                <span class="text-lg">+</span>
                Tambah Anggota
            </a>
        </div>

        <div class="h-1.5" style="background: #e3bd68;"></div>
    </div>

    {{-- ALERT --}}
    @if(session('success'))
        <div class="flex items-start gap-3 rounded-xl border border-green-200 bg-green-50 p-4 text-sm text-green-800">
            <span class="font-bold">✓</span>
            <p>{{ session('success') }}</p>
        </div>
    @endif

    @if(session('error'))
        <div class="flex items-start gap-3 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-800">
            <span class="font-bold">!</span>
            <p>{{ session('error') }}</p>
        </div>
    @endif

    @if($errors->any())
        <div class="rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-800">
            <p class="mb-2 font-bold">Terjadi kesalahan:</p>
            <ul class="list-disc space-y-1 pl-5">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- STATISTIK --}}
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-3">

        <div class="rounded-2xl p-5 shadow-md"
             style="background: linear-gradient(135deg, #10264d, #315b8d);">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-semibold text-blue-100">Total Anggota</p>
                    <h2 class="mt-3 text-3xl font-extrabold text-white">
                        {{ $totalAnggota }}
                    </h2>
                </div>
                <div class="flex h-12 w-12 items-center justify-center rounded-xl text-2xl"
                     style="background: rgba(227,189,104,.18); color: #f5dfa1;">
                    ♙
                </div>
            </div>
            <div class="mt-5 h-1 rounded-full bg-white/20">
                <div class="h-1 w-3/4 rounded-full" style="background: #e3bd68;"></div>
            </div>
        </div>

        <div class="rounded-2xl p-5 shadow-md"
             style="background: linear-gradient(135deg, #10264d, #315b8d);">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-semibold text-blue-100">Anggota Aktif</p>
                    <h2 class="mt-3 text-3xl font-extrabold text-white">
                        {{ $anggotaAktif }}
                    </h2>
                </div>
                <div class="flex h-12 w-12 items-center justify-center rounded-xl text-2xl"
                     style="background: rgba(227,189,104,.18); color: #f5dfa1;">
                    ✓
                </div>
            </div>
            <div class="mt-5 h-1 rounded-full bg-white/20">
                <div class="h-1 w-3/4 rounded-full" style="background: #e3bd68;"></div>
            </div>
        </div>

        <div class="rounded-2xl p-5 shadow-md"
             style="background: linear-gradient(135deg, #10264d, #315b8d);">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-semibold text-blue-100">Anggota Nonaktif</p>
                    <h2 class="mt-3 text-3xl font-extrabold text-white">
                        {{ $anggotaNonaktif }}
                    </h2>
                </div>
                <div class="flex h-12 w-12 items-center justify-center rounded-xl text-2xl"
                     style="background: rgba(227,189,104,.18); color: #f5dfa1;">
                    !
                </div>
            </div>
            <div class="mt-5 h-1 rounded-full bg-white/20">
                <div class="h-1 w-3/4 rounded-full" style="background: #e3bd68;"></div>
            </div>
        </div>

    </div>

    {{-- PENCARIAN DAN FILTER --}}
    <div class="rounded-2xl border border-blue-100 p-5 shadow-sm"
         style="background: #eaf2ff;">

        <div class="mb-4 flex items-center gap-3">
            <div class="flex h-9 w-9 items-center justify-center rounded-lg text-lg"
                 style="background: #10264d; color: #f5dfa1;">
                ⌕
            </div>

            <div>
                <h2 class="font-extrabold" style="color: #10264d;">
                    Pencarian Anggota
                </h2>
                <p class="text-xs text-slate-500">
                    Cari berdasarkan identitas atau status anggota.
                </p>
            </div>
        </div>

        <form method="GET" action="{{ route('admin.anggota.index') }}"
              class="grid grid-cols-1 gap-3 md:grid-cols-12">

            <div class="md:col-span-7">
                <label class="mb-2 block text-xs font-bold" style="color: #19396c;">
                    Kata Kunci
                </label>

                <input type="text"
                       name="cari"
                       value="{{ request('cari') }}"
                       placeholder="Cari nama, NIM, nomor anggota, email..."
                       class="w-full rounded-xl border border-blue-200 bg-white px-4 py-3 text-sm outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
            </div>

            <div class="md:col-span-3">
                <label class="mb-2 block text-xs font-bold" style="color: #19396c;">
                    Status Anggota
                </label>

                <select name="status"
                        class="w-full rounded-xl border border-blue-200 bg-white px-4 py-3 text-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
                    <option value="">Semua Status</option>
                    <option value="1" {{ request('status') === '1' ? 'selected' : '' }}>
                        Aktif
                    </option>
                    <option value="0" {{ request('status') === '0' ? 'selected' : '' }}>
                        Nonaktif
                    </option>
                </select>
            </div>

            <div class="flex flex-col gap-2 sm:flex-row md:col-span-2 md:items-end">
                <button type="submit"
                        class="flex-1 rounded-xl px-4 py-3 text-sm font-extrabold text-white transition hover:opacity-90"
                        style="background: #10264d;">
                    Cari
                </button>

                <a href="{{ route('admin.anggota.index') }}"
                   class="flex-1 rounded-xl border border-blue-200 bg-white px-4 py-3 text-center text-sm font-bold transition hover:bg-blue-50"
                   style="color: #19396c;">
                    Reset
                </a>
            </div>
        </form>
    </div>

    {{-- TABEL ANGGOTA --}}
    <div class="overflow-hidden rounded-2xl border border-blue-100 bg-white shadow-md">

        <div class="flex flex-col justify-between gap-2 border-b border-blue-100 p-5 sm:flex-row sm:items-center"
             style="background: #f3f7ff;">

            <div>
                <h2 class="font-extrabold" style="color: #10264d;">
                    Daftar Anggota Perpustakaan
                </h2>
                <p class="mt-1 text-xs text-slate-500">
                    Informasi anggota yang terdaftar dalam sistem.
                </p>
            </div>

            <span class="w-fit rounded-lg px-3 py-2 text-xs font-extrabold"
                  style="background: #10264d; color: white;">
                {{ $anggota->total() }} Anggota
            </span>
        </div>

        <div class="table-responsive">
            <table class="w-full min-w-[1100px] text-left text-sm">

                <thead style="background: #10264d; color: white;">
                    <tr>
                        <th class="px-5 py-4 font-bold">No.</th>
                        <th class="px-5 py-4 font-bold">Nomor Anggota</th>
                        <th class="px-5 py-4 font-bold">NIM</th>
                        <th class="px-5 py-4 font-bold">Nama Lengkap</th>
                        <th class="px-5 py-4 font-bold">Email</th>
                        <th class="px-5 py-4 font-bold">No. Telepon</th>
                        <th class="px-5 py-4 text-center font-bold">Status</th>
                        <th class="px-5 py-4 text-center font-bold">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-blue-100">

                    @forelse($anggota as $item)
                        <tr class="transition hover:bg-blue-50/70">

                            <td class="px-5 py-4 text-slate-500">
                                {{ $anggota->firstItem() + $loop->index }}
                            </td>

                            <td class="px-5 py-4 font-bold"
                                style="color: #19396c;">
                                {{ $item->nomor_anggota }}
                            </td>

                            <td class="px-5 py-4 text-slate-600">
                                {{ $item->nim }}
                            </td>

                            <td class="px-5 py-4 font-extrabold"
                                style="color: #10264d;">
                                {{ $item->nama_lengkap }}
                            </td>

                            <td class="px-5 py-4 text-slate-600">
                                {{ $item->user->email }}
                            </td>

                            <td class="px-5 py-4 text-slate-600">
                                {{ $item->no_telepon }}
                            </td>

                            <td class="px-5 py-4 text-center">
                                @if($item->user->is_active)
                                    <span class="inline-flex rounded-full px-3 py-1.5 text-xs font-bold"
                                          style="background: #e0f2e9; color: #17633d;">
                                        ● Aktif
                                    </span>
                                @else
                                    <span class="inline-flex rounded-full px-3 py-1.5 text-xs font-bold"
                                          style="background: #fee8e8; color: #a52a2a;">
                                        ● Nonaktif
                                    </span>
                                @endif
                            </td>

                            <td class="px-5 py-4">
                                <div class="flex items-center justify-center gap-3">

                                    <a href="{{ route('admin.anggota.show', $item->id) }}"
                                       class="font-bold transition hover:underline"
                                       style="color: #19396c;">
                                        Detail
                                    </a>

                                    <a href="{{ route('admin.anggota.edit', $item->id) }}"
                                       class="font-bold transition hover:underline"
                                       style="color: #bd9140;">
                                        Edit
                                    </a>

                                    <form action="{{ route('admin.anggota.destroy', $item->id) }}"
                                          method="POST"
                                          onsubmit="return confirm('Yakin ingin menghapus anggota ini?')">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="font-bold text-red-600 transition hover:text-red-800 hover:underline">
                                            Hapus
                                        </button>
                                    </form>

                                </div>
                            </td>

                        </tr>

                    @empty
                        <tr>
                            <td colspan="8" class="px-5 py-12 text-center">
                                <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl text-2xl"
                                     style="background: #eaf2ff; color: #19396c;">
                                    ♙
                                </div>

                                <p class="mt-4 font-extrabold" style="color: #10264d;">
                                    Belum Ada Data Anggota
                                </p>

                                <p class="mt-1 text-sm text-slate-500">
                                    Data anggota belum tersedia atau tidak ditemukan.
                                </p>
                            </td>
                        </tr>
                    @endforelse

                </tbody>
            </table>
        </div>

        {{-- PAGINATION --}}
        <div class="flex flex-col gap-3 border-t border-blue-100 p-5 sm:flex-row sm:items-center sm:justify-between"
             style="background: #f3f7ff;">

            <p class="text-xs text-slate-500">
                Menampilkan
                <span class="font-bold" style="color: #19396c;">
                    {{ $anggota->firstItem() ?? 0 }}–{{ $anggota->lastItem() ?? 0 }}
                </span>
                dari
                <span class="font-bold" style="color: #19396c;">
                    {{ $anggota->total() }}
                </span>
                anggota
            </p>

            <div>
                {{ $anggota->links() }}
            </div>
        </div>

    </div>

</div>
@endsection
