
@extends('layouts.app')

@section('content')
<div class="space-y-7">

    {{-- HEADER --}}
    <div class="overflow-hidden rounded-2xl bg-gradient-to-r from-[#091a36] via-[#10264d] to-[#244d80] p-6 text-white shadow-lg sm:p-8">
        <div class="flex flex-col justify-between gap-5 sm:flex-row sm:items-center">
            <div>
                <div class="mb-3 flex items-center gap-2">
                    <span class="rounded-full border border-[#e3bd68]/40 bg-[#e3bd68]/15 px-3 py-1 text-xs font-bold uppercase tracking-wider text-[#f5dfa1]">
                        Manajemen Anggota
                    </span>
                    <span class="h-1 w-8 rounded-full bg-[#e3bd68]"></span>
                </div>

                <h1 class="text-2xl font-extrabold sm:text-3xl">
                    Detail Anggota
                </h1>

                <p class="mt-2 text-sm text-blue-100">
                    Informasi lengkap profil dan akun anggota perpustakaan.
                </p>
            </div>

        </div>

        <div class="mt-7 h-1 w-20 rounded-full bg-[#e3bd68]"></div>
    </div>

    {{-- NOTIFIKASI --}}
    @if (session('success'))
        <div class="rounded-xl border border-emerald-200 bg-emerald-50 p-4 text-sm font-semibold text-emerald-800">
            {{ session('success') }}
        </div>
    @endif

    {{-- STATUS AKUN --}}
    @php
        $user = $anggota->user;
        $isAktif = $user?->is_active;

        $warnaStatus = $isAktif
            ? 'bg-emerald-100 text-emerald-800'
            : 'bg-red-100 text-red-800';
    @endphp

    <div class="grid grid-cols-1 gap-4 md:grid-cols-3">

        <div class="rounded-2xl bg-gradient-to-br from-[#091a36] to-[#244d80] p-6 text-white shadow-md">
            <p class="text-sm font-medium text-blue-100">Nomor Anggota</p>
            <h2 class="mt-3 break-all text-xl font-extrabold">
                {{ $anggota->nomor_anggota ?? '-' }}
            </h2>
            <div class="mt-5 h-1 w-12 rounded-full bg-[#e3bd68]"></div>
        </div>

        <div class="rounded-2xl bg-gradient-to-br from-[#10264d] to-[#315b8d] p-6 text-white shadow-md">
            <p class="text-sm font-medium text-blue-100">NIM</p>
            <h2 class="mt-3 break-all text-xl font-extrabold">
                {{ $anggota->nim ?? '-' }}
            </h2>
            <div class="mt-5 h-1 w-12 rounded-full bg-[#e3bd68]"></div>
        </div>

        <div class="rounded-2xl bg-gradient-to-br from-[#091a36] to-[#244d80] p-6 text-white shadow-md">
            <p class="text-sm font-medium text-blue-100">Status Akun</p>
            <div class="mt-4">
                <span class="inline-flex rounded-full px-4 py-2 text-sm font-bold {{ $warnaStatus }}">
                    {{ $isAktif ? 'Aktif' : 'Nonaktif' }}
                </span>
            </div>
            <div class="mt-5 h-1 w-12 rounded-full bg-[#e3bd68]"></div>
        </div>

    </div>

    {{-- INFORMASI PROFIL --}}
    <div class="overflow-hidden rounded-2xl border border-blue-100 bg-white shadow-sm">

        <div class="border-b border-blue-100 bg-gradient-to-r from-[#10264d] to-[#244d80] px-6 py-5">
            <div class="flex items-center gap-3">
                <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-[#e3bd68]/20 text-xl">
                    <span>👤</span>
                </div>
                <div>
                    <h2 class="font-bold text-white">Informasi Profil Anggota</h2>
                    <p class="mt-1 text-xs text-blue-100">
                        Identitas anggota perpustakaan
                    </p>
                </div>
            </div>
        </div>

        <div class="space-y-3 bg-[#f4f7fc] p-5 sm:p-6">

            <div class="flex flex-col justify-between gap-1 rounded-xl border border-blue-100 bg-white px-4 py-4 sm:flex-row sm:items-center">
                <span class="text-sm text-slate-500">Nomor Anggota</span>
                <span class="text-sm font-bold text-[#10264d]">
                    {{ $anggota->nomor_anggota ?? '-' }}
                </span>
            </div>

            <div class="flex flex-col justify-between gap-1 rounded-xl border border-blue-100 bg-white px-4 py-4 sm:flex-row sm:items-center">
                <span class="text-sm text-slate-500">NIM</span>
                <span class="text-sm font-bold text-[#10264d]">
                    {{ $anggota->nim ?? '-' }}
                </span>
            </div>

            <div class="flex flex-col justify-between gap-1 rounded-xl border border-blue-100 bg-white px-4 py-4 sm:flex-row sm:items-center">
                <span class="text-sm text-slate-500">Nama Lengkap</span>
                <span class="text-sm font-bold text-[#10264d]">
                    {{ $anggota->nama_lengkap ?? $user?->name ?? '-' }}
                </span>
            </div>

            <div class="flex flex-col justify-between gap-1 rounded-xl border border-blue-100 bg-white px-4 py-4 sm:flex-row sm:items-center">
                <span class="text-sm text-slate-500">Jenis Kelamin</span>
                <span class="text-sm font-bold text-[#10264d]">
                    {{ $anggota->jenis_kelamin ?? '-' }}
                </span>
            </div>

            <div class="flex flex-col justify-between gap-1 rounded-xl border border-blue-100 bg-white px-4 py-4 sm:flex-row sm:items-center">
                <span class="text-sm text-slate-500">Nomor Telepon</span>
                <span class="text-sm font-bold text-[#10264d]">
                    {{ $anggota->no_telepon ?? '-' }}
                </span>
            </div>

            <div class="flex flex-col justify-between gap-1 rounded-xl border border-blue-100 bg-white px-4 py-4 sm:flex-row sm:items-center">
                <span class="text-sm text-slate-500">Alamat</span>
                <span class="max-w-xl text-sm font-bold text-[#10264d] sm:text-right">
                    {{ $anggota->alamat ?? '-' }}
                </span>
            </div>

        </div>
    </div>

    {{-- INFORMASI AKUN --}}
    <div class="overflow-hidden rounded-2xl border border-blue-100 bg-white shadow-sm">

        <div class="border-b border-blue-100 bg-gradient-to-r from-[#10264d] to-[#244d80] px-6 py-5">
            <div class="flex items-center gap-3">
                <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-[#e3bd68]/20 text-xl">
                    <span>🔐</span>
                </div>
                <div>
                    <h2 class="font-bold text-white">Informasi Akun Login</h2>
                    <p class="mt-1 text-xs text-blue-100">
                        Informasi akses anggota ke sistem
                    </p>
                </div>
            </div>
        </div>

        <div class="space-y-3 bg-[#f4f7fc] p-5 sm:p-6">

            <div class="flex flex-col justify-between gap-1 rounded-xl border border-blue-100 bg-white px-4 py-4 sm:flex-row sm:items-center">
                <span class="text-sm text-slate-500">Nama Pengguna</span>
                <span class="text-sm font-bold text-[#10264d]">
                    {{ $user?->name ?? '-' }}
                </span>
            </div>

            <div class="flex flex-col justify-between gap-1 rounded-xl border border-blue-100 bg-white px-4 py-4 sm:flex-row sm:items-center">
                <span class="text-sm text-slate-500">Email</span>
                <span class="break-all text-sm font-bold text-[#10264d] sm:text-right">
                    {{ $user?->email ?? '-' }}
                </span>
            </div>

            <div class="flex flex-col justify-between gap-1 rounded-xl border border-blue-100 bg-white px-4 py-4 sm:flex-row sm:items-center">
                <span class="text-sm text-slate-500">Status Akun</span>
                <span class="inline-flex w-fit rounded-full px-3 py-1.5 text-xs font-bold {{ $warnaStatus }}">
                    {{ $isAktif ? 'Aktif' : 'Nonaktif' }}
                </span>
            </div>

        </div>
    </div>

    {{-- TOMBOL AKSI --}}
    <div class="flex flex-col justify-end gap-3 sm:flex-row">
        <a href="{{ route('admin.anggota.index') }}"
            class="rounded-xl border border-slate-300 bg-white px-6 py-3 text-center text-sm font-bold text-slate-600 transition hover:bg-slate-100">
            Kembali ke Daftar
        </a>

        <a href="{{ route('admin.anggota.edit', $anggota->id) }}"
            class="rounded-xl bg-gradient-to-r from-[#10264d] to-[#315b8d] px-6 py-3 text-center text-sm font-bold text-white shadow-md transition hover:from-[#091a36] hover:to-[#244d80]">
            Edit Data Anggota
        </a>
    </div>

</div>
@endsection