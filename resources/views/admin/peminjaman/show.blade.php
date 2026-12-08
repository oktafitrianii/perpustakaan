
@extends('layouts.app')

@section('content')
<div class="space-y-6">

    {{-- HEADER --}}
    <div class="relative overflow-hidden rounded-2xl bg-gradient-to-r from-[#091a36] via-[#10264d] to-[#1c477d] p-6 text-white shadow-lg sm:p-8">
        <div class="absolute -right-10 -top-16 h-48 w-48 rounded-full bg-white/5"></div>
        <div class="absolute -bottom-20 right-32 h-48 w-48 rounded-full bg-[#e3bd68]/10"></div>

        <div class="relative z-10 flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
            <div>
                <p class="text-xs font-bold uppercase tracking-[2px] text-[#e3bd68]">
                    Manajemen Transaksi
                </p>
                <h1 class="mt-2 text-2xl font-bold sm:text-3xl">
                    Detail Peminjaman
                </h1>
                <p class="mt-2 text-sm text-blue-100">
                    Informasi lengkap pengajuan peminjaman anggota.
                </p>
            </div>

            <a href="{{ route('admin.peminjaman.index') }}"
               class="inline-flex items-center justify-center rounded-xl border border-white/30 bg-white/10 px-5 py-3 text-sm font-semibold text-white transition hover:bg-white/20">
                Kembali ke Daftar
            </a>
        </div>
    </div>

    {{-- NOTIFIKASI --}}
    @if (session('success'))
        <div class="rounded-xl border border-green-200 bg-green-50 px-5 py-4 text-sm font-medium text-green-700">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="rounded-xl border border-red-200 bg-red-50 px-5 py-4 text-sm font-medium text-red-700">
            {{ session('error') }}
        </div>
    @endif

    @php
        $warnaStatus = match ($peminjaman->status) {
            'Menunggu Persetujuan' => 'bg-amber-100 text-amber-800',
            'Disetujui' => 'bg-blue-100 text-blue-800',
            'Sedang Dipinjam' => 'bg-indigo-100 text-indigo-800',
            'Ditolak' => 'bg-red-100 text-red-800',
            'Dibatalkan' => 'bg-slate-100 text-slate-600',
            'Selesai' => 'bg-green-100 text-green-800',
            default => 'bg-slate-100 text-slate-600',
        };
    @endphp

    {{-- INFORMASI TRANSAKSI --}}
    <div class="overflow-hidden rounded-2xl border border-blue-100 bg-white shadow-sm">

        <div class="flex flex-col justify-between gap-4 bg-gradient-to-r from-[#10264d] to-[#1c477d] p-6 sm:flex-row sm:items-center">
            <div>
                <p class="text-sm text-blue-100">Nomor Peminjaman</p>
                <h2 class="mt-1 text-xl font-bold text-white">
                    {{ $peminjaman->nomor_peminjaman }}
                </h2>
            </div>

            <span class="inline-flex w-fit rounded-full bg-white px-4 py-2 text-sm font-bold {{ $warnaStatus }}">
                {{ $peminjaman->status }}
            </span>
        </div>

        <div class="grid grid-cols-1 gap-5 bg-[#f3f7ff] p-6 sm:grid-cols-2 lg:grid-cols-4">

            <div class="rounded-xl border border-blue-100 bg-white p-4">
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">
                    Tanggal Pengajuan
                </p>
                <p class="mt-2 font-bold text-[#10264d]">
                    {{ $peminjaman->tanggal_pengajuan
                        ? \Carbon\Carbon::parse($peminjaman->tanggal_pengajuan)->format('d F Y')
                        : '-' }}
                </p>
            </div>

            <div class="rounded-xl border border-blue-100 bg-white p-4">
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">
                    Tanggal Disetujui
                </p>
                <p class="mt-2 font-bold text-[#10264d]">
                    {{ $peminjaman->tanggal_disetujui
                        ? \Carbon\Carbon::parse($peminjaman->tanggal_disetujui)->format('d F Y H:i')
                        : '-' }}
                </p>
            </div>

            <div class="rounded-xl border border-blue-100 bg-white p-4">
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">
                    Tanggal Pengambilan
                </p>
                <p class="mt-2 font-bold text-blue-700">
                    {{ $peminjaman->tanggal_pengambilan
                        ? \Carbon\Carbon::parse($peminjaman->tanggal_pengambilan)->format('d F Y H:i')
                        : '-' }}
                </p>
            </div>

            <div class="rounded-xl border border-blue-100 bg-white p-4">
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">
                    Tanggal Jatuh Tempo
                </p>
                <p class="mt-2 font-bold text-red-600">
                    {{ $peminjaman->tanggal_jatuh_tempo
                        ? \Carbon\Carbon::parse($peminjaman->tanggal_jatuh_tempo)->format('d F Y')
                        : '-' }}
                </p>
            </div>

        </div>
    </div>

    {{-- INFORMASI ANGGOTA --}}
    <div class="overflow-hidden rounded-2xl border border-blue-100 bg-white shadow-sm">

        <div class="border-b border-blue-100 bg-[#eaf2ff] p-5">
            <h2 class="font-bold text-[#10264d]">Informasi Anggota</h2>
            <p class="mt-1 text-sm text-slate-600">
                Identitas anggota yang mengajukan peminjaman.
            </p>
        </div>

        <div class="grid grid-cols-1 gap-5 p-6 sm:grid-cols-2 lg:grid-cols-3">

            <div>
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Nomor Anggota</p>
                <p class="mt-2 font-semibold text-[#10264d]">
                    {{ $peminjaman->anggota->nomor_anggota ?? '-' }}
                </p>
            </div>

            <div>
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">NIM</p>
                <p class="mt-2 font-semibold text-[#10264d]">
                    {{ $peminjaman->anggota->nim ?? '-' }}
                </p>
            </div>

            <div>
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Nama Lengkap</p>
                <p class="mt-2 font-semibold text-[#10264d]">
                    {{ $peminjaman->anggota->nama_lengkap ?? '-' }}
                </p>
            </div>

            <div>
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Email</p>
                <p class="mt-2 break-all font-semibold text-[#10264d]">
                    {{ $peminjaman->anggota->user->email ?? '-' }}
                </p>
            </div>

            <div>
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Nomor Telepon</p>
                <p class="mt-2 font-semibold text-[#10264d]">
                    {{ $peminjaman->anggota->no_telepon ?? '-' }}
                </p>
            </div>

            <div>
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Jenis Kelamin</p>
                <p class="mt-2 font-semibold text-[#10264d]">
                    {{ $peminjaman->anggota->jenis_kelamin ?? '-' }}
                </p>
            </div>

            <div class="sm:col-span-2 lg:col-span-3">
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Alamat</p>
                <p class="mt-2 font-semibold leading-relaxed text-[#10264d]">
                    {{ $peminjaman->anggota->alamat ?? '-' }}
                </p>
            </div>

        </div>
    </div>

    {{-- DAFTAR BUKU --}}
    <div class="overflow-hidden rounded-2xl border border-blue-100 bg-white shadow-sm">

        <div class="border-b border-blue-100 bg-[#eaf2ff] p-5">
            <h2 class="font-bold text-[#10264d]">Daftar Buku yang Diajukan</h2>
            <p class="mt-1 text-sm text-slate-600">
                Buku-buku yang dipilih anggota untuk dipinjam.
            </p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[700px] text-left text-sm">

                <thead class="bg-[#10264d] text-xs uppercase tracking-wider text-white">
                    <tr>
                        <th class="px-6 py-4">No.</th>
                        <th class="px-6 py-4">Kode Buku</th>
                        <th class="px-6 py-4">Judul Buku</th>
                        <th class="px-6 py-4">Penulis</th>
                        <th class="px-6 py-4">Kategori</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-blue-50">
                    @forelse ($peminjaman->detailPeminjaman as $index => $detail)
                        <tr class="transition hover:bg-[#f3f7ff]">
                            <td class="px-6 py-4 text-slate-500">
                                {{ $index + 1 }}
                            </td>

                            <td class="px-6 py-4 font-medium text-slate-600">
                                {{ $detail->buku->kode_buku ?? '-' }}
                            </td>

                            <td class="px-6 py-4 font-bold text-[#10264d]">
                                {{ $detail->buku->judul ?? 'Buku tidak ditemukan' }}
                            </td>

                            <td class="px-6 py-4 text-slate-600">
                                {{ $detail->buku->penulis ?? '-' }}
                            </td>

                            <td class="px-6 py-4 text-slate-600">
                                {{ $detail->buku->kategori->nama_kategori ?? '-' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-10 text-center text-slate-500">
                                Tidak ada detail buku pada transaksi ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>
        </div>

        <div class="border-t border-blue-100 bg-[#f3f7ff] px-6 py-4">
            <p class="text-sm font-semibold text-[#10264d]">
                Total Buku:
                <span class="text-blue-700">
                    {{ $peminjaman->detailPeminjaman->count() }} buku
                </span>
            </p>
        </div>

    </div>

    {{-- AKSI ADMIN: PERSETUJUAN --}}
    @if ($peminjaman->status === 'Menunggu Persetujuan')

        <div class="overflow-hidden rounded-2xl border border-blue-100 bg-white shadow-sm">

            <div class="border-b border-blue-100 bg-[#eaf2ff] p-5">
                <h2 class="font-bold text-[#10264d]">Aksi Pengajuan</h2>
                <p class="mt-1 text-sm text-slate-600">
                    Periksa data anggota dan daftar buku sebelum memproses pengajuan.
                </p>
            </div>

            <div class="space-y-5 p-5 sm:p-6">

                {{-- SETUJUI --}}
                <div class="rounded-xl border border-green-200 bg-green-50 p-5">
                    <h3 class="font-bold text-green-800">Setujui Peminjaman</h3>
                    <p class="mt-1 text-sm leading-relaxed text-green-700">
                        Pengajuan akan berubah menjadi Disetujui. Stok buku masih dalam status reservasi sampai anggota mengambil buku.
                    </p>

                    <form action="{{ route('admin.peminjaman.setujui', $peminjaman->id) }}"
                          method="POST"
                          class="mt-4"
                          onsubmit="return confirm('Apakah kamu yakin ingin menyetujui pengajuan ini?')">
                        @csrf
                        @method('PATCH')

                        <button type="submit"
                                class="inline-flex w-full items-center justify-center rounded-xl bg-green-700 px-5 py-3 text-sm font-bold text-white transition hover:bg-green-800 sm:w-auto">
                            Setujui Pengajuan
                        </button>
                    </form>
                </div>

                {{-- TOLAK --}}
                <div class="rounded-xl border border-red-200 bg-red-50 p-5">
                    <h3 class="font-bold text-red-800">Tolak Peminjaman</h3>
                    <p class="mt-1 text-sm leading-relaxed text-red-700">
                        Jika pengajuan ditolak, stok buku yang direservasi akan dikembalikan.
                    </p>

                    <form action="{{ route('admin.peminjaman.tolak', $peminjaman->id) }}"
                          method="POST"
                          class="mt-4"
                          onsubmit="return confirm('Apakah kamu yakin ingin menolak pengajuan ini?')">
                        @csrf
                        @method('PATCH')

                        <label for="catatan_admin" class="mb-2 block text-sm font-semibold text-[#10264d]">
                            Alasan Penolakan
                        </label>

                        <textarea
                            name="catatan_admin"
                            id="catatan_admin"
                            rows="3"
                            maxlength="1000"
                            required
                            placeholder="Tuliskan alasan penolakan pengajuan..."
                            class="w-full rounded-xl border border-red-200 bg-white px-4 py-3 text-sm text-slate-700 outline-none transition focus:border-red-400 focus:ring-2 focus:ring-red-100"
                        >{{ old('catatan_admin') }}</textarea>

                        @error('catatan_admin')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror

                        <button type="submit"
                                class="mt-4 inline-flex w-full items-center justify-center rounded-xl bg-red-700 px-5 py-3 text-sm font-bold text-white transition hover:bg-red-800 sm:w-auto">
                            Tolak Pengajuan
                        </button>
                    </form>
                </div>

            </div>
        </div>

    @endif

    {{-- AKSI ADMIN: PENGAMBILAN BUKU --}}
    @if ($peminjaman->status === 'Disetujui')

        <div class="overflow-hidden rounded-2xl border border-blue-100 bg-white shadow-sm">

            <div class="border-b border-blue-100 bg-[#eaf2ff] p-5">
                <h2 class="font-bold text-[#10264d]">Proses Pengambilan Buku</h2>
                <p class="mt-1 text-sm text-slate-600">
                    Konfirmasi setelah anggota benar-benar menerima buku.
                </p>
            </div>

            <div class="p-5 sm:p-6">
                <div class="rounded-xl border border-blue-200 bg-blue-50 p-4">
                    <p class="text-sm leading-relaxed text-blue-800">
                        Pastikan anggota sudah datang dan menerima seluruh buku yang tercantum dalam pengajuan ini. Setelah diproses, status menjadi Sedang Dipinjam dan batas pengembalian ditetapkan 3 hari sejak tanggal pengambilan.
                    </p>
                </div>

                <form action="{{ route('admin.peminjaman.ambil', $peminjaman->id) }}"
                      method="POST"
                      class="mt-5"
                      onsubmit="return confirm('Pastikan anggota sudah menerima buku. Lanjutkan proses pengambilan?')">
                    @csrf
                    @method('PATCH')

                    <button type="submit"
                            class="inline-flex w-full items-center justify-center rounded-xl bg-[#1c477d] px-5 py-3 text-sm font-bold text-white transition hover:bg-[#10264d] sm:w-auto">
                        Proses Pengambilan
                    </button>
                </form>
            </div>

        </div>

    @endif

    {{-- CATATAN ADMIN --}}
    @if ($peminjaman->catatan_admin)
        <div class="rounded-2xl border border-amber-200 bg-amber-50 p-5">
            <p class="font-bold text-amber-900">Catatan Admin</p>
            <p class="mt-2 text-sm leading-relaxed text-amber-800">
                {{ $peminjaman->catatan_admin }}
            </p>
        </div>
    @endif

</div>
@endsection
