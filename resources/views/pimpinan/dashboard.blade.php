
@extends('layouts.app')

@section('content')
<div class="mx-auto max-w-[1500px] space-y-8">

    {{-- HERO --}}
    <section
        class="relative overflow-hidden rounded-3xl bg-cover bg-center shadow-xl"
        style="background-image: url('https://s3.ap-southeast-1.amazonaws.com/maukuliah/gallery/021041/Gedung%202%20UNPRA-thumbnail.jpg');"
    >
        <div class="absolute inset-0 bg-gradient-to-r from-[#101d3a]/95 via-[#19396c]/85 to-[#19396c]/45"></div>

        <div class="relative z-10 px-7 py-10 text-white sm:px-10 sm:py-14">
            <span class="inline-flex items-center gap-2 rounded-full border border-[#d8bd83]/40 bg-[#d8bd83]/15 px-4 py-2 text-xs font-bold tracking-widest text-[#f5e9c9]">
                <span class="h-2 w-2 rounded-full bg-[#d8bd83]"></span>
                PIMPINAN
            </span>

            <h1 class="mt-6 text-3xl font-extrabold leading-tight sm:text-4xl">
                Selamat Datang,
                <span class="text-[#e6cd98]">{{ Auth::user()->name }}!</span>
            </h1>

            <p class="mt-4 max-w-2xl text-sm leading-7 text-blue-100 sm:text-base">
                Pantau dan evaluasi perkembangan serta aktivitas
                Perpustakaan Universitas Prabumulih melalui
                Sistem Informasi Perpustakaan.
            </p>

            <div class="mt-7 inline-flex items-center gap-2 rounded-xl border border-white/20 bg-white/10 px-4 py-3 text-sm text-white">
                <span class="text-[#e6cd98]">▦</span>
                {{ now()->translatedFormat('l, d F Y') }}
            </div>
        </div>
    </section>

    {{-- RINGKASAN STATISTIK --}}
    <section>
        <div class="mb-5 flex flex-wrap items-end justify-between gap-3">
            <div>
                <p class="text-xs font-bold uppercase tracking-[0.18em] text-amber-600">
                    Informasi Perpustakaan
                </p>
                <h2 class="mt-1 text-2xl font-bold text-[#14274e]">
                    Ringkasan Dashboard
                </h2>
                <p class="mt-1 text-sm text-slate-500">
                    Gambaran umum kondisi dan aktivitas perpustakaan.
                </p>
            </div>

            <span class="inline-flex items-center gap-2 rounded-full border border-emerald-100 bg-emerald-50 px-4 py-2 text-xs font-semibold text-emerald-700">
                <span class="h-2 w-2 rounded-full bg-emerald-500"></span>
                Sistem Aktif
            </span>
        </div>

        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 xl:grid-cols-4">

            {{-- TOTAL BUKU --}}
            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-lg">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-slate-500">Total Buku</p>
                        <h3 class="mt-3 text-3xl font-extrabold text-[#14274e]">
                            {{ number_format($totalBuku, 0, ',', '.') }}
                        </h3>
                    </div>
                    <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-blue-50 text-2xl text-[#294d82]">
                        ▤
                    </div>
                </div>
                <p class="mt-5 border-t border-slate-100 pt-4 text-xs text-slate-400">
                    Koleksi buku perpustakaan
                </p>
            </div>

            {{-- TOTAL ANGGOTA --}}
            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-lg">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-slate-500">Total Anggota</p>
                        <h3 class="mt-3 text-3xl font-extrabold text-[#14274e]">
                            {{ number_format($totalAnggota, 0, ',', '.') }}
                        </h3>
                    </div>
                    <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-amber-50 text-2xl text-amber-600">
                        ♙
                    </div>
                </div>
                <p class="mt-5 border-t border-slate-100 pt-4 text-xs text-slate-400">
                    Anggota terdaftar
                </p>
            </div>

            {{-- PEMINJAMAN AKTIF --}}
            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-lg">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-slate-500">Peminjaman Aktif</p>
                        <h3 class="mt-3 text-3xl font-extrabold text-[#14274e]">
                            {{ number_format($peminjamanAktif, 0, ',', '.') }}
                        </h3>
                    </div>
                    <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-indigo-50 text-2xl text-indigo-700">
                        ⇄
                    </div>
                </div>
                <p class="mt-5 border-t border-slate-100 pt-4 text-xs text-slate-400">
                    Buku sedang dipinjam
                </p>
            </div>

            {{-- PEMINJAMAN BULAN INI --}}
            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-lg">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-slate-500">Peminjaman Bulan Ini</p>
                        <h3 class="mt-3 text-3xl font-extrabold text-[#14274e]">
                            {{ number_format($peminjamanBulanIni, 0, ',', '.') }}
                        </h3>
                    </div>
                    <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-orange-50 text-2xl text-orange-600">
                        ◷
                    </div>
                </div>
                <p class="mt-5 border-t border-slate-100 pt-4 text-xs text-slate-400">
                    Transaksi pada bulan berjalan
                </p>
            </div>

        </div>
    </section>

    {{-- STATISTIK TAMBAHAN --}}
    <section class="grid grid-cols-1 gap-5 sm:grid-cols-3">

        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <p class="text-sm font-medium text-slate-500">Total Pengembalian</p>
            <h3 class="mt-3 text-2xl font-extrabold text-[#14274e]">
                {{ number_format($totalPengembalian, 0, ',', '.') }}
            </h3>
            <p class="mt-3 text-xs text-slate-400">Catatan pengembalian buku</p>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <p class="text-sm font-medium text-slate-500">Total Denda Tercatat</p>
            <h3 class="mt-3 text-2xl font-extrabold text-[#14274e]">
                Rp{{ number_format($totalDenda, 0, ',', '.') }}
            </h3>
            <p class="mt-3 text-xs text-slate-400">Akumulasi nominal denda</p>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <p class="text-sm font-medium text-slate-500">Denda Belum Lunas</p>
            <h3 class="mt-3 text-2xl font-extrabold text-amber-600">
                Rp{{ number_format($dendaBelumDibayar, 0, ',', '.') }}
            </h3>
            <p class="mt-3 text-xs text-slate-400">Denda yang belum berhasil dibayar</p>
        </div>

    </section>

    {{-- GRAFIK PEMINJAMAN --}}
    @php
        $maksPeminjaman = max(
            1,
            collect($statistikPeminjaman)->max('total')
        );
    @endphp

    <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-7">

        <div class="flex flex-wrap items-start justify-between gap-4">
            <div>
                <p class="text-xs font-bold uppercase tracking-widest text-amber-600">
                    Statistik Perpustakaan
                </p>
                <h2 class="mt-1 text-xl font-bold text-[#14274e]">
                    Grafik Peminjaman Buku
                </h2>
                <p class="mt-1 text-sm text-slate-500">
                    Jumlah transaksi peminjaman selama 6 bulan terakhir.
                </p>
            </div>

            <div class="inline-flex items-center gap-2 rounded-full bg-blue-50 px-4 py-2 text-xs font-semibold text-[#294d82]">
                <span class="h-2 w-2 rounded-full bg-[#294d82]"></span>
                Data Peminjaman
            </div>
        </div>

        <div class="mt-8 rounded-xl bg-[#f8faff] p-4 sm:p-6">
            <div
                style="display: grid; grid-template-columns: repeat(6, minmax(0, 1fr)); gap: 12px; height: 280px; border-bottom: 1px solid #dbe3ef;"
            >
                @foreach ($statistikPeminjaman as $index => $data)

                    @php
                        $tinggiBatang = $data['total'] > 0
                            ? max(10, ($data['total'] / $maksPeminjaman) * 190)
                            : 3;
                    @endphp

                    <div
                        style="display: flex; flex-direction: column; align-items: center; justify-content: flex-end; min-width: 0;"
                    >
                        <span class="mb-2 text-xs font-bold text-[#14274e]">
                            {{ $data['total'] }}
                        </span>

                        <div
                            style="height: 190px; width: 100%; display: flex; align-items: flex-end; justify-content: center;"
                        >
                            <div
                                style="height: {{ $tinggiBatang }}px; width: 100%; max-width: 48px; border-radius: 10px 10px 0 0; background: {{ $index === 5 ? 'linear-gradient(to top, #b68a3c, #e6cd98)' : 'linear-gradient(to top, #19396c, #5b83bd)' }};"
                                title="{{ $data['total'] }} transaksi"
                            ></div>
                        </div>

                        <span class="mt-3 whitespace-nowrap text-[10px] font-semibold text-slate-500 sm:text-xs">
                            {{ $data['bulan'] }}
                        </span>
                    </div>

                @endforeach
            </div>
        </div>

        <div class="mt-5 flex flex-wrap items-center justify-between gap-3">
            <div class="flex items-center gap-2 text-xs text-slate-500">
                <span class="h-3 w-3 rounded-sm bg-[#294d82]"></span>
                Jumlah peminjaman per bulan
            </div>

            <p class="text-xs text-slate-400">
                Berdasarkan tanggal pengajuan peminjaman
            </p>
        </div>

    </section>

    {{-- KOLEKSI BUKU TERBARU --}}
    <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-7">

        <div class="mb-6">
            <p class="text-xs font-bold uppercase tracking-widest text-amber-600">
                Koleksi Perpustakaan
            </p>
            <h2 class="mt-1 text-xl font-bold text-[#14274e]">
                Buku Terbaru
            </h2>
            <p class="mt-1 text-sm text-slate-500">
                Koleksi buku yang terakhir ditambahkan.
            </p>
        </div>

        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4">

            @forelse ($bukuTerbaru ?? collect() as $buku)

                <article class="overflow-hidden rounded-xl border border-slate-200 bg-white transition hover:-translate-y-1 hover:shadow-lg">

                    <div class="flex h-48 items-center justify-center overflow-hidden bg-slate-100">
                        @if ($buku->gambar_sampul)
                            <img
                                src="{{ asset('storage/' . $buku->gambar_sampul) }}"
                                alt="{{ $buku->judul }}"
                                class="h-full w-full object-cover"
                            >
                        @else
                            <span class="text-5xl text-slate-300">▤</span>
                        @endif
                    </div>

                    <div class="p-4">
                        <p class="text-xs font-semibold text-amber-600">
                            {{ $buku->kategori->nama_kategori ?? 'Tanpa Kategori' }}
                        </p>

                        <h3 class="mt-2 line-clamp-2 font-bold text-[#14274e]">
                            {{ $buku->judul }}
                        </h3>

                        <p class="mt-2 text-sm text-slate-500">
                            {{ $buku->penulis }}
                        </p>

                        <div class="mt-4 flex items-center justify-between border-t border-slate-100 pt-3 text-xs">
                            <span class="text-slate-400">Stok tersedia</span>
                            <span class="font-bold text-[#19396c]">
                                {{ max(0, $buku->stok - $buku->stok_direservasi) }}
                            </span>
                        </div>
                    </div>
                </article>

            @empty

                <div class="col-span-full rounded-xl border border-dashed border-slate-300 py-12 text-center">
                    <div class="text-4xl text-slate-300">▤</div>
                    <p class="mt-3 font-semibold text-slate-600">
                        Belum ada koleksi buku
                    </p>
                    <p class="mt-1 text-sm text-slate-400">
                        Buku yang ditambahkan akan tampil di bagian ini.
                    </p>
                </div>

            @endforelse

        </div>
    </section>

    {{-- PEMINJAMAN TERBARU --}}
    <section class="grid grid-cols-1 gap-6 lg:grid-cols-3">

        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm lg:col-span-2">

            <div class="mb-6">
                <p class="text-xs font-bold uppercase tracking-widest text-amber-600">
                    Aktivitas Transaksi
                </p>
                <h2 class="mt-1 text-xl font-bold text-[#14274e]">
                    Peminjaman Terbaru
                </h2>
                <p class="mt-1 text-sm text-slate-500">
                    Daftar transaksi peminjaman yang terakhir tercatat.
                </p>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full min-w-[600px] text-left text-sm">
                    <thead>
                        <tr class="border-b border-slate-200 text-xs uppercase tracking-wider text-slate-500">
                            <th class="px-3 py-3">Nomor Peminjaman</th>
                            <th class="px-3 py-3">Anggota</th>
                            <th class="px-3 py-3">Tanggal</th>
                            <th class="px-3 py-3">Status</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-slate-100">
                        @forelse ($peminjamanTerbaru as $transaksi)
                            <tr>
                                <td class="px-3 py-4 font-semibold text-[#19396c]">
                                    {{ $transaksi->nomor_peminjaman }}
                                </td>

                                <td class="px-3 py-4">
                                    <p class="font-semibold text-slate-700">
                                        {{ $transaksi->anggota->nama_lengkap ?? $transaksi->anggota->user->name ?? '-' }}
                                    </p>
                                    <p class="mt-1 text-xs text-slate-400">
                                        {{ $transaksi->anggota->nim ?? '-' }}
                                    </p>
                                </td>

                                <td class="px-3 py-4 text-slate-500">
                                    {{ $transaksi->created_at?->format('d/m/Y') ?? '-' }}
                                </td>

                                <td class="px-3 py-4">
                                    <span class="inline-flex rounded-full bg-blue-50 px-3 py-1 text-xs font-semibold text-blue-700">
                                        {{ $transaksi->status }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-3 py-10 text-center text-slate-400">
                                    Belum ada transaksi peminjaman.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>

        {{-- INFORMASI PIMPINAN --}}
        <div class="rounded-2xl bg-gradient-to-br from-[#14274e] to-[#294d82] p-7 text-white shadow-md">

            <div class="flex h-12 w-12 items-center justify-center rounded-xl border border-amber-300/20 bg-amber-300/10 text-2xl text-amber-300">
                ✦
            </div>

            <h3 class="mt-6 text-lg font-bold">
                Informasi Pimpinan
            </h3>

            <p class="mt-3 text-sm leading-7 text-blue-100">
                Dashboard pimpinan merupakan pusat pemantauan
                Sistem Informasi Perpustakaan Universitas Prabumulih.
                Pimpinan dapat memantau koleksi buku, data anggota,
                aktivitas peminjaman, pengembalian, serta informasi denda.
            </p>

            <div class="mt-7 border-t border-white/15 pt-5">
                <p class="text-xs font-bold uppercase tracking-widest text-amber-300">
                    Perpustakaan Digital
                </p>
                <p class="mt-2 text-xs leading-6 text-blue-200">
                    Mendukung pemantauan dan evaluasi layanan
                    perpustakaan Universitas Prabumulih.
                </p>
            </div>

        </div>

    </section>

    {{-- FOOTER --}}
    <footer class="border-t border-slate-200 pt-5 text-center">
        <p class="text-xs text-slate-400">
            © {{ date('Y') }} Sistem Informasi Perpustakaan
            Universitas Prabumulih.
        </p>
    </footer>

</div>
@endsection
