
@extends('layouts.app')

@section('content')
<div class="p-6 space-y-6">

    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Data Anggota</h1>
            <p class="text-gray-500 mt-1">Kelola data anggota perpustakaan.</p>
        </div>

        <a href="{{ route('admin.anggota.create') }}"
           class="px-5 py-3 bg-blue-700 hover:bg-blue-800 text-white rounded-lg font-semibold">
            + Tambah Anggota
        </a>
    </div>

    @if(session('success'))
        <div class="p-4 bg-green-100 text-green-800 rounded-lg">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="p-4 bg-red-100 text-red-800 rounded-lg">
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="p-4 bg-red-100 text-red-800 rounded-lg">
            <ul class="list-disc pl-5">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div class="bg-white rounded-xl shadow p-5">
            <p class="text-sm text-gray-500">Total Anggota</p>
            <h2 class="text-3xl font-bold text-gray-800 mt-2">
                {{ $totalAnggota }}
            </h2>
        </div>

        <div class="bg-white rounded-xl shadow p-5">
            <p class="text-sm text-gray-500">Anggota Aktif</p>
            <h2 class="text-3xl font-bold text-green-600 mt-2">
                {{ $anggotaAktif }}
            </h2>
        </div>

        <div class="bg-white rounded-xl shadow p-5">
            <p class="text-sm text-gray-500">Anggota Nonaktif</p>
            <h2 class="text-3xl font-bold text-red-600 mt-2">
                {{ $anggotaNonaktif }}
            </h2>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow p-5">
        <form method="GET" action="{{ route('admin.anggota.index') }}"
              class="flex flex-col md:flex-row gap-3">

            <input type="text"
                   name="cari"
                   value="{{ request('cari') }}"
                   placeholder="Cari nama, NIM, nomor anggota, email..."
                   class="flex-1 border border-gray-300 rounded-lg px-4 py-3">

            <select name="status"
                    class="border border-gray-300 rounded-lg px-4 py-3">
                <option value="">Semua Status</option>
                <option value="1" {{ request('status') === '1' ? 'selected' : '' }}>
                    Aktif
                </option>
                <option value="0" {{ request('status') === '0' ? 'selected' : '' }}>
                    Nonaktif
                </option>
            </select>

            <button type="submit"
                    class="px-5 py-3 bg-blue-700 text-white rounded-lg">
                Cari
            </button>

            <a href="{{ route('admin.anggota.index') }}"
               class="px-5 py-3 bg-gray-200 text-gray-700 rounded-lg text-center">
                Reset
            </a>
        </form>
    </div>

    <div class="bg-white rounded-xl shadow overflow-hidden">
        <div class="p-5 border-b">
            <h2 class="font-bold text-gray-800">Daftar Anggota</h2>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-gray-100 text-gray-600">
                    <tr>
                        <th class="px-5 py-4">No.</th>
                        <th class="px-5 py-4">Nomor Anggota</th>
                        <th class="px-5 py-4">NIM</th>
                        <th class="px-5 py-4">Nama Lengkap</th>
                        <th class="px-5 py-4">Email</th>
                        <th class="px-5 py-4">No. Telepon</th>
                        <th class="px-5 py-4">Status</th>
                        <th class="px-5 py-4">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y">
                    @forelse($anggota as $item)
                        <tr class="hover:bg-gray-50">
                            <td class="px-5 py-4">
                                {{ $anggota->firstItem() + $loop->index }}
                            </td>

                            <td class="px-5 py-4">
                                {{ $item->nomor_anggota }}
                            </td>

                            <td class="px-5 py-4">
                                {{ $item->nim }}
                            </td>

                            <td class="px-5 py-4 font-semibold">
                                {{ $item->nama_lengkap }}
                            </td>

                            <td class="px-5 py-4">
                                {{ $item->user->email }}
                            </td>

                            <td class="px-5 py-4">
                                {{ $item->no_telepon }}
                            </td>

                            <td class="px-5 py-4">
                                @if($item->user->is_active)
                                    <span class="px-3 py-1 bg-green-100 text-green-700 rounded-full">
                                        Aktif
                                    </span>
                                @else
                                    <span class="px-3 py-1 bg-red-100 text-red-700 rounded-full">
                                        Nonaktif
                                    </span>
                                @endif
                            </td>

                            <td class="px-5 py-4">
                                <div class="flex gap-2">
                                    <a href="{{ route('admin.anggota.show', $item->id) }}"
                                       class="text-blue-600 hover:underline">
                                        Detail
                                    </a>

                                    <a href="{{ route('admin.anggota.edit', $item->id) }}"
                                       class="text-yellow-600 hover:underline">
                                        Edit
                                    </a>

                                    <form action="{{ route('admin.anggota.destroy', $item->id) }}"
                                          method="POST"
                                          onsubmit="return confirm('Yakin ingin menghapus anggota ini?')">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="text-red-600 hover:underline">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-5 py-10 text-center text-gray-500">
                                Belum ada data anggota.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-5">
            {{ $anggota->links() }}
        </div>
    </div>

</div>
@endsection
