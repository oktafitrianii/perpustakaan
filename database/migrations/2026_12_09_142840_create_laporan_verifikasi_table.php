
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('laporan_verifikasi', function (Blueprint $table) {
            $table->id();
            $table->string('token', 64)->unique();
            $table->string('jenis_laporan', 100);
            $table->string('role_penerbit', 30);
            $table->string('nama_penerbit', 150);
            $table->foreignId('user_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();
            $table->json('filter_data')->nullable();
            $table->timestamp('diterbitkan_pada');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('laporan_verifikasi');
    }
};
