
@extends('layouts.app')

@section('content')
<div class="space-y-7">

    @php
        $pengembalian = $denda->pengembalian;
        $detail = $pengembalian?->detailPeminjaman;
        $peminjaman = $detail?->peminjaman;
        $buku = $detail?->buku;

        $status = $denda->status_pembayaran;

        $warnaStatus = match ($status) {
            'Sudah Dibayar' => 'bg-green-100 text-green-700',
            'Menunggu Verifikasi' => 'bg-amber-100 text-amber-700',
            'Ditolak' => 'bg-red-100 text-red-700',
            default => 'bg-slate-100 text-slate-600',
        };

        $pembayaranMenunggu = $denda->pembayaran
            ->contains('status', 'Menunggu Verifikasi');

        $pembayaranBerhasil = $denda->pembayaran
            ->contains('status', 'Berhasil');

        $bolehBayar = in_array($status, ['Belum Dibayar', 'Ditolak'])
            && !$pembayaranMenunggu
            && !$pembayaranBerhasil;
    @endphp

    {{-- HEADER --}}
    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
        <div>
            <p class="text-sm font-semibold uppercase tracking-[2px] text-blue-600">
                Layanan Anggota
            </p>
            <h1 class="mt-1 text-2xl font-bold text-slate-800">
                Detail Denda
            </h1>
            <p class="mt-2 text-sm text-slate-500">
                Informasi lengkap denda keterlambatan pengembalian buku.
            </p>
        </div>

        <a href="{{ route('anggota.denda.index') }}"
            class="rounded-xl border border-slate-200 bg-white px-5 py-3 text-center text-sm font-semibold text-slate-600 hover:bg-slate-50">
            Kembali
        </a>
    </div>

    {{-- NOTIFIKASI --}}
    @if (session('success'))
        <div class="rounded-xl border border-green-200 bg-green-50 p-4 text-sm font-medium text-green-700">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
            <p class="font-semibold">Pembayaran belum dapat diproses:</p>
            <ul class="mt-2 list-inside list-disc">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- RINGKASAN --}}
    <div class="grid grid-cols-1 gap-5 md:grid-cols-3">

        <div class="rounded-2xl border border-slate-100 bg-white p-6 shadow-sm">
            <p class="text-sm text-slate-500">Total Denda</p>
            <h2 class="mt-3 text-2xl font-bold text-slate-800">
                Rp {{ number_format($denda->jumlah_denda, 0, ',', '.') }}
            </h2>
        </div>

        <div class="rounded-2xl border border-slate-100 bg-white p-6 shadow-sm">
            <p class="text-sm text-slate-500">Keterlambatan</p>
            <h2 class="mt-3 text-2xl font-bold text-amber-600">
                {{ $denda->jumlah_hari }} Hari
            </h2>
        </div>

        <div class="rounded-2xl border border-slate-100 bg-white p-6 shadow-sm">
            <p class="text-sm text-slate-500">Status Pembayaran</p>
            <div class="mt-4">
                <span class="rounded-full px-4 py-2 text-sm font-semibold {{ $warnaStatus }}">
                    {{ $status }}
                </span>
            </div>
        </div>

    </div>

    {{-- INFORMASI PEMINJAMAN --}}
    <div class="rounded-2xl border border-slate-100 bg-white p-6 shadow-sm">
        <h2 class="border-b border-slate-100 pb-4 text-lg font-bold text-slate-800">
            Informasi Peminjaman
        </h2>

        <div class="mt-5 space-y-4 text-sm">

            <div class="flex flex-col justify-between gap-1 sm:flex-row">
                <span class="text-slate-500">Nomor Peminjaman</span>
                <span class="font-semibold text-slate-700">
                    {{ $peminjaman?->nomor_peminjaman ?? '-' }}
                </span>
            </div>

            <div class="flex flex-col justify-between gap-1 sm:flex-row">
                <span class="text-slate-500">Judul Buku</span>
                <span class="font-semibold text-slate-700">
                    {{ $buku?->judul ?? '-' }}
                </span>
            </div>

            <div class="flex flex-col justify-between gap-1 sm:flex-row">
                <span class="text-slate-500">Kode Buku</span>
                <span class="font-semibold text-slate-700">
                    {{ $buku?->kode_buku ?? '-' }}
                </span>
            </div>

            <div class="flex flex-col justify-between gap-1 sm:flex-row">
                <span class="text-slate-500">Tanggal Pengembalian</span>
                <span class="font-semibold text-slate-700">
                    {{ $pengembalian?->tanggal_pengembalian?->format('d-m-Y H:i') ?? '-' }}
                </span>
            </div>

            <div class="flex flex-col justify-between gap-1 sm:flex-row">
                <span class="text-slate-500">Kondisi Buku</span>
                <span class="font-semibold text-slate-700">
                    {{ $pengembalian?->kondisi_buku ?? '-' }}
                </span>
            </div>

        </div>
    </div>

    {{-- RINCIAN DENDA --}}
    <div class="rounded-2xl border border-slate-100 bg-white p-6 shadow-sm">
        <h2 class="border-b border-slate-100 pb-4 text-lg font-bold text-slate-800">
            Rincian Perhitungan Denda
        </h2>

        <div class="mt-5 space-y-4 text-sm">
            <div class="flex justify-between gap-4">
                <span class="text-slate-500">Jumlah Hari Terlambat</span>
                <span class="font-semibold text-slate-700">
                    {{ $denda->jumlah_hari }} hari
                </span>
            </div>

            <div class="flex justify-between gap-4">
                <span class="text-slate-500">Tarif per Hari</span>
                <span class="font-semibold text-slate-700">
                    Rp {{ number_format($denda->tarif_per_hari, 0, ',', '.') }}
                </span>
            </div>

            <div class="flex justify-between gap-4 border-t border-slate-100 pt-4">
                <span class="font-bold text-slate-800">Total yang Harus Dibayar</span>
                <span class="text-lg font-bold text-blue-700">
                    Rp {{ number_format($denda->jumlah_denda, 0, ',', '.') }}
                </span>
            </div>
        </div>
    </div>

    {{-- FORM PEMBAYARAN TRANSFER --}}
    @if ($bolehBayar)
        <div class="overflow-hidden rounded-2xl border border-blue-100 bg-white shadow-sm">

            <div class="border-b border-blue-100 bg-blue-50 px-6 py-5">
                <h2 class="text-lg font-bold text-slate-800">
                    Pembayaran Denda
                </h2>
                <p class="mt-1 text-sm text-slate-600">
                    Silakan lakukan transfer sesuai nominal denda dan unggah bukti pembayaran.
                </p>
            </div>

            <form action="{{ route('anggota.denda.bayar', $denda->id) }}"
                method="POST"
                enctype="multipart/form-data"
                class="space-y-6 p-6">

                @csrf

                {{-- NOMINAL --}}
                <div class="rounded-xl border border-blue-100 bg-blue-50 p-5">
                    <p class="text-sm text-slate-500">Total yang harus ditransfer</p>
                    <p class="mt-2 text-2xl font-bold text-blue-800">
                        Rp {{ number_format($denda->jumlah_denda, 0, ',', '.') }}
                    </p>
                    <p class="mt-1 text-xs text-slate-500">
                        Pembayaran harus dilakukan secara penuh.
                    </p>
                </div>

                {{-- REKENING BANK --}}
                <div>
                    <label for="rekening_bank_id"
                        class="mb-2 block text-sm font-semibold text-slate-700">
                        Pilih Rekening Tujuan
                    </label>

                    @if ($rekeningBank->isNotEmpty())
                        <select name="rekening_bank_id"
                            id="rekening_bank_id"
                            required
                            class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-700 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100">

                            <option value="">-- Pilih rekening bank --</option>

                            @foreach ($rekeningBank as $rekening)
                                <option value="{{ $rekening->id }}"
                                    @selected(old('rekening_bank_id') == $rekening->id)>
                                    {{ $rekening->nama_bank }} -
                                    {{ $rekening->nomor_rekening }} -
                                    a.n. {{ $rekening->atas_nama }}
                                </option>
                            @endforeach
                        </select>
                    @else
                        <div class="rounded-xl border border-amber-200 bg-amber-50 p-4 text-sm text-amber-700">
                            Belum ada rekening bank aktif. Silakan hubungi Admin perpustakaan.
                        </div>
                    @endif

                    @error('rekening_bank_id')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- INFORMASI REKENING --}}
                @if ($rekeningBank->isNotEmpty())
                    <div class="rounded-xl border border-slate-200 bg-slate-50 p-5">
                        <p class="mb-3 text-sm font-semibold text-slate-700">
                            Informasi Rekening Tujuan
                        </p>

                        <div class="space-y-3">
                            @foreach ($rekeningBank as $rekening)
                                <div class="rounded-lg border border-slate-200 bg-white p-4">
                                    <p class="font-bold text-slate-800">
                                        {{ $rekening->nama_bank }}
                                    </p>
                                    <p class="mt-1 text-lg font-semibold tracking-wide text-blue-700">
                                        {{ $rekening->nomor_rekening }}
                                    </p>
                                    <p class="text-sm text-slate-500">
                                        Atas Nama: {{ $rekening->atas_nama }}
                                    </p>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                {{-- BUKTI TRANSFER --}}
                <div>
                    <label for="bukti_transfer"
                        class="mb-2 block text-sm font-semibold text-slate-700">
                        Upload Bukti Transfer
                    </label>

                    <input type="file"
                        name="bukti_transfer"
                        id="bukti_transfer"
                        accept=".jpg,.jpeg,.png,.pdf"
                        required
                        class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-600 file:mr-4 file:rounded-lg file:border-0 file:bg-blue-50 file:px-4 file:py-2 file:font-semibold file:text-blue-700 hover:file:bg-blue-100">

                    <p class="mt-2 text-xs text-slate-500">
                        Format JPG, JPEG, PNG, atau PDF. Ukuran maksimal 2 MB.
                    </p>

                    @error('bukti_transfer')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex flex-col justify-end gap-3 border-t border-slate-100 pt-5 sm:flex-row">
                    <a href="{{ route('anggota.denda.index') }}"
                        class="rounded-xl border border-slate-200 px-5 py-3 text-center text-sm font-semibold text-slate-600 hover:bg-slate-50">
                        Batal
                    </a>

                    <button type="submit"
                        @disabled($rekeningBank->isEmpty())
                        class="rounded-xl bg-blue-700 px-6 py-3 text-sm font-semibold text-white shadow-sm hover:bg-blue-800 disabled:cursor-not-allowed disabled:bg-slate-400">
                        Kirim Bukti Pembayaran
                    </button>
                </div>

            </form>
        </div>
    @elseif ($status === 'Menunggu Verifikasi')
        <div class="rounded-2xl border border-amber-200 bg-amber-50 p-6">
            <h2 class="font-bold text-amber-800">
                Pembayaran Sedang Diverifikasi
            </h2>
            <p class="mt-2 text-sm text-amber-700">
                Bukti transfer sudah dikirim. Silakan tunggu Admin memeriksa pembayaran Anda.
                Anda belum dapat mengirim pembayaran baru selama proses verifikasi berlangsung.
            </p>
        </div>
    @elseif ($status === 'Sudah Dibayar')
        <div class="rounded-2xl border border-green-200 bg-green-50 p-6">
            <h2 class="font-bold text-green-800">
                Denda Sudah Lunas
            </h2>
            <p class="mt-2 text-sm text-green-700">
                Pembayaran denda Anda telah berhasil diverifikasi oleh Admin.
            </p>
        </div>
    @endif

    {{-- RIWAYAT PEMBAYARAN --}}
    <div class="overflow-hidden rounded-2xl border border-slate-100 bg-white shadow-sm">

        <div class="border-b border-slate-100 px-6 py-5">
            <h2 class="text-lg font-bold text-slate-800">
                Riwayat Pembayaran
            </h2>
            <p class="mt-1 text-sm text-slate-500">
                Riwayat pembayaran denda yang pernah dilakukan.
            </p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[750px] text-left text-sm">
                <thead class="bg-slate-50 text-xs uppercase tracking-wider text-slate-500">
                    <tr>
                        <th class="px-5 py-4">No.</th>
                        <th class="px-5 py-4">Tanggal</th>
                        <th class="px-5 py-4">Metode</th>
                        <th class="px-5 py-4">Jumlah</th>
                        <th class="px-5 py-4">Status</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100 text-slate-600">
                    @forelse ($denda->pembayaran as $index => $pembayaran)
                        @php
                            $warnaPembayaran = match ($pembayaran->status) {
                                'Berhasil' => 'bg-green-100 text-green-700',
                                'Menunggu Verifikasi' => 'bg-amber-100 text-amber-700',
                                'Ditolak' => 'bg-red-100 text-red-700',
                                default => 'bg-slate-100 text-slate-600',
                            };
                        @endphp

                        <tr>
                            <td class="px-5 py-4">{{ $index + 1 }}</td>

                            <td class="whitespace-nowrap px-5 py-4">
                                {{ $pembayaran->tanggal_pembayaran?->format('d-m-Y H:i') ?? '-' }}
                            </td>

                            <td class="px-5 py-4">
                                {{ $pembayaran->metode_pembayaran }}
                            </td>

                            <td class="whitespace-nowrap px-5 py-4 font-semibold">
                                Rp {{ number_format($pembayaran->jumlah_bayar, 0, ',', '.') }}
                            </td>

                            <td class="px-5 py-4">
                                <span class="rounded-full px-3 py-1.5 text-xs font-semibold {{ $warnaPembayaran }}">
                                    {{ $pembayaran->status }}
                                </span>
                            </td>
                        </tr>

                    @empty
                        <tr>
                            <td colspan="5" class="px-5 py-10 text-center text-slate-400">
                                Belum ada riwayat pembayaran.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>

</div>
@endsection
