
@extends('layouts.app')

@section('content')
<div class="mx-auto max-w-[1500px] space-y-7">

    {{-- HERO DASHBOARD --}}
    <section
        class="relative isolate overflow-hidden rounded-3xl bg-cover bg-center shadow-xl"
        style="background-image: url('https://s3.ap-southeast-1.amazonaws.com/maukuliah/gallery/021041/Gedung%202%20UNPRA-thumbnail.jpg');"
    >
        <div class="absolute inset-0 -z-10 bg-gradient-to-r from-[#091a36]/95 via-[#10264d]/90 to-[#193d70]/65"></div>

        <div class="relative px-6 py-9 text-white sm:px-9 sm:py-12 lg:px-11 lg:py-14">
            <span class="inline-flex items-center gap-2 rounded-full border border-[#e3bd68]/40 bg-[#e3bd68]/15 px-4 py-2 text-[11px] font-bold tracking-[0.16em] text-[#f5dfa1]">
                <span class="h-2 w-2 rounded-full bg-[#e3bd68]"></span>
                AREA ANGGOTA
            </span>

            <h1 class="mt-5 max-w-3xl text-2xl font-extrabold leading-tight sm:text-3xl lg:text-4xl">
                Selamat Datang,
                <span class="text-[#f5dfa1]">{{ Auth::user()->name }}!</span>
            </h1>

            <p class="mt-4 max-w-2xl text-sm leading-7 text-blue-100 sm:text-base">
                Selamat datang di Perpustakaan Digital Universitas Prabumulih.
                Temukan koleksi buku, ajukan peminjaman, dan pantau aktivitas
                perpustakaanmu dengan mudah.
            </p>

            <div class="mt-7 flex flex-col gap-3 sm:flex-row">
                <a href="{{ route('anggota.katalog.index') }}"
                   class="inline-flex items-center justify-center gap-2 rounded-xl bg-[#e3bd68] px-5 py-3 text-sm font-bold text-[#10264d] shadow-lg transition hover:-translate-y-0.5 hover:bg-[#f5dfa1]">
                    <span>▤</span>
                    Jelajahi Katalog Buku
                    <span>→</span>
                </a>

                <a href="{{ route('anggota.peminjaman.index') }}"
                   class="inline-flex items-center justify-center gap-2 rounded-xl border border-white/30 bg-white/10 px-5 py-3 text-sm font-semibold text-white transition hover:bg-white/20">
                    <span>⇄</span>
                    Peminjaman Saya
                </a>
            </div>
        </div>
    </section>

    {{-- PINTASAN LAYANAN --}}
    <section>
        <div class="mb-5">
            <p class="text-xs font-bold uppercase tracking-[0.18em] text-[#bd9140]">
                LAYANAN PERPUSTAKAAN
            </p>

            <h2 class="mt-1 text-xl font-bold text-[#10264d] sm:text-2xl">
                Akses Layanan
            </h2>

            <p class="mt-1 text-sm text-slate-500">
                Akses berbagai layanan anggota dengan cepat dan mudah.
            </p>
        </div>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">

            {{-- KATALOG --}}
            <a href="{{ route('anggota.katalog.index') }}"
               class="group relative overflow-hidden rounded-2xl border border-[#34527d] bg-gradient-to-br from-[#10264d] via-[#193d70] to-[#244d82] p-5 text-white shadow-lg transition duration-300 hover:-translate-y-1 hover:shadow-xl sm:p-6">
                <div class="absolute -right-8 -top-8 h-32 w-32 rounded-full bg-white/[0.06] transition group-hover:scale-125"></div>

                <div class="relative">
                    <div class="flex h-12 w-12 items-center justify-center rounded-xl border border-[#f5dfa1]/30 bg-[#e3bd68]/15 text-2xl text-[#f5dfa1]">
                        ▤
                    </div>

                    <h3 class="mt-5 text-lg font-bold">Katalog Buku</h3>

                    <p class="mt-2 text-xs leading-6 text-blue-100">
                        Temukan dan cari koleksi buku perpustakaan.
                    </p>

                    <p class="mt-5 text-xs font-bold text-[#f5dfa1]">
                        Lihat koleksi <span class="ml-1">→</span>
                    </p>
                </div>
            </a>

            {{-- KERANJANG --}}
            <a href="{{ route('anggota.keranjang.index') }}"
               class="group relative overflow-hidden rounded-2xl border border-[#34527d] bg-gradient-to-br from-[#10264d] via-[#193d70] to-[#244d82] p-5 text-white shadow-lg transition duration-300 hover:-translate-y-1 hover:shadow-xl sm:p-6">
                <div class="absolute -right-8 -top-8 h-32 w-32 rounded-full bg-white/[0.06] transition group-hover:scale-125"></div>

                <div class="relative">
                    <div class="flex h-12 w-12 items-center justify-center rounded-xl border border-[#f5dfa1]/30 bg-[#e3bd68]/15 text-2xl text-[#f5dfa1]">
                        ▣
                    </div>

                    <h3 class="mt-5 text-lg font-bold">Keranjang</h3>

                    <p class="mt-2 text-xs leading-6 text-blue-100">
                        Periksa buku yang ingin diajukan untuk dipinjam.
                    </p>

                    <p class="mt-5 text-xs font-bold text-[#f5dfa1]">
                        Buka keranjang <span class="ml-1">→</span>
                    </p>
                </div>
            </a>

            {{-- PEMINJAMAN --}}
            <a href="{{ route('anggota.peminjaman.index') }}"
               class="group relative overflow-hidden rounded-2xl border border-[#34527d] bg-gradient-to-br from-[#10264d] via-[#193d70] to-[#244d82] p-5 text-white shadow-lg transition duration-300 hover:-translate-y-1 hover:shadow-xl sm:p-6">
                <div class="absolute -right-8 -top-8 h-32 w-32 rounded-full bg-white/[0.06] transition group-hover:scale-125"></div>

                <div class="relative">
                    <div class="flex h-12 w-12 items-center justify-center rounded-xl border border-[#f5dfa1]/30 bg-[#e3bd68]/15 text-2xl text-[#f5dfa1]">
                        ⇄
                    </div>

                    <h3 class="mt-5 text-lg font-bold">Peminjaman Saya</h3>

                    <p class="mt-2 text-xs leading-6 text-blue-100">
                        Pantau peminjaman yang telah disetujui dan berlangsung.
                    </p>

                    <p class="mt-5 text-xs font-bold text-[#f5dfa1]">
                        Lihat peminjaman <span class="ml-1">→</span>
                    </p>
                </div>
            </a>

            {{-- RIWAYAT --}}
            <a href="{{ route('anggota.riwayat.index') }}"
               class="group relative overflow-hidden rounded-2xl border border-[#34527d] bg-gradient-to-br from-[#10264d] via-[#193d70] to-[#244d82] p-5 text-white shadow-lg transition duration-300 hover:-translate-y-1 hover:shadow-xl sm:p-6">
                <div class="absolute -right-8 -top-8 h-32 w-32 rounded-full bg-white/[0.06] transition group-hover:scale-125"></div>

                <div class="relative">
                    <div class="flex h-12 w-12 items-center justify-center rounded-xl border border-[#f5dfa1]/30 bg-[#e3bd68]/15 text-2xl text-[#f5dfa1]">
                        ◷
                    </div>

                    <h3 class="mt-5 text-lg font-bold">Riwayat Peminjaman</h3>

                    <p class="mt-2 text-xs leading-6 text-blue-100">
                        Lihat catatan pengajuan dan transaksi sebelumnya.
                    </p>

                    <p class="mt-5 text-xs font-bold text-[#f5dfa1]">
                        Buka riwayat <span class="ml-1">→</span>
                    </p>
                </div>
            </a>

        </div>
    </section>

    {{-- INFORMASI LAYANAN --}}
    <section class="grid grid-cols-1 gap-5 lg:grid-cols-3">

        {{-- INFORMASI UTAMA --}}
        <div class="overflow-hidden rounded-2xl border border-[#34527d] bg-gradient-to-br from-[#10264d] via-[#193d70] to-[#244d82] p-6 text-white shadow-lg lg:col-span-2 sm:p-7">

            <div class="flex items-center gap-3">
                <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl border border-[#f5dfa1]/30 bg-[#e3bd68]/15 text-xl text-[#f5dfa1]">
                    ▣
                </div>

                <div>
                    <h3 class="font-bold">
                        Layanan Perpustakaan Digital
                    </h3>
                    <p class="mt-1 text-xs text-blue-100">
                        Universitas Prabumulih
                    </p>
                </div>
            </div>

            <p class="mt-5 text-sm leading-7 text-blue-100">
                Manfaatkan layanan perpustakaan digital untuk menemukan
                koleksi buku, mengajukan peminjaman, melihat status
                persetujuan, serta memantau pengembalian buku.
                Seluruh aktivitas dapat diakses melalui akun anggota.
            </p>

            <div class="mt-6 grid grid-cols-1 gap-3 sm:grid-cols-2">

                <div class="rounded-xl border border-white/15 bg-white/[0.07] p-4">
                    <p class="font-bold text-[#f5dfa1]">
                        Masa Peminjaman
                    </p>
                    <p class="mt-2 text-xs leading-5 text-blue-100">
                        Durasi peminjaman buku adalah 3 hari sejak buku diambil.
                    </p>
                </div>

                <div class="rounded-xl border border-white/15 bg-white/[0.07] p-4">
                    <p class="font-bold text-[#f5dfa1]">
                        Pengingat Pengembalian
                    </p>
                    <p class="mt-2 text-xs leading-5 text-blue-100">
                        Perhatikan notifikasi agar buku dapat dikembalikan tepat waktu.
                    </p>
                </div>

            </div>
        </div>

        {{-- SAHABAT LITERASI --}}
        <div class="relative overflow-hidden rounded-2xl border border-[#34527d] bg-gradient-to-br from-[#10264d] via-[#193d70] to-[#244d82] p-6 text-white shadow-lg sm:p-7">

            <div class="absolute -right-8 -top-8 h-36 w-36 rounded-full bg-white/[0.05]"></div>

            <div class="relative">
                <div class="flex h-12 w-12 items-center justify-center rounded-xl border border-[#f5dfa1]/30 bg-[#e3bd68]/15 text-2xl text-[#f5dfa1]">
                    ✦
                </div>

                <h3 class="mt-5 text-lg font-bold">
                    Sahabat Literasi
                </h3>

                <p class="mt-3 text-sm leading-7 text-blue-100">
                    Jadikan membaca sebagai kebiasaan. Temukan pengetahuan
                    baru dan manfaatkan koleksi perpustakaan untuk mendukung
                    kegiatan belajar.
                </p>

                <div class="mt-6 border-t border-white/15 pt-5">
                    <p class="text-xs font-bold uppercase tracking-widest text-[#f5dfa1]">
                        Perpustakaan Digital
                    </p>

                    <p class="mt-2 text-xs leading-6 text-blue-100">
                        Sumber informasi dan pengetahuan
                        Universitas Prabumulih.
                    </p>
                </div>
            </div>
        </div>

    </section>

    {{-- FOOTER --}}
    <footer class="border-t border-[#dce5f2] pt-5 text-center">
        <p class="text-xs text-slate-400">
            © {{ date('Y') }} Sistem Informasi Perpustakaan
            Universitas Prabumulih.
        </p>
    </footer>

</div>
@endsection
