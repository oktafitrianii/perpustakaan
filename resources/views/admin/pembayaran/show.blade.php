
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
            'Berhasil' => 'bg-emerald-100 text-emerald-800 border-emerald-200',
            'Menunggu Verifikasi' => 'bg-amber-100 text-amber-800 border-amber-200',
            'Ditolak' => 'bg-red-100 text-red-800 border-red-200',
            default => 'bg-slate-100 text-slate-700 border-slate-200',
        };

        $bukti = $pembayaran->bukti_transfer;
        $ekstensi = $bukti ? strtolower(pathinfo($bukti, PATHINFO_EXTENSION)) : null;
    @endphp

    {{-- HEADER --}}
    <div class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-[#091a36] via-[#10264d] to-[#28558b] p-6 shadow-xl sm:p-8">

        <div class="absolute -right-12 -top-16 h-56 w-56 rounded-full bg-[#e3bd68]/10 blur-3xl"></div>
        <div class="absolute -bottom-20 left-1/3 h-48 w-48 rounded-full bg-blue-400/10 blur-3xl"></div>

        <div class="relative flex flex-col justify-between gap-5 sm:flex-row sm:items-center">

            <div>
                <div class="mb-3 inline-flex items-center gap-2 rounded-full border border-[#e3bd68]/30 bg-white/10 px-3 py-1.5">
                    <span class="h-2 w-2 rounded-full bg-[#e3bd68]"></span>
                    <span class="text-[10px] font-bold uppercase tracking-[2px] text-[#f5dfa1]">
                        Manajemen Transaksi
                    </span>
                </div>

                <h1 class="text-2xl font-extrabold text-white sm:text-3xl">
                    Detail Pembayaran
                </h1>

                <p class="mt-2 max-w-xl text-sm leading-relaxed text-blue-100/80">
                    Periksa informasi transaksi, data anggota, rincian denda, dan bukti pembayaran sebelum melakukan verifikasi.
                </p>
            </div>

            <a href="{{ route('admin.pembayaran.index') }}"
               class="inline-flex shrink-0 items-center justify-center gap-2 rounded-xl border border-white/20 bg-white/10 px-5 py-3 text-sm font-bold text-white transition hover:bg-white/20">
                <span>←</span>
                Kembali
            </a>

        </div>
    </div>

    {{-- NOTIFIKASI --}}
    @if (session('success'))
        <div class="rounded-xl border border-emerald-200 bg-emerald-50 px-5 py-4 text-sm font-medium text-emerald-800">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="rounded-xl border border-red-200 bg-red-50 px-5 py-4 text-sm text-red-800">
            <p class="font-bold">Terjadi kesalahan:</p>
            <ul class="mt-2 list-inside list-disc space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- RINGKASAN STATUS --}}
    <div class="overflow-hidden rounded-2xl bg-gradient-to-r from-[#10264d] to-[#214b7d] p-6 shadow-lg">
        <div class="flex flex-col justify-between gap-5 sm:flex-row sm:items-center">

            <div>
                <p class="text-xs font-bold uppercase tracking-[1.5px] text-blue-200">
                    Status Pembayaran
                </p>

                <div class="mt-3">
                    <span class="inline-flex items-center gap-2 rounded-full border px-4 py-2 text-sm font-bold {{ $warnaStatus }}">
                        <span class="h-2 w-2 rounded-full bg-current"></span>
                        {{ $status }}
                    </span>
                </div>
            </div>

            <div class="rounded-xl border border-white/15 bg-white/10 px-5 py-4 sm:min-w-[190px]">
                <p class="text-xs font-medium text-blue-200">
                    Nomor Transaksi
                </p>
                <p class="mt-1 text-2xl font-extrabold text-[#f5dfa1]">
                    #{{ $pembayaran->id }}
                </p>
            </div>

        </div>
    </div>

    {{-- INFORMASI PEMBAYARAN --}}
    <div class="grid grid-cols-1 gap-5 lg:grid-cols-2">

        {{-- DATA PEMBAYARAN --}}
        <div class="overflow-hidden rounded-2xl border border-blue-100 bg-white shadow-sm">
            <div class="border-b border-blue-100 bg-gradient-to-r from-[#10264d] to-[#214b7d] px-6 py-4">
                <h2 class="font-bold text-white">
                    Informasi Pembayaran
                </h2>
                <p class="mt-1 text-xs text-blue-100">
                    Rincian transaksi pembayaran anggota
                </p>
            </div>

            <div class="space-y-4 p-6 text-sm">

                <div class="flex flex-col justify-between gap-1 border-b border-slate-100 pb-3 sm:flex-row sm:gap-4">
                    <span class="text-slate-500">Metode Pembayaran</span>
                    <span class="font-bold text-[#10264d]">
                        {{ $pembayaran->metode_pembayaran }}
                    </span>
                </div>

                <div class="flex flex-col justify-between gap-1 border-b border-slate-100 pb-3 sm:flex-row sm:gap-4">
                    <span class="text-slate-500">Jumlah Dibayar</span>
                    <span class="font-extrabold text-[#10264d]">
                        Rp {{ number_format($pembayaran->jumlah_bayar, 0, ',', '.') }}
                    </span>
                </div>

                <div class="flex flex-col justify-between gap-1 border-b border-slate-100 pb-3 sm:flex-row sm:gap-4">
                    <span class="text-slate-500">Tanggal Pembayaran</span>
                    <span class="font-semibold text-slate-800">
                        {{ $pembayaran->tanggal_pembayaran?->format('d/m/Y H:i') ?? '-' }}
                    </span>
                </div>

                <div class="flex flex-col justify-between gap-1 border-b border-slate-100 pb-3 sm:flex-row sm:gap-4">
                    <span class="text-slate-500">Dibuat Oleh</span>
                    <span class="font-semibold text-slate-800">
                        {{ $pembayaran->pembuat?->name ?? '-' }}
                    </span>
                </div>

                <div class="flex flex-col justify-between gap-1 sm:flex-row sm:gap-4">
                    <span class="text-slate-500">Diverifikasi Oleh</span>
                    <span class="font-semibold text-slate-800">
                        {{ $pembayaran->verifikator?->name ?? 'Belum diverifikasi' }}
                    </span>
                </div>

            </div>
        </div>

        {{-- REKENING TUJUAN --}}
        <div class="overflow-hidden rounded-2xl border border-blue-100 bg-white shadow-sm">
            <div class="border-b border-blue-100 bg-gradient-to-r from-[#10264d] to-[#214b7d] px-6 py-4">
                <h2 class="font-bold text-white">
                    Informasi Rekening Tujuan
                </h2>
                <p class="mt-1 text-xs text-blue-100">
                    Informasi rekening untuk transaksi transfer
                </p>
            </div>

            <div class="p-6">

                @if ($pembayaran->metode_pembayaran === 'Transfer Bank' && $pembayaran->rekeningBank)

                    <div class="rounded-xl border border-blue-100 bg-[#f2f6fd] p-5">
                        <div class="mb-5 flex items-center gap-3">
                            <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-[#10264d] text-xl text-[#f5dfa1]">
                                ▤
                            </div>
                            <div>
                                <p class="text-xs text-slate-500">Bank Tujuan</p>
                                <p class="font-extrabold text-[#10264d]">
                                    {{ $pembayaran->rekeningBank->nama_bank }}
                                </p>
                            </div>
                        </div>

                        <div class="space-y-4">
                            <div>
                                <p class="text-xs text-slate-500">Nomor Rekening</p>
                                <p class="mt-1 break-all text-lg font-extrabold tracking-wide text-[#10264d]">
                                    {{ $pembayaran->rekeningBank->nomor_rekening }}
                                </p>
                            </div>

                            <div class="border-t border-blue-100 pt-3">
                                <p class="text-xs text-slate-500">Atas Nama</p>
                                <p class="mt-1 font-bold text-slate-800">
                                    {{ $pembayaran->rekeningBank->atas_nama }}
                                </p>
                            </div>
                        </div>
                    </div>

                @else

                    <div class="flex min-h-[180px] flex-col items-center justify-center rounded-xl border border-dashed border-blue-200 bg-[#f2f6fd] p-6 text-center">
                        <div class="mb-3 flex h-12 w-12 items-center justify-center rounded-full bg-[#10264d] text-xl text-[#f5dfa1]">
                            Rp
                        </div>
                        <p class="font-bold text-[#10264d]">
                            Pembayaran Tunai
                        </p>
                        <p class="mt-2 max-w-xs text-xs leading-relaxed text-slate-500">
                            Transaksi ini dilakukan secara tunai sehingga tidak menggunakan rekening bank.
                        </p>
                    </div>

                @endif

            </div>
        </div>

    </div>

    {{-- INFORMASI ANGGOTA --}}
    <div class="overflow-hidden rounded-2xl border border-blue-100 bg-white shadow-sm">

        <div class="border-b border-blue-100 bg-gradient-to-r from-[#10264d] to-[#214b7d] px-6 py-4">
            <h2 class="font-bold text-white">
                Informasi Anggota dan Peminjaman
            </h2>
            <p class="mt-1 text-xs text-blue-100">
                Data anggota yang melakukan pembayaran denda
            </p>
        </div>

        <div class="grid grid-cols-1 gap-5 p-6 sm:grid-cols-2 lg:grid-cols-4">

            <div class="rounded-xl bg-[#f2f6fd] p-4">
                <p class="text-xs font-medium text-slate-500">Nama Anggota</p>
                <p class="mt-2 break-words font-bold text-[#10264d]">
                    {{ $user?->name ?? '-' }}
                </p>
            </div>

            <div class="rounded-xl bg-[#f2f6fd] p-4">
                <p class="text-xs font-medium text-slate-500">NIM</p>
                <p class="mt-2 font-bold text-[#10264d]">
                    {{ $anggota?->nim ?? '-' }}
                </p>
            </div>

            <div class="rounded-xl bg-[#f2f6fd] p-4">
                <p class="text-xs font-medium text-slate-500">Nomor Peminjaman</p>
                <p class="mt-2 break-words font-bold text-[#10264d]">
                    {{ $peminjaman?->nomor_peminjaman ?? '-' }}
                </p>
            </div>

            <div class="rounded-xl bg-[#f2f6fd] p-4">
                <p class="text-xs font-medium text-slate-500">Judul Buku</p>
                <p class="mt-2 break-words font-bold text-[#10264d]">
                    {{ $buku?->judul ?? '-' }}
                </p>
            </div>

        </div>
    </div>

    {{-- RINCIAN DENDA --}}
    <div class="overflow-hidden rounded-2xl border border-blue-100 bg-white shadow-sm">

        <div class="border-b border-blue-100 bg-gradient-to-r from-[#10264d] to-[#214b7d] px-6 py-4">
            <h2 class="font-bold text-white">
                Rincian Denda
            </h2>
            <p class="mt-1 text-xs text-blue-100">
                Perhitungan denda keterlambatan pengembalian buku
            </p>
        </div>

        <div class="p-6">

            @if ($denda)

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">

                    <div class="rounded-xl border border-blue-100 bg-[#f2f6fd] p-5">
                        <p class="text-xs font-semibold text-slate-500">
                            Jumlah Hari Terlambat
                        </p>
                        <p class="mt-3 text-2xl font-extrabold text-[#10264d]">
                            {{ $denda->jumlah_hari }} hari
                        </p>
                    </div>

                    <div class="rounded-xl border border-blue-100 bg-[#f2f6fd] p-5">
                        <p class="text-xs font-semibold text-slate-500">
                            Tarif per Hari
                        </p>
                        <p class="mt-3 text-2xl font-extrabold text-[#10264d]">
                            Rp {{ number_format($denda->tarif_per_hari, 0, ',', '.') }}
                        </p>
                    </div>

                    <div class="rounded-xl border border-[#e3bd68]/40 bg-gradient-to-br from-[#10264d] to-[#214b7d] p-5">
                        <p class="text-xs font-semibold text-blue-100">
                            Total Denda
                        </p>
                        <p class="mt-3 text-2xl font-extrabold text-[#f5dfa1]">
                            Rp {{ number_format($denda->jumlah_denda, 0, ',', '.') }}
                        </p>
                    </div>

                </div>

            @else

                <p class="rounded-xl bg-[#f2f6fd] p-5 text-sm text-slate-500">
                    Informasi denda tidak ditemukan.
                </p>

            @endif

        </div>
    </div>

    {{-- BUKTI PEMBAYARAN --}}
    <div class="overflow-hidden rounded-2xl border border-blue-100 bg-white shadow-sm">

        <div class="border-b border-blue-100 bg-gradient-to-r from-[#10264d] to-[#214b7d] px-6 py-4">
            <h2 class="font-bold text-white">
                Bukti Pembayaran
            </h2>
            <p class="mt-1 text-xs text-blue-100">
                Dokumen bukti transfer yang dikirimkan anggota
            </p>
        </div>

        <div class="p-6">

            @if ($bukti)

                <div class="space-y-4">

                    @if (in_array($ekstensi, ['jpg', 'jpeg', 'png']))

                        <div class="rounded-xl border border-blue-100 bg-[#f2f6fd] p-3">
                            <img
                                src="{{ asset('storage/' . $bukti) }}"
                                alt="Bukti Transfer Pembayaran"
                                class="mx-auto max-h-[450px] max-w-full rounded-lg object-contain"
                            >
                        </div>

                    @elseif ($ekstensi === 'pdf')

                        <div class="flex items-center gap-4 rounded-xl border border-blue-100 bg-[#f2f6fd] p-5">
                            <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-[#10264d] text-sm font-extrabold text-[#f5dfa1]">
                                PDF
                            </div>
                            <div>
                                <p class="font-bold text-[#10264d]">
                                    Dokumen Bukti Transfer
                                </p>
                                <p class="mt-1 text-xs text-slate-500">
                                    File bukti pembayaran dalam format PDF
                                </p>
                            </div>
                        </div>

                    @else

                        <div class="rounded-xl bg-[#f2f6fd] p-5 text-sm text-slate-600">
                            File bukti pembayaran tersedia.
                        </div>

                    @endif

                    <a href="{{ asset('storage/' . $bukti) }}"
                       target="_blank"
                       rel="noopener"
                       class="inline-flex items-center justify-center gap-2 rounded-xl bg-[#10264d] px-5 py-3 text-sm font-bold text-white shadow-md transition hover:bg-[#19396c]">
                        <span>↗</span>
                        Buka Bukti Pembayaran
                    </a>

                </div>

            @else

                <div class="flex flex-col items-center justify-center rounded-xl border border-dashed border-blue-200 bg-[#f2f6fd] px-5 py-10 text-center">
                    <div class="mb-3 flex h-12 w-12 items-center justify-center rounded-full bg-[#10264d] text-xl text-[#f5dfa1]">
                        ▧
                    </div>
                    <p class="font-bold text-[#10264d]">
                        Tidak Ada Bukti Transfer
                    </p>
                    <p class="mt-1 text-sm text-slate-500">
                        Transaksi ini tidak memiliki dokumen bukti transfer.
                    </p>
                </div>

            @endif

        </div>
    </div>

    {{-- CATATAN PEMBAYARAN --}}
    @if ($pembayaran->catatan)

        <div class="overflow-hidden rounded-2xl border border-blue-100 bg-white shadow-sm">

            <div class="border-b border-blue-100 bg-gradient-to-r from-[#10264d] to-[#214b7d] px-6 py-4">
                <h2 class="font-bold text-white">
                    Catatan Pembayaran
                </h2>
            </div>

            <div class="p-6">
                <div class="rounded-xl border border-blue-100 bg-[#f2f6fd] p-5">
                    <p class="whitespace-pre-line text-sm leading-relaxed text-slate-700">{{ $pembayaran->catatan }}</p>
                </div>
            </div>

        </div>

    @endif

    {{-- TINDAKAN VERIFIKASI --}}
    @if ($pembayaran->metode_pembayaran === 'Transfer Bank' && $status === 'Menunggu Verifikasi')

        <div class="overflow-hidden rounded-2xl border border-[#e3bd68]/40 bg-white shadow-lg">

            <div class="border-b border-[#e3bd68]/30 bg-gradient-to-r from-[#10264d] to-[#214b7d] px-6 py-5">
                <div class="flex items-center gap-3">
                    <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-[#e3bd68] text-lg font-bold text-[#10264d]">
                        !
                    </div>

                    <div>
                        <h2 class="font-extrabold text-white">
                            Tindakan Verifikasi
                        </h2>
                        <p class="mt-1 text-xs text-blue-100">
                            Periksa bukti dan nominal pembayaran sebelum mengambil keputusan.
                        </p>
                    </div>
                </div>
            </div>

            <div class="space-y-6 p-6">

                {{-- SETUJUI PEMBAYARAN --}}
                <div class="rounded-xl border border-emerald-200 bg-emerald-50 p-5">

                    <div class="mb-4">
                        <h3 class="font-bold text-emerald-800">
                            Setujui Pembayaran
                        </h3>
                        <p class="mt-1 text-xs leading-relaxed text-emerald-700">
                            Pilih tindakan ini apabila bukti transfer valid dan nominal pembayaran sudah sesuai.
                        </p>
                    </div>

                    <form
                        action="{{ route('admin.pembayaran.verifikasi', $pembayaran->id) }}"
                        method="POST"
                        onsubmit="return confirm('Apakah kamu yakin ingin menyetujui pembayaran ini?')"
                    >
                        @csrf
                        @method('PATCH')

                        <button
                            type="submit"
                            class="w-full rounded-xl bg-emerald-600 px-6 py-3 text-sm font-bold text-white shadow-sm transition hover:bg-emerald-700 sm:w-auto"
                        >
                            ✓ Setujui Pembayaran
                        </button>
                    </form>

                </div>

                {{-- TOLAK PEMBAYARAN --}}
                <div class="rounded-xl border border-red-200 bg-red-50 p-5">

                    <div class="mb-4">
                        <h3 class="font-bold text-red-800">
                            Tolak Pembayaran
                        </h3>
                        <p class="mt-1 text-xs leading-relaxed text-red-700">
                            Jika bukti atau nominal pembayaran tidak sesuai, tuliskan alasan penolakan dengan jelas.
                        </p>
                    </div>

                    <form
                        action="{{ route('admin.pembayaran.tolak', $pembayaran->id) }}"
                        method="POST"
                        class="space-y-4"
                    >
                        @csrf
                        @method('PATCH')

                        <div>
                            <label class="mb-2 block text-sm font-bold text-slate-700">
                                Alasan Penolakan
                            </label>

                            <textarea
                                name="catatan"
                                rows="3"
                                required
                                maxlength="1000"
                                placeholder="Tuliskan alasan penolakan pembayaran..."
                                class="w-full rounded-xl border border-red-200 bg-white px-4 py-3 text-sm text-slate-700 outline-none transition placeholder:text-slate-400 focus:border-red-500 focus:ring-2 focus:ring-red-100"
                            >{{ old('catatan') }}</textarea>
                        </div>

                        <button
                            type="submit"
                            onclick="return confirm('Apakah kamu yakin ingin menolak pembayaran ini?')"
                            class="w-full rounded-xl bg-red-600 px-6 py-3 text-sm font-bold text-white shadow-sm transition hover:bg-red-700 sm:w-auto"
                        >
                            ✕ Tolak Pembayaran
                        </button>

                    </form>

                </div>

            </div>
        </div>

    @endif

    {{-- INFORMASI STATUS AKHIR --}}
    @if ($status === 'Berhasil')

        <div class="rounded-2xl border border-emerald-200 bg-emerald-50 p-5">
            <div class="flex items-start gap-3">
                <span class="text-xl text-emerald-700">✓</span>
                <div>
                    <p class="font-bold text-emerald-800">
                        Pembayaran Telah Berhasil
                    </p>
                    <p class="mt-1 text-sm leading-relaxed text-emerald-700">
                        Pembayaran ini sudah diverifikasi dan dinyatakan berhasil.
                    </p>
                </div>
            </div>
        </div>

    @elseif ($status === 'Ditolak')

        <div class="rounded-2xl border border-red-200 bg-red-50 p-5">
            <div class="flex items-start gap-3">
                <span class="text-xl text-red-700">!</span>
                <div>
                    <p class="font-bold text-red-800">
                        Pembayaran Ditolak
                    </p>
                    <p class="mt-1 text-sm leading-relaxed text-red-700">
                        Transaksi pembayaran ini telah ditolak. Silakan periksa catatan penolakan untuk mengetahui alasannya.
                    </p>
                </div>
            </div>
        </div>

    @endif

</div>
@endsection
