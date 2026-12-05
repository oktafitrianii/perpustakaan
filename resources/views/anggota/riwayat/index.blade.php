
@extends('layouts.app')

@section('content')
<div class="space-y-6">

    {{-- Header --}}
    <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-slate-800">Riwayat Peminjaman</h1>
            <p class="mt-1 text-sm text-slate-500">
                Pantau seluruh transaksi dan status peminjaman buku kamu.
            </p>
        </div>

        <a href="{{ route('anggota.katalog.index') }}"
            class="inline-flex items-center justify-center rounded-xl bg-[#19396c] px-5 py-3 text-sm font-semibold text-white hover:bg-[#101d3a]">
            + Pinjam Buku
        </a>
    </div>

    {{-- Notifikasi --}}
    @if(session('success'))
        <div class="rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
            {{ session('error') }}
        </div>
    @endif

    {{-- Validasi --}}
    @if($errors->any())
        <div class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
            <ul class="list-inside list-disc">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Statistik --}}
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-sm text-slate-500">Total Peminjaman</p>
            <p class="mt-2 text-3xl font-bold text-[#19396c]">{{ $totalPeminjaman }}</p>
        </div>

        <div class="rounded-2xl border border-amber-200 bg-amber-50 p-5 shadow-sm">
            <p class="text-sm text-amber-700">Menunggu Persetujuan</p>
            <p class="mt-2 text-3xl font-bold text-amber-700">{{ $menungguPersetujuan }}</p>
        </div>

        <div class="rounded-2xl border border-blue-200 bg-blue-50 p-5 shadow-sm">
            <p class="text-sm text-blue-700">Sedang Dipinjam</p>
            <p class="mt-2 text-3xl font-bold text-blue-700">{{ $sedangDipinjam }}</p>
        </div>

        <div class="rounded-2xl border border-green-200 bg-green-50 p-5 shadow-sm">
            <p class="text-sm text-green-700">Selesai</p>
            <p class="mt-2 text-3xl font-bold text-green-700">{{ $selesai }}</p>
        </div>
    </div>

    {{-- Filter dan pencarian --}}
    <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
        <form action="{{ route('anggota.riwayat.index') }}" method="GET"
            class="grid grid-cols-1 gap-3 md:grid-cols-3">

            <div class="md:col-span-2">
                <label class="mb-2 block text-sm font-medium text-slate-700">
                    Cari Peminjaman
                </label>
                <input type="text" name="cari" value="{{ request('cari') }}"
                    placeholder="Nomor peminjaman atau judul buku..."
                    class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm focus:border-[#19396c] focus:outline-none focus:ring-2 focus:ring-blue-100">
            </div>

            <div>
                <label class="mb-2 block text-sm font-medium text-slate-700">
                    Filter Status
                </label>
                <select name="status"
                    class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm focus:border-[#19396c] focus:outline-none focus:ring-2 focus:ring-blue-100">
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
                    class="rounded-xl bg-[#19396c] px-5 py-2.5 text-sm font-semibold text-white hover:bg-[#101d3a]">
                    Cari
                </button>

                <a href="{{ route('anggota.riwayat.index') }}"
                    class="rounded-xl border border-slate-300 px-5 py-2.5 text-sm font-semibold text-slate-600 hover:bg-slate-50">
                    Reset
                </a>
            </div>
        </form>
    </div>

    {{-- Daftar transaksi --}}
    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="border-b border-slate-200 px-5 py-4">
            <h2 class="font-bold text-slate-800">Daftar Transaksi Peminjaman</h2>
            <p class="mt-1 text-sm text-slate-500">
                Informasi transaksi dan buku yang pernah kamu ajukan.
            </p>
        </div>

        @forelse($peminjaman as $item)
            @php
                $warnaStatus = match ($item->status) {
                    'Menunggu Persetujuan' => 'bg-amber-100 text-amber-700',
                    'Disetujui' => 'bg-blue-100 text-blue-700',
                    'Sedang Dipinjam' => 'bg-indigo-100 text-indigo-700',
                    'Ditolak' => 'bg-red-100 text-red-700',
                    'Dibatalkan' => 'bg-slate-100 text-slate-600',
                    'Selesai' => 'bg-green-100 text-green-700',
                    default => 'bg-slate-100 text-slate-600',
                };
            @endphp

            <div class="border-b border-slate-100 p-5 last:border-b-0">

                {{-- Informasi transaksi --}}
                <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
                    <div>
                        <p class="text-xs font-medium uppercase tracking-wider text-slate-400">
                            Nomor Peminjaman
                        </p>
                        <p class="mt-1 font-bold text-[#19396c]">
                            {{ $item->nomor_peminjaman }}
                        </p>
                        <p class="mt-1 text-sm text-slate-500">
                            Tanggal pengajuan:
                            {{ $item->tanggal_pengajuan?->format('d M Y') ?? '-' }}
                        </p>
                    </div>

                    <span class="inline-flex w-fit rounded-full px-3 py-1.5 text-xs font-semibold {{ $warnaStatus }}">
                        {{ $item->status }}
                    </span>
                </div>

                {{-- Daftar buku --}}
                <div class="mt-4 rounded-xl bg-slate-50 p-4">
                    <p class="mb-3 text-sm font-semibold text-slate-700">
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

                            <div class="border-b border-slate-200 pb-4 last:border-0 last:pb-0">

                                <div class="flex flex-col gap-2 sm:flex-row sm:items-start sm:justify-between">
                                    <div>
                                        <p class="text-sm font-semibold text-slate-800">
                                            {{ $detail->buku->judul ?? 'Buku tidak tersedia' }}
                                        </p>

                                        <p class="mt-1 text-xs text-slate-500">
                                            Kode Buku: {{ $detail->buku->kode_buku ?? '-' }}
                                        </p>

                                        @if($pengembalian)
                                            <p class="mt-2 text-xs text-slate-500">
                                                Tanggal pengembalian:
                                                {{ $pengembalian->tanggal_pengembalian?->format('d M Y H:i') ?? '-' }}
                                            </p>

                                            <p class="mt-1 text-xs text-slate-500">
                                                Kondisi buku:
                                                <span class="font-semibold {{ $kondisiPerluGanti ? 'text-red-600' : 'text-green-700' }}">
                                                    {{ $pengembalian->kondisi_buku }}
                                                </span>
                                            </p>
                                        @endif
                                    </div>

                                    @if($pengembalian?->denda)
                                        <span class="w-fit rounded-lg bg-amber-50 px-3 py-2 text-xs font-semibold text-amber-700">
                                            Denda:
                                            Rp{{ number_format((float) $pengembalian->denda->jumlah_denda, 0, ',', '.') }}
                                        </span>
                                    @endif
                                </div>

                                {{-- Pilihan penggantian buku --}}
                                @if($kondisiPerluGanti)
                                    <div class="mt-4 rounded-xl border border-amber-200 bg-amber-50 p-4">

                                        <div class="flex items-start gap-2">
                                            <span class="text-lg">⚠️</span>
                                            <div>
                                                <p class="text-sm font-bold text-amber-900">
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
                                            <div class="mt-4 rounded-lg border border-white bg-white p-4">
                                                <p class="text-xs text-slate-500">
                                                    Metode penggantian yang dipilih
                                                </p>

                                                <p class="mt-1 font-bold text-[#19396c]">
                                                    {{ $penggantian->metode_penggantian }}
                                                </p>

                                                <p class="mt-3 text-xs text-slate-500">
                                                    Nilai penggantian
                                                </p>

                                                <p class="mt-1 font-semibold text-slate-800">
                                                    Rp{{ number_format((float) $penggantian->harga_penggantian, 0, ',', '.') }}
                                                </p>

                                                <div class="mt-3">
                                                    <span class="inline-flex rounded-full px-3 py-1 text-xs font-semibold
                                                        {{ $penggantian->status === 'Selesai'
                                                            ? 'bg-green-100 text-green-700'
                                                            : ($penggantian->status === 'Ditolak'
                                                                ? 'bg-red-100 text-red-700'
                                                                : 'bg-amber-100 text-amber-700') }}">
                                                        {{ $penggantian->status }}
                                                    </span>
                                                </div>

                                                @if($penggantian->catatan)
                                                    <div class="mt-3 rounded-lg bg-slate-50 p-3">
                                                        <p class="text-xs font-semibold text-slate-600">
                                                            Catatan Admin
                                                        </p>
                                                        <p class="mt-1 text-xs text-slate-600">
                                                            {{ $penggantian->catatan }}
                                                        </p>
                                                    </div>
                                                @endif

                                                {{-- Status dan proses pembayaran penggantian --}}
                                                @if($penggantian->metode_penggantian === 'Pembayaran')

                                                    @php
                                                        $pembayaranTerakhir = $penggantian->pembayaranPenggantian
                                                            ->sortByDesc('id')
                                                            ->first();
                                                    @endphp

                                                    @if($pembayaranTerakhir)
                                                        <div class="mt-3 rounded-lg bg-slate-50 p-3">
                                                            <p class="text-xs font-semibold text-slate-700">
                                                                Status Pembayaran
                                                            </p>

                                                            <span class="mt-2 inline-flex rounded-full px-3 py-1 text-xs font-semibold
                                                                {{ $pembayaranTerakhir->status === 'Berhasil'
                                                                    ? 'bg-green-100 text-green-700'
                                                                    : ($pembayaranTerakhir->status === 'Ditolak'
                                                                        ? 'bg-red-100 text-red-700'
                                                                        : 'bg-amber-100 text-amber-700') }}">
                                                                {{ $pembayaranTerakhir->status }}
                                                            </span>

                                                            @if($pembayaranTerakhir->catatan)
                                                                <p class="mt-2 text-xs text-slate-600">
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
                                                            class="mt-3 inline-flex w-full items-center justify-center rounded-xl bg-[#19396c] px-5 py-3 text-sm font-semibold text-white hover:bg-[#101d3a]">
                                                            {{ $pembayaranTerakhir ? 'Kirim Ulang Pembayaran' : 'Bayar Penggantian Buku' }}
                                                        </a>
                                                    @elseif($pembayaranTerakhir && $pembayaranTerakhir->status === 'Menunggu Verifikasi')
                                                        <p class="mt-3 text-xs text-amber-700">
                                                            Bukti pembayaran sedang diperiksa oleh Admin. Mohon menunggu verifikasi.
                                                        </p>
                                                   @elseif($pembayaranTerakhir && $pembayaranTerakhir->status === 'Berhasil')
                                                        <p class="mt-3 text-xs font-semibold text-green-700">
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
                                            <div class="mt-4 rounded-lg border border-white bg-white p-4">
                                                <p class="text-xs text-slate-500">
                                                    Harga penggantian buku
                                                </p>

                                                <p class="mt-1 text-lg font-bold text-[#19396c]">
                                                    Rp{{ number_format((float) ($detail->buku->harga_buku ?? 0), 0, ',', '.') }}
                                                </p>

                                                <form action="{{ route('anggota.penggantian.store', $pengembalian->id) }}"
                                                    method="POST"
                                                    onsubmit="return confirm('Apakah kamu yakin dengan pilihan metode penggantian ini? Pilihan tidak dapat diubah setelah dikirim.')">

                                                    @csrf

                                                    <label class="mb-2 mt-4 block text-sm font-semibold text-slate-700">
                                                        Pilih Metode Penggantian
                                                    </label>

                                                    <select name="metode_penggantian" required
                                                        class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm focus:border-[#19396c] focus:outline-none focus:ring-2 focus:ring-blue-100">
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
                                                        class="mt-4 w-full rounded-xl bg-[#19396c] px-5 py-3 text-sm font-semibold text-white transition hover:bg-[#101d3a]">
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

                {{-- Tanggal transaksi --}}
                <div class="mt-4 grid grid-cols-1 gap-3 text-sm sm:grid-cols-3">
                    <div>
                        <p class="text-xs text-slate-400">Tanggal Disetujui</p>
                        <p class="mt-1 font-medium text-slate-700">
                            {{ $item->tanggal_disetujui?->format('d M Y H:i') ?? '-' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs text-slate-400">Tanggal Pengambilan</p>
                        <p class="mt-1 font-medium text-slate-700">
                            {{ $item->tanggal_pengambilan?->format('d M Y H:i') ?? '-' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs text-slate-400">Tanggal Jatuh Tempo</p>
                        <p class="mt-1 font-medium text-slate-700">
                            {{ $item->tanggal_jatuh_tempo?->format('d M Y') ?? '-' }}
                        </p>
                    </div>
                </div>

                {{-- Catatan Admin --}}
                @if($item->catatan_admin)
                    <div class="mt-3 rounded-xl border border-amber-200 bg-amber-50 p-3">
                        <p class="text-xs font-semibold text-amber-800">Catatan Admin</p>
                        <p class="mt-1 text-sm text-amber-700">
                            {{ $item->catatan_admin }}
                        </p>
                    </div>
                @endif

                {{-- Tombol pembatalan --}}
                @if($item->status === 'Menunggu Persetujuan')
                    <div class="mt-4 flex justify-end">
                        <form action="{{ route('anggota.riwayat.batalkan', $item->id) }}"
                            method="POST"
                            onsubmit="return confirm('Apakah kamu yakin ingin membatalkan pengajuan peminjaman ini?')">
                            @csrf
                            @method('PATCH')

                            <button type="submit"
                                class="rounded-xl border border-red-200 bg-red-50 px-5 py-2.5 text-sm font-semibold text-red-700 transition hover:bg-red-100">
                                Batalkan Pengajuan
                            </button>
                        </form>
                    </div>
                @endif

            </div>
        @empty
            <div class="px-5 py-14 text-center">
                <div class="text-4xl">📚</div>
                <h3 class="mt-3 font-bold text-slate-700">
                    Belum Ada Riwayat Peminjaman
                </h3>
                <p class="mt-1 text-sm text-slate-500">
                    Transaksi peminjaman yang kamu ajukan akan tampil di halaman ini.
                </p>
                <a href="{{ route('anggota.katalog.index') }}"
                    class="mt-4 inline-flex rounded-xl bg-[#19396c] px-5 py-2.5 text-sm font-semibold text-white hover:bg-[#101d3a]">
                    Lihat Katalog Buku
                </a>
            </div>
        @endforelse

        {{-- Pagination --}}
        @if($peminjaman->hasPages())
            <div class="border-t border-slate-200 px-5 py-4">
                {{ $peminjaman->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
