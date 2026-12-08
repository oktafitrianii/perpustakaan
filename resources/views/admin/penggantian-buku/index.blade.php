
@extends('layouts.app')

@section('content')
<div class="space-y-7">

    @php
        $statistik = [
            [
                'label' => 'Total Penggantian',
                'value' => $totalPenggantian,
                'icon' => '▣',
                'description' => 'Seluruh pengajuan penggantian',
            ],
            [
                'label' => 'Menunggu',
                'value' => $menunggu,
                'icon' => '◷',
                'description' => 'Menunggu tindakan admin',
            ],
            [
                'label' => 'Diproses',
                'value' => $diproses,
                'icon' => '↻',
                'description' => 'Sedang dalam penyelesaian',
            ],
            [
                'label' => 'Selesai',
                'value' => $selesai,
                'icon' => '✓',
                'description' => 'Penggantian telah diselesaikan',
            ],
        ];
    @endphp

    {{-- HEADER --}}
    <div class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-[#091a36] via-[#10264d] to-[#28558b] p-6 shadow-xl sm:p-8">

        <div class="absolute -right-12 -top-16 h-56 w-56 rounded-full bg-[#e3bd68]/10 blur-3xl"></div>
        <div class="absolute -bottom-20 left-1/3 h-48 w-48 rounded-full bg-blue-400/10 blur-3xl"></div>

        <div class="relative">
            <div class="mb-3 inline-flex items-center gap-2 rounded-full border border-[#e3bd68]/30 bg-white/10 px-3 py-1.5">
                <span class="h-2 w-2 rounded-full bg-[#e3bd68]"></span>
                <span class="text-[10px] font-bold uppercase tracking-[2px] text-[#f5dfa1]">
                    Manajemen Transaksi
                </span>
            </div>

            <h1 class="text-2xl font-extrabold text-white sm:text-3xl">
                Penggantian Buku
            </h1>

            <p class="mt-2 max-w-2xl text-sm leading-relaxed text-blue-100/80">
                Kelola penggantian buku rusak atau hilang dari transaksi peminjaman anggota, mulai dari pengajuan hingga penyelesaian.
            </p>
        </div>
    </div>

    {{-- NOTIFIKASI --}}
    @if(session('success'))
        <div class="rounded-xl border border-emerald-200 bg-emerald-50 px-5 py-4 text-sm font-medium text-emerald-800">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="rounded-xl border border-red-200 bg-red-50 px-5 py-4 text-sm font-medium text-red-800">
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="rounded-xl border border-red-200 bg-red-50 px-5 py-4 text-sm text-red-800">
            <p class="font-bold">Terjadi kesalahan:</p>
            <ul class="mt-2 list-inside list-disc space-y-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- KARTU STATISTIK --}}
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">

        @foreach($statistik as $stat)
            <div class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-[#10264d] to-[#214b7d] p-5 shadow-lg">

                <div class="absolute -right-5 -top-5 h-24 w-24 rounded-full bg-white/5"></div>

                <div class="relative flex items-start justify-between gap-3">
                    <div>
                        <p class="text-sm font-medium text-blue-100">
                            {{ $stat['label'] }}
                        </p>

                        <p class="mt-3 text-3xl font-extrabold text-white">
                            {{ $stat['value'] }}
                        </p>

                        <p class="mt-2 text-[11px] text-blue-200/80">
                            {{ $stat['description'] }}
                        </p>
                    </div>

                    <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl border border-[#e3bd68]/40 bg-[#e3bd68]/15 text-xl font-bold text-[#f5dfa1]">
                        {{ $stat['icon'] }}
                    </div>
                </div>

                <div class="absolute bottom-0 left-0 h-1 w-full bg-gradient-to-r from-[#e3bd68] to-transparent"></div>
            </div>
        @endforeach

    </div>

    {{-- PENCARIAN DAN FILTER --}}
    <div class="overflow-hidden rounded-2xl border border-blue-100 bg-white shadow-sm">

        <div class="border-b border-blue-100 bg-[#f2f6fd] px-5 py-4">
            <h2 class="font-bold text-[#10264d]">
                Pencarian dan Filter
            </h2>
            <p class="mt-1 text-xs text-slate-500">
                Temukan data penggantian berdasarkan anggota, buku, status, atau metode.
            </p>
        </div>

        <form action="{{ route('admin.penggantian.index') }}"
              method="GET"
              class="grid grid-cols-1 gap-4 p-5 md:grid-cols-2 xl:grid-cols-4">

            <div class="xl:col-span-2">
                <label class="mb-2 block text-sm font-bold text-slate-700">
                    Cari Penggantian
                </label>

                <input
                    type="text"
                    name="cari"
                    value="{{ request('cari') }}"
                    placeholder="Nama anggota, judul, atau kode buku..."
                    class="w-full rounded-xl border border-blue-100 bg-[#f8faff] px-4 py-3 text-sm text-slate-700 outline-none transition placeholder:text-slate-400 focus:border-[#2864ad] focus:ring-2 focus:ring-blue-100"
                >
            </div>

            <div>
                <label class="mb-2 block text-sm font-bold text-slate-700">
                    Status
                </label>

                <select
                    name="status"
                    class="w-full rounded-xl border border-blue-100 bg-[#f8faff] px-4 py-3 text-sm text-slate-700 outline-none transition focus:border-[#2864ad] focus:ring-2 focus:ring-blue-100"
                >
                    <option value="">Semua Status</option>

                    @foreach(['Menunggu', 'Diproses', 'Selesai', 'Ditolak'] as $status)
                        <option value="{{ $status }}" @selected(request('status') === $status)>
                            {{ $status }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="mb-2 block text-sm font-bold text-slate-700">
                    Metode Penggantian
                </label>

                <select
                    name="metode"
                    class="w-full rounded-xl border border-blue-100 bg-[#f8faff] px-4 py-3 text-sm text-slate-700 outline-none transition focus:border-[#2864ad] focus:ring-2 focus:ring-blue-100"
                >
                    <option value="">Semua Metode</option>

                    <option value="Buku Pengganti" @selected(request('metode') === 'Buku Pengganti')>
                        Buku Pengganti
                    </option>

                    <option value="Pembayaran" @selected(request('metode') === 'Pembayaran')>
                        Pembayaran
                    </option>
                </select>
            </div>

            <div class="flex flex-wrap gap-2 md:col-span-2 xl:col-span-4">
                <button
                    type="submit"
                    class="inline-flex items-center justify-center gap-2 rounded-xl bg-[#10264d] px-6 py-3 text-sm font-bold text-white shadow-sm transition hover:bg-[#19396c]"
                >
                    <span>⌕</span>
                    Cari Data
                </button>

                <a
                    href="{{ route('admin.penggantian.index') }}"
                    class="inline-flex items-center justify-center rounded-xl border border-blue-200 bg-[#f2f6fd] px-6 py-3 text-sm font-bold text-[#10264d] transition hover:bg-blue-100"
                >
                    Reset Filter
                </a>
            </div>

        </form>
    </div>

    {{-- TABEL PENGGANTIAN --}}
    <div class="overflow-hidden rounded-2xl border border-blue-100 bg-white shadow-sm">

        <div class="flex flex-col justify-between gap-2 border-b border-blue-100 bg-[#f2f6fd] px-5 py-5 sm:flex-row sm:items-center">

            <div>
                <h2 class="font-extrabold text-[#10264d]">
                    Daftar Penggantian Buku
                </h2>

                <p class="mt-1 text-xs text-slate-500">
                    Data buku rusak atau hilang yang membutuhkan penyelesaian.
                </p>
            </div>

            <div class="inline-flex w-fit items-center gap-2 rounded-full border border-blue-100 bg-white px-3 py-1.5 text-xs font-bold text-[#10264d]">
                <span class="h-2 w-2 rounded-full bg-[#e3bd68]"></span>
                {{ $penggantian->total() }} Data
            </div>

        </div>

        <div class="overflow-x-auto">

            <table class="w-full min-w-[1100px] text-left text-sm">

                <thead class="bg-[#10264d] text-xs uppercase tracking-wider text-white">
                    <tr>
                        <th class="px-5 py-4 font-bold">No.</th>
                        <th class="px-5 py-4 font-bold">Anggota</th>
                        <th class="px-5 py-4 font-bold">Informasi Buku</th>
                        <th class="px-5 py-4 font-bold">Kondisi</th>
                        <th class="px-5 py-4 font-bold">Metode</th>
                        <th class="px-5 py-4 font-bold">Nilai Penggantian</th>
                        <th class="px-5 py-4 font-bold">Status</th>
                        <th class="px-5 py-4 text-center font-bold">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-blue-50">

                    @forelse($penggantian as $index => $item)

                        @php
                            $pengembalian = $item->pengembalian;
                            $detail = $pengembalian?->detailPeminjaman;
                            $peminjaman = $detail?->peminjaman;
                            $anggota = $peminjaman?->anggota;
                            $buku = $detail?->buku;

                            $warnaStatus = match ($item->status) {
                                'Menunggu' => 'bg-amber-100 text-amber-800 border-amber-200',
                                'Diproses' => 'bg-blue-100 text-blue-800 border-blue-200',
                                'Selesai' => 'bg-emerald-100 text-emerald-800 border-emerald-200',
                                'Ditolak' => 'bg-red-100 text-red-800 border-red-200',
                                default => 'bg-slate-100 text-slate-600 border-slate-200',
                            };

                            $warnaKondisi = $pengembalian?->kondisi_buku === 'Baik'
                                ? 'bg-emerald-100 text-emerald-800'
                                : 'bg-red-100 text-red-800';

                            $pembayaranTerakhir = $item->pembayaranPenggantian
                                ->sortByDesc('id')
                                ->first();
                        @endphp

                        <tr class="transition hover:bg-[#f2f6fd]">

                            <td class="whitespace-nowrap px-5 py-4 font-medium text-slate-500">
                                {{ $penggantian->firstItem() + $index }}
                            </td>

                            <td class="px-5 py-4">
                                <p class="font-bold text-[#10264d]">
                                    {{ $anggota?->user?->name ?? 'Anggota tidak tersedia' }}
                                </p>

                                <p class="mt-1 text-xs text-slate-500">
                                    {{ $peminjaman?->nomor_peminjaman ?? '-' }}
                                </p>
                            </td>

                            <td class="px-5 py-4">
                                <p class="font-bold text-[#10264d]">
                                    {{ $buku?->judul ?? 'Buku tidak tersedia' }}
                                </p>

                                <p class="mt-1 text-xs text-slate-500">
                                    Kode: {{ $buku?->kode_buku ?? '-' }}
                                </p>
                            </td>

                            <td class="px-5 py-4">
                                @if($pengembalian)
                                    <span class="inline-flex rounded-full px-3 py-1 text-xs font-bold {{ $warnaKondisi }}">
                                        {{ $pengembalian->kondisi_buku }}
                                    </span>
                                @else
                                    <span class="text-slate-400">-</span>
                                @endif
                            </td>

                            <td class="px-5 py-4">
                                <p class="font-semibold text-slate-700">
                                    {{ $item->metode_penggantian }}
                                </p>

                                @if($pembayaranTerakhir)
                                    <p class="mt-1 text-xs text-slate-500">
                                        Pembayaran: {{ $pembayaranTerakhir->status }}
                                    </p>
                                @endif
                            </td>

                            <td class="whitespace-nowrap px-5 py-4 font-bold text-[#10264d]">
                                Rp{{ number_format((float) $item->harga_penggantian, 0, ',', '.') }}
                            </td>

                            <td class="px-5 py-4">
                                <span class="inline-flex rounded-full border px-3 py-1 text-xs font-bold {{ $warnaStatus }}">
                                    {{ $item->status }}
                                </span>
                            </td>

                            <td class="px-5 py-4 text-center">
                                <a
                                    href="{{ route('admin.penggantian.show', $item->id) }}"
                                    class="inline-flex items-center justify-center gap-2 whitespace-nowrap rounded-lg bg-[#10264d] px-4 py-2.5 text-xs font-bold text-white shadow-sm transition hover:bg-[#19396c]"
                                >
                                    Lihat Detail
                                    <span class="text-[#f5dfa1]">›</span>
                                </a>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="8" class="px-5 py-14 text-center">

                                <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl bg-[#10264d] text-3xl text-[#f5dfa1]">
                                    ▣
                                </div>

                                <h3 class="mt-4 font-extrabold text-[#10264d]">
                                    Belum Ada Data Penggantian Buku
                                </h3>

                                <p class="mx-auto mt-2 max-w-md text-sm leading-relaxed text-slate-500">
                                    Data penggantian buku dari anggota akan tampil di halaman ini setelah anggota memilih metode penyelesaian buku rusak atau hilang.
                                </p>

                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        {{-- PAGINATION --}}
        @if($penggantian->hasPages())
            <div class="border-t border-blue-100 bg-[#f8faff] px-5 py-4">
                {{ $penggantian->links() }}
            </div>
        @endif

    </div>

</div>
@endsection
