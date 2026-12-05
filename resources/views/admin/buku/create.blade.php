
@extends('layouts.app')

@section('content')
<div class="mx-auto max-w-5xl space-y-6">

    {{-- HEADER --}}
    <div>
        <a href="{{ route('admin.buku.index') }}"
           class="text-sm font-semibold text-[#19396c] hover:text-[#b08b4a]">
            ← Kembali ke Data Buku
        </a>

        <p class="mt-5 text-sm font-bold uppercase tracking-[2px] text-[#b08b4a]">
            Manajemen Koleksi
        </p>

        <h1 class="mt-2 text-3xl font-extrabold text-[#101d3a]">
            Tambah Buku
        </h1>

        <p class="mt-2 text-sm text-slate-500">
            Lengkapi informasi buku untuk menambahkan koleksi baru.
        </p>
    </div>

    {{-- NOTIFIKASI VALIDASI --}}
    @if ($errors->any())
        <div class="rounded-xl border border-red-200 bg-red-50 p-5 text-sm text-red-700">
            <p class="mb-2 font-bold">Periksa kembali data yang kamu masukkan:</p>
            <ul class="list-inside list-disc space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.buku.store') }}"
          method="POST"
          enctype="multipart/form-data"
          class="space-y-6">

        @csrf

        {{-- INFORMASI UTAMA --}}
        <div class="overflow-hidden rounded-2xl border border-slate-100 bg-white shadow-sm">

            <div class="border-b border-slate-100 px-6 py-5">
                <h2 class="text-lg font-extrabold text-[#101d3a]">
                    Informasi Buku
                </h2>
                <p class="mt-1 text-sm text-slate-500">
                    Masukkan identitas dan informasi penerbitan buku.
                </p>
            </div>

            <div class="grid grid-cols-1 gap-5 p-6 md:grid-cols-2">

                {{-- KODE BUKU --}}
                <div>
                    <label class="mb-2 block text-sm font-semibold text-slate-700">
                        Kode Buku <span class="text-red-500">*</span>
                    </label>
                    <input type="text"
                           name="kode_buku"
                           value="{{ old('kode_buku') }}"
                           placeholder="Contoh: BK001"
                           required
                           class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm outline-none focus:border-[#19396c] focus:ring-2 focus:ring-blue-100">
                </div>

                {{-- JUDUL --}}
                <div>
                    <label class="mb-2 block text-sm font-semibold text-slate-700">
                        Judul Buku <span class="text-red-500">*</span>
                    </label>
                    <input type="text"
                           name="judul"
                           value="{{ old('judul') }}"
                           placeholder="Masukkan judul buku"
                           required
                           class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm outline-none focus:border-[#19396c] focus:ring-2 focus:ring-blue-100">
                </div>

                {{-- PENULIS --}}
                <div>
                    <label class="mb-2 block text-sm font-semibold text-slate-700">
                        Penulis <span class="text-red-500">*</span>
                    </label>
                    <input type="text"
                           name="penulis"
                           value="{{ old('penulis') }}"
                           placeholder="Nama penulis"
                           required
                           class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm outline-none focus:border-[#19396c] focus:ring-2 focus:ring-blue-100">
                </div>

                {{-- PENERBIT --}}
                <div>
                    <label class="mb-2 block text-sm font-semibold text-slate-700">
                        Penerbit <span class="text-red-500">*</span>
                    </label>
                    <input type="text"
                           name="penerbit"
                           value="{{ old('penerbit') }}"
                           placeholder="Nama penerbit"
                           required
                           class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm outline-none focus:border-[#19396c] focus:ring-2 focus:ring-blue-100">
                </div>

                {{-- KATEGORI --}}
                <div>
                    <label class="mb-2 block text-sm font-semibold text-slate-700">
                        Kategori Buku <span class="text-red-500">*</span>
                    </label>
                    <select name="kategori_id"
                            required
                            class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm outline-none focus:border-[#19396c] focus:ring-2 focus:ring-blue-100">
                        <option value="">Pilih Kategori</option>
                        @foreach ($kategori as $item)
                            <option value="{{ $item->id }}"
                                {{ old('kategori_id') == $item->id ? 'selected' : '' }}>
                                {{ $item->nama_kategori }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- TAHUN --}}
                <div>
                    <label class="mb-2 block text-sm font-semibold text-slate-700">
                        Tahun Terbit <span class="text-red-500">*</span>
                    </label>
                    <input type="number"
                           name="tahun_terbit"
                           value="{{ old('tahun_terbit') }}"
                           min="1000"
                           max="{{ date('Y') }}"
                           placeholder="Contoh: 2024"
                           required
                           class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm outline-none focus:border-[#19396c] focus:ring-2 focus:ring-blue-100">
                </div>

            </div>
        </div>

        {{-- INFORMASI STOK --}}
        <div class="overflow-hidden rounded-2xl border border-slate-100 bg-white shadow-sm">

            <div class="border-b border-slate-100 px-6 py-5">
                <h2 class="text-lg font-extrabold text-[#101d3a]">
                    Informasi Stok dan Lokasi
                </h2>
                <p class="mt-1 text-sm text-slate-500">
                    Atur jumlah koleksi, harga, dan lokasi penyimpanan.
                </p>
            </div>

            <div class="grid grid-cols-1 gap-5 p-6 md:grid-cols-2">

                {{-- HARGA --}}
                <div>
                    <label class="mb-2 block text-sm font-semibold text-slate-700">
                        Harga Buku (Rp) <span class="text-red-500">*</span>
                    </label>
                    <input type="number"
                           name="harga_buku"
                           value="{{ old('harga_buku') }}"
                           min="0"
                           step="0.01"
                           placeholder="Contoh: 75000"
                           required
                           class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm outline-none focus:border-[#19396c] focus:ring-2 focus:ring-blue-100">
                </div>

                {{-- STOK --}}
                <div>
                    <label class="mb-2 block text-sm font-semibold text-slate-700">
                        Jumlah Stok <span class="text-red-500">*</span>
                    </label>
                    <input type="number"
                           name="stok"
                           value="{{ old('stok', 0) }}"
                           min="0"
                           required
                           class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm outline-none focus:border-[#19396c] focus:ring-2 focus:ring-blue-100">
                </div>

                {{-- STOK RESERVASI --}}
                <div>
                    <label class="mb-2 block text-sm font-semibold text-slate-700">
                        Stok Direservasi
                    </label>
                    <input type="number"
                           name="stok_direservasi"
                           value="{{ old('stok_direservasi', 0) }}"
                           min="0"
                           required
                           class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm outline-none focus:border-[#19396c] focus:ring-2 focus:ring-blue-100">
                    <p class="mt-1 text-xs text-slate-400">
                        Jumlah stok yang sudah dipesan atau direservasi.
                    </p>
                </div>

                {{-- LOKASI RAK --}}
                <div>
                    <label class="mb-2 block text-sm font-semibold text-slate-700">
                        Lokasi Rak <span class="text-red-500">*</span>
                    </label>
                    <input type="text"
                           name="lokasi_rak"
                           value="{{ old('lokasi_rak') }}"
                           placeholder="Contoh: Rak A-01"
                           required
                           class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm outline-none focus:border-[#19396c] focus:ring-2 focus:ring-blue-100">
                </div>

                {{-- STATUS --}}
                <div>
                    <label class="mb-2 block text-sm font-semibold text-slate-700">
                        Status Buku <span class="text-red-500">*</span>
                    </label>
                    <select name="status"
                            required
                            class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm outline-none focus:border-[#19396c] focus:ring-2 focus:ring-blue-100">
                        <option value="Aktif" {{ old('status', 'Aktif') == 'Aktif' ? 'selected' : '' }}>
                            Aktif
                        </option>
                        <option value="Tidak Aktif" {{ old('status') == 'Tidak Aktif' ? 'selected' : '' }}>
                            Tidak Aktif
                        </option>
                    </select>
                </div>

            </div>
        </div>

        {{-- FOTO SAMPUL --}}
        <div class="overflow-hidden rounded-2xl border border-slate-100 bg-white shadow-sm">

            <div class="border-b border-slate-100 px-6 py-5">
                <h2 class="text-lg font-extrabold text-[#101d3a]">
                    Foto Sampul Buku
                </h2>
                <p class="mt-1 text-sm text-slate-500">
                    Unggah gambar sampul untuk ditampilkan pada katalog buku.
                </p>
            </div>

            <div class="p-6">
                <div class="flex flex-col gap-6 sm:flex-row sm:items-start">

                    <div class="flex h-52 w-40 flex-shrink-0 items-center justify-center overflow-hidden rounded-xl border border-dashed border-slate-300 bg-slate-50">
                        <img id="preview-sampul"
                             src="https://placehold.co/160x210/e9eef7/19396c?text=Cover+Buku"
                             alt="Preview sampul buku"
                             class="h-full w-full object-cover">
                    </div>

                    <div class="flex-1">
                        <label class="mb-2 block text-sm font-semibold text-slate-700">
                            Pilih Gambar Sampul
                        </label>

                        <input type="file"
                               name="gambar_sampul"
                               id="gambar_sampul"
                               accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                               class="block w-full cursor-pointer rounded-xl border border-slate-200 text-sm text-slate-600 file:mr-4 file:border-0 file:bg-[#101d3a] file:px-5 file:py-3 file:font-semibold file:text-white hover:file:bg-[#19396c]">

                        <p class="mt-3 text-xs leading-6 text-slate-500">
                            Format yang diperbolehkan: JPG, JPEG, PNG, dan WEBP.
                            <br>
                            Ukuran maksimal: 2 MB.
                        </p>

                        <p class="mt-3 rounded-lg bg-blue-50 p-3 text-xs leading-5 text-blue-700">
                            Jika tidak mengunggah gambar, sistem akan menggunakan sampul default.
                        </p>
                    </div>

                </div>
            </div>
        </div>

        {{-- DESKRIPSI --}}
        <div class="overflow-hidden rounded-2xl border border-slate-100 bg-white shadow-sm">

            <div class="border-b border-slate-100 px-6 py-5">
                <h2 class="text-lg font-extrabold text-[#101d3a]">
                    Deskripsi Buku
                </h2>
                <p class="mt-1 text-sm text-slate-500">
                    Tambahkan ringkasan atau keterangan mengenai buku.
                </p>
            </div>

            <div class="p-6">
                <textarea name="deskripsi"
                          rows="5"
                          placeholder="Tuliskan deskripsi buku..."
                          class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm outline-none focus:border-[#19396c] focus:ring-2 focus:ring-blue-100">{{ old('deskripsi') }}</textarea>
            </div>
        </div>

        {{-- TOMBOL --}}
        <div class="flex flex-col-reverse justify-end gap-3 sm:flex-row">
            <a href="{{ route('admin.buku.index') }}"
               class="rounded-xl border border-slate-200 bg-white px-6 py-3 text-center text-sm font-bold text-slate-600 transition hover:bg-slate-50">
                Batal
            </a>

            <button type="submit"
                    class="rounded-xl bg-[#101d3a] px-7 py-3 text-sm font-bold text-white shadow-lg transition hover:bg-[#19396c]">
                Simpan Data Buku
            </button>
        </div>

    </form>
</div>

{{-- PREVIEW GAMBAR --}}
<script>
    document.getElementById('gambar_sampul').addEventListener('change', function (event) {
        const file = event.target.files[0];

        if (file) {
            document.getElementById('preview-sampul').src = URL.createObjectURL(file);
        }
    });
</script>
@endsection