<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('catatan_presensi', function (Blueprint $table) {
            $table->id();
            
            // Kunci Asing (Foreign Key) yang merujuk ke tabel peserta_magang
            $table->foreignId('peserta_magang_id')
                  ->constrained('peserta_magang') // Menunjuk ke tabel 'peserta_magang'
                  ->onDelete('cascade');          // Jika peserta dihapus, catatan presensi ikut terhapus
            
            $table->date('tanggal_presensi');
            
            // Waktu presensi masuk dan pulang (bisa NULL jika Izin/Sakit/Alpha)
            $table->dateTime('waktu_presensi_masuk')->nullable();
            $table->dateTime('waktu_presensi_pulang')->nullable();
            
            // Status: Masuk, Alpha, Izin, Sakit. Default ke 'Alpha'
            $table->string('status', 20)->default('Alpha');
            
            $table->timestamps();
            
            // Membuat kombinasi unik: satu peserta hanya bisa memiliki satu catatan per tanggal
            $table->unique(['peserta_magang_id', 'tanggal_presensi']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('catatan_presensi');
    }
};