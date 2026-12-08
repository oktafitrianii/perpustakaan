
@extends('layouts.app')

@section('content')
<style>
    .loan-page {
        color: #10264d;
    }
    .loan-hero {
        background: linear-gradient(115deg, #091a36 0%, #10264d 55%, #1d477e 100%);
        border: 1px solid rgba(227,189,104,.25);
    }
    .loan-stat {
        background: linear-gradient(145deg, #10264d, #1b4073);
        border: 1px solid rgba(227,189,104,.22);
    }
    .loan-panel {
        background: #fff;
        border: 1px solid #dce6f3;
        box-shadow: 0 8px 24px rgba(16,38,77,.06);
    }
    .loan-label {
        color: #526782;
    }
    .loan-input {
        width: 100%;
        border: 1px solid #cbd8e8;
        border-radius: 11px;
        padding: 11px 14px;
        font-size: 13px;
        color: #10264d;
        background: #f8faff;
    }
    .loan-input:focus {
        outline: none;
        border-color: #2864ad;
        box-shadow: 0 0 0 3px rgba(40,100,173,.12);
    }
    .loan-button {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 10px;
        padding: 10px 16px;
        font-size: 12px;
        font-weight: 700;
        transition: .2s;
    }
    @media(max-width:640px) {
        .loan-hero { padding: 20px !important; }
    }
</style>

<div class="loan-page space-y-6">

    {{-- HEADER --}}
    <div class="loan-hero relative overflow-hidden rounded-2xl p-6 sm:p-8">
        <div class="absolute -right-10 -top-16 h-52 w-52 rounded-full border-[25px] border-white/5"></div>
        <div class="absolute -bottom-20 right-32 h-48 w-48 rounded-full bg-blue-400/10 blur-2xl"></div>

        <div class="relative flex flex-col gap-5 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <p class="text-xs font-bold uppercase tracking-[2px] text-[#e3bd68]">
                    Layanan Anggota
                </p>
                <h1 class="mt-2 text-2xl font-extrabold text-white sm:text-3xl">
                    Peminjaman Saya
                </h1>
                <p class="mt-2 max-w-xl text-sm leading-relaxed text-blue-100">
                    Pantau buku yang telah disetujui Admin dan buku yang sedang kamu pinjam.
                </p>
            </div>

            <a href="{{ route('anggota.riwayat.index') }}"
               class="loan-button w-fit border border-[#e3bd68]/60 bg-[#e3bd68] text-[#10264d] hover:bg-[#f0d38e]">
                Lihat Riwayat Peminjaman
                <span class="ml-2">→</span>
            </a>
        </div>
    </div>

    {{-- STATISTIK --}}
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
        <div class="loan-stat rounded-2xl p-5">
            <div class="flex items-center justify-between">
                <p class="text-sm font-semibold text-blue-100">Total Peminjaman Aktif</p>
                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-white/10 text-xl text-[#e3bd68]">▤</span>
            </div>
            <p class="mt-4 text-3xl font-extrabold text-white">{{ $totalPeminjaman }}</p>
            <p class="mt-1 text-xs text-blue-200">Transaksi peminjaman aktif</p>
        </div>

        <div class="loan-stat rounded-2xl p-5">
            <div class="flex items-center justify-between">
                <p class="text-sm font-semibold text-blue-100">Menunggu Diambil</p>
                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-white/10 text-xl text-[#e3bd68]">◷</span>
            </div>
            <p class="mt-4 text-3xl font-extrabold text-white">{{ $menungguDiambil }}</p>
            <p class="mt-1 text-xs text-blue-200">Peminjaman telah disetujui</p>
        </div>

        <div class="loan-stat rounded-2xl p-5">
            <div class="flex items-center justify-between">
                <p class="text-sm font-semibold text-blue-100">Sedang Dipinjam</p>
                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-white/10 text-xl text-[#e3bd68]">📚</span>
            </div>
            <p class="mt-4 text-3xl font-extrabold text-white">{{ $sedangDipinjam }}</p>
            <p class="mt-1 text-xs text-blue-200">Buku dalam masa peminjaman</p>
        </div>
    </div>

    {{-- PENCARIAN DAN FILTER --}}
    <div class="loan-panel overflow-hidden rounded-2xl">
        <div class="border-b border-[#dce6f3] bg-[#10264d] px-5 py-4">
            <h2 class="font-bold text-white">Pencarian dan Filter</h2>
            <p class="mt-1 text-xs text-blue-200">Temukan transaksi berdasarkan nomor, judul, kode buku, atau status.</p>
        </div>

        <form method="GET" action="{{ route('anggota.peminjaman.index') }}"
              class="grid grid-cols-1 gap-4 p-5 md:grid-cols-3">

            <div class="md:col-span-2">
                <label class="mb-2 block text-xs font-bold text-[#10264d]">
                    Cari Peminjaman
                </label>
                <input type="text" name="cari"
                       value="{{ request('cari') }}"
                       placeholder="Nomor peminjaman, judul, atau kode buku..."
                       class="loan-input">
            </div>

            <div>
                <label class="mb-2 block text-xs font-bold text-[#10264d]">
                    Status Peminjaman
                </label>
                <select name="status" class="loan-input">
                    <option value="">Semua Status</option>
                    <option value="Disetujui" @selected(request('status') === 'Disetujui')>
                        Disetujui - Menunggu Diambil
                    </option>
                    <option value="Sedang Dipinjam" @selected(request('status') === 'Sedang Dipinjam')>
                        Sedang Dipinjam
                    </option>
                </select>
            </div>

            <div class="flex flex-wrap gap-2 md:col-span-3">
                <button type="submit"
                        class="loan-button bg-[#10264d] text-white hover:bg-[#1b4073]">
                    <span class="mr-2">⌕</span> Cari Data
                </button>

                <a href="{{ route('anggota.peminjaman.index') }}"
                   class="loan-button border border-[#cbd8e8] bg-white text-[#526782] hover:bg-[#f2f6fd]">
                    Reset Filter
                </a>
            </div>
        </form>
    </div>

    {{-- DAFTAR PEMINJAMAN --}}
    <div class="loan-panel overflow-hidden rounded-2xl">
        <div class="flex flex-col gap-2 border-b border-[#dce6f3] bg-[#f2f6fd] px-5 py-5 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="font-extrabold text-[#10264d]">Daftar Peminjaman Aktif</h2>
                <p class="mt-1 text-xs text-[#526782]">
                    Daftar transaksi yang sudah disetujui Admin.
                </p>
            </div>
            <span class="w-fit rounded-lg border border-[#e3bd68]/50 bg-[#fff8e8] px-3 py-1.5 text-xs font-bold text-[#876323]">
                {{ $peminjaman->total() }} Transaksi
            </span>
        </div>

        <div class="space-y-4 p-4 sm:p-5">
            @forelse($peminjaman as $item)
                <div class="overflow-hidden rounded-xl border border-[#dce6f3] transition hover:border-[#b6c9e3] hover:shadow-md">

                    <div class="flex flex-col gap-3 bg-[#10264d] p-4 sm:flex-row sm:items-center sm:justify-between">
                        <div>
                            <p class="text-[10px] font-bold uppercase tracking-[1.5px] text-[#e3bd68]">
                                Nomor Peminjaman
                            </p>
                            <p class="mt-1 font-extrabold text-white">
                                {{ $item->nomor_peminjaman }}
                            </p>
                            <p class="mt-1 text-xs text-blue-200">
                                Diajukan {{ $item->created_at->format('d/m/Y H:i') }}
                            </p>
                        </div>

                        @if($item->status === 'Disetujui')
                            <span class="w-fit rounded-full border border-[#e3bd68]/40 bg-[#e3bd68]/15 px-3 py-1.5 text-xs font-bold text-[#f5dfa1]">
                                Menunggu Diambil
                            </span>
                        @elseif($item->status === 'Sedang Dipinjam')
                            <span class="w-fit rounded-full border border-emerald-300/30 bg-emerald-400/15 px-3 py-1.5 text-xs font-bold text-emerald-200">
                                Sedang Dipinjam
                            </span>
                        @endif
                    </div>

                    <div class="p-4">
                        <p class="mb-3 text-xs font-extrabold uppercase tracking-wide text-[#526782]">
                            Buku dalam transaksi
                        </p>

                        <div class="space-y-2">
                            @foreach($item->detailPeminjaman as $detail)
                                <div class="flex items-start gap-3 rounded-xl border border-[#e1e9f4] bg-[#f5f8fd] p-3">
                                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-[#10264d] text-lg text-[#e3bd68]">
                                        ▤
                                    </div>
                                    <div class="min-w-0">
                                        <p class="break-words text-sm font-bold text-[#10264d]">
                                            {{ $detail->buku->judul ?? 'Buku tidak ditemukan' }}
                                        </p>
                                        <p class="mt-1 text-xs text-[#71839b]">
                                            Kode Buku: {{ $detail->buku->kode_buku ?? '-' }}
                                        </p>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            @empty
                <div class="rounded-xl border border-dashed border-[#cbd8e8] bg-[#f5f8fd] px-5 py-12 text-center">
                    <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl bg-[#10264d] text-3xl text-[#e3bd68]">
                        ▤
                    </div>

                    <h3 class="mt-4 font-extrabold text-[#10264d]">
                        Belum Ada Peminjaman Aktif
                    </h3>
                    <p class="mx-auto mt-2 max-w-md text-sm leading-relaxed text-[#71839b]">
                        Peminjaman yang sudah disetujui Admin atau sedang kamu pinjam akan muncul di halaman ini.
                    </p>

                    <a href="{{ route('anggota.katalog.index') }}"
                       class="loan-button mt-5 bg-[#10264d] text-white hover:bg-[#1b4073]">
                        Lihat Katalog Buku
                    </a>
                </div>
            @endforelse
        </div>

        @if($peminjaman->hasPages())
            <div class="border-t border-[#dce6f3] bg-[#f2f6fd] px-5 py-4">
                {{ $peminjaman->links() }}
            </div>
        @endif
    </div>

    <div class="pb-3 text-center text-xs text-[#71839b]">
        Perpustakaan Digital Universitas Prabumulih · Peminjaman Saya
    </div>
</div>
@endsection
