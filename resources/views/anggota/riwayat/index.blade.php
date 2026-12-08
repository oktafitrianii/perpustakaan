
@extends('layouts.app')

@section('content')
<style>
    .history-page { color: #10264d; }
    .history-hero {
        background: linear-gradient(115deg, #091a36 0%, #10264d 55%, #1d477e 100%);
        border: 1px solid rgba(227,189,104,.25);
    }
    .history-stat {
        background: linear-gradient(145deg, #10264d, #1b4073);
        border: 1px solid rgba(227,189,104,.22);
    }
    .history-panel {
        background: #fff;
        border: 1px solid #dce6f3;
        box-shadow: 0 8px 24px rgba(16,38,77,.06);
    }
    .history-input {
        width: 100%;
        border: 1px solid #cbd8e8;
        border-radius: 11px;
        padding: 11px 14px;
        font-size: 13px;
        color: #10264d;
        background: #f8faff;
    }
    .history-input:focus {
        outline: none;
        border-color: #2864ad;
        box-shadow: 0 0 0 3px rgba(40,100,173,.12);
    }
    .history-button {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 10px;
        padding: 10px 15px;
        font-size: 12px;
        font-weight: 700;
        transition: .2s;
    }
    .history-book {
        border: 1px solid #dce6f3;
        background: #f5f8fd;
        border-radius: 12px;
        padding: 15px;
    }
    @media(max-width:640px) {
        .history-hero { padding: 20px !important; }
    }
</style>

<div class="history-page space-y-6">

    {{-- HEADER --}}
    <div class="history-hero relative overflow-hidden rounded-2xl p-6 sm:p-8">
        <div class="absolute -right-10 -top-16 h-52 w-52 rounded-full border-[25px] border-white/5"></div>
        <div class="absolute -bottom-20 right-32 h-48 w-48 rounded-full bg-blue-400/10 blur-2xl"></div>

        <div class="relative flex flex-col gap-5 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <p class="text-xs font-bold uppercase tracking-[2px] text-[#e3bd68]">
                    Layanan Anggota
                </p>
                <h1 class="mt-2 text-2xl font-extrabold text-white sm:text-3xl">
                    Riwayat Peminjaman
                </h1>
                <p class="mt-2 max-w-xl text-sm leading-relaxed text-blue-100">
                    Pantau seluruh transaksi, status peminjaman, pengembalian, dan penyelesaian buku kamu.
                </p>
            </div>

            <a href="{{ route('anggota.katalog.index') }}"
               class="history-button w-fit border border-[#e3bd68]/60 bg-[#e3bd68] text-[#10264d] hover:bg-[#f0d38e]">
                + Pinjam Buku
            </a>
        </div>
    </div>

    {{-- NOTIFIKASI --}}
    @if(session('success'))
        <div class="rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm font-medium text-green-700">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm font-medium text-red-700">
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
            <p class="mb-2 font-bold">Periksa kembali data berikut:</p>
            <ul class="list-inside list-disc">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- STATISTIK --}}
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <div class="history-stat rounded-2xl p-5">
            <p class="text-sm font-semibold text-blue-100">Total Peminjaman</p>
            <p class="mt-3 text-3xl font-extrabold text-white">{{ $totalPeminjaman }}</p>
            <p class="mt-1 text-xs text-blue-200">Seluruh transaksi</p>
        </div>

        <div class="history-stat rounded-2xl p-5">
            <p class="text-sm font-semibold text-blue-100">Menunggu Persetujuan</p>
            <p class="mt-3 text-3xl font-extrabold text-white">{{ $menungguPersetujuan }}</p>
            <p class="mt-1 text-xs text-blue-200">Menunggu pemeriksaan Admin</p>
        </div>

        <div class="history-stat rounded-2xl p-5">
            <p class="text-sm font-semibold text-blue-100">Sedang Dipinjam</p>
            <p class="mt-3 text-3xl font-extrabold text-white">{{ $sedangDipinjam }}</p>
            <p class="mt-1 text-xs text-blue-200">Transaksi berlangsung</p>
        </div>

        <div class="history-stat rounded-2xl p-5">
            <p class="text-sm font-semibold text-blue-100">Selesai</p>
            <p class="mt-3 text-3xl font-extrabold text-white">{{ $selesai }}</p>
            <p class="mt-1 text-xs text-blue-200">Transaksi telah selesai</p>
        </div>
    </div>

    {{-- FILTER DAN PENCARIAN --}}
    <div class="history-panel overflow-hidden rounded-2xl">
        <div class="border-b border-[#dce6f3] bg-[#10264d] px-5 py-4">
            <h2 class="font-bold text-white">Pencarian dan Filter</h2>
            <p class="mt-1 text-xs text-blue-200">
                Cari transaksi dan saring berdasarkan status peminjaman.
            </p>
        </div>

        <form action="{{ route('anggota.riwayat.index') }}" method="GET"
              class="grid grid-cols-1 gap-4 p-5 md:grid-cols-3">

            <div class="md:col-span-2">
                <label class="mb-2 block text-xs font-bold text-[#10264d]">
                    Cari Peminjaman
                </label>
                <input type="text" name="cari" value="{{ request('cari') }}"
                       placeholder="Nomor peminjaman atau judul buku..."
                       class="history-input">
            </div>

            <div>
                <label class="mb-2 block text-xs font-bold text-[#10264d]">
                    Filter Status
                </label>
                <select name="status" class="history-input">
                    <option value="">Semua Status</option>
                    @foreach([
                        'Menunggu Persetujuan',
                        'Disetujui',
                        'Sedang Dipinjam',
                        'Ditolak',
                        'Dibatalkan',
                        'Selesai'
                    ] as $status)
                        <option value="{{ $status }}" @selected(request('status') === $status)>
                            {{ $status }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="flex flex-wrap gap-2 md:col-span-3">
                <button type="submit"
                        class="history-button bg-[#10264d] text-white hover:bg-[#1b4073]">
                    Cari Data
                </button>

                <a href="{{ route('anggota.riwayat.index') }}"
                   class="history-button border border-[#cbd8e8] bg-white text-[#526782] hover:bg-[#f2f6fd]">
                    Reset Filter
                </a>
            </div>
        </form>
    </div>

    {{-- DAFTAR TRANSAKSI --}}
    <div class="history-panel overflow-hidden rounded-2xl">
        <div class="border-b border-[#dce6f3] bg-[#f2f6fd] px-5 py-5">
            <h2 class="font-extrabold text-[#10264d]">Daftar Transaksi Peminjaman</h2>
            <p class="mt-1 text-xs text-[#526782]">
                Informasi transaksi dan buku yang pernah kamu ajukan.
            </p>
        </div>

        @forelse($peminjaman as $item)
            @php
                $warnaStatus = match ($item->status) {
                    'Menunggu Persetujuan' => 'bg-amber-100 text-amber-800',
                    'Disetujui' => 'bg-blue-100 text-blue-800',
                    'Sedang Dipinjam' => 'bg-indigo-100 text-indigo-800',
                    'Ditolak' => 'bg-red-100 text-red-800',
                    'Dibatalkan' => 'bg-slate-200 text-slate-700',
                    'Selesai' => 'bg-green-100 text-green-800',
                    default => 'bg-slate-100 text-slate-600',
                };
            @endphp

            <div class="border-b border-[#dce6f3] p-4 sm:p-5 last:border-b-0">

                {{-- INFORMASI TRANSAKSI --}}
                <div class="flex flex-col gap-3 rounded-xl bg-[#10264d] p-4 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <p class="text-[10px] font-bold uppercase tracking-[1.5px] text-[#e3bd68]">
                            Nomor Peminjaman
                        </p>
                        <p class="mt-1 font-extrabold text-white">
                            {{ $item->nomor_peminjaman }}
                        </p>
                        <p class="mt-1 text-xs text-blue-200">
                            Tanggal pengajuan:
                            {{ $item->tanggal_pengajuan?->format('d M Y') ?? '-' }}
                        </p>
                    </div>

                    <span class="inline-flex w-fit rounded-full px-3 py-1.5 text-xs font-bold {{ $warnaStatus }}">
                        {{ $item->status }}
                    </span>
                </div>

                {{-- DAFTAR BUKU --}}
                <div class="mt-4 rounded-xl border border-[#dce6f3] bg-[#f2f6fd] p-4">
                    <p class="mb-4 text-sm font-extrabold text-[#10264d]">
                        Buku yang diajukan ({{ $item->detailPeminjaman->count() }} buku)
                    </p>

                    <div class="space-y-4">
                        @foreach($item->detailPeminjaman as $detail)
                            @php
                                $pengembalian = $detail->pengembalian;
                                $penggantian = $pengembalian?->penggantianBuku;
                                $kondisiPerluGanti = $pengembalian &&
                                    in_array($pengembalian->kondisi_buku, ['Rusak', 'Hilang']);
                            @endphp

                            <div class="history-book">

                                <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
                                    <div class="min-w-0">
                                        <p class="break-words text-sm font-extrabold text-[#10264d]">
                                            {{ $detail->buku->judul ?? 'Buku tidak tersedia' }}
                                        </p>
                                        <p class="mt-1 text-xs text-[#71839b]">
                                            Kode Buku: {{ $detail->buku->kode_buku ?? '-' }}
                                        </p>

                                        @if($pengembalian)
                                            <p class="mt-3 text-xs text-[#526782]">
                                                Tanggal pengembalian:
                                                {{ $pengembalian->tanggal_pengembalian?->format('d M Y H:i') ?? '-' }}
                                            </p>
                                            <p class="mt-1 text-xs text-[#526782]">
                                                Kondisi buku:
                                                <span class="font-bold {{ $kondisiPerluGanti ? 'text-red-600' : 'text-green-700' }}">
                                                    {{ $pengembalian->kondisi_buku }}
                                                </span>
                                            </p>
                                        @endif
                                    </div>

                                    @if($pengembalian?->denda)
                                        <span class="w-fit shrink-0 rounded-lg border border-amber-200 bg-amber-50 px-3 py-2 text-xs font-bold text-amber-800">
                                            Denda:
                                            Rp{{ number_format((float) $pengembalian->denda->jumlah_denda, 0, ',', '.') }}
                                        </span>
                                    @endif
                                </div>

                                {{-- PILIHAN PENGGANTIAN BUKU --}}
                                @if($kondisiPerluGanti)
                                    <div class="mt-4 rounded-xl border border-amber-200 bg-amber-50 p-4">

                                        <div class="flex items-start gap-3">
                                            <span class="text-xl">⚠️</span>
                                            <div>
                                                <p class="text-sm font-extrabold text-amber-900">
                                                    Buku Memerlukan Penggantian
                                                </p>
                                                <p class="mt-1 text-xs leading-relaxed text-amber-800">
                                                    Buku dikembalikan dalam kondisi
                                                    <strong>{{ strtolower($pengembalian->kondisi_buku) }}</strong>.
                                                    Silakan pilih cara penyelesaian penggantian buku.
                                                </p>
                                            </div>
                                        </div>

                                        @if($penggantian)
                                            <div class="mt-4 rounded-xl border border-amber-100 bg-white p-4">

                                                <p class="text-xs text-[#71839b]">
                                                    Metode penggantian yang dipilih
                                                </p>
                                                <p class="mt-1 font-extrabold text-[#10264d]">
                                                    {{ $penggantian->metode_penggantian }}
                                                </p>

                                                <p class="mt-3 text-xs text-[#71839b]">
                                                    Nilai penggantian
                                                </p>
                                                <p class="mt-1 font-bold text-[#10264d]">
                                                    Rp{{ number_format((float) $penggantian->harga_penggantian, 0, ',', '.') }}
                                                </p>

                                                <div class="mt-3">
                                                    <span class="inline-flex rounded-full px-3 py-1 text-xs font-bold
                                                        {{ $penggantian->status === 'Selesai'
                                                            ? 'bg-green-100 text-green-700'
                                                            : ($penggantian->status === 'Ditolak'
                                                                ? 'bg-red-100 text-red-700'
                                                                : 'bg-amber-100 text-amber-700') }}">
                                                        {{ $penggantian->status }}
                                                    </span>
                                                </div>

                                                @if($penggantian->catatan)
                                                    <div class="mt-3 rounded-lg bg-[#f2f6fd] p-3">
                                                        <p class="text-xs font-bold text-[#10264d]">
                                                            Catatan Admin
                                                        </p>
                                                        <p class="mt-1 text-xs text-[#526782]">
                                                            {{ $penggantian->catatan }}
                                                        </p>
                                                    </div>
                                                @endif

                                                {{-- STATUS DAN PEMBAYARAN PENGGANTIAN --}}
                                                @if($penggantian->metode_penggantian === 'Pembayaran')
                                                    @php
                                                        $pembayaranTerakhir = $penggantian->pembayaranPenggantian
                                                            ->sortByDesc('id')
                                                            ->first();
                                                    @endphp

                                                    @if($pembayaranTerakhir)
                                                        <div class="mt-3 rounded-lg bg-[#f2f6fd] p-3">
                                                            <p class="text-xs font-bold text-[#10264d]">
                                                                Status Pembayaran
                                                            </p>

                                                            <span class="mt-2 inline-flex rounded-full px-3 py-1 text-xs font-bold
                                                                {{ $pembayaranTerakhir->status === 'Berhasil'
                                                                    ? 'bg-green-100 text-green-700'
                                                                    : ($pembayaranTerakhir->status === 'Ditolak'
                                                                        ? 'bg-red-100 text-red-700'
                                                                        : 'bg-amber-100 text-amber-700') }}">
                                                                {{ $pembayaranTerakhir->status }}
                                                            </span>

                                                            @if($pembayaranTerakhir->catatan)
                                                                <p class="mt-2 text-xs text-[#526782]">
                                                                    Catatan Admin: {{ $pembayaranTerakhir->catatan }}
                                                                </p>
                                                            @endif
                                                        </div>
                                                    @endif

                                                    @if(
                                                        $penggantian->status !== 'Selesai' &&
                                                        (!$pembayaranTerakhir || $pembayaranTerakhir->status === 'Ditolak')
                                                    )
                                                        <a href="{{ route('anggota.penggantian.bayar', $penggantian->id) }}"
                                                           class="history-button mt-3 w-full bg-[#10264d] text-white hover:bg-[#1b4073]">
                                                            {{ $pembayaranTerakhir ? 'Kirim Ulang Pembayaran' : 'Bayar Penggantian Buku' }}
                                                        </a>
                                                    @elseif($pembayaranTerakhir && $pembayaranTerakhir->status === 'Menunggu Verifikasi')
                                                        <p class="mt-3 text-xs font-medium text-amber-700">
                                                            Bukti pembayaran sedang diperiksa oleh Admin. Mohon menunggu verifikasi.
                                                        </p>
                                                    @elseif($pembayaranTerakhir && $pembayaranTerakhir->status === 'Berhasil')
                                                        <p class="mt-3 text-xs font-bold text-green-700">
                                                            Pembayaran penggantian buku berhasil diverifikasi.
                                                        </p>
                                                    @endif

                                                @elseif($penggantian->metode_penggantian === 'Buku Pengganti')
                                                    <p class="mt-3 text-xs leading-relaxed text-blue-700">
                                                        Silakan serahkan buku pengganti yang sama kepada Admin untuk diperiksa.
                                                    </p>
                                                @endif
                                            </div>

                                        @else
                                            <div class="mt-4 rounded-xl border border-amber-100 bg-white p-4">
                                                <p class="text-xs text-[#71839b]">
                                                    Harga penggantian buku
                                                </p>
                                                <p class="mt-1 text-lg font-extrabold text-[#10264d]">
                                                    Rp{{ number_format((float) ($detail->buku->harga_buku ?? 0), 0, ',', '.') }}
                                                </p>

                                                <form action="{{ route('anggota.penggantian.store', $pengembalian->id) }}"
                                                      method="POST"
                                                      onsubmit="return confirm('Apakah kamu yakin dengan pilihan metode penggantian ini? Pilihan tidak dapat diubah setelah dikirim.')">
                                                    @csrf

                                                    <label class="mb-2 mt-4 block text-xs font-bold text-[#10264d]">
                                                        Pilih Metode Penggantian
                                                    </label>

                                                    <select name="metode_penggantian" required class="history-input">
                                                        <option value="">-- Pilih Metode --</option>
                                                        <option value="Buku Pengganti">
                                                            Mengganti dengan Buku yang Sama
                                                        </option>
                                                        <option value="Pembayaran">
                                                            Membayar Harga Penggantian
                                                        </option>
                                                    </select>

                                                    <div class="mt-3 rounded-lg bg-blue-50 p-3">
                                                        <p class="text-xs leading-relaxed text-blue-800">
                                                            <strong>Buku Pengganti:</strong> Kamu wajib menyerahkan buku yang sama kepada Admin.
                                                            <br><br>
                                                            <strong>Pembayaran:</strong> Kamu memilih membayar sesuai harga penggantian buku.
                                                        </p>
                                                    </div>

                                                    <button type="submit"
                                                            class="history-button mt-4 w-full bg-[#10264d] text-white hover:bg-[#1b4073]">
                                                        Kirim Pilihan Penggantian
                                                    </button>
                                                </form>
                                            </div>
                                        @endif
                                    </div>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>

                {{-- TANGGAL TRANSAKSI --}}
                <div class="mt-4 grid grid-cols-1 gap-3 rounded-xl border border-[#dce6f3] bg-white p-4 sm:grid-cols-3">
                    <div>
                        <p class="text-xs text-[#71839b]">Tanggal Disetujui</p>
                        <p class="mt-1 text-sm font-bold text-[#10264d]">
                            {{ $item->tanggal_disetujui?->format('d M Y H:i') ?? '-' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs text-[#71839b]">Tanggal Pengambilan</p>
                        <p class="mt-1 text-sm font-bold text-[#10264d]">
                            {{ $item->tanggal_pengambilan?->format('d M Y H:i') ?? '-' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs text-[#71839b]">Tanggal Jatuh Tempo</p>
                        <p class="mt-1 text-sm font-bold text-[#10264d]">
                            {{ $item->tanggal_jatuh_tempo?->format('d M Y') ?? '-' }}
                        </p>
                    </div>
                </div>

                {{-- CATATAN ADMIN --}}
                @if($item->catatan_admin)
                    <div class="mt-3 rounded-xl border border-amber-200 bg-amber-50 p-4">
                        <p class="text-xs font-extrabold text-amber-900">Catatan Admin</p>
                        <p class="mt-1 text-sm leading-relaxed text-amber-800">
                            {{ $item->catatan_admin }}
                        </p>
                    </div>
                @endif

                {{-- PEMBATALAN PENGAJUAN --}}
                @if($item->status === 'Menunggu Persetujuan')
                    <div class="mt-4 flex justify-end">
                        <form action="{{ route('anggota.riwayat.batalkan', $item->id) }}"
                              method="POST"
                              onsubmit="return confirm('Apakah kamu yakin ingin membatalkan pengajuan peminjaman ini?')">
                            @csrf
                            @method('PATCH')

                            <button type="submit"
                                    class="history-button border border-red-200 bg-red-50 text-red-700 hover:bg-red-100">
                                Batalkan Pengajuan
                            </button>
                        </form>
                    </div>
                @endif

            </div>

        @empty
            <div class="px-5 py-14 text-center">
                <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl bg-[#10264d] text-3xl text-[#e3bd68]">
                    📚
                </div>
                <h3 class="mt-4 font-extrabold text-[#10264d]">
                    Belum Ada Riwayat Peminjaman
                </h3>
                <p class="mt-2 text-sm text-[#71839b]">
                    Transaksi peminjaman yang kamu ajukan akan tampil di halaman ini.
                </p>
                <a href="{{ route('anggota.katalog.index') }}"
                   class="history-button mt-5 bg-[#10264d] text-white hover:bg-[#1b4073]">
                    Lihat Katalog Buku
                </a>
            </div>
        @endforelse

        {{-- PAGINATION --}}
        @if($peminjaman->hasPages())
            <div class="border-t border-[#dce6f3] bg-[#f2f6fd] px-5 py-4">
                {{ $peminjaman->links() }}
            </div>
        @endif
    </div>

    <div class="pb-3 text-center text-xs text-[#71839b]">
        Perpustakaan Digital Universitas Prabumulih · Riwayat Peminjaman
    </div>
</div>
@endsection
