
@extends('layouts.app')

@section('content')
<div class="p-6 space-y-6">

    <div>
        <a href="{{ route('admin.anggota.index') }}"
           class="text-blue-700 hover:underline">
            ← Kembali ke Data Anggota
        </a>

        <h1 class="text-2xl font-bold text-gray-800 mt-3">
            Tambah Anggota
        </h1>

        <p class="text-gray-500 mt-1">
            Tambahkan data mahasiswa sekaligus akun untuk login.
        </p>
    </div>

    @if($errors->any())
        <div class="p-4 bg-red-100 text-red-800 rounded-lg">
            <p class="font-semibold mb-2">Periksa kembali data berikut:</p>
            <ul class="list-disc pl-5">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.anggota.store') }}"
          method="POST"
          class="bg-white rounded-xl shadow p-6 space-y-6">

        @csrf

        <div>
            <h2 class="text-lg font-bold text-gray-800">
                Informasi Anggota
            </h2>
            <p class="text-sm text-gray-500">
                Masukkan identitas mahasiswa.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

            <div>
                <label class="block text-sm font-semibold mb-2">
                    Nomor Anggota
                </label>
                <input type="text"
                       name="nomor_anggota"
                       value="{{ old('nomor_anggota') }}"
                       placeholder="Contoh: AGT001"
                       required
                       class="w-full border border-gray-300 rounded-lg px-4 py-3">
            </div>

            <div>
                <label class="block text-sm font-semibold mb-2">
                    NIM
                </label>
                <input type="text"
                       name="nim"
                       value="{{ old('nim') }}"
                       placeholder="Masukkan NIM mahasiswa"
                       required
                       class="w-full border border-gray-300 rounded-lg px-4 py-3">
            </div>

            <div>
                <label class="block text-sm font-semibold mb-2">
                    Nama Lengkap
                </label>
                <input type="text"
                       name="nama_lengkap"
                       value="{{ old('nama_lengkap') }}"
                       placeholder="Masukkan nama lengkap"
                       required
                       class="w-full border border-gray-300 rounded-lg px-4 py-3">
            </div>

            <div>
                <label class="block text-sm font-semibold mb-2">
                    Jenis Kelamin
                </label>
                <select name="jenis_kelamin"
                        required
                        class="w-full border border-gray-300 rounded-lg px-4 py-3">
                    <option value="">-- Pilih Jenis Kelamin --</option>
                    <option value="Laki-laki"
                        {{ old('jenis_kelamin') == 'Laki-laki' ? 'selected' : '' }}>
                        Laki-laki
                    </option>
                    <option value="Perempuan"
                        {{ old('jenis_kelamin') == 'Perempuan' ? 'selected' : '' }}>
                        Perempuan
                    </option>
                </select>
            </div>

            <div>
                <label class="block text-sm font-semibold mb-2">
                    Nomor Telepon
                </label>
                <input type="text"
                       name="no_telepon"
                       value="{{ old('no_telepon') }}"
                       placeholder="Contoh: 08xxxxxxxxxx"
                       maxlength="20"
                       required
                       class="w-full border border-gray-300 rounded-lg px-4 py-3">
            </div>

            <div class="md:col-span-2">
                <label class="block text-sm font-semibold mb-2">
                    Alamat
                </label>
                <textarea name="alamat"
                          rows="3"
                          required
                          placeholder="Masukkan alamat lengkap"
                          class="w-full border border-gray-300 rounded-lg px-4 py-3">{{ old('alamat') }}</textarea>
            </div>

        </div>

        <div class="border-t pt-6">
            <h2 class="text-lg font-bold text-gray-800">
                Informasi Akun Login
            </h2>
            <p class="text-sm text-gray-500">
                Akun ini digunakan mahasiswa untuk masuk ke sistem perpustakaan.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

            <div>
                <label class="block text-sm font-semibold mb-2">
                    Email
                </label>
                <input type="email"
                       name="email"
                       value="{{ old('email') }}"
                       placeholder="contoh@email.com"
                       required
                       class="w-full border border-gray-300 rounded-lg px-4 py-3">
            </div>

            <div>
                <label class="block text-sm font-semibold mb-2">
                    Password
                </label>
                <input type="password"
                       name="password"
                       minlength="8"
                       placeholder="Minimal 8 karakter"
                       required
                       class="w-full border border-gray-300 rounded-lg px-4 py-3">
            </div>

        </div>

        <div class="flex flex-col sm:flex-row justify-end gap-3 border-t pt-5">

            <a href="{{ route('admin.anggota.index') }}"
               class="px-5 py-3 bg-gray-200 text-gray-700 rounded-lg text-center">
                Batal
            </a>

            <button type="submit"
                    class="px-5 py-3 bg-blue-700 hover:bg-blue-800 text-white rounded-lg font-semibold">
                Simpan Anggota
            </button>

        </div>

    </form>

</div>
@endsection
