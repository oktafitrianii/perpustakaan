
@extends('layouts.app')

@section('content')
@php
    $totalPenggantian = $daftarPenggantian->total();
    $totalMenunggu = $daftarPenggantian->getCollection()->where('status', 'Menunggu')->count();
    $totalSelesai = $daftarPenggantian->getCollection()->where('status', 'Selesai')->count();
@endphp

<style>
    .replacement-page { color: #10264d; }
    .replacement-hero {
        background: linear-gradient(115deg, rgba(7,23,49,.97), rgba(25,57,108,.90)),
        url('https://s3.ap-southeast-1.amazonaws.com/maukuliah/gallery/021041/Gedung%202%20UNPRA-thumbnail.jpg') center/cover;
        border: 1px solid rgba(227,189,104,.3);
    }
    .replacement-stat {
        background: linear-gradient(135deg,#10264d,#19396c);
        border: 1px solid rgba(227,189,104,.35);
        box-shadow: 0 10px 24px rgba(16,38,77,.12);
    }
    .replacement-panel {
        background: linear-gradient(145deg,#10264d,#19396c);
        border: 1px solid rgba(227,189,104,.3);
        box-shadow: 0 12px 28px rgba(16,38,77,.12);
    }
    .replacement-table th {
        background: #10264d;
        color: #f5dfa1;
        font-size: 11px;
        letter-spacing: .06em;
        text-transform: uppercase;
        white-space: nowrap;
    }
    .replacement-table td {
        border-bottom: 1px solid #e2e8f0;
        vertical-align: middle;
    }
    .replacement-button {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 10px;
        background: linear-gradient(135deg,#f5dfa1,#dfbb70);
        color: #10264d;
        padding: 9px 13px;
        font-size: 12px;
        font-weight: 800;
        transition: .2s;
        white-space: nowrap;
    }
    .replacement-button:hover { filter: brightness(1.04); transform: translateY(-1px); }
    .replacement-secondary {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border: 1px solid rgba(245,223,161,.45);
        color: #f5dfa1;
        border-radius: 11px;
        padding: 10px 16px;
        font-size: 12px;
        font-weight: 700;
    }
    .replacement-secondary:hover { background: rgba(255,255,255,.08); }
    @media(max-width:640px) {
        .replacement-hero { padding: 22px !important; }
        .replacement-table th, .replacement-table td { padding: 12px; }
    }
</style>

<div class="replacement-page space-y-6">

    {{-- HEADER --}}
    <section class="replacement-hero relative overflow-hidden rounded-3xl p-7 text-white shadow-xl sm:p-9">
        <div class="absolute -right-10 -top-16 h-52 w-52 rounded-full border-[25px] border-white/5"></div>
        <div class="relative z-10">
            <p class="text-xs font-bold uppercase tracking-[3px] text-[#f5dfa1]">
                Layanan Anggota
            </p>

            <h1 class="mt-3 text-2xl font-extrabold sm:text-3xl">
                Penggantian Buku
            </h1>

            <p class="mt-2 max-w-2xl text-sm leading-relaxed text-blue-100">
                Pantau pengajuan penggantian buku yang rusak atau hilang,
                termasuk proses penggantian dan pembayaran.
            </p>

            <div class="mt-6 flex flex-wrap gap-3">
                <a href="{{ route('anggota.riwayat.index') }}"
                    class="replacement-secondary">
                    ← Riwayat Peminjaman
                </a>

                <a href="{{ route('anggota.katalog.index') }}"
                    class="replacement-secondary">
                    Katalog Buku
                </a>
            </div>
        </div>
    </section>

    {{-- NOTIFIKASI --}}
    @if(session('success'))
        <div class="rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm font-medium text-green-800">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm font-medium text-red-800">
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
            <ul class="list-inside list-disc">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- RINGKASAN --}}
    <section class="grid grid-cols-1 gap-4 sm:grid-cols-3">
        <div class="replacement-stat rounded-2xl p-5 text-white">
            <p class="text-xs font-semibold text-blue-100">Total Penggantian</p>
            <p class="mt-3 text-3xl font-extrabold">{{ $totalPenggantian }}</p>
            <p class="mt-1 text-xs text-blue-200">Seluruh pengajuan</p>
        </div>

        <div class="replacement-stat rounded-2xl p-5 text-white">
            <p class="text-xs font-semibold text-blue-100">Menunggu Proses</p>
            <p class="mt-3 text-3xl font-extrabold">{{ $totalMenunggu }}</p>
            <p class="mt-1 text-xs text-blue-200">Menunggu tindak lanjut Admin</p>
        </div>

        <div class="replacement-stat rounded-2xl p-5 text-white">
            <p class="text-xs font-semibold text-blue-100">Selesai</p>
            <p class="mt-3 text-3xl font-extrabold">{{ $totalSelesai }}</p>
            <p class="mt-1 text-xs text-blue-200">Penggantian telah diselesaikan</p>
        </div>
    </section>

    {{-- DAFTAR PENGGANTIAN --}}
    <section class="replacement-panel overflow-hidden rounded-3xl">
        <div class="flex flex-col gap-3 border-b border-white/10 p-5 sm:flex-row sm:items-center sm:justify-between sm:p-6">
            <div>
                <p class="text-[10px] font-bold uppercase tracking-[2px] text-[#e3bd68]">
                    Data Transaksi
                </p>
                <h2 class="mt-1 text-lg font-extrabold text-white">
                    Daftar Penggantian Buku
                </h2>
                <p class="mt-1 text-xs text-blue-200">
                    Informasi penggantian buku milik akun kamu.
                </p>
            </div>

            <span class="w-fit rounded-full border border-[#e3bd68]/40 bg-[#e3bd68]/10 px-4 py-2 text-xs font-bold text-[#f5dfa1]">
                {{ $totalPenggantian }} Data
            </span>
        </div>

        @if($daftarPenggantian->isEmpty())
            <div class="px-5 py-16 text-center">
                <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl border border-[#e3bd68]/30 bg-white/10 text-3xl text-[#f5dfa1]">
                    ▣
                </div>

                <h3 class="mt-5 text-lg font-bold text-white">
                    Belum Ada Penggantian Buku
                </h3>

                <p class="mx-auto mt-2 max-w-md text-sm leading-relaxed text-blue-200">
                    Belum ada pengajuan penggantian buku yang tercatat.
                    Jika buku dinyatakan rusak atau hilang saat pengembalian,
                    pilihan penggantian dapat diajukan melalui Riwayat Peminjaman.
                </p>

                <a href="{{ route('anggota.riwayat.index') }}"
                    class="replacement-button mt-6">
                    Buka Riwayat Peminjaman
                </a>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="replacement-table w-full min-w-[950px] text-left">
                    <thead>
                        <tr>
                            <th class="px-5 py-4">Buku</th>
                            <th class="px-4 py-4">Kondisi</th>
                            <th class="px-4 py-4">Metode</th>
                            <th class="px-4 py-4">Nominal</th>
                            <th class="px-4 py-4">Status Penggantian</th>
                            <th class="px-4 py-4">Status Pembayaran</th>
                            <th class="px-5 py-4 text-center">Aksi</th>
                        </tr>
                    </thead>

                    <tbody class="bg-white text-sm">
                        @foreach($daftarPenggantian as $item)
                            @php
                                $pengembalian = $item->pengembalian;
                                $detail = $pengembalian?->detailPeminjaman;
                                $buku = $detail?->buku;
                                $peminjaman = $detail?->peminjaman;

                                $pembayaranTerakhir = $item->pembayaranPenggantian
                                    ->sortByDesc('id')
                                    ->first();

                                $statusPembayaran = $pembayaranTerakhir?->status;

                                $bolehBayar = $item->metode_penggantian === 'Pembayaran'
                                    && $item->status !== 'Selesai'
                                    && !in_array($statusPembayaran, [
                                        'Menunggu Verifikasi',
                                        'Berhasil',
                                    ]);
                            @endphp

                            <tr class="transition hover:bg-blue-50/70">
                                {{-- BUKU --}}
                                <td class="px-5 py-4">
                                    <div class="font-bold text-[#10264d]">
                                        {{ $buku?->judul ?? 'Buku tidak ditemukan' }}
                                    </div>
                                    <p class="mt-1 text-xs text-slate-500">
                                        Kode: {{ $buku?->kode_buku ?? '-' }}
                                    </p>
                                    <p class="mt-1 text-[11px] text-slate-400">
                                        Peminjaman: {{ $peminjaman?->kode_peminjaman ?? $peminjaman?->id ?? '-' }}
                                    </p>
                                </td>

                                {{-- KONDISI --}}
                                <td class="px-4 py-4">
                                    @if($pengembalian?->kondisi_buku === 'Rusak')
                                        <span class="rounded-full bg-orange-100 px-3 py-1.5 text-xs font-bold text-orange-700">
                                            Rusak
                                        </span>
                                    @elseif($pengembalian?->kondisi_buku === 'Hilang')
                                        <span class="rounded-full bg-red-100 px-3 py-1.5 text-xs font-bold text-red-700">
                                            Hilang
                                        </span>
                                    @else
                                        <span class="text-xs text-slate-500">
                                            {{ $pengembalian?->kondisi_buku ?? '-' }}
                                        </span>
                                    @endif
                                </td>

                                {{-- METODE --}}
                                <td class="px-4 py-4">
                                    <span class="font-semibold text-slate-700">
                                        {{ $item->metode_penggantian }}
                                    </span>
                                </td>

                                {{-- NOMINAL --}}
                                <td class="px-4 py-4">
                                    <span class="font-extrabold text-[#19396c]">
                                        Rp{{ number_format((float) $item->harga_penggantian, 0, ',', '.') }}
                                    </span>
                                </td>

                                {{-- STATUS PENGGANTIAN --}}
                                <td class="px-4 py-4">
                                    @if($item->status === 'Selesai')
                                        <span class="rounded-full bg-green-100 px-3 py-1.5 text-xs font-bold text-green-700">
                                            Selesai
                                        </span>
                                    @elseif($item->status === 'Menunggu')
                                        <span class="rounded-full bg-amber-100 px-3 py-1.5 text-xs font-bold text-amber-700">
                                            Menunggu
                                        </span>
                                    @else
                                        <span class="rounded-full bg-slate-100 px-3 py-1.5 text-xs font-bold text-slate-600">
                                            {{ $item->status }}
                                        </span>
                                    @endif

                                    @if($item->tanggal_penyelesaian)
                                        <p class="mt-2 text-[11px] text-slate-400">
                                            {{ $item->tanggal_penyelesaian->format('d/m/Y') }}
                                        </p>
                                    @endif
                                </td>

                                {{-- STATUS PEMBAYARAN --}}
                                <td class="px-4 py-4">
                                    @if($item->metode_penggantian !== 'Pembayaran')
                                        <span class="text-xs text-slate-500">Tidak berlaku</span>
                                    @elseif($statusPembayaran === 'Berhasil')
                                        <span class="rounded-full bg-green-100 px-3 py-1.5 text-xs font-bold text-green-700">
                                            Berhasil
                                        </span>
                                    @elseif($statusPembayaran === 'Menunggu Verifikasi')
                                        <span class="rounded-full bg-amber-100 px-3 py-1.5 text-xs font-bold text-amber-700">
                                            Menunggu Verifikasi
                                        </span>
                                    @elseif($statusPembayaran === 'Ditolak')
                                        <span class="rounded-full bg-red-100 px-3 py-1.5 text-xs font-bold text-red-700">
                                            Ditolak
                                        </span>
                                    @else
                                        <span class="rounded-full bg-slate-100 px-3 py-1.5 text-xs font-bold text-slate-600">
                                            Belum Dibayar
                                        </span>
                                    @endif

                                    @if($statusPembayaran === 'Ditolak' && $pembayaranTerakhir?->catatan)
                                        <p class="mt-2 max-w-[180px] text-[11px] text-red-600">
                                            {{ $pembayaranTerakhir->catatan }}
                                        </p>
                                    @endif
                                </td>

                                {{-- AKSI --}}
                                <td class="px-5 py-4 text-center">
                                    @if($bolehBayar)
                                        <a href="{{ route('anggota.penggantian.bayar', $item->id) }}"
                                            class="replacement-button">
                                            Bayar Sekarang
                                        </a>
                                    @elseif($statusPembayaran === 'Menunggu Verifikasi')
                                        <span class="text-xs font-semibold text-amber-700">
                                            Menunggu Verifikasi
                                        </span>
                                    @elseif($statusPembayaran === 'Berhasil')
                                        <span class="text-xs font-semibold text-green-700">
                                            Pembayaran Terkirim
                                        </span>
                                    @elseif($item->metode_penggantian === 'Buku Pengganti')
                                        <span class="text-xs text-slate-500">
                                            Menunggu Admin
                                        </span>
                                    @else
                                        <span class="text-xs text-slate-400">-</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- PAGINATION --}}
            @if($daftarPenggantian->hasPages())
                <div class="border-t border-white/10 px-5 py-4">
                    {{ $daftarPenggantian->links() }}
                </div>
            @endif
        @endif
    </section>

    {{-- INFORMASI --}}
    <section class="rounded-2xl border border-[#e3bd68]/40 bg-[#10264d] p-5 text-white shadow-lg">
        <div class="flex items-start gap-3">
            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-[#e3bd68] font-extrabold text-[#10264d]">
                i
            </span>
            <div>
                <h3 class="font-bold text-[#f5dfa1]">Informasi Penggantian Buku</h3>
                <p class="mt-1 text-sm leading-relaxed text-blue-100">
                    Untuk metode pembayaran, pembayaran dilakukan secara penuh.
                    Bukti transfer akan diperiksa oleh Admin. Jika pembayaran ditolak,
                    kamu dapat mengirim ulang bukti pembayaran melalui tombol Bayar Sekarang.
                    Untuk metode buku pengganti, silakan menunggu tindak lanjut Admin.
                </p>
            </div>
        </div>
    </section>

</div>
@endsection