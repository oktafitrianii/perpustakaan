
@extends('layouts.app')

@section('content')
<div class="mx-auto max-w-[1500px] space-y-8">

    {{-- HERO --}}
    <section
        class="relative overflow-hidden rounded-3xl bg-cover bg-center shadow-xl"
        style="background-image: url('https://s3.ap-southeast-1.amazonaws.com/maukuliah/gallery/021041/Gedung%202%20UNPRA-thumbnail.jpg');"
    >
        <div class="absolute inset-0 bg-gradient-to-r from-[#091a36]/95 via-[#10264d]/85 to-[#193d70]/50"></div>

        <div class="relative z-10 px-7 py-10 text-white sm:px-10 sm:py-14">
            <span class="inline-flex items-center gap-2 rounded-full border border-[#e3bd68]/40 bg-[#e3bd68]/15 px-4 py-2 text-xs font-bold tracking-widest text-[#f5dfa1]">
                <span class="h-2 w-2 rounded-full bg-[#e3bd68]"></span>
                ADMINISTRATOR
            </span>

            <h1 class="mt-6 text-3xl font-extrabold leading-tight sm:text-4xl">
                Selamat Datang,
                <span class="text-[#f5dfa1]">{{ Auth::user()->name }}!</span>
            </h1>

            <p class="mt-4 max-w-2xl text-sm leading-7 text-blue-100 sm:text-base">
                Kelola dan pantau seluruh aktivitas Perpustakaan
                Universitas Prabumulih melalui sistem informasi
                perpustakaan yang terintegrasi.
            </p>

            <div class="mt-7 inline-flex items-center gap-2 rounded-xl border border-white/20 bg-white/10 px-4 py-3 text-sm text-white">
                <span class="text-[#f5dfa1]">▦</span>
                {{ now()->translatedFormat('l, d F Y') }}
            </div>
        </div>
    </section>

    {{-- RINGKASAN STATISTIK --}}
    <section>
        <div class="mb-5 flex flex-wrap items-end justify-between gap-3">
            <div>
                <p class="text-xs font-bold uppercase tracking-[0.18em] text-[#bd9140]">
                    Informasi Perpustakaan
                </p>
                <h2 class="mt-1 text-2xl font-bold text-[#10264d]">
                    Ringkasan Dashboard
                </h2>
                <p class="mt-1 text-sm text-slate-500">
                    Gambaran umum data dan aktivitas perpustakaan.
                </p>
            </div>

            <span class="inline-flex items-center gap-2 rounded-full border border-emerald-100 bg-emerald-50 px-4 py-2 text-xs font-semibold text-emerald-700">
                <span class="h-2 w-2 rounded-full bg-emerald-500"></span>
                Sistem Aktif
            </span>
        </div>

        {{-- KARTU STATISTIK NAVY + GOLD --}}
        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 xl:grid-cols-4">

            {{-- TOTAL BUKU --}}
            <div class="group relative overflow-hidden rounded-2xl border border-[#31517e] bg-gradient-to-br from-[#10264d] to-[#193d70] p-6 text-white shadow-lg transition duration-300 hover:-translate-y-1 hover:shadow-xl">
                <div class="absolute -right-8 -top-8 h-32 w-32 rounded-full bg-white/[0.05]"></div>
                <div class="absolute bottom-0 left-0 h-1 w-full bg-gradient-to-r from-[#bd9140] to-[#f5dfa1]"></div>

                <div class="relative flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-blue-100">Total Buku</p>
                        <h3 class="mt-3 text-3xl font-extrabold tracking-wide text-white">
                            {{ number_format($totalBuku, 0, ',', '.') }}
                        </h3>
                    </div>
                    <div class="flex h-14 w-14 items-center justify-center rounded-2xl border border-[#f5dfa1]/25 bg-[#e3bd68]/15 text-2xl text-[#f5dfa1] shadow-inner">
                        ▤
                    </div>
                </div>

                <p class="relative mt-5 border-t border-white/15 pt-4 text-xs text-blue-100/75">
                    Koleksi buku perpustakaan
                </p>
            </div>

            {{-- TOTAL ANGGOTA --}}
            <div class="group relative overflow-hidden rounded-2xl border border-[#31517e] bg-gradient-to-br from-[#193d70] to-[#244d82] p-6 text-white shadow-lg transition duration-300 hover:-translate-y-1 hover:shadow-xl">
                <div class="absolute -right-8 -top-8 h-32 w-32 rounded-full bg-white/[0.05]"></div>
                <div class="absolute bottom-0 left-0 h-1 w-full bg-gradient-to-r from-[#bd9140] to-[#f5dfa1]"></div>

                <div class="relative flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-blue-100">Total Anggota</p>
                        <h3 class="mt-3 text-3xl font-extrabold tracking-wide text-white">
                            {{ number_format($totalAnggota, 0, ',', '.') }}
                        </h3>
                    </div>
                    <div class="flex h-14 w-14 items-center justify-center rounded-2xl border border-[#f5dfa1]/25 bg-[#e3bd68]/15 text-2xl text-[#f5dfa1] shadow-inner">
                        ♙
                    </div>
                </div>

                <p class="relative mt-5 border-t border-white/15 pt-4 text-xs text-blue-100/75">
                    Anggota terdaftar
                </p>
            </div>

            {{-- PEMINJAMAN AKTIF --}}
            <div class="group relative overflow-hidden rounded-2xl border border-[#31517e] bg-gradient-to-br from-[#244d82] to-[#315b8d] p-6 text-white shadow-lg transition duration-300 hover:-translate-y-1 hover:shadow-xl">
                <div class="absolute -right-8 -top-8 h-32 w-32 rounded-full bg-white/[0.05]"></div>
                <div class="absolute bottom-0 left-0 h-1 w-full bg-gradient-to-r from-[#bd9140] to-[#f5dfa1]"></div>

                <div class="relative flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-blue-100">Peminjaman Aktif</p>
                        <h3 class="mt-3 text-3xl font-extrabold tracking-wide text-white">
                            {{ number_format($peminjamanAktif, 0, ',', '.') }}
                        </h3>
                    </div>
                    <div class="flex h-14 w-14 items-center justify-center rounded-2xl border border-[#f5dfa1]/25 bg-[#e3bd68]/15 text-2xl text-[#f5dfa1] shadow-inner">
                        ⇄
                    </div>
                </div>

                <p class="relative mt-5 border-t border-white/15 pt-4 text-xs text-blue-100/75">
                    Transaksi sedang berlangsung
                </p>
            </div>

            {{-- MENUNGGU PERSETUJUAN --}}
            <div class="group relative overflow-hidden rounded-2xl border border-[#31517e] bg-gradient-to-br from-[#315b8d] to-[#193d70] p-6 text-white shadow-lg transition duration-300 hover:-translate-y-1 hover:shadow-xl">
                <div class="absolute -right-8 -top-8 h-32 w-32 rounded-full bg-white/[0.05]"></div>
                <div class="absolute bottom-0 left-0 h-1 w-full bg-gradient-to-r from-[#bd9140] to-[#f5dfa1]"></div>

                <div class="relative flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-blue-100">Menunggu Persetujuan</p>
                        <h3 class="mt-3 text-3xl font-extrabold tracking-wide text-white">
                            {{ number_format($menungguPersetujuan, 0, ',', '.') }}
                        </h3>
                    </div>
                    <div class="flex h-14 w-14 items-center justify-center rounded-2xl border border-[#f5dfa1]/25 bg-[#e3bd68]/15 text-2xl text-[#f5dfa1] shadow-inner">
                        ◷
                    </div>
                </div>

                <p class="relative mt-5 border-t border-white/15 pt-4 text-xs text-blue-100/75">
                    Permohonan perlu ditinjau
                </p>
            </div>

        </div>
    </section>

    {{-- GRAFIK STATISTIK PEMINJAMAN --}}
    @php
        $maksPeminjaman = max(
            1,
            collect($statistikPeminjaman)->max('total')
        );
    @endphp

    <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-7">

        <div class="flex flex-wrap items-start justify-between gap-4">
            <div>
                <p class="text-xs font-bold uppercase tracking-widest text-[#bd9140]">
                    Statistik Perpustakaan
                </p>
                <h2 class="mt-1 text-xl font-bold text-[#10264d]">
                    Grafik Peminjaman Buku
                </h2>
                <p class="mt-1 text-sm text-slate-500">
                    Jumlah transaksi peminjaman selama 6 bulan terakhir.
                </p>
            </div>

            <div class="inline-flex items-center gap-2 rounded-full bg-[#eaf2ff] px-4 py-2 text-xs font-semibold text-[#193d70]">
                <span class="h-2 w-2 rounded-full bg-[#294d82]"></span>
                Data Peminjaman
            </div>
        </div>

        <div class="mt-8 rounded-xl bg-[#f2f6fd] p-4 sm:p-6">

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

                        <span class="mb-2 text-xs font-bold text-[#10264d]">
                            {{ $data['total'] }}
                        </span>

                        <div
                            style="height: 190px; width: 100%; display: flex; align-items: flex-end; justify-content: center;"
                        >
                            <div
                                style="height: {{ $tinggiBatang }}px; width: 100%; max-width: 48px; border-radius: 10px 10px 0 0; background: linear-gradient(to top, #10264d, #315b8d);"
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

        <div class="mb-6 flex flex-wrap items-center justify-between gap-3">
            <div>
                <p class="text-xs font-bold uppercase tracking-widest text-[#bd9140]">
                    Koleksi Perpustakaan
                </p>
                <h2 class="mt-1 text-xl font-bold text-[#10264d]">
                    Buku Terbaru
                </h2>
                <p class="mt-1 text-sm text-slate-500">
                    Koleksi buku yang terakhir ditambahkan.
                </p>
            </div>
        </div>

        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4">

            @forelse ($bukuTerbaru ?? collect() as $buku)

                <article class="overflow-hidden rounded-xl border border-slate-200 bg-white transition hover:-translate-y-1 hover:shadow-lg">

                    <div class="flex h-48 items-center justify-center overflow-hidden bg-[#eaf2ff]">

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

                        <p class="text-xs font-semibold text-[#bd9140]">
                            {{ $buku->kategori->nama_kategori ?? 'Tanpa Kategori' }}
                        </p>

                        <h3 class="mt-2 line-clamp-2 font-bold text-[#10264d]">
                            {{ $buku->judul }}
                        </h3>

                        <p class="mt-2 text-sm text-slate-500">
                            {{ $buku->penulis }}
                        </p>

                        <div class="mt-4 flex items-center justify-between border-t border-slate-100 pt-3 text-xs">
                            <span class="text-slate-400">Stok tersedia</span>
                            <span class="font-bold text-[#193d70]">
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

    {{-- INFORMASI DAN AKTIVITAS --}}
    <section class="grid grid-cols-1 gap-6 lg:grid-cols-3">

        <div class="rounded-2xl border border-slate-200 bg-white p-7 shadow-sm lg:col-span-2">

            <div class="flex items-center gap-3">
                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-[#10264d] text-xl text-[#f5dfa1]">
                    ▣
                </div>

                <div>
                    <h3 class="font-bold text-[#10264d]">
                        Pusat Pengelolaan Perpustakaan
                    </h3>
                    <p class="mt-1 text-xs text-slate-500">
                        Universitas Prabumulih
                    </p>
                </div>
            </div>

            <p class="mt-6 text-sm leading-7 text-slate-600">
                Dashboard administrator merupakan pusat pengelolaan
                Sistem Informasi Perpustakaan Universitas Prabumulih.
                Administrator dapat mengelola koleksi buku, kategori,
                data anggota, peminjaman, pengembalian, denda,
                pembayaran, serta laporan perpustakaan.
            </p>

            <div class="mt-6 rounded-xl border border-[#ead9ae] bg-[#fbf8f0] p-5">
                <p class="font-bold text-[#10264d]">
                    Informasi Administrator
                </p>
                <p class="mt-2 text-xs leading-6 text-slate-600">
                    Pastikan setiap transaksi dan perubahan data
                    perpustakaan dicatat dengan benar agar informasi
                    tetap tertib dan akurat.
                </p>
            </div>

        </div>

        <div class="rounded-2xl bg-gradient-to-br from-[#10264d] to-[#244d82] p-7 text-white shadow-md">

            <div class="flex h-12 w-12 items-center justify-center rounded-xl border border-[#f5dfa1]/25 bg-[#e3bd68]/15 text-2xl text-[#f5dfa1]">
                ✦
            </div>

            <h3 class="mt-6 text-lg font-bold">
                Aktivitas Terbaru
            </h3>

            <p class="mt-3 text-sm leading-7 text-blue-100">
                Informasi aktivitas administrasi perpustakaan
                akan ditampilkan di bagian ini.
            </p>

            <div class="mt-7 border-t border-white/15 pt-5">
                <p class="text-xs font-bold uppercase tracking-widest text-[#f5dfa1]">
                    Perpustakaan Digital
                </p>
                <p class="mt-2 text-xs leading-6 text-blue-200">
                    Pusat informasi dan sumber pengetahuan
                    Universitas Prabumulih.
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
