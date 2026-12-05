
@extends('layouts.app')

@section('content')
<div class="mx-auto max-w-5xl space-y-6">

    <div>
        <a href="{{ route('admin.buku.index') }}" class="text-sm font-semibold text-[#19396c]">
            ← Kembali ke Data Buku
        </a>

        <h1 class="mt-5 text-3xl font-extrabold text-[#101d3a]">
            Edit Data Buku
        </h1>
        <p class="mt-2 text-sm text-slate-500">
            Perbarui informasi koleksi buku perpustakaan.
        </p>
    </div>

    @if ($errors->any())
        <div class="rounded-xl border border-red-200 bg-red-50 p-5 text-sm text-red-700">
            <ul class="list-inside list-disc">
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

        <div class="rounded-2xl border border-slate-100 bg-white p-6 shadow-sm">
            <h2 class="mb-5 text-lg font-bold text-[#101d3a]">Informasi Buku</h2>

            <div class="grid gap-5 md:grid-cols-2">

                <div>
                    <label class="mb-2 block text-sm font-semibold">Kode Buku</label>
                    <input type="text" name="kode_buku"
                           value="{{ old('kode_buku', $buku->kode_buku) }}"
                           required
                           class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm">
                </div>

                <div>
                    <label class="mb-2 block text-sm font-semibold">Judul Buku</label>
                    <input type="text" name="judul"
                           value="{{ old('judul', $buku->judul) }}"
                           required
                           class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm">
                </div>

                <div>
                    <label class="mb-2 block text-sm font-semibold">Penulis</label>
                    <input type="text" name="penulis"
                           value="{{ old('penulis', $buku->penulis) }}"
                           required
                           class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm">
                </div>

                <div>
                    <label class="mb-2 block text-sm font-semibold">Penerbit</label>
                    <input type="text" name="penerbit"
                           value="{{ old('penerbit', $buku->penerbit) }}"
                           required
                           class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm">
                </div>

                <div>
                    <label class="mb-2 block text-sm font-semibold">Kategori</label>
                    <select name="kategori_id" required
                            class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm">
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
                    <label class="mb-2 block text-sm font-semibold">Tahun Terbit</label>
                    <input type="number" name="tahun_terbit"
                           value="{{ old('tahun_terbit', $buku->tahun_terbit) }}"
                           min="1000" max="{{ date('Y') }}" required
                           class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm">
                </div>

                <div>
                    <label class="mb-2 block text-sm font-semibold">Harga Buku (Rp)</label>
                    <input type="number" name="harga_buku"
                           value="{{ old('harga_buku', $buku->harga_buku) }}"
                           min="0" step="0.01" required
                           class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm">
                </div>

                <div>
                    <label class="mb-2 block text-sm font-semibold">Jumlah Stok</label>
                    <input type="number" name="stok"
                           value="{{ old('stok', $buku->stok) }}"
                           min="0" required
                           class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm">
                </div>

                <div>
                    <label class="mb-2 block text-sm font-semibold">Stok Direservasi</label>
                    <input type="number" name="stok_direservasi"
                           value="{{ old('stok_direservasi', $buku->stok_direservasi) }}"
                           min="0" required
                           class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm">
                </div>

                <div>
                    <label class="mb-2 block text-sm font-semibold">Lokasi Rak</label>
                    <input type="text" name="lokasi_rak"
                           value="{{ old('lokasi_rak', $buku->lokasi_rak) }}"
                           required
                           class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm">
                </div>

                <div>
                    <label class="mb-2 block text-sm font-semibold">Status Buku</label>
                    <select name="status" required
                            class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm">
                        <option value="Aktif" {{ old('status', $buku->status) == 'Aktif' ? 'selected' : '' }}>
                            Aktif
                        </option>
                        <option value="Tidak Aktif" {{ old('status', $buku->status) == 'Tidak Aktif' ? 'selected' : '' }}>
                            Tidak Aktif
                        </option>
                    </select>
                </div>

            </div>
        </div>

        <div class="rounded-2xl border border-slate-100 bg-white p-6 shadow-sm">
            <h2 class="mb-5 text-lg font-bold text-[#101d3a]">Foto Sampul Buku</h2>

            <div class="flex flex-col gap-5 sm:flex-row">
                <div class="h-52 w-40 overflow-hidden rounded-xl border bg-slate-50">
                    <img id="preview-sampul"
                         src="{{ $buku->gambar_sampul ? asset('storage/'.$buku->gambar_sampul) : 'https://placehold.co/160x210/e9eef7/19396c?text=Cover+Buku' }}"
                         onerror="this.onerror=null;this.src='https://placehold.co/160x210/e9eef7/19396c?text=Cover+Buku';"
                         class="h-full w-full object-cover"
                         alt="Sampul buku">
                </div>

                <div class="flex-1">
                    <label class="mb-2 block text-sm font-semibold">Ganti Foto Sampul</label>
                    <input type="file"
                           name="gambar_sampul"
                           id="gambar_sampul"
                           accept=".jpg,.jpeg,.png,.webp"
                           class="w-full rounded-xl border border-slate-200 text-sm file:mr-4 file:border-0 file:bg-[#101d3a] file:px-5 file:py-3 file:text-white">
                    <p class="mt-3 text-xs text-slate-500">
                        Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.
                        Kosongkan jika tidak ingin mengganti sampul.
                    </p>
                </div>
            </div>
        </div>

        <div class="rounded-2xl border border-slate-100 bg-white p-6 shadow-sm">
            <h2 class="mb-4 text-lg font-bold text-[#101d3a]">Deskripsi Buku</h2>
            <textarea name="deskripsi" rows="5"
                      class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm">{{ old('deskripsi', $buku->deskripsi) }}</textarea>
        </div>

        <div class="flex flex-col-reverse justify-end gap-3 sm:flex-row">
            <a href="{{ route('admin.buku.index') }}"
               class="rounded-xl border border-slate-200 bg-white px-6 py-3 text-center text-sm font-bold text-slate-600">
                Batal
            </a>

            <button type="submit"
                    class="rounded-xl bg-[#101d3a] px-7 py-3 text-sm font-bold text-white hover:bg-[#19396c]">
                Simpan Perubahan
            </button>
        </div>

    </form>
</div>

<script>
    document.getElementById('gambar_sampul').addEventListener('change', function (event) {
        const file = event.target.files[0];

        if (file) {
            document.getElementById('preview-sampul').src = URL.createObjectURL(file);
        }
    });
</script>
@endsection
