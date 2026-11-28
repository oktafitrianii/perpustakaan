
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('penggantian_buku', function (Blueprint $table) {
            $table->id();

            // Relasi ke data pengembalian buku
            $table->foreignId('pengembalian_id')
                  ->unique()
                  ->constrained('pengembalian')
                  ->restrictOnDelete();

            // Admin yang mengonfirmasi penyelesaian
            $table->foreignId('dikonfirmasi_oleh')
                  ->nullable()
                  ->constrained('users')
                  ->nullOnDelete();

            // Pilihan penyelesaian buku rusak atau hilang
            $table->enum('metode_penggantian', [
                'Buku Pengganti',
                'Pembayaran'
            ]);

            // Harga buku sebagai dasar biaya penggantian
            $table->decimal('harga_penggantian', 12, 2);

            $table->enum('status', [
                'Menunggu',
                'Diproses',
                'Selesai',
                'Ditolak'
            ])->default('Menunggu');

            $table->dateTime('tanggal_penyelesaian')->nullable();

            $table->text('catatan')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('penggantian_buku');
    }
};