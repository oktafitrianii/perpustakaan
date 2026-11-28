
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('peminjaman', function (Blueprint $table) {
            $table->id();

            // Anggota yang mengajukan peminjaman
            $table->foreignId('anggota_id')
                  ->constrained('anggota')
                  ->restrictOnDelete();

            // Admin yang menyetujui peminjaman
            $table->foreignId('disetujui_oleh')
                  ->nullable()
                  ->constrained('users')
                  ->nullOnDelete();

            $table->string('nomor_peminjaman')->unique();

            $table->date('tanggal_pengajuan');
            $table->dateTime('tanggal_disetujui')->nullable();
            $table->dateTime('tanggal_pengambilan')->nullable();
            $table->date('tanggal_jatuh_tempo')->nullable();

            $table->enum('status', [
                'Menunggu Persetujuan',
                'Disetujui',
                'Sedang Dipinjam',
                'Ditolak',
                'Dibatalkan',
                'Selesai'
            ])->default('Menunggu Persetujuan');

            $table->text('catatan_admin')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('peminjaman');
    }
};
