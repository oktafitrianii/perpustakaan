
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pembayaran', function (Blueprint $table) {
            $table->id();

            // Denda yang dibayarkan
            $table->foreignId('denda_id')
                  ->constrained('denda')
                  ->restrictOnDelete();

            // Rekening bank, kosong jika pembayaran tunai
            $table->foreignId('rekening_bank_id')
                  ->nullable()
                  ->constrained('rekening_bank')
                  ->nullOnDelete();

            // Pengguna yang melakukan atau mencatat pembayaran
            $table->foreignId('dibuat_oleh')
                  ->constrained('users')
                  ->restrictOnDelete();

            // Admin yang memverifikasi transfer
            $table->foreignId('diverifikasi_oleh')
                  ->nullable()
                  ->constrained('users')
                  ->nullOnDelete();

            $table->enum('metode_pembayaran', [
                'Tunai',
                'Transfer Bank'
            ]);

            $table->decimal('jumlah_bayar', 12, 2);

            // Bukti transfer hanya digunakan untuk transfer bank
            $table->string('bukti_transfer')->nullable();

            $table->enum('status', [
                'Menunggu Verifikasi',
                'Ditolak',
                'Berhasil'
            ])->default('Menunggu Verifikasi');

            $table->dateTime('tanggal_pembayaran');

            $table->text('catatan')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pembayaran');
    }
};
