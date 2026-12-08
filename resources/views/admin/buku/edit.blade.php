
@extends('layouts.app')

@section('content')
<div class="space-y-6">

    {{-- HEADER --}}
    <section class="relative overflow-hidden rounded-3xl bg-gradient-to-r from-[#091a36] via-[#10264d] to-[#244b7d] p-6 text-white shadow-xl sm:p-8">
        <div class="absolute -right-12 -top-16 h-56 w-56 rounded-full border-[25px] border-white/5"></div>
        <div class="absolute -bottom-24 right-32 h-64 w-64 rounded-full bg-[#e3bd68]/10 blur-2xl"></div>

        <div class="relative z-10">
            <a href="{{ route('admin.buku.index') }}"
               class="inline-flex items-center gap-2 text-sm font-semibold text-blue-100 transition hover:text-[#f5dfa1]">
                <span>←</span> Kembali ke Data Buku
            </a>

            <div class="mt-6 flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
                <div>
                    <p class="text-xs font-extrabold uppercase tracking-[3px] text-[#e3bd68]">
                        Manajemen Koleksi
                    </p>
                    <h1 class="mt-2 text-2xl font-extrabold sm:text-3xl">
                        Edit Data Buku
                    </h1>
                    <p class="mt-2 max-w-xl text-sm leading-6 text-blue-100">
                        Perbarui informasi koleksi buku perpustakaan agar data tetap akurat dan terkini.
                    </p>
                </div>

                <div class="hidden h-16 w-16 items-center justify-center rounded-2xl border border-[#e3bd68]/40 bg-white/10 text-3xl text-[#f5dfa1] sm:flex">
                    📚
                </div>
            </div>
        </div>
    </section>

    {{-- INFORMASI BUKU --}}
    <div class="flex flex-col gap-3 rounded-2xl border border-[#d7e4f6] bg-[#eaf2ff] p-4 sm:flex-row sm:items-center">
        <div class="flex h-10 w-10 flex-shrink-0 items-center justify-center rounded-xl bg-[#10264d] text-lg text-[#f5dfa1]">
            i
        </div>
        <div>
            <p class="text-sm font-extrabold text-[#10264d]">Informasi perubahan data</p>
            <p class="mt-1 text-xs leading-5 text-[#526987]">
                Pastikan perubahan informasi buku sudah benar sebelum menyimpan. Foto sampul dapat dibiarkan kosong jika tidak ingin menggantinya.
            </p>
        </div>
    </div>

    {{-- VALIDASI --}}
    @if ($errors->any())
        <div class="rounded-2xl border border-red-200 bg-red-50 p-5 text-sm text-red-700">
            <p class="mb-2 font-extrabold">Periksa kembali data yang kamu masukkan:</p>
            <ul class="list-inside list-disc space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.buku.update', $buku->id) }}"
          method="POST"
          enctype="multipart/form-data"
          class="space-y-6">

        @csrf
        @method('PUT')

        {{-- INFORMASI UTAMA --}}
        <section class="overflow-hidden rounded-2xl border border-[#dce6f3] bg-white shadow-md">
            <div class="flex items-center gap-4 border-b border-[#dce6f3] bg-gradient-to-r from-[#10264d] to-[#1c4275] px-5 py-5 text-white sm:px-7">
                <div class="flex h-11 w-11 flex-shrink-0 items-center justify-center rounded-xl border border-[#e3bd68]/40 bg-white/10 text-xl text-[#f5dfa1]">
                    📖
                </div>
                <div>
                    <h2 class="font-extrabold">Informasi Buku</h2>
                    <p class="mt-1 text-xs text-blue-100">Identitas dan informasi penerbitan buku</p>
                </div>
            </div>

            <div class="grid grid-cols-1 gap-5 bg-[#f5f8fd] p-5 sm:grid-cols-2 sm:p-7">

                <div>
                    <label class="mb-2 block text-sm font-bold text-[#10264d]">
                        Kode Buku <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="kode_buku"
                           value="{{ old('kode_buku', $buku->kode_buku) }}"
                           required
                           class="w-full rounded-xl border border-[#d5e0ef] bg-white px-4 py-3 text-sm text-[#10264d] outline-none transition focus:border-[#315b8d] focus:ring-4 focus:ring-blue-100">
                </div>

                <div>
                    <label class="mb-2 block text-sm font-bold text-[#10264d]">
                        Judul Buku <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="judul"
                           value="{{ old('judul', $buku->judul) }}"
                           required
                           class="w-full rounded-xl border border-[#d5e0ef] bg-white px-4 py-3 text-sm text-[#10264d] outline-none transition focus:border-[#315b8d] focus:ring-4 focus:ring-blue-100">
                </div>

                <div>
                    <label class="mb-2 block text-sm font-bold text-[#10264d]">
                        Penulis <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="penulis"
                           value="{{ old('penulis', $buku->penulis) }}"
                           required
                           class="w-full rounded-xl border border-[#d5e0ef] bg-white px-4 py-3 text-sm text-[#10264d] outline-none transition focus:border-[#315b8d] focus:ring-4 focus:ring-blue-100">
                </div>

                <div>
                    <label class="mb-2 block text-sm font-bold text-[#10264d]">
                        Penerbit <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="penerbit"
                           value="{{ old('penerbit', $buku->penerbit) }}"
                           required
                           class="w-full rounded-xl border border-[#d5e0ef] bg-white px-4 py-3 text-sm text-[#10264d] outline-none transition focus:border-[#315b8d] focus:ring-4 focus:ring-blue-100">
                </div>

                <div>
                    <label class="mb-2 block text-sm font-bold text-[#10264d]">
                        Kategori Buku <span class="text-red-500">*</span>
                    </label>
                    <select name="kategori_id" required
                            class="w-full rounded-xl border border-[#d5e0ef] bg-white px-4 py-3 text-sm text-[#10264d] outline-none transition focus:border-[#315b8d] focus:ring-4 focus:ring-blue-100">
                        <option value="">Pilih Kategori</option>
                        @foreach ($kategori as $item)
                            <option value="{{ $item->id }}"
                                {{ old('kategori_id', $buku->kategori_id) == $item->id ? 'selected' : '' }}>
                                {{ $item->nama_kategori }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="mb-2 block text-sm font-bold text-[#10264d]">
                        Tahun Terbit <span class="text-red-500">*</span>
                    </label>
                    <input type="number" name="tahun_terbit"
                           value="{{ old('tahun_terbit', $buku->tahun_terbit) }}"
                           min="1000" max="{{ date('Y') }}" required
                           class="w-full rounded-xl border border-[#d5e0ef] bg-white px-4 py-3 text-sm text-[#10264d] outline-none transition focus:border-[#315b8d] focus:ring-4 focus:ring-blue-100">
                </div>

            </div>
        </section>

        {{-- INFORMASI STOK --}}
        <section class="overflow-hidden rounded-2xl border border-[#dce6f3] bg-white shadow-md">
            <div class="flex items-center gap-4 border-b border-[#dce6f3] bg-gradient-to-r from-[#10264d] to-[#1c4275] px-5 py-5 text-white sm:px-7">
                <div class="flex h-11 w-11 flex-shrink-0 items-center justify-center rounded-xl border border-[#e3bd68]/40 bg-white/10 text-xl text-[#f5dfa1]">
                    🗂️
                </div>
                <div>
                    <h2 class="font-extrabold">Informasi Stok dan Lokasi</h2>
                    <p class="mt-1 text-xs text-blue-100">Jumlah koleksi, harga, dan lokasi penyimpanan</p>
                </div>
            </div>

            <div class="grid grid-cols-1 gap-5 bg-[#f5f8fd] p-5 sm:grid-cols-2 sm:p-7">

                <div>
                    <label class="mb-2 block text-sm font-bold text-[#10264d]">
                        Harga Buku (Rp) <span class="text-red-500">*</span>
                    </label>
                    <input type="number" name="harga_buku"
                           value="{{ old('harga_buku', $buku->harga_buku) }}"
                           min="0" step="0.01" required
                           class="w-full rounded-xl border border-[#d5e0ef] bg-white px-4 py-3 text-sm text-[#10264d] outline-none transition focus:border-[#315b8d] focus:ring-4 focus:ring-blue-100">
                </div>

                <div>
                    <label class="mb-2 block text-sm font-bold text-[#10264d]">
                        Jumlah Stok <span class="text-red-500">*</span>
                    </label>
                    <input type="number" name="stok"
                           value="{{ old('stok', $buku->stok) }}"
                           min="0" required
                           class="w-full rounded-xl border border-[#d5e0ef] bg-white px-4 py-3 text-sm text-[#10264d] outline-none transition focus:border-[#315b8d] focus:ring-4 focus:ring-blue-100">
                </div>

                <div>
                    <label class="mb-2 block text-sm font-bold text-[#10264d]">
                        Stok Direservasi
                    </label>
                    <input type="number" name="stok_direservasi"
                           value="{{ old('stok_direservasi', $buku->stok_direservasi) }}"
                           min="0" required
                           class="w-full rounded-xl border border-[#d5e0ef] bg-white px-4 py-3 text-sm text-[#10264d] outline-none transition focus:border-[#315b8d] focus:ring-4 focus:ring-blue-100">
                    <p class="mt-2 text-xs leading-5 text-slate-500">
                        Jumlah stok yang sudah dipesan atau direservasi.
                    </p>
                </div>

                <div>
                    <label class="mb-2 block text-sm font-bold text-[#10264d]">
                        Lokasi Rak <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="lokasi_rak"
                           value="{{ old('lokasi_rak', $buku->lokasi_rak) }}"
                           required
                           class="w-full rounded-xl border border-[#d5e0ef] bg-white px-4 py-3 text-sm text-[#10264d] outline-none transition focus:border-[#315b8d] focus:ring-4 focus:ring-blue-100">
                </div>

                <div class="sm:col-span-2">
                    <label class="mb-2 block text-sm font-bold text-[#10264d]">
                        Status Buku <span class="text-red-500">*</span>
                    </label>
                    <select name="status" required
                            class="w-full rounded-xl border border-[#d5e0ef] bg-white px-4 py-3 text-sm text-[#10264d] outline-none transition focus:border-[#315b8d] focus:ring-4 focus:ring-blue-100 sm:max-w-md">
                        <option value="Aktif" {{ old('status', $buku->status) == 'Aktif' ? 'selected' : '' }}>
                            Aktif
                        </option>
                        <option value="Tidak Aktif" {{ old('status', $buku->status) == 'Tidak Aktif' ? 'selected' : '' }}>
                            Tidak Aktif
                        </option>
                    </select>
                </div>

            </div>
        </section>

        {{-- FOTO SAMPUL --}}
        <section class="overflow-hidden rounded-2xl border border-[#dce6f3] bg-white shadow-md">
            <div class="flex items-center gap-4 border-b border-[#dce6f3] bg-gradient-to-r from-[#10264d] to-[#1c4275] px-5 py-5 text-white sm:px-7">
                <div class="flex h-11 w-11 flex-shrink-0 items-center justify-center rounded-xl border border-[#e3bd68]/40 bg-white/10 text-xl text-[#f5dfa1]">
                    🖼️
                </div>
                <div>
                    <h2 class="font-extrabold">Foto Sampul Buku</h2>
                    <p class="mt-1 text-xs text-blue-100">Perbarui gambar sampul koleksi buku</p>
                </div>
            </div>

            <div class="bg-[#f5f8fd] p-5 sm:p-7">
                <div class="flex flex-col gap-6 sm:flex-row sm:items-start">

                    <div class="mx-auto h-56 w-40 flex-shrink-0 overflow-hidden rounded-xl border-2 border-dashed border-[#b9cbe3] bg-[#eaf2ff] shadow-sm sm:mx-0">
                        @include('admin.buku.partials.sampul', [
                            'bukuSampul' => $buku,
                            'kelasSampul' => 'h-full w-full',
                            'idSampul' => 'preview-sampul'
                        ])
                    </div>

                    <div class="min-w-0 flex-1">
                        <label class="mb-2 block text-sm font-bold text-[#10264d]">
                            Ganti Foto Sampul
                        </label>

                        <input type="file"
                               name="gambar_sampul"
                               id="gambar_sampul"
                               accept=".jpg,.jpeg,.png,.webp"
                               class="block w-full cursor-pointer rounded-xl border border-[#d5e0ef] bg-white text-sm text-slate-600 file:mr-4 file:border-0 file:bg-[#10264d] file:px-5 file:py-3 file:font-bold file:text-white hover:file:bg-[#244b7d]">

                        <p class="mt-3 text-xs leading-6 text-slate-500">
                            Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.
                            <br>
                            Kosongkan jika tidak ingin mengganti sampul.
                        </p>

                        <div class="mt-4 rounded-xl border border-[#d5e4f7] bg-[#eaf2ff] p-4">
                            <p class="text-xs font-bold text-[#10264d]">Foto sampul saat ini</p>
                            <p class="mt-1 text-xs leading-5 text-[#526987]">
                                Gambar di sebelah kiri merupakan sampul yang sedang digunakan. Preview akan berubah setelah memilih gambar baru.
                            </p>
                        </div>
                    </div>

                </div>
            </div>
        </section>

        {{-- DESKRIPSI --}}
        <section class="overflow-hidden rounded-2xl border border-[#dce6f3] bg-white shadow-md">
            <div class="flex items-center gap-4 border-b border-[#dce6f3] bg-gradient-to-r from-[#10264d] to-[#1c4275] px-5 py-5 text-white sm:px-7">
                <div class="flex h-11 w-11 flex-shrink-0 items-center justify-center rounded-xl border border-[#e3bd68]/40 bg-white/10 text-xl text-[#f5dfa1]">
                    📝
                </div>
                <div>
                    <h2 class="font-extrabold">Deskripsi Buku</h2>
                    <p class="mt-1 text-xs text-blue-100">Ringkasan atau keterangan mengenai buku</p>
                </div>
            </div>

            <div class="bg-[#f5f8fd] p-5 sm:p-7">
                <textarea name="deskripsi" rows="5"
                          placeholder="Tuliskan deskripsi buku..."
                          class="w-full rounded-xl border border-[#d5e0ef] bg-white px-4 py-3 text-sm leading-6 text-[#10264d] outline-none transition placeholder:text-slate-400 focus:border-[#315b8d] focus:ring-4 focus:ring-blue-100">{{ old('deskripsi', $buku->deskripsi) }}</textarea>
            </div>
        </section>

        {{-- TOMBOL --}}
        <div class="flex flex-col-reverse gap-3 rounded-2xl border border-[#dce6f3] bg-white p-4 shadow-sm sm:flex-row sm:justify-end sm:p-5">
            <a href="{{ route('admin.buku.index') }}"
               class="rounded-xl border border-[#d5e0ef] bg-[#f5f8fd] px-6 py-3 text-center text-sm font-bold text-[#526987] transition hover:bg-[#eaf2ff]">
                Batal
            </a>

            <button type="submit"
                    class="rounded-xl border border-[#e3bd68]/50 bg-gradient-to-r from-[#10264d] to-[#244b7d] px-7 py-3 text-sm font-extrabold text-white shadow-lg transition hover:-translate-y-0.5 hover:shadow-xl">
                <span class="mr-2 text-[#f5dfa1]">✓</span>
                Simpan Perubahan
            </button>
        </div>

    </form>
</div>

{{-- PREVIEW GAMBAR --}}
<script>
    document.getElementById('gambar_sampul').addEventListener('change', function (event) {
        const file = event.target.files[0];

        if (file) {
            const preview = document.getElementById('preview-sampul');

            if (preview) {
                preview.src = URL.createObjectURL(file);
            }
        }
    });
</script>
@endsection