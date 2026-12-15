
@extends('layouts.app')

@section('content')
<style>
    .fine-detail-page { color:#172b4d; }
    .fd-hero {
        position:relative; overflow:hidden; border-radius:23px; padding:27px;
        color:#fff;
        background:linear-gradient(110deg,rgba(7,25,55,.97),rgba(16,48,91,.88)),
        url('https://s3.ap-southeast-1.amazonaws.com/maukuliah/gallery/021041/Gedung%202%20UNPRA-thumbnail.jpg') center/cover;
        box-shadow:0 12px 28px rgba(10,31,68,.15);
    }
    .fd-eyebrow { color:#e8c879; font-size:11px; font-weight:800; letter-spacing:2px; text-transform:uppercase; }
    .fd-hero h1 { margin-top:7px; font-size:27px; font-weight:800; }
    .fd-hero p { margin-top:7px; color:#d6e2f4; font-size:13px; line-height:1.7; }
    .fd-back { display:inline-flex; align-items:center; justify-content:center; border:1px solid rgba(255,255,255,.3); border-radius:11px; padding:10px 16px; color:#fff; font-size:12px; font-weight:800; transition:.2s; }
    .fd-back:hover { background:rgba(255,255,255,.12); }
    .fd-stat { border:1px solid rgba(255,255,255,.12); border-radius:17px; padding:20px; color:white; background:linear-gradient(140deg,#10264d,#1b477f); box-shadow:0 8px 20px rgba(13,37,75,.1); }
    .fd-stat-label { color:#d2def0; font-size:12px; font-weight:600; }
    .fd-stat-value { margin-top:10px; color:#fff; font-size:24px; font-weight:800; overflow-wrap:anywhere; }
    .fd-panel { overflow:hidden; border:1px solid #dce5f2; border-radius:19px; background:#fff; box-shadow:0 8px 22px rgba(16,38,77,.055); }
    .fd-panel-head { padding:17px 21px; color:#fff; background:linear-gradient(110deg,#10264d,#1b477f); }
    .fd-panel-head h2 { font-size:15px; font-weight:800; }
    .fd-panel-head p { margin-top:4px; color:#d0def1; font-size:11px; }
    .fd-info { padding:20px 22px; }
    .fd-info-row { display:flex; justify-content:space-between; gap:20px; padding:13px 0; border-bottom:1px solid #edf1f6; font-size:12px; }
    .fd-info-row:last-child { border-bottom:0; }
    .fd-info-label { color:#71819a; }
    .fd-info-value { color:#1a355e; font-weight:800; text-align:right; overflow-wrap:anywhere; }
    .fd-total { margin-top:18px; border:1px solid #e6d5a8; border-radius:15px; padding:17px; background:linear-gradient(110deg,#fff9e9,#fffdf7); }
    .fd-total-label { color:#80652f; font-size:12px; font-weight:700; }
    .fd-total-value { margin-top:5px; color:#10264d; font-size:25px; font-weight:900; }
    .fd-status { display:inline-flex; border-radius:30px; padding:7px 12px; font-size:11px; font-weight:800; white-space:nowrap; }
    .fd-table { width:100%; min-width:680px; border-collapse:separate; border-spacing:0; text-align:left; font-size:12px; }
    .fd-table thead { color:#e8d49e; background:#142e58; }
    .fd-table th { padding:14px 17px; font-size:10px; font-weight:800; letter-spacing:.8px; text-transform:uppercase; white-space:nowrap; }
    .fd-table td { padding:15px 17px; border-bottom:1px solid #e8edf5; color:#52647d; vertical-align:middle; }
    .fd-table tbody tr:last-child td { border-bottom:0; }
    .fd-empty { padding:30px 15px; text-align:center; color:#71819a; font-size:12px; }

    .fd-payment-info {
        border:1px solid #dce6f4; border-radius:14px;
        padding:15px 17px; background:#f2f6fd;
        color:#405674; font-size:12px; line-height:1.8;
    }
    .fd-payment-info strong { color:#17345f; }
    .fd-form-label {
        display:block; margin-bottom:8px; color:#29466e;
        font-size:12px; font-weight:800;
    }
    .fd-form-control {
        display:block; width:100%; border:1px solid #ccd8e8;
        border-radius:11px; padding:12px 14px;
        color:#17345f; background:#fff; font-size:12px;
        outline:none; transition:.2s;
    }
    .fd-form-control:focus {
        border-color:#2864ad;
        box-shadow:0 0 0 3px rgba(40,100,173,.12);
    }
    .fd-form-hint { margin-top:7px; color:#7a8ba3; font-size:11px; line-height:1.6; }
    .fd-form-error { margin-top:6px; color:#b42332; font-size:11px; font-weight:700; }
    .fd-pay-button {
        display:inline-flex; justify-content:center; align-items:center;
        width:100%; border:0; border-radius:12px; padding:14px 20px;
        color:#fff; background:linear-gradient(110deg,#10264d,#24599a);
        font-size:12px; font-weight:900; cursor:pointer;
        box-shadow:0 7px 17px rgba(16,38,77,.18); transition:.2s;
    }
    .fd-pay-button:hover { transform:translateY(-1px); filter:brightness(1.1); }
    .fd-alert {
        border-radius:13px; padding:14px 17px;
        font-size:12px; line-height:1.7;
    }
    .fd-alert-success { border:1px solid #b8e4ca; background:#eaf8ef; color:#17643b; }
    .fd-alert-error { border:1px solid #f0c4c4; background:#fff0f0; color:#a52d35; }
    .fd-alert-warning { border:1px solid #ead7a7; background:#fff8e7; color:#85621c; }
    .fd-receipt-link { color:#24599a; font-size:11px; font-weight:800; text-decoration:underline; }

    @media(max-width:640px) {
        .fd-hero { padding:22px 19px; }
        .fd-hero h1 { font-size:24px; }
        .fd-info { padding:15px 17px; }
        .fd-info-row { flex-direction:column; gap:5px; }
        .fd-info-value { text-align:left; }
        .fd-total-value { font-size:22px; }
    }
</style>

@php
    $pengembalian = $denda->pengembalian;
    $detail = $pengembalian?->detailPeminjaman;
    $peminjaman = $detail?->peminjaman;
    $buku = $detail?->buku;

    $status = $denda->status_pembayaran;

    $pembayaranList = $denda->pembayaran ?? collect();
    $pembayaranTerakhir = $pembayaranList->sortByDesc('created_at')->first();

    $adaPembayaranMenunggu = $pembayaranList->contains(
        fn ($item) => $item->status === 'Menunggu Verifikasi'
    );

    $adaPembayaranBerhasil = $pembayaranList->contains(
        fn ($item) => $item->status === 'Berhasil'
    );

    $bolehBayar = in_array($status, ['Belum Dibayar', 'Ditolak'])
        && !$adaPembayaranMenunggu
        && !$adaPembayaranBerhasil;

    $warnaStatus = match ($status) {
        'Sudah Dibayar' => 'background:#e5f7ed;color:#187344;',
        'Menunggu Verifikasi' => 'background:#fff4d8;color:#946515;',
        'Ditolak' => 'background:#fde8e8;color:#a52d35;',
        default => 'background:#edf1f6;color:#53647b;',
    };
@endphp

<div class="fine-detail-page space-y-6">

    <section class="fd-hero">
        <div class="flex flex-col justify-between gap-5 sm:flex-row sm:items-center">
            <div>
                <p class="fd-eyebrow">Layanan Anggota · Keuangan</p>
                <h1>Detail Denda</h1>
                <p>Informasi lengkap denda keterlambatan dan riwayat pembayaran kamu.</p>
            </div>
            <a href="{{ route('anggota.denda.index') }}" class="fd-back">← Kembali ke Denda</a>
        </div>
    </section>

    @if (session('success'))
        <div class="fd-alert fd-alert-success">{{ session('success') }}</div>
    @endif

    @if (session('error'))
        <div class="fd-alert fd-alert-error">{{ session('error') }}</div>
    @endif

    @if ($errors->any())
        <div class="fd-alert fd-alert-error">
            <strong>Pengiriman pembayaran belum berhasil.</strong>
            <ul class="mt-2 list-disc pl-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <section class="grid grid-cols-1 gap-4 md:grid-cols-3">
        <div class="fd-stat">
            <p class="fd-stat-label">Total Denda</p>
            <h2 class="fd-stat-value">Rp {{ number_format($denda->jumlah_denda, 0, ',', '.') }}</h2>
        </div>

        <div class="fd-stat">
            <p class="fd-stat-label">Keterlambatan</p>
            <h2 class="fd-stat-value">{{ $denda->jumlah_hari }} Hari</h2>
        </div>

        <div class="fd-stat">
            <p class="fd-stat-label">Status Pembayaran</p>
            <div class="mt-4">
                <span class="fd-status" style="{{ $warnaStatus }}">{{ $status }}</span>
            </div>
        </div>
    </section>

    <section class="fd-panel">
        <div class="fd-panel-head">
            <h2>Informasi Peminjaman</h2>
            <p>Data transaksi dan buku yang dikenakan denda.</p>
        </div>

        <div class="fd-info">
            <div class="fd-info-row">
                <span class="fd-info-label">Nomor Peminjaman</span>
                <span class="fd-info-value">{{ $peminjaman?->nomor_peminjaman ?? '-' }}</span>
            </div>
            <div class="fd-info-row">
                <span class="fd-info-label">Judul Buku</span>
                <span class="fd-info-value">{{ $buku?->judul ?? '-' }}</span>
            </div>
            <div class="fd-info-row">
                <span class="fd-info-label">Kode Buku</span>
                <span class="fd-info-value">{{ $buku?->kode_buku ?? '-' }}</span>
            </div>
            <div class="fd-info-row">
                <span class="fd-info-label">Tanggal Pengembalian</span>
                <span class="fd-info-value">{{ $pengembalian?->tanggal_pengembalian?->format('d-m-Y H:i') ?? '-' }}</span>
            </div>
            <div class="fd-info-row">
                <span class="fd-info-label">Kondisi Buku</span>
                <span class="fd-info-value">{{ $pengembalian?->kondisi_buku ?? '-' }}</span>
            </div>
        </div>
    </section>

    <section class="fd-panel">
        <div class="fd-panel-head">
            <h2>Rincian Perhitungan Denda</h2>
            <p>Perincian jumlah hari keterlambatan dan tarif denda.</p>
        </div>

        <div class="fd-info">
            <div class="fd-info-row">
                <span class="fd-info-label">Jumlah Hari Terlambat</span>
                <span class="fd-info-value">{{ $denda->jumlah_hari }} hari</span>
            </div>
            <div class="fd-info-row">
                <span class="fd-info-label">Tarif per Hari</span>
                <span class="fd-info-value">Rp {{ number_format($denda->tarif_per_hari, 0, ',', '.') }}</span>
            </div>

            <div class="fd-total">
                <p class="fd-total-label">Total yang Harus Dibayar</p>
                <p class="fd-total-value">Rp {{ number_format($denda->jumlah_denda, 0, ',', '.') }}</p>
            </div>
        </div>
    </section>

    {{-- FORM PEMBAYARAN DENDA --}}
    @if ($bolehBayar)
        <section class="fd-panel">
            <div class="fd-panel-head">
                <h2>{{ $status === 'Ditolak' ? 'Kirim Ulang Bukti Pembayaran' : 'Pembayaran Denda' }}</h2>
                <p>Bayar denda melalui transfer bank dan unggah bukti pembayaran.</p>
            </div>

            <div class="fd-info space-y-5">

                @if ($status === 'Ditolak' && $pembayaranTerakhir)
                    <div class="fd-alert fd-alert-error">
                        <strong>Pembayaran sebelumnya ditolak.</strong>
                        @if ($pembayaranTerakhir->catatan)
                            <p class="mt-1">Catatan Admin: {{ $pembayaranTerakhir->catatan }}</p>
                        @else
                            <p class="mt-1">Silakan periksa kembali bukti pembayaran dan kirim ulang.</p>
                        @endif
                    </div>
                @endif

                <div class="fd-payment-info">
                    <strong>Informasi pembayaran:</strong><br>
                    - Pembayaran denda dilakukan secara penuh, tidak dapat dicicil.<br>
                    - Transfer hanya ke rekening bank yang tersedia di bawah.<br>
                    - Unggah bukti transfer yang jelas dan dapat dibaca.<br>
                    - Pembayaran akan diperiksa oleh Admin sebelum dinyatakan lunas.
                </div>

                @if ($rekeningBank->isEmpty())
                    <div class="fd-alert fd-alert-warning">
                        Belum ada rekening bank aktif yang tersedia. Silakan hubungi Admin Perpustakaan untuk informasi pembayaran.
                    </div>
                @else
                    <form
                        action="{{ route('anggota.denda.bayar', $denda->id) }}"
                        method="POST"
                        enctype="multipart/form-data"
                        class="space-y-5"
                    >
                        @csrf

                        <div>
                            <label for="rekening_bank_id" class="fd-form-label">Pilih Rekening Tujuan</label>
                            <select
                                name="rekening_bank_id"
                                id="rekening_bank_id"
                                class="fd-form-control"
                                required
                            >
                                <option value="">-- Pilih rekening bank --</option>
                                @foreach ($rekeningBank as $rekening)
                                    <option
                                        value="{{ $rekening->id }}"
                                        {{ old('rekening_bank_id') == $rekening->id ? 'selected' : '' }}
                                    >
                                        {{ $rekening->nama_bank }} -
                                        {{ $rekening->nomor_rekening }} -
                                        a.n. {{ $rekening->atas_nama }}
                                    </option>
                                @endforeach
                            </select>
                            @error('rekening_bank_id')
                                <p class="fd-form-error">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="fd-form-label">Jumlah yang Harus Dibayar</label>
                            <div class="fd-total mt-0">
                                <p class="fd-total-value">
                                    Rp {{ number_format($denda->jumlah_denda, 0, ',', '.') }}
                                </p>
                                <p class="fd-form-hint">
                                    Jumlah pembayaran ditentukan otomatis oleh sistem.
                                </p>
                            </div>
                        </div>

                        <div>
                            <label for="bukti_transfer" class="fd-form-label">Upload Bukti Transfer</label>
                            <input
                                type="file"
                                name="bukti_transfer"
                                id="bukti_transfer"
                                class="fd-form-control"
                                accept=".jpg,.jpeg,.png,.pdf"
                                required
                            >
                            <p class="fd-form-hint">
                                Format yang diperbolehkan: JPG, JPEG, PNG, atau PDF. Maksimal 2 MB.
                            </p>
                            @error('bukti_transfer')
                                <p class="fd-form-error">{{ $message }}</p>
                            @enderror
                        </div>

                        <button type="submit" class="fd-pay-button">
                            {{ $status === 'Ditolak' ? 'Kirim Ulang Bukti Pembayaran' : 'Kirim Bukti Pembayaran' }}
                        </button>
                    </form>
                @endif
            </div>
        </section>
    @elseif ($status === 'Menunggu Verifikasi' || $adaPembayaranMenunggu)
        <section class="fd-panel">
            <div class="fd-info">
                <div class="fd-alert fd-alert-warning">
                    <strong>Pembayaran sedang menunggu verifikasi Admin.</strong>
                    <p class="mt-1">
                        Bukti transfer sudah dikirim. Silakan tunggu pemeriksaan dari Admin.
                        Kamu belum perlu mengirim pembayaran ulang.
                    </p>
                </div>
            </div>
        </section>
    @elseif ($status === 'Sudah Dibayar' || $adaPembayaranBerhasil)
        <section class="fd-panel">
            <div class="fd-info">
                <div class="fd-alert fd-alert-success">
                    <strong>Denda sudah lunas.</strong>
                    <p class="mt-1">
                        Pembayaran denda ini telah berhasil diverifikasi. Terima kasih telah menyelesaikan kewajiban pembayaran.
                    </p>
                </div>
            </div>
        </section>
    @endif

    {{-- RIWAYAT PEMBAYARAN --}}
    <section class="fd-panel">
        <div class="fd-panel-head">
            <h2>Riwayat Pembayaran</h2>
            <p>Daftar pembayaran denda yang pernah dilakukan.</p>
        </div>

        <div class="overflow-x-auto">
            <table class="fd-table">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Tanggal</th>
                        <th>Metode</th>
                        <th>Jumlah</th>
                        <th>Status</th>
                        <th>Bukti</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($pembayaranList->sortByDesc('created_at') as $index => $pembayaran)
                        @php
                            $warnaPembayaran = match ($pembayaran->status) {
                                'Berhasil' => 'background:#e5f7ed;color:#187344;',
                                'Menunggu Verifikasi' => 'background:#fff4d8;color:#946515;',
                                'Ditolak' => 'background:#fde8e8;color:#a52d35;',
                                default => 'background:#edf1f6;color:#53647b;',
                            };
                        @endphp
                        <tr>
                            <td class="font-semibold">{{ $index + 1 }}</td>
                            <td class="whitespace-nowrap">{{ $pembayaran->tanggal_pembayaran?->format('d-m-Y H:i') ?? '-' }}</td>
                            <td>{{ $pembayaran->metode_pembayaran }}</td>
                            <td class="whitespace-nowrap font-extrabold text-[#17345f]">
                                Rp {{ number_format($pembayaran->jumlah_bayar, 0, ',', '.') }}
                            </td>
                            <td>
                                <span class="fd-status" style="{{ $warnaPembayaran }}">
                                    {{ $pembayaran->status }}
                                </span>
                                @if ($pembayaran->status === 'Ditolak' && $pembayaran->catatan)
                                    <p class="mt-2 text-xs text-red-700">
                                        Catatan: {{ $pembayaran->catatan }}
                                    </p>
                                @endif
                            </td>
                            <td>
                                @if ($pembayaran->bukti_transfer)
                                    <a
                                        href="{{ asset('storage/' . $pembayaran->bukti_transfer) }}"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        class="fd-receipt-link"
                                    >
                                        Lihat Bukti
                                    </a>
                                @else
                                    -
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6">
                                <div class="fd-empty">Belum ada riwayat pembayaran.</div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

</div>
@endsection
