
@extends('layouts.app')

@section('content')
<style>
    .cart-page {
        color: #10264d;
    }

    /* HERO */
    .cart-hero {
        position: relative;
        min-height: 235px;
        overflow: hidden;
        display: flex;
        align-items: center;
        border: 1px solid rgba(227, 189, 104, .4);
        border-radius: 22px;
        padding: 30px;
        background:
            linear-gradient(90deg, rgba(7, 23, 49, .97) 0%, rgba(13, 42, 82, .88) 58%, rgba(13, 42, 82, .55) 100%),
            url('https://s3.ap-southeast-1.amazonaws.com/maukuliah/gallery/021041/Gedung%202%20UNPRA-thumbnail.jpg') center 45%/cover;
        box-shadow: 0 12px 28px rgba(9, 26, 54, .18);
    }

    .cart-hero::after {
        content: "";
        position: absolute;
        width: 230px;
        height: 230px;
        right: -55px;
        bottom: -120px;
        border: 1px solid rgba(245, 223, 161, .4);
        border-radius: 50%;
        box-shadow: 0 0 0 25px rgba(245, 223, 161, .05),
                    0 0 0 50px rgba(245, 223, 161, .04);
    }

    /* STATISTIK */
    .cart-stat {
        position: relative;
        overflow: hidden;
        min-height: 132px;
        border: 1px solid rgba(227, 189, 104, .3);
        border-radius: 18px;
        padding: 20px;
        color: white;
        background: linear-gradient(130deg, #091a36, #173b70);
        box-shadow: 0 8px 22px rgba(9, 26, 54, .13);
    }

    .cart-stat::after {
        content: "";
        position: absolute;
        width: 115px;
        height: 115px;
        right: -40px;
        top: -42px;
        border: 1px solid rgba(245, 223, 161, .2);
        border-radius: 50%;
        box-shadow: 0 0 0 15px rgba(245, 223, 161, .04);
    }

    /* PANEL */
    .cart-panel {
        overflow: hidden;
        border: 1px solid #cbd9ed;
        border-radius: 20px;
        background: #eaf1fc;
        box-shadow: 0 9px 25px rgba(16, 38, 77, .08);
    }

    .cart-panel-heading {
        padding: 20px 23px;
        color: white;
        background: linear-gradient(110deg, #091a36, #183d73);
        border-bottom: 2px solid #e3bd68;
    }

    /* ITEM BUKU */
    .cart-book {
        display: grid;
        grid-template-columns: 112px minmax(0, 1fr) 112px;
        align-items: center;
        gap: 20px;
        padding: 22px;
        border-bottom: 1px solid #cfdbec;
        background: linear-gradient(110deg, #f6f9ff, #e7effb);
        transition: background .2s ease;
    }

    .cart-book:last-child {
        border-bottom: 0;
    }

    .cart-book:hover {
        background: #fff;
    }

    .cart-cover {
        width: 112px;
        height: 150px;
        overflow: hidden;
        border: 2px solid #d8b96e;
        border-radius: 11px;
        background: #10264d;
        box-shadow: 0 7px 15px rgba(16, 38, 77, .19);
    }

    .cart-cover img,
    .cart-cover svg {
        display: block;
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .cart-book-info {
        min-width: 0;
        color: #10264d;
    }

    .cart-book-title {
        overflow-wrap: anywhere;
        font-size: 16px;
        font-weight: 900;
        line-height: 1.45;
        color: #10264d;
    }

    .cart-meta {
        display: flex;
        flex-wrap: wrap;
        gap: 7px 16px;
        margin-top: 11px;
        color: #526581;
        font-size: 12px;
    }

    .cart-meta strong {
        color: #183d73;
    }

    .cart-status {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        border-radius: 30px;
        padding: 6px 10px;
        font-size: 10px;
        font-weight: 900;
    }

    .cart-status-available {
        border: 1px solid #a7dfc0;
        color: #167348;
        background: #e4f8ec;
    }

    .cart-status-unavailable {
        border: 1px solid #f0b7b7;
        color: #a52d3b;
        background: #fff0f0;
    }

    .cart-stock {
        display: inline-flex;
        border: 1px solid #c6d7ee;
        border-radius: 8px;
        padding: 6px 9px;
        color: #183d73;
        background: #eaf2ff;
        font-size: 10px;
        font-weight: 800;
    }

    .cart-delete {
        width: 100%;
        border: 1px solid #e8b8bd;
        border-radius: 9px;
        padding: 9px 10px;
        color: #a52d3b;
        background: #fff1f1;
        font-size: 11px;
        font-weight: 800;
        transition: .2s;
    }

    .cart-delete:hover {
        color: white;
        background: #a52d3b;
    }

    /* INFORMASI DAN PENGAJUAN */
    .cart-info-box {
        border: 1px solid rgba(227, 189, 104, .65);
        border-radius: 13px;
        padding: 16px;
        color: white;
        background: linear-gradient(115deg, #10264d, #183d73);
    }

    .cart-submit {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 9px;
        border: 1px solid #d5ad55;
        border-radius: 10px;
        padding: 11px 20px;
        color: #10264d;
        background: linear-gradient(110deg, #f5dfa1, #e3bd68);
        font-size: 12px;
        font-weight: 900;
        box-shadow: 0 5px 12px rgba(16, 38, 77, .12);
        transition: .2s;
    }

    .cart-submit:hover {
        background: #f8e8bd;
        transform: translateY(-1px);
    }

    .cart-alert {
        border-radius: 12px;
        padding: 13px 16px;
        font-size: 13px;
    }

    .cart-empty {
        padding: 55px 20px;
        text-align: center;
        background: linear-gradient(130deg, #f7faff, #e4edf9);
    }

    @media (max-width: 760px) {
        .cart-book {
            grid-template-columns: 92px minmax(0, 1fr);
            gap: 15px;
            padding: 17px;
        }

        .cart-cover {
            width: 92px;
            height: 126px;
        }

        .cart-book-actions {
            grid-column: 2;
            width: 100%;
        }

        .cart-delete {
            width: auto;
            min-width: 105px;
        }
    }

    @media (max-width: 480px) {
        .cart-hero {
            min-height: 210px;
            padding: 21px;
            background-position: center;
        }

        .cart-book {
            grid-template-columns: 78px minmax(0, 1fr);
            gap: 12px;
            padding: 14px;
        }

        .cart-cover {
            width: 78px;
            height: 110px;
        }

        .cart-book-title {
            font-size: 14px;
        }

        .cart-meta {
            display: block;
            font-size: 11px;
        }

        .cart-meta p {
            margin-top: 4px;
        }

        .cart-book-actions {
            grid-column: 1 / -1;
        }

        .cart-delete {
            width: 100%;
        }
    }
</style>

<div class="cart-page space-y-6">

    {{-- HERO GEDUNG KAMPUS --}}
    <section class="cart-hero">
        <div class="relative z-10 max-w-2xl">
            <p class="text-[11px] font-extrabold uppercase tracking-[2.5px] text-[#f5dfa1]">
                Perpustakaan Digital Universitas Prabumulih
            </p>

            <h1 class="mt-3 text-2xl font-extrabold leading-tight text-white sm:text-3xl">
                Keranjang Peminjaman
            </h1>

            <p class="mt-3 max-w-xl text-sm leading-relaxed text-blue-100">
                Kelola buku pilihanmu sebelum mengajukan peminjaman.
                Pastikan setiap koleksi yang kamu pilih masih tersedia.
            </p>

            <div class="mt-5 flex flex-wrap items-center gap-2 text-[11px] font-bold text-[#f5dfa1]">
                <span class="rounded-lg border border-[#e3bd68]/50 bg-white/10 px-3 py-2">
                    Koleksi Buku Pilihan
                </span>
                <span class="rounded-lg border border-[#e3bd68]/50 bg-white/10 px-3 py-2">
                    Layanan Anggota
                </span>
            </div>
        </div>
    </section>

    {{-- NOTIFIKASI --}}
    @if (session('success'))
        <div class="cart-alert border border-green-300 bg-green-50 font-semibold text-green-800">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="cart-alert border border-red-300 bg-red-50 font-semibold text-red-800">
            {{ session('error') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="cart-alert border border-red-300 bg-red-50 text-red-800">
            <p class="font-extrabold">Periksa kembali data berikut:</p>
            <ul class="mt-2 list-inside list-disc">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- KARTU RINGKASAN --}}
    <section class="grid grid-cols-1 gap-4 sm:grid-cols-2">

        <div class="cart-stat">
            <div class="relative z-10 flex items-center justify-between gap-3">
                <div>
                    <p class="text-[11px] font-extrabold uppercase tracking-wider text-blue-200">
                        Jumlah Judul Buku
                    </p>
                    <h2 class="mt-2 text-3xl font-black text-white">
                        {{ $keranjang->count() }}
                    </h2>
                    <p class="mt-1 text-[11px] text-blue-200">
                        Buku di dalam keranjang
                    </p>
                </div>
                <div class="flex h-12 w-12 items-center justify-center rounded-xl border border-[#e3bd68]/50 bg-white/10 text-2xl">
                    📚
                </div>
            </div>
            <div class="relative z-10 mt-4 h-1 w-14 rounded-full bg-[#e3bd68]"></div>
        </div>

        <div class="cart-stat">
            <div class="relative z-10 flex items-center justify-between gap-3">
                <div>
                    <p class="text-[11px] font-extrabold uppercase tracking-wider text-blue-200">
                        Buku Siap Diajukan
                    </p>
                    <h2 class="mt-2 text-3xl font-black text-white">
                        {{ $keranjang->filter(function ($item) {
                            return $item->buku
                                && $item->buku->status === 'Aktif'
                                && ($item->buku->stok - $item->buku->stok_direservasi) > 0;
                        })->count() }}
                    </h2>
                    <p class="mt-1 text-[11px] text-blue-200">
                        Berdasarkan stok yang tersedia
                    </p>
                </div>
                <div class="flex h-12 w-12 items-center justify-center rounded-xl border border-[#e3bd68]/50 bg-white/10 text-2xl">
                    ✓
                </div>
            </div>
            <div class="relative z-10 mt-4 h-1 w-14 rounded-full bg-[#e3bd68]"></div>
        </div>

    </section>

    {{-- PANEL DAFTAR BUKU --}}
    <section class="cart-panel">

        <div class="cart-panel-heading flex flex-wrap items-center justify-between gap-3">
            <div>
                <p class="text-[10px] font-extrabold uppercase tracking-[2px] text-[#f5dfa1]">
                    Daftar Pilihan
                </p>
                <h2 class="mt-1 text-lg font-extrabold text-white">
                    Buku dalam Keranjang
                </h2>
                <p class="mt-1 text-xs text-blue-100">
                    Periksa sampul, informasi, dan stok buku.
                </p>
            </div>

            <div class="rounded-xl border border-[#e3bd68]/40 bg-white/10 px-4 py-2 text-center">
                <p class="text-[10px] font-semibold text-blue-100">Total Buku</p>
                <p class="text-xl font-black text-[#f5dfa1]">
                    {{ $keranjang->count() }}
                </p>
            </div>
        </div>

        @forelse ($keranjang as $item)
            @php
                $buku = $item->buku;

                $stokTersedia = $buku
                    ? max(0, $buku->stok - $buku->stok_direservasi)
                    : 0;

                $bisaDipinjam = $buku
                    && $buku->status === 'Aktif'
                    && $stokTersedia > 0;
            @endphp

            <article class="cart-book">

                {{-- FOTO / SAMPUL BUKU --}}
                <div class="cart-cover">
                    @if ($buku)
                        @include('admin.buku.partials.sampul', [
                            'bukuSampul' => $buku,
                            'kelasSampul' => 'h-full w-full'
                        ])
                    @else
                        <div class="flex h-full flex-col items-center justify-center px-2 text-center text-[10px] text-blue-100">
                            <span class="text-2xl">📖</span>
                            <span class="mt-2">Sampul tidak tersedia</span>
                        </div>
                    @endif
                </div>

                {{-- DETAIL BUKU --}}
                <div class="cart-book-info">
                    @if ($buku)
                        <p class="text-[9px] font-extrabold uppercase tracking-[1.8px] text-[#a17b35]">
                            Koleksi Perpustakaan
                        </p>

                        <h3 class="cart-book-title mt-1">
                            {{ $buku->judul }}
                        </h3>

                        <div class="cart-meta">
                            <p><strong>Penulis:</strong> {{ $buku->penulis ?: '-' }}</p>
                            <p><strong>Kategori:</strong> {{ $buku->kategori->nama_kategori ?? '-' }}</p>
                            <p><strong>Kode:</strong> {{ $buku->kode_buku }}</p>
                        </div>

                        <div class="mt-3 flex flex-wrap items-center gap-2">
                            <span class="cart-stock">
                                Stok tersedia: {{ $stokTersedia }}
                            </span>

                            @if ($bisaDipinjam)
                                <span class="cart-status cart-status-available">
                                    <span>●</span> Tersedia
                                </span>
                            @elseif ($buku->status !== 'Aktif')
                                <span class="cart-status cart-status-unavailable">
                                    <span>●</span> Buku Tidak Aktif
                                </span>
                            @else
                                <span class="cart-status cart-status-unavailable">
                                    <span>●</span> Stok Habis
                                </span>
                            @endif
                        </div>
                    @else
                        <h3 class="font-extrabold text-red-700">
                            Data buku tidak ditemukan
                        </h3>
                        <p class="mt-2 text-xs text-slate-600">
                            Buku ini tidak dapat diajukan. Silakan hapus dari keranjang.
                        </p>
                    @endif
                </div>

                {{-- TOMBOL HAPUS --}}
                <div class="cart-book-actions">
                    <form
                        action="{{ route('anggota.keranjang.destroy', $item->id) }}"
                        method="POST"
                        onsubmit="return confirm('Yakin ingin menghapus buku ini dari keranjang?')"
                    >
                        @csrf
                        @method('DELETE')

                        <button type="submit" class="cart-delete">
                            Hapus Buku
                        </button>
                    </form>
                </div>

            </article>

        @empty
            <div class="cart-empty">
                <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl border border-[#d8b96e] bg-[#10264d] text-3xl text-white">
                    🛒
                </div>

                <h3 class="mt-4 text-lg font-extrabold text-[#10264d]">
                    Keranjang Masih Kosong
                </h3>

                <p class="mx-auto mt-2 max-w-md text-sm leading-relaxed text-slate-600">
                    Kamu belum menambahkan buku ke keranjang peminjaman.
                    Jelajahi katalog untuk menemukan buku yang ingin kamu baca.
                </p>

                @if (Route::has('anggota.katalog.index'))
                    <a
                        href="{{ route('anggota.katalog.index') }}"
                        class="mt-5 inline-flex rounded-lg border border-[#e3bd68] bg-[#10264d] px-5 py-2.5 text-xs font-extrabold text-white transition hover:bg-[#183d73]"
                    >
                        Jelajahi Katalog Buku
                    </a>
                @endif
            </div>
        @endforelse

        {{-- INFORMASI PENGAJUAN --}}
        @if ($keranjang->isNotEmpty())
            <div class="border-t border-[#cbd9ed] bg-[#dce8f8] p-5 sm:p-6">

                <div class="cart-info-box">
                    <div class="flex items-start gap-3">
                        <span class="text-xl">ℹ️</span>
                        <div>
                            <p class="text-sm font-extrabold text-[#f5dfa1]">
                                Informasi Pengajuan Peminjaman
                            </p>
                            <p class="mt-1 text-xs leading-relaxed text-blue-100">
                                Ketersediaan buku akan diperiksa kembali ketika kamu mengajukan peminjaman.
                                Jika stok sudah habis, buku tersebut harus dihapus dari keranjang
                                sebelum pengajuan dapat dilakukan.
                            </p>
                        </div>
                    </div>
                </div>

                <div class="mt-5 flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
                    <p class="text-[11px] leading-relaxed text-slate-600">
                        Pastikan buku pilihanmu sudah sesuai sebelum mengajukan peminjaman.
                    </p>

                    <form
                        action="{{ route('anggota.peminjaman.ajukan') }}"
                        method="POST"
                        onsubmit="return confirm('Apakah kamu yakin ingin mengajukan peminjaman buku ini?')"
                    >
                        @csrf

                        <button type="submit" class="cart-submit">
                            Ajukan Peminjaman <span>→</span>
                        </button>
                    </form>
                </div>

            </div>
        @endif

    </section>

    <div class="pb-3 text-center text-[11px] font-medium text-slate-500">
        Perpustakaan Digital Universitas Prabumulih · Keranjang Peminjaman
    </div>

</div>
@endsection
