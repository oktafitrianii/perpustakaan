
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('detail_peminjaman', function (Blueprint $table) {
            $table->id();

            // Relasi ke transaksi peminjaman
            $table->foreignId('peminjaman_id')
                  ->constrained('peminjaman')
                  ->cascadeOnDelete();

            // Relasi ke buku yang dipinjam
            $table->foreignId('buku_id')
                  ->constrained('buku')
                  ->restrictOnDelete();

            $table->timestamps();

            // Satu judul buku hanya boleh muncul
            // satu kali dalam satu transaksi
            $table->unique(['peminjaman_id', 'buku_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('detail_peminjaman');
    }
};
