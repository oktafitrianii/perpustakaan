
@extends('layouts.app')

@section('content')
@php
    $buku = $detailPeminjaman->buku;
    $peminjaman = $detailPeminjaman->peminjaman;
    $sudahDikembalikan = $pengembalian !== null;
    $denda = $pengembalian?->denda;
@endphp

<div class="space-y-6">

    {{-- HEADER --}}
    <div class="relative overflow-hidden rounded-2xl bg-gradient-to-r from-[#091a36] via-[#10264d] to-[#1c477d] p-6 text-white shadow-lg sm:p-8">
        <div class="absolute -right-10 -top-16 h-48 w-48 rounded-full bg-white/5"></div>
        <div class="absolute -bottom-20 right-32 h-48 w-48 rounded-full bg-[#e3bd68]/10"></div>

        <div class="relative z-10">
            <p class="text-xs font-bold uppercase tracking-[2px] text-[#e3bd68]">
                Manajemen Transaksi
            </p>

            <div class="mt-2 flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
                <div>
                    <h1 class="text-2xl font-bold sm:text-3xl">
                        {{ $sudahDikembalikan ? 'Detail Pengembalian Buku' : 'Proses Pengembalian Buku' }}
                    </h1>

                    <p class="mt-2 text-sm text-blue-100">
                        Nomor Peminjaman:
                        <span class="font-bold text-white">
                            {{ $peminjaman->nomor_peminjaman }}
                        </span>
                    </p>
                </div>

                <a href="{{ route('admin.pengembalian.index') }}"
                   class="inline-flex w-fit items-center justify-center gap-2 rounded-xl border border-white/30 bg-white/10 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-white/20">
                    <svg xmlns="http://www.w3.org/2000/svg"
                         class="h-4 w-4"
                         fill="none"
                         viewBox="0 0 24 24"
                         stroke="currentColor">
                        <path stroke-linecap="round"
                              stroke-linejoin="round"
                              stroke-width="2"
                              d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                    </svg>
                    Kembali
                </a>
            </div>
        </div>
    </div>

    {{-- NOTIFIKASI VALIDASI --}}
    @if ($errors->any())
        <div class="rounded-xl border border-red-200 bg-red-50 p-4">
            <p class="font-bold text-red-700">Periksa kembali data yang dimasukkan.</p>
            <ul class="mt-2 list-inside list-disc space-y-1 text-sm text-red-600">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- STATUS PENGEMBALIAN --}}
    <div class="relative overflow-hidden rounded-2xl border p-5 shadow-sm
        {{ $sudahDikembalikan
            ? 'border-emerald-200 bg-gradient-to-r from-emerald-50 to-white'
            : 'border-blue-200 bg-gradient-to-r from-blue-50 to-white' }}">

        <div class="flex items-start gap-4">
            <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl
                {{ $sudahDikembalikan ? 'bg-emerald-100 text-emerald-700' : 'bg-blue-100 text-[#10264d]' }}">
                @if ($sudahDikembalikan)
                    <svg xmlns="http://www.w3.org/2000/svg"
                         class="h-6 w-6"
                         fill="none"
                         viewBox="0 0 24 24"
                         stroke="currentColor">
                        <path stroke-linecap="round"
                              stroke-linejoin="round"
                              stroke-width="2"
                              d="M5 13l4 4L19 7"/>
                    </svg>
                @else
                    <svg xmlns="http://www.w3.org/2000/svg"
                         class="h-6 w-6"
                         fill="none"
                         viewBox="0 0 24 24"
                         stroke="currentColor">
                        <path stroke-linecap="round"
                              stroke-linejoin="round"
                              stroke-width="2"
                              d="M12 8v4m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/>
                    </svg>
                @endif
            </div>

            <div>
                @if ($sudahDikembalikan)
                    <p class="font-bold text-emerald-800">
                        Buku Sudah Dikembalikan
                    </p>
                    <p class="mt-1 text-sm text-emerald-700">
                        Pengembalian telah dicatat dan diproses oleh Admin.
                    </p>
                @else
                    <p class="font-bold text-[#10264d]">
                        Buku Masih Dalam Peminjaman
                    </p>
                    <p class="mt-1 text-sm text-slate-600">
                        Silakan periksa kondisi fisik buku sebelum memproses pengembalian.
                    </p>
                @endif
            </div>
        </div>
    </div>

    {{-- INFORMASI ANGGOTA --}}
    <div class="overflow-hidden rounded-2xl border border-blue-100 bg-white shadow-sm">

        <div class="border-b border-blue-100 bg-[#eaf2ff] px-5 py-4 sm:px-6">
            <div class="flex items-center gap-3">
                <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-[#10264d] text-white">
                    <svg xmlns="http://www.w3.org/2000/svg"
                         class="h-5 w-5"
                         fill="none"
                         viewBox="0 0 24 24"
                         stroke="currentColor">
                        <path stroke-linecap="round"
                              stroke-linejoin="round"
                              stroke-width="1.8"
                              d="M16 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2m16 0v-2a4 4 0 00-3-3.87M14 3.13a4 4 0 010 7.75M14 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                    </svg>
                </div>
                <div>
                    <h2 class="font-bold text-[#10264d]">Informasi Anggota</h2>
                    <p class="text-xs text-slate-600">Identitas peminjam buku</p>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 gap-5 p-5 sm:grid-cols-2 sm:p-6">
            <div>
                <p class="text-xs font-medium text-slate-500">Nama Anggota</p>
                <p class="mt-1 font-bold text-[#10264d]">
                    {{ $peminjaman->anggota->user->name ?? '-' }}
                </p>
            </div>

            <div>
                <p class="text-xs font-medium text-slate-500">NIM</p>
                <p class="mt-1 font-semibold text-slate-700">
                    {{ $peminjaman->anggota->nim ?? '-' }}
                </p>
            </div>

            <div>
                <p class="text-xs font-medium text-slate-500">Email</p>
                <p class="mt-1 break-all font-semibold text-slate-700">
                    {{ $peminjaman->anggota->user->email ?? '-' }}
                </p>
            </div>

            <div>
                <p class="text-xs font-medium text-slate-500">Tanggal Pengajuan</p>
                <p class="mt-1 font-semibold text-slate-700">
                    {{ $peminjaman->tanggal_pengajuan
                        ? \Carbon\Carbon::parse($peminjaman->tanggal_pengajuan)->translatedFormat('d F Y')
                        : '-' }}
                </p>
            </div>
        </div>
    </div>

    {{-- INFORMASI BUKU --}}
    <div class="overflow-hidden rounded-2xl border border-blue-100 bg-white shadow-sm">

        <div class="border-b border-blue-100 bg-[#eaf2ff] px-5 py-4 sm:px-6">
            <div class="flex items-center gap-3">
                <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-[#10264d] text-white">
                    <svg xmlns="http://www.w3.org/2000/svg"
                         class="h-5 w-5"
                         fill="none"
                         viewBox="0 0 24 24"
                         stroke="currentColor">
                        <path stroke-linecap="round"
                              stroke-linejoin="round"
                              stroke-width="1.8"
                              d="M4 19.5A2.5 2.5 0 016.5 17H20M6.5 2H20v20H6.5A2.5 2.5 0 014 19.5v-15A2.5 2.5 0 016.5 2z"/>
                    </svg>
                </div>
                <div>
                    <h2 class="font-bold text-[#10264d]">Informasi Buku</h2>
                    <p class="text-xs text-slate-600">Detail buku yang dipinjam anggota</p>
                </div>
            </div>
        </div>

        <div class="flex flex-col gap-6 p-5 sm:flex-row sm:p-6">

            {{-- SAMPUL BUKU --}}
            <div class="mx-auto h-48 w-36 shrink-0 overflow-hidden rounded-xl border border-blue-100 bg-[#f2f6fd] shadow-sm sm:mx-0">
                @if ($buku->gambar_sampul)
                    <img
                        src="{{ asset('storage/' . $buku->gambar_sampul) }}"
                        alt="{{ $buku->judul }}"
                        class="h-full w-full object-cover"
                        onerror="this.onerror=null;this.src='{{ asset('images/buku/default-book.jpg') }}';"
                    >
                @else
                    <img
                        src="{{ asset('images/buku/default-book.jpg') }}"
                        alt="Sampul buku"
                        class="h-full w-full object-cover"
                    >
                @endif
            </div>

            {{-- DETAIL BUKU --}}
            <div class="grid flex-1 grid-cols-1 gap-5 sm:grid-cols-2">
                <div class="sm:col-span-2">
                    <p class="text-xs font-medium text-slate-500">Judul Buku</p>
                    <p class="mt-1 text-lg font-bold text-[#10264d]">
                        {{ $buku->judul }}
                    </p>
                </div>

                <div>
                    <p class="text-xs font-medium text-slate-500">Kode Buku</p>
                    <p class="mt-1 font-semibold text-slate-700">
                        {{ $buku->kode_buku }}
                    </p>
                </div>

                <div>
                    <p class="text-xs font-medium text-slate-500">Penulis</p>
                    <p class="mt-1 font-semibold text-slate-700">
                        {{ $buku->penulis }}
                    </p>
                </div>

                <div>
                    <p class="text-xs font-medium text-slate-500">Kategori</p>
                    <p class="mt-1 font-semibold text-slate-700">
                        {{ $buku->kategori->nama_kategori ?? '-' }}
                    </p>
                </div>

                <div>
                    <p class="text-xs font-medium text-slate-500">Harga Buku</p>
                    <p class="mt-1 font-bold text-[#10264d]">
                        Rp{{ number_format($buku->harga_buku, 0, ',', '.') }}
                    </p>
                </div>
            </div>
        </div>
    </div>

    {{-- INFORMASI TANGGAL --}}
    <div class="overflow-hidden rounded-2xl border border-blue-100 bg-white shadow-sm">

        <div class="border-b border-blue-100 bg-[#eaf2ff] px-5 py-4 sm:px-6">
            <h2 class="font-bold text-[#10264d]">
                Informasi Peminjaman dan Pengembalian
            </h2>
            <p class="mt-1 text-xs text-slate-600">
                Riwayat tanggal transaksi buku
            </p>
        </div>

        <div class="grid grid-cols-1 gap-4 p-5 sm:grid-cols-2 lg:grid-cols-3 sm:p-6">

            <div class="rounded-xl border border-blue-100 bg-[#f3f7ff] p-4">
                <p class="text-xs font-medium text-slate-500">Tanggal Pengambilan</p>
                <p class="mt-2 font-bold text-[#10264d]">
                    {{ $peminjaman->tanggal_diambil
                        ? \Carbon\Carbon::parse($peminjaman->tanggal_diambil)->translatedFormat('d F Y')
                        : '-' }}
                </p>
            </div>

            <div class="rounded-xl border border-blue-100 bg-[#f3f7ff] p-4">
                <p class="text-xs font-medium text-slate-500">Tanggal Jatuh Tempo</p>
                <p class="mt-2 font-bold text-[#10264d]">
                    {{ $peminjaman->tanggal_jatuh_tempo
                        ? \Carbon\Carbon::parse($peminjaman->tanggal_jatuh_tempo)->translatedFormat('d F Y')
                        : '-' }}
                </p>
            </div>

            <div class="rounded-xl border border-blue-100 bg-[#f3f7ff] p-4">
                <p class="text-xs font-medium text-slate-500">Tanggal Pengembalian</p>
                <p class="mt-2 font-bold text-[#10264d]">
                    {{ $pengembalian?->tanggal_pengembalian
                        ? $pengembalian->tanggal_pengembalian->translatedFormat('d F Y H:i')
                        : 'Belum dikembalikan' }}
                </p>
            </div>

        </div>
    </div>

    @if ($sudahDikembalikan)

        {{-- HASIL PEMERIKSAAN BUKU --}}
        <div class="overflow-hidden rounded-2xl border border-blue-100 bg-white shadow-sm">

            <div class="border-b border-blue-100 bg-[#eaf2ff] px-5 py-4 sm:px-6">
                <h2 class="font-bold text-[#10264d]">Hasil Pemeriksaan Buku</h2>
                <p class="mt-1 text-xs text-slate-600">
                    Informasi kondisi buku setelah dikembalikan
                </p>
            </div>

            <div class="grid grid-cols-1 gap-5 p-5 sm:grid-cols-2 sm:p-6">

                <div>
                    <p class="text-xs font-medium text-slate-500">Kondisi Buku</p>
                    <div class="mt-2">
                        @if ($pengembalian->kondisi_buku === 'Baik')
                            <span class="inline-flex rounded-full bg-emerald-100 px-4 py-2 text-xs font-bold text-emerald-700">
                                Baik
                            </span>
                        @elseif ($pengembalian->kondisi_buku === 'Rusak')
                            <span class="inline-flex rounded-full bg-amber-100 px-4 py-2 text-xs font-bold text-amber-800">
                                Rusak
                            </span>
                        @else
                            <span class="inline-flex rounded-full bg-red-100 px-4 py-2 text-xs font-bold text-red-700">
                                Hilang
                            </span>
                        @endif
                    </div>
                </div>

                <div>
                    <p class="text-xs font-medium text-slate-500">Diproses Oleh</p>
                    <p class="mt-2 font-semibold text-[#10264d]">
                        {{ $pengembalian->adminPemroses->name ?? '-' }}
                    </p>
                </div>

                <div class="sm:col-span-2">
                    <p class="text-xs font-medium text-slate-500">Catatan Kondisi Buku</p>
                    <div class="mt-2 rounded-xl bg-[#f3f7ff] p-4 text-sm leading-relaxed text-slate-700">
                        {{ $pengembalian->catatan ?: 'Tidak ada catatan.' }}
                    </div>
                </div>

            </div>
        </div>

        {{-- INFORMASI DENDA --}}
        <div class="overflow-hidden rounded-2xl border border-blue-100 bg-white shadow-sm">

            <
{{-- INFORMASI KETERLAMBATAN DAN DENDA --}}
<div class="return-card" style="padding:0; overflow:hidden;">

    <div style="background:#eaf2ff; padding:16px 20px; border-bottom:1px solid #dce6f5;">
        <div style="font-weight:800; color:#10264d; font-size:14px;">
            Informasi Keterlambatan dan Denda
        </div>
        <div style="font-size:12px; color:#64748b; margin-top:4px;">
            Rincian perhitungan denda pengembalian
        </div>
    </div>

    <div style="padding:24px 20px;">

        {{-- TIGA KOTAK TETAP MENYAMPING --}}
        <div style="
            display:grid;
            grid-template-columns:repeat(3, minmax(0, 1fr));
            gap:16px;
        ">

            {{-- KOTAK TERLAMBAT --}}
            <div style="
                background:linear-gradient(135deg,#091a36,#183d73);
                border:1px solid #294b7e;
                border-radius:13px;
                padding:16px;
                min-width:0;
            ">
                <div style="font-size:12px;color:#d7e4f8;">
                    Terlambat
                </div>
                <div style="font-size:24px;font-weight:900;color:#f5dfa1;margin-top:7px;">
                    {{ $hariTerlambat }} hari
                </div>
            </div>

            {{-- KOTAK TARIF PER HARI --}}
            <div style="
                background:linear-gradient(135deg,#091a36,#183d73);
                border:1px solid #294b7e;
                border-radius:13px;
                padding:16px;
                min-width:0;
            ">
                <div style="font-size:12px;color:#d7e4f8;">
                    Tarif per Hari
                </div>
                <div style="font-size:24px;font-weight:900;color:#f5dfa1;margin-top:7px;">
                    Rp5.000
                </div>
            </div>

            {{-- KOTAK JUMLAH DENDA --}}
            <div style="
                background:linear-gradient(135deg,#091a36,#183d73);
                border:1px solid #294b7e;
                border-radius:13px;
                padding:16px;
                min-width:0;
            ">
                <div style="font-size:12px;color:#d7e4f8;">
                    Jumlah Denda
                </div>
                <div style="font-size:24px;font-weight:900;color:#f5dfa1;margin-top:7px;">
                    Rp{{ number_format(
                        (float) ($pengembalian?->denda?->jumlah_denda ?? ($hariTerlambat * 5000)),
                        0,
                        ',',
                        '.'
                    ) }}
                </div>
            </div>

        </div>

        {{-- KOTAK KETERANGAN DI BAWAH --}}
        <div style="
            background:#10264d;
            border:1px solid #294b7e;
            border-radius:13px;
            padding:16px;
            margin-top:22px;
            color:#ffffff;
            font-size:13px;
        ">
            @if($hariTerlambat > 0)
                <strong style="color:#f5dfa1;">Perhatian!</strong>
                Buku terlambat dikembalikan selama
                <strong style="color:#f5dfa1;">{{ $hariTerlambat }} hari</strong>.
                Denda yang dikenakan sebesar
                <strong style="color:#f5dfa1;">
                    Rp{{ number_format(
                        (float) ($pengembalian?->denda?->jumlah_denda ?? ($hariTerlambat * 5000)),
                        0,
                        ',',
                        '.'
                    ) }}
                </strong>.
            @else
                <strong style="color:#f5dfa1;">
                    Tidak ada denda keterlambatan.
                </strong>
                Buku tidak mengalami keterlambatan pengembalian.
            @endif
        </div>

    </div>
</div>

<style>
    @media (max-width: 600px) {
        .return-card > div > div[style*="grid-template-columns"] {
            grid-template-columns: 1fr !important;
        }
    }
</style>

        {{-- INFORMASI PENGGANTIAN BUKU --}}
        @if ($pengembalian->penggantianBuku)
            <div class="overflow-hidden rounded-2xl border border-amber-200 bg-white shadow-sm">

                <div class="border-b border-amber-200 bg-amber-50 px-5 py-4 sm:px-6">
                    <h2 class="font-bold text-amber-900">
                        Informasi Penggantian Buku
                    </h2>
                    <p class="mt-1 text-xs text-amber-800">
                        Informasi penyelesaian buku rusak atau hilang
                    </p>
                </div>

                <div class="grid grid-cols-1 gap-5 p-5 sm:grid-cols-2 sm:p-6">
                    <div>
                        <p class="text-xs font-medium text-slate-500">Metode Penggantian</p>
                        <p class="mt-1 font-bold text-[#10264d]">
                            {{ $pengembalian->penggantianBuku->metode_penggantian }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs font-medium text-slate-500">Status Penggantian</p>
                        <p class="mt-1 font-bold text-[#10264d]">
                            {{ $pengembalian->penggantianBuku->status }}
                        </p>
                    </div>
                </div>

            </div>
        @endif

    @else

        {{-- FORM PROSES PENGEMBALIAN --}}
        <div class="overflow-hidden rounded-2xl border border-blue-100 bg-white shadow-sm">

            <div class="border-b border-blue-100 bg-[#eaf2ff] px-5 py-4 sm:px-6">
                <h2 class="font-bold text-[#10264d]">
                    Formulir Pemeriksaan dan Pengembalian Buku
                </h2>
                <p class="mt-1 text-xs text-slate-600">
                    Lengkapi kondisi fisik buku sebelum menyimpan pengembalian.
                </p>
            </div>

            <form
                action="{{ route('admin.pengembalian.store', $detailPeminjaman->id) }}"
                method="POST"
                class="space-y-5 p-5 sm:p-6"
                onsubmit="return confirm('Apakah kamu yakin ingin memproses pengembalian buku ini?')"
            >
                @csrf

                <div>
                    <label for="kondisi_buku" class="mb-2 block text-sm font-bold text-[#10264d]">
                        Kondisi Buku <span class="text-red-500">*</span>
                    </label>

                    <select
                        name="kondisi_buku"
                        id="kondisi_buku"
                        required
                        class="w-full rounded-xl border border-blue-200 bg-white px-4 py-3 text-sm text-slate-700 outline-none transition focus:border-[#2864ad] focus:ring-2 focus:ring-blue-100"
                    >
                        <option value="">-- Pilih Kondisi Buku --</option>
                        <option value="Baik" @selected(old('kondisi_buku') === 'Baik')>
                            Baik
                        </option>
                        <option value="Rusak" @selected(old('kondisi_buku') === 'Rusak')>
                            Rusak
                        </option>
                        <option value="Hilang" @selected(old('kondisi_buku') === 'Hilang')>
                            Hilang
                        </option>
                    </select>

                    @error('kondisi_buku')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="catatan" class="mb-2 block text-sm font-bold text-[#10264d]">
                        Catatan Kondisi Buku
                        <span class="font-normal text-slate-400">(Opsional)</span>
                    </label>

                    <textarea
                        name="catatan"
                        id="catatan"
                        rows="4"
                        maxlength="1000"
                        placeholder="Tuliskan catatan jika terdapat kerusakan atau kondisi khusus..."
                        class="w-full rounded-xl border border-blue-200 bg-white px-4 py-3 text-sm text-slate-700 outline-none transition placeholder:text-slate-400 focus:border-[#2864ad] focus:ring-2 focus:ring-blue-100"
                    >{{ old('catatan') }}</textarea>

                    @error('catatan')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- INFORMASI --}}
                <div class="rounded-xl border border-blue-200 bg-[#eaf2ff] p-4">
                    <div class="flex items-start gap-3">
                        <span class="text-lg">ℹ️</span>
                        <div>
                            <p class="font-bold text-[#10264d]">Informasi Pengembalian</p>
                            <p class="mt-1 text-sm leading-relaxed text-slate-700">
                                Buku berkondisi Baik akan menambah stok secara otomatis.
                                Buku Rusak atau Hilang tidak menambah stok sampai proses
                                penggantian atau pembayaran diselesaikan.
                            </p>
                        </div>
                    </div>
                </div>

                {{-- TOMBOL --}}
                <div class="flex flex-col-reverse gap-3 border-t border-blue-100 pt-5 sm:flex-row sm:justify-end">
                    <a
                        href="{{ route('admin.pengembalian.index') }}"
                        class="inline-flex items-center justify-center rounded-xl border border-blue-200 bg-white px-5 py-3 text-sm font-bold text-[#10264d] transition hover:bg-blue-50"
                    >
                        Batal
                    </a>

                    <button
                        type="submit"
                        class="inline-flex items-center justify-center gap-2 rounded-xl bg-gradient-to-r from-[#10264d] to-[#1c477d] px-6 py-3 text-sm font-bold text-white shadow-md transition hover:brightness-110"
                    >
                        <svg xmlns="http://www.w3.org/2000/svg"
                             class="h-4 w-4"
                             fill="none"
                             viewBox="0 0 24 24"
                             stroke="currentColor">
                            <path stroke-linecap="round"
                                  stroke-linejoin="round"
                                  stroke-width="2"
                                  d="M5 13l4 4L19 7"/>
                        </svg>
                        Proses Pengembalian
                    </button>
                </div>

            </form>
        </div>

    @endif

</div>
@endsection
