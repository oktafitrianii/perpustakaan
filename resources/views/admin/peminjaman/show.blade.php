
@extends('layouts.app')

@section('content')
<div class="space-y-6">

    {{-- HEADER --}}
    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
        <div>
            <p class="text-sm font-semibold uppercase tracking-[2px] text-amber-600">
                Manajemen Transaksi
            </p>
            <h1 class="mt-2 text-2xl font-bold text-slate-800">
                Detail Peminjaman
            </h1>
            <p class="mt-1 text-sm text-slate-500">
                Informasi lengkap pengajuan peminjaman anggota.
            </p>
        </div>

        <a href="{{ route('admin.peminjaman.index') }}"
           class="inline-flex items-center justify-center rounded-xl border border-slate-200 bg-white px-5 py-3 text-sm font-semibold text-slate-600 transition hover:bg-slate-50">
            Kembali ke Daftar
        </a>
    </div>

    {{-- PESAN BERHASIL / GAGAL --}}
    @if (session('success'))
        <div class="rounded-xl border border-emerald-200 bg-emerald-50 px-5 py-4 text-sm font-medium text-emerald-700">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="rounded-xl border border-red-200 bg-red-50 px-5 py-4 text-sm font-medium text-red-700">
            {{ session('error') }}
        </div>
    @endif

    {{-- INFORMASI TRANSAKSI --}}
    <div class="rounded-2xl border border-slate-100 bg-white p-6 shadow-sm">

        <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
            <div>
                <p class="text-sm text-slate-500">Nomor Peminjaman</p>
                <h2 class="mt-1 text-xl font-bold text-slate-800">
                    {{ $peminjaman->nomor_peminjaman }}
                </h2>
            </div>

            @php
                $warnaStatus = match ($peminjaman->status) {
                    'Menunggu Persetujuan' => 'bg-amber-100 text-amber-700',
                    'Disetujui' => 'bg-blue-100 text-blue-700',
                    'Sedang Dipinjam' => 'bg-indigo-100 text-indigo-700',
                    'Ditolak' => 'bg-red-100 text-red-700',
                    'Dibatalkan' => 'bg-slate-100 text-slate-600',
                    'Selesai' => 'bg-emerald-100 text-emerald-700',
                    default => 'bg-slate-100 text-slate-600',
                };
            @endphp

            <span class="inline-flex w-fit rounded-full px-4 py-2 text-sm font-semibold {{ $warnaStatus }}">
                {{ $peminjaman->status }}
            </span>
        </div>

        
<div class="mt-6 grid grid-cols-1 gap-5 border-t border-slate-100 pt-5 sm:grid-cols-2 lg:grid-cols-4">

    {{-- TANGGAL PENGAJUAN --}}
    <div>
        <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">
            Tanggal Pengajuan
        </p>
        <p class="mt-2 font-semibold text-slate-700">
            {{ $peminjaman->tanggal_pengajuan
                ? \Carbon\Carbon::parse($peminjaman->tanggal_pengajuan)->format('d F Y')
                : '-' }}
        </p>
    </div>

    {{-- TANGGAL DISETUJUI --}}
    <div>
        <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">
            Tanggal Disetujui
        </p>
        <p class="mt-2 font-semibold text-slate-700">
            {{ $peminjaman->tanggal_disetujui
                ? \Carbon\Carbon::parse($peminjaman->tanggal_disetujui)->format('d F Y H:i')
                : '-' }}
        </p>
    </div>

    {{-- TANGGAL PENGAMBILAN --}}
    <div>
        <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">
            Tanggal Pengambilan
        </p>
        <p class="mt-2 font-semibold text-blue-700">
            {{ $peminjaman->tanggal_pengambilan
                ? \Carbon\Carbon::parse($peminjaman->tanggal_pengambilan)->format('d F Y H:i')
                : '-' }}
        </p>
    </div>

    {{-- TANGGAL JATUH TEMPO --}}
    <div>
        <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">
            Tanggal Jatuh Tempo
        </p>
        <p class="mt-2 font-semibold text-red-600">
            {{ $peminjaman->tanggal_jatuh_tempo
                ? \Carbon\Carbon::parse($peminjaman->tanggal_jatuh_tempo)->format('d F Y')
                : '-' }}
        </p>
    </div>

</div>


            <div>
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">
                    Tanggal Disetujui
                </p>
                <p class="mt-2 font-semibold text-slate-700">
                    {{ $peminjaman->tanggal_disetujui
                        ? \Carbon\Carbon::parse($peminjaman->tanggal_disetujui)->format('d F Y H:i')
                        : '-' }}
                </p>
            </div>
        </div>

    </div>

    {{-- INFORMASI ANGGOTA --}}
    <div class="rounded-2xl border border-slate-100 bg-white p-6 shadow-sm">

        <div class="mb-5">
            <h2 class="font-bold text-slate-800">Informasi Anggota</h2>
            <p class="mt-1 text-sm text-slate-500">
                Identitas anggota yang mengajukan peminjaman.
            </p>
        </div>

        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3">

            <div>
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">
                    Nomor Anggota
                </p>
                <p class="mt-2 font-semibold text-slate-700">
                    {{ $peminjaman->anggota->nomor_anggota ?? '-' }}
                </p>
            </div>

            <div>
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">
                    NIM
                </p>
                <p class="mt-2 font-semibold text-slate-700">
                    {{ $peminjaman->anggota->nim ?? '-' }}
                </p>
            </div>

            <div>
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">
                    Nama Lengkap
                </p>
                <p class="mt-2 font-semibold text-slate-700">
                    {{ $peminjaman->anggota->nama_lengkap ?? '-' }}
                </p>
            </div>

            <div>
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">
                    Email
                </p>
                <p class="mt-2 font-semibold text-slate-700">
                    {{ $peminjaman->anggota->user->email ?? '-' }}
                </p>
            </div>

            <div>
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">
                    Nomor Telepon
                </p>
                <p class="mt-2 font-semibold text-slate-700">
                    {{ $peminjaman->anggota->no_telepon ?? '-' }}
                </p>
            </div>

            <div>
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">
                    Jenis Kelamin
                </p>
                <p class="mt-2 font-semibold text-slate-700">
                    {{ $peminjaman->anggota->jenis_kelamin ?? '-' }}
                </p>
            </div>

            <div class="sm:col-span-2 lg:col-span-3">
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">
                    Alamat
                </p>
                <p class="mt-2 font-semibold text-slate-700">
                    {{ $peminjaman->anggota->alamat ?? '-' }}
                </p>
            </div>

        </div>
    </div>

    {{-- DAFTAR BUKU --}}
    <div class="overflow-hidden rounded-2xl border border-slate-100 bg-white shadow-sm">

        <div class="border-b border-slate-100 p-6">
            <h2 class="font-bold text-slate-800">Daftar Buku yang Diajukan</h2>
            <p class="mt-1 text-sm text-slate-500">
                Buku-buku yang dipilih anggota untuk dipinjam.
            </p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[700px] text-left text-sm">

                <thead class="bg-slate-50 text-xs uppercase tracking-wider text-slate-500">
                    <tr>
                        <th class="px-6 py-4">No.</th>
                        <th class="px-6 py-4">Kode Buku</th>
                        <th class="px-6 py-4">Judul Buku</th>
                        <th class="px-6 py-4">Penulis</th>
                        <th class="px-6 py-4">Kategori</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100">

                    @forelse ($peminjaman->detailPeminjaman as $index => $detail)
                        <tr class="hover:bg-slate-50">
                            <td class="px-6 py-4 text-slate-500">
                                {{ $index + 1 }}
                            </td>

                            <td class="px-6 py-4 font-medium text-slate-600">
                                {{ $detail->buku->kode_buku ?? '-' }}
                            </td>

                            <td class="px-6 py-4 font-semibold text-slate-800">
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

        <div class="border-t border-slate-100 bg-slate-50/70 px-6 py-4">
            <p class="text-sm font-semibold text-slate-700">
                Total Buku:
                <span class="text-blue-700">
                    {{ $peminjaman->detailPeminjaman->count() }} buku
                </span>
            </p>
        </div>

    </div>

    {{-- AKSI ADMIN --}}
    @if ($peminjaman->status === 'Menunggu Persetujuan')

        <div class="rounded-2xl border border-slate-100 bg-white p-6 shadow-sm">

            <div class="mb-5">
                <h2 class="font-bold text-slate-800">Aksi Pengajuan</h2>
                <p class="mt-1 text-sm text-slate-500">
                    Periksa data anggota dan daftar buku sebelum memproses pengajuan.
                </p>
            </div>

            {{-- TOMBOL SETUJUI --}}
            <div class="rounded-xl border border-emerald-100 bg-emerald-50 p-5">
                <h3 class="font-semibold text-emerald-800">
                    Setujui Peminjaman
                </h3>

                <p class="mt-1 text-sm text-emerald-700">
                    Pengajuan akan berubah menjadi Disetujui. Stok buku masih dalam status reservasi sampai anggota mengambil buku.
                </p>

                <form action="{{ route('admin.peminjaman.setujui', $peminjaman->id) }}"
                      method="POST"
                      class="mt-4"
                      onsubmit="return confirm('Apakah kamu yakin ingin menyetujui pengajuan ini?')">
                    @csrf
                    @method('PATCH')

                    <button type="submit"
        style="background-color: #059669; color: #ffffff;"
        class="inline-flex items-center justify-center rounded-xl px-5 py-3 text-sm font-bold transition hover:opacity-90">
    Setujui Pengajuan
</button>
                </form>
            </div>

            {{-- FORM TOLAK --}}
            <div class="mt-5 rounded-xl border border-red-100 bg-red-50 p-5">
                <h3 class="font-semibold text-red-800">
                    Tolak Peminjaman
                </h3>

                <p class="mt-1 text-sm text-red-700">
                    Jika pengajuan ditolak, stok buku yang direservasi akan dikembalikan.
                </p>

                <form action="{{ route('admin.peminjaman.tolak', $peminjaman->id) }}"
                      method="POST"
                      class="mt-4"
                      onsubmit="return confirm('Apakah kamu yakin ingin menolak pengajuan ini?')">
                    @csrf
                    @method('PATCH')

                    <label for="catatan_admin"
                           class="mb-2 block text-sm font-semibold text-slate-700">
                        Alasan Penolakan
                    </label>

                    <textarea
                        name="catatan_admin"
                        id="catatan_admin"
                        rows="3"
                        maxlength="1000"
                        required
                        placeholder="Tuliskan alasan penolakan pengajuan..."
                        class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-700 outline-none transition focus:border-red-400 focus:ring-2 focus:ring-red-100"
                    >{{ old('catatan_admin') }}</textarea>

                    @error('catatan_admin')
                        <p class="mt-2 text-sm text-red-600">
                            {{ $message }}
                        </p>
                    @enderror

                    <button type="submit"
                            class="mt-4 inline-flex items-center justify-center rounded-xl bg-red-600 px-5 py-3 text-sm font-bold text-white transition hover:bg-red-700">
                        Tolak Pengajuan
                    </button>
                </form>
            </div>

        </div>

    @endif

    {{-- AKSI PENGAMBILAN BUKU --}}
@if ($peminjaman->status === 'Disetujui')

    <div class="rounded-2xl border border-blue-100 bg-white p-6 shadow-sm">

        <h2 class="font-bold text-slate-800">
            Proses Pengambilan Buku
        </h2>

        <p class="mt-2 text-sm leading-relaxed text-slate-500">
            Pastikan anggota sudah datang dan menerima seluruh buku yang tercantum dalam pengajuan ini sebelum memproses pengambilan.
        </p>

        <div class="mt-4 rounded-xl border border-blue-100 bg-blue-50 p-4">
            <p class="text-sm text-blue-800">
                Setelah diproses, status menjadi Sedang Dipinjam dan batas pengembalian ditetapkan 3 hari sejak tanggal pengambilan.
            </p>
        </div>

        <form action="{{ route('admin.peminjaman.ambil', $peminjaman->id) }}"
              method="POST"
              class="mt-5"
              onsubmit="return confirm('Pastikan anggota sudah menerima buku. Lanjutkan proses pengambilan?')">

            @csrf
            @method('PATCH')

            <button type="submit"
                    style="background-color: #2563eb; color: #ffffff;"
                    class="inline-flex items-center justify-center rounded-xl px-5 py-3 text-sm font-bold transition hover:opacity-90">
                Proses Pengambilan
            </button>

        </form>

    </div>

@endif

    {{-- CATATAN ADMIN --}}
    @if ($peminjaman->catatan_admin)
        <div class="rounded-2xl border border-amber-200 bg-amber-50 p-5">
            <p class="font-bold text-amber-800">Catatan Admin</p>
            <p class="mt-2 text-sm leading-relaxed text-amber-700">
                {{ $peminjaman->catatan_admin }}
            </p>
        </div>
    @endif

</div>
@endsection
