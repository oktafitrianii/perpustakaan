
@extends('layouts.app')

@section('content')
<div class="space-y-6">

    <div>
        <p class="text-sm font-semibold uppercase tracking-widest text-amber-600">
            Perpustakaan Universitas Prabumulih
        </p>

        <h1 class="mt-2 text-2xl font-bold text-slate-800">
            Dashboard Anggota
        </h1>

        <p class="mt-1 text-sm text-slate-500">
            Selamat datang, {{ Auth::user()->name }}!
            Selamat menikmati layanan perpustakaan digital.
        </p>
    </div>

    <div class="rounded-2xl bg-gradient-to-r from-[#101d3a] to-[#254b7c] p-8 text-white shadow-sm">
        <h2 class="text-xl font-bold">
            Selamat Datang di Perpustakaan Digital
        </h2>

        <p class="mt-2 max-w-xl text-sm leading-relaxed text-blue-100">
            Temukan berbagai koleksi buku, ajukan peminjaman,
            dan pantau aktivitas peminjamanmu melalui sistem perpustakaan.
        </p>

        <a href="{{ route('anggota.katalog.index') }}"
           class="mt-5 inline-block rounded-xl bg-amber-400 px-5 py-3 text-sm font-bold text-[#101d3a] hover:bg-amber-300">
            Jelajahi Katalog Buku
        </a>
    </div>

</div>
@endsection
