
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('denda', function (Blueprint $table) {
            $table->id();

            // Relasi ke data pengembalian
            $table->foreignId('pengembalian_id')
                  ->unique()
                  ->constrained('pengembalian')
                  ->restrictOnDelete();

            $table->unsignedInteger('jumlah_hari')->default(0);

            // Tarif denda Rp5.000 per hari
            $table->decimal('tarif_per_hari', 12, 2)->default(5000);

            // Total denda yang harus dibayar
            $table->decimal('jumlah_denda', 12, 2)->default(0);

            // Status pembayaran denda
            $table->enum('status_pembayaran', [
                'Belum Dibayar',
                'Menunggu Verifikasi',
                'Ditolak',
                'Sudah Dibayar'
            ])->default('Belum Dibayar');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('denda');
    }
};
