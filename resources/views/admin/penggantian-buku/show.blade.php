
@extends('layouts.app')

@section('content')
<div class="space-y-7">

    @php
        $pengembalian = $penggantian->pengembalian;
        $detail = $pengembalian?->detailPeminjaman;
        $peminjaman = $detail?->peminjaman;
        $anggota = $peminjaman?->anggota;
        $userAnggota = $anggota?->user;
        $buku = $detail?->buku;

        $statusClass = 'bg-[#eaf2ff] text-[#10264d] border-[#e3bd68]';

        $pembayaranAktif = $penggantian->pembayaranPenggantian
            ->whereIn('status', ['Menunggu Verifikasi', 'Berhasil'])
            ->sortByDesc('id')
            ->first();

        $pembayaranTerakhir = $penggantian->pembayaranPenggantian
            ->sortByDesc('id')
            ->first();

        $menungguTransfer = $pembayaranAktif
            && $pembayaranAktif->metode_pembayaran === 'Transfer Bank'
            && $pembayaranAktif->status === 'Menunggu Verifikasi';

        $sudahDibayar = $pembayaranAktif
            && $pembayaranAktif->status === 'Berhasil';

        $jumlahRiwayatPembayaran = $penggantian->pembayaranPenggantian->count();
    @endphp

    {{-- HEADER HALAMAN --}}
    <div class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-[#091a36] via-[#10264d] to-[#1d477e] p-6 text-white shadow-lg sm:p-8">
        <div class="absolute -right-12 -top-16 h-56 w-56 rounded-full bg-white/5"></div>
        <div class="absolute -bottom-20 right-32 h-48 w-48 rounded-full bg-[#e3bd68]/10"></div>

        <div class="relative z-10 flex flex-col gap-5 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <div class="mb-3 inline-flex items-center gap-2 rounded-full border border-[#e3bd68]/40 bg-[#e3bd68]/10 px-3 py-1 text-xs font-semibold tracking-wide text-[#f5dfa1]">
                    <span class="h-2 w-2 rounded-full bg-[#e3bd68]"></span>
                    MANAJEMEN TRANSAKSI
                </div>

                <h1 class="text-2xl font-bold tracking-tight sm:text-3xl">
                    Detail Penggantian Buku
                </h1>

                <p class="mt-2 max-w-2xl text-sm leading-relaxed text-blue-100">
                    Periksa informasi anggota, buku, pilihan penggantian, serta proses penyelesaian penggantian buku.
                </p>
            </div>

            <a href="{{ route('admin.penggantian.index') }}"
               class="inline-flex shrink-0 items-center justify-center gap-2 rounded-xl border border-[#e3bd68]/50 bg-white/10 px-5 py-3 text-sm font-semibold text-white transition hover:bg-white/20">
                <span>&larr;</span>
                Kembali
            </a>
        </div>
    </div>

    {{-- NOTIFIKASI --}}
    @if (session('success'))
        <div class="flex items-start gap-3 rounded-xl border border-[#e3bd68]/50 bg-[#eaf2ff] p-4 text-sm text-[#10264d] shadow-sm">
            <span class="text-lg font-bold text-[#b38b36]">✓</span>
            <div>{{ session('success') }}</div>
        </div>
    @endif

    @if (session('error'))
        <div class="flex items-start gap-3 rounded-xl border border-[#294b7e] bg-[#eaf2ff] p-4 text-sm text-[#10264d] shadow-sm">
            <span class="text-lg font-bold text-[#b38b36]">!</span>
            <div>{{ session('error') }}</div>
        </div>
    @endif

    @if ($errors->any())
        <div class="rounded-xl border border-[#294b7e] bg-[#eaf2ff] p-4 text-sm text-[#10264d] shadow-sm">
            <p class="mb-2 font-bold">Terjadi kesalahan:</p>
            <ul class="list-inside list-disc space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- RINGKASAN STATUS --}}
    <div class="overflow-hidden rounded-2xl bg-gradient-to-r from-[#091a36] to-[#1b4277] p-5 text-white shadow-md sm:p-6">
        <div class="grid grid-cols-1 gap-5 sm:grid-cols-3 sm:items-center">

            <div>
                <p class="text-xs font-semibold uppercase tracking-wider text-blue-200">
                    Status Penggantian
                </p>

                <div class="mt-3">
                    <span class="inline-flex rounded-full border px-4 py-2 text-sm font-bold {{ $statusClass }}">
                        {{ $penggantian->status }}
                    </span>
                </div>
            </div>

            <div class="sm:border-l sm:border-white/15 sm:pl-6">
                <p class="text-xs font-semibold uppercase tracking-wider text-blue-200">
                    Nilai Penggantian
                </p>

                <p class="mt-2 text-2xl font-bold text-[#f5dfa1] sm:text-3xl">
                    Rp{{ number_format($penggantian->harga_penggantian, 0, ',', '.') }}
                </p>
            </div>

            <div class="sm:border-l sm:border-white/15 sm:pl-6">
                <p class="text-xs font-semibold uppercase tracking-wider text-blue-200">
                    Riwayat Pembayaran
                </p>

                <p class="mt-2 text-2xl font-bold">
                    {{ $jumlahRiwayatPembayaran }}
                    <span class="text-sm font-medium text-blue-200">transaksi</span>
                </p>
            </div>

        </div>
    </div>

    {{-- INFORMASI ANGGOTA DAN BUKU --}}
    <div class="grid grid-cols-1 gap-6 xl:grid-cols-2">

        {{-- INFORMASI ANGGOTA --}}
        <div class="overflow-hidden rounded-2xl border border-blue-100 bg-white shadow-sm">
            <div class="flex items-center gap-3 bg-gradient-to-r from-[#091a36] to-[#1b4277] px-5 py-4 text-white">
                <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-white/10 text-xl">
                    ♙
                </div>

                <div>
                    <h2 class="font-bold">Informasi Anggota</h2>
                    <p class="text-xs text-blue-200">Data peminjam buku</p>
                </div>
            </div>

            <div class="space-y-4 p-5">
                <div class="rounded-xl border border-blue-100 bg-[#eaf2ff] p-4">
                    <p class="text-xs font-medium text-slate-500">Nama Anggota</p>
                    <p class="mt-1 break-words font-bold text-[#10264d]">
                        {{ $userAnggota?->name ?? '-' }}
                    </p>
                </div>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div>
                        <p class="text-xs font-medium text-slate-500">NIM</p>
                        <p class="mt-1 break-words text-sm font-semibold text-[#10264d]">
                            {{ $anggota?->nim ?? '-' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs font-medium text-slate-500">Email</p>
                        <p class="mt-1 break-all text-sm font-semibold text-[#10264d]">
                            {{ $userAnggota?->email ?? '-' }}
                        </p>
                    </div>
                </div>

                <div class="border-t border-blue-100 pt-4">
                    <p class="text-xs font-medium text-slate-500">Nomor Peminjaman</p>
                    <p class="mt-1 break-words text-sm font-bold text-[#10264d]">
                        {{ $peminjaman?->nomor_peminjaman ?? '-' }}
                    </p>
                </div>
            </div>
        </div>

        {{-- INFORMASI BUKU --}}
        <div class="overflow-hidden rounded-2xl border border-blue-100 bg-white shadow-sm">
            <div class="flex items-center gap-3 bg-gradient-to-r from-[#091a36] to-[#1b4277] px-5 py-4 text-white">
                <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-white/10 text-xl">
                    ▤
                </div>

                <div>
                    <h2 class="font-bold">Informasi Buku</h2>
                    <p class="text-xs text-blue-200">Data buku yang mengalami kerusakan atau kehilangan</p>
                </div>
            </div>

            <div class="space-y-4 p-5">
                <div class="rounded-xl border border-blue-100 bg-[#eaf2ff] p-4">
                    <p class="text-xs font-medium text-slate-500">Judul Buku</p>
                    <p class="mt-1 break-words font-bold text-[#10264d]">
                        {{ $buku?->judul ?? '-' }}
                    </p>
                </div>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div>
                        <p class="text-xs font-medium text-slate-500">Kode Buku</p>
                        <p class="mt-1 text-sm font-semibold text-[#10264d]">
                            {{ $buku?->kode_buku ?? '-' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs font-medium text-slate-500">Tanggal Pengembalian</p>
                        <p class="mt-1 text-sm font-semibold text-[#10264d]">
                            {{ $pengembalian?->tanggal_pengembalian
                                ? \Carbon\Carbon::parse($pengembalian->tanggal_pengembalian)->format('d-m-Y H:i')
                                : '-' }}
                        </p>
                    </div>
                </div>

                <div class="border-t border-blue-100 pt-4">
                    <p class="text-xs font-medium text-slate-500">Kondisi Buku</p>

                    <span class="mt-2 inline-flex rounded-full border border-[#e3bd68] bg-[#eaf2ff] px-3 py-1.5 text-xs font-bold text-[#10264d]">
                        {{ $pengembalian?->kondisi_buku ?? '-' }}
                    </span>
                </div>
            </div>
        </div>

    </div>

    {{-- PILIHAN PENGGANTIAN --}}
    <div class="overflow-hidden rounded-2xl border border-blue-100 bg-white shadow-sm">
        <div class="flex items-center gap-3 border-b border-blue-100 bg-[#eaf2ff] px-5 py-4">
            <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-[#10264d] text-xl text-white">
                ⇄
            </div>

            <div>
                <h2 class="font-bold text-[#10264d]">Pilihan Penggantian Anggota</h2>
                <p class="text-xs text-slate-500">Metode penyelesaian yang dipilih oleh anggota</p>
            </div>
        </div>

        <div class="grid grid-cols-1 gap-4 p-5 sm:grid-cols-2">
            <div class="rounded-xl border border-blue-100 bg-[#eaf2ff] p-4">
                <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">
                    Metode Penggantian
                </p>

                <p class="mt-2 text-lg font-bold text-[#10264d]">
                    {{ $penggantian->metode_penggantian }}
                </p>
            </div>

            <div class="rounded-xl border border-[#e3bd68]/60 bg-[#f8f4e9] p-4">
                <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">
                    Harga Penggantian
                </p>

                <p class="mt-2 text-lg font-bold text-[#10264d]">
                    Rp{{ number_format($penggantian->harga_penggantian, 0, ',', '.') }}
                </p>
            </div>
        </div>

        @if ($penggantian->catatan)
            <div class="mx-5 mb-5 rounded-xl border border-blue-100 bg-[#eaf2ff] p-4">
                <p class="text-xs font-bold uppercase tracking-wide text-[#10264d]">
                    Catatan Anggota
                </p>

                <p class="mt-2 whitespace-pre-line text-sm leading-relaxed text-slate-700">
                    {{ $penggantian->catatan }}
                </p>
            </div>
        @endif
    </div>

    {{-- RIWAYAT PEMBAYARAN --}}
    @if ($penggantian->metode_penggantian === 'Pembayaran')
        <div class="overflow-hidden rounded-2xl border border-blue-100 bg-white shadow-sm">

            <div class="flex flex-col gap-2 border-b border-blue-100 bg-[#eaf2ff] px-5 py-4 sm:flex-row sm:items-center sm:justify-between">
                <div class="flex items-center gap-3">
                    <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-[#10264d] text-xl text-white">
                        ◎
                    </div>

                    <div>
                        <h2 class="font-bold text-[#10264d]">Riwayat Pembayaran Penggantian</h2>
                        <p class="text-xs text-slate-500">Informasi pembayaran dan verifikasi Admin</p>
                    </div>
                </div>

                <span class="w-fit rounded-full bg-[#10264d] px-3 py-1 text-xs font-semibold text-[#f5dfa1]">
                    {{ $jumlahRiwayatPembayaran }} transaksi
                </span>
            </div>

            <div class="space-y-4 p-5">
                @forelse ($penggantian->pembayaranPenggantian->sortByDesc('id') as $pembayaran)
                    @php
                        $warnaPembayaran = 'border-[#e3bd68] bg-[#eaf2ff] text-[#10264d]';
                    @endphp

                    <div class="overflow-hidden rounded-xl border border-blue-100">
                        <div class="flex flex-col gap-3 bg-[#eaf2ff] px-4 py-3 sm:flex-row sm:items-center sm:justify-between">
                            <div>
                                <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">
                                    Pembayaran #{{ $pembayaran->id }}
                                </p>

                                <p class="mt-1 text-sm font-bold text-[#10264d]">
                                    {{ $pembayaran->metode_pembayaran }}
                                </p>
                            </div>

                            <span class="w-fit rounded-full border px-3 py-1 text-xs font-bold {{ $warnaPembayaran }}">
                                {{ $pembayaran->status }}
                            </span>
                        </div>

                        <div class="grid grid-cols-1 gap-4 p-4 sm:grid-cols-2 lg:grid-cols-3">
                            <div>
                                <p class="text-xs text-slate-500">Jumlah Bayar</p>
                                <p class="mt-1 text-sm font-bold text-[#10264d]">
                                    Rp{{ number_format($pembayaran->jumlah_bayar, 0, ',', '.') }}
                                </p>
                            </div>

                            <div>
                                <p class="text-xs text-slate-500">Tanggal Pembayaran</p>
                                <p class="mt-1 text-sm font-semibold text-[#10264d]">
                                    {{ $pembayaran->tanggal_pembayaran
                                        ? \Carbon\Carbon::parse($pembayaran->tanggal_pembayaran)->format('d-m-Y H:i')
                                        : '-' }}
                                </p>
                            </div>

                            <div>
                                <p class="text-xs text-slate-500">Rekening Bank</p>
                                <p class="mt-1 break-words text-sm font-semibold text-[#10264d]">
                                    {{ $pembayaran->rekeningBank
                                        ? $pembayaran->rekeningBank->nama_bank . ' - ' . $pembayaran->rekeningBank->nomor_rekening
                                        : '-' }}
                                </p>
                            </div>

                            <div>
                                <p class="text-xs text-slate-500">Verifikator</p>
                                <p class="mt-1 text-sm font-semibold text-[#10264d]">
                                    {{ $pembayaran->verifikator?->name ?? '-' }}
                                </p>
                            </div>
                        </div>

                        @if ($pembayaran->bukti_transfer)
                            <div class="mx-4 mb-4 rounded-xl border border-blue-100 bg-[#eaf2ff] p-4">
                                <p class="mb-3 text-xs font-bold uppercase tracking-wide text-[#10264d]">
                                    Bukti Transfer
                                </p>

                                <a href="{{ \Illuminate\Support\Facades\Storage::url($pembayaran->bukti_transfer) }}"
                                   target="_blank"
                                   rel="noopener noreferrer"
                                   class="inline-flex items-center gap-2 rounded-lg bg-[#10264d] px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-[#19396c]">
                                    <span>↗</span>
                                    Lihat Bukti Transfer
                                </a>
                            </div>
                        @endif

                        @if ($pembayaran->catatan)
                            <div class="mx-4 mb-4 rounded-lg border border-[#e3bd68]/60 bg-[#f8f4e9] p-3">
                                <p class="text-xs font-bold text-[#10264d]">Catatan Pembayaran</p>
                                <p class="mt-1 whitespace-pre-line text-sm text-slate-700">
                                    {{ $pembayaran->catatan }}
                                </p>
                            </div>
                        @endif

                        {{-- AKSI VERIFIKASI TRANSFER --}}
                        @if (
                            $pembayaran->metode_pembayaran === 'Transfer Bank'
                            && $pembayaran->status === 'Menunggu Verifikasi'
                            && $penggantian->status !== 'Selesai'
                        )
                            <div class="border-t border-blue-100 bg-[#f2f6fd] p-4">
                                <p class="mb-3 text-sm font-bold text-[#10264d]">
                                    Tindakan Verifikasi Pembayaran
                                </p>

                                <div class="flex flex-col gap-3 lg:flex-row">
                                    <form action="{{ route('admin.penggantian.verifikasi', $pembayaran->id) }}"
                                          method="POST"
                                          onsubmit="return confirm('Verifikasi dan terima pembayaran ini?')">
                                        @csrf
                                        @method('PATCH')

                                        <button type="submit"
                                                class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-[#10264d] px-5 py-3 text-sm font-bold text-white shadow-sm transition hover:bg-[#19396c] lg:w-auto">
                                            <span class="text-[#f5dfa1]">✓</span>
                                            Verifikasi Pembayaran
                                        </button>
                                    </form>

                                    <form action="{{ route('admin.penggantian.tolak', $pembayaran->id) }}"
                                          method="POST"
                                          class="flex min-w-0 flex-1 flex-col gap-2 sm:flex-row"
                                          onsubmit="return confirm('Tolak pembayaran ini?')">
                                        @csrf
                                        @method('PATCH')

                                        <input type="text"
                                               name="catatan"
                                               required
                                               placeholder="Alasan penolakan pembayaran"
                                               class="min-w-0 flex-1 rounded-xl border border-[#cbd8eb] bg-white px-4 py-3 text-sm text-[#10264d] outline-none transition placeholder:text-slate-400 focus:border-[#2864ad] focus:ring-2 focus:ring-blue-100">

                                        <button type="submit"
                                                class="rounded-xl border border-[#10264d] bg-white px-5 py-3 text-sm font-bold text-[#10264d] transition hover:bg-[#eaf2ff]">
                                            Tolak Pembayaran
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @endif
                    </div>
                @empty
                    <div class="rounded-xl border border-dashed border-[#294b7e] bg-[#eaf2ff] px-5 py-10 text-center">
                        <div class="text-3xl text-[#2864ad]">◎</div>
                        <p class="mt-3 font-bold text-[#10264d]">Belum Ada Riwayat Pembayaran</p>
                        <p class="mt-1 text-sm text-slate-500">
                            Belum terdapat transaksi pembayaran untuk penggantian buku ini.
                        </p>
                    </div>
                @endforelse
            </div>
        </div>
    @endif

    {{-- TINDAKAN ADMIN --}}
    @if ($penggantian->status !== 'Selesai')
        <div class="overflow-hidden rounded-2xl border border-blue-100 bg-white shadow-sm">

            <div class="flex items-center gap-3 bg-gradient-to-r from-[#091a36] to-[#1b4277] px-5 py-4 text-white">
                <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-white/10 text-xl">
                    ⚙
                </div>

                <div>
                    <h2 class="font-bold">Tindakan Admin</h2>
                    <p class="text-xs text-blue-200">Proses penyelesaian penggantian buku</p>
                </div>
            </div>

            <div class="p-5">

                @if ($penggantian->metode_penggantian === 'Buku Pengganti')
                    <div class="mb-5 rounded-xl border border-blue-100 bg-[#eaf2ff] p-4">
                        <p class="font-bold text-[#10264d]">Konfirmasi Buku Pengganti</p>

                        <p class="mt-2 text-sm leading-relaxed text-slate-600">
                            Anggota memilih mengganti dengan buku yang sama. Pastikan buku pengganti
                            benar-benar sudah diterima dan diperiksa oleh Admin sebelum menyelesaikan proses ini.
                        </p>
                    </div>

                    <form action="{{ route('admin.penggantian.terima-buku', $penggantian->id) }}"
                          method="POST"
                          onsubmit="return confirm('Pastikan buku pengganti sudah diterima dan diperiksa. Selesaikan penggantian ini?')">
                        @csrf
                        @method('PATCH')

                        <button type="submit"
                                class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-[#10264d] px-5 py-3 text-sm font-bold text-white shadow-sm transition hover:bg-[#19396c] sm:w-auto">
                            <span class="text-[#f5dfa1]">✓</span>
                            Konfirmasi Buku Pengganti Diterima
                        </button>
                    </form>

                @elseif ($penggantian->metode_penggantian === 'Pembayaran')

                    @if ($sudahDibayar)
                        <div class="rounded-xl border border-[#e3bd68] bg-[#eaf2ff] p-5">
                            <div class="flex items-start gap-3">
                                <span class="text-2xl font-bold text-[#b38b36]">✓</span>

                                <div>
                                    <p class="font-bold text-[#10264d]">
                                        Pembayaran Berhasil Diverifikasi
                                    </p>

                                    <p class="mt-1 text-sm leading-relaxed text-slate-600">
                                        Pembayaran penggantian buku telah berhasil diverifikasi.
                                        Tidak diperlukan pencatatan pembayaran tambahan.
                                    </p>
                                </div>
                            </div>
                        </div>

                    @elseif ($menungguTransfer)
                        <div class="rounded-xl border border-[#e3bd68] bg-[#f8f4e9] p-5">
                            <div class="flex items-start gap-3">
                                <span class="text-2xl font-bold text-[#b38b36]">◷</span>

                                <div>
                                    <p class="font-bold text-[#10264d]">
                                        Menunggu Verifikasi Transfer
                                    </p>

                                    <p class="mt-1 text-sm leading-relaxed text-slate-600">
                                        Pembayaran transfer sedang menunggu verifikasi.
                                        Silakan periksa bukti transfer pada bagian riwayat pembayaran di atas.
                                    </p>
                                </div>
                            </div>
                        </div>

                    @else
                        <div class="mb-5 rounded-xl border border-blue-100 bg-[#eaf2ff] p-4">
                            <p class="font-bold text-[#10264d]">Pencatatan Pembayaran Tunai</p>

                            <p class="mt-2 text-sm leading-relaxed text-slate-600">
                                Jika anggota telah membayar secara tunai, Admin dapat mencatat
                                pembayaran setelah uang diterima sesuai nilai penggantian.
                            </p>

                            <div class="mt-4 rounded-xl border border-[#e3bd68] bg-white p-4">
                                <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">
                                    Jumlah yang Harus Dibayar
                                </p>

                                <p class="mt-1 text-2xl font-bold text-[#10264d]">
                                    Rp{{ number_format($penggantian->harga_penggantian, 0, ',', '.') }}
                                </p>
                            </div>
                        </div>

                        <form action="{{ route('admin.penggantian.catat-tunai', $penggantian->id) }}"
                              method="POST"
                              onsubmit="return confirm('Catat pembayaran tunai sebesar Rp{{ number_format($penggantian->harga_penggantian, 0, ',', '.') }}?')">
                            @csrf

                            <button type="submit"
                                    class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-[#10264d] px-5 py-3 text-sm font-bold text-white shadow-sm transition hover:bg-[#19396c] sm:w-auto">
                                <span class="text-[#f5dfa1]">✓</span>
                                Catat Pembayaran Tunai
                            </button>
                        </form>
                    @endif

                @endif
            </div>
        </div>

    @else
        {{-- STATUS SELESAI --}}
        <div class="overflow-hidden rounded-2xl border border-[#e3bd68] bg-gradient-to-r from-[#091a36] to-[#183d73] shadow-sm">
            <div class="flex items-start gap-4 p-5 sm:p-6">
                <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-full border border-[#e3bd68] bg-[#e3bd68]/15 text-2xl font-bold text-[#f5dfa1]">
                    ✓
                </div>

                <div>
                    <h2 class="text-lg font-bold text-white">
                        Penggantian Buku Telah Selesai
                    </h2>

                    <p class="mt-1 text-sm leading-relaxed text-blue-100">
                        Proses penggantian buku telah diselesaikan. Tidak ada tindakan lanjutan yang diperlukan.
                    </p>
                </div>
            </div>
        </div>
    @endif

</div>
@endsection
