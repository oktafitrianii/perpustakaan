
@extends('layouts.app')

@section('content')
<style>
    .fine-page { color: #172b4d; }
    .fine-hero {
        position: relative; overflow: hidden; border-radius: 24px;
        padding: 30px; color: #fff;
        background: linear-gradient(110deg, rgba(7,25,55,.97), rgba(16,48,91,.88)),
        url('https://s3.ap-southeast-1.amazonaws.com/maukuliah/gallery/021041/Gedung%202%20UNPRA-thumbnail.jpg') center/cover;
        box-shadow: 0 14px 30px rgba(10,31,68,.16);
    }
    .fine-eyebrow { color: #e8c879; font-size: 11px; font-weight: 800; letter-spacing: 2px; text-transform: uppercase; }
    .fine-hero h1 { margin-top: 7px; font-size: clamp(24px,3vw,32px); font-weight: 800; }
    .fine-hero p { margin-top: 8px; color: #d6e2f4; font-size: 13px; line-height: 1.7; }
    .fine-stat {
        position: relative; overflow: hidden; border: 1px solid rgba(255,255,255,.12);
        border-radius: 18px; padding: 21px; color: white;
        background: linear-gradient(140deg,#10264d,#1b477f);
        box-shadow: 0 9px 22px rgba(13,37,75,.12);
    }
    .fine-stat:after { content:""; position:absolute; width:90px; height:90px; right:-28px; bottom:-40px; border:1px solid rgba(232,200,121,.25); border-radius:50%; }
    .fine-stat-label { color:#d2def0; font-size:12px; font-weight:600; }
    .fine-stat-value { margin-top:9px; color:#fff; font-size:25px; font-weight:800; overflow-wrap:anywhere; }
    .fine-stat-note { margin-top:5px; color:#c0d0e6; font-size:11px; }
    .fine-stat-mark { display:flex; width:34px; height:34px; align-items:center; justify-content:center; border-radius:11px; background:rgba(232,200,121,.15); color:#f0d58e; font-size:17px; }
    .fine-panel { overflow:hidden; border:1px solid #dce5f2; border-radius:20px; background:#fff; box-shadow:0 8px 24px rgba(16,38,77,.06); }
    .fine-panel-head { padding:19px 22px; color:#fff; background:linear-gradient(110deg,#10264d,#1b477f); }
    .fine-panel-head h2 { font-size:16px; font-weight:800; }
    .fine-panel-head p { margin-top:4px; color:#d0def1; font-size:12px; }
    .fine-filter-label { display:block; margin-bottom:8px; color:#344b6c; font-size:12px; font-weight:700; }
    .fine-select { width:100%; border:1px solid #cbd7e7; border-radius:11px; background:#f8faff; padding:11px 13px; color:#203858; font-size:13px; outline:none; }
    .fine-select:focus { border-color:#bd9b50; box-shadow:0 0 0 3px rgba(227,189,104,.17); }
    .fine-btn { display:inline-flex; align-items:center; justify-content:center; gap:7px; border-radius:11px; padding:11px 17px; font-size:12px; font-weight:800; transition:.2s; }
    .fine-btn-primary { background:#10264d; color:#fff; }
    .fine-btn-primary:hover { background:#1b477f; }
    .fine-btn-gold { background:#e3bd68; color:#10264d; }
    .fine-btn-gold:hover { background:#f0d58e; }
    .fine-btn-outline { border:1px solid #cbd7e7; background:#fff; color:#405675; }
    .fine-btn-outline:hover { background:#f1f5fb; }
    .fine-table { width:100%; min-width:850px; border-collapse:separate; border-spacing:0; text-align:left; font-size:12px; }
    .fine-table thead { color:#e8d49e; background:#142e58; }
    .fine-table th { padding:15px 17px; font-size:10px; font-weight:800; letter-spacing:.8px; text-transform:uppercase; white-space:nowrap; }
    .fine-table td { padding:16px 17px; border-bottom:1px solid #e8edf5; color:#52647d; vertical-align:middle; }
    .fine-table tbody tr:hover { background:#f5f8fd; }
    .fine-table tbody tr:last-child td { border-bottom:0; }
    .fine-status { display:inline-flex; align-items:center; border-radius:30px; padding:6px 10px; font-size:10px; font-weight:800; white-space:nowrap; }
    .fine-empty { padding:48px 20px; text-align:center; }
    .fine-empty-icon { display:flex; width:58px; height:58px; margin:0 auto 14px; align-items:center; justify-content:center; border:1px solid #e6d5a8; border-radius:18px; background:#fff9e9; color:#9a782f; font-size:25px; }
    @media(max-width:640px) {
        .fine-hero { padding:23px 20px; border-radius:18px; }
        .fine-stat { padding:17px; }
        .fine-stat-value { font-size:22px; }
        .fine-panel-head { padding:17px; }
        .fine-filter-actions { display:flex; width:100%; }
        .fine-filter-actions .fine-btn { flex:1; }
    }
</style>

<div class="fine-page space-y-6">

    <section class="fine-hero">
        <p class="fine-eyebrow">Layanan Anggota · Keuangan</p>
        <h1>Denda Saya</h1>
        <p>Kelola informasi denda keterlambatan dan pantau status pembayaran peminjaman buku kamu.</p>
    </section>

    <section class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <div class="fine-stat">
            <div class="flex items-center justify-between gap-2">
                <p class="fine-stat-label">Total Denda</p>
                <span class="fine-stat-mark">Rp</span>
            </div>
            <h2 class="fine-stat-value">Rp {{ number_format($totalDenda, 0, ',', '.') }}</h2>
            <p class="fine-stat-note">Akumulasi seluruh denda</p>
        </div>

        <div class="fine-stat">
            <div class="flex items-center justify-between gap-2">
                <p class="fine-stat-label">Belum Dibayar</p>
                <span class="fine-stat-mark">!</span>
            </div>
            <h2 class="fine-stat-value">{{ $totalBelumDibayar }}</h2>
            <p class="fine-stat-note">Menunggu pembayaran</p>
        </div>

        <div class="fine-stat">
            <div class="flex items-center justify-between gap-2">
                <p class="fine-stat-label">Menunggu Verifikasi</p>
                <span class="fine-stat-mark">◷</span>
            </div>
            <h2 class="fine-stat-value">{{ $totalMenungguVerifikasi }}</h2>
            <p class="fine-stat-note">Pembayaran sedang diperiksa</p>
        </div>

        <div class="fine-stat">
            <div class="flex items-center justify-between gap-2">
                <p class="fine-stat-label">Sudah Dibayar</p>
                <span class="fine-stat-mark">✓</span>
            </div>
            <h2 class="fine-stat-value">{{ $totalSudahDibayar }}</h2>
            <p class="fine-stat-note">Pembayaran berhasil</p>
        </div>
    </section>

    <section class="fine-panel">
        <div class="fine-panel-head">
            <h2>Filter Denda</h2>
            <p>Temukan catatan denda berdasarkan status pembayaran.</p>
        </div>

        <form action="{{ route('anggota.denda.index') }}" method="GET" class="flex flex-col gap-4 p-5 sm:flex-row sm:items-end">
            <div class="w-full sm:max-w-sm">
                <label for="status_pembayaran" class="fine-filter-label">Status Pembayaran</label>
                <select id="status_pembayaran" name="status_pembayaran" class="fine-select">
                    <option value="">Semua Status</option>
                    <option value="Belum Dibayar" @selected(request('status_pembayaran') == 'Belum Dibayar')>Belum Dibayar</option>
                    <option value="Menunggu Verifikasi" @selected(request('status_pembayaran') == 'Menunggu Verifikasi')>Menunggu Verifikasi</option>
                    <option value="Ditolak" @selected(request('status_pembayaran') == 'Ditolak')>Ditolak</option>
                    <option value="Sudah Dibayar" @selected(request('status_pembayaran') == 'Sudah Dibayar')>Sudah Dibayar</option>
                </select>
            </div>

            <div class="fine-filter-actions flex gap-2">
                <button type="submit" class="fine-btn fine-btn-primary">Terapkan Filter</button>
                <a href="{{ route('anggota.denda.index') }}" class="fine-btn fine-btn-outline">Reset</a>
            </div>
        </form>
    </section>

    <section class="fine-panel">
        <div class="fine-panel-head flex flex-col justify-between gap-2 sm:flex-row sm:items-center">
            <div>
                <h2>Riwayat Denda</h2>
                <p>Daftar denda yang tercatat atas peminjaman buku kamu.</p>
            </div>
            <span class="inline-flex w-fit rounded-full border border-white/20 bg-white/10 px-3 py-1.5 text-xs font-semibold text-white">
                {{ $daftarDenda->total() }} Catatan
            </span>
        </div>

        <div class="w-full overflow-x-auto">
            <table class="fine-table">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nomor Peminjaman</th>
                        <th>Judul Buku</th>
                        <th>Terlambat</th>
                        <th>Jumlah Denda</th>
                        <th>Status</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($daftarDenda as $index => $denda)
                        @php
                            $detail = $denda->pengembalian?->detailPeminjaman;
                            $peminjaman = $detail?->peminjaman;
                            $buku = $detail?->buku;

                            $warnaStatus = match ($denda->status_pembayaran) {
                                'Sudah Dibayar' => 'background:#e5f7ed;color:#187344;',
                                'Menunggu Verifikasi' => 'background:#fff4d8;color:#946515;',
                                'Ditolak' => 'background:#fde8e8;color:#a52d35;',
                                default => 'background:#edf1f6;color:#53647b;',
                            };
                        @endphp
                        <tr>
                            <td class="whitespace-nowrap font-semibold">{{ $daftarDenda->firstItem() + $index }}</td>
                            <td class="whitespace-nowrap font-bold text-[#17345f]">{{ $peminjaman?->nomor_peminjaman ?? '-' }}</td>
                            <td>
                                <p class="font-bold text-[#17345f]">{{ $buku?->judul ?? '-' }}</p>
                                <p class="mt-1 text-[11px] text-slate-400">{{ $buku?->kode_buku ?? '-' }}</p>
                            </td>
                            <td class="whitespace-nowrap">{{ $denda->jumlah_hari }} hari</td>
                            <td class="whitespace-nowrap font-extrabold text-[#17345f]">Rp {{ number_format($denda->jumlah_denda, 0, ',', '.') }}</td>
                            <td>
                                <span class="fine-status" style="{{ $warnaStatus }}">{{ $denda->status_pembayaran }}</span>
                            </td>
                            <td class="text-center">
                                <a href="{{ route('anggota.denda.show', $denda->id) }}" class="fine-btn fine-btn-gold">Detail</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7">
                                <div class="fine-empty">
                                    <div class="fine-empty-icon">✓</div>
                                    <p class="font-extrabold text-[#17345f]">Belum Ada Denda</p>
                                    <p class="mt-2 text-xs leading-6 text-slate-500">Saat ini kamu tidak memiliki catatan denda keterlambatan pengembalian buku.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($daftarDenda->hasPages())
            <div class="border-t border-slate-200 bg-[#f7f9fd] px-5 py-4">
                {{ $daftarDenda->links() }}
            </div>
        @endif
    </section>
</div>
@endsection