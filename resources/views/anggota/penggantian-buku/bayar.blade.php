
@extends('layouts.app')

@section('content')
<div class="space-y-6">

    {{-- Header --}}
    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-slate-800">
                Pembayaran Penggantian Buku
            </h1>
            <p class="mt-1 text-sm text-slate-500">
                Selesaikan pembayaran untuk penggantian buku yang rusak atau hilang.
            </p>
        </div>

        <a href="{{ route('anggota.riwayat.index') }}"
            class="inline-flex items-center justify-center rounded-xl border border-slate-300 bg-white px-5 py-3 text-sm font-semibold text-slate-600 hover:bg-slate-50">
            ← Kembali ke Riwayat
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

    @if($errors->any())
        <div class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
            <ul class="list-inside list-disc">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Informasi Penggantian --}}
    <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
        <h2 class="font-bold text-slate-800">
            Informasi Penggantian Buku
        </h2>

        <div class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-2">
            <div>
                <p class="text-xs text-slate-400">Judul Buku</p>
                <p class="mt-1 font-semibold text-slate-800">
                    {{ $penggantian->pengembalian?->detailPeminjaman?->buku?->judul ?? '-' }}
                </p>
            </div>

            <div>
                <p class="text-xs text-slate-400">Kode Buku</p>
                <p class="mt-1 font-semibold text-slate-800">
                    {{ $penggantian->pengembalian?->detailPeminjaman?->buku?->kode_buku ?? '-' }}
                </p>
            </div>

            <div>
                <p class="text-xs text-slate-400">Kondisi Buku</p>
                <p class="mt-1 font-semibold text-red-600">
                    {{ $penggantian->pengembalian?->kondisi_buku ?? '-' }}
                </p>
            </div>

            <div>
                <p class="text-xs text-slate-400">Metode Penggantian</p>
                <p class="mt-1 font-semibold text-slate-800">
                    {{ $penggantian->metode_penggantian }}
                </p>
            </div>
        </div>
    </div>

    {{-- Nominal Pembayaran --}}
    <div class="rounded-2xl bg-[#19396c] p-6 text-white shadow-sm">
        <p class="text-sm text-blue-100">
            Total Pembayaran Penggantian
        </p>

        <p class="mt-2 text-3xl font-bold">
            Rp{{ number_format((float) $penggantian->harga_penggantian, 0, ',', '.') }}
        </p>

        <p class="mt-2 text-xs text-blue-100">
            Pembayaran wajib dilakukan secara penuh dan tidak dapat dicicil.
        </p>
    </div>

    {{-- Form Pembayaran --}}
    <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
        <h2 class="font-bold text-slate-800">
            Formulir Pembayaran Transfer
        </h2>

        <p class="mt-1 text-sm text-slate-500">
            Pilih rekening tujuan dan unggah bukti transfer pembayaran.
        </p>

        @if($rekeningBank->isEmpty())
            <div class="mt-5 rounded-xl border border-amber-200 bg-amber-50 p-4 text-sm text-amber-800">
                Belum ada rekening bank yang aktif. Silakan hubungi Admin untuk informasi pembayaran.
            </div>
        @else
            <form action="{{ route('anggota.penggantian.bayar.store', $penggantian->id) }}"
                method="POST"
                enctype="multipart/form-data"
                class="mt-5 space-y-5">

                @csrf

                {{-- Pilihan rekening --}}
                <div>
                    <label class="mb-2 block text-sm font-semibold text-slate-700">
                        Rekening Tujuan Transfer
                    </label>

                    <select name="rekening_bank_id" required
                        class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm focus:border-[#19396c] focus:outline-none focus:ring-2 focus:ring-blue-100">

                        <option value="">-- Pilih Rekening Bank --</option>

                        @foreach($rekeningBank as $rekening)
                            <option value="{{ $rekening->id }}"
                                @selected(old('rekening_bank_id') == $rekening->id)>
                                {{ $rekening->nama_bank }} -
                                {{ $rekening->nomor_rekening }} -
                                a.n. {{ $rekening->atas_nama }}
                            </option>
                        @endforeach
                    </select>

                    @error('rekening_bank_id')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Informasi nominal --}}
                <div class="rounded-xl border border-blue-200 bg-blue-50 p-4">
                    <p class="text-sm font-semibold text-blue-900">
                        Nominal yang harus ditransfer
                    </p>

                    <p class="mt-1 text-xl font-bold text-[#19396c]">
                        Rp{{ number_format((float) $penggantian->harga_penggantian, 0, ',', '.') }}
                    </p>

                    <p class="mt-2 text-xs text-blue-800">
                        Pastikan nominal transfer sesuai dengan jumlah pembayaran.
                    </p>
                </div>

                {{-- Upload bukti --}}
                <div>
                    <label class="mb-2 block text-sm font-semibold text-slate-700">
                        Bukti Transfer
                    </label>

                    <input type="file"
                        name="bukti_transfer"
                        accept=".jpg,.jpeg,.png,.pdf"
                        required
                        class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm file:mr-3 file:rounded-lg file:border-0 file:bg-blue-50 file:px-3 file:py-2 file:text-xs file:font-semibold file:text-[#19396c]">

                    <p class="mt-2 text-xs text-slate-500">
                        Format: JPG, JPEG, PNG, atau PDF. Maksimal 2 MB.
                    </p>

                    @error('bukti_transfer')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Peringatan --}}
                <div class="rounded-xl border border-amber-200 bg-amber-50 p-4">
                    <p class="text-sm font-semibold text-amber-800">
                        Perhatian
                    </p>

                    <ul class="mt-2 list-inside list-disc space-y-1 text-xs leading-relaxed text-amber-700">
                        <li>Transfer sesuai nominal yang telah ditentukan.</li>
                        <li>Unggah bukti transfer yang jelas dan dapat dibaca.</li>
                        <li>Pembayaran akan berstatus Menunggu Verifikasi.</li>
                        <li>Admin akan memeriksa dan memverifikasi pembayaran.</li>
                    </ul>
                </div>

                <div class="flex flex-col-reverse gap-3 sm:flex-row sm:justify-end">
                    <a href="{{ route('anggota.riwayat.index') }}"
                        class="rounded-xl border border-slate-300 px-5 py-3 text-center text-sm font-semibold text-slate-600 hover:bg-slate-50">
                        Batal
                    </a>

                    <button type="submit"
                        onclick="return confirm('Apakah kamu yakin ingin mengirim bukti pembayaran ini?')"
                        class="rounded-xl bg-[#19396c] px-6 py-3 text-sm font-semibold text-white hover:bg-[#101d3a]">
                        Kirim Bukti Pembayaran
                    </button>
                </div>

            </form>
        @endif
    </div>

</div>
@endsection
