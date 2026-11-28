
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('buku', function (Blueprint $table) {
            $table->id();

            // Relasi ke tabel kategori
            $table->foreignId('kategori_id')
                  ->constrained('kategori')
                  ->restrictOnDelete();

            $table->string('kode_buku')->unique();
            $table->string('judul');
            $table->string('penulis');
            $table->string('penerbit');
            $table->year('tahun_terbit');
            $table->decimal('harga_buku', 12, 2);
            $table->unsignedInteger('stok')->default(0);
            $table->unsignedInteger('stok_direservasi')->default(0);
            $table->string('lokasi_rak');
            $table->string('gambar_sampul');
            $table->text('deskripsi')->nullable();

            $table->enum('status', [
                'Aktif',
                'Tidak Aktif'
            ])->default('Aktif');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('buku');
    }
};
