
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
    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
        <div>
            <p class="text-sm font-semibold uppercase tracking-[2px] text-blue-700">
                Manajemen Transaksi
            </p>
            <h1 class="mt-1 text-2xl font-bold text-slate-800">
                {{ $sudahDikembalikan ? 'Detail Pengembalian Buku' : 'Proses Pengembalian Buku' }}
            </h1>
            <p class="mt-2 text-sm text-slate-500">
                Nomor Peminjaman: {{ $peminjaman->nomor_peminjaman }}
            </p>
        </div>

        <a href="{{ route('admin.pengembalian.index') }}"
           class="inline-flex items-center justify-center rounded-xl border border-slate-300 px-5 py-2.5 text-sm font-semibold text-slate-600 transition hover:bg-slate-50">
            ← Kembali
        </a>
    </div>

    {{-- STATUS --}}
    <div class="rounded-2xl border p-5 {{ $sudahDikembalikan ? 'border-emerald-200 bg-emerald-50' : 'border-blue-200 bg-blue-50' }}">
        @if ($sudahDikembalikan)
            <p class="font-bold text-emerald-800">
                ✓ Buku sudah dikembalikan
            </p>
            <p class="mt-1 text-sm text-emerald-700">
                Pengembalian telah dicatat oleh Admin.
            </p>
        @else
            <p class="font-bold text-blue-800">
                Buku masih dalam peminjaman
            </p>
            <p class="mt-1 text-sm text-blue-700">
                Silakan periksa kondisi fisik buku sebelum memproses pengembalian.
            </p>
        @endif
    </div>

    {{-- INFORMASI ANGGOTA --}}
    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
        <h2 class="text-lg font-bold text-slate-800">
            Informasi Anggota
        </h2>

        <div class="mt-5 grid grid-cols-1 gap-5 sm:grid-cols-2">
            <div>
                <p class="text-xs text-slate-500">Nama Anggota</p>
                <p class="mt-1 font-semibold text-slate-800">
                    {{ $peminjaman->anggota->user->name ?? '-' }}
                </p>
            </div>

            <div>
                <p class="text-xs text-slate-500">NIM</p>
                <p class="mt-1 font-semibold text-slate-800">
                    {{ $peminjaman->anggota->nim ?? '-' }}
                </p>
            </div>

            <div>
                <p class="text-xs text-slate-500">Email</p>
                <p class="mt-1 font-semibold text-slate-800">
                    {{ $peminjaman->anggota->user->email ?? '-' }}
                </p>
            </div>

            <div>
                <p class="text-xs text-slate-500">Tanggal Pengajuan</p>
                <p class="mt-1 font-semibold text-slate-800">
                    {{ $peminjaman->tanggal_pengajuan
                        ? \Carbon\Carbon::parse($peminjaman->tanggal_pengajuan)->translatedFormat('d F Y')
                        : '-' }}
                </p>
            </div>
        </div>
    </div>

    {{-- INFORMASI BUKU --}}
    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
        <h2 class="text-lg font-bold text-slate-800">
            Informasi Buku
        </h2>

        <div class="mt-5 flex flex-col gap-5 sm:flex-row">
            <div class="h-44 w-32 flex-shrink-0 overflow-hidden rounded-xl bg-slate-100">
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

            <div class="grid flex-1 grid-cols-1 gap-4 sm:grid-cols-2">
                <div>
                    <p class="text-xs text-slate-500">Judul Buku</p>
                    <p class="mt-1 font-bold text-slate-800">{{ $buku->judul }}</p>
                </div>

                <div>
                    <p class="text-xs text-slate-500">Kode Buku</p>
                    <p class="mt-1 font-semibold text-slate-800">{{ $buku->kode_buku }}</p>
                </div>

                <div>
                    <p class="text-xs text-slate-500">Penulis</p>
                    <p class="mt-1 font-semibold text-slate-800">{{ $buku->penulis }}</p>
                </div>

                <div>
                    <p class="text-xs text-slate-500">Kategori</p>
                    <p class="mt-1 font-semibold text-slate-800">
                        {{ $buku->kategori->nama_kategori ?? '-' }}
                    </p>
                </div>

                <div>
                    <p class="text-xs text-slate-500">Harga Buku</p>
                    <p class="mt-1 font-semibold text-slate-800">
                        Rp{{ number_format($buku->harga_buku, 0, ',', '.') }}
                    </p>
                </div>
            </div>
        </div>
    </div>

    {{-- INFORMASI TANGGAL --}}
    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
        <h2 class="text-lg font-bold text-slate-800">
            Informasi Peminjaman dan Pengembalian
        </h2>

        <div class="mt-5 grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3">
            <div class="rounded-xl bg-slate-50 p-4">
                <p class="text-xs text-slate-500">Tanggal Pengambilan</p>
                <p class="mt-2 font-bold text-slate-800">
                    {{ $peminjaman->tanggal_diambil
                        ? \Carbon\Carbon::parse($peminjaman->tanggal_diambil)->translatedFormat('d F Y')
                        : '-' }}
                </p>
            </div>

            <div class="rounded-xl bg-slate-50 p-4">
                <p class="text-xs text-slate-500">Tanggal Jatuh Tempo</p>
                <p class="mt-2 font-bold text-slate-800">
                    {{ $peminjaman->tanggal_jatuh_tempo
                        ? \Carbon\Carbon::parse($peminjaman->tanggal_jatuh_tempo)->translatedFormat('d F Y')
                        : '-' }}
                </p>
            </div>

            <div class="rounded-xl bg-slate-50 p-4">
                <p class="text-xs text-slate-500">Tanggal Pengembalian</p>
                <p class="mt-2 font-bold text-slate-800">
                    {{ $pengembalian?->tanggal_pengembalian
                        ? $pengembalian->tanggal_pengembalian->translatedFormat('d F Y H:i')
                        : 'Belum dikembalikan' }}
                </p>
            </div>
        </div>
    </div>

    @if ($sudahDikembalikan)

        {{-- DETAIL KONDISI BUKU --}}
        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <h2 class="text-lg font-bold text-slate-800">
                Hasil Pemeriksaan Buku
            </h2>

            <div class="mt-5 grid grid-cols-1 gap-5 sm:grid-cols-2">
                <div>
                    <p class="text-xs text-slate-500">Kondisi Buku</p>
                    <p class="mt-2">
                        @if ($pengembalian->kondisi_buku === 'Baik')
                            <span class="rounded-full bg-emerald-100 px-4 py-2 text-sm font-bold text-emerald-700">Baik</span>
                        @elseif ($pengembalian->kondisi_buku === 'Rusak')
                            <span class="rounded-full bg-amber-100 px-4 py-2 text-sm font-bold text-amber-700">Rusak</span>
                        @else
                            <span class="rounded-full bg-red-100 px-4 py-2 text-sm font-bold text-red-700">Hilang</span>
                        @endif
                    </p>
                </div>

                <div>
                    <p class="text-xs text-slate-500">Diproses Oleh</p>
                    <p class="mt-2 font-semibold text-slate-800">
                        {{ $pengembalian->adminPemroses->name ?? '-' }}
                    </p>
                </div>

                <div class="sm:col-span-2">
                    <p class="text-xs text-slate-500">Catatan Kondisi Buku</p>
                    <p class="mt-2 text-sm text-slate-700">
                        {{ $pengembalian->catatan ?: 'Tidak ada catatan.' }}
                    </p>
                </div>
            </div>
        </div>

        {{-- INFORMASI DENDA --}}
        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <h2 class="text-lg font-bold text-slate-800">
                Informasi Keterlambatan dan Denda
            </h2>

            <div class="mt-5 grid grid-cols-1 gap-5 sm:grid-cols-3">
                <div class="rounded-xl bg-slate-50 p-4">
                    <p class="text-xs text-slate-500">Terlambat</p>
                    <p class="mt-2 text-xl font-bold {{ $hariTerlambat > 0 ? 'text-red-600' : 'text-emerald-600' }}">
                        {{ $hariTerlambat }} hari
                    </p>
                </div>

                <div class="rounded-xl bg-slate-50 p-4">
                    <p class="text-xs text-slate-500">Tarif per Hari</p>
                    <p class="mt-2 text-xl font-bold text-slate-800">
                        Rp5.000
                    </p>
                </div>

                <div class="rounded-xl bg-slate-50 p-4">
                    <p class="text-xs text-slate-500">Jumlah Denda</p>
                    <p class="mt-2 text-xl font-bold text-red-600">
                        Rp{{ number_format($denda?->jumlah_denda ?? 0, 0, ',', '.') }}
                    </p>
                </div>
            </div>

            @if ($denda)
                <div class="mt-4">
                    <p class="text-xs text-slate-500">Status Pembayaran</p>
                    <p class="mt-2 font-bold text-slate-800">
                        {{ $denda->status_pembayaran }}
                    </p>
                </div>
            @else
                <p class="mt-4 text-sm text-emerald-700">
                    Tidak ada denda keterlambatan.
                </p>
            @endif
        </div>

        {{-- INFORMASI PENGGANTIAN --}}
        @if ($pengembalian->penggantianBuku)
            <div class="rounded-2xl border border-amber-200 bg-amber-50 p-6">
                <h2 class="font-bold text-amber-900">
                    Informasi Penggantian Buku
                </h2>
                <p class="mt-2 text-sm text-amber-800">
                    Metode: {{ $pengembalian->penggantianBuku->metode_penggantian }}
                </p>
                <p class="mt-1 text-sm text-amber-800">
                    Status: {{ $pengembalian->penggantianBuku->status }}
                </p>
            </div>
        @endif

    @else

        {{-- FORM PROSES PENGEMBALIAN --}}
        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <h2 class="text-lg font-bold text-slate-800">
                Formulir Kondisi Buku
            </h2>

            <p class="mt-1 text-sm text-slate-500">
                Periksa kondisi fisik buku sebelum mencatat pengembalian.
            </p>

            <form
                action="{{ route('admin.pengembalian.store', $detailPeminjaman->id) }}"
                method="POST"
                class="mt-5 space-y-5"
                onsubmit="return confirm('Apakah kamu yakin ingin memproses pengembalian buku ini?')"
            >
                @csrf

                <div>
                    <label for="kondisi_buku" class="mb-2 block text-sm font-semibold text-slate-700">
                        Kondisi Buku
                    </label>

                    <select
                        name="kondisi_buku"
                        id="kondisi_buku"
                        required
                        class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm focus:border-blue-500 focus:outline-none"
                    >
                        <option value="">-- Pilih Kondisi Buku --</option>
                        <option value="Baik" @selected(old('kondisi_buku') === 'Baik')>Baik</option>
                        <option value="Rusak" @selected(old('kondisi_buku') === 'Rusak')>Rusak</option>
                        <option value="Hilang" @selected(old('kondisi_buku') === 'Hilang')>Hilang</option>
                    </select>

                    @error('kondisi_buku')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="catatan" class="mb-2 block text-sm font-semibold text-slate-700">
                        Catatan Kondisi Buku (Opsional)
                    </label>

                    <textarea
                        name="catatan"
                        id="catatan"
                        rows="3"
                        maxlength="1000"
                        placeholder="Tuliskan catatan jika terdapat kerusakan atau kondisi khusus..."
                        class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm focus:border-blue-500 focus:outline-none"
                    >{{ old('catatan') }}</textarea>

                    @error('catatan')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="rounded-xl bg-blue-50 p-4 text-sm text-blue-800">
                    <strong>Informasi:</strong>
                    Buku berkondisi Baik akan menambah stok secara otomatis.
                    Buku Rusak atau Hilang tidak menambah stok sampai proses
                    penggantian atau pembayaran diselesaikan.
                </div>

                <button
                    type="submit"
                    class="rounded-xl px-6 py-3 text-sm font-bold text-white transition hover:opacity-90"
                    style="background-color: #19396c;"
                >
                    Proses Pengembalian
                </button>
            </form>
        </div>

    @endif

</div>
@endsection