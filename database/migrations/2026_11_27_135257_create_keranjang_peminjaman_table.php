
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('keranjang_peminjaman', function (Blueprint $table) {
            $table->id();

            // Relasi ke tabel anggota
            $table->foreignId('anggota_id')
                  ->constrained('anggota')
                  ->cascadeOnDelete();

            // Relasi ke tabel buku
            $table->foreignId('buku_id')
                  ->constrained('buku')
                  ->cascadeOnDelete();

            // Satu buku tidak boleh masuk dua kali
            // ke keranjang anggota yang sama
            $table->unique(['anggota_id', 'buku_id']);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('keranjang_peminjaman');
    }
};
