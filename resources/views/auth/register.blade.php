
<x-guest-layout>
    <div class="mb-6 text-center">
        <h1 class="text-2xl font-bold text-blue-950">
            Pendaftaran Anggota
        </h1>
        <p class="mt-2 text-sm text-gray-500">
            Sistem Informasi Perpustakaan Universitas Prabumulih
        </p>
        <div class="mx-auto mt-4 h-1 w-16 rounded-full bg-blue-600"></div>
    </div>

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <div>
            <x-input-label for="nim" value="Nomor Induk Mahasiswa (NIM)" />
            <x-text-input
                id="nim"
                class="mt-1 block w-full"
                type="text"
                name="nim"
                :value="old('nim')"
                required
                autofocus
                placeholder="Masukkan NIM"
            />
            <x-input-error :messages="$errors->get('nim')" class="mt-2" />
        </div>

        <div class="mt-4">
            <x-input-label for="nama_lengkap" value="Nama Lengkap" />
            <x-text-input
                id="nama_lengkap"
                class="mt-1 block w-full"
                type="text"
                name="nama_lengkap"
                :value="old('nama_lengkap')"
                required
                placeholder="Masukkan nama lengkap"
            />
            <x-input-error :messages="$errors->get('nama_lengkap')" class="mt-2" />
        </div>

        <div class="mt-4">
            <x-input-label for="jenis_kelamin" value="Jenis Kelamin" />
            <select
                id="jenis_kelamin"
                name="jenis_kelamin"
                required
                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
            >
                <option value="">Pilih jenis kelamin</option>
                <option value="Laki-laki" @selected(old('jenis_kelamin') === 'Laki-laki')>
                    Laki-laki
                </option>
                <option value="Perempuan" @selected(old('jenis_kelamin') === 'Perempuan')>
                    Perempuan
                </option>
            </select>
            <x-input-error :messages="$errors->get('jenis_kelamin')" class="mt-2" />
        </div>

        <div class="mt-4">
            <x-input-label for="email" value="Alamat Email" />
            <x-text-input
                id="email"
                class="mt-1 block w-full"
                type="email"
                name="email"
                :value="old('email')"
                required
                autocomplete="username"
                placeholder="contoh@email.com"
            />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div class="mt-4">
            <x-input-label for="no_telepon" value="Nomor Telepon" />
            <x-text-input
                id="no_telepon"
                class="mt-1 block w-full"
                type="tel"
                name="no_telepon"
                :value="old('no_telepon')"
                required
                placeholder="Masukkan nomor telepon"
            />
            <x-input-error :messages="$errors->get('no_telepon')" class="mt-2" />
        </div>

        <div class="mt-4">
            <x-input-label for="alamat" value="Alamat Lengkap" />
            <textarea
                id="alamat"
                name="alamat"
                rows="3"
                required
                placeholder="Masukkan alamat lengkap"
                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
            >{{ old('alamat') }}</textarea>
            <x-input-error :messages="$errors->get('alamat')" class="mt-2" />
        </div>

        <div class="mt-4">
            <x-input-label for="password" value="Password" />
            <x-text-input
                id="password"
                class="mt-1 block w-full"
                type="password"
                name="password"
                required
                autocomplete="new-password"
                placeholder="Buat password"
            />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div class="mt-4">
            <x-input-label for="password_confirmation" value="Konfirmasi Password" />
            <x-text-input
                id="password_confirmation"
                class="mt-1 block w-full"
                type="password"
                name="password_confirmation"
                required
                autocomplete="new-password"
                placeholder="Ulangi password"
            />
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <div class="mt-6">
            <x-primary-button class="w-full justify-center bg-blue-700 hover:bg-blue-800 focus:bg-blue-800 active:bg-blue-900">
                Daftar Sekarang
            </x-primary-button>
        </div>

        <div class="mt-5 text-center text-sm text-gray-600">
            Sudah memiliki akun?
            <a
                href="{{ route('login') }}"
                class="font-semibold text-blue-700 hover:text-blue-900"
            >
                Masuk di sini
            </a>
        </div>
    </form>
</x-guest-layout>
