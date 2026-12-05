
@extends('layouts.app')

@section('content')
<div class="space-y-7">

    @php
        $denda = $pembayaran->denda;
        $pengembalian = $denda?->pengembalian;
        $detail = $pengembalian?->detailPeminjaman;
        $peminjaman = $detail?->peminjaman;
        $anggota = $peminjaman?->anggota;
        $user = $anggota?->user;
        $buku = $detail?->buku;

        $status = $pembayaran->status;

        $warnaStatus = match ($status) {
            'Berhasil' => 'bg-green-100 text-green-700',
            'Menunggu Verifikasi' => 'bg-amber-100 text-amber-700',
            'Ditolak' => 'bg-red-100 text-red-700',
            default => 'bg-slate-100 text-slate-600',
        };

        $bukti = $pembayaran->bukti_transfer;
        $ekstensi = $bukti ? strtolower(pathinfo($bukti, PATHINFO_EXTENSION)) : null;
    @endphp

    {{-- HEADER --}}
    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
        <div>
            <p class="text-sm font-semibold uppercase tracking-[2px] text-blue-600">
                Manajemen Transaksi
            </p>
            <h1 class="mt-1 text-2xl font-bold text-slate-800">
                Detail Pembayaran
            </h1>
            <p class="mt-2 text-sm text-slate-500">
                Periksa informasi dan status transaksi pembayaran denda anggota.
            </p>
        </div>

        <a href="{{ route('admin.pembayaran.index') }}"
           class="inline-flex items-center justify-center rounded-xl border border-slate-200 px-5 py-3 text-sm font-semibold text-slate-600 transition hover:bg-slate-50">
            Kembali
        </a>
    </div>

    {{-- NOTIFIKASI --}}
    @if (session('success'))
        <div class="rounded-xl border border-green-200 bg-green-50 px-5 py-3 text-sm text-green-700">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="rounded-xl border border-red-200 bg-red-50 px-5 py-3 text-sm text-red-700">
            <p class="font-semibold">Terjadi kesalahan:</p>
            <ul class="mt-2 list-inside list-disc">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- STATUS PEMBAYARAN --}}
    <div class="rounded-2xl border border-slate-100 bg-white p-6 shadow-sm">
        <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
            <div>
                <p class="text-sm text-slate-500">Status Pembayaran</p>
                <span class="mt-2 inline-flex rounded-full px-4 py-2 text-sm font-semibold {{ $warnaStatus }}">
                    {{ $status }}
                </span>
            </div>

            <div>
                <p class="text-sm text-slate-500">Nomor Transaksi</p>
                <p class="mt-1 font-bold text-slate-800">
                    #{{ $pembayaran->id }}
                </p>
            </div>
        </div>
    </div>

    {{-- INFORMASI PEMBAYARAN --}}
    <div class="grid grid-cols-1 gap-5 lg:grid-cols-2">

        <div class="rounded-2xl border border-slate-100 bg-white p-6 shadow-sm">
            <h2 class="mb-5 text-lg font-bold text-slate-800">
                Informasi Pembayaran
            </h2>

            <div class="space-y-4 text-sm">

                <div class="flex justify-between gap-4 border-b border-slate-100 pb-3">
                    <span class="text-slate-500">Metode Pembayaran</span>
                    <span class="font-semibold text-slate-800">
                        {{ $pembayaran->metode_pembayaran }}
                    </span>
                </div>

                <div class="flex justify-between gap-4 border-b border-slate-100 pb-3">
                    <span class="text-slate-500">Jumlah Dibayar</span>
                    <span class="font-bold text-slate-800">
                        Rp {{ number_format($pembayaran->jumlah_bayar, 0, ',', '.') }}
                    </span>
                </div>

                <div class="flex justify-between gap-4 border-b border-slate-100 pb-3">
                    <span class="text-slate-500">Tanggal Pembayaran</span>
                    <span class="font-medium text-slate-800">
                        {{ $pembayaran->tanggal_pembayaran?->format('d/m/Y H:i') ?? '-' }}
                    </span>
                </div>

                <div class="flex justify-between gap-4 border-b border-slate-100 pb-3">
                    <span class="text-slate-500">Dibuat Oleh</span>
                    <span class="font-medium text-slate-800">
                        {{ $pembayaran->pembuat?->name ?? '-' }}
                    </span>
                </div>

                <div class="flex justify-between gap-4">
                    <span class="text-slate-500">Diverifikasi Oleh</span>
                    <span class="font-medium text-slate-800">
                        {{ $pembayaran->verifikator?->name ?? 'Belum diverifikasi' }}
                    </span>
                </div>

            </div>
        </div>

        {{-- INFORMASI REKENING --}}
        <div class="rounded-2xl border border-slate-100 bg-white p-6 shadow-sm">
            <h2 class="mb-5 text-lg font-bold text-slate-800">
                Informasi Rekening Tujuan
            </h2>

            @if ($pembayaran->metode_pembayaran === 'Transfer Bank' && $pembayaran->rekeningBank)
                <div class="space-y-4 text-sm">

                    <div>
                        <p class="text-slate-500">Nama Bank</p>
                        <p class="mt-1 font-semibold text-slate-800">
                            {{ $pembayaran->rekeningBank->nama_bank }}
                        </p>
                    </div>

                    <div>
                        <p class="text-slate-500">Nomor Rekening</p>
                        <p class="mt-1 font-semibold text-slate-800">
                            {{ $pembayaran->rekeningBank->nomor_rekening }}
                        </p>
                    </div>

                    <div>
                        <p class="text-slate-500">Atas Nama</p>
                        <p class="mt-1 font-semibold text-slate-800">
                            {{ $pembayaran->rekeningBank->atas_nama }}
                        </p>
                    </div>

                </div>
            @else
                <div class="rounded-xl bg-slate-50 p-5 text-sm text-slate-500">
                    Pembayaran dilakukan secara tunai. Tidak menggunakan rekening bank.
                </div>
            @endif
        </div>

    </div>

    {{-- INFORMASI ANGGOTA --}}
    <div class="rounded-2xl border border-slate-100 bg-white p-6 shadow-sm">
        <h2 class="mb-5 text-lg font-bold text-slate-800">
            Informasi Anggota dan Peminjaman
        </h2>

        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">

            <div>
                <p class="text-sm text-slate-500">Nama Anggota</p>
                <p class="mt-1 font-semibold text-slate-800">
                    {{ $user?->name ?? '-' }}
                </p>
            </div>

            <div>
                <p class="text-sm text-slate-500">NIM</p>
                <p class="mt-1 font-semibold text-slate-800">
                    {{ $anggota?->nim ?? '-' }}
                </p>
            </div>

            <div>
                <p class="text-sm text-slate-500">Nomor Peminjaman</p>
                <p class="mt-1 font-semibold text-slate-800">
                    {{ $peminjaman?->nomor_peminjaman ?? '-' }}
                </p>
            </div>

            <div>
                <p class="text-sm text-slate-500">Judul Buku</p>
                <p class="mt-1 font-semibold text-slate-800">
                    {{ $buku?->judul ?? '-' }}
                </p>
            </div>

        </div>
    </div>

    {{-- INFORMASI DENDA --}}
    <div class="rounded-2xl border border-slate-100 bg-white p-6 shadow-sm">
        <h2 class="mb-5 text-lg font-bold text-slate-800">
            Rincian Denda
        </h2>

        @if ($denda)
            <div class="grid grid-cols-1 gap-5 sm:grid-cols-3">

                <div>
                    <p class="text-sm text-slate-500">Jumlah Hari Terlambat</p>
                    <p class="mt-1 text-xl font-bold text-slate-800">
                        {{ $denda->jumlah_hari }} hari
                    </p>
                </div>

                <div>
                    <p class="text-sm text-slate-500">Tarif per Hari</p>
                    <p class="mt-1 text-xl font-bold text-slate-800">
                        Rp {{ number_format($denda->tarif_per_hari, 0, ',', '.') }}
                    </p>
                </div>

                <div>
                    <p class="text-sm text-slate-500">Total Denda</p>
                    <p class="mt-1 text-xl font-bold text-blue-700">
                        Rp {{ number_format($denda->jumlah_denda, 0, ',', '.') }}
                    </p>
                </div>

            </div>
        @else
            <p class="text-sm text-slate-500">Informasi denda tidak ditemukan.</p>
        @endif
    </div>

    {{-- BUKTI TRANSFER --}}
    <div class="rounded-2xl border border-slate-100 bg-white p-6 shadow-sm">
        <h2 class="mb-5 text-lg font-bold text-slate-800">
            Bukti Pembayaran
        </h2>

        @if ($bukti)
            <div class="space-y-4">

                @if (in_array($ekstensi, ['jpg', 'jpeg', 'png']))
                    <div class="overflow-hidden rounded-xl border border-slate-200 p-2">
                        <img
                            src="{{ asset('storage/' . $bukti) }}"
                            alt="Bukti Transfer"
                            class="mx-auto max-h-[500px] rounded-lg object-contain"
                        >
                    </div>
                @elseif ($ekstensi === 'pdf')
                    <div class="rounded-xl border border-slate-200 bg-slate-50 p-5">
                        <p class="text-sm font-semibold text-slate-700">
                            Dokumen bukti transfer PDF
                        </p>
                    </div>
                @endif

                <a href="{{ asset('storage/' . $bukti) }}"
                   target="_blank"
                   rel="noopener"
                   class="inline-flex rounded-xl bg-[#101d3a] px-5 py-3 text-sm font-semibold text-white transition hover:bg-[#19396c]">
                    Buka Bukti Pembayaran
                </a>

            </div>
        @else
            <p class="text-sm text-slate-500">
                Tidak ada bukti transfer untuk transaksi ini.
            </p>
        @endif
    </div>

    {{-- CATATAN --}}
    @if ($pembayaran->catatan)
        <div class="rounded-2xl border border-slate-100 bg-white p-6 shadow-sm">
            <h2 class="mb-3 text-lg font-bold text-slate-800">
                Catatan Pembayaran
            </h2>
            <p class="whitespace-pre-line text-sm text-slate-600">
                {{ $pembayaran->catatan }}
            </p>
        </div>
    @endif

    {{-- VERIFIKASI DAN PENOLAKAN --}}
    @if ($pembayaran->metode_pembayaran === 'Transfer Bank' && $status === 'Menunggu Verifikasi')

        <div class="rounded-2xl border border-slate-100 bg-white p-6 shadow-sm">
            <h2 class="text-lg font-bold text-slate-800">
                Tindakan Verifikasi
            </h2>

            <p class="mt-2 text-sm text-slate-500">
                Periksa bukti transfer dan pastikan nominal sesuai dengan jumlah denda sebelum mengambil tindakan.
            </p>

            <div class="mt-6 flex flex-col gap-4 sm:flex-row">

                {{-- FORM SETUJUI --}}
                <form
                    action="{{ route('admin.pembayaran.verifikasi', $pembayaran->id) }}"
                    method="POST"
                    onsubmit="return confirm('Apakah kamu yakin ingin menyetujui pembayaran ini?')"
                >
                    @csrf
                    @method('PATCH')

                    <button
                        type="submit"
                        class="w-full rounded-xl bg-green-600 px-6 py-3 text-sm font-semibold text-white transition hover:bg-green-700"
                    >
                        Setujui Pembayaran
                    </button>
                </form>

            </div>

            {{-- FORM TOLAK --}}
            <div class="mt-7 border-t border-slate-100 pt-6">
                <h3 class="font-bold text-slate-800">
                    Tolak Pembayaran
                </h3>

                <form
                    action="{{ route('admin.pembayaran.tolak', $pembayaran->id) }}"
                    method="POST"
                    class="mt-4 space-y-4"
                >
                    @csrf
                    @method('PATCH')

                    <div>
                        <label class="mb-2 block text-sm font-semibold text-slate-700">
                            Alasan Penolakan
                        </label>

                        <textarea
                            name="catatan"
                            rows="3"
                            required
                            maxlength="1000"
                            placeholder="Tuliskan alasan penolakan pembayaran..."
                            class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm outline-none transition focus:border-red-500 focus:ring-2 focus:ring-red-100"
                        >{{ old('catatan') }}</textarea>
                    </div>

                    <button
                        type="submit"
                        onclick="return confirm('Apakah kamu yakin ingin menolak pembayaran ini?')"
                        class="rounded-xl bg-red-600 px-6 py-3 text-sm font-semibold text-white transition hover:bg-red-700"
                    >
                        Tolak Pembayaran
                    </button>
                </form>
            </div>
        </div>

    @endif

</div>
@endsection
