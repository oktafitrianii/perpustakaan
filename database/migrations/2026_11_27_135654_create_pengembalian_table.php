
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pengembalian', function (Blueprint $table) {
            $table->id();

            // Buku yang dikembalikan
            $table->foreignId('detail_peminjaman_id')
                  ->unique()
                  ->constrained('detail_peminjaman')
                  ->restrictOnDelete();

            // Admin yang memproses pengembalian
            $table->foreignId('diproses_oleh')
                  ->constrained('users')
                  ->restrictOnDelete();

            $table->dateTime('tanggal_pengembalian');

            $table->unsignedInteger('terlambat_hari')->default(0);

            $table->enum('kondisi_buku', [
                'Baik',
                'Rusak',
                'Hilang'
            ]);

            $table->text('catatan')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengembalian');
    }
};
