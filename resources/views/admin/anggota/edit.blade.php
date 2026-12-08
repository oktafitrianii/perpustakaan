
@extends('layouts.app')

@section('content')
<div class="mx-auto max-w-6xl space-y-6">

    {{-- HEADER --}}
    <div class="overflow-hidden rounded-2xl shadow-lg"
         style="background: linear-gradient(120deg, #091a36, #183d73);">

        <div class="p-6 sm:p-8">
            <a href="{{ route('admin.anggota.index') }}"
               class="inline-flex items-center gap-2 text-sm font-semibold text-blue-100 hover:text-[#e3bd68]">
            </a>

            <div class="mt-6">
                <p class="text-xs font-extrabold uppercase tracking-[2px]"
                   style="color: #e3bd68;">
                    MANAJEMEN KEANGGOTAAN
                </p>

                <h1 class="mt-2 text-2xl font-extrabold text-white sm:text-3xl">
                    Edit Data Anggota
                </h1>

                <p class="mt-2 text-sm leading-6 text-blue-100">
                    Perbarui identitas mahasiswa dan informasi akun perpustakaan.
                </p>
            </div>
        </div>

        <div class="h-1.5" style="background: #e3bd68;"></div>
    </div>

    {{-- VALIDATION ERRORS --}}
    @if($errors->any())
        <div class="rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-800">
            <p class="mb-2 font-bold">Periksa kembali data berikut:</p>
            <ul class="list-disc space-y-1 pl-5">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- FORM --}}
    <form action="{{ route('admin.anggota.update', $anggota->id) }}"
          method="POST"
          class="overflow-hidden rounded-2xl border border-blue-100 bg-white shadow-md">

        @csrf
        @method('PUT')

        {{-- INFORMASI ANGGOTA --}}
        <div class="border-b border-blue-100 p-5 sm:p-7">

            <div class="mb-6 flex items-center gap-3">
                <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl text-xl"
                     style="background: #10264d; color: #f5dfa1;">
                    ♙
                </div>

                <div>
                    <h2 class="font-extrabold" style="color: #10264d;">
                        Informasi Anggota
                    </h2>
                    <p class="mt-1 text-xs text-slate-500">
                        Perbarui identitas mahasiswa yang terdaftar.
                    </p>
                </div>
            </div>

            <div class="grid grid-cols-1 gap-5 md:grid-cols-2">

                {{-- NOMOR ANGGOTA --}}
                <div>
                    <label for="nomor_anggota"
                           class="mb-2 block text-sm font-bold"
                           style="color: #19396c;">
                        Nomor Anggota <span class="text-red-500">*</span>
                    </label>

                    <input type="text"
                           id="nomor_anggota"
                           name="nomor_anggota"
                           value="{{ old('nomor_anggota', $anggota->nomor_anggota) }}"
                           required
                           class="w-full rounded-xl border border-blue-200 bg-white px-4 py-3 text-sm outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-100">

                    @error('nomor_anggota')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- NIM --}}
                <div>
                    <label for="nim"
                           class="mb-2 block text-sm font-bold"
                           style="color: #19396c;">
                        NIM <span class="text-red-500">*</span>
                    </label>

                    <input type="text"
                           id="nim"
                           name="nim"
                           value="{{ old('nim', $anggota->nim) }}"
                           required
                           class="w-full rounded-xl border border-blue-200 bg-white px-4 py-3 text-sm outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-100">

                    @error('nim')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- NAMA LENGKAP --}}
                <div>
                    <label for="nama_lengkap"
                           class="mb-2 block text-sm font-bold"
                           style="color: #19396c;">
                        Nama Lengkap <span class="text-red-500">*</span>
                    </label>

                    <input type="text"
                           id="nama_lengkap"
                           name="nama_lengkap"
                           value="{{ old('nama_lengkap', $anggota->nama_lengkap) }}"
                           required
                           class="w-full rounded-xl border border-blue-200 bg-white px-4 py-3 text-sm outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-100">

                    @error('nama_lengkap')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- JENIS KELAMIN --}}
                <div>
                    <label for="jenis_kelamin"
                           class="mb-2 block text-sm font-bold"
                           style="color: #19396c;">
                        Jenis Kelamin <span class="text-red-500">*</span>
                    </label>

                    <select id="jenis_kelamin"
                            name="jenis_kelamin"
                            required
                            class="w-full rounded-xl border border-blue-200 bg-white px-4 py-3 text-sm outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-100">

                        <option value="">-- Pilih Jenis Kelamin --</option>

                        <option value="Laki-laki"
                            {{ old('jenis_kelamin', $anggota->jenis_kelamin) == 'Laki-laki' ? 'selected' : '' }}>
                            Laki-laki
                        </option>

                        <option value="Perempuan"
                            {{ old('jenis_kelamin', $anggota->jenis_kelamin) == 'Perempuan' ? 'selected' : '' }}>
                            Perempuan
                        </option>
                    </select>

                    @error('jenis_kelamin')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- NOMOR TELEPON --}}
                <div>
                    <label for="no_telepon"
                           class="mb-2 block text-sm font-bold"
                           style="color: #19396c;">
                        Nomor Telepon <span class="text-red-500">*</span>
                    </label>

                    <input type="text"
                           id="no_telepon"
                           name="no_telepon"
                           value="{{ old('no_telepon', $anggota->no_telepon) }}"
                           maxlength="20"
                           required
                           class="w-full rounded-xl border border-blue-200 bg-white px-4 py-3 text-sm outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-100">

                    @error('no_telepon')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- ALAMAT --}}
                <div class="md:col-span-2">
                    <label for="alamat"
                           class="mb-2 block text-sm font-bold"
                           style="color: #19396c;">
                        Alamat <span class="text-red-500">*</span>
                    </label>

                    <textarea id="alamat"
                              name="alamat"
                              rows="3"
                              required
                              class="w-full rounded-xl border border-blue-200 bg-white px-4 py-3 text-sm outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-100">{{ old('alamat', $anggota->alamat) }}</textarea>

                    @error('alamat')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

            </div>
        </div>

        {{-- INFORMASI AKUN LOGIN --}}
        <div class="border-b border-blue-100 p-5 sm:p-7"
             style="background: #f3f7ff;">

            <div class="mb-6 flex items-center gap-3">
                <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl text-xl"
                     style="background: #10264d; color: #f5dfa1;">
                    ♙
                </div>

                <div>
                    <h2 class="font-extrabold" style="color: #10264d;">
                        Informasi Akun Login
                    </h2>
                    <p class="mt-1 text-xs text-slate-500">
                        Perbarui email, password, dan status akun anggota.
                    </p>
                </div>
            </div>

            <div class="grid grid-cols-1 gap-5 md:grid-cols-2">

                {{-- EMAIL --}}
                <div>
                    <label for="email"
                           class="mb-2 block text-sm font-bold"
                           style="color: #19396c;">
                        Email <span class="text-red-500">*</span>
                    </label>

                    <input type="email"
                           id="email"
                           name="email"
                           value="{{ old('email', $anggota->user->email) }}"
                           required
                           class="w-full rounded-xl border border-blue-200 bg-white px-4 py-3 text-sm outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-100">

                    @error('email')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- PASSWORD --}}
                <div>
                    <label for="password"
                           class="mb-2 block text-sm font-bold"
                           style="color: #19396c;">
                        Password Baru
                    </label>

                    <input type="password"
                           id="password"
                           name="password"
                           minlength="8"
                           placeholder="Kosongkan jika tidak diganti"
                           class="w-full rounded-xl border border-blue-200 bg-white px-4 py-3 text-sm outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-100">

                    <p class="mt-2 text-xs text-slate-500">
                        Isi hanya jika ingin mengganti password. Minimal 8 karakter.
                    </p>

                    @error('password')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- STATUS AKUN --}}
                <div>
                    <label for="is_active"
                           class="mb-2 block text-sm font-bold"
                           style="color: #19396c;">
                        Status Akun <span class="text-red-500">*</span>
                    </label>

                    <select id="is_active"
                            name="is_active"
                            required
                            class="w-full rounded-xl border border-blue-200 bg-white px-4 py-3 text-sm outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-100">

                        <option value="1"
                            {{ (string) old('is_active', (int) $anggota->user->is_active) === '1' ? 'selected' : '' }}>
                            Aktif
                        </option>

                        <option value="0"
                            {{ (string) old('is_active', (int) $anggota->user->is_active) === '0' ? 'selected' : '' }}>
                            Nonaktif
                        </option>
                    </select>

                    @error('is_active')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

            </div>

            <div class="mt-5 rounded-xl border border-blue-200 p-4"
                 style="background: #eaf2ff;">
                <p class="text-sm font-bold" style="color: #19396c;">
                    Informasi Status Akun
                </p>
                <p class="mt-1 text-xs leading-6 text-slate-600">
                    Akun aktif dapat digunakan untuk login. Akun nonaktif tidak dapat digunakan untuk masuk ke sistem perpustakaan.
                </p>
            </div>
        </div>

        {{-- ACTION BUTTONS --}}
        <div class="flex flex-col-reverse justify-end gap-3 p-5 sm:flex-row sm:p-7">

            <a href="{{ route('admin.anggota.index') }}"
               class="rounded-xl border border-blue-200 bg-white px-6 py-3 text-center text-sm font-bold transition hover:bg-blue-50"
               style="color: #19396c;">
                Batal
            </a>

            <button type="submit"
                    class="rounded-xl px-6 py-3 text-sm font-extrabold text-white shadow-md transition hover:-translate-y-0.5 hover:shadow-lg"
                    style="background: #10264d;">
                Simpan Perubahan
            </button>

        </div>

    </form>
</div>
@endsection
