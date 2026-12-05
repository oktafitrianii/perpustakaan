
@extends('layouts.app')

@section('content')
<div class="p-6 space-y-6">

    <div>
        <a href="{{ route('admin.anggota.index') }}"
           class="text-blue-700 hover:underline">
            ← Kembali ke Data Anggota
        </a>

        <h1 class="text-2xl font-bold text-gray-800 mt-3">
            Edit Data Anggota
        </h1>

        <p class="text-gray-500 mt-1">
            Perbarui identitas mahasiswa dan informasi akun.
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

    <form action="{{ route('admin.anggota.update', $anggota->id) }}"
          method="POST"
          class="bg-white rounded-xl shadow p-6 space-y-6">

        @csrf
        @method('PUT')

        <div>
            <h2 class="text-lg font-bold text-gray-800">
                Informasi Anggota
            </h2>
            <p class="text-sm text-gray-500">
                Perbarui identitas mahasiswa.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

            <div>
                <label class="block text-sm font-semibold mb-2">
                    Nomor Anggota
                </label>
                <input type="text"
                       name="nomor_anggota"
                       value="{{ old('nomor_anggota', $anggota->nomor_anggota) }}"
                       required
                       class="w-full border border-gray-300 rounded-lg px-4 py-3">
            </div>

            <div>
                <label class="block text-sm font-semibold mb-2">
                    NIM
                </label>
                <input type="text"
                       name="nim"
                       value="{{ old('nim', $anggota->nim) }}"
                       required
                       class="w-full border border-gray-300 rounded-lg px-4 py-3">
            </div>

            <div>
                <label class="block text-sm font-semibold mb-2">
                    Nama Lengkap
                </label>
                <input type="text"
                       name="nama_lengkap"
                       value="{{ old('nama_lengkap', $anggota->nama_lengkap) }}"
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
                        {{ old('jenis_kelamin', $anggota->jenis_kelamin) == 'Laki-laki' ? 'selected' : '' }}>
                        Laki-laki
                    </option>
                    <option value="Perempuan"
                        {{ old('jenis_kelamin', $anggota->jenis_kelamin) == 'Perempuan' ? 'selected' : '' }}>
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
                       value="{{ old('no_telepon', $anggota->no_telepon) }}"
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
                          class="w-full border border-gray-300 rounded-lg px-4 py-3">{{ old('alamat', $anggota->alamat) }}</textarea>
            </div>

        </div>

        <div class="border-t pt-6">
            <h2 class="text-lg font-bold text-gray-800">
                Informasi Akun Login
            </h2>
            <p class="text-sm text-gray-500">
                Email digunakan untuk login. Password boleh dikosongkan jika tidak ingin menggantinya.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

            <div>
                <label class="block text-sm font-semibold mb-2">
                    Email
                </label>
                <input type="email"
                       name="email"
                       value="{{ old('email', $anggota->user->email) }}"
                       required
                       class="w-full border border-gray-300 rounded-lg px-4 py-3">
            </div>

            <div>
                <label class="block text-sm font-semibold mb-2">
                    Password Baru
                </label>
                <input type="password"
                       name="password"
                       minlength="8"
                       placeholder="Kosongkan jika tidak diganti"
                       class="w-full border border-gray-300 rounded-lg px-4 py-3">
            </div>

            <div>
                <label class="block text-sm font-semibold mb-2">
                    Status Akun
                </label>
                <select name="is_active"
                        required
                        class="w-full border border-gray-300 rounded-lg px-4 py-3">
                    <option value="1"
                        {{ (string) old('is_active', (int) $anggota->user->is_active) === '1' ? 'selected' : '' }}>
                        Aktif
                    </option>
                    <option value="0"
                        {{ (string) old('is_active', (int) $anggota->user->is_active) === '0' ? 'selected' : '' }}>
                        Nonaktif
                    </option>
                </select>
            </div>

        </div>

        <div class="flex flex-col sm:flex-row justify-end gap-3 border-t pt-5">

            <a href="{{ route('admin.anggota.index') }}"
               class="px-5 py-3 bg-gray-200 text-gray-700 rounded-lg text-center">
                Batal
            </a>

            <button type="submit"
                    class="px-5 py-3 bg-blue-700 hover:bg-blue-800 text-white rounded-lg font-semibold">
                Simpan Perubahan
            </button>

        </div>

    </form>

</div>
@endsection
